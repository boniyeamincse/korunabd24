<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemMedia;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    public function index()
    {
        // Fetch all media items, ordered by newest first
        $mediaItems = Media::orderBy('created_at', 'desc')->paginate(24);
        return view('admin.media.index', compact('mediaItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // max 10MB
        ]);

        $systemMedia = SystemMedia::find(1);

        if (!$systemMedia) {
            return back()->with('error', 'System Media record not found.');
        }

        $systemMedia->addMediaFromRequest('file')->toMediaCollection('default');

        return back()->with('success', 'Image uploaded successfully!');
    }

    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);
        $media->delete();

        return back()->with('success', 'Image deleted successfully!');
    }
}
