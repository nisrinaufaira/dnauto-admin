<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentProof;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;

class UserPaymentController extends Controller
{
    protected $storage;

    public function __construct(SupabaseStorageService $storage)
    {
        $this->storage = $storage;
    }

    public function uploadProof(Request $request, $orderId)
    {
        $request->validate([
            'payment_type' => 'required|in:dp,full,remaining',
            'proof' => 'required|image|max:5120', // max 5MB
        ]);

        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);

        // Upload to Supabase (or local storage as fallback)
        $upload = $this->storage->upload(
            $request->file('proof'),
            'payments/' . $order->order_id . '_' . time() . '_' . $request->file('proof')->getClientOriginalName()
        );

        if ($upload['success']) {
            PaymentProof::create([
                'order_id' => $order->order_id,
                'payment_type' => $request->payment_type,
                'proof_url' => $upload['url'],
                'proof_path' => $upload['path'],
                'uploaded_at' => now(),
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload');
        }

        return redirect()->back()->with('error', 'Gagal upload bukti pembayaran');
    }
}
