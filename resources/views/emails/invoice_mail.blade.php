<h2>Invoice Generated Successfully</h2>

<p>Dear {{ $invoice->customer_name }},</p>

<p>
Your invoice has been generated successfully.
</p>

<p>
Invoice Number:
<strong>{{ $invoice->invoice_number }}</strong>
</p>

<p>
Amount:
<strong>₹{{ number_format($invoice->final_amount,2) }}</strong>
</p>

<p>
Due Date:
<strong>{{ $invoice->due_date }}</strong>
</p>

<p>
The invoice PDF is attached with this email.
</p>

<p>
Thank you for choosing our services.
</p>

<p>
ERP Billing Team
</p>