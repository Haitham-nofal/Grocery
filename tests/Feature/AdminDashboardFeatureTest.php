<?php

use App\Factories\Admin\SupportTicketFactory;
use App\Models\DeliveryPartnerProfile;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\SupportAgentProfile;
use App\Models\User;
use Database\Seeders\CouponSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    (new RoleSeeder)->run();
    $admin = User::factory()->create(['id' => 1]);
    $admin->assignRole('admin');
});

test('admin overview dashboard responds with status 200', function () {
    $response = $this->get(route('admin.dashboard'));
    $response->assertOk();
    $response->assertSee('Grocery+ Real-time Dispatch', false);
});

test('admin catalog routes render with status 200', function () {
    $this->get(route('admin.catalog.products.index'))->assertOk();
    $this->get(route('admin.catalog.products.create'))->assertOk();
    $this->get(route('admin.catalog.inventory.index'))->assertOk();
    $this->get(route('admin.catalog.inventory.low-stock'))->assertOk();
    $this->get(route('admin.catalog.pricing.index'))->assertOk();
});

test('admin category routes render with status 200', function () {
    $this->get(route('admin.categories.index'))->assertOk();
    $this->get(route('admin.categories.create'))->assertOk();
    $this->get(route('admin.categories.subcategories'))->assertOk();
});

test('admin order routes render with status 200', function () {
    $this->get(route('admin.orders.index'))->assertOk();
    (new CouponSeeder)->run();
    $user = User::first();
    $couponId = DB::table('coupons')->value('id');
    $addressId = DB::table('addresses')->insertGetId([
        'user_id' => $user->id,
        'label' => 'Home',
        'address' => 'Test Address',
        'city' => 'Cairo',
        'provenance' => 'Cairo',
        'postal_code' => '12345',
        'is_default' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('order')->insert([
        'id' => 1042,
        'user_id' => $user->id,
        'address_id' => $addressId,
        'coupon_id' => $couponId,
        'subtotal' => 100,
        'delivery_fee' => 20,
        'total' => 120,
        'status' => 'pending',
    ]);
    $this->get(route('admin.orders.show', 1042))->assertOk();
});

test('admin delivery fleet routes render with status 200', function () {
    $this->get(route('admin.deliveries.overview'))->assertOk();
    $this->get(route('admin.deliveries.partners'))->assertOk();
    $this->get(route('admin.deliveries.live'))->assertOk();
    $this->get(route('admin.deliveries.assignments'))->assertOk();
    $this->get(route('admin.deliveries.sla-performance'))->assertOk();
    $this->get(route('admin.deliveries.history'))->assertOk();
});

test('admin coupon and promotion routes render with status 200', function () {
    $this->get(route('admin.coupons.index'))->assertOk();
    $this->get(route('admin.coupons.create'))->assertOk();
    $this->get(route('admin.coupons.promotions'))->assertOk();
});

test('admin user management routes render with status 200', function () {
    $this->get(route('admin.users.index'))->assertOk();
    $this->get(route('admin.users.customers'))->assertOk();
    $this->get(route('admin.users.delivery-partners'))->assertOk();
    $this->get(route('admin.users.support-agents'))->assertOk();
    $this->get(route('admin.users.admins'))->assertOk();
    $this->get(route('admin.users.show', 1))->assertOk();
});

test('admin support and AI routes render with status 200', function () {
    $this->get(route('admin.support.overview'))->assertOk();
    $this->get(route('admin.support.ai'))->assertOk();
    $this->get(route('admin.support.handoffs'))->assertOk();
    $this->get(route('admin.support.tickets'))->assertOk();

    $ticket = app(SupportTicketFactory::class)->createTicket([
        'user_id' => 1,
        'subject' => 'Test support inquiry',
    ]);

    $this->get(route('admin.support.tickets.show', $ticket->id))->assertOk();
    $this->get(route('admin.support.refunds'))->assertOk();
});

test('admin BI reports render with status 200', function () {
    $this->get(route('admin.reports.sales'))->assertOk();
    $this->get(route('admin.reports.orders'))->assertOk();
    $this->get(route('admin.reports.inventory'))->assertOk();
    $this->get(route('admin.reports.delivery-sla'))->assertOk();
    $this->get(route('admin.reports.customers'))->assertOk();
});

test('admin roles routes render with status 200', function () {
    $this->get(route('admin.roles.index'))->assertOk();
    $this->get(route('admin.roles.create'))->assertOk();
    $this->get(route('admin.roles.show', 1))->assertOk();
    $this->get(route('admin.roles.edit', 1))->assertOk();
    $this->get('/admin/roles/999999')->assertNotFound();
});

test('admin can create, update, and delete custom roles', function () {
    // 1. Create custom role
    $storeResponse = $this->post(route('admin.roles.store'), [
        'name' => 'editor',
        'permissions' => ['orders.view', 'products.view'],
    ]);
    $storeResponse->assertRedirect(route('admin.roles.index'));
    $this->assertDatabaseHas('roles', ['name' => 'editor']);

    $role = Role::findByName('editor');
    expect($role->hasPermissionTo('orders.view'))->toBeTrue();

    // 2. Update role
    $updateResponse = $this->put(route('admin.roles.update', $role->id), [
        'name' => 'senior_editor',
        'permissions' => ['orders.view'],
    ]);
    $updateResponse->assertRedirect(route('admin.roles.index'));
    $this->assertDatabaseHas('roles', ['name' => 'senior_editor']);
    $this->assertDatabaseMissing('roles', ['name' => 'editor']);

    $updatedRole = Role::findByName('senior_editor');
    expect($updatedRole->hasPermissionTo('orders.view'))->toBeTrue();
    expect($updatedRole->hasPermissionTo('products.view'))->toBeFalse();

    // 3. Delete role
    $deleteResponse = $this->delete(route('admin.roles.destroy', $updatedRole->id));
    $deleteResponse->assertRedirect(route('admin.roles.index'));
    $this->assertDatabaseMissing('roles', ['name' => 'senior_editor']);
});

test('protected system roles cannot be deleted', function () {
    $adminRole = Role::findByName('admin');
    expect($adminRole->is_system)->toBeTrue();

    $deleteResponse = $this->delete(route('admin.roles.destroy', $adminRole->id));
    $deleteResponse->assertRedirect(route('admin.roles.index'));
    $deleteResponse->assertSessionHas('error');
    $this->assertDatabaseHas('roles', ['name' => 'admin']);
});

test('admin can assign and change user roles', function () {
    $user = User::factory()->create();
    $user->assignRole('customer');
    expect($user->hasRole('customer'))->toBeTrue();

    $supportRole = Role::findByName('support_agent');

    $response = $this->from(route('admin.users.show', $user->id))
        ->put(route('admin.users.update', $user->id), [
            'role_id' => $supportRole->id,
        ]);

    $response->assertRedirect(route('admin.users.show', $user->id));
    $user->refresh();
    expect($user->hasRole('support_agent'))->toBeTrue();
    expect($user->hasRole('customer'))->toBeFalse();
});

test('super admin bypasses all authorization gate checks via Gate::before', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Admin passes even completely new or unassigned permissions
    expect(Gate::forUser($admin)->allows('any.future.permission'))->toBeTrue();

    $customer = User::factory()->create();
    $customer->assignRole('customer');
    expect(Gate::forUser($customer)->allows('any.future.permission'))->toBeFalse();
});

test('admin configuration settings render with status 200', function () {
    $this->get(route('admin.settings.general'))->assertOk();
    $this->get(route('admin.settings.store'))->assertOk();
    $this->get(route('admin.settings.delivery'))->assertOk();
    $this->get(route('admin.settings.tax'))->assertOk();
    $this->get(route('admin.settings.notifications'))->assertOk();
    $this->get(route('admin.settings.security'))->assertOk();
    $this->get(route('admin.settings.mfa'))->assertOk();
    $this->get(route('admin.settings.email'))->assertOk();
    $this->get(route('admin.settings.sms'))->assertOk();
});

test('admin promotional banners crud works seamlessly with file storage', function () {
    Storage::fake('public');

    // 1. Index
    $this->get(route('admin.promotions.index'))->assertOk();

    // 2. Create form
    $this->get(route('admin.promotions.create'))->assertOk();

    // 3. Store with uploaded image file
    $file = UploadedFile::fake()->image('banner.jpg', 800, 400);
    $response = $this->post(route('admin.promotions.store'), [
        'title' => 'Fresh Deals of the Day',
        'subtitle' => 'Get up to 50% discount on fresh greens',
        'button_text' => 'Shop Fresh',
        'link' => '/admin/catalog/pricing',
        'image' => $file,
        'active' => 1,
        'sort_order' => 1,
    ]);
    $response->assertRedirect(route('admin.promotions.index'));
    $this->assertDatabaseHas('promotions', [
        'title' => 'Fresh Deals of the Day',
        'button_text' => 'Shop Fresh',
        'link' => '/admin/catalog/pricing',
    ]);

    $banner = Promotion::where('title', 'Fresh Deals of the Day')->firstOrFail();
    $this->assertNotNull($banner->image_path);
    Storage::disk('public')->assertExists($banner->image_path);
    $this->assertStringContainsString('storage/promotions/', $banner->image_url);

    // 4. Edit form
    $this->get(route('admin.promotions.edit', $banner->id))->assertOk();

    // 5. Update with replaced image file
    $oldImagePath = $banner->image_path;
    $newFile = UploadedFile::fake()->image('updated_banner.png', 800, 400);
    $updateResponse = $this->put(route('admin.promotions.update', $banner->id), [
        'title' => 'Updated Fresh Deals',
        'subtitle' => 'Discount extended',
        'button_text' => 'Explore',
        'link' => '/admin/catalog/products',
        'image' => $newFile,
        'active' => 0,
        'sort_order' => 5,
    ]);
    $updateResponse->assertRedirect(route('admin.promotions.index'));
    $banner->refresh();

    $this->assertDatabaseHas('promotions', [
        'id' => $banner->id,
        'title' => 'Updated Fresh Deals',
        'link' => '/admin/catalog/products',
        'active' => 0,
    ]);
    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($banner->image_path);

    // 6. Delete (removes record & cleans up file from storage)
    $storedPath = $banner->image_path;
    $deleteResponse = $this->delete(route('admin.promotions.destroy', $banner->id));
    $deleteResponse->assertRedirect(route('admin.promotions.index'));
    $this->assertDatabaseMissing('promotions', [
        'id' => $banner->id,
    ]);
    Storage::disk('public')->assertMissing($storedPath);
});

test('delivery partner and support agent profiles maintain 1-to-1 relationships with user', function () {
    $deliveryUser = User::factory()->create();
    $deliveryUser->assignRole('delivery_partner');
    $deliveryProfile = DeliveryPartnerProfile::factory()->create([
        'user_id' => $deliveryUser->id,
        'vehicle_type' => 'motorcycle',
        'license_number' => 'DL-998877',
    ]);

    $supportUser = User::factory()->create();
    $supportUser->assignRole('support_agent');
    $supportProfile = SupportAgentProfile::factory()->create([
        'user_id' => $supportUser->id,
        'department' => 'complaints',
        'internal_extension' => 'EXT-5001',
    ]);

    expect($deliveryUser->deliveryProfile)->not->toBeNull()
        ->and($deliveryUser->deliveryProfile->vehicle_type)->toBe('motorcycle')
        ->and($deliveryProfile->user->id)->toBe($deliveryUser->id);

    expect($supportUser->supportProfile)->not->toBeNull()
        ->and($supportUser->supportProfile->department)->toBe('complaints')
        ->and($supportProfile->user->id)->toBe($supportUser->id);
});

test('admin can create a new support agent with profile', function () {
    $response = $this->post(route('admin.users.support-agents.store'), [
        'name' => 'Sara Support Specialist',
        'email' => 'sara.spec@grocery.test',
        'phone' => '01012345678',
        'password' => 'secret123',
        'department' => 'complaints',
        'max_concurrent_chats' => 5,
        'status' => 'available',
        'shift_start' => '08:00',
        'shift_end' => '16:00',
        'internal_extension' => 'EXT-305',
    ]);

    $response->assertRedirect(route('admin.users.support-agents'));
    $this->assertDatabaseHas('users', [
        'email' => 'sara.spec@grocery.test',
        'name' => 'Sara Support Specialist',
    ]);

    $agent = User::where('email', 'sara.spec@grocery.test')->first();
    expect($agent->supportProfile)->not->toBeNull()
        ->and($agent->supportProfile->department)->toBe('complaints')
        ->and($agent->supportProfile->internal_extension)->toBe('EXT-305');
});

test('admin can create a new delivery partner with profile', function () {
    $response = $this->post(route('admin.users.delivery-partners.store'), [
        'name' => 'Hassan Speed Courier',
        'email' => 'hassan.courier@grocery.test',
        'phone' => '01198765432',
        'password' => 'secret123',
        'vehicle_type' => 'motorcycle',
        'vehicle_plate_number' => 'EGY-5544',
        'license_number' => 'DL-990011',
        'national_id' => '29801011234567',
        'current_zone' => 'New Cairo - Tagamoa',
        'availability_status' => 'available',
    ]);

    $response->assertRedirect(route('admin.users.delivery-partners'));
    $this->assertDatabaseHas('users', [
        'email' => 'hassan.courier@grocery.test',
        'name' => 'Hassan Speed Courier',
    ]);

    $driver = User::where('email', 'hassan.courier@grocery.test')->first();
    expect($driver->deliveryProfile)->not->toBeNull()
        ->and($driver->deliveryProfile->vehicle_type)->toBe('motorcycle')
        ->and($driver->deliveryProfile->vehicle_plate_number)->toBe('EGY-5544');
});

test('user show page renders dynamically tailored content based on role', function () {
    // 1. Customer
    $customer = User::factory()->create(['name' => 'Customer John']);
    $customer->assignRole('customer');
    $resCust = $this->get(route('admin.users.show', $customer->id));
    $resCust->assertOk();
    $resCust->assertSee('Customer John', false);
    $resCust->assertSee('Saved Delivery Addresses', false);
    $resCust->assertSee('Recent Orders History', false);

    // 2. Delivery Partner
    $driver = User::factory()->create(['name' => 'Driver Captain']);
    $driver->assignRole('delivery_partner');
    DeliveryPartnerProfile::factory()->create([
        'user_id' => $driver->id,
        'vehicle_type' => 'motorcycle',
        'vehicle_plate_number' => 'MOP-9988',
        'current_zone' => 'Maadi Central',
    ]);
    $resDriver = $this->get(route('admin.users.show', $driver->id));
    $resDriver->assertOk();
    $resDriver->assertSee('Fleet Courier Profile Details', false);
    $resDriver->assertSee('MOP-9988', false);
    $resDriver->assertSee('Recent Deliveries & Assignments', false);

    // 3. Support Agent
    $agent = User::factory()->create(['name' => 'Agent Omnia']);
    $agent->assignRole('support_agent');
    SupportAgentProfile::factory()->create([
        'user_id' => $agent->id,
        'department' => 'billing',
        'internal_extension' => 'EXT-999',
    ]);
    $resAgent = $this->get(route('admin.users.show', $agent->id));
    $resAgent->assertOk();
    $resAgent->assertSee('Support Agent Desk Details', false);
    $resAgent->assertSee('EXT-999', false);
    $resAgent->assertSee('Handled Support Tickets', false);
});
