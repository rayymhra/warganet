<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model {
    protected $guarded = [];
    public function poke() { return $this->belongsTo(Poke::class); }
    public function business() { return $this->belongsTo(Business::class); }
    public function resident() { return $this->belongsTo(User::class, 'resident_id'); }
    public function vendor() { return $this->belongsTo(User::class, 'vendor_user_id'); }
    public function messages() { return $this->hasMany(Message::class)->oldest(); }
}
