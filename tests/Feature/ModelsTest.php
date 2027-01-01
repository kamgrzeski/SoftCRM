<?php

namespace Tests\Feature;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Employee;
use App\Models\Setting;
use App\Models\SystemLog;
use App\Models\Task;
use App\Queries\SettingQueries;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    use RefreshDatabase;

    private Administrator $admin;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Administrator::factory()->create();
        $this->client = Client::factory()->create(['admin_id' => $this->admin->id]);
    }

    public function test_company_deals_are_scoped_by_company_id(): void
    {
        $company = Company::factory()->create(['client_id' => $this->client->id, 'admin_id' => $this->admin->id]);
        $otherCompany = Company::factory()->create(['client_id' => $this->client->id, 'admin_id' => $this->admin->id]);

        Deal::factory()->create(['company_id' => $company->id, 'admin_id' => $this->admin->id]);
        Deal::factory()->create(['company_id' => $otherCompany->id, 'admin_id' => $this->admin->id]);

        $this->assertCount(1, $company->deals()->get());
        $this->assertSame($company->id, $company->deals()->first()->company_id);
    }

    public function test_employee_has_no_companies_relation(): void
    {
        $this->assertFalse(method_exists(Employee::class, 'companies'));
        $this->assertFalse(method_exists(Company::class, 'employee'));
        $this->assertFalse(method_exists(Employee::class, 'deal'));
    }

    public function test_system_log_can_be_created_outside_http_request(): void
    {
        $log = SystemLog::create([
            'admin_id' => $this->admin->id,
            'actions' => 'test',
            'status_code' => 201,
            'date' => now(),
            'ip_address' => '127.0.0.1',
            'city' => null,
            'country' => null,
        ]);

        $this->assertDatabaseHas('system_logs', ['id' => $log->id, 'ip_address' => '127.0.0.1']);
    }

    public function test_administrator_role_type_is_not_mass_assignable(): void
    {
        $admin = Administrator::create([
            'name' => 'x',
            'email' => 'x@example.com',
            'password' => Hash::make('secret'),
            'role_type' => RoleType::ADMIN_TYPE,
        ]);

        $this->assertSame(RoleType::USER_TYPE, $admin->fresh()->role_type);
    }

    public function test_administrator_role_type_and_password_casts(): void
    {
        $admin = Administrator::factory()->create(['role_type' => RoleType::ADMIN_TYPE->value]);

        $this->assertInstanceOf(RoleType::class, $admin->fresh()->role_type);
        $this->assertSame(RoleType::ADMIN_TYPE, $admin->fresh()->role_type);
    }

    public function test_boolean_casts_on_flags(): void
    {
        $task = Task::factory()->create(['completed' => 1, 'is_active' => 0, 'employee_id' => Employee::factory()->create([
            'client_id' => $this->client->id, 'admin_id' => $this->admin->id,
        ])->id, 'admin_id' => $this->admin->id]);

        $task = $task->fresh();
        $this->assertTrue($task->completed);
        $this->assertFalse($task->is_active);
    }

    public function test_pagination_size_falls_back_to_default_when_setting_missing(): void
    {
        Setting::query()->where('key', 'pagination_size')->delete();

        $this->assertSame(10, SettingQueries::getPaginationSize());
    }

    public function test_pagination_size_reads_setting_value(): void
    {
        DB::table('settings')->insert(['key' => 'pagination_size', 'value' => '25']);

        $this->assertSame(25, SettingQueries::getPaginationSize());
    }
}
