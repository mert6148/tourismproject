<?php

declare(strict_types=1);

namespace App\Http\Controller;

final class Controller
{
    private string $projectRoot;
    private string $buildDirectory;
    private string $cmakeExecutable;

    public function __construct()
    {
        $this->projectRoot = dirname(__DIR__, 3);
        $this->buildDirectory = $this->projectRoot . DIRECTORY_SEPARATOR
            . 'build' . DIRECTORY_SEPARATOR . 'php-cmake';
        $configuredCMake = getenv('CMAKE_EXECUTABLE');
        $this->cmakeExecutable = $configuredCMake !== false && $configuredCMake !== ''
            ? $configuredCMake
            : 'cmake';
    }

    /**
     * Run a supported project build action.
     *
     * @param list<string> $arguments
     */
    public function run(array $arguments): int
    {
        $action = $arguments[1] ?? 'help';

        if (count($arguments) > 2) {
            fwrite(STDERR, "Error: unexpected arguments.\n");
            $this->printUsage();
            return 2;
        }

        switch ($action) {
            case 'help':
            case '--help':
            case '-h':
                $this->printUsage();
                return 0;
            case 'configure':
                return $this->configure();
            case 'build':
                return $this->build();
            case 'test':
                return $this->test();
            case 'all':
                $status = $this->build();
                return $status === 0 ? $this->runTests() : $status;
            default:
                fwrite(STDERR, "Error: unknown action '{$action}'.\n");
                $this->printUsage();
                return 2;
        }
    }

    private function configure(): int
    {
        $command = [
            $this->cmakeExecutable,
            '-S',
            $this->projectRoot,
            '-B',
            $this->buildDirectory,
        ];
        if (PHP_OS_FAMILY !== 'Windows') {
            $command[] = '-DCMAKE_BUILD_TYPE=Release';
        }

        return $this->runProcess($command);
    }

    private function build(): int
    {
        $status = $this->configure();
        if ($status !== 0) {
            return $status;
        }

        return $this->runProcess([
            $this->cmakeExecutable,
            '--build',
            $this->buildDirectory,
            '--config',
            'Release',
        ]);
    }

    private function test(): int
    {
        $status = $this->build();
        return $status === 0 ? $this->runTests() : $status;
    }

    private function runTests(): int
    {
        return $this->runProcess([
            'ctest',
            '--test-dir',
            $this->buildDirectory,
            '-C',
            'Release',
            '--output-on-failure',
        ]);
    }

    /**
     * @param list<string> $command
     */
    private function runProcess(array $command): int
    {
        $descriptors = [
            0 => STDIN,
            1 => STDOUT,
            2 => STDERR,
        ];

        $process = proc_open(
            $command,
            $descriptors,
            $pipes,
            $this->projectRoot,
            null,
            ['bypass_shell' => true]
        );

        if (!is_resource($process)) {
            fwrite(STDERR, "Error: could not start the requested build command.\n");
            return 1;
        }

        return proc_close($process);
    }

    private function printUsage(): void
    {
        fwrite(STDOUT, "PHP CMake controller for mdcompiler\n\n");
        fwrite(STDOUT, "Usage: php app/Http/Controller/Controller.php <action>\n\n");
        fwrite(STDOUT, "Actions:\n");
        fwrite(STDOUT, "  configure  Configure the existing CMake project\n");
        fwrite(STDOUT, "  build      Configure and build Release targets\n");
        fwrite(STDOUT, "  test       Configure, build, and run CTest\n");
        fwrite(STDOUT, "  all        Build and run CTest\n\n");
        fwrite(STDOUT, "Build directory: {$this->buildDirectory}\n");
        fwrite(STDOUT, "Set CMAKE_EXECUTABLE to use a non-default CMake executable.\n");
    }
}

$scriptPath = isset($_SERVER['SCRIPT_FILENAME'])
    ? realpath($_SERVER['SCRIPT_FILENAME'])
    : false;
if (PHP_SAPI === 'cli' && $scriptPath !== false && $scriptPath === realpath(__FILE__)) {
    exit((new Controller())->run($argv));
}
