<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VendorCheckIn extends Model {
    protected $guarded = [];
    protected $casts = ['checked_in_at' => 'datetime', 'expires_at' => 'datetime'];
    public function business() { return $this->belongsTo(Business::class); }
    public function isActive(): bool { return $this->expires_at->isFuture(); }
}
