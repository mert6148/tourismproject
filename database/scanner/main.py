import random
import string
from database.scanner import Scanner
from database.scanner.scanner import TourismSeeder
from pathlib import Path

class TestTourismSeeder:
    def test_run_dry_run(self):
        project_root = Path(__file__).resolve().parents[2]
        seeder = TourismSeeder(project_root)
        result = seeder.run(dry_run=True)
        assert result == 0

    def test_run_artisan_file_not_found(self):
        project_root = Path(__file__).resolve().parents[2] / "non_existent_directory"
        seeder = TourismSeeder(project_root)
        result = seeder.run()
        assert result == 2

    def test_run_php_not_found(self):
        project_root = Path(__file__).resolve().parents[2]
        seeder = TourismSeeder(project_root, php_executable="nonexistent_php")
        result = seeder.run()
        assert result == 127

class TestScanner:
    def test_scan_with_valid_directory(self):
        project_root = Path(__file__).resolve().parents[2]
        scanner = Scanner(project_root)
        result = scanner.scan()
        assert isinstance(result, list)

    def test_scan_with_invalid_directory(self):
        project_root = Path(__file__).resolve().parents[2] / "non_existent_directory"
        scanner = Scanner(project_root)
        result = scanner.scan()
        assert result == []
