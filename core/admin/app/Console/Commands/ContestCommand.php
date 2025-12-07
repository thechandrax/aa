<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ContestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:contest-winner';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate contest winners and change contest status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /**
         * At first, we will change the status of the contest to running and completed.
         * Because we need to check the status of the contest.
         */
        \App\Jobs\ContestChangeStatusJob::dispatchSync();
    }
}
