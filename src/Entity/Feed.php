<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\Language;
use App\Repository\FeedRepository;
use Doctrine\ORM\Mapping as ORM;
use Webmozart\Assert\Assert;
use Webmozart\Assert\InvalidArgumentException;

#[ORM\Entity(repositoryClass: FeedRepository::class)]
#[ORM\Table(name: 'feed')]
class Feed
{
    #[ORM\Id]
    #[ORM\Column(type: 'bigint', unique: true)]
    private string $gtin;

    #[ORM\Column(name: 'type', type: 'string', length: 2, enumType: Language::class)]
    private Language $language;

    #[ORM\Column]
    private string $title;

    #[ORM\Column]
    private string $picture;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column]
    private int $priceInCents;

    #[ORM\Column]
    private int $stock;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(string $gtin, Language $language, string $title, string $picture, string $description, int $priceInCents, int $stock)
    {
        Assert::numeric($gtin);
        Assert::greaterThan($gtin, 0);
        Assert::greaterThan($priceInCents, 0);
        Assert::greaterThan($stock, 0);

        $this->gtin = $gtin;
        $this->language = $language;
        $this->title = $title;
        $this->picture = $picture;
        $this->description = $description;
        $this->priceInCents = $priceInCents;
        $this->stock = $stock;
    }

    /**
     * @throws InvalidArgumentException
     * @throws \ValueError
     */
    public static function createFromArray(array $data): self
    {
        [$gtin, $languageCode, $title, $picture, $description, $price, $stock] = $data;

        return new self(
            $gtin,
            Language::fromString($languageCode),
            (string) $title,
            (string) $picture,
            (string) $description,
            (int) round((float) $price * 100),
            (int) $stock
        );
    }

    public function getGtin(): string
    {
        return $this->gtin;
    }

    public function getLanguage(): Language
    {
        return $this->language;
    }

    public function setLanguage(Language $language): void
    {
        $this->language = $language;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getPicture(): string
    {
        return $this->picture;
    }

    public function setPicture(string $picture): void
    {
        $this->picture = $picture;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getPriceInCents(): int
    {
        return $this->priceInCents;
    }

    public function setPriceInCents(int $priceInCents): void
    {
        $this->priceInCents = $priceInCents;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }
}
