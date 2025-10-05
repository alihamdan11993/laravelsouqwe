<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function show($id)
    {
        // جلب الطلب مع العلاقات
        $order = Order::with(['user', 'items.variant.product'])->findOrFail($id);

        // توليد HTML من الـ Blade
        $html = view('orders.invoice', compact('order'))->render();

        // إنشاء mpdf مع دعم العربية و RTL
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'dejavusans',
            'default_font_size' => 12,
            'orientation' => 'P',
        ]);

        $mpdf->SetDirectionality('rtl'); // دعم الكتابة من اليمين لليسار
        $mpdf->WriteHTML($html);

        // عرض مباشرة في المتصفح
        return response($mpdf->Output("invoice-{$order->id}.pdf", 'I'))
            ->header('Content-Type', 'application/pdf');
    }

    public function download($id)
    {
        $order = Order::with(['user', 'items.variant.product'])->findOrFail($id);

        $html = view('orders.invoice', compact('order'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'dejavusans',
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);

        // تنزيل كـ ملف PDF
        return response($mpdf->Output("invoice-{$order->id}.pdf", 'D'))
            ->header('Content-Type', 'application/pdf');
    }
}
