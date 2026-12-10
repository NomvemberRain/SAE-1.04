<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class CurriculumvitaeController extends AbstractController
{
    #[Route('/cv', name: 'app_curriculum_vitae', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $session = $request->getSession();
        $data = ['nom' => '', 'prenom' => '', 'email' => '', 'organisation' => ''];
        $errors = [];

        if ($request->isMethod('POST')) {
            foreach ($data as $champ => $vide) {
                $data[$champ] = trim((string) $request->request->get($champ, ''));
            }
            if ($data['nom'] === '') {
                $errors[] = 'Le nom est obligatoire.';
            }
            if ($data['prenom'] === '') {
                $errors[] = 'Le prénom est obligatoire.';
            }
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'L’adresse e-mail n’est pas valide.';
            }

            if (!$errors) {
                // Pas de base de données : on garde juste l’info en session
                $session->set('cv_visitor', $data);
                return $this->redirectToRoute('app_curriculum_vitae');
            }
        }

        return $this->render('curriculumvitae/index.html.twig', [
            'data' => $data,
            'errors' => $errors,
            'visitor' => $session->get('cv_visitor'),
        ]);
    }

    #[Route('/cv/telecharger/{format}', name: 'app_cv_download', requirements: ['format' => 'pdf|docx'])]
    public function download(Request $request, string $format): Response
    {
        if (!$request->getSession()->has('cv_visitor')) {
            $this->addFlash('error', 'Remplis d’abord le formulaire pour télécharger mon CV.');
            return $this->redirectToRoute('app_curriculum_vitae');
        }

        $path = $this->getParameter('kernel.project_dir') . '/private/cv/cv.' . $format;
        if (!is_file($path)) {
            throw $this->createNotFoundException('Fichier introuvable.');
        }

        return $this->file($path, 'CV-NOM-Prenom.' . $format, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }
}