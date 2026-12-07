@extends('layouts.app')

@section('content')
<div class="container" style="margin-top:50px; max-width:500px;">

    <h3>Add Tax</h3>

    <form action="{{ route('tax.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Tax Name</label>
            <input type="text" name="tax_name" class="form-control" required>
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label>Percentage (%)</label>
            <input type="number" step="0.01" name="tax_percentage" class="form-control" required>
        </div>

        <button class="btn btn-success" style="margin-top:15px;">
            Save Tax
        </button>
    </form>

</div>
@endsection