@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <p class="fw-semibold mb-1">Please correct the following errors:</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label">Title</label>
        <input id="title" name="title" type="text" maxlength="100" required
            value="{{ old('title', $book->title) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label for="author" class="form-label">Author</label>
        <input id="author" name="author" type="text" maxlength="50" required
            value="{{ old('author', $book->author) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" required class="form-select">
            <option value="">Choose category</option>
            @foreach (\App\Models\books::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(old('category', $book->category) === $category)>
                    {{ str($category)->headline() }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="unit_price" class="form-label">Unit Price</label>
        <input id="unit_price" name="unit_price" type="number" min="0" step="0.01" required
            value="{{ old('unit_price', $book->unit_price) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label for="availability_status" class="form-label">Availability</label>
        <select id="availability_status" name="availability_status" required class="form-select">
            @foreach (\App\Models\books::AVAILABILITY_STATUSES as $status)
                <option value="{{ $status }}" @selected(old('availability_status', $book->availability_status ?? 'available') === $status)>
                    {{ str($status)->headline() }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4" required class="form-control">{{ old('description', $book->description) }}</textarea>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
