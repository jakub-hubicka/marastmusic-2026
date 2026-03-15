<?php

namespace App\Repository;

use App\Entity\AdditionalReviews;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class AdditionalReviewsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AdditionalReviews::class);
    }

    public function getAdditionalReviews($slug)
    {
        $qb = $this->createQueryBuilder('ar')
            ->orderBy('ar.id', 'ASC');

        $results = $qb->getQuery()->getResult();

        return array_filter($results, function ($review) use ($slug) {

            $parts = explode('/', parse_url($review->getUrlPath(), PHP_URL_PATH));
            $lastPart = end($parts);

            return $lastPart === $slug;
        });
    }
}
