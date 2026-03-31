<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class MyOrdersController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.product')->orderBy('created_at', 'desc')->paginate(12);
        return view('myorders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.product');
        return view('myorders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        $this->authorize('update', $order);

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Solo se pueden cancelar pedidos pendientes.');
        }

        foreach ($order->items as $item) {
            $p = $item->product;
            if ($p) {
                $p->quantity += $item->quantity;
                $p->save();
            }
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('success', 'Pedido cancelado.');
    }
}