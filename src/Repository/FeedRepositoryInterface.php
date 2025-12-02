<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Feed;

interface FeedRepositoryInterface
{
    public function save(Feed $entity): void;

    public function findOneByGtin(string $gtin): ?Feed;
}
