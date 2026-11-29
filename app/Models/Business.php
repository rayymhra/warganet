<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Business extends Model {
    protected $guarded = [];
    protected $casts = ['delivery_available' => 'boolean'];

    public function owner() { return $this->belongsTo(User::class, 'user_id'); }
    public function checkIns() { return $this->hasMany(VendorCheckIn::class)->latest('checked_in_at'); }
    public function latestCheckIn() { return $this->hasOne(VendorCheckIn::class)->latestOfMany('checked_in_at'); }
    public function pokes() { return $this->hasMany(Poke::class); }

    /** current = lokasi masih berlaku, expired = sudah lewat masa berlaku, none = belum pernah check-in */
    public function locationState(): string {
        $c = $this->latestCheckIn;
        if (!$c) return 'none';
        return $c->isActive() ? 'current' : 'expired';
    }
}
