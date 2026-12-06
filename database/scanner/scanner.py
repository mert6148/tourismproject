import argparse
import subprocess
import sys
from pathlib import Path


class TourismSeeder:
    def __init__(self, project_root: Path, php_executable: str = "php") -> None:
        self.project_root = project_root
        self.php_executable = php_executable
        self.artisan_file = project_root / "artisan"

    def run(self, dry_run: bool = False) -> int:
        if not self.artisan_file.is_file():
            print(f"Laravel artisan file not found: {self.artisan_file}", file=sys.stderr)
            return 2

        command = [self.php_executable, "artisan", "db:seed"]
        if dry_run:
            print(f"Dry run: would run 'php artisan db:seed' in {self.project_root}")
            return 0

        try:
            result = subprocess.run(command, cwd=self.project_root, check=False)
        except FileNotFoundError:
            print(
                f"PHP executable '{self.php_executable}' was not found. "
                "Install PHP or pass its path with --php.",
                file=sys.stderr,
            )
            return 127

        if result.returncode != 0:
            print(
                "Laravel seeding failed. Check the Artisan output and database configuration.",
                file=sys.stderr,
            )

        return result.returncode


def main() -> int:
    parser = argparse.ArgumentParser(
        description="Seed the tourism destinations and packages using Laravel's DatabaseSeeder."
    )
    parser.add_argument(
        "--php",
        default="php",
        help="PHP executable or full path to it (default: php from PATH).",
    )
    parser.add_argument(
        "--dry-run",
        action="store_true",
        help="Show the Artisan command without changing the database.",
    )
    args = parser.parse_args()

    project_root = Path(__file__).resolve().parents[2]
    return TourismSeeder(project_root, args.php).run(dry_run=args.dry_run)


if __name__ == "__main__":
    raise SystemExit(main())
