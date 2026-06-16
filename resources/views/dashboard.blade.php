<!DOCTYPE html>
<html>

<head>
    <title>Shopify Import Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        details summary {
            outline: none;
        }

        pre {
            font-size: 12px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>




    <div class="container-fluid px-4 py-4">

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">


            <div>
                <h3 class="mb-0">Shopify Import Dashboard</h3>
                <small class="text-muted">CSV uploads, product sync & logs monitoring</small>
            </div>

            <a href="/" class="btn btn-primary shadow-sm">
                + Upload CSV
            </a>

            <!-- <a href="{{ route('shopify.graphql.page') }}" class="btn btn-dark shadow-sm">
                GraphQL Import
            </a> -->

        </div>

        {{-- KPI CARDS --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Uploads</div>
                        <div class="fs-3 fw-bold">{{ $uploads }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Success</div>
                        <div class="fs-3 fw-bold text-success">{{ $success }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Failed</div>
                        <div class="fs-3 fw-bold text-danger">{{ $failed }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Products</div>
                        <div class="fs-3 fw-bold text-primary">{{ $products->total() }}</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- PRODUCTS TABLE --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">
                <strong>Imported Products</strong>
            </div>

            <div class="card-body">

                <form method="GET" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search by title or SKU">
                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Search</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>SKU</th>
                                <th>Status</th>
                                <th>Shopify ID</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($products as $product)

                            <tr>
                                <td>{{ $product->id }}</td>
                                <td class="fw-semibold">{{ $product->title }}</td>
                                <td>₹{{ $product->price }}</td>
                                <td class="text-muted">{{ $product->sku }}</td>

                                <td>
                                    @if($product->status == 'success')
                                    <span class="badge bg-success">Success</span>
                                    @elseif($product->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td class="text-truncate" style="max-width:200px;">
                                    {{ $product->shopify_product_id ?? '-' }}
                                </td>
                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white">
                <strong>Recent Notifications</strong>
            </div>

            <div class="card-body">

                @foreach($notifications as $note)

                <div class="d-flex justify-content-between border-bottom py-2">

                    <div>
                        <span class="badge bg-{{ $note->type }}">
                            {{ strtoupper($note->type) }}
                        </span>

                        <strong class="ms-2">{{ $note->title }}</strong>

                        <div class="text-muted small">
                            {{ $note->message }}
                        </div>
                    </div>

                    <div class="text-muted small">
                        {{ $note->created_at->diffForHumans() }}
                    </div>

                </div>

                @endforeach

            </div>
        </div>

        {{-- LOGS SECTION --}}
        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white">
                <strong>Application Logs</strong>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-dark">
                            <tr>
                                <th style="width:160px;">Time</th>
                                <th style="width:100px;">Level</th>
                                <th>Message</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($logs as $log)

                            @php
                            $level = strtoupper($log['level'] ?? 'INFO');
                            $message = is_array($log['message'])
                            ? json_encode($log['message'], JSON_PRETTY_PRINT)
                            : $log['message'];
                            @endphp

                            <tr>

                                <td class="text-muted small">
                                    {{ $log['date'] ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge
                                    {{ $level == 'ERROR' ? 'bg-danger' :
                                       ($level == 'WARNING' ? 'bg-warning text-dark' : 'bg-info text-dark') }}">
                                        {{ $level }}
                                    </span>
                                </td>

                                <td>

                                    {{-- preview --}}
                                    <div class="text-truncate" style="max-width:700px;">
                                        {{ \Illuminate\Support\Str::limit($message, 120) }}
                                    </div>

                                    {{-- expandable full log --}}
                                    <details class="mt-1">
                                        <summary class="text-primary small" style="cursor:pointer;">
                                            View full log
                                        </summary>

                                        <pre class="bg-light p-2 mt-2 border rounded small"
                                            style="white-space:pre-wrap; word-break:break-word; max-height:300px; overflow:auto;">
                                        {{ $message }}
                                        </pre>
                                    </details>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    No Logs Found
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>



    
  <div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white">
        <strong>Upload History</strong>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Total Products</th>
                        
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($uploadHistory as $upload)
                        <tr>
                            <td>{{ $upload->id }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $upload->status }}
                                </span>
                            </td>
                            <td>{{ $upload->total_products }}</td>

                            
                            <td>
                                {{ $upload->created_at->format('Y-m-d H:i:s') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-3 text-muted">
                                No uploads found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
    </div>

</body>

</html>