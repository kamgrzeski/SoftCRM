<?php

namespace App\Actions\Task;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class ToggleTaskCompletedAction
{
    /**
     * Flip the completed status of the given task and write a system log entry.
     *
     * The status is flipped on the server because the frontend button does not send a value.
     */
    public function handle(Task $task, Administrator $administrator): void
    {
        DB::transaction(function () use ($task): void {
            $task->update(['completed' => ! $task->completed]);
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        $state = $task->completed ? 'completed' : 'uncompleted';

        StoreSystemLogJob::dispatchSync('Task has been '.$state.' with id: '.$task->id, 200, $administrator->id);
    }
}
