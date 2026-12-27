<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class Movie extends Media
{
    public function __construct(
        int $id,
        string $title,
        string $genre,
        string $synopsis,
        float $rating,
        private int $durationMinutes
    ) {
        parent::__construct($id, $title, $genre, $synopsis, $rating);

        if ($durationMinutes < 1) {
            throw new \InvalidArgumentException('Durasi film minimal 1 menit.');
        }
    }

    public function getType(): string
    {
        return 'Movie';
    }

    protected function getExtraInfo(): string
    {
        return $this->durationMinutes . ' menit';
    }
}
