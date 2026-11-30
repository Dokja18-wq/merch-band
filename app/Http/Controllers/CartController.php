<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if (! $product->in_stock) {
            return back()->with('error', 'Produk ini sedang habis stok.');
        }

        $data = $request->validate([
            'size'     => 'nullable|string',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $cart = session('cart', []);
        $key  = $product->id . '_' . ($data['size'] ?? 'one');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = min($cart[$key]['quantity'] + $data['quantity'], 10);
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'band_name'  => $product->band_name,
                'price'      => $product->price,
                'size'       => $data['size'] ?? null,
                'image'      => $product->image_url,
                'quantity'   => $data['quantity'],
            ];
        }

        session(['cart' => $cart]);
        return back()->with('success', '"' . $product->name . '" berhasil ditambahkan ke keranjang.');
    }

    public function remove($key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function checkoutForm()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Keranjang kosong.');

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        return view('cart.checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Keranjang kosong.');

        $data = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'notes'            => 'nullable|string|max:500',
        ]);

        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        $order = Order::create([
            'order_number'     => 'MB-' . strtoupper(Str::random(8)),
            'user_id'          => auth()->id(),
            'customer_name'    => $data['customer_name'],
            'customer_email'   => $data['customer_email'],
            'customer_phone'   => $data['customer_phone'],
            'shipping_address' => $data['shipping_address'],
            'notes'            => $data['notes'] ?? null,
            'is_guest'         => ! auth()->check(),
            'total_amount'     => $total,
            'status'           => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'size'         => $item['size'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'],
                'subtotal'     => $item['price'] * $item['quantity'],
            ]);

            Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
        }

        session()->forget('cart');

        if (! auth()->check()) {
            $guestOrders = session('guest_orders', []);
            $guestOrders[] = $order->order_number;
            session(['guest_orders' => array_unique($guestOrders)]);
        }

        return redirect()->route('order.success', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function orderSuccess($orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        return view('cart.success', compact('order'));
    }

    public function myOrders()
    {
        if (auth()->check()) {
            $orders = Order::with('items.product')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);
        } else {
            $guestOrders = session('guest_orders', []);
            $orders = Order::with('items.product')
                ->whereIn('order_number', $guestOrders)
                ->latest()
                ->paginate(10);
        }

        return view('cart.my-orders', compact('orders'));
    }
}
