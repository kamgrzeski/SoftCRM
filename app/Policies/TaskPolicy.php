<?php

namespace App\Policies;

use App\Models\Administrator;
use App\Models\Task;

/**
 * Class TaskPolicy
 *
 * Access rules for task records.
 *
 * Any authenticated administrator may open the task list, view task details and create tasks.
 * Changing a task (update, delete, toggling active/completed status) is limited to the administrator
 * who created it (admin_id). To change this policy, adjust the canManage() method only.
 */
class TaskPolicy
{
    /**
     * Determine whether the administrator can open the task list.
     */
    public function viewAny(Administrator $administrator): bool
    {
        return true;
    }

    /**
     * Determine whether the administrator can view the task details.
     */
    public function view(Administrator $administrator, Task $task): bool
    {
        return true;
    }

    /**
     * Determine whether the administrator can create a task.
     */
    public function create(Administrator $administrator): bool
    {
        return true;
    }

    /**
     * Determine whether the administrator can update the task.
     */
    public function update(Administrator $administrator, Task $task): bool
    {
        return $this->canManage($administrator, $task);
    }

    /**
     * Determine whether the administrator can delete the task.
     */
    public function delete(Administrator $administrator, Task $task): bool
    {
        return $this->canManage($administrator, $task);
    }

    /**
     * Determine whether the administrator can change the active status of the task.
     */
    public function toggleActive(Administrator $administrator, Task $task): bool
    {
        return $this->canManage($administrator, $task);
    }

    /**
     * Determine whether the administrator can change the completed status of the task.
     */
    public function toggleCompleted(Administrator $administrator, Task $task): bool
    {
        return $this->canManage($administrator, $task);
    }

    /**
     * Only the administrator who created the task may change it.
     */
    private function canManage(Administrator $administrator, Task $task): bool
    {
        return (int) $task->admin_id === $administrator->id;
    }
}
