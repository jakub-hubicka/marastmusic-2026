<?php 

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;

class SearchService
{
    private $entityManager;
    private $dataParserService;

    public function __construct(EntityManagerInterface $entityManager, DataParserService $dataParserService)
    {
        $this->entityManager = $entityManager;
        $this->dataParserService = $dataParserService;
    }

    public function getList(string $searchString, string $searchType): array
    {
        $connection = $this->entityManager->getConnection();

        switch ($searchType) {
            case 'search_news':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference
                        FROM news
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_interviews':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference
                        FROM interviews
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_reviews':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference
                        FROM reviews
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_reports':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference
                        FROM reports
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_gallery':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference
                        FROM gallery
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        ORDER BY publish_date DESC";
                break;

            case 'search_events':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, 'Redakce' as author_name, 'event' as type, publication_date as publish_date, title, image_reference
                        FROM events
                        WHERE (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND date >= DATE_SUB(NOW(), INTERVAL 2 MONTH)
                        ORDER BY publication_date DESC";
                break;

            case 'search_albums':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM articles 
                        WHERE category = 'Alba měsíce'
                        AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_others':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM articles 
                        WHERE NOT category = 'Ostatní' 
                        AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?)
                        AND public = 1 AND publish_date <= NOW()
                        ORDER BY publish_date DESC";
                break;

            case 'search_all':
                $querySearchString = "%" . $searchString . "%";
                $sql = "SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM articles 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND publish_date <= NOW()
                        UNION ALL                        
                        SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM interviews 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND publish_date <= NOW()
                        UNION ALL                        
                        SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM reports 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND publish_date <= NOW()                       
                        UNION ALL                        
                        SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM reviews 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND publish_date <= NOW()                       
                        UNION ALL                        
                        SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM gallery 
                        WHERE title LIKE ? OR tags LIKE ? OR url_path LIKE ?                        
                        UNION ALL                        
                        SELECT url_path, author_name, type, publish_date, title, image_reference 
                        FROM news 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND publish_date <= NOW()
                        UNION ALL                        
                        SELECT url_path, 'Redakce' as author_name, 'event' as type, publication_date as publish_date, title, image_reference 
                        FROM events 
                        WHERE public = 1 AND (title LIKE ? OR tags LIKE ? OR url_path LIKE ?) AND date >= DATE_SUB(NOW(), INTERVAL 2 MONTH)
                        ORDER BY publish_date DESC;";
                break;
        }

        $statement = $connection->prepare($sql);
        $statement->bindValue(1, $querySearchString);
        $statement->bindValue(2, $querySearchString);
        $statement->bindValue(3, $querySearchString);

        if ($searchType === 'search_all') {
            $statement->bindValue(4, $querySearchString);
            $statement->bindValue(5, $querySearchString);
            $statement->bindValue(6, $querySearchString);
            $statement->bindValue(7, $querySearchString);
            $statement->bindValue(8, $querySearchString);
            $statement->bindValue(9, $querySearchString);
            $statement->bindValue(10, $querySearchString);
            $statement->bindValue(11, $querySearchString);
            $statement->bindValue(12, $querySearchString);
            $statement->bindValue(13, $querySearchString);
            $statement->bindValue(14, $querySearchString);
            $statement->bindValue(15, $querySearchString);
            $statement->bindValue(16, $querySearchString);
            $statement->bindValue(17, $querySearchString);
            $statement->bindValue(18, $querySearchString);
            $statement->bindValue(19, $querySearchString);
            $statement->bindValue(20, $querySearchString);
            $statement->bindValue(21, $querySearchString);
        }
        
        $result = $statement->executeQuery();

        $resultArray = $result->fetchAllAssociative();

        foreach ($resultArray as $key => &$item) {       
            $resultArray[$key]['author_name'] = $this->dataParserService->parseAuthorName($item['author_name']);
        }

        return $resultArray;
    }
}
