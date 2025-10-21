<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckCodeQualityCommand extends Command
{
    protected $signature = 'qa';

    protected $description = 'Run Pint and Larastan for code quality check';

    public function handle(): int
    {
        $commands = [
            './vendor/bin/pint',
            './vendor/bin/phpstan analyse --memory-limit=2G',
        ];

        foreach ($commands as $command) {
            $this->info("Running: {$command}");

            $process = proc_open(
                $command,
                [
                    0 => ['pipe', 'r'],
                    1 => STDOUT,
                    2 => STDERR,
                ],
                $pipes
            );

            if (is_resource($process)) {
                fclose($pipes[0]);
                $exitCode = proc_close($process);

                if ($exitCode !== 0) {
                    $this->error("Command failed: {$command}");

                    return self::FAILURE;
                }
            } else {
                $this->error("Failed to run: {$command}");

                return self::FAILURE;
            }
        }

        $this->info('✅ Code style and static analysis passed successfully!');

        return self::SUCCESS;
    }
}
