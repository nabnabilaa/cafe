<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #e5e5e5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .receipt-paper {
            width: 300px;
            background: #fff;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            box-sizing: border-box;
            position: relative;
        }
        /* Zigzag bottom for paper effect */
        .receipt-paper::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 10px;
            background-size: 20px 20px;
            background-image: radial-gradient(circle at 10px 0, transparent 10px, #fff 11px);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .mt-2 { margin-top: 8px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-4 { margin-bottom: 16px; }
        .border-t { border-top: 1px dashed #000; }
        .border-b { border-bottom: 1px dashed #000; }
        .py-2 { padding-top: 8px; padding-bottom: 8px; }
        .flex { display: flex; }
        .justify-between { justify-content: space-between; }
        
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; padding: 2px 0; }
        
        @media print {
            body { background: #fff; padding: 0; display: block; }
            .receipt-paper { 
                width: 80mm; 
                margin: 0 auto; 
                padding: 0; 
                box-shadow: none; 
            }
            .receipt-paper::after { display: none; }
            @page { margin: 0; size: 80mm auto; }
        }
    </style>
</head>
<body onload="window.print(); setTimeout(() => window.close(), 1000);">
    <div class="receipt-paper">
        <div class="text-center mb-4">
            <h2 style="margin:0; font-size:16px;">KOPI NUSANTARA</h2>
            <div>Jl. Sudirman No. 123, Jakarta</div>
            <div>Telp: 0812-3456-7890</div>
        </div>

        <div class="border-t border-b py-2 mb-2">
            <div class="flex justify-between">
                <span>Waktu</span>
                <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>No. Pesanan</span>
                <span>{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between">
                <span>Meja</span>
                <span>{{ $order->table->number ?? 'Takeaway' }}</span>
            </div>
            <div class="flex justify-between">
                <span>Status Pemb.</span>
                <span style="text-transform:uppercase;">{{ $order->payment->status ?? 'UNPAID' }}</span>
            </div>
        </div>

        <table class="mb-2">
            @foreach($order->items as $item)
            <tr>
                <td colspan="3" class="font-bold">{{ $item->menu_name }}</td>
            </tr>
            @if($item->customization)
            <tr>
                <td colspan="3" style="font-size:10px; padding-left:10px; padding-bottom:2px;">
                    @foreach($item->customization as $k => $v)
                        {{ $k }}: {{ $v }}<br>
                    @endforeach
                </td>
            </tr>
            @endif
            <tr>
                <td style="width:30px;">{{ $item->qty }}x</td>
                <td>{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->unit_price * $item->qty, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>

        <div class="border-t py-2">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span>{{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->discount_amount > 0)
            <div class="flex justify-between">
                <span>Diskon</span>
                <span>-{{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold mt-2" style="font-size:14px;">
                <span>Total</span>
                <span>{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center mt-4">
            <div>Terima Kasih Atas Kunjungan Anda!</div>
            <div>Password Wifi: kopinusantara2026</div>
        </div>
    </div>
</body>
</html>
