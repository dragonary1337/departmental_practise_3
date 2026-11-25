<x-layouts::app :title="__('Add Book')">
    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h2 mb-4">Add Book</h1>
                <form method="POST" action="{{ route('books.store') }}">
                    @csrf
                    @include('books._form', ['submitLabel' => 'Create Book'])
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>