<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class ReviewController extends Controller
{

    public function loadReview(Product $product)
    {
        // $product->load(['reviews.user']);
        return view('clients.components.includes.review_list', compact('product'))->render();
    }

    public function createReview(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:0|max:5',
            'comment' => 'nullable|string',
        ], [
            'product_id.required' => 'ID sản phẩm là bắt buộc.',
            'product_id.exists' => 'Sản phẩm không tồn tại.',
            'rating.required' => 'Đánh giá sao là bắt buộc.',
            'rating.integer' => 'Đánh giá sao phải là một số nguyên.',
            'rating.min' => 'Đánh giá sao phải từ 0 đến 5.',
            'rating.max' => 'Đánh giá sao phải từ 0 đến 5.',
            'comment.string' => 'Bình luận phải là một chuỗi ký tự.',
        ]);

        $review = new Review();
        $review->user_id = Auth::id();
        $review->product_id = $request->product_id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return response()->json([
            'message' => 'Đánh giá của bạn đã được gửi thành công.',
            'status' => true,
        ], 200);
    }
}
