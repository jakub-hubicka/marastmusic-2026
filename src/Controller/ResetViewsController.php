<?php


namespace App\Controller;

use App\Service\CommentsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResetViewsController extends AbstractController
{
    private $commentsService;

    public function __construct(CommentsService $commentsService)
    {
        $this->commentsService = $commentsService;
    }

    #[Route('/reset-views', name: 'reset_views', methods: ['POST'])]
    public function resetViews(Connection $connection)
    {
        if (!$this->commentsService->checkCookie()) {
            return new JsonResponse(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }

        $tables = ['articles', 'interviews', 'reports', 'reviews', 'news', 'gallery'];

        try {
            foreach ($tables as $table) {
                $sql = "UPDATE `$table` SET `views` = 0";
                $stmt = $connection->prepare($sql);
                $stmt->executeStatement();
            }
            return new JsonResponse(['status' => 'success', 'message' => 'Views reset to zero for all tables.']);
        } catch (\Exception $e) {
            return new JsonResponse(
                ['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()],
                500
            );
        }
    }
}