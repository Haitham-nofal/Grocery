<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Services\Admin\OrderFulfillmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderFulfillmentService $fulfillmentService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $fulfillment = $request->query('fulfillment', 'all');
        $search = $request->query('search');

        $orders = $this->fulfillmentService->getOrders($status, $fulfillment, $search);

        return view('admin.orders.index', compact('orders', 'status', 'fulfillment'));
    }

    public function show(int $id): View
    {
        $order = $this->fulfillmentService->getOrderDetails($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $this->fulfillmentService->updateOrderStatus($id, $validated['status'], $validated['note'] ?? null);

        return back()->with('success', "Order #{$id} status updated to {$validated['status']}.");
    }
}
