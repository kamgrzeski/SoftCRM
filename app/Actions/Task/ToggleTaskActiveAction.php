<?php

namespace App\Actions\Task;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class ToggleTaskActiveAction
{
    /**
     * Flip the active status of the given task and write a system log entry.
     *
     * The status is flipped on the server because the frontend toggle does not send a value.
     */
    public function handle(Task $task, Administrator $administrator): void
    {
        DB::transaction(function () use ($task): void {
            $task->update(['is_active' => ! $task->is_active]);
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        $state = $task->is_active ? 'enabled' : 'disabled';

        StoreSystemLogJob::dispatchSync('Task has been '.$state.' with id: '.$task->id, 200, $administrator->id);
    }
}
