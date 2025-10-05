<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة رقم {{ $order->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 14px;
            margin: 0;
            padding: 0;
            background: #f9f9f9;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            background: #fff;
            padding: 20px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-radius: 12px;
        }
        header {
            background: #f2f2f2;
            padding: 15px 20px;
            border-radius: 12px 12px 0 0;
            border-bottom: 3px solid #2196F3; /* أزرق لوغو Souqwe */
        }
        header table {
            width: 100%;
        }
        header img {
            max-height: 70px;
        }
        .company-info {
            text-align: left;
            font-size: 13px;
            color: #444;
        }
        h2 {
            text-align: center;
            margin: 25px 0 15px;
            color: #333;
            font-size: 22px;
        }
        .section {
            margin-bottom: 20px;
            padding: 15px;
            background: #fafafa;
            border-radius: 10px;
            border: 1px solid #eee;
        }
        .section h3 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 16px;
            color: #2196F3;
        }
        .section p {
            margin: 5px 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #e0e0e0;
            padding: 10px;
        }
        th {
            background: #2196F3;
            color: #fff;
            font-size: 14px;
        }
        td {
            background: #fff;
        }
        .total {
            margin-top: 20px;
            text-align: left;
            font-size: 18px;
            font-weight: bold;
            color: #2196F3;
            border-top: 2px solid #2196F3;
            padding-top: 10px;
        }
        footer {
            margin-top: 30px;
            font-size: 12px;
            text-align: center;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            color: #666;
        }
        /* حل مشكلة الأرقام والإيميلات */
        .ltr {
            direction: ltr;
            unicode-bidi: bidi-override;
            text-align: left;
            display: inline-block;
        }
    </style>
</head>
<body>
<div class="container">

    <header>
        <table>
            <tr>
                <td>
                    <img src="{{ public_path('images/souqwe-logo.png') }}" alt="Souqwe Logo">
                </td>
                <td class="company-info">
                    <strong>متجر Souqwe</strong><br>
                    بيروت - لبنان<br>
                    الهاتف: <span class="ltr">+961 70 123 456</span><br>
                    ✉️ <span class="ltr">support@souqwe.com</span>
                </td>
            </tr>
        </table>
    </header>

    <h2>فاتورة رقم {{ $order->id }}</h2>

    <div class="section">
        <h3>معلومات الطلب</h3>
        <p><strong>الحالة:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>التاريخ:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
    </div>

    <div class="section">
        <h3>معلومات العميل</h3>
        <p><strong>الاسم:</strong> {{ $order->user->name ?? 'غير متوفر' }}</p>
        <p><strong>البريد:</strong> <span class="ltr">{{ data_get($order->billing_address, 'email', '-') }}</span></p>
        <p><strong>الهاتف:</strong> <span class="ltr">{{ data_get($order->billing_address, 'phone', '-') }}</span></p>
        <p><strong>العنوان:</strong> {{ $order->billing_address['line1'] ?? '-' }},
            {{ $order->billing_address['city'] ?? '-' }},
            {{ $order->billing_address['country'] ?? '-' }}</p>
    </div>

    <div class="section">
        <h3>تفاصيل المنتجات</h3>
        <table>
            <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الإجمالي</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->variant->product->name ?? 'غير متوفر' }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ number_format($item->price, 2) }} $</td>
                    <td>{{ number_format($item->price * $item->qty, 2) }} $</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="total">
        الإجمالي الكلي: {{ number_format($order->totals['grand_total'] ?? 0, 2) }} $
    </div>

    <footer>
        <p>تم إصدار هذه الفاتورة إلكترونيًا ولا تحتاج إلى توقيع أو ختم</p>
        <p>متجر Souqwe © {{ date('Y') }}</p>
    </footer>

</div>
</body>
</html>
