<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller {
    public function index() {
        $profiles = CompanyProfile::all();
        return view("admin.profile.index", compact("profiles"));
    }
    public function create() {
        return view("admin.profile.create");
    }
    public function store(Request $request) {
        $data = $request->validate([
            "company_name" => "required|string|max:255",
            "tagline" => "nullable|string|max:255",
            "about" => "nullable|string",
            "vision" => "nullable|string",
            "mission" => "nullable|string",
            "address" => "nullable|string",
            "email" => "nullable|email",
            "phone" => "nullable|string|max:50",
            "logo" => "nullable|image|max:2048",
        ]);
        if ($request->hasFile("logo")) {
            $data["logo"] = $request->file("logo")->store("logos", "public");
        }
        CompanyProfile::create($data);
        return redirect()->route("admin.profile.index")->with("success", "Profil perusahaan berhasil ditambahkan.");
    }
    public function edit(CompanyProfile $profile) {
        return view("admin.profile.edit", compact("profile"));
    }
    public function update(Request $request, CompanyProfile $profile) {
        $data = $request->validate([
            "company_name" => "required|string|max:255",
            "tagline" => "nullable|string|max:255",
            "about" => "nullable|string",
            "vision" => "nullable|string",
            "mission" => "nullable|string",
            "address" => "nullable|string",
            "email" => "nullable|email",
            "phone" => "nullable|string|max:50",
            "logo" => "nullable|image|max:2048",
        ]);
        if ($request->hasFile("logo")) {
            if ($profile->logo) Storage::disk("public")->delete($profile->logo);
            $data["logo"] = $request->file("logo")->store("logos", "public");
        }
        $profile->update($data);
        return redirect()->route("admin.profile.index")->with("success", "Profil perusahaan berhasil diperbarui.");
    }
    public function destroy(CompanyProfile $profile) {
        if ($profile->logo) Storage::disk("public")->delete($profile->logo);
        $profile->delete();
        return redirect()->route("admin.profile.index")->with("success", "Profil perusahaan berhasil dihapus.");
    }
}
