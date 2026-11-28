<?php
namespace App\Http\Controllers;

use App\Models\{Category, Promo};
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::with('category')->orderByDesc('is_active')->orderByDesc('selesai')->paginate(8);
        return view('promo.index', [
            'promos' => $promos,
            'hitung' => ['semua' => Promo::count(), 'aktif' => Promo::berlaku()->count()],
        ]);
    }

    public function create()
    {
        return view('promo.form', ['promo' => new Promo, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        Promo::create($this->data($r));
        return redirect()->route('promo.index')->with('success', 'Promo berhasil disimpan.');
    }

    public function edit(Promo $promo)
    {
        return view('promo.form', ['promo' => $promo, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function update(Request $r, Promo $promo)
    {
        $promo->update($this->data($r));
        return redirect()->route('promo.index')->with('success', 'Promo berhasil diubah.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return back()->with('success', 'Promo dihapus.');
    }

    public function toggle(Promo $promo)
    {
        $promo->update(['is_active' => !$promo->is_active]);
        return back()->with('success', 'Promo "' . $promo->nama . '" ' . ($promo->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    private function data(Request $r): array
    {
        $data = $r->validate([
            'nama' => 'required|string|max:100',
            'tipe' => 'required|in:persen,nominal',
            'nilai' => 'required|integer|min:1' . ($r->tipe === 'persen' ? '|max:100' : ''),
            'min_belanja' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
        ], [
            'nilai.max' => 'Diskon persen tidak boleh lebih dari 100.',
            'selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);
        $data['min_belanja'] = $data['min_belanja'] ?? 0;
        $data['is_active'] = $r->boolean('is_active');
        return $data;
    }
}
