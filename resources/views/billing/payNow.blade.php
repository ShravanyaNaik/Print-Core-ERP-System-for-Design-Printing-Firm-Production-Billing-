@extends('layouts.app')

@section('content')

<div class="container" style="margin-top:40px;">

    <div class="panel panel-default">

        <div class="panel-heading">
            <h3>
                💳 Online Payment Gateway
            </h3>
        </div>

        <div class="panel-body">

            <h4>
                Invoice:
                {{ $invoice->invoice_number }}
            </h4>

            <h4>
                Amount:
                ₹{{ number_format($invoice->balance,2) }}
            </h4>

            <hr>

            <a href="{{ route('billing.payNow', [$invoice->id, 'razorpay']) }}"
   class="btn btn-success">
   Pay with Razorpay
</a>

<a href="{{ route('billing.payNow', [$invoice->id, 'upi']) }}"
   class="btn btn-primary">
   Pay with UPI
</a>

<a href="{{ route('billing.payNow', [$invoice->id, 'card']) }}"
   class="btn btn-info">
   Pay with Card
</a>
            <br><br>

            <div class="alert alert-info">
                Demo Payment Gateway Integration
            </div>

        </div>

    </div>

</div>

@endsection