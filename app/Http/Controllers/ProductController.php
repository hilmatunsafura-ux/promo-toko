<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::with('category');
        if ($r->q)        $q->where('nama', 'like', '%' . $r->q . '%');
        if ($r->kategori) $q->where('category_id', $r->kategori);

        return view('produk.index', [
            'products' => $q->latest()->paginate(10)->withQueryString(),
            'categories' => Category::withCount('products')->orderBy('nama')->get(),
            'total' => Product::count(),
        ]);
    }

    public function create()
    {
        return view('produk.form', ['product' => new Product, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function store(Request $r)
    {
        $data = $this->rules($r);
        if ($r->hasFile('gambar')) $data['gambar'] = $this->simpanGambar($r);
        Product::create($data);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('produk.form', ['product' => $product, 'categories' => Category::orderBy('nama')->get()]);
    }

    public function update(Request $r, Product $product)
    {
        $data = $this->rules($r);

        if ($r->hasFile('gambar')) {
            $this->hapusGambar($product);
            $data['gambar'] = $this->simpanGambar($r);
        } elseif ($r->boolean('hapus_gambar')) {
            $this->hapusGambar($product);
            $data['gambar'] = null;
        }

        $product->update($data);
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $this->hapusGambar($product);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }

    private function rules(Request $r): array
    {
        $data = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
        unset($data['gambar']);
        return $data;
    }

    // Simpan langsung ke public/uploads/produk (tanpa storage:link)
    private function simpanGambar(Request $r): string
    {
        $file = $r->file('gambar');
        $nama = Str::slug($r->nama) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/produk'), $nama);
        return 'uploads/produk/' . $nama;
    }

    // Hanya hapus file hasil upload, bukan gambar bawaan
    private function hapusGambar(Product $p): void
    {
        if ($p->gambar && str_starts_with($p->gambar, 'uploads/')) {
            File::delete(public_path($p->gambar));
        }
    }
}
