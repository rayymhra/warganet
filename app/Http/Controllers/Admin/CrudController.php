<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Schedule, Announcement, Business, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CrudController extends Controller {
    // field => [label, aturan validasi, tipe input]
    private function cfg(string $res): array {
        $all = [
            'schedules' => ['model' => Schedule::class, 'title' => 'Jadwal', 'cats' => 'schedule_categories',
                'status' => ['published' => 'Terbit', 'cancelled' => 'Dibatalkan'],
                'fields' => ['title' => ['Judul kegiatan', 'required|max:150', 'text'], 'description' => ['Keterangan', 'nullable', 'textarea'],
                    'date' => ['Tanggal', 'required|date', 'date'], 'start_time' => ['Jam mulai', 'required', 'time'],
                    'end_time' => ['Jam selesai (boleh kosong)', 'nullable', 'time'], 'location' => ['Tempat', 'required|max:255', 'text']]],
            'announcements' => ['model' => Announcement::class, 'title' => 'Pengumuman', 'cats' => 'announcement_categories',
                'status' => ['published' => 'Terbit', 'draft' => 'Draf (belum tampil)'],
                'fields' => ['title' => ['Judul pengumuman', 'required|max:150', 'text'], 'content' => ['Isi pengumuman', 'required', 'textarea']]],
            'businesses' => ['model' => Business::class, 'title' => 'Usaha Warga', 'cats' => 'business_categories',
                'status' => ['published' => 'Tampil', 'unpublished' => 'Disembunyikan'],
                'fields' => ['name' => ['Nama usaha', 'required|max:150', 'text'], 'description' => ['Deskripsi usaha', 'required', 'textarea'],
                    'address' => ['Alamat / area layanan', 'required', 'textarea'], 'phone' => ['No. WhatsApp / telepon usaha', 'nullable|max:30', 'text'],
                    'operating_hours' => ['Jam buka', 'nullable', 'text']]],
        ];
        abort_unless(isset($all[$res]), 404);
        return $all[$res];
    }

    private function rules(array $c, ?int $id = null): array {
        $r = array_map(fn ($f) => $f[1], $c['fields']);
        $r['category'] = 'required|in:' . implode(',', config('warganet.' . $c['cats']));
        $r['status'] = 'required|in:' . implode(',', array_keys($c['status']));
        if ($c['model'] === Business::class) {
            $r['image'] = 'nullable|image|max:2048';
            $r['service_type'] = 'required|in:' . implode(',', array_keys(config('warganet.service_types')));
            $r['user_id'] = ['nullable', Rule::exists('users', 'id')->where('role', 'vendor'), Rule::unique('businesses', 'user_id')->ignore($id)];
        }
        return $r;
    }

    private function form(string $res, $row = null) {
        $c = $this->cfg($res);
        $q = $c['model']::query();
        if ($res === 'businesses') $q->with('owner');
        return view('admin.crud', ['res' => $res, 'title' => $c['title'], 'fields' => $c['fields'],
            'cats' => config('warganet.' . $c['cats']), 'statuses' => $c['status'], 'rows' => $q->latest()->limit(100)->get(),
            'row' => $row, 'vendors' => $res === 'businesses' ? User::where('role', 'vendor')->orderBy('name')->get() : collect()]);
    }

    public function index(string $res) { return $this->form($res); }

    public function edit(string $res, int $id) {
        return $this->form($res, $this->cfg($res)['model']::findOrFail($id));
    }

    public function store(Request $r, string $res) {
        $c = $this->cfg($res);
        $d = $r->validate($this->rules($c));
        $d['created_by'] = $r->user()->id;
        if ($r->hasFile('image')) $d['image_path'] = $r->file('image')->store('businesses', 'public');
        unset($d['image']);
        if ($res === 'businesses') $d['user_id'] = $d['user_id'] ?? null;
        if ($res === 'announcements') {
            $d['slug'] = Str::slug($d['title']) . '-' . Str::random(5);
            $d['is_important'] = $r->boolean('is_important');
            $d['published_at'] = $d['status'] === 'published' ? now() : null;
        }
        $c['model']::create($d);
        return redirect('/admin/' . $res)->with('ok', 'Data berhasil disimpan.');
    }

    public function update(Request $r, string $res, int $id) {
        $c = $this->cfg($res);
        $row = $c['model']::findOrFail($id);
        $d = $r->validate($this->rules($c, $id));

        if ($res === 'businesses') {
            $d['user_id'] = $d['user_id'] ?? null;
            if ($r->hasFile('image')) {
                if ($row->image_path) Storage::disk('public')->delete($row->image_path);
                $d['image_path'] = $r->file('image')->store('businesses', 'public');
            } elseif ($r->boolean('remove_image') && $row->image_path) {
                Storage::disk('public')->delete($row->image_path);
                $d['image_path'] = null;
            }
        }
        unset($d['image']);

        if ($res === 'announcements') {
            $d['is_important'] = $r->boolean('is_important');
            $d['published_at'] = $d['status'] === 'published' ? ($row->published_at ?? now()) : null;
        }
        $row->update($d);
        return redirect('/admin/' . $res)->with('ok', 'Data berhasil diperbarui.');
    }

    public function destroy(string $res, int $id) {
        $row = $this->cfg($res)['model']::findOrFail($id);
        if ($res === 'businesses' && $row->image_path) Storage::disk('public')->delete($row->image_path);
        $row->delete();
        return redirect('/admin/' . $res)->with('ok', 'Data berhasil dihapus.');
    }
}
