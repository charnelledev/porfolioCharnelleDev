<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with(['categories','tags'])->get();
        return view('admin.blog.index', compact('blogs'));
    }
public function create()
{
    $categories = BlogCategory::all();
    $tags = Tag::all();
    return view('admin.blog.create', compact('categories', 'tags'));
}



    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'image'=>'nullable|image|mimes:jpg,jpeg,png',
            'categories'=>'nullable|array',
            'tags'=>'nullable|array',
        ]);

        if($request->hasFile('image')) {
            $data['image']=$request->file('image')->store('blogs','public');
        }

        $data['slug']=Str::slug($data['title']);

        $blog=Blog::create($data);

        if(isset($data['categories'])) $blog->categories()->sync($data['categories']);
        if(isset($data['tags'])) $blog->tags()->sync($data['tags']);

        return redirect()->route('admin.blog.index')->with('success','Article créé avec succès.');
    }

    public function show(Blog $blog)
    {
        $blog->load(['categories','tags']);
        return view('admin.blog.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::all();
        $tags = Tag::all();
        $blog->load(['categories','tags']);
        return view('admin.blog.edit', compact('blog','categories','tags'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'image'=>'nullable|image|mimes:jpg,jpeg,png',
            'categories'=>'nullable|array',
            'tags'=>'nullable|array',
        ]);

        if($request->hasFile('image')){
            if($blog->image) Storage::disk('public')->delete($blog->image);
            $data['image']=$request->file('image')->store('blogs','public');
        }

        $data['slug']=Str::slug($data['title']);

        $blog->update($data);

        if(isset($data['categories'])) $blog->categories()->sync($data['categories']);
        if(isset($data['tags'])) $blog->tags()->sync($data['tags']);

        return redirect()->route('admin.blog.index')->with('success','Article mis à jour avec succès.');
    }

    public function destroy(Blog $blog)
    {
        if($blog->image) Storage::disk('public')->delete($blog->image);
        $blog->categories()->detach();
        $blog->tags()->detach();
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success','Article supprimé avec succès.');
    }
}
