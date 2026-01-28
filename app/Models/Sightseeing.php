<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sightseeing extends Model
{
    use HasFactory;

    protected $table = 'sightseeing_listings';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'entry_fee',
        'duration_hours',
        'category',
        'best_season',
        'location',
        'organizer_name',
        'contact_email',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
