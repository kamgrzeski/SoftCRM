<?php

namespace App\Actions\Task;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class UpdateTaskAction
{
    /**
     * Update the given task and write a system log entry.
     *
     * @param  array<string, mixed>  $data  Validated task attributes.
     */
    public function handle(Task $task, array $data, Administrator $administrator): void
    {
        DB::transaction(function () use ($task, $data): void {
            $task->update($data);
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        StoreSystemLogJob::dispatchSync('Task has been updated with id: '.$task->id, 200, $administrator->id);
    }
}
