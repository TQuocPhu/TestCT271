<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems', 'shippingAddress', 'user', 'payment')->orderByDesc('id')->get();
        return view('admin.pages.orders', compact('orders'));
    }

    public function confirmStatusOrder(Request $request)
    {
        $order = Order::find($request->order_id);

        if ($order) {
            $order->status = 'processing';
            $order->save();
            return response()->json([
                'status' => true,
                'message' => 'Xác nhận đơn hàng thành công.',
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Đơn hàng không tồn tại',
        ]);
    }

    public function showOrderDetail($id)
    {
        $order = Order::with('orderItems.product', 'shippingAddress', 'user', 'payment')->find($id);
        return view('admin.pages.order-detail', compact('order'));
    }

    public function sendInvoiceEmail(Request $request)
    {
        $order = Order::with('orderItems.product', 'shippingAddress', 'user', 'payment')->find($request->order_id);
        try {
            Mail::send('admin.emails.invoice', compact('order'), function ($message) use ($order) {
                if ($order && $order->user && !empty($order->user->email)) {
                    $message->to($order->user->email)->subject('Hóa đơn của ' . $order->shippingAddress->full_name . ' đã đặt đơn hàng #' . $order->id);
                }
            });

            return response()->json([
                'status' => true,
                'message' => 'Hóa đơn đã được gửi qua email',
            ]);
        } catch (\Throwable $th) {
            // optionally log the error: \Log::error($th);
            return response()->json([
                'status' => false,
                'message' => 'Không thể gửi hóa đơn qua email. Vui lòng thử lại sau! Lỗi: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function cancelOrder(Request $request)
    {
        $order = Order::with('orderItems.product', 'shippingAddress', 'user', 'payment')->find($request->order_id);
        if ($order) {
            foreach ($order->orderItems as $item) {
                //hoàn lại đơn hàng (trả về số lượng sản phẩm)
                $item->product->increment('stock', $item->quantity);
            }
            $order->status = 'canceled';
            $order->save();

            return response()->json([
                'status' => true,
                'message' => 'Đơn hàng đã hủy thành công!.',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Đơn hàng không tồn tại',
            ]);
        }
    }
}
