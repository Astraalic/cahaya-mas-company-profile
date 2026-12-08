<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view("admin.galleries.index", compact("galleries"));
    }

    public function create()
    {
        return view("admin.galleries.create");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            "title" => "required|string|max:255",
            "category" => "required|string|max:100",
            "caption" => "nullable|string",
            "image" => "required|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            $data["image"] = $this->uploadGalleryImage($request->file("image"));
        }

        Gallery::create($data);
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil ditambahkan.");
    }

    public function edit(Gallery $gallery)
    {
        return view("admin.galleries.edit", compact("gallery"));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            "title" => "required|string|max:255",
            "category" => "required|string|max:100",
            "caption" => "nullable|string",
            "image" => "nullable|image|max:2048",
        ]);

        if ($request->hasFile("image")) {
            $this->deleteGalleryImage($gallery->image);
            $data["image"] = $this->uploadGalleryImage($request->file("image"));
        }

        $gallery->update($data);
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil diperbarui.");
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteGalleryImage($gallery->image);
        $gallery->delete();
        return redirect()->route("admin.galleries.index")->with("success", "Foto galeri berhasil dihapus.");
    }

    private function uploadGalleryImage($file): string
    {
        $targetDir = public_path("uploads/galleries");
        if (!file_exists($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: "jpg");
        $filename = time() . "_" . uniqid() . "." . $ext;
        $file->move($targetDir, $filename);

        return "uploads/galleries/" . $filename;
    }

    private function deleteGalleryImage(?string $imagePath): void
    {
        if (!$imagePath) {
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