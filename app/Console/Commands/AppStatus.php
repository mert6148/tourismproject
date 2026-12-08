<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PDOException;

class AppStatus extends Command
{
    protected $signature = 'app:status';

    protected $description = 'Show a safe, read-only summary of application health.';

    public function handle(): int
    {
        $this->line('Application: '.config('app.name'));
        $this->line('Environment: '.app()->environment());
        $this->line('Cache driver: '.config('cache.default'));
        $this->line('Application key: '.(filled(config('app.key')) ? 'configured' : '<fg=yellow>missing</>'));

        try {
            DB::connection()->select('SELECT 1');
            $this->info('Database connection: OK');
        } catch (QueryException|PDOException $exception) {
            $this->error('Database connection: FAILED');
            $this->line($exception->getMessage());

            return self::FAILURE;
        }

        return filled(config('app.key')) ? self::SUCCESS : self::FAILURE;
    }
}
