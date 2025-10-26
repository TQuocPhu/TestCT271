<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn V-Fresh - Đơn hàng #{{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #4CAF50;
            /* Màu xanh lá cây thương hiệu V-Fresh */
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 30px;
        }

        .section-title {
            font-size: 18px;
            color: #4CAF50;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .table-info,
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-info th,
        .table-info td,
        .table-items th,
        .table-items td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table-items th {
            background-color: #f9f9f9;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .total-row td {
            border-top: 2px solid #4CAF50;
        }

        .text-right {
            text-align: right !important;
        }

        .footer {
            text-align: center;
            padding: 20px 30px;
            font-size: 14px;
            color: #777;
            border-top: 1px solid #eee;
        }

        .brand {
            font-weight: bold;
            color: #4CAF50;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>HÓA ĐƠN MUA HÀNG V-FRESH</h1>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <p>
                Xin chào {{ $order->shippingAddress->full_name }},
            </p>
            <p>
                Cảm ơn bạn đã tin tưởng và mua sắm các sản phẩm tươi ngon của <span class="brand">V-Fresh</span>! Dưới
                đây là thông tin chi tiết hóa đơn đơn hàng #{{ $order->id }} của bạn.
            </p>

            <!-- THÔNG TIN CHUNG -->
            <div class="section-title">Chi tiết đơn hàng</div>
            <p>
                <strong>Mã đơn hàng:</strong> #{{ $order->id }}<br>
                <strong>Ngày tạo:</strong> {{ $order->created_at->format('H:i:s d/m/Y') }}<br>
                <strong>Tình trạng thanh toán:</strong>
                {{ $order->payment ? 'Đã thanh toán (' . $order->payment->payment_method . ')' : 'Chưa thanh toán' }}
            </p>

            <!-- BẢNG THÔNG TIN KHÁCH HÀNG -->
            <table class="table-info">
                <thead>
                    <tr>
                        <th style="width: 33%;">Thông tin Khách hàng</th>
                        <th style="width: 33%;">Nơi đến</th>
                        <th style="width: 33%;">Phương thức thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>{{ $order->shippingAddress->full_name }}</strong><br>
                            Email: {{ $order->user->email ?? 'N/A' }}<br>
                            Điện thoại: {{ $order->shippingAddress->phone }}
                        </td>
                        <td>
                            {{ $order->shippingAddress->address }}<br>
                            {{ $order->shippingAddress->city }}
                        </td>
                        <td>
                            {{ $order->payment->payment_method ?? 'Thanh toán khi nhận hàng (COD)' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- BẢNG DANH SÁCH SẢN PHẨM -->
            <div class="section-title">Sản phẩm đã mua</div>
            <table class="table-items">
                <thead>
                    <tr>
                        <th style="width: 50%;">Tên sản phẩm</th>
                        <th style="width: 15%;" class="text-right">Số lượng</th>
                        <th style="width: 15%;" class="text-right">Đơn giá</th>
                        <th style="width: 20%;" class="text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                            <td class="text-right">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} VNĐ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TỔNG KẾT TIỀN -->
            <table class="table-items">
                <tbody>
                    <tr>
                        <td colspan="3" class="text-right" style="border: none;">Tiền hàng:</td>
                        <td class="text-right" style="border: none;">
                            {{ number_format($order->total_price - 25000, 0, ',', '.') }} VNĐ</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right" style="border: none;">Phí vận chuyển:</td>
                        <td class="text-right" style="border: none;">{{ number_format(25000, 0, ',', '.') }} VNĐ</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3" class="text-right" style="border: none;">TỔNG CỘNG (Đã bao gồm VAT):</td>
                        <td class="text-right" style="border: none; color: #D32F2F;">
                            {{ number_format($order->total_price, 0, ',', '.') }} VNĐ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p>Trân trọng cảm ơn bạn đã lựa chọn V-Fresh. Chúc bạn và gia đình có những bữa ăn ngon miệng và trọn vẹn!
            </p>
            <p>---<br>V-Fresh | Thực phẩm tươi sống chất lượng cao<br>&copy; {{ date('Y') }}</p>
        </div>
    </div>
</body>

</html>