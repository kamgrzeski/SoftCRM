<?php

namespace App\Actions\Task;

use App\Exceptions\Task\TaskNotCompletedException;
use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class DeleteTaskAction
{
    /**
     * Soft delete the given completed task and write a system log entry.
     *
     * @throws TaskNotCompletedException When the task has not been completed yet.
     */
    public function handle(Task $task, Administrator $administrator): void
    {
        if (! $task->completed) {
            throw new TaskNotCompletedException('Task hasn\'t been completed yet.');
        }

        DB::transaction(function () use ($task): void {
            $task->delete();
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        StoreSystemLogJob::dispatchSync('Task has been deleted with id: '.$task->id, 200, $administrator->id);
    }
}
