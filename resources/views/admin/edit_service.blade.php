<!DOCTYPE html>
<html>
<head>
    <title>Set Price</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h3>Set Price for {{ $service->name }}</h3>

<form method="POST" action="/admin/update/{{ $service->id }}">
    @csrf

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <button class="btn btn-success">Save</button>
</form>

</body>
</html>