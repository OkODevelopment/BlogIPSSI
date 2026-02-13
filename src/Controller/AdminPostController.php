<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/posts')]
#[IsGranted('ROLE_ADMIN')]
class AdminPostController extends AbstractController
{
    #[Route('/', name: 'admin_post_index')]
    public function index(PostRepository $postRepository): Response
    {
        return $this->render('admin/post/index.html.twig', [
            'posts' => $postRepository->findBy([], ['publishedAt' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'admin_post_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setAuthor($this->getUser());
            $entityManager->persist($post);
            $entityManager->flush();

            $this->addFlash('success', 'Article cree.');
            return $this->redirectToRoute('admin_post_index');
        }

        return $this->render('admin/post/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Nouvel article',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_post_edit', requirements: ['id' => '\\d+'])]
    public function edit(Post $post, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Article modifie.');
            return $this->redirectToRoute('admin_post_index');
        }

        return $this->render('admin/post/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Modifier l\'article',
        ]);
    }

    #[Route('/{id}', name: 'admin_post_delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    public function delete(Post $post, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete_post_'.$post->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($post);
            $entityManager->flush();
            $this->addFlash('success', 'Article supprime.');
        }

        return $this->redirectToRoute('admin_post_index');
    }
}
