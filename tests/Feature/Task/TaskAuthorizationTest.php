<?php

namespace Tests\Feature\Task;

use App\Models\Administrator;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use InteractsWithTasks;
    use RefreshDatabase;

    private Administrator $owner;

    private Administrator $stranger;

    private Employee $employee;

    private Task $task;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareTaskEnvironment();

        $this->owner = $this->makeAdministrator();
        $this->stranger = $this->makeAdministrator();
        $this->employee = $this->makeEmployee($this->owner);
        $this->task = $this->makeTask($this->owner, $this->employee, ['name' => 'Owned task']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
    }

    public function test_any_administrator_can_open_list_create_form_and_details(): void
    {
        $this->actingAs($this->stranger)->get(route('tasks.index'))->assertOk();
        $this->actingAs($this->stranger)->get(route('tasks.create.form'))->assertOk();
        $this->actingAs($this->stranger)->get(route('tasks.view', $this->task))->assertOk();
    }

    public function test_owner_can_open_edit_form(): void
    {
        $this->actingAs($this->owner)
            ->get(route('tasks.update.form', $this->task))
            ->assertOk();
    }

    public function test_other_administrator_gets_forbidden_on_edit_form(): void
    {
        $this->actingAs($this->stranger)
            ->get(route('tasks.update.form', $this->task))
            ->assertForbidden();
    }

    public function test_other_administrator_cannot_update_delete_or_toggle_the_task(): void
    {
        $this->actingAs($this->stranger)
            ->put(route('tasks.update', $this->task), $this->validTaskPayload($this->employee, ['name' => 'Hijacked']))
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->post(route('tasks.set.active', $this->task))
            ->assertForbidden();

        $this->actingAs($this->stranger)
            ->patch(route('tasks.complete', $this->task))
            ->assertForbidden();

        $this->task->update(['completed' => true]);

        $this->actingAs($this->stranger)
            ->delete(route('tasks.delete', $this->task))
            ->assertForbidden();

        $this->assertSame('Owned task', $this->task->fresh()->name);
        $this->assertNotNull($this->task->fresh());
        $this->assertNull($this->task->fresh()->deleted_at);
    }

    public function test_owner_can_update_toggle_and_delete_the_task(): void
    {
        $this->actingAs($this->owner)
            ->put(route('tasks.update', $this->task), $this->validTaskPayload($this->employee, ['name' => 'Renamed']))
            ->assertRedirect(route('tasks.index'));

        $this->assertSame('Renamed', $this->task->fresh()->name);

        $this->actingAs($this->owner)
            ->post(route('tasks.set.active', $this->task))
            ->assertRedirect(route('tasks.index'));

        $this->assertFalse($this->task->fresh()->is_active);

        $this->actingAs($this->owner)
            ->patch(route('tasks.complete', $this->task))
            ->assertRedirect();

        $this->assertTrue($this->task->fresh()->completed);

        $this->actingAs($this->owner)
            ->delete(route('tasks.delete', $this->task))
            ->assertRedirect(route('tasks.index'));

        $this->assertSoftDeleted('tasks', ['id' => $this->task->id]);
    }
}
