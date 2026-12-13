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
            ['titre' => 'Jeux vidéo', 'texte' => 'J’aime jouer à tous les jeux vidéo (Horreur, FPS, Créatif, etc...)', 'image' => 'loisir-1.jpg'],
            ['titre' => 'Sport', 'texte' => 'j’aime faire de la Capoeira et de la musculation', 'image' => 'loisir-2.jpg'],
            ['titre' => 'Voyage', 'texte' => 'J’aime voyager et découvrir de nouveaux pays, surtout ceux en Asie', 'image' => 'loisir-3.jpg'],
        ];

        $langues = [
            ['nom' => 'Indonésien', 'niveau' => 'Langue maternelle', 'pct' => 100],
            ['nom' => 'Français', 'niveau' => 'C1', 'pct' => 100],
            ['nom' => 'Anglais', 'niveau' => 'B2+', 'pct' => 89], //pct = niveau de barre
        ];

        return $this->render('apropos/index.html.twig', [
            'loisirs' => $loisirs,
            'langues' => $langues,
        ]);
    }
}