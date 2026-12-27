<?php
declare(strict_types=1);

namespace FlipPlay\Models;

abstract class Media
{
    public function __construct(
        private int $id,
        private string $title,
        private string $genre,
        private string $synopsis,
        private float $rating
    ) {
        if ($id < 1) {
            throw new \InvalidArgumentException('ID media harus lebih dari 0.');
        }

        if (trim($title) === '') {
            throw new \InvalidArgumentException('Judul media tidak boleh kosong.');
        }

        if ($rating < 0 || $rating > 10) {
            throw new \InvalidArgumentException('Rating harus berada pada rentang 0 sampai 10.');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function getSynopsis(): string
    {
        return $this->synopsis;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function getDetail(): string
    {
        return "ID          : {$this->id}\n"
            . "Judul       : {$this->title}\n"
            . "Jenis       : {$this->getType()}\n"
            . "Genre       : {$this->genre}\n"
            . "Rating      : " . number_format($this->rating, 1) . "/10\n"
            . "Keterangan  : {$this->getExtraInfo()}\n"
            . "Sinopsis    : {$this->synopsis}";
    }

    abstract public function getType(): string;

    abstract protected function getExtraInfo(): string;
}
