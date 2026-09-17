<?php

use App\Factories\Admin\SupportTicketFactory;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    (new RoleSeeder)->run();
    $this->admin = User::factory()->create(['id' => 1, 'email' => 'admin@example.com']);
    $this->admin->assignRole('admin');

    $this->agent = User::factory()->create(['id' => 2, 'name' => 'Agent Sarah', 'email' => 'agent@example.com']);
    $this->agent->assignRole('support_agent');

    $this->customer = User::factory()->create(['id' => 3, 'name' => 'Ahmed Customer', 'phone' => '+201001112233']);
    $this->customer->assignRole('customer');
});

test('admin can view support tickets list with metrics', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Late delivery inquiry',
        'priority' => 'high',
    ], 'My order is 30 minutes late.');

    $response = $this->get(route('admin.support.tickets'));

    $response->assertOk();
    $response->assertSee('Customer Support Helpdesk');
    $response->assertSee('Late delivery inquiry');
    $response->assertSee('Ahmed Customer');
    $response->assertSee('High');
});

test('admin can filter support tickets by status, priority, and search', function () {
    $factory = app(SupportTicketFactory::class);

    $ticket1 = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Damaged eggs in delivery box',
        'priority' => 'urgent',
    ]);

    $ticket2 = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'General invoice question',
        'priority' => 'low',
    ]);
    $ticket2->update(['status' => 'resolved']);

    // Filter by open status
    $response = $this->get(route('admin.support.tickets', ['status' => 'open']));
    $response->assertOk();
    $response->assertSee('Damaged eggs in delivery box');
    $response->assertDontSee('General invoice question');

    // Filter by priority
    $responsePriority = $this->get(route('admin.support.tickets', ['priority' => 'urgent']));
    $responsePriority->assertOk();
    $responsePriority->assertSee('Damaged eggs in delivery box');

    // Search by subject
    $responseSearch = $this->get(route('admin.support.tickets', ['search' => 'invoice']));
    $responseSearch->assertOk();
    $responseSearch->assertSee('General invoice question');
    $responseSearch->assertDontSee('Damaged eggs in delivery box');
});

test('admin can view a single ticket with customer details and conversation messages', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Missing apples',
        'priority' => 'medium',
    ], 'Hello, my bag arrived without the apples.');

    $factory->addReply($ticket->id, $this->agent->id, 'agent', 'Hello! We are looking into this for you.');

    $response = $this->get(route('admin.support.tickets.show', $ticket->id));

    $response->assertOk();
    $response->assertSee('Missing apples');
    $response->assertSee('Ahmed Customer');
    $response->assertSee('+201001112233');
    $response->assertSee('Hello, my bag arrived without the apples.');
    $response->assertSee('Hello! We are looking into this for you.');
});

test('support agent can post a reply to customer and update ticket status', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Wrong item received',
        'priority' => 'high',
    ], 'I got milk instead of yogurt.');

    $this->actingAs($this->agent);

    $response = $this->post(route('admin.support.tickets.reply', $ticket->id), [
        'message' => 'We have dispatched the correct yogurt package right now!',
        'status' => 'resolved',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Reply sent to customer successfully.');

    $this->assertDatabaseHas('support_ticket_messages', [
        'support_ticket_id' => $ticket->id,
        'user_id' => $this->agent->id,
        'sender_type' => 'agent',
        'message' => 'We have dispatched the correct yogurt package right now!',
    ]);

    $ticket->refresh();
    expect($ticket->status)->toBe('resolved');
    expect($ticket->resolved_at)->not->toBeNull();
});

test('admin can assign a ticket to a support agent', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Courier dispute',
        'priority' => 'medium',
    ]);

    $response = $this->patch(route('admin.support.tickets.assign', $ticket->id), [
        'agent_id' => $this->agent->id,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Ticket assignment updated successfully.');

    $ticket->refresh();
    expect($ticket->assigned_to)->toBe($this->agent->id);
    expect($ticket->assignedAgent->name)->toBe('Agent Sarah');
});

test('admin can escalate a ticket to urgent operations manager priority', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Major order disaster',
        'priority' => 'low',
    ]);

    $this->actingAs($this->admin);

    $response = $this->patch(route('admin.support.tickets.escalate', $ticket->id), [
        'reason' => 'Customer requested compensation exceeding agent limit.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $ticket->refresh();
    expect($ticket->status)->toBe('escalated');
    expect($ticket->priority)->toBe('urgent');
    expect($ticket->escalated_at)->not->toBeNull();

    $this->assertDatabaseHas('support_ticket_messages', [
        'support_ticket_id' => $ticket->id,
        'message' => '⚠️ Issue escalated: Customer requested compensation exceeding agent limit.',
    ]);
});

test('ticket detects breached SLA when due time passes', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Overdue ticket',
        'priority' => 'urgent',
    ]);

    // Force SLA to past
    $ticket->update(['sla_due_at' => now()->subMinutes(30)]);

    expect($ticket->isSlaBreached())->toBeTrue();
    expect($ticket->sla_status['status'])->toBe('breached');

    // Breached filter includes it
    $results = $factory->paginate(['status' => 'breached']);
    expect($results->pluck('id'))->toContain($ticket->id);
});

test('admin can update ticket status with response note', function () {
    $factory = app(SupportTicketFactory::class);
    $ticket = $factory->createTicket([
        'user_id' => $this->customer->id,
        'subject' => 'Status test',
    ]);

    $response = $this->patch(route('admin.support.tickets.status.update', $ticket->id), [
        'status' => 'in_progress',
        'response_message' => 'Checking with warehouse supervisor.',
    ]);

    $response->assertRedirect();
    $ticket->refresh();
    expect($ticket->status)->toBe('in_progress');

    $this->assertDatabaseHas('support_ticket_messages', [
        'support_ticket_id' => $ticket->id,
        'message' => 'Checking with warehouse supervisor.',
    ]);
});
