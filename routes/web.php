<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MyOrdersController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccesoController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUsuariosController;
use App\Http\Controllers\Admin\MembresiaController;
use App\Http\Controllers\Admin\UserMembresiaController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\UserMembresiaController as UserMembresiasUsuario;

// Home: redirige a login si no está autenticado, o al dashboard si ya lo está
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth routes (login/register/etc.)
require __DIR__ . '/auth.php';

// Dashboard for authenticated users
Route::get('/dashboard', [UserDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Validación de QR (Pública o protegida según necesites, aquí la dejé pública para el escáner)
Route::post('/validar-qr', function (Request $request) {
    try {
        $data = decrypt($request->token);
        if (now()->timestamp > $data['expira']) {
            return response()->json(['ok' => false, 'mensaje' => 'QR expirado']);
        }
        return response()->json([
            'ok' => true,
            'mensaje' => 'Permitir acceso al gimnasio'
        ]);
    } catch (\Exception $e) {
        return response()->json(['ok' => false, 'mensaje' => 'QR inválido']);
    }
});

Route::get('/acceso/validar', [AccesoController::class, 'validar'])->name('acceso.validar');


// Routes that require authentication
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Products (public listings)
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Cart
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('cart/buy-now/{product}', [CartController::class, 'buyNow'])->name('cart.buyNow');
    Route::post('cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::post('cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // My orders
    Route::get('myorders', [MyOrdersController::class, 'index'])->name('myorders.index');
    Route::get('myorders/{order}', [MyOrdersController::class, 'show'])->name('myorders.show');
    Route::post('myorders/{order}/cancel', [MyOrdersController::class, 'cancel'])->name('myorders.cancel');
        // Checkout general para productos y membresías
        Route::get('checkout', function (Request $request) {
            // Recibe ?type=product|membresia y el id, o id=cart para todo el carrito
            $type = $request->query('type');
            $id = $request->query('id');
            $quantity = $request->query('quantity', 1);
            if ($id === 'cart') {
                $cart = session()->get('cart', []);
                if (empty($cart)) abort(404);
                $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
                return view('checkout', [
                    'type' => 'cart',
                    'cart' => $cart,
                    'total' => $total,
                ]);
            } elseif ($type === 'product') {
                $item = \App\Models\Product::find($id);
                if (!$item) abort(404);
                return view('checkout', [
                    'type' => 'product',
                    'item' => $item,
                    'quantity' => $quantity,
                ]);
            } elseif ($type === 'membresia') {
                $item = \App\Models\Membresia::find($id);
                if (!$item) abort(404);
                return view('checkout', [
                    'type' => 'membresia',
                    'item' => $item,
                    'quantity' => 1,
                ]);
            } else {
                abort(404);
            }
        })->name('checkout');
});

Route::middleware('auth')
    ->prefix('usuario')
    ->name('usuario.')
    ->group(function () {

    // Membresías del Usuario
    Route::get('/membresias', [UserMembresiasUsuario::class, 'index'])->name('membresias.index');
    // Redirigir adquisición de membresía al checkout
    Route::post('/membresias/adquirir/{membresia}', function($membresiaId) {
        return redirect()->route('checkout', ['type' => 'membresia', 'id' => $membresiaId]);
    })->name('membresias.adquirir');
    Route::get('/membresias/historial', [UserMembresiasUsuario::class, 'historial'])->name('membresias.historial');

    // Generación de QR
    Route::get('/qr-token', function () {
        $user = auth()->user();
        if (!$user->membresiaActiva) { // Asegúrate de tener esta relación/accesors en el modelo User
            abort(403); 
        }
        return response()->json([
            'token' => encrypt([
                'user_id' => $user->id,
                'expira' => now()->addSeconds(30)->timestamp
            ])
        ]);
    })->name('qr.token');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products management
    Route::get('products', [ProductController::class, 'adminIndex'])->name('products.index');
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('products', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}', [ProductController::class, 'adminShow'])->name('products.show');
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::match(['POST','PUT','PATCH'], 'products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Gestión de Membresías (CRUD)
    Route::resource('membresias', MembresiaController::class);

    // Gestión de Usuarios (Clientes)
    Route::get('/usuarios-activos', [AdminUsuariosController::class, 'index'])->name('usuarios_activos'); // Corregí el nombre de la ruta para que coincida con tu sidebar
    Route::delete('/usuarios/{user}', [AdminUsuariosController::class, 'destroy'])->name('usuarios.destroy');

    // Asignación de Membresías a Usuarios
        // (Nota: Tenías rutas duplicadas para user-membresia, dejé las lógicas)
    Route::post('/asignar-membresia', [UserMembresiaController::class, 'store'])->name('membresias.asignar');
    Route::post('/cancelar-membresia/{id}', [UserMembresiaController::class, 'cancelar'])->name('membresias.cancelar');

    // Horarios
    Route::resource('horarios', HorarioController::class);
    Route::post('horarios/{horario}/cerrar', [HorarioController::class, 'toggleCerrar'])->name('horarios.cerrar');
    Route::post('horarios/{horario}/especial', [HorarioController::class, 'toggleEspecial'])->name('horarios.especial');

    // Orders (simple admin listing and finalize action)
    Route::get('orders', function () {
        $orders = \App\Models\Order::paginate(15);
        return view('admin.orders.index', compact('orders'));
    })->name('orders.index');

    Route::get('orders/{order}', function (\App\Models\Order $order) {
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    })->name('orders.show');

    Route::post('orders/{order}/finalize', function (\App\Models\Order $order) {
        $order->status = 'finalized';
        $order->save();
        return redirect()->back()->with('success', 'Pedido finalizado');
    })->name('orders.finalize');

    Route::post('orders/{order}/cancel', function (\App\Models\Order $order) {
        // Restock items
        foreach ($order->items as $item) {
            $p = $item->product;
            if ($p) {
                $p->quantity += $item->quantity;
                $p->save();
            }
        }

        $order->status = 'cancelled';
        $order->save();
        return redirect()->back()->with('success', 'Pedido cancelado');
    })->name('orders.cancel');
});

// Procesar pago del checkout (productos, carrito o membresías)
Route::post('/checkout', function (Request $request) {
    $type = $request->input('type');
    $id = $request->input('id');
    $quantity = (int) $request->input('quantity', 1);
    $user = auth()->user();
    if (!$user) return redirect()->route('login');

    if ($id === 'cart' || $type === 'cart') {
        $cart = session()->get('cart', []);
        if (empty($cart)) return back()->with('error', 'El carrito está vacío.');
        \DB::beginTransaction();
        try {
            $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
            $order = \App\Models\Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'finalized',
            ]);
            foreach ($cart as $item) {
                $product = \App\Models\Product::lockForUpdate()->find($item['id']);
                if (!$product) throw new \Exception("Producto no existe: {$item['id']}");
                if ($product->quantity < $item['quantity']) throw new \Exception("Stock insuficiente para {$product->name}");
                $product->quantity -= $item['quantity'];
                $product->save();
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }
            \DB::commit();
            session()->forget('cart');
            return redirect()->route('myorders.index')->with('success', 'Pago realizado y pedido creado.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Error al procesar el pago: ' . $e->getMessage());
        }
    } elseif ($type === 'product') {
        $product = \App\Models\Product::find($id);
        if (!$product) abort(404);
        if ($product->quantity < $quantity) {
            return back()->with('error', 'Stock insuficiente.');
        }
        \DB::beginTransaction();
        try {
            $total = $product->price * $quantity;
            $order = \App\Models\Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'finalized',
            ]);
            $product->quantity -= $quantity;
            $product->save();
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'subtotal' => $total,
            ]);
            \DB::commit();
            return redirect()->route('myorders.index')->with('success', 'Pago realizado y pedido creado.');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'Error al procesar el pago: ' . $e->getMessage());
        }
    } elseif ($type === 'membresia') {
        $membresia = \App\Models\Membresia::find($id);
        if (!$membresia) abort(404);
        if ($user->membresiaActiva) {
            return back()->with('error', 'Ya tienes una membresía activa.');
        }
        $fechaInicio = now();
        $fechaFin = $fechaInicio->copy()->addDays($membresia->duracion_dias);
        \App\Models\UserMembresia::where('user_id', $user->id)
            ->where('estado', 'activa')
            ->update(['estado' => 'inactiva']);
        \App\Models\UserMembresia::create([
            'user_id' => $user->id,
            'membresia_id' => $membresia->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => 'activa',
        ]);
        return redirect()->route('usuario.membresias.index')->with('success', 'Pago realizado y membresía activada.');
    } else {
        abort(404);
    }
})->middleware('auth')->name('checkout.process');
