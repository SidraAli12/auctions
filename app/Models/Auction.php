<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product',
        'auction_start',
        'auction_end',
        'status',
    ];

    protected $casts = [
        'auction_start' => 'datetime',
        'auction_end' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function refreshStatus()
    {
        if ($this->status === 'sold') return;

        $now = Carbon::now();
        if ($this->auction_end && $now->greaterThan($this->auction_end)) {
            $this->update(['status' => 'expired']);
        } elseif ($this->auction_start && $now->greaterThanOrEqualTo($this->auction_start)) {
            $this->update(['status' => 'started']);
        } else {
            $this->update(['status' => 'pending']);
        }
    }

    public function markSold($bid)
    {
        $this->update(['status' => 'sold']);
        $bid->update(['winner' => true]);
    }
    public function isOpen()
{
    return now()->between($this->auction_start, $this->auction_end);
}

// 
}
