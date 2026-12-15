<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi {{ $receipt['reference'] }}</title>
    <style>
        body {
            color: #20232a;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        .receipt {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 28px;
        }

        .brand {
            color: #a30c18;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #6b7280;
            margin-top: 2px;
        }

        h1 {
            font-size: 18px;
            margin: 28px 0 4px;
        }

        .reference {
            color: #6b7280;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 0;
            vertical-align: top;
        }

        td:first-child {
            color: #6b7280;
            width: 38%;
        }

        td:last-child {
            font-weight: bold;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .total td {
            border-bottom: 0;
            color: #20232a;
            font-size: 15px;
            font-weight: bold;
            padding-top: 18px;
        }

        .footer {
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 10px;
            margin-top: 28px;
            padding-top: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="receipt">
        <div class="brand">YJ STORE</div>
        <div class="subtitle">Struk transaksi digital</div>

        <h1>{{ $receipt['title'] }}</h1>
        <div class="reference">No. Transaksi: {{ $receipt['reference'] }}</div>

        <table>
            <tbody>
                <tr>
                    <td>Tanggal transaksi</td>
                    <td>{{ $receipt['date']->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>{{ $receipt['status'] }}</td>
                </tr>
                <tr>
                    <td>Metode pembayaran</td>
                    <td>{{ $receipt['payment_method'] }}</td>
                </tr>
                @foreach ($receipt['details'] as $label => $value)
                    <tr>
                        <td>{{ $label }}</td>
                        <td>{{ $value }}</td>
                    </tr>
                @endforeach
                <tr class="total">
                    <td>Total</td>
                    <td>Rp{{ number_format($receipt['amount'], 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">Struk ini dibuat otomatis oleh YJ Store.</div>
    </main>
</body>
</html>
