<x-layouts::app :title="$book->title">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h1 class="h2 mb-1">{{ $book->title }}</h1>
                        <p class="text-muted mb-0">Book details</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Back to Books</a>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-3">Author</dt>
                    <dd class="col-sm-9">{{ $book->author }}</dd>
                    <dt class="col-sm-3">Category</dt>
                    <dd class="col-sm-9">{{ str($book->category)->headline() }}</dd>
                    <dt class="col-sm-3">Unit Price</dt>
                    <dd class="col-sm-9">{{ number_format((float) $book->unit_price, 2) }}</dd>
                    <dt class="col-sm-3">Availability</dt>
                    <dd class="col-sm-9">{{ str($book->availability_status)->headline() }}</dd>
                    <dt class="col-sm-3">Description</dt>
                    <dd class="col-sm-9">{{ $book->description }}</dd>
                </dl>
            </div>
        </div>
    </div>
</x-layouts::app>