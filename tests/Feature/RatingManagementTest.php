<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_rating_crud_validation_and_ownership(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $media = Media::create([
            'title' => 'Rating Test Media', 'type' => 'Movie', 'genre' => 'Drama',
            'synopsis' => 'Test', 'rating' => 8, 'extra_value' => 90,
        ]);

        $this->getJson('/api/ratings')->assertUnauthorized();
        $this->actingAs($a, 'api');

        foreach ([0, 6, 2.5, '4', true] as $invalid) {
            $this->postJson('/api/ratings', ['media_id' => $media->id, 'rating' => $invalid])
                ->assertUnprocessable()->assertJsonValidationErrors('rating');
        }

        $this->postJson('/api/ratings', ['media_id' => $media->id, 'rating' => 4, 'user_id' => $b->id])
            ->assertUnprocessable()->assertJsonValidationErrors('user_id');

        $id = $this->postJson('/api/ratings', ['media_id' => $media->id, 'rating' => 4])
            ->assertCreated()->assertJsonPath('data.user_id', $a->id)->json('data.id');

        $this->postJson('/api/ratings', ['media_id' => $media->id, 'rating' => 5])
            ->assertUnprocessable()->assertJsonValidationErrors('media_id');
        $this->getJson('/api/ratings')->assertOk()->assertJsonCount(1, 'data');
        $this->patchJson('/api/ratings/'.$id, ['rating' => 5])->assertOk()->assertJsonPath('data.rating', 5);
        $this->patchJson('/api/ratings/'.$id, ['rating' => 7])->assertUnprocessable();

        $this->actingAs($b, 'api');
        $this->getJson('/api/ratings')->assertOk()->assertJsonCount(0, 'data');
        $this->patchJson('/api/ratings/'.$id, ['rating' => 1])->assertForbidden();
        $this->deleteJson('/api/ratings/'.$id)->assertForbidden();
        $this->postJson('/api/ratings', ['media_id' => $media->id, 'rating' => 2])->assertCreated();

        $this->actingAs($a, 'api');
        $this->deleteJson('/api/ratings/'.$id)->assertOk();
        $this->getJson('/api/ratings')->assertOk()->assertJsonCount(0, 'data');
        $this->assertDatabaseMissing('ratings', ['id' => $id]);
        $this->assertSame(1, Rating::count());
    }
}
