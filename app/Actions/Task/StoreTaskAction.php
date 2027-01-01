<?php

namespace App\Actions\Task;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class StoreTaskAction
{
    /**
     * Create a new task owned by the given administrator and write a system log entry.
     *
     * @param  array<string, mixed>  $data  Validated task attributes.
     */
    public function handle(array $data, Administrator $administrator): Task
    {
        $task = DB::transaction(function () use ($data, $administrator): Task {
            $task = new Task;
            $task->fill($data);
            $task->admin_id = $administrator->id;
            $task->save();

            return $task;
        });

        // Logged after commit: the GeoIP lookup is an HTTP call and must not hold the transaction or roll back the task.
        StoreSystemLogJob::dispatchSync('Task has been added.', 201, $administrator->id);

        return $task;
    }
}
