<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Feed;
use Doctrine\ORM\EntityRepository;

/**
 * @template-extends EntityRepository<Feed>
 */
final class FeedRepository extends EntityRepository implements FeedRepositoryInterface
{
    public function save(Feed $entity): void
    {
        $entityManager = $this->getEntityManager();

        $entityManager->persist($entity);
        $entityManager->flush();
    }

    public function findOneByGtin(string $gtin): ?Feed
    {
        $feed = $this->findOneBy(['gtin' => $gtin]);

        if (!($feed instanceof Feed)) {
            return null;
        }

        return $feed;
    }
}
