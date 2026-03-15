<?php

namespace App\Controller;

use App\Service\TagsService;
use App\Service\TopContentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TagsController extends BaseController
{    
    private $topContentService;
    private $tagsService;

    public function __construct(
        TopContentService $topContentService,   
        TagsService $tagsService,
        EntityManagerInterface $em,
    ) {
        $this->topContentService = $topContentService;  
        $this->tagsService = $tagsService;

        parent::__construct($em);
    }

    #[Route('/tagy/{tag}', name: 'app_tags')]
    public function index(string $tag): Response
    {
        $topContent = $this->topContentService->getContent();
        $topContentWinner = $this->topContentService->getTopItem();

        return $this->render('overview/overview.html.twig', [
            'title' => 'Tagy',
            'type' => 'tags-overview',
            'overview_template' => 'tags-board',
            'topContent' => $topContent,
            'topContentWinner' => $topContentWinner,
            'tag' => $tag,
        ]);
    }

    #[Route('/autor/{tag}', name: 'app_tags_author')]
    public function author(string $tag): Response
    {
        $topContent = $this->topContentService->getContent();
        $topContentWinner = $this->topContentService->getTopItem();

        $author = ucfirst(strtolower($tag));

        return $this->render('overview/overview.html.twig', [
            'title' => $author,
            'type' => 'tags-overview',
            'overview_template' => 'author-board',
            'topContent' => $topContent,
            'topContentWinner' => $topContentWinner,
            'tag' => $tag,
        ]);
    }

    #[Route('/author-board/{boxCount}', name: 'app_author_board', defaults: ['boxCount' => 0])]
    public function authorBoard(Request $request, int $boxCount = 0): Response
    {
        $tag = $request->request->get('tag');

        $boardData = $this->tagsService->getAuthorBoardList($boxCount, $tag);
        return $this->render('overview/board.html.twig', [
            'boardData' =>$boardData,
        ]);
    }

    #[Route('/tags-board/{boxCount}', name: 'app_tags_board', defaults: ['boxCount' => 0])]
    public function newsBoard(Request $request, int $boxCount = 0): Response
    {
        $tag = $request->request->get('tag');

        $boardData = $this->tagsService->getBoardList($boxCount, $tag);
        return $this->render('overview/board.html.twig', [
            'boardData' =>$boardData,
        ]);
    }
}    