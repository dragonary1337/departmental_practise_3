<?php

namespace App\Exports;

use App\Models\books;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    /**
     * @param  EloquentCollection<int, books>  $books
     */
    public function __construct(private readonly EloquentCollection $books) {}

    /**
     * @return Collection<int, array{string, string, string, float, string}>
     */
    public function collection(): Collection
    {
        return $this->books->map(fn ($book) => [
            $book->title,
            $book->author,
            (string) str($book->category)->headline(),
            (float) $book->unit_price,
            (string) str($book->availability_status)->headline(),
        ]);
    }

    public function headings(): array
    {
        return [
            'Title',
            'Author',
            'Category',
            'Unit Price',
            'Availability Status',
        ];
    }
}
