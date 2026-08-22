<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour gérer les opérations CRUD sur les Étudiants
 * Accès réservé aux administrateurs via #[IsGranted('ROLE_ADMIN')]
 */
#[Route('/etudiant', name: 'app_etudiant_')]
#[IsGranted('ROLE_ADMIN')]
class EtudiantController extends AbstractController
{
    /**
     * Affiche la liste de tous les étudiants avec barre de recherche
     */
    #[Route('/', name: 'index', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EtudiantRepository $etudiantRepository
    ): Response {
        $searchTerm = $request->query->get('search', '');
        
        if (!empty($searchTerm)) {
            $etudiants = $etudiantRepository->searchByNomOrPrenom($searchTerm);
        } else {
            $etudiants = $etudiantRepository->findAllOrderedByNom();
        }

        return $this->render('etudiant/index.html.twig', [
            'etudiants' => $etudiants,
            'searchTerm' => $searchTerm,
            'totalEtudiants' => count($etudiants),
        ]);
    }

    /**
     * Affiche les détails d'un étudiant
     */
    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(Etudiant $etudiant): Response
    {
        return $this->render('etudiant/show.html.twig', [
            'etudiant' => $etudiant,
        ]);
    }

    /**
     * Formulaire pour créer un nouvel étudiant
     */
    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $etudiant = new Etudiant();
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($etudiant);
            $entityManager->flush();

            $this->addFlash('success', 'Étudiant créé avec succès!');

            return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etudiant/new.html.twig', [
            'etudiant' => $etudiant,
            'form' => $form,
        ]);
    }

    /**
     * Formulaire pour éditer un étudiant existant
     */
    #[Route('/{id<\d+>}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Etudiant $etudiant,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $etudiant->setUpdatedAt(new \DateTime());
            $entityManager->flush();

            $this->addFlash('success', 'Étudiant modifié avec succès!');

            return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etudiant/edit.html.twig', [
            'etudiant' => $etudiant,
            'form' => $form,
        ]);
    }

    /**
     * Supprime un étudiant
     */
    #[Route('/{id<\d+>}/delete', name: 'delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Etudiant $etudiant,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid('delete' . $etudiant->getId(), $request->request->get('_token'))) {
            $entityManager->remove($etudiant);
            $entityManager->flush();

            $this->addFlash('success', 'Étudiant supprimé avec succès!');
        }

        return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
    }
}
