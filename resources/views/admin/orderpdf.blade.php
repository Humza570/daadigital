<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @page {
            margin: 0.5in;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .header, .footer {
            width: 100%;
            padding: 10px 20px;
            background-color: #f8f8f8;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            flex-shrink: 0;
        }

        .header img {
            width: 50px; /* Smaller size for the logo */
            height: 50px;
        }

        .header .right h1 {
            font-size: 24px;
            margin: 0;
            color: #333;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .right {
            text-align: right;
        }

        .details-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .details-table th, .details-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .details-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #333;
        }

        .total-section {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #555;
            border-top: 1px solid #ddd;
            padding: 10px 0;
            flex-shrink: 0;
        }

        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="left">
            <img src="https://daadigital.com/assets/img/logo.png" alt="Logo">
        </div>
        <div class="right">
            <h1>Invoice</h1>
        </div>
    </div>

    <div class="content">
        <div class="right">
            <p>Date: {{ \Carbon\Carbon::parse($order->updated_at)->format('d M Y') }}</p>
            <p>Order No: {{ $order->order_no }}</p>
        </div>

        <div class="left">
            <h3>Buyer Details</h3>
            <p>{{ $order->user->name }}</p>
            <p>{{ $order->email }}</p>
            <p>{{ $order->user->billingaddress->town_city }}</p>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>QTY</th>
                    <th>License</th>
                    <th>Seller</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderItems as $item)
                    <tr>
                        <td>{{ $item->product->productname }} @if($item->reskin_price > 0) (Includes Reskin: ${{ number_format($item->reskin_price, 2) }}) @endif</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->type == 1 ? 'Extended License' : 'Regular License' }}</td>
                        <td><a href="https://daadigital.com/seller/{{$item->product->user->username}}" target="_blank">{{$item->product->user->username}}</a></td>
                        <td>USD ${{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <p>Total: USD ${{ number_format($order->total_amount, 2) }}</p>
            <p>Paid via PayPal</p>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for buying on <a href="https://daadigital.com">Daadigital</a></p>
        <p>All amounts shown on this invoice are in US dollars.</p>
        <p>If you have any questions, feel free to contact us at <a href="mailto:support@daadigital.com">support@daadigital.com</a></p>
    </div>

</body>
</html>
