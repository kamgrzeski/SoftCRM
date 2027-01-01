<?php

namespace App\Http\Controllers\CRM;

use App\Actions\Task\DeleteTaskAction;
use App\Actions\Task\StoreTaskAction;
use App\Actions\Task\ToggleTaskActiveAction;
use App\Actions\Task\ToggleTaskCompletedAction;
use App\Actions\Task\UpdateTaskAction;
use App\Exceptions\Task\TaskNotCompletedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Administrator;
use App\Models\Task;
use App\Queries\TaskQueries;
use App\Services\EmployeesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class TasksController
 *
 * Controller for handling task-related operations in the CRM.
 */
class TasksController extends Controller
{
    private EmployeesService $employeesService;

    /**
     * TasksController constructor.
     */
    public function __construct(EmployeesService $employeesService)
    {
        $this->employeesService = $employeesService;
    }

    /**
     * Render the form for creating a new task record.
     */
    public function processRenderCreateForm(): View
    {
        $this->authorize('create', Task::class);

        return view('crm.tasks.create')->with(['employees' => $this->employeesService->loadEmployees()]);
    }

    /**
     * List all task records with pagination.
     */
    public function processListOfTasks(): View
    {
        $this->authorize('viewAny', Task::class);

        return view('crm.tasks.index')->with(['tasks' => TaskQueries::getPaginate()]);
    }

    /**
     * Show the details of a specific task record.
     */
    public function processShowTasksDetails(Task $task): View
    {
        $this->authorize('view', $task);

        return view('crm.tasks.show')->with(['task' => $task->load('employee')]);
    }

    /**
     * Render the form for updating an existing task record.
     */
    public function processRenderUpdateForm(Task $task): View
    {
        $this->authorize('update', $task);

        return view('crm.tasks.update')->with([
            'task' => $task,
            'employees' => $this->employeesService->loadEmployees(),
        ]);
    }

    /**
     * Store a new task record.
     */
    public function processStoreTask(TaskStoreRequest $request, StoreTaskAction $action): RedirectResponse
    {
        $this->authorize('create', Task::class);

        $action->handle($request->validated(), $this->currentAdministrator());

        return redirect()->route('tasks.index')->with('message_success', $this->getMessage('messages.task_store'));
    }

    /**
     * Update an existing task record.
     */
    public function processUpdateTask(TaskUpdateRequest $request, Task $task, UpdateTaskAction $action): RedirectResponse
    {
        $this->authorize('update', $task);

        $action->handle($task, $request->validated(), $this->currentAdministrator());

        return redirect()->route('tasks.index')->with('message_success', $this->getMessage('messages.task_update'));
    }

    /**
     * Delete a completed task record. Tasks that are not completed are rejected with an error message.
     */
    public function processDeleteTask(Task $task, DeleteTaskAction $action): RedirectResponse
    {
        $this->authorize('delete', $task);

        try {
            $action->handle($task, $this->currentAdministrator());
        } catch (TaskNotCompletedException) {
            return redirect()->back()->with('message_error', $this->getMessage('messages.task_uncompleted'));
        }

        return redirect()->route('tasks.index')->with('message_success', $this->getMessage('messages.task_delete'));
    }

    /**
     * Toggle the active status of a task record.
     */
    public function processTaskSetIsActive(Task $task, ToggleTaskActiveAction $action): RedirectResponse
    {
        $this->authorize('toggleActive', $task);

        $action->handle($task, $this->currentAdministrator());

        return redirect()->route('tasks.index')->with('message_success', $this->getMessage('messages.task_update'));
    }

    /**
     * Toggle the completed status of a task record.
     */
    public function processSetTaskToCompleted(Task $task, ToggleTaskCompletedAction $action): RedirectResponse
    {
        $this->authorize('toggleCompleted', $task);

        $action->handle($task, $this->currentAdministrator());

        return redirect()->back()->with('message_success', $this->getMessage('messages.task_completed'));
    }

    /**
     * Get the authenticated administrator. The route is protected by the auth middleware.
     */
    private function currentAdministrator(): Administrator
    {
        /** @var Administrator $administrator */
        $administrator = auth()->user();

        return $administrator;
    }
}
