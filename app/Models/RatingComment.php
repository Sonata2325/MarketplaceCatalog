<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatingComment extends Model
{
    use HasFactory;

    protected $table = 'ratings_comments';

    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'province',
        'comment',
        'is_approved',
        'helpful_count',
        'guest_name',
        'guest_email',
        'guest_phone',
        'activation_token',
        'activated_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'is_approved' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function helpfulUsers()
    {
        return $this->belongsToMany(User::class, 'rating_helpful');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function isGuest(): bool
    {
        return !is_null($this->guest_email);
    }

    public function markAsHelpful(User $user): bool
    {
        if ($this->helpfulUsers()->where('user_id', $user->id)->exists()) {
            return false;
        }
        $this->helpfulUsers()->attach($user->id);
        $this->increment('helpful_count');
        return true;
    }
}
