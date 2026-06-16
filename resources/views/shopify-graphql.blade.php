<!DOCTYPE html>
<html>
<head>
    <title>Shopify GraphQL Import</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>GraphQL Product Import</h3>

        <a href="/" class="btn btn-secondary">
            Back Dashboard
        </a>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- IMPORT FORM --}}
    <div class="card shadow">

        <div class="card-body">

            <form method="POST" action="{{ route('shopify.graphql.import') }}">
                @csrf

                <div class="mb-3">
                    <label>Product ID</label>
                    <input type="number" name="product_id" class="form-control" required>
                </div>

                <button class="btn btn-primary">
                    Import via GraphQL
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>