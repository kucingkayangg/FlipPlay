<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['sometimes', 'string', 'max:255'],
            'sort' => ['sometimes', 'in:latest,oldest'],
        ]);
        $media = Media::withCount('users')->searchTitle($request->query('search'))->orderBy('id', $request->query('sort') === 'latest' ? 'desc' : 'asc')->paginate(10)->withQueryString();
        return MediaResource::collection($media);
    }
    public function show(Media $media)
    {
        return new MediaResource($media->loadCount('users'));
    }
    public function store(StoreMediaRequest $request)
    {
        $data = $request->safe()->except('thumbnail');
        $path = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('thumbnails','public') : null;
        if ($request->hasFile('thumbnail') && !$path) abort(500,'Upload failed');
        try { $media = Media::create($data + ['thumbnail_path'=>$path]); }
        catch (\Throwable $e) { if ($path) Storage::disk('public')->delete($path); throw $e; }
        return (new MediaResource($media->loadCount('users')))->response()->setStatusCode(201);
    }
    public function update(StoreMediaRequest $request, Media $media)
    {
        $data = $request->safe()->except('thumbnail');
        $old = $media->thumbnail_path;
        $path = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails','public');
            if (!$path) abort(500,'Upload failed');
            $data['thumbnail_path'] = $path;
        }
        try { $media->update($data); }
        catch (\Throwable $e) { if ($path) Storage::disk('public')->delete($path); throw $e; }
        if ($path && $old) Storage::disk('public')->delete($old);
        return new MediaResource($media->fresh()->loadCount('users'));
    }
    public function destroy(Media $media)
    {
        $path = $media->thumbnail_path;
        $media->delete();
        if ($path) Storage::disk('public')->delete($path);
        return response()->json(['message' => 'Media berhasil dihapus.'], 200);
    }
}
