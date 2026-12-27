<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class Drama extends Media
{
    public function __construct(
        int $id,
        string $title,
        string $genre,
        string $synopsis,
        float $rating,
        private int $seasons
    ) {
        parent::__construct($id, $title, $genre, $synopsis, $rating);

        if ($seasons < 1) {
            throw new \InvalidArgumentException('Jumlah season minimal 1.');
        }
    }

    public function getType(): string
    {
        return 'Drama';
    }

    protected function getExtraInfo(): string
    {
        return $this->seasons . ' season';
    }
}
