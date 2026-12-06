<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke invoice ini.');
        }

        $order->load(['user', 'items.variant.product', 'payment.paymentMethod', 'shipment.shippingMethod']);

        $pdf = Pdf::loadView('pdf.invoice', compact('order'))->setPaper('a4', 'portrait');
        return $pdf->download('Invoice-' . $order->order_number . '.pdf');
    }
}
