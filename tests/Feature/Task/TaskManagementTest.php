<?php

namespace Tests\Feature\Task;

use App\Models\Administrator;
use App\Models\Employee;
use App\Models\SystemLog;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use InteractsWithTasks;
    use RefreshDatabase;

    private Administrator $admin;

    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareTaskEnvironment();

        $this->admin = $this->makeAdministrator();
        $this->employee = $this->makeEmployee($this->admin);
    }

    public function test_uncompleted_task_cannot_be_deleted(): void
    {
        $task = $this->makeTask($this->admin, $this->employee, ['completed' => false]);

        $this->actingAs($this->admin)
            ->delete(route('tasks.delete', $task))
            ->assertRedirect()
            ->assertSessionHas('message_error');

        $this->assertNull(Task::find($task->id)->deleted_at);
        $this->assertFalse(SystemLog::where('actions', 'like', '%deleted%')->exists());
    }

    public function test_completed_task_is_soft_deleted_and_logged(): void
    {
        $task = $this->makeTask($this->admin, $this->employee, ['completed' => true]);

        $this->actingAs($this->admin)
            ->delete(route('tasks.delete', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('message_success');

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
        $this->assertDatabaseHas('system_logs', [
            'admin_id' => $this->admin->id,
            'status_code' => 200,
        ]);
    }

    public function test_toggle_active_flips_status_and_logs_disabled(): void
    {
        $task = $this->makeTask($this->admin, $this->employee, ['is_active' => true]);

        $this->actingAs($this->admin)
            ->post(route('tasks.set.active', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertFalse(Task::find($task->id)->is_active);
        $this->assertDatabaseHas('system_logs', [
            'admin_id' => $this->admin->id,
            'actions' => 'Task has been disabled with id: '.$task->id,
            'status_code' => 200,
        ]);
    }

    public function test_toggle_completed_flips_status(): void
    {
        $task = $this->makeTask($this->admin, $this->employee, ['completed' => false]);

        $this->actingAs($this->admin)
            ->patch(route('tasks.complete', $task))
            ->assertRedirect();

        $this->assertTrue(Task::find($task->id)->completed);
    }

    public function test_task_list_query_count_does_not_grow_with_the_number_of_tasks(): void
    {
        $this->makeTask($this->admin, $this->employee);
        $this->makeTask($this->admin, $this->employee);

        $fewTasks = $this->countQueriesForTaskList();

        for ($i = 0; $i < 8; $i++) {
            $this->makeTask($this->admin, $this->makeEmployee($this->admin));
        }

        $manyTasks = $this->countQueriesForTaskList();

        $this->assertSame($fewTasks, $manyTasks);
    }

    /**
     * Count only employee lookups by primary key: the N+1 risk for the task list.
     * Eager loading runs one `employees`.`id` IN (...) query; lazy loading runs one per task.
     * Other queries on the page (layout, dashboard counts) do not depend on the number of tasks.
     */
    private function countQueriesForTaskList(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($this->admin)->get(route('tasks.index'))->assertOk();

        $employeeQueries = collect(DB::getQueryLog())
            ->filter(fn (array $query): bool => str_contains($query['query'], '`employees`.`id`'))
            ->count();
        DB::disableQueryLog();

        return $employeeQueries;
    }
}
