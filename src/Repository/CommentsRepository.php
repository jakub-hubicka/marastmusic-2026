<?php

namespace App\Repository;

use App\Entity\Comments;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommentsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comments::class);
    }

    public function findAllComments($limit = 6): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT * FROM (
                SELECT
                    id,
                    name,
                    detail_title,
                    url_path,
                    created,
                    ROW_NUMBER() OVER (PARTITION BY url_path ORDER BY id DESC) rownumber
                FROM comments
            ) AS a
            WHERE a.rownumber = 1
            ORDER BY id DESC
            LIMIT :limit
        ';

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $result = $stmt->executeQuery();

        return $result->fetchAllAssociative();
    }

    public function findCommentsBasedOnType(string $type): array
    {
        $conn = $this->getEntityManager()->getConnection();

        if ($type === 'Review') {
            $type = 'recenze';
        }

        if ($type === 'others') {
            $sql = '
                SELECT * FROM (
                SELECT
                    id,
                    name,
                    detail_title,
                    url_path,
                    created,
                    ROW_NUMBER() OVER(PARTITION BY url_path ORDER BY id DESC) rownumber
                FROM comments
                WHERE type NOT IN ("report", "recenze")
            ) AS a
            WHERE a.rownumber = 1
            ORDER BY id DESC
            LIMIT 6
            ';            
            $stmt = $conn->prepare($sql);
            $result = $stmt->executeQuery();
        } else {
            $sql = '
                SELECT * FROM (
                    SELECT
                        id,
                        name,
                        detail_title,
                        url_path,
                        created,
                        ROW_NUMBER() OVER(PARTITION BY url_path ORDER BY id DESC) rownumber
                    FROM comments
                    WHERE type = :type
                ) AS a
                WHERE a.rownumber = 1
                ORDER BY id DESC
                LIMIT 6
            ';

            $stmt = $conn->prepare($sql);
            $stmt->bindValue('type', $type);
            $result = $stmt->executeQuery();
        }

        return $result->fetchAllAssociative();
    }

    public function saveComment(Comments $comment): void
    {
        try {
            $entityManager = $this->getEntityManager();
            $entityManager->persist($comment);
            $entityManager->flush();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Získá komentáře pro daný obsah
     * @param int $contentObjectId ID objektu obsahu
     * @param string|null $type Typ obsahu (article, galerie, report, atd.)
     * @return array
     */
    public function getDetailComments(int $contentObjectId, ?string $type = null): array
    {
        $entityManager = $this->getEntityManager();
        $queryBuilder = $entityManager->createQueryBuilder()
            ->select('c.id, c.name, c.created, c.text, c.is_old')
            ->from(Comments::class, 'c')
            ->where('c.contentobject_id = :contentObjectId')
            ->setParameter('contentObjectId', $contentObjectId);
        
        // Pokud je zadán typ, filtrujeme i podle něj
        if ($type !== null) {
            $queryBuilder
                ->andWhere('c.type = :type')
                ->setParameter('type', $type);
        }
        
        $query = $queryBuilder
            ->orderBy('c.created', 'DESC')
            ->getQuery();

        return $query->getArrayResult();
    }
}