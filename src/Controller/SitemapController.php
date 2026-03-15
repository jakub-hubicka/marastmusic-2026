<?php

namespace App\Controller;

use App\Entity\Articles;
use App\Entity\Events;
use App\Entity\Gallery;
use App\Entity\Interviews;
use App\Entity\News;
use App\Entity\Reports;
use App\Entity\Reviews;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Doctrine\ORM\EntityManagerInterface;

class SitemapController extends AbstractController
{
    private $entityManager;
    private $urlGenerator;

    public function __construct(EntityManagerInterface $entityManager, UrlGeneratorInterface $urlGenerator)
    {
        $this->entityManager = $entityManager;
        $this->urlGenerator = $urlGenerator;
    }

    /**
     * Sitemap for the home page
     */
    #[Route('/sitemap-home.xml', name: 'sitemap_home', defaults: ['_format' => 'xml'])]
    public function sitemapHome(): Response
    {
        $urls = [
            ['loc' => $this->urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL)],
        ];

        return $this->renderSitemap($urls);
    }

    /**
     * Sitemap for articles section (articles, interviews, reports)
     */
    #[Route('/sitemap-articles.xml', name: 'sitemap_articles', defaults: ['_format' => 'xml'])]
    public function sitemapArticles(): Response
    {
        $urls = [
            ['loc' => $this->urlGenerator->generate('app_articles_overview', [], UrlGeneratorInterface::ABSOLUTE_URL)],
        ];

        // Articles
        $articles = $this->entityManager->getRepository(Articles::class)->findAll();
        foreach ($articles as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic()) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_article_detail', ['slug' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        // Interviews
        $interviews = $this->entityManager->getRepository(Interviews::class)->findAll();
        foreach ($interviews as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic() == 1) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_article_detail', ['slug' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        // Reports
        $reports = $this->entityManager->getRepository(Reports::class)->findAll();
        foreach ($reports as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic()) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_article_detail', ['slug' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        return $this->renderSitemap($urls);
    }

    /**
     * Sitemap for reviews section
     */
    #[Route('/sitemap-reviews.xml', name: 'sitemap_reviews', defaults: ['_format' => 'xml'])]
    public function sitemapReviews(): Response
    {
        $urls = [];

        $reviews = $this->entityManager->getRepository(Reviews::class)->findAll();
        foreach ($reviews as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic() == 1) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_review_detail', ['slug' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        return $this->renderSitemap($urls);
    }

    /**
     * Sitemap for news section
     */
    #[Route('/sitemap-news.xml', name: 'sitemap_news', defaults: ['_format' => 'xml'])]
    public function sitemapNews(): Response
    {
        $urls = [
            ['loc' => $this->urlGenerator->generate('app_news_overview', [], UrlGeneratorInterface::ABSOLUTE_URL)],
        ];

        $news = $this->entityManager->getRepository(News::class)->findAll();
        foreach ($news as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic() == 1) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_novinky', ['url' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        return $this->renderSitemap($urls);
    }

    /**
     * Sitemap for gallery section
     */
    #[Route('/sitemap-gallery.xml', name: 'sitemap_gallery', defaults: ['_format' => 'xml'])]
    public function sitemapGallery(): Response
    {
        $urls = [
            ['loc' => $this->urlGenerator->generate('app_gallery_overview', [], UrlGeneratorInterface::ABSOLUTE_URL)],
        ];

        $gallery = $this->entityManager->getRepository(Gallery::class)->findAll();
        foreach ($gallery as $entityItem) {
            if ($entityItem->getUrlPath() !== null) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $slug = end($parts);
                $urls[] = [
                    'loc' => $this->urlGenerator->generate('app_gallery', ['slug' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                ];
            }
        }

        return $this->renderSitemap($urls);
    }

    /**
     * Sitemap for events section (including both events and press releases)
     */
    #[Route('/sitemap-events.xml', name: 'sitemap_events', defaults: ['_format' => 'xml'])]
    public function sitemapEvents(): Response
    {
        $urls = [
            ['loc' => $this->urlGenerator->generate('app_events_overview', [], UrlGeneratorInterface::ABSOLUTE_URL)],
        ];

        $events = $this->entityManager->getRepository(Events::class)->findAll();
        foreach ($events as $entityItem) {
            if ($entityItem->getUrlPath() !== null && $entityItem->getPublic()) {
                $urlPath = $entityItem->getUrlPath();
                $parts = explode('/', $urlPath);
                $prefix = $parts[0];
                $slug = end($parts);
                if ($prefix === 'akce') {
                    $urls[] = [
                        'loc' => $this->urlGenerator->generate('app_events_detail', ['url' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                    ];
                } elseif ($prefix === 'tiskove_zpravy') {
                    $urls[] = [
                        'loc' => $this->urlGenerator->generate('app_press_detail', ['url' => $slug], UrlGeneratorInterface::ABSOLUTE_URL),
                    ];
                }
            }
        }

        return $this->renderSitemap($urls);
    }

    /**
     * Helper method to render sitemap XML with consistent response configuration
     */
    private function renderSitemap(array $urls): Response
    {
        $response = new Response(
            $this->renderView('sitemap.xml.twig', ['urls' => $urls]),
            200
        );
        $response->headers->set('Content-Type', 'text/xml');
        $response->setPublic();
        $response->setMaxAge(3600);
        $response->setSharedMaxAge(3600);

        return $response;
    }
}