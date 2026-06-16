<!DOCTYPE html>
<html>
<head>

<title>Shopify Import System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header">

<h3>CSV Upload</h3>

</div>

<div class="card-body">
@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif
<form method="POST"
action="/upload"
enctype="multipart/form-data">

@csrf

<div class="mb-3">

<input
type="file"
name="csv"
class="form-control">

</div>

<button
class="btn btn-primary">

Upload CSV

</button>

<a href="/dashboard"
class="btn btn-success">

Dashboard

</a>

</form>

</div>

</div>

</div>

</body>
</html>