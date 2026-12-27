<?php
declare(strict_types=1);

namespace FlipPlay\Models;

class User
{
    /** @var Media[] */
    private array $collection = [];

    public function __construct(private string $name)
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException('Nama pengguna tidak boleh kosong.');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addToCollection(Media $media): bool
    {
        if ($this->hasMedia($media->getId())) {
            return false;
        }

        $this->collection[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return $this->collection;
    }

    public function hasMedia(int $mediaId): bool
    {
        foreach ($this->collection as $media) {
            if ($media->getId() === $mediaId) {
                return true;
            }
        }

        return false;
    }
}
