<?php

use App\Models\User;
use Database\Seeders\BooksSeeder;

function bookManagementAttributes(array $overrides = []): array
{
    return array_merge([
        'title' => 'The Example Book',
        'author' => 'Example Author',
        'category' => 'academic',
        'unit_price' => '18.50',
        'description' => 'A sample book description.',
        'availability_status' => 'available',
    ], $overrides);
}

test('a user can create a book and see it in their inventory', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('books.store'), bookManagementAttributes());

    $response->assertRedirect(route('books.index'))
        ->assertSessionHas('success', 'Book created successfully.');

    $this->assertDatabaseHas('books', [
        'user_id' => $user->id,
        'title' => 'The Example Book',
        'category' => 'academic',
        'availability_status' => 'available',
    ]);

    $this->actingAs($user)
        ->get(route('books.index'))
        ->assertOk()
        ->assertSee('The Example Book');
});

test('book create and edit forms are available to authenticated users', function () {
    $user = User::factory()->create();
    $book = $user->books()->create(bookManagementAttributes());

    $this->actingAs($user)
        ->get(route('books.create'))
        ->assertOk()
        ->assertSee('Add Book')
        ->assertSee('Choose category');

    $this->get(route('books.edit', $book))
        ->assertOk()
        ->assertSee('The Example Book')
        ->assertSee('Save Changes');

    $this->get(route('books.show', $book))
        ->assertOk()
        ->assertSee('A sample book description.');
});

test('book creation validates submitted fields', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('books.create'))
        ->post(route('books.store'), bookManagementAttributes([
            'title' => '',
            'category' => 'invalid',
            'unit_price' => '-1',
        ]))
        ->assertRedirect(route('books.create'))
        ->assertSessionHasErrors(['title', 'category', 'unit_price']);

    expect($user->books()->count())->toBe(0);
});

test('a user can update and delete their own book', function () {
    $user = User::factory()->create();
    $book = $user->books()->create(bookManagementAttributes());

    $this->actingAs($user)
        ->put(route('books.update', $book), bookManagementAttributes([
            'title' => 'Updated Title',
            'availability_status' => 'unavailable',
        ]))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success', 'Book updated successfully.');

    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Updated Title',
        'availability_status' => 'unavailable',
    ]);

    $this->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success', 'Book deleted successfully.');

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

test('a user cannot view or modify another users book', function () {
    $user = User::factory()->create();
    $owner = User::factory()->create();
    $book = $owner->books()->create(bookManagementAttributes());

    $this->actingAs($user)
        ->get(route('books.show', $book))
        ->assertNotFound();

    $this->put(route('books.update', $book), bookManagementAttributes(['title' => 'Stolen Update']))
        ->assertNotFound();

    $this->delete(route('books.destroy', $book))
        ->assertNotFound();

    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'The Example Book',
        'user_id' => $owner->id,
    ]);
});

test('database seeding creates sample books and can be repeated safely', function () {
    $this->seed();
    $this->seed();

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect($user->books()->count())->toBe(8);
});

test('book seeder creates all eight demonstration records across all categories and statuses', function () {
    $this->seed(BooksSeeder::class);
    $user = User::where('email', 'test@example.com')->firstOrFail();
    $books = $user->books()->get();

    expect($books)->toHaveCount(8)
        ->and($books->pluck('category')->unique()->sort()->values()->all())
        ->toBe(['academic', 'childrenBook', 'fiction', 'nonfiction'])
        ->and($books->pluck('availability_status')->unique()->sort()->values()->all())
        ->toBe(['available', 'unavailable'])
        ->and($books->every(fn ($book) => filled($book->author)
            && filled($book->description)
            && is_numeric($book->unit_price)))
        ->toBeTrue();

    $this->seed(BooksSeeder::class);

    expect($user->books()->count())->toBe(8);
});
