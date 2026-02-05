<?php

namespace Soap\Judge0\Commands;

use Illuminate\Console\Command;

class Judge0Command extends Command
{
    public $signature = 'laravel-judge0';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
