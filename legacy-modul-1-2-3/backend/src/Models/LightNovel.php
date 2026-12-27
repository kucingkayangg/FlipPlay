<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class LightNovel extends Media
{
    public function __construct(
        int $id,
        string $title,
        string $genre,
        string $synopsis,
        float $rating,
        private int $volumes
    ) {
        parent::__construct($id, $title, $genre, $synopsis, $rating);

        if ($volumes < 1) {
            throw new \InvalidArgumentException('Jumlah volume minimal 1.');
        }
    }

    public function getType(): string
    {
        return 'Light Novel';
    }

    protected function getExtraInfo(): string
    {
        return $this->volumes . ' volume';
    }
}
