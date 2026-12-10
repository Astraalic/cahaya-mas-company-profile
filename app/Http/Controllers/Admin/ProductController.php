<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view("admin.products.index", compact("products"));
    }

    public function create()
    {
        return view("admin.products.create");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "category" => "required|string|max:100",
            "price" => "required|numeric|min:0",
            "description" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            $data["image"] = $this->uploadProductImage($request->file("image"));
        }

        Product::create($data);
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        return view("admin.products.edit", compact("product"));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            "name" => "required|string|max:255",
            "category" => "required|string|max:100",
            "price" => "required|numeric|min:0",
            "description" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            $this->deleteProductImage($product->image);
            $data["image"] = $this->uploadProductImage($request->file("image"));
        }

        $product->update($data);
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        $this->deleteProductImage($product->image);
        $product->delete();
        return redirect()->route("admin.products.index")->with("success", "Produk berhasil dihapus.");
    }

    public function exportPdf()
    {
        $products = Product::all();
        $profile = CompanyProfile::first();
        $pdf = Pdf::loadView("admin.products.pdf", compact("products", "profile"));
        return $pdf->stream("laporan-produk-pt-cahaya-mas.pdf");
    }

    private function uploadProductImage($file): string
    {
        $mime = $file->getMimeType() ?: "image/jpeg";
        $content = file_get_contents($file->getRealPath());

        return "data:" . $mime . ";base64," . base64_encode($content);
    }

    private function deleteProductImage(?string $imagePath): void
    {
        if (!$imagePath || Str::startsWith($imagePath, ["data:image", "http://", "https://"])) {
            return;
        }

        $cleanPath = ltrim($imagePath, "/");
        $publicFile = public_path($cleanPath);
        if (file_exists($publicFile) && is_file($publicFile)) {
            @unlink($publicFile);
        }

        $storageRel = preg_replace("#^storage/#", "", $cleanPath);
        if ($storageRel && Storage::disk("public")->exists($storageRel)) {
            Storage::disk("public")->delete($storageRel);
        }
    }
}