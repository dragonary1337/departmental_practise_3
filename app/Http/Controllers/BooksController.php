<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorebooksRequest;
use App\Http\Requests\UpdatebooksRequest;
use App\Models\books;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BooksController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'availability_status' => ['nullable', 'in:'.implode(',', books::AVAILABILITY_STATUSES)],
        ]);
        $user = $this->authenticatedUser();
        $books = $user->books()
            ->when(
                $filters['availability_status'] ?? null,
                fn ($query, string $status) => $query->where('availability_status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'filters'));
    }

    public function create(): View
    {
        return view('books.create', ['book' => new books]);
    }

    public function store(StorebooksRequest $request): RedirectResponse
    {
        $this->authenticatedUser()->books()->create($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book created successfully.');
    }

    public function show(books $book): View
    {
        $book = $this->ownedBook($book);

        return view('books.show', compact('book'));
    }

    public function edit(books $book): View
    {
        $book = $this->ownedBook($book);

        return view('books.edit', compact('book'));
    }

    public function update(UpdatebooksRequest $request, books $book): RedirectResponse
    {
        $book = $this->ownedBook($book);
        $book->update($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(books $book): RedirectResponse
    {
        $book = $this->ownedBook($book);
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }

    private function authenticatedUser(): User
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        return $user;
    }

    private function ownedBook(books $book): books
    {
        abort_unless($book->user_id === $this->authenticatedUser()->id, 404);

        return $book;
    }
}
