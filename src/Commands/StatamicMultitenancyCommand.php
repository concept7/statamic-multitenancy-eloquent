<?php

namespace Concept7\StatamicMultitenancy\Commands;

use Illuminate\Console\Command;

class StatamicMultitenancyCommand extends Command
{
    public $signature = 'statamic-multitenancy-eloquent';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
