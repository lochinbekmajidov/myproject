<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    
    public function index()
    {
        $blogs = Blogs::all();
        return view('blogs.index', compact('blogs'));
    }

    
    public function create()
    {
        return view('blogs.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'text' => 'required|string',
        ]);

        Blog::create($validated);

        return redirect()->route('blogs.index')->with('success', 'Blog muvaffaqiyatli qo‘shildi!');
    }

    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }


    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

   
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'text' => 'required|string',
        ]);

        $blog->update($validated);

        return redirect()->route('blogs.index')->with('success', 'Blog yangilandi!');
    }

    
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blog o‘chirildi!');
    }
}
