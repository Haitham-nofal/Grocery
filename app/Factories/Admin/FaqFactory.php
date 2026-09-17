<?php

namespace App\Factories\Admin;

use App\Models\FrequentlyAskedQuestion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class FaqFactory
{
    /**
     * Get all FAQs ordered by most recently updated.
     */
    public function all(): Collection
    {
        return FrequentlyAskedQuestion::query()->latest()->get();
    }

    /**
     * Get paginated FAQs with optional search filtering on question and answer.
     */
    public function paginate(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        $query = FrequentlyAskedQuestion::query();

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Find an FAQ by ID or fail.
     */
    public function find(int $id): FrequentlyAskedQuestion
    {
        return FrequentlyAskedQuestion::query()->findOrFail($id);
    }

    /**
     * Create and persist a new FAQ in the database.
     */
    public function create(array $attributes): FrequentlyAskedQuestion
    {
        return FrequentlyAskedQuestion::query()->create([
            'question' => $attributes['question'],
            'answer' => $attributes['answer'],
        ]);
    }

    /**
     * Update an existing FAQ in the database.
     */
    public function update(int|FrequentlyAskedQuestion $faq, array $attributes): FrequentlyAskedQuestion
    {
        $model = $faq instanceof FrequentlyAskedQuestion ? $faq : $this->find($faq);
        $model->update([
            'question' => $attributes['question'],
            'answer' => $attributes['answer'],
        ]);

        return $model;
    }

    /**
     * Delete an FAQ from the database.
     */
    public function delete(int|FrequentlyAskedQuestion $faq): bool
    {
        $model = $faq instanceof FrequentlyAskedQuestion ? $faq : $this->find($faq);

        return (bool) $model->delete();
    }
}
