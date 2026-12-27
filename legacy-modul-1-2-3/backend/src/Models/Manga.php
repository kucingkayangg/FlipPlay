<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class Manga extends Media
{
    public function __construct(
        int $id,
        string $title,
        string $genre,
        string $synopsis,
        float $rating,
        private int $chapters
    ) {
        parent::__construct($id, $title, $genre, $synopsis, $rating);

        if ($chapters < 1) {
            throw new \InvalidArgumentException('Jumlah chapter minimal 1.');
        }
    }

    public function getType(): string
    {
        return 'Manga';
    }

    protected function getExtraInfo(): string
    {
        return $this->chapters . ' chapter';
    }
}
