<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HalconEvidence3Test extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndUsers(): array
    {
        $adminRoleId = DB::table('roles')->insertGetId([
            'department_name' => 'Administrator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $salesRoleId = DB::table('roles')->insertGetId([
            'department_name' => 'Sales',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $warehouseRoleId = DB::table('roles')->insertGetId([
            'department_name' => 'Warehouse',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $routeRoleId = DB::table('roles')->insertGetId([
            'department_name' => 'Route',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $purchasingRoleId = DB::table('roles')->insertGetId([
            'department_name' => 'Purchasing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $passwordHash = Hash::make('HalconPass2026!');

        $adminId = DB::table('users')->insertGetId([
            'role_id' => $adminRoleId,
            'username' => 'admin_test',
            'email' => 'admin@halcon.test',
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $salesId = DB::table('users')->insertGetId([
            'role_id' => $salesRoleId,
            'username' => 'sales_test',
            'email' => 'sales@halcon.test',
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $warehouseId = DB::table('users')->insertGetId([
            'role_id' => $warehouseRoleId,
            'username' => 'warehouse_test',
            'email' => 'warehouse@halcon.test',
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $routeId = DB::table('users')->insertGetId([
            'role_id' => $routeRoleId,
            'username' => 'route_test',
            'email' => 'route@halcon.test',
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $purchasingId = DB::table('users')->insertGetId([
            'role_id' => $purchasingRoleId,
            'username' => 'purchasing_test',
            'email' => 'purchasing@halcon.test',
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return compact('adminId', 'salesId', 'warehouseId', 'routeId', 'purchasingId');
    }

    public function test_complete_order_lifecycle_and_public_tracking(): void
    {
        $users = $this->seedRolesAndUsers();

        // 1. Sales crea orden -> inicia en Ordered
        $this->actingAs(\App\Models\User::find($users['salesId']))
            ->post('/admin/orders', [
                'invoice_number' => 'INV-2026-901',
                'customer_number' => 1,
                'company_name' => 'Constructora Halcon SA',
                'fiscal_info' => 'CHA980512ABC',
                'order_date' => '2026-12-01 10:00:00',
                'delivery_address' => 'Av. Principal 100',
                'notes' => 'Initial order',
            ])
            ->assertRedirect('/dashboard/orders');

        $order = DB::table('orders')->where('invoice_number', 'INV-2026-901')->first();
        $this->assertNotNull($order);
        $this->assertEquals('Ordered', $order->current_status);

        // Consulta pública muestra Ordered
        $this->getJson('/api/track-order?customer_number=1&invoice_number=INV-2026-901')
            ->assertStatus(200)
            ->assertJsonPath('status', 'Ordered');

        // 2. Warehouse pasa a In process
        $this->actingAs(\App\Models\User::find($users['warehouseId']))
            ->put("/admin/orders/{$order->id}", [
                'current_status' => 'In process',
                'notes' => 'Preparing materials',
            ])
            ->assertRedirect('/dashboard/orders');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'current_status' => 'In process',
        ]);

        // 3. Paso a In route y luego Route marca Delivered
        $this->actingAs(\App\Models\User::find($users['routeId']))
            ->put("/admin/orders/{$order->id}", [
                'current_status' => 'In route',
                'notes' => 'Dispatched',
            ])
            ->assertRedirect('/dashboard/orders');

        $this->actingAs(\App\Models\User::find($users['routeId']))
            ->put("/admin/orders/{$order->id}", [
                'current_status' => 'Delivered',
                'notes' => 'Delivered to client',
            ])
            ->assertRedirect('/dashboard/orders');

        // 4. Consulta pública muestra Delivered
        $this->getJson('/api/track-order?customer_number=1&invoice_number=INV-2026-901')
            ->assertStatus(200)
            ->assertJsonPath('status', 'Delivered');
    }

    public function test_search_filter_logical_delete_and_restore(): void
    {
        $users = $this->seedRolesAndUsers();
        $salesUser = \App\Models\User::find($users['salesId']);

        $this->actingAs($salesUser)->post('/admin/orders', [
            'invoice_number' => 'INV-2026-902',
            'customer_number' => 2,
            'company_name' => 'Logistica Norte',
            'fiscal_info' => null,
            'order_date' => '2026-12-01 11:00:00',
            'delivery_address' => 'Calle Industrial 45',
            'notes' => 'Test filter & soft delete',
        ]);

        $order = DB::table('orders')->where('invoice_number', 'INV-2026-902')->first();

        // Filtro por invoice_number y status
        $this->actingAs($salesUser)
            ->get('/dashboard/orders?invoice_number=INV-2026-902&status=Ordered')
            ->assertStatus(200)
            ->assertSee('INV-2026-902');

        // Borrado lógico
        $this->actingAs($salesUser)
            ->delete("/admin/orders/{$order->id}")
            ->assertRedirect('/dashboard/orders');

        $this->assertNotNull(DB::table('orders')->where('id', $order->id)->value('deleted_at'));

        // No aparece en búsqueda pública activa
        $this->getJson('/api/track-order?customer_number=2&invoice_number=INV-2026-902')
            ->assertStatus(404);

        // Restaurar orden
        $this->actingAs($salesUser)
            ->patch("/admin/orders/{$order->id}/restore")
            ->assertRedirect('/dashboard/deleted-orders');

        $this->assertNull(DB::table('orders')->where('id', $order->id)->value('deleted_at'));
    }

    public function test_role_permissions_and_api_initial_status_rule(): void
    {
        $users = $this->seedRolesAndUsers();

        // Purchasing no puede acceder a /dashboard/users (403)
        $this->actingAs(\App\Models\User::find($users['purchasingId']))
            ->get('/dashboard/users')
            ->assertStatus(403);

        // API fuerza estado inicial 'Ordered' aunque envíen otro estado
        $customerId = DB::table('customers')->insertGetId([
            'company_name' => 'Cliente API',
            'delivery_address' => 'Av. API 10',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/orders', [
            'invoice_number' => 'INV-API-001',
            'customer_number' => $customerId,
            'created_by_user_id' => $users['salesId'],
            'order_date' => '2026-12-01 12:00:00',
            'current_status' => 'Delivered',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('current_status', 'Ordered');
    }
}
