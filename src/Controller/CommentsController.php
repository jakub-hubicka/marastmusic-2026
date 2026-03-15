<?php

namespace App\Controller;

use App\Entity\DeletedComments;
use App\Exception\InvalidCsrfTokenException;
use App\Exception\ValidationFailedException;
use App\Repository\CommentsRepository;
use App\Service\CommentsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommentsController extends AbstractController
{
    private $commentsService;

    public function __construct(CommentsService $commentsService) {
        $this->commentsService = $commentsService;
    }

    #[Route('/comments-form', name: 'app_comments_form')]
    public function index(Request $request): Response
    {
        if (!$request->isXmlHttpRequest()) {
            throw $this->createNotFoundException('Page not found');
        }
        
        try {
            $rawData = $request->getContent();

            parse_str($rawData, $formData);

            if (isset($formData['comments_form']['text'])) {
                $formData['comments_form']['text'] = nl2br($formData['comments_form']['text']);
            }

            $referer = $request->headers->get('referer');
            $refererParts = parse_url($referer);
            $formData['urlPath'] = isset($refererParts['path']) ? ltrim($refererParts['path'], '/') : '';
    
            $this->commentsService->handleCommentsData($formData);
    
            return new Response('Comment processed successfully');
        } catch (InvalidCsrfTokenException $e) {
            return new Response($e->getMessage(), Response::HTTP_BAD_REQUEST);
        } catch (ValidationFailedException $e) {
            return new Response($e->getMessage(), Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            return new Response($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/comments-detail', name: 'app_comments_detail')]
    public function detail(Request $request): Response
    {
        parse_str($request->getContent(), $output);
        $contentObjectId = $output['contentObjectId'];
        $type = $output['type'] ?? null;
        $detailComments = $this->commentsService->getDetail($contentObjectId, $type);

        $cookieIsValid = $this->commentsService->checkCookie();

        return $this->render('detail/detail-comments.html.twig', [
            'comments' => $detailComments,
            'cookieIsValid' => $cookieIsValid,
        ]);
    }

    #[Route('/delete-comment', name: 'app_comment_delete', methods: ['POST'])]
    public function deleteComment(Request $request, CommentsRepository $commentsRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        if (!$request->isXmlHttpRequest()) {
            return new JsonResponse(['error' => 'This is not an ajax request.'], Response::HTTP_BAD_REQUEST);
        }

        if (!$this->commentsService->checkCookie()) {
            return new JsonResponse(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }

        $commentId = $request->request->get('id');

        if (null === $commentId) {
            return new JsonResponse(['error' => 'No comment ID provided.'], Response::HTTP_BAD_REQUEST);
        }

        $comment = $commentsRepository->find($commentId);

        $commentUrl = $comment->getUrl();
        $commentType = $comment->getType();

        $this->commentsService->decreaseCommentsCount($commentType, $commentUrl);

        if (!$comment) {
            return new JsonResponse(['error' => 'Comment not found.'], Response::HTTP_NOT_FOUND);
        }

        $deletedComment = new DeletedComments();

        $deletedComment->setText($comment->getText());
        $deletedComment->setContentobjectId($comment->getContentobjectId());
        $deletedComment->setName($comment->getName());
        $deletedComment->setType($comment->getType());

        $entityManager->persist($deletedComment);

        $entityManager->remove($comment);
        $entityManager->flush();

        return new JsonResponse(['success' => 'Comment deleted successfully.']);
    }
}
