<?php

namespace App\Models;

use Database\Factories\BooksFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class books extends Model
{
    public const CATEGORIES = ['fiction', 'nonfiction', 'academic', 'childrenBook'];

    public const AVAILABILITY_STATUSES = ['available', 'unavailable'];

    /** @use HasFactory<BooksFactory> */
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'title',
        'author',
        'category',
        'unit_price',
        'description',
        'availability_status',
    ];

    #[Override]
    protected function casts()
    {
        return ['unit_price' => 'decimal:2'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
