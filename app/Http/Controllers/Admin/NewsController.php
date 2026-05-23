<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with(['author', 'category'])->latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,pending,published',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->title) . '-' . uniqid();
        
        $data['is_breaking'] = $request->has('is_breaking');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_sticky'] = $request->has('is_sticky');

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        $news = News::create($data);

        $this->syncTags($news, $request->tags);

        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function show(string $id)
    {
        // View on frontend
    }

    public function edit(string $id)
    {
        $news = News::findOrFail($id);
        $categories = Category::all();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:draft,pending,published',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();
        $data['is_breaking'] = $request->has('is_breaking');
        $data['is_featured'] = $request->has('is_featured');
        $data['is_sticky'] = $request->has('is_sticky');

        if ($request->hasFile('featured_image')) {
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        $news->update($data);

        $this->syncTags($news, $request->tags);

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    private function syncTags(News $news, $tagsInput)
    {
        $tagIds = [];
        if (!empty($tagsInput)) {
            $tags = json_decode($tagsInput, true);
            if (is_array($tags)) {
                foreach ($tags as $tagData) {
                    $tagName = $tagData['value'];
                    $tag = Tag::firstOrCreate(
                        ['name' => $tagName],
                        ['slug' => Str::slug($tagName), 'usage_count' => 0]
                    );
                    $tagIds[] = $tag->id;
                }
            }
        }
        $news->tags()->sync($tagIds);

        // Update usage counts
        if (!empty($tagIds)) {
            foreach (Tag::whereIn('id', $tagIds)->get() as $tag) {
                $tag->update(['usage_count' => $tag->news()->count()]);
            }
        }
    }

    public function destroy(string $id)
    {
        $news = News::findOrFail($id);
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
