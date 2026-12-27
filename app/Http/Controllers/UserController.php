<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddMediaToCollectionRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::with('media')->orderBy('id')->paginate(10));
    }
    public function show(User $user)
    {
        return new UserResource($user->load('media'));
    }
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
        return (new UserResource($user->load('media')))->response()->setStatusCode(201);
    }
    public function addToCollection(AddMediaToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated('media_id');
        return DB::transaction(function () use ($user, $mediaId) {
            // Lock this user's row to serialize concurrent updates to the same collection.
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($locked->media()->whereKey($mediaId)->exists()) {
                return response()->json(['message' => 'Media sudah ada di koleksi pengguna.'], 409);
            }
            $locked->media()->attach($mediaId);
            return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi.'], 200);
        });
    }
    public function removeFromCollection(User $user, Media $media)
    {
        return DB::transaction(function () use ($user, $media) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (!$locked->media()->whereKey($media->id)->exists()) {
                return response()->json(['message' => 'Media tidak ada di koleksi pengguna.'], 409);
            }
            $locked->media()->detach($media->id);
            return response()->json(['message' => 'Media berhasil dihapus dari koleksi.'], 200);
        });
    }
}
