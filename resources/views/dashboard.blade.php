<x-layouts::app :title="__('Dashboard')">
    <div class="container py-5">
        <div class="mb-4">
            <h1 class="h2">Book Inventory Management</h1>
            <p class="text-muted mb-0">Manage your catalog and generate inventory reports.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h2 class="h3">Books</h2>
                        <p class="text-muted">Create, view, update, and remove your book records.</p>
                        <a class="btn btn-primary" href="{{ route('books.index') }}">Manage Books</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h2 class="h3">Inventory Reports</h2>
                        <p class="text-muted">Filter books by category or availability and export reports.</p>
                        <a class="btn btn-primary" href="{{ route('reports.index') }}">View Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
