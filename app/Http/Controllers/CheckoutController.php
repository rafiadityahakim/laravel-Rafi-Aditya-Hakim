<?php

namespace App\Http\Controllers;

use App\Events\CheckoutCompleted;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // Buat order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total'   => $request->total,
            'status'  => 'pending',
        ]);

        // Simpan items order (sesuaikan dengan struktur tabelmu)
        // ...

        // Tembak Event
        CheckoutCompleted::dispatch($order);

        return response()->json(['message' => 'Checkout berhasil!', 'order' => $order]);
    }
}
