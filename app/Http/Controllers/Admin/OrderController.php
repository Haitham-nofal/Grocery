<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $fulfillment = $request->query('fulfillment', 'all');
        $search = $request->query('search');

        $orders = Order::with(['user', 'payments'])
            ->latest('id')
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($fulfillment && $fulfillment !== 'all', function ($query) use ($fulfillment) {
                $query->where('fulfillment_type', $fulfillment);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', '=', "{$search}")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', '=', "{$search}");
                        });
                });
            })
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'fulfillment', 'search'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'address', 'coupon', 'items.product', 'deliveries.user', 'payments']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();

        $order->status = $validated['status'];
        $order->save();

        return back()->with('success', "Order #{$order->id} status updated to {$validated['status']}.");
    }
}
