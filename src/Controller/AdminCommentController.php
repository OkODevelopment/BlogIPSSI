<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/comments')]
#[IsGranted('ROLE_ADMIN')]
class AdminCommentController extends AbstractController
{
    #[Route('/', name: 'admin_comment_index')]
    public function index(CommentRepository $commentRepository): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'comments' => $commentRepository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/{id}/approve', name: 'admin_comment_approve', methods: ['POST'], requirements: ['id' => '\\d+'])]
    public function approve(Comment $comment, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('approve_comment_'.$comment->getId(), (string) $request->request->get('_token'))) {
            $comment->setStatus('approved');
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_comment_index');
    }

    #[Route('/{id}/reject', name: 'admin_comment_reject', methods: ['POST'], requirements: ['id' => '\\d+'])]
    public function reject(Comment $comment, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('reject_comment_'.$comment->getId(), (string) $request->request->get('_token'))) {
            $comment->setStatus('rejected');
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_comment_index');
    }
}
