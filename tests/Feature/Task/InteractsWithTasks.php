<?php

namespace Tests\Feature\Task;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Shared helpers for task feature tests.
 */
trait InteractsWithTasks
{
    /**
     * Seed the pagination setting and fake the external GeoIP lookup used by system logs.
     */
    protected function prepareTaskEnvironment(): void
    {
        DB::table('settings')->insert([
            ['key' => 'pagination_size', 'value' => '20', 'description' => 'pagination size', 'created_at' => now()],
        ]);

        Http::fake(['ipwho.is/*' => Http::response(['success' => false], 200)]);
    }

    protected function makeAdministrator(RoleType $roleType = RoleType::USER_TYPE): Administrator
    {
        return Administrator::factory()->create(['role_type' => $roleType]);
    }

    protected function makeEmployee(Administrator $admin): Employee
    {
        $client = Client::factory()->create(['admin_id' => $admin->id]);

        return Employee::factory()->create([
            'client_id' => $client->id,
            'admin_id' => $admin->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function makeTask(Administrator $owner, Employee $employee, array $attributes = []): Task
    {
        $task = new Task;
        $task->fill(array_merge([
            'name' => 'Sample task',
            'employee_id' => $employee->id,
            'duration' => 3,
            'is_active' => true,
            'completed' => false,
        ], $attributes));
        $task->admin_id = $owner->id;
        $task->save();

        return $task;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validTaskPayload(Employee $employee, array $overrides = []): array
    {
        return array_merge([
            'name' => 'New task',
            'employee_id' => $employee->id,
            'duration' => 5,
        ], $overrides);
    }
}
