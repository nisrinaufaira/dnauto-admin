<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentProof;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentProof::with(['order.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest('uploaded_at')->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function verify($id)
    {
        $payment = PaymentProof::with('order')->findOrFail($id);
        
        $payment->status = 'verified';
        $payment->verified_at = now();
        $payment->save();

        // Update order payment status
        $order = $payment->order;
        if ($payment->payment_type === 'dp') {
            $order->dp_paid = true;
        } elseif ($payment->payment_type === 'full') {
            $order->full_paid = true;
        } elseif ($payment->payment_type === 'remaining') {
            $order->full_paid = true;
        }
        $order->save();

        // Send notification
        Notification::create([
            'user_id' => $order->user_id,
            'title' => 'Pembayaran Terverifikasi',
            'message' => "Pembayaran untuk pesanan {$order->invoice_number} telah terverifikasi",
            'type' => 'payment',
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required',
        ]);

        $payment = PaymentProof::with('order')->findOrFail($id);
        
        $payment->status = 'rejected';
        $payment->notes = $request->notes;
        $payment->save();

        // Send notification
        Notification::create([
            'user_id' => $payment->order->user_id,
            'title' => 'Pembayaran Ditolak',
            'message' => "Pembayaran untuk pesanan {$payment->order->invoice_number} ditolak. Alasan: {$request->notes}",
            'type' => 'payment',
        ]);

        return redirect()->back()->with('success', 'Pembayaran ditolak');
    }
}