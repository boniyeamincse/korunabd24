<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('news')->orderBy('usage_count', 'desc')->paginate(20);
        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255|unique:tags,name'
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'usage_count' => 0
        ]);

        return back()->with('success', 'Tag created successfully.');
    }

    public function update(Request $request, string $id)
    {
        $tag = Tag::findOrFail($id);
        
        $request->validate([
            'name' => 'required|max:255|unique:tags,name,'.$id
        ]);

        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Tag updated successfully.');
    }

    public function destroy(string $id)
    {
        Tag::findOrFail($id)->delete();
        return back()->with('success', 'Tag deleted successfully.');
    }

    // API Endpoint for Auto-suggest
    public function search(Request $request)
    {
        $query = $request->get('q');
        if (empty($query)) return response()->json([]);

        $tags = Tag::where('name', 'LIKE', "%{$query}%")
                   ->orderBy('usage_count', 'desc')
                   ->limit(10)
                   ->get(['id', 'name', 'slug']);

        return response()->json($tags);
    }
}
