<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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
    $this->get(route('admin.support.tickets.show', 201))->assertOk();
    $this->get(route('admin.support.refunds'))->assertOk();
});

test('admin BI reports render with status 200', function () {
    $this->get(route('admin.reports.sales'))->assertOk();
    $this->get(route('admin.reports.orders'))->assertOk();
    $this->get(route('admin.reports.inventory'))->assertOk();
    $this->get(route('admin.reports.delivery-sla'))->assertOk();
    $this->get(route('admin.reports.customers'))->assertOk();
});

test('admin roles and permission routes render with status 200', function () {
    $this->get(route('admin.roles.index'))->assertOk();
    $this->get(route('admin.roles.permissions'))->assertOk();
    $this->get(route('admin.roles.admin-users'))->assertOk();
    $this->get(route('admin.roles.show', 1))->assertOk();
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
