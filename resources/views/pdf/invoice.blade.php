<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 1px solid #e5e5e5;
        }

        .title img {
            max-width: 220px;
            margin-bottom: 10px;
        }

        h2 {
            margin: 0;
            color: #444;
            font-weight: 600;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        table tr td {
            padding: 10px 8px;
            vertical-align: middle;
        }

        .info-table td {
            padding: 4px 0;
            color: #666;
            font-size: 14px;
        }

        .heading td {
            background: #4a90e2;
            color: white;
            font-weight: bold;
            border-radius: 6px 6px 0 0;
            text-align: left;
            padding: 12px;
        }

        .item:nth-child(even) {
            background: #f9fbfd;
        }

        .item td {
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .totals {
            margin-top: 20px;
            width: 100%;
        }

        .totals td {
            padding: 8px;
            font-size: 16px;
        }

        .totals tr td.label {
            font-weight: 600;
            text-align: right;
        }

        .totals tr td.amount {
            text-align: right;
            font-weight: bold;
            color: #333;
        }

        .grand-total {
            color: #000;
            font-size: 20px;
            border-top: 2px solid #4a90e2;
            padding-top: 12px;
        }

        @media (max-width: 600px) {
            body { padding: 10px; }
            h2 { text-align: left; }
            .invoice-box { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <table>
        <tr>
            <td class="title">
                <img src="./images/logo.png" alt="Company logo">
            </td>
            <td style="text-align: right;">
                <h2>Factura #{{ $invoices->id }}</h2>
                <span>Emitida: {{ $invoices->emission_date }}</span><br>
                <span>Vence: {{ $invoices->due_date }}</span>
            </td>
        </tr>
    </table>

    <table class="info-table" style="margin-top: 10px;">
        <tr>
            <td>
                <strong>Empresa</strong><br>
                Sparksuite, Inc.<br>
                12345 Sunny Road<br>
                Sunnyville, TX 12345
            </td>
            <td style="text-align: right;">
                <strong>Cliente</strong><br>
                {{ $invoices->client->first_name }} {{ $invoices->client->last_name }}<br>
                john@example.com
            </td>
        </tr>
    </table>

    <table>
        <tr class="heading">
            <td style="width: 10%;">QTY</td>
            <td style="width: 50%;">Descripción</td>
            <td style="width: 20%;">Precio Unit.</td>
            <td style="width: 20%; text-align:right;">Monto</td>
        </tr>

        @foreach ($invoices->invoice_details as $detail)
            <tr class="item">
                <td>{{ $detail->qty }}</td>
                <td>{{ $detail->description }}</td>
                <td>${{ number_format($detail->price, 2) }}</td>
                <td style="text-align:right;">${{ number_format($detail->amount, 2) }}</td>
            </tr>
        @endforeach
    </table>

    <table class="totals">
        <tr>
            <td class="label">Subtotal:</td>
            <td class="amount">${{ number_format($invoices->total, 2) }}</td>
        </tr>
        <tr>
            <td class="label">ITBIS:</td>
            <td class="amount">${{ number_format($invoices->tax_amount, 2) }}</td>
        </tr>
        <tr>
            <td class="label grand-total">Total:</td>
            <td class="amount grand-total">${{ number_format($invoices->total, 2) }}</td>
        </tr>
    </table>
</div>

</body>
</html>
