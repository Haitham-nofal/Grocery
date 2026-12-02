<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\FrequentlyAskedQuestion;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    use ApiJsonTrait;

    /**
     * Display a listing of the frequently asked questions.
     */
    public function index(Request $request)
    {
       $faq= FrequentlyAskedQuestion::all();

        return $this->successApiTrait(
            FaqResource::collection($faq),
            'FAQs retrieved successfully'
        );

}
}
