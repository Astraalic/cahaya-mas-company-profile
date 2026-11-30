<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller {
    public function index() {
        $galleries = Gallery::latest()->get();
        return view("admin.galleries.index", compact("galleries"));
    }
    public function create() {
        return view("admin.galleries.create");
    }
    public function store(Request $request) {
        $data = $request->validate([
            "title" => "required|string|max:255",
            "category" => "required|string|max:100",
            "caption" => "nullable|string",
            "image" => "required|image|max:2048",
        ]);
        $data["image"] = $request->file("image")->store("galleries", "public");
        Gallery::create($data);
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil ditambahkan.");
    }
    public function edit(Gallery $gallery) {
        return view("admin.galleries.edit", compact("gallery"));
    }
    public function update(Request $request, Gallery $gallery) {
        $data = $request->validate([
            "title" => "required|string|max:255",
            "category" => "required|string|max:100",
            "caption" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);
        if ($request->hasFile("image")) {
            if ($gallery->image) Storage::disk("public")->delete($gallery->image);
            $data["image"] = $request->file("image")->store("galleries", "public");
        }
        $gallery->update($data);
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil diperbarui.");
    }
    public function destroy(Gallery $gallery) {
        if ($gallery->image) Storage::disk("public")->delete($gallery->image);
        $gallery->delete();
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil dihapus.");
    }
}
