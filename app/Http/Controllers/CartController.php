<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int)$request->input('quantity', 1));
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $qty,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0|max:9999999999',
        ]);

        $qty = max(0, (int)$request->input('quantity', 1));
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            if ($qty === 0) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id]['quantity'] = $qty;
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Producto eliminado.');
    }

    public function checkout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para comprar.');
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Carrito vacío.');
        }

        DB::beginTransaction();
        try {
            $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->find($id);
                if (!$product) {
                    throw new \Exception("Producto no existe: {$id}");
                }
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para {$product->name}");
                }
                $product->quantity -= $item['quantity'];
                $product->save();

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('myorders.index')->with('success', 'Pedido creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al crear pedido: ' . $e->getMessage());
        }
    }

    public function buyNow(Request $request, Product $product)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para comprar.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:9999999999',
        ]);

        $qty = max(1, (int)$request->input('quantity', 1));

        DB::beginTransaction();
        try {
            $product = Product::lockForUpdate()->find($product->id);
            if (!$product) {
                throw new \Exception("Producto no existe: {$product->id}");
            }
            if ($product->quantity < $qty) {
                throw new \Exception("Stock insuficiente para {$product->name}");
            }

            $total = $product->price * $qty;

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'pending',
            ]);

            $product->quantity -= $qty;
            $product->save();

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'price' => $product->price,
                'subtotal' => $total,
            ]);

            DB::commit();

            return redirect()->route('myorders.index')->with('success', 'Pedido creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al crear pedido: ' . $e->getMessage());
        }
    }
}