<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function index()
    {
        $abouts = About::all();
        return view('admin.about.index', compact('abouts'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'cv' => 'nullable|mimes:pdf',
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('abouts', 'public');
        }

        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')->store('abouts', 'public');
        }

        About::create($data);

        return redirect()->route('admin.about.index')->with('success', 'À propos créé avec succès.');
    }

    public function edit(About $about)
    {
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'cv' => 'nullable|mimes:pdf',
        ]);

        if ($request->hasFile('profile_image')) {
            if ($about->profile_image) Storage::disk('public')->delete($about->profile_image);
            $data['profile_image'] = $request->file('profile_image')->store('abouts', 'public');
        }

        if ($request->hasFile('cv')) {
            if ($about->cv) Storage::disk('public')->delete($about->cv);
            $data['cv'] = $request->file('cv')->store('abouts', 'public');
        }

        $about->update($data);

        return redirect()->route('admin.about.index')->with('success', 'À propos mis à jour avec succès.');
    }
    public function show(About $about)
{
    return view('admin.about.show', compact('about'));
}


    public function destroy(About $about)
    {
        if ($about->profile_image) Storage::disk('public')->delete($about->profile_image);
        if ($about->cv) Storage::disk('public')->delete($about->cv);
        $about->delete();

        return redirect()->route('admin.about.index')->with('success', 'À propos supprimé avec succès.');
    }
}
