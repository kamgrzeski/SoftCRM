<?php

namespace Tests\Feature\Task;

use App\Models\Administrator;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskValidationTest extends TestCase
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

    public function test_valid_payload_creates_task_owned_by_the_administrator(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $this->validTaskPayload($this->employee))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('message_success');

        $this->assertDatabaseHas('tasks', [
            'name' => 'New task',
            'employee_id' => $this->employee->id,
            'admin_id' => $this->admin->id,
        ]);
    }

    public function test_employee_id_is_required(): void
    {
        $payload = $this->validTaskPayload($this->employee);
        unset($payload['employee_id']);

        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $payload)
            ->assertSessionHasErrors('employee_id');
    }

    public function test_employee_id_must_exist(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $this->validTaskPayload($this->employee, ['employee_id' => 999999]))
            ->assertSessionHasErrors('employee_id');
    }

    public function test_soft_deleted_employee_is_rejected(): void
    {
        $this->employee->delete();

        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $this->validTaskPayload($this->employee))
            ->assertSessionHasErrors('employee_id');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_duration_must_be_a_non_negative_integer(): void
    {
        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $this->validTaskPayload($this->employee, ['duration' => -1]))
            ->assertSessionHasErrors('duration');

        $this->actingAs($this->admin)
            ->post(route('tasks.store'), $this->validTaskPayload($this->employee, ['duration' => 'abc']))
            ->assertSessionHasErrors('duration');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_update_uses_the_same_rules(): void
    {
        $task = $this->makeTask($this->admin, $this->employee);

        $this->actingAs($this->admin)
            ->put(route('tasks.update', $task), $this->validTaskPayload($this->employee, ['employee_id' => 999999, 'duration' => -5]))
            ->assertSessionHasErrors(['employee_id', 'duration']);

        $this->assertSame('Sample task', Task::find($task->id)->name);
    }
}
