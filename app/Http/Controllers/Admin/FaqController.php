<?php

namespace App\Http\Controllers\Admin;

use App\Factories\Admin\FaqFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function __construct(
        protected FaqFactory $faqFactory
    ) {}

    /**
     * Display a listing of FAQs.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $faqs = $this->faqFactory->paginate(15, $search);

        return view('admin.faqs.index', compact('faqs', 'search'));
    }

    /**
     * Show the form for creating a new FAQ.
     */
    public function create(): View
    {
        return view('admin.faqs.create');
    }

    /**
     * Store a newly created FAQ in storage.
     */
    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $this->faqFactory->create($request->validated());

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ question created successfully.');
    }

    /**
     * Show the form for editing the specified FAQ.
     */
    public function edit(int $id): View
    {
        $faq = $this->faqFactory->find($id);

        return view('admin.faqs.edit', compact('faq'));
    }

    /**
     * Update the specified FAQ in storage.
     */
    public function update(UpdateFaqRequest $request, int $id): RedirectResponse
    {
        $this->faqFactory->update($id, $request->validated());

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ question updated successfully.');
    }

    /**
     * Remove the specified FAQ from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->faqFactory->delete($id);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ question deleted successfully.');
    }
}
