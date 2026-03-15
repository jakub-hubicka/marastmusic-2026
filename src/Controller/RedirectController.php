<?php 

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class RedirectController extends AbstractController
{
    #[Route('/recenze/recenze/{x}/{y}', name: 'old_recenze_redirect')]
    public function redirectOldRecenze($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_review_detail', ['slug' => $x], 301);
    }

    #[Route('/Recenze/Recenze/{x}/{y}', name: 'old_recenze_redirect_capitals')]
    public function redirectOldRecenzeCapitals($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_review_detail', ['slug' => $x], 301);
    }

    #[Route('/clanky/clanky/{x}/{y}', name: 'old_clanky_redirect')]
    public function redirectOldArticles($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_review_detail', ['slug' => $x], 301);
    }

    #[Route('/Clanky/Clanky/{x}/{y}', name: 'old_clanky_redirect_capitals')]
    public function redirectOldArticlesCapitals($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_review_detail', ['slug' => $x], 301);
    }

    #[Route('/Clanky/{x}/', name: 'redirect_articles')]
    public function redirectArticles($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_article_detail', ['slug' => $x], 301);
    }

    #[Route('/Novinky/{x}/', name: 'redirect_news')]
    public function redirectNews($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_novinky', ['url' => $x], 301);
    }

    #[Route('/Recenze/{x}/', name: 'redirect_reviews')]
    public function redirectReviews($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_review_detail', ['slug' => $x], 301);
    }

    #[Route('/Akce/{x}/', name: 'redirect_events')]
    public function redirectEvents($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_events_detail', ['url' => $x], 301);
    }

    #[Route('/Galerie/{x}/', name: 'redirect_gallery')]
    public function redirectGallery($x)
    {
        $x = strtolower($x);
        return $this->redirectToRoute('app_gallery', ['slug' => $x], 301);
    }
}