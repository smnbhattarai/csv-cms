<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class CompanyImportJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $duplicateRecordIds, public array $recordsToCreate)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->duplicateRecordIds !== []) {
            try {
                DB::beginTransaction();
                foreach ($this->duplicateRecordIds as $duplicateRecordId) {
                    DB::table('companies')->where('id', $duplicateRecordId)->increment('repeat_count');
                }
                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                Log::error($e->getMessage());
            }
        }

        if ($this->recordsToCreate !== []) {
            DB::table('companies')->insert($this->recordsToCreate);
        }
    }
}
