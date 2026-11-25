<?php

namespace App\Http\Controllers;

use App\Exports\BookExport;
use App\Models\books;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($user, $filters)
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $categories = books::CATEGORIES;
        $title = $this->reportTitle($filters);

        return view('reports.index', compact('books', 'categories', 'filters', 'title'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $user = $this->authenticatedUser();
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($user, $filters)
            ->orderBy('title')
            ->get();

        return Excel::download(new BookExport($books), 'book-inventory.xlsx');
    }

    public function exportPDF(Request $request): Response
    {
        $user = $this->authenticatedUser();
        $filters = $this->validatedFilters($request);
        $books = $this->filteredBooks($user, $filters)
            ->orderBy('title')
            ->get();
        $title = $this->reportTitle($filters);

        return Pdf::loadView('reports.pdf', compact('books', 'filters', 'title'))
            ->download('book-inventory.pdf');
    }

    private function authenticatedUser(): User
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        return $user;
    }

    /**
     * @return array{category?: string, availability_status?: string}
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'category' => ['nullable', 'in:'.implode(',', books::CATEGORIES)],
            'availability_status' => ['nullable', 'in:'.implode(',', books::AVAILABILITY_STATUSES)],
        ]);
    }

    /**
     * @param  array{category?: string, availability_status?: string}  $filters
     * @return HasMany<books, User>
     */
    private function filteredBooks(User $user, array $filters): HasMany
    {
        $query = $user->books();

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['availability_status'])) {
            $query->where('availability_status', $filters['availability_status']);
        }

        return $query;
    }

    /**
     * @param  array{category?: string, availability_status?: string}  $filters
     */
    private function reportTitle(array $filters): string
    {
        if (($filters['category'] ?? null) !== null) {
            $title = 'Books by Category: '.str($filters['category'])->headline();
        } elseif (($filters['availability_status'] ?? null) === 'available') {
            $title = 'Available Books';
        } elseif (($filters['availability_status'] ?? null) === 'unavailable') {
            $title = 'Unavailable Books';
        } else {
            $title = 'Book Price List';
        }

        if (($filters['category'] ?? null) !== null && ($filters['availability_status'] ?? null) !== null) {
            $title .= ' ('.str($filters['availability_status'])->headline().')';
        }

        return $title;
    }
}
