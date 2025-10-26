<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phản hồi liên hệ từ V-Fresh</title>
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

        .reply-content {
            margin-top: 20px;
            padding: 20px;
            border-left: 4px solid #4CAF50;
            background-color: #f9fff9;
            border-radius: 4px;
            line-height: 1.6;
        }

        .section-title {
            font-size: 18px;
            color: #4CAF50;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-top: 20px;
            margin-bottom: 15px;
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
        <!-- HEADER (Đồng nhất với email hóa đơn) -->
        <div class="header">
            <h1>PHẢN HỒI TỪ V-FRESH</h1>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <p>
                Xin chào Quý khách hàng,
            </p>
            <p>
                <span class="brand">V-Fresh</span> đã nhận được liên hệ của bạn và xin gửi phản hồi chi tiết dưới đây:
            </p>

            <!-- NỘI DUNG PHẢN HỒI (TỪ CKEDITOR) -->
            <div class="reply-content">
                {!! $content !!}
            </div>
            
            <p style="margin-top: 30px;">
                Nếu bạn có bất kỳ câu hỏi nào khác, đừng ngần ngại phản hồi lại email này.
            </p>
            <p>
                Trân trọng,<br>
                Đội ngũ Hỗ trợ Khách hàng <span class="brand">V-Fresh</span>
            </p>

        </div>

        <!-- FOOTER (Đồng nhất với email hóa đơn) -->
        <div class="footer">
            <p>
                V-Fresh | Thực phẩm tươi sống chất lượng cao<br>
                Địa chỉ: [Thêm địa chỉ của bạn]<br>
                Điện thoại: [Thêm SĐT]<br>
                &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</body>

</html>
