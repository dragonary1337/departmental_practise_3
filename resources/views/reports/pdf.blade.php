<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 20px; margin-bottom: 6px; }
        p { color: #666; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #bbb; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .price { text-align: right; }
        .empty { text-align: center; color: #666; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Generated {{ now()->format('Y-m-d H:i') }} · {{ $books->count() }} {{ Str::plural('book', $books->count()) }}</p>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th class="price">Unit Price</th>
                <th>Availability Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ str($book->category)->headline() }}</td>
                    <td class="price">{{ number_format((float) $book->unit_price, 2) }}</td>
                    <td>{{ str($book->availability_status)->headline() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">No books match the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>