<x-layouts::app :title="__('Books')">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h1 class="h2 mb-1">Book Inventory</h1>
                        <p class="text-muted mb-0">Manage your saved books.</p>
                    </div>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                <form method="GET" action="{{ route('books.index') }}" class="row g-3 align-items-end mb-4">
                    <div class="col-sm-5 col-md-4">
                        <label for="availability_status" class="form-label">Availability</label>
                        <select name="availability_status" id="availability_status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="available" @selected(($filters['availability_status'] ?? '') === 'available')>Available</option>
                            <option value="unavailable" @selected(($filters['availability_status'] ?? '') === 'unavailable')>Unavailable</option>
                        </select>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary">Filter</button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Category</th>
                                <th scope="col" class="text-end">Unit Price</th>
                                <th scope="col">Availability</th>
                                <th scope="col" class="text-nowrap">Actions</th>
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
                                    <td class="text-nowrap">
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="POST" action="{{ route('books.destroy', $book) }}" class="d-inline"
                                            onsubmit="return confirm('Delete this book?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No books found. Add your first book to get started.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $books->links() }}</div>
            </div>
        </div>
    </div>
</x-layouts::app>
