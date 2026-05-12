<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessBatchJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    protected $ids;

    public function __construct($ids)
    {
        $this->ids = $ids;
    }

    public function handle(): void
    {
        DB::table('test_records')
            ->whereIn('id', $this->ids)
            ->update(['status' => false]);
    }
}