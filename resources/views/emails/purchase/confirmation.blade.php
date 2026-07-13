@component('mail::message')
# Purchase Confirmation

Dear {{ $user->name }},

Thank you for your recent purchase! We're thrilled to confirm that your order has been successfully processed.

## Order Summary:
**Order ID:** {{ $order->order_no }}

@foreach($products as $product)
- **{{ $product['name'] }} ({{ $product['license'] }})**: ${{ number_format($product['price'], 2) }}
@endforeach

**Tax:** ${{ number_format($order->vat_price, 2) }}

**Total Amount:** ${{ number_format($totalAmount, 2) }}

You can download your purchased files [here](https://www.daadigital.com/downloads).

If you have any questions or need further assistance, please don't hesitate to reach out to our support team at [support@daadigital.com](mailto:support@daadigital.com).

Thank you once again for choosing DaaDigital. We appreciate your business!

Best regards,  
**The DaaDigital Team**
@endcomponent
