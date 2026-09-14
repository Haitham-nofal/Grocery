<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountDownloadController extends Controller
{
    /**
     * Handle the incoming request to download user account data.
     */
    public function __invoke(Request $request)
    {
        $user = Auth::user();

         
        $user->load(['setting']); 

        // تجهيز البيانات المراد تصديرها في الملف
        $exportData = [
            'account_information' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            'settings' => $user->setting,
            'exported_at' => now()->toIso8601String(),
        ];

        $fileName = "user-data-{$user->id}-" . now()->format('Y-m-d') . ".json";

        // إرجاع الملف كـ Stream Download مباشر للمتصفح أو الـ Client
        return response()->streamDownload(function () use ($exportData) {
            echo json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $fileName, [
            'Content-Type' => 'application/json',
        ]);
    }
}