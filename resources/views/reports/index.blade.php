<x-layouts::app :title="__('Book Inventory Reports')">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h1 class="h2 mb-1">Book Inventory Reports</h1>
                        <p class="text-muted mb-0">Filter saved books and export the matching records.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.export.pdf', $filters) }}" class="btn btn-outline-danger">
                            Export PDF
                        </a>
                        <a href="{{ route('reports.export.excel', $filters) }}" class="btn btn-outline-success">
                            Export Excel (.xlsx)
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end mb-4">
                    <div class="col-md-4">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>
                                    {{ str($category)->headline() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="availability_status" class="form-label">Availability</label>
                        <select name="availability_status" id="availability_status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="available" @selected(($filters['availability_status'] ?? '') === 'available')>
                                Available
                            </option>
                            <option value="unavailable" @selected(($filters['availability_status'] ?? '') === 'unavailable')>
                                Unavailable
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset Filters</a>
                    </div>
                </form>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">{{ $title }}</h2>
                    <span class="text-muted">{{ $books->total() }} {{ Str::plural('book', $books->total()) }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Category</th>
                                <th scope="col" class="text-end">Unit Price</th>
                                <th scope="col">Availability Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ str($book->category)->headline() }}</td>
                                    <td class="text-end">{{ number_format((float) $book->unit_price, 2) }}</td>
                                    <td>{{ str($book->availability_status)->headline() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No books match the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
