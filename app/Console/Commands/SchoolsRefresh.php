<?php

namespace App\Console\Commands;

use App\Support\ConsoleSchools;
use Illuminate\Console\Command;

class SchoolsRefresh extends Command
{
    protected $signature = 'schools:refresh';

    protected $description = 'Bring in the schools registered in the Viteschool console.';

    public function handle(): int
    {
        if ($problem = ConsoleSchools::tryRefresh()) {
            $this->error($problem.' The website keeps showing the schools it has.');

            return self::FAILURE;
        }
        $this->info('The schools are up to date with the console.');

        return self::SUCCESS;
    }
}
