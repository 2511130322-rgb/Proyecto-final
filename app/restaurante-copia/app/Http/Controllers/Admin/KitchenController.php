<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->with(['table', 'user', 'details'])
            ->whereIn('status', ['pendiente', 'en_preparacion', 'listo'])
            ->orderByRaw("FIELD(status, 'pendiente', 'en_preparacion', 'listo')")
            ->oldest('order_date')
            ->oldest('id')
            ->get();

        return view('admin.kitchen.index', [
            'orders' => $orders,
            'pending' => $orders->where('status', 'pendiente'),
            'preparing' => $orders->where('status', 'en_preparacion'),
            'ready' => $orders->where('status', 'listo'),
            'statuses' => OrderController::statuses(),
            'statusColors' => OrderController::statusColors(),
        ]);
    }
}
