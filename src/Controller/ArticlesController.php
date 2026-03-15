<?php

namespace App\Controller;

use App\Entity\AdditionalReviews;
use App\Form\CommentsFormType;
use App\Repository\AdditionalReviewsRepository;
use App\Service\ArticlesService;
use App\Service\CommentsService;
use App\Service\DetailService;
use App\Service\TopContentService;
use App\Service\ViewCounterService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ArticlesController extends BaseController
{
    private $articlesService;
    private $detailService;
    private $commentsService;
    private $topContentService;
    private $viewCounterService;
    private $entityManager;

    public function __construct(
        ArticlesService $articlesService,
        DetailService $detailService,
        CommentsService $commentsService,
        TopContentService $topContentService,
        ViewCounterService $viewCounterService,
        EntityManagerInterface $entityManager,
    ) {
        $this->articlesService = $articlesService;
        $this->detailService = $detailService;
        $this->commentsService = $commentsService;
        $this->topContentService = $topContentService;
        $this->viewCounterService = $viewCounterService;
        $this->entityManager = $entityManager;

        parent::__construct($entityManager);
    }

    #[Route('/clanky', name: 'app_articles_overview')]
    public function overview(Request $request): Response
    {
        $category = $request->query->get('kategorie');
        
        $topContent = $this->topContentService->getContent();
        $topContentWinner = $this->topContentService->getTopItem();

        return $this->render('overview/overview.html.twig', [
            'title' => 'Články',
            'category' => $category,
            'type' => 'articles',
            'overview_template' => 'articles-board',
            'overview_type' => 'articles-overview',
            'topContent' => $topContent,
            'topContentWinner' => $topContentWinner,
        ]);
    }

    #[Route('/clanky/{slug}', name: 'app_article_detail')]
    public function detail(string $slug): Response
    {
        return $this->renderDetailPage($slug, 'clanky');
    }

    #[Route('/recenze/{slug}', name: 'app_review_detail')]
    public function review(string $slug): Response
    {
        return $this->renderDetailPage($slug, 'recenze');
    }

    #[Route('/articles-board/{activeCategory}', name: 'app_articles_board')]
    public function board(Request $request, string $activeCategory): Response
    {
        $boxCount = $request->request->get('boxCount', 0);
        $boardData = $this->articlesService->getBoardData($activeCategory, $boxCount);

        return $this->render('overview/board.html.twig', [
            'title' => 'Články',
            'boardData' => $boardData,
        ]);
    }

    private function renderDetailPage(string $slug, string $type): Response
    {
        $detail = $this->articlesService->getDetail($slug, $type);

        $detailComments = $this->commentsService->getDetail($detail['contentobject_id'], $detail['type']);
        
        $this->viewCounterService->incrementView($type, $slug);

        $relatedContent = $this->detailService->getRelatedContent($detail['related_content']);
        $commentsDTO = $this->commentsService->createDefaultCommentsDTO($detail, $slug);
        $commentsForm = $this->createForm(CommentsFormType::class, $commentsDTO);

        $additionalReviewsRepository = $this->entityManager->getRepository(AdditionalReviews::class);
        $additionalReviews = $additionalReviewsRepository->getAdditionalReviews($slug);
        $additionalReviews = empty($additionalReviews) ? null : $additionalReviews;

        $author = $detail['author_name'];
        $authorNames = explode(', ', $author);
        $baseUrl = $_ENV['BASE_URL']."autor/";
        $anchorTags = [];

        foreach ($authorNames as $name) {   
            $trimmedName = trim($name);    
            $urlFriendlyName = urlencode(strtolower($trimmedName));    
            $anchorTag = '<a href="'.$baseUrl.$urlFriendlyName.'" class="c-header-large__author">'.$trimmedName.'</a>';   
            $anchorTags[] = $anchorTag;
        }

        $anchorsRow = implode(', ', $anchorTags);
        $detail['author_name'] = $anchorsRow;

        if (isset($detail['optional_tag'])) {
            $optionalTag = $detail['optional_tag'];
        } else {
            $optionalTag = '';
        }

        $cookieIsValid = $this->commentsService->checkCookie();
       
        $templateData = [
            'title' => $type === 'clanky' ? 'Články' : 'Recenze',
            'type' => $detail['type'],
            'detail' => $detail,
            'relatedContent' => $relatedContent,
            'commentsForm' => $commentsForm->createView(),
            'comments' => $detailComments,
            'firstAuthor' => $authorNames[0],
            'optionalTag' => $optionalTag,
            'cookieIsValid' => $cookieIsValid,
        ];

        if (isset($additionalReviews)) {
            $templateData['additionalReviews'] = $additionalReviews;
        }

        return $this->render('detail/detail.html.twig', $templateData);
    }
}
