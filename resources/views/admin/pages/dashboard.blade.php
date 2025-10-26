@extends('layouts.admin')

@section('title', 'Dashboard Admin')
{{-- @section('breadcrumb', '404') --}}

@section('content')

  <!-- page content -->
  <div class="right_col" role="main">
    <!-- top tiles -->
    <div class="row" style="display: inline-block; width: 100%;">
      <div class="tile_count">
        <div class="col-md-3 col-sm-6  tile_stats_count">
          <span class="count_top"><i class="fa fa-user"></i> Tổng số người dùng </span>
          <div class="count">{{ $users->count() }}</div>
        </div>
        <div class="col-md-3 col-sm-6  tile_stats_count">
          <span class="count_top"><i class="fa fa-bar-chart"></i> Tổng số lượng sản phẩm</span>
          <div class="count">{{ $products->count() }}</div>
        </div>
        <div class="col-md-3 col-sm-6  tile_stats_count">
          <span class="count_top"><i class="fa fa-shopping-cart"></i> Tổng số lượng đơn hàng </span>
          <div class="count green">{{ $allOrders->count() }}</div>
        </div>
        <div class="col-md-3 col-sm-6  tile_stats_count">
          <span class="count_top"><i class="fa fa-money"></i> Tổng doanh thu (VND) </span>
          <div class="count">{{ number_format(ceil((float) $allOrders->sum('total_price')), 0, ',', '.') }}</div>
        </div>
      </div>
    </div>
    <!-- /top tiles -->

    <div class="row">

      <div class="col-md-8 col-sm-8 ">
        <div class="x_panel tile fixed_height_400 overflow_hidden">
          <div class="x_title d-flex justify-content-between align-items-center">
            <h2>Doanh thu theo tháng ({{ $year }})</h2>

            <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex align-items-center">
              <label for="year" class="mr-2 mb-0">Chọn năm:</label>
              <select name="year" id="year" class="form-control" style="width:100px;" onchange="this.form.submit()">
                @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                  <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
              </select>
            </form>

            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
              <li><a class="close-link"><i class="fa fa-close"></i></a></li>
            </ul>
            <div class="clearfix"></div>
          </div>

          <div class="x_content">
            <canvas id="revenueChart" data-revenue='@json($revenues)'></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-4 ">
        <div class="x_panel tile fixed_height_320 overflow_hidden">
          <div class="x_title">
            <h2>Danh Mục</h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li><a class="close-link"><i class="fa fa-close"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <table class="" style="width:100%">
              <tr>
                <th style="width:37%;">
                  {{-- <p>Top 5</p> --}}
                </th>
                <th>
                  <div class="col-lg-7 col-md-7 col-sm-7 ">
                    <p class="">Danh mục</p>
                  </div>
                  <div class="col-lg-5 col-md-5 col-sm-5 ">
                    <p class="">
                      <Picture></Picture>Số lượng sản phẩm
                    </p>
                  </div>
                </th>
              </tr>
              <tr>
                <td>
                  <canvas class="canvasDoughnutCategory" height="140" width="140"
                    data-labels='{!! json_encode($chartLabels, JSON_UNESCAPED_UNICODE) !!}' data-count='@json($chartData)'
                    style="margin: 15px 10px 10px 0"></canvas>
                </td>
                <td>
                  @php
                    $colors = ['#BDC3C7', '#9B59B6', '#E74C3C', '#26B99A', '#3498DB'];
                  @endphp
                  <table class="tile_info">
                    @foreach ($categories as $index => $category)
                      <tr>
                        <td>
                          <p><i class="fa fa-square"
                              style="color: {{ $colors[$index % count($colors)] }}"></i>{{ $category->name }} </p>
                        </td>
                        <td>{{ $category->products->count() }}</td>
                      </tr>
                    @endforeach
                  </table>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="row d-flex align-items-stretch equal-height">
      {{-- Người dùng mới --}}
      <div class="col-md-6 col-sm-6">
        <div class="x_panel flex-fill">
          <div class="x_title">
            <h2>Người dùng mới <small>Danh sách</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li><a class="close-link"><i class="fa fa-close"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Khách hàng</th>
                  <th>Số điện thoại</th>
                  <th>Email</th>
                  <th>Địa chỉ</th>
                  <th>Trạng thái</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($newUsers as $index => $user)
                  <tr>
                    <th scope="row">{{ $index + 1 }}</th>
                    <td>{{ $user->name ?? '*Trống' }}</td>
                    <td>{{ $user->phone ?? '*Trống' }}</td>
                    <td>{{ $user->email ?? '*Trống' }}</td>
                    <td>{{ $user->address ?? '*Trống' }}</td>
                    <td>
                      @switch($user->status)
                          @case('active')
                              Đã kích hoạt
                              @break
                          @case('pending')
                              Chưa kích hoạt
                              @break
                          @case('banned')
                              Đã khóa
                              @break
                          @case('deleted')
                              Đã xóa
                              @break
                          @default
                              Không có
                      @endswitch
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted">Chưa có dữ liệu bán hàng</td>
                  </tr>
                @endforelse
              </tbody>
            </table>

          </div>
        </div>
      </div>

      {{-- Đơn hàng mua nhiều tiền --}}
      <div class="col-md-6 col-sm-6">
        <div class="x_panel flex-fill">
          <div class="x_title">
            <h2>Đơn hàng nổi bật <small>Danh sách</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li><a class="close-link"><i class="fa fa-close"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Số hóa đơn</th>
                  <th>Ngày đặt</th>
                  <th>Khách hàng</th>
                  <th>Địa chỉ giao hàng</th>
                  <th>Tổng tiền hàng (VND)</th>
                  
                </tr>
              </thead>
              <tbody>
                @forelse ($orders as $index => $order)
                  <tr>
                    <th scope="row">{{ $index + 1 }}</th>
                    
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('H:i d/m/Y') }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->shippingAddress->address }}, {{ $order->shippingAddress->city }}</td>
                    <td>{{ number_format($order->total_price ?? 0, 0, ',', '.') }}</td>

                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted">Chưa có dữ liệu bán hàng</td>
                  </tr>
                @endforelse
              </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>

    {{-- Sản phẩm bán chạy --}}
    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>Sản phẩm bán chạy <small>Danh sách</small></h2>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li><a class="close-link"><i class="fa fa-close"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Ảnh</th>
                  <th>Tên sản phẩm</th>
                  <th>Danh mục</th>
                  <th>Giá (VND)</th>
                  <th>Số lượng đã bán</th>
                  <th>Doanh thu (VND)</th>
                  <th>Tồn kho</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($topSellingProducts as $index => $product)
                  <tr>
                    <th scope="row">{{ $index + 1 }}</th>
                    <td>
                      <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="50" height="50">
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->total_sold ?? 0 }}</td>
                    <td>{{ number_format($product->total_product_price ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $product->stock ?? 0 }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center text-muted">Chưa có dữ liệu bán hàng</td>
                  </tr>
                @endforelse
              </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- /page content -->

@endsection