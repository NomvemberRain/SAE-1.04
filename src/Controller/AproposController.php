<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AproposController extends AbstractController
{
    #[Route('/apropos', name: 'app_apropos')]
    public function index(): Response
    {
        // Les données sont ici : pour modifier une section, change ces tableaux
        $loisirs = [
            ['titre' => 'Informatique', 'texte' => 'J’aime bidouiller des sites et des réseaux.', 'image' => 'loisir-1.jpg'],
            ['titre' => 'Sport', 'texte' => 'À remplacer par ton sport ou ton activité.', 'image' => 'loisir-2.jpg'],
            ['titre' => 'Voyage', 'texte' => 'À remplacer par une passion ou un projet.', 'image' => 'loisir-3.jpg'],
        ];

        $langues = [
            ['nom' => 'Français', 'niveau' => 'Langue maternelle', 'pct' => 100],
            ['nom' => 'Anglais', 'niveau' => 'B2', 'pct' => 70],
            ['nom' => 'Espagnol', 'niveau' => 'A2', 'pct' => 35],
        ];

        return $this->render('apropos/index.html.twig', [
            'loisirs' => $loisirs,
            'langues' => $langues,
        ]);
    }
}