<?php

use App\Factories\Admin\FaqFactory;
use App\Models\FrequentlyAskedQuestion;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    (new RoleSeeder)->run();
    $admin = User::factory()->create(['id' => 1]);
    $admin->assignRole('admin');
});

test('faq index page renders successfully and displays questions', function () {
    FrequentlyAskedQuestion::query()->create([
        'question' => 'How can I change my delivery address?',
        'answer' => 'You can change your delivery address before dispatch from order details.',
    ]);

    $response = $this->get(route('admin.faqs.index'));

    $response->assertOk();
    $response->assertSee('How can I change my delivery address?');
    $response->assertSee('FAQs Management');
});

test('faq create page renders successfully', function () {
    $response = $this->get(route('admin.faqs.create'));

    $response->assertOk();
    $response->assertSee('Add FAQ Question');
});

test('admin can store a new faq with valid data', function () {
    $payload = [
        'question' => 'What is the refund policy for damaged produce?',
        'answer' => 'We offer immediate wallet refunds or store replacements upon photo verification.',
    ];

    $response = $this->post(route('admin.faqs.store'), $payload);

    $response->assertRedirect(route('admin.faqs.index'));
    $response->assertSessionHas('success', 'FAQ question created successfully.');

    $this->assertDatabaseHas('frequently_asked_questions', [
        'question' => 'What is the refund policy for damaged produce?',
        'answer' => 'We offer immediate wallet refunds or store replacements upon photo verification.',
    ]);
});

test('storing an faq requires question and answer', function () {
    $response = $this->post(route('admin.faqs.store'), [
        'question' => '',
        'answer' => '',
    ]);

    $response->assertSessionHasErrors(['question', 'answer']);
    $this->assertDatabaseCount('frequently_asked_questions', 0);
});

test('faq edit page renders successfully', function () {
    $faq = FrequentlyAskedQuestion::query()->create([
        'question' => 'Original Question?',
        'answer' => 'Original Answer.',
    ]);

    $response = $this->get(route('admin.faqs.edit', $faq->id));

    $response->assertOk();
    $response->assertSee('Original Question?');
    $response->assertSee('Original Answer.');
});

test('admin can update an existing faq', function () {
    $faq = FrequentlyAskedQuestion::query()->create([
        'question' => 'Old Question?',
        'answer' => 'Old Answer.',
    ]);

    $response = $this->put(route('admin.faqs.update', $faq->id), [
        'question' => 'Updated Question?',
        'answer' => 'Updated Answer.',
    ]);

    $response->assertRedirect(route('admin.faqs.index'));
    $response->assertSessionHas('success', 'FAQ question updated successfully.');

    $this->assertDatabaseHas('frequently_asked_questions', [
        'id' => $faq->id,
        'question' => 'Updated Question?',
        'answer' => 'Updated Answer.',
    ]);
});

test('admin can delete an faq', function () {
    $faq = FrequentlyAskedQuestion::query()->create([
        'question' => 'Question to delete?',
        'answer' => 'Answer to delete.',
    ]);

    $response = $this->delete(route('admin.faqs.destroy', $faq->id));

    $response->assertRedirect(route('admin.faqs.index'));
    $response->assertSessionHas('success', 'FAQ question deleted successfully.');

    $this->assertDatabaseMissing('frequently_asked_questions', [
        'id' => $faq->id,
    ]);
});

test('faq factory search filters questions accurately', function () {
    FrequentlyAskedQuestion::query()->create([
        'question' => 'How to cancel order?',
        'answer' => 'Click cancel in active orders.',
    ]);

    FrequentlyAskedQuestion::query()->create([
        'question' => 'Accepted payment methods?',
        'answer' => 'Cash, Visa, and Apple Pay.',
    ]);

    $factory = app(FaqFactory::class);

    $results = $factory->paginate(10, 'cancel');
    expect($results->total())->toBe(1);
    expect($results->first()->question)->toBe('How to cancel order?');

    $resultsPayment = $factory->paginate(10, 'Apple Pay');
    expect($resultsPayment->total())->toBe(1);
    expect($resultsPayment->first()->question)->toBe('Accepted payment methods?');
});
