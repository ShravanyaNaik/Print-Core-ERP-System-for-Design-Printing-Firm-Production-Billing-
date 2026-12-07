<h2>Hello {{ $order->customer_name }},</h2>

<p>Your production order has been completed successfully.</p>

<p>
<b>Service:</b> {{ $order->service }}
</p>

<p>
<b>Quantity:</b> {{ $order->quantity }}
</p>

<p>
<b>Status:</b> Completed
</p>

<br>

<p>Thank you for choosing our ERP services.</p>

<p>
Regards,<br>
ERP Team
</p>