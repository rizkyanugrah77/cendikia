<?php

namespace App\Models;

use App\Enums\BookLanguage;
use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{
    protected $fillable = [
        'book_code',
        'title',
        'cover',
        'slug',
        'author',
        'publication_year',
        'language',
        'isbn',
        'number_of_pages',
        'price',
        'synopsis',
        'status',
        'category_id',
        'publisher_id',
    ];

    protected function casts(): array
    {
        return [
            'language' => BookLanguage::class,
            'status' => BookStatus::class,
        ];
    }

    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // public function returnBooks(): HasMany
    // {
    //     return $this->hasMany(ReturnBook::class);
    // }

    // public function fines(): HasMany
    // {
    //     return $this->hasMany(Fine::class);
    // }
}
