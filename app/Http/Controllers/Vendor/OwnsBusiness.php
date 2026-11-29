<?php
namespace App\Http\Controllers\Vendor;
use App\Models\Business;
use Illuminate\Http\Request;

trait OwnsBusiness {
    /** Selalu ambil usaha dari akun yang sedang login, tidak pernah dari input browser. */
    protected function biz(Request $r): Business {
        $b = $r->user()->business;
        abort_unless($b, 403, 'Akun vendor Anda belum terhubung dengan usaha. Hubungi pengurus RT/RW.');
        return $b;
    }
}
