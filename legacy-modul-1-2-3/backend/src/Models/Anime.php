<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class Anime extends Media
{
    public function __construct(
        int $id,
        string $title,
        string $genre,
        string $synopsis,
        float $rating,
        private int $episodes
    ) {
        parent::__construct($id, $title, $genre, $synopsis, $rating);

        if ($episodes < 1) {
            throw new \InvalidArgumentException('Jumlah episode minimal 1.');
        }
    }

    public function getType(): string
    {
        return 'Anime';
    }

    protected function getExtraInfo(): string
    {
        return $this->episodes . ' episode';
    }
}
