<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {
    public function index() {
        $products = Product::latest()->get();
        return view("admin.products.index", compact("products"));
    }
    public function create() {
        return view("admin.products.create");
    }
    public function store(Request $request) {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "category" => "required|string|max:100",
            "price" => "required|numeric|min:0",
            "description" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);
        if ($request->hasFile("image")) {
            $data["image"] = $request->file("image")->store("products", "public");
        }
        Product::create($data);
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil ditambahkan.");
    }
    public function edit(Product $product) {
        return view("admin.products.edit", compact("product"));
    }
    public function update(Request $request, Product $product) {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "category" => "required|string|max:100",
            "price" => "required|numeric|min:0",
            "description" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);
        if ($request->hasFile("image")) {
            if ($product->image) Storage::disk("public")->delete($product->image);
            $data["image"] = $request->file("image")->store("products", "public");
        }
        $product->update($data);
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil diperbarui.");
    }
    public function destroy(Product $product) {
        if ($product->image) Storage::disk("public")->delete($product->image);
        $product->delete();
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil dihapus.");
    }
    public function exportPdf() {
        $products = Product::all();
        $profile = CompanyProfile::first();
        $pdf = Pdf::loadView("admin.products.pdf", compact("products", "profile"));
        return $pdf->stream("laporan-produk-pt-cahaya-mas.pdf");
    }
}
