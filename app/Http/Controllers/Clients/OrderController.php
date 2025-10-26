<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function showOrder($id)
    {
        $order = Order::with(['orderItems.product', 'user', 'shippingAddress', 'payment'])->findOrFail($id);
        $userId = Auth::id();

        $reviewedProductIds = Review::where('user_id', Auth::id())
        ->pluck('product_id')
        ->toArray();

        // dd($order);
        return view('clients.pages.order-detail', compact('order', 'reviewedProductIds'));
    }

    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)
        ->where('user_id', Auth::id())
        ->where('status', 'pending')
        ->firstOrFail();

        foreach($order->orderItems as $item)
        {
            $item->product->increment('stock',$item->quantity);
        }

        //Thay đổi trạng thái => cancel
        $order->update(['status' => 'canceled']);

        return redirect()->back()->with('success', 'Đơn hàng đã được hủy thành công và sản phẩm được hoàn kho.');
    }

    public function completedOrder($id)
    {
        $order = Order::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->where('status', 'processing')
                    ->firstOrFail();
    
        $order->update(['status' => 'completed']);
        
        //cập nhật bảng payments
        $payment = $order->payment;
        if($payment){
            $payment->update([
                'status' => 'completed',
                'paid_at' => now(),
            ]);
        } else {
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'cash',
                'amount' => $order->total_price,
                'status' => 'completed',
                'paid_at' => now(),
            ]);
        }

        toastr()->success('Đã nhận đơn hàng thành công! Bạn có thể đánh giá đơn hàng này ');
        return redirect()->back();
    }
}
