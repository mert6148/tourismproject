import os
import random
import csv
import string
from zipfile import Path
from database.scanner import Scanner

class dbscanner:
    def __init__(self, project_root):
        self.project_root = project_root
        self.scanner = Scanner(project_root)

    def scan_and_save(self, output_file):
        results = self.scanner.scan()
        with open(output_file, 'w', newline='') as csvfile:
            writer = csv.writer(csvfile)
            writer.writerow(['File Path', 'File Size', 'Last Modified'])
            for file_info in results:
                writer.writerow([file_info['path'], file_info['size'], file_info['last_modified']])

    def random_string(self, length=10):
        letters = string.ascii_lowercase
        return ''.join(random.choice(letters) for i in range(length))

class TestDBScanner:
    def test_scan_and_save(self, tmp_path):
        project_root = tmp_path / "test_project"
        project_root.mkdir()
        (project_root / "test_file.txt").write_text("Test content")

        scanner = dbscanner(project_root)
        output_file = tmp_path / "output.csv"
        scanner.scan_and_save(output_file)

        assert output_file.is_file()
        with open(output_file, 'r') as csvfile:
            reader = csv.reader(csvfile)
            rows = list(reader)
            assert rows[0] == ['File Path', 'File Size', 'Last Modified']
            assert len(rows) == 2  # Header + one file entry

    def test_random_string(self):
        scanner = dbscanner(Path('.'))
        random_str = scanner.random_string(15)
        assert len(random_str) == 15
        assert all(c in string.ascii_lowercase for c in random_str)
