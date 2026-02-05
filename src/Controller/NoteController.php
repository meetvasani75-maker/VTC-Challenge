<?php

namespace App\Controller;

use App\Entity\Note;
use App\Repository\NoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class NoteController extends AbstractController
{
    /**
     * @Route("/notes", name="notes_list")
     */
    public function list(Request $request, NoteRepository $notes): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $q = $request->query->get('q');
        $status = $request->query->get('status');
        $category = $request->query->get('category');

        $items = $notes->searchByUserAndCriteria($this->getUser(), $q, $status, $category);

        return $this->render('note/list.html.twig', ['notes' => $items, 'q' => $q, 'status' => $status, 'category' => $category]);
    }

    /**
     * @Route("/notes/create", name="notes_create")
     */
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if ($request->isMethod('POST')) {
            $data['title'] = trim((string) $request->request->get('title'));
            $data['content'] = trim((string) $request->request->get('content'));
            $data['category'] = trim((string) $request->request->get('category'));
            $data['status'] = (string) $request->request->get('status', 'new');

            if ($data['title'] === '') {
                $errors[] = 'Title is required.';
            }

            if (empty($errors)) {
                $note = new Note();
                $note->setTitle($data['title']);
                $note->setContent($data['content']);
                $note->setCategory($data['category'] ?: null);
                $note->setStatus($data['status']);
                $note->setUser($this->getUser());

                $em->persist($note);
                $em->flush();

                $this->addFlash('success', 'Note created.');

                return $this->redirectToRoute('notes_list');
            }
        }

        return $this->render('note/create.html.twig', ['data' => $data, 'errors' => $errors]);
    }
}
