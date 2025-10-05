<body style="font-family: DejaVu Sans, sans-serif; direction: rtl; text-align: right;">
    <h1>فاتورة رقم {{ $order->id }}</h1>
    <p><strong>العميل:</strong> {{ $order->user->name ?? 'غير متوفر' }}</p>
    <p><strong>الحالة:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>التاريخ:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
    <hr>
    <h3>تفاصيل المنتجات</h3>
    <table border="1" width="100%" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->variant->product->name ?? 'غير متوفر' }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ number_format($item->price, 2) }} $</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>الإجمالي: {{ number_format($order->totals['grand_total'] ?? 0, 2) }} $</h3>
</body>
