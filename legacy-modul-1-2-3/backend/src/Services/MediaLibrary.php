<?php
declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Media;

class MediaLibrary
{
    /** @var Media[] */
    private array $media = [];

    /** @param Media[] $initialMedia */
    public function __construct(array $initialMedia = [])
    {
        foreach ($initialMedia as $item) {
            if ($item instanceof Media) {
                $this->addMedia($item);
            }
        }
    }

    public function addMedia(Media $media): bool
    {
        if ($this->findById($media->getId()) !== null) {
            return false;
        }

        $this->media[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getAllMedia(): array
    {
        return $this->media;
    }

    /** @return Media[] */
    public function findByTitle(string $keyword): array
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return [];
        }

        return array_values(array_filter(
            $this->media,
            static fn (Media $item): bool => stripos($item->getTitle(), $keyword) !== false
        ));
    }

    public function findById(int $id): ?Media
    {
        foreach ($this->media as $item) {
            if ($item->getId() === $id) {
                return $item;
            }
        }

        return null;
    }

    public function getNextId(): int
    {
        if ($this->media === []) {
            return 1;
        }

        $ids = array_map(
            static fn (Media $item): int => $item->getId(),
            $this->media
        );

        return max($ids) + 1;
    }
}
