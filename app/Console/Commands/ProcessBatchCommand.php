<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\ProcessBatchJob;

class ProcessBatchCommand extends Command
{
    protected $signature = 'batch:process';

    protected $description = 'Process records in batches';

    public function handle()
    {
        DB::table('test_records')
            ->where('status', true)
            ->orderBy('id')
            ->chunk(25, function ($records) {

                ProcessBatchJob::dispatch(
                    $records->pluck('id')->toArray()
                )->onQueue('default');

            });

        $this->info('Batch jobs dispatched successfully.');
    }
}