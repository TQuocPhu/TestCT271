@extends('layouts.client')

@section('title', 'Tìm kiếm')
@section('breadcrumb', 'Tìm kiếm')

@section('content')

    <div class="ltn__product-area ltn__product-gutter mb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="liton_product_grid">
                            <div class="ltn__product-tab-content-inner ltn__product-grid-view">
                                <h4 class="mb-4">Kết quả tìm kiếm cho: <span class="text-primary">"{{ $keyword }}"</span>
                                </h4>

                                @if($products->isEmpty())
                                    <p>Không tìm thấy sản phẩm nào.</p>
                                @else
                                    <div class="row">

                                        @foreach ($products as $product)
                                            <div class="col-xl-3 col-lg-4 col-sm-6 col-6">
                                                <div class="ltn__product-item ltn__product-item-3 text-center">
                                                    <div class="product-img">
                                                        <a href="{{ route('product.detail', $product->slug) }}">
                                                            <img src="{{$product->image_url}}" alt="{{$product->name}}">
                                                        </a>
                                                        <div class="product-hover-action">
                                                            <ul>
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Xem nhanh"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#quick_view_modal_{{ $product->id }}">
                                                                        <i class="far fa-eye"></i>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Thêm vào giỏ hàng"
                                                                        class="add-to-cart-btn" data-id="{{ $product->id }}">
                                                                        <i class="fas fa-shopping-cart"></i>
                                                                    </a>
                                                                </li>

                                                                <li>
                                                                    <a href="javascript:void(0)" title="Yêu thích"
                                                                        class="add-to-wishlist-btn" data-id="{{ $product->id }}">
                                                                        <i class="far fa-heart"></i></a>
                                                                </li>

                                                                {{-- <li>
                                                                    <a href="javascript:void(0)" title="Thêm vào giỏ hàng"
                                                                        data-bs-toggle="modal" class="add-to-cart-btn"
                                                                        data-id="{{ $product->id }}"
                                                                        data-bs-target="#add_to_cart_modal_{{ $product->id }}">
                                                                        <i class="fas fa-shopping-cart"></i>
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="javascript:void(0)" title="Yêu thích"
                                                                        data-bs-toggle="modal" class="add-to-wishlist-btn"
                                                                        data-id="{{ $product->id }}"
                                                                        data-bs-target="#liton_wishlist_modal_{{ $product->id }}">
                                                                        <i class="far fa-heart"></i></a>
                                                                </li> --}}
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="product-info">
                                                        <div class="product-ratting">
                                                            @include('clients.components.includes.rating', ['product' => $product])
                                                        </div>
                                                        <h2 class="product-title"><a
                                                                href="{{ route('product.detail', $product->slug) }}">{{ $product->name }}</a>
                                                        </h2>
                                                        <div class="product-price">
                                                            <span>{{ number_format($product->price, 0, ',', '.')}} VND</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="mt-4 d-flex justify-content-center">
                                {{ $products->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection