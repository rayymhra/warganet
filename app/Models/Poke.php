<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Poke extends Model {
    protected $guarded = [];
    protected $casts = ['responded_at' => 'datetime'];
    public function business() { return $this->belongsTo(Business::class); }
    public function resident() { return $this->belongsTo(User::class, 'resident_id'); }
    public function vendor() { return $this->belongsTo(User::class, 'vendor_user_id'); }
    public function conversation() { return $this->hasOne(Conversation::class); }
}
