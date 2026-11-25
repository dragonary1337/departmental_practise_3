<?php

use App\Exports\BookExport;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;

function createReportBook(User $user, array $attributes = []): void
{
    $user->books()->create(array_merge([
        'title' => 'Default Book',
        'author' => 'Test Author',
        'category' => 'academic',
        'unit_price' => 12.50,
        'description' => 'Test description',
        'availability_status' => 'available',
    ], $attributes));
}

test('reports filter by category and availability and only show the signed-in user books', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    createReportBook($user, ['title' => 'Available Academic']);
    createReportBook($user, [
        'title' => 'Unavailable Academic',
        'availability_status' => 'unavailable',
    ]);
    createReportBook($otherUser, ['title' => 'Another Users Academic']);

    $response = $this->actingAs($user)->get(route('reports.index', [
        'category' => 'academic',
        'availability_status' => 'available',
    ]));

    $response->assertOk()
        ->assertSee('Available Academic')
        ->assertDontSee('Unavailable Academic')
        ->assertDontSee('Another Users Academic')
        ->assertSee('Books by Category: Academic (Available)');
});

test('reports show a clear empty state when no books match', function () {
    $user = User::factory()->create();
    createReportBook($user, ['availability_status' => 'unavailable']);

    $this->actingAs($user)
        ->get(route('reports.index', [
            'category' => 'academic',
            'availability_status' => 'available',
        ]))
        ->assertOk()
        ->assertSee('No books match the selected filters.');
});

test('excel export contains the same filtered book records as the report', function () {
    $user = User::factory()->create();
    createReportBook($user, ['title' => 'Matching Book']);
    createReportBook($user, [
        'title' => 'Non-matching Book',
        'availability_status' => 'unavailable',
    ]);

    Excel::fake();

    $this->actingAs($user)
        ->get(route('reports.export.excel', [
            'category' => 'academic',
            'availability_status' => 'available',
        ]))
        ->assertOk();

    Excel::assertDownloaded('book-inventory.xlsx', function (BookExport $export): bool {
        expect($export->collection()->all())->toEqual([[
            'Matching Book',
            'Test Author',
            'Academic',
            12.5,
            'Available',
        ]]);

        return true;
    });
});

test('pdf export downloads the filtered report', function () {
    $user = User::factory()->create();
    createReportBook($user);

    $this->actingAs($user)
        ->get(route('reports.export.pdf', [
            'category' => 'academic',
            'availability_status' => 'available',
        ]))
        ->assertDownload('book-inventory.pdf');
});
