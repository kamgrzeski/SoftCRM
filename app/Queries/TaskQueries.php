<?php

namespace App\Queries;

use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Class TasksQueries
 *
 * Query class for handling operations related to the TasksModel.
 */
class TaskQueries
{
    /**
     * Get paginated list of tasks.
     */
    public static function getPaginate(): LengthAwarePaginator
    {
        return Task::with('employee')
            ->orderByDesc('id')
            ->paginate(SettingQueries::getPaginationSize());
    }

    /**
     * Get the count of all tasks.
     */
    public static function countAll(): int
    {
        return Task::count();
    }

    /**
     * Get the count of all completed tasks.
     */
    public static function getCountCompleted(): int
    {
        return Task::where('completed', '=', 1)
            ->count();
    }

    /**
     * Get the count of all uncompleted tasks.
     */
    public static function getAllUncompletedTasks(): int
    {
        return Task::where('completed', '=', 0)
            ->count();
    }

    /**
     * Get the count of tasks assigned to a specific employee.
     *
     * @param  mixed  $id  The ID of the employee.
     */
    public static function getEmployeesTaskCount(mixed $id): int
    {
        return Task::where('employee_id', $id)->count();
    }

    /**
     *  Get the count of tasks assigned to a specific project.
     */
    public static function getAllForFormat(): Collection
    {
        return Task::all()->sortBy('created_at', 0, true)->slice(0, 5);
    }

    /**
     * Format tasks for display.
     */
    public static function formatTasks(): array
    {
        return Task::get()->map(function ($task) {
            $nameTask = Str::limit($task->name, 70);

            return [
                'id' => $task->id,
                'name' => $nameTask,
                'duration' => $task->duration,
                'created_at' => $task->created_at,
            ];
        })->toArray();
    }
}
