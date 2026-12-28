<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RatingController extends Controller
{
    // Identitas selalu diambil dari JWT pengguna, bukan dari input frontend.
    public function index(Request $request)
    {
        $ratings = $request->user()->ratings()
            ->with('media:id,title,type,genre')
            ->latest('id')->get();

        return response()->json(['data' => $ratings]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'media_id' => ['required', 'integer', 'exists:media,id'],
            'rating' => $this->ratingRules(),
            'user_id' => ['prohibited'],
        ]);
        $user = $request->user();

        if ($user->ratings()->where('media_id', $data['media_id'])->exists()) {
            throw $this->duplicateError();
        }

        // Unique constraint juga menolak duplikat pada request bersamaan.
        try {
            $rating = $user->ratings()->create($data);
        } catch (UniqueConstraintViolationException $exception) {
            throw $this->duplicateError();
        }

        return response()->json([
            'message' => 'Rating berhasil diberikan.',
            'data' => $rating->load('media:id,title,type,genre'),
        ], 201);
    }

    public function update(Request $request, Rating $rating)
    {
        $this->checkOwner($request, $rating);
        $data = $request->validate([
            'rating' => $this->ratingRules(),
            'user_id' => ['prohibited'],
            'media_id' => ['prohibited'],
        ]);

        $rating->update($data);

        return response()->json([
            'message' => 'Rating berhasil diubah.',
            'data' => $rating->load('media:id,title,type,genre'),
        ]);
    }

    public function destroy(Request $request, Rating $rating)
    {
        $this->checkOwner($request, $rating);
        $rating->delete();

        return response()->json(['message' => 'Rating berhasil dihapus.']);
    }

    private function checkOwner(Request $request, Rating $rating): void
    {
        abort_unless((int) $rating->user_id === (int) $request->user()->id, 403,
            'Anda hanya dapat mengelola rating milik sendiri.');
    }

    private function ratingRules(): array
    {
        return ['bail', 'required', 'integer', 'between:1,5',
            function ($attribute, $value, $fail) {
                if (!is_int($value)) {
                    $fail('Rating harus berupa bilangan bulat 1 sampai 5 (angka JSON).');
                }
            },
        ];
    }

    private function duplicateError(): ValidationException
    {
        return ValidationException::withMessages([
            'media_id' => ['Anda sudah memberikan rating untuk media ini. Ubah melalui Rating Saya.'],
        ]);
    }
}
