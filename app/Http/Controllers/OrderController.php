<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(Package $package)
    {
        return view('order.create', compact('package'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer'],
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $user = Auth::user();

        $order = Order::create([
            'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
            'user_id' => $user->id,
            'package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'amount' => $package->price,
            'status' => 'pending',
            'metadata' => [
                'package_name' => $package->name,
            ],
        ]);

        return view('order.invoice', compact('order'));
    }

    public function show(Order $order)
    {
        return view('order.status', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->status === 'pending', 422, 'Hanya pesanan pending yang dapat dibatalkan.');

        $order->update([
            'status' => 'cancelled',
        ]);

        return redirect()->route('dashboard')->with('status', 'Pesanan berhasil dibatalkan.');
    }

    public function callback(Request $request)
    {
        return response()->json([
            'message' => 'Callback endpoint siap digunakan.',
            'payload' => $request->all(),
        ]);
    }
}
