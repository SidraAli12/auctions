<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'auction_end'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    /**
     * Update status based on start/end times.
     * Returns $this (fresh).
     */
    public function refreshStatus()
    {
        $now = Carbon::now();

        // If end passed -> expired
        if ($this->auction_end && $this->auction_end->lte($now) && $this->status !== 'expired') {
            $this->status = 'expired';
            $this->save();
            return $this;
        }

        // If start passed and still pending -> started
        if ($this->auction_start && $this->auction_start->lte($now) && $this->status === 'pending') {
            $this->status = 'started';
            $this->save();
        }

        return $this;
    }
}
