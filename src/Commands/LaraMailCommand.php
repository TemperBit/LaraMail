<?php

namespace TemperBit\LaraMail\Commands;

use Illuminate\Console\Command;

class LaraMailCommand extends Command
{
    public $signature = 'laramail';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
