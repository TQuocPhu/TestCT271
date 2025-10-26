<div class="ltn__utilize-menu-head">
    <span class="ltn__utilize-menu-title">Giỏ hàng</span>
    <button class="ltn__utilize-close">×</button>
</div>
@if (!empty($cartItems) && count($cartItems) > 0)
    <div class="mini-cart-product-area ltn__scrollbar">
        @php
            $subTotal = 0;
        @endphp
        @foreach ($cartItems as $item)
            @php
                $product = Auth::check() ? $item->product : \App\Models\Product::find($item['product_id']);
                $quantity = Auth::check() ? $item->quantity : $item['quantity'];
                $subTotal += $quantity * $product->price;
            @endphp
            <div class="mini-cart-item clearfix">
                <div class="mini-cart-img">
                    <a href="javascript:void(0)">
                        <img src="{{asset($product->images->first()->image ?? 'storage/uploads/products/default_product_img.jpg')}}"
                            alt="Image">
                    </a>
                    <span class="mini-cart-item-delete" data-id="{{$product->id}}">
                        <i class="icon-cancel"></i>
                    </span>
                </div>
                <div class="mini-cart-info">
                    <h6><a href="javascript:void(0)">{{$product->name}}</a></h6>
                    <span class="mini-cart-quantity">{{$quantity}} x {{number_format($product->price, 0, ',', '.')}}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mini-cart-footer">
        <div class="mini-cart-sub-total">
            <h5>Tổng tiền: <span>{{number_format($subTotal, 0, ',', '.')}} VND</span></h5>
        </div>
        <div class="btn-wrapper">
            <a href="{{route('cart.index')}}" class="theme-btn-1 btn btn-effect-1">Xem giỏ hàng</a>
            <a href="{{route('checkout')}}" class="theme-btn-2 btn btn-effect-2">Thanh toán</a>
        </div>
    </div>
@else
    <div class="text-center py-5">
        <h6 class="mt-3 text-muted">Giỏ hàng của bạn đang trống</h6>
    </div>
@endif