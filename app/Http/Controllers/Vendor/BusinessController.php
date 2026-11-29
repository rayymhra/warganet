<?php
namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BusinessController extends Controller {
    use OwnsBusiness;

    public function edit(Request $r) { return view('vendor.business', ['b' => $this->biz($r)]); }

    // Hanya kolom yang diizinkan; nama & kategori hanya bisa diubah pengurus.
    public function update(Request $r) {
        $b = $this->biz($r);
        $d = $r->validate([
            'description' => 'required|string', 'address' => 'required|string',
            'phone' => 'nullable|max:30', 'operating_hours' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
        $d['delivery_available'] = $r->boolean('delivery_available');
        if ($r->hasFile('image')) {
            if ($b->image_path) Storage::disk('public')->delete($b->image_path);
            $d['image_path'] = $r->file('image')->store('businesses', 'public');
        }
        unset($d['image']);
        $b->update($d);
        return back()->with('ok', 'Profil usaha diperbarui.');
    }

    public function availability(Request $r) {
        $d = $r->validate(['availability_status' => 'required|in:' . implode(',', array_keys(config('warganet.availability')))]);
        $this->biz($r)->update($d);
        return back()->with('ok', 'Status ketersediaan diperbarui.');
    }
}
