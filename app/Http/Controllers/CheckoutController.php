<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View; // <-- Pastikan ini ada

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout dengan ringkasan pesanan.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(): View|RedirectResponse // Bisa View atau Redirect
    {
        // 1. Ambil keranjang dari session
        $cartItems = session('cart', []);

        // 2. Jika keranjang kosong, redirect ke halaman keranjang
        if (empty($cartItems)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda kosong. Mohon tambahkan produk terlebih dahulu.');
        }

        // 3. Hitung total harga
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $priceRaw = isset($item['priceRaw']) ? (float)$item['priceRaw'] : 0;
            $totalPrice += $quantity * $priceRaw;
        }

        // 4. Kirim data ke view 'checkout'
        return view('checkout', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }


    /**
     * Menyimpan data pesanan ke database.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'courier' => 'required|string',
            'payment_method' => 'required|string', // Pastikan nama ini cocok dengan 'name' di form select
        ]);

        // 2. Ambil keranjang dari session
        $cartItems = session('cart', []);

        // Cek lagi apakah keranjang kosong (pengaman ganda)
        if (empty($cartItems)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda kosong.');
        }

        // 3. Hitung total harga (lagi)
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $priceRaw = isset($item['priceRaw']) ? (float)$item['priceRaw'] : 0;
            $totalPrice += $quantity * $priceRaw;
        }

        // 4. Buat record Order
        $order = Order::create([
            'user_id' => Auth::id(), // null jika guest
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'courier' => $validatedData['courier'],
            'payment_method' => $validatedData['payment_method'],
            'total_price' => $totalPrice,
            'status' => 'pending', // Status awal
        ]);

        // 5. Buat record Order Items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'] ?? null,
                'product_name' => $item['name'] ?? 'Nama Produk Tidak Diketahui',
                'quantity' => $item['quantity'] ?? 0,
                'price' => $item['priceRaw'] ?? 0,
                'custom_size' => $item['custom']['ukuran'] ?? null,
                'custom_chest' => $item['custom']['lingkarDada'] ?? null,
                'custom_notes' => $item['custom']['catatan'] ?? null,
            ]);
        }

        // 6. Kosongkan keranjang di session
        session()->forget('cart');

        // 7. Simpan data order terakhir (untuk halaman terima kasih)
        session()->flash('lastOrder', [ // Gunakan flash session
             'orderId' => $order->id,
             'customerName' => $order->name,
             'totalPrice' => $order->total_price
        ]);


        // 8. Redirect ke halaman sukses
        return redirect()->route('checkout.success')->with('success', 'Pesanan Anda berhasil dibuat!');
    }
}