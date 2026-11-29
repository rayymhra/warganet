<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User, Business};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class VendorController extends Controller {
    public function index() {
        return view('admin.vendors', [
            'vendors' => User::with('business')->where('role', 'vendor')->latest()->get(),
            'freeBusinesses' => Business::whereNull('user_id')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $r) {
        $d = $r->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'nullable|max:20',
            'password' => 'required|min:8',
            'business_id' => ['nullable', Rule::exists('businesses', 'id')->whereNull('user_id')],
        ]);
        $u = User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password'])]);
        $u->forceFill(['role' => 'vendor', 'phone' => $d['phone'] ?? null])->save();
        if (!empty($d['business_id'])) Business::whereKey($d['business_id'])->update(['user_id' => $u->id]);
        return back()->with('ok', 'Akun vendor berhasil dibuat.');
    }

    public function destroy(User $user) {
        abort_unless($user->role === 'vendor', 404);
        $user->delete(); // usaha tetap ada (user_id menjadi null)
        return back()->with('ok', 'Akun vendor dihapus.');
    }
}
