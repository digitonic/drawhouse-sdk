<?php

declare(strict_types=1);

namespace Digitonic\DrawHouse\DTO\LiveDraws;

use Carbon\CarbonImmutable;
use Digitonic\DrawHouse\Support\Parse;

/**
 * `edition` on a live draw: YOUR branded edition of the game.
 * `url` is the deep link to your prize-draw page; send traffic there.
 *
 * `description` is the prize-draw page's product description, in Markdown.
 * `seoTitle` and `seoDescription` are the page's `<title>` and meta
 * description; null until DrawHouse write them for the edition.
 */
final readonly class LiveEdition
{
    /**
     * @param  string|null  $description  Markdown.
     * @param  string|null  $revealMechanic  How an instant win is revealed: `SCAN`, `SCRATCH`, `SPIN` and so on. Kept as a string: DrawHouse add mechanics.
     * @param  string|null  $state  The edition's own state, such as `ACTIVE`.
     * @param  array<string, ImageSet>  $images  The edition's own images, keyed by surface (`promo`, …).
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public ?int $id,
        public ?string $name,
        public ?string $slug,
        public ?string $description,
        public ?string $url,
        public ?string $seoTitle = null,
        public ?string $seoDescription = null,
        public ?string $revealMechanic = null,
        public ?string $state = null,
        public ?bool $isDefault = null,
        public array $images = [],
        public ?CarbonImmutable $createdAt = null,
        public ?CarbonImmutable $updatedAt = null,
        public array $raw = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $images = [];

        foreach (is_array($data['images'] ?? null) ? $data['images'] : [] as $surface => $image) {
            if (is_array($image)) {
                $images[(string) $surface] = ImageSet::fromArray($image);
            }
        }

        return new self(
            id: Parse::int($data['id'] ?? null),
            name: Parse::string($data['name'] ?? null),
            slug: Parse::string($data['slug'] ?? null),
            description: Parse::nonEmptyString($data['description'] ?? null),
            url: Parse::nonEmptyString($data['url'] ?? null),
            seoTitle: Parse::nonEmptyString($data['seoTitle'] ?? null),
            seoDescription: Parse::nonEmptyString($data['seoDescription'] ?? null),
            revealMechanic: Parse::nonEmptyString($data['revealMechanic'] ?? null),
            state: Parse::nonEmptyString($data['state'] ?? null),
            isDefault: Parse::bool($data['isDefault'] ?? null),
            images: $images,
            createdAt: Parse::dateTime($data['createdAt'] ?? null),
            updatedAt: Parse::dateTime($data['updatedAt'] ?? null),
            raw: $data,
        );
    }

    /**
     * Whether DrawHouse have written the page's SEO title or description.
     */
    public function hasSeo(): bool
    {
        return $this->seoTitle !== null || $this->seoDescription !== null;
    }
}
