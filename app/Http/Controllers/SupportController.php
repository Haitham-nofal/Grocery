<?php

namespace App\Http\Controllers;

use App\Http\Resources\SupportCollection;
use App\Models\FrequentlyAskedQuestion;

class SupportController extends Controller
{
    public function index(): SupportCollection
    {
        $frequentlyAskedQuestions = FrequentlyAskedQuestion::query()
            ->orderBy('id')
            ->get();

        return SupportCollection::make($frequentlyAskedQuestions);
    }
}
