@extends('layouts.app')
@section('content')

<style>
.so-title { font-size: 22px; font-weight: 700; color: #1a1d23; }
.so-sub   { font-size: 13px; color: #7c8394; margin-top: 2px; }
</style>

<div style="margin-top:5%;">

    <div class="row" style="margin-bottom:20px;">
        <div class="col-xs-12">
            <div class="so-title">Create Sales Quotation</div>
            <div class="so-sub">Add new quotation details for customers</div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 col-md-offset-2">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <strong>Quotation Details</strong>
                </div>

                <div class="panel-body">
                    <form method="POST" action="/sales/store">
                        @csrf

                        <div class="form-group">
                            <label>Customer Name</label>
                            <input type="text"
                                   name="customer_name"
                                   class="form-control"
                                   placeholder="Enter customer name"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Service</label>
                            <input type="text"
                                   name="service"
                                   class="form-control"
                                   placeholder="Service details"
                                   required>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <input type="number"
                                           name="quantity"
                                           class="form-control"
                                           placeholder="Enter quantity"
                                           required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Total Price (₹)</label>
                                    <input type="number"
                                           name="total_price"
                                           class="form-control"
                                           placeholder="Enter price"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Delivery Date</label>
                            <input type="date"
                                   name="delivery_date"
                                   class="form-control">
                        </div>

                        <div class="form-group" style="margin-top:10px;">
                            <button type="submit" class="btn btn-success btn-block">
                                <span class="glyphicon glyphicon-floppy-disk"></span>
                                Save Quotation
                            </button>
                        </div>

                        <div class="text-center">
                            <a href="/sales/orders" class="btn btn-default">
                                &larr; Back to Orders
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection