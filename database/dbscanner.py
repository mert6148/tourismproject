import argparse
import csv
import json
import os
import secrets
import string
import sys
from datetime import datetime
from pathlib import Path
from typing import Any


DEFAULT_EXCLUDED_DIRECTORIES = {
    ".git",
    ".pytest_cache",
    ".venv",
    "__pycache__",
    "node_modules",
    "vendor",
    "venv",
}
CSV_HEADERS = ["File Path", "File Size", "Last Modified"]


class Scanner:
    """Collect file metadata without opening file contents or connecting to a database."""

    def __init__(
        self,
        project_root: str | Path,
        excluded_directories: set[str] | None = None,
    ) -> None:
        self.project_root = Path(project_root).expanduser().resolve()
        directories_to_exclude = (
            DEFAULT_EXCLUDED_DIRECTORIES
            if excluded_directories is None
            else excluded_directories
        )
        self.excluded_directories = {
            name.casefold() for name in directories_to_exclude
        }

    def scan(self, exclude_file: str | Path | None = None) -> list[dict[str, Any]]:
        if not self.project_root.is_dir():
            raise NotADirectoryError(f"Scan root is not a directory: {self.project_root}")

        excluded_file_path = (
            Path(exclude_file).expanduser().resolve() if exclude_file is not None else None
        )
        results = []

        def raise_walk_error(error: OSError) -> None:
            raise error

        for current_directory, directory_names, file_names in os.walk(
            self.project_root,
            onerror=raise_walk_error,
            followlinks=False,
        ):
            directory_names[:] = sorted(
                name
                for name in directory_names
                if name.casefold() not in self.excluded_directories
            )

            for file_name in sorted(file_names):
                file_path = Path(current_directory) / file_name
                if excluded_file_path is not None and file_path.resolve() == excluded_file_path:
                    continue

                stat = file_path.stat()
                results.append(
                    {
                        "path": str(file_path),
                        "size": stat.st_size,
                        "last_modified": datetime.fromtimestamp(stat.st_mtime).isoformat(
                            timespec="seconds"
                        ),
                    }
                )

        return results


class DBScanner:
    def __init__(
        self,
        project_root: str | Path,
        excluded_directories: set[str] | None = None,
    ) -> None:
        self.project_root = Path(project_root).expanduser().resolve()
        self.scanner = Scanner(self.project_root, excluded_directories)

    def scan(self) -> list[dict[str, Any]]:
        return self.scanner.scan()

    def scan_and_save(self, output_file: str | Path) -> None:
        self.export(output_file, "csv")

    def export(self, output_file: str | Path, output_format: str) -> None:
        output_path = Path(output_file).expanduser()
        results = self.scanner.scan(exclude_file=output_path)

        if output_format == "csv":
            with output_path.open("w", newline="", encoding="utf-8") as file:
                writer = csv.writer(file)
                writer.writerow(CSV_HEADERS)
                for result in results:
                    writer.writerow(
                        [result["path"], result["size"], result["last_modified"]]
                    )
            return

        if output_format == "json":
            with output_path.open("w", encoding="utf-8") as file:
                json.dump(results, file, ensure_ascii=False, indent=2)
                file.write("\n")
            return

        raise ValueError(f"Unsupported export format: {output_format}")

    @staticmethod
    def random_string(length: int = 10) -> str:
        return "".join(secrets.choice(string.ascii_lowercase) for _ in range(length))


# Keep the original class name available to existing imports.
dbscanner = DBScanner


def _add_scan_options(command: argparse.ArgumentParser) -> None:
    command.add_argument(
        "--root",
        type=Path,
        default=Path.cwd(),
        help="Directory to scan (default: current directory).",
    )
    command.add_argument(
        "--exclude",
        action="append",
        default=[],
        metavar="DIR",
        help="Additional directory name to skip; may be supplied more than once.",
    )


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(
        description=(
            "Read-only project file metadata scanner. It does not read file contents "
            "or modify a database."
        )
    )
    commands = parser.add_subparsers(dest="command", required=True)

    scan_command = commands.add_parser("scan", help="List scanned files.")
    _add_scan_options(scan_command)
    scan_command.add_argument(
        "--format",
        choices=("text", "json", "csv"),
        default="text",
        help="Output format (default: text).",
    )

    export_command = commands.add_parser("export", help="Save scan results to a file.")
    _add_scan_options(export_command)
    export_command.add_argument(
        "--format",
        choices=("csv", "json"),
        default="csv",
        help="Export format (default: csv).",
    )
    export_command.add_argument(
        "--output",
        type=Path,
        required=True,
        help="Output file path; its parent directory must already exist.",
    )

    summary_command = commands.add_parser("summary", help="Show file and size totals.")
    _add_scan_options(summary_command)

    return parser


def _scanner_for_args(args: argparse.Namespace) -> Scanner:
    excluded_directories = DEFAULT_EXCLUDED_DIRECTORIES | {
        name.casefold() for name in args.exclude
    }
    return Scanner(args.root, excluded_directories)


def _print_scan(results: list[dict[str, Any]], output_format: str) -> None:
    if output_format == "json":
        print(json.dumps(results, ensure_ascii=False, indent=2))
        return

    if output_format == "csv":
        writer = csv.writer(sys.stdout, lineterminator="\n")
        writer.writerow(CSV_HEADERS)
        for result in results:
            writer.writerow([result["path"], result["size"], result["last_modified"]])
        return

    if not results:
        print("No files found.")
        return

    for result in results:
        print(f'{result["path"]}\t{result["size"]} bytes\t{result["last_modified"]}')


def main(argv: list[str] | None = None) -> int:
    parser = build_parser()
    args = parser.parse_args(argv)
    scanner = _scanner_for_args(args)

    try:
        if args.command == "scan":
            _print_scan(scanner.scan(), args.format)
        elif args.command == "export":
            DBScanner(args.root, scanner.excluded_directories).export(
                args.output, args.format
            )
            print(f"Exported scan results to {args.output}")
        elif args.command == "summary":
            results = scanner.scan()
            total_bytes = sum(result["size"] for result in results)
            print(f"Files scanned: {len(results)}")
            print(f"Total size: {total_bytes} bytes")
        return 0
    except (OSError, ValueError) as error:
        print(f"dbscanner: {error}", file=sys.stderr)
        return 2


if __name__ == "__main__":
    raise SystemExit(main())
