<x-layouts::app :title="__('Edit Book')">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h2 mb-4">Edit Book</h1>
                <form method="POST" action="{{ route('books.update', $book) }}">
                    @csrf
                    @method('PUT')
                    @include('books._form', ['submitLabel' => 'Save Changes'])
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>