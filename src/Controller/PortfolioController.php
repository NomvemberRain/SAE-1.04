<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortfolioController extends AbstractController
{
    #[Route('/portfolio', name: 'app_portfolio')]
    public function index(): Response
    {
        return $this->render('portfolio/index.html.twig', [
            'competences' => $this->competences(),
        ]);
    }

    #[Route('/portfolio/{slug}', name: 'app_portfolio_competence', requirements: ['slug' => 'connecter|programmer|administrer'])]
    public function competence(string $slug): Response
    {
        return $this->render('portfolio/competence.html.twig', [
            'c' => $this->competences()[$slug],
        ]);
    }

    // Toutes les données du E-Portfolio sont ici. Pour ajouter un apprentissage
    // critique ou une preuve, copie un bloc [...] et remplace les textes.
    private function competences(): array
    {
        return [
            'connecter' => [
                'titre' => 'Connecter',
                'intitule' => 'Connecter les entreprises et les usagers',
                'resume' => 'Résumé de ce que tu as appris sur cette compétence.',
                'niveau' => 'Niveau à compléter',
                'autoeval' => 60,
                'apprentissages' => [
                    [
                        'code' => 'AC 1',
                        'titre' => 'Titre de l’apprentissage critique',
                        'analyse' => "Ton analyse réflexive (copiée depuis ton Excel).\nUne nouvelle ligne est gardée.",
                        'preuves' => [
                            ['legende' => 'Capture du montage réseau', 'image' => 'connecter-1.jpg'],
                            ['legende' => 'Photo du câblage', 'image' => 'connecter-2.jpg'],
                        ],
                    ],
                ],
            ],
            'programmer' => [
                'titre' => 'Programmer',
                'intitule' => 'Créer des outils et applications informatiques pour les R&T',
                'resume' => 'Résumé de ce que tu as appris sur cette compétence.',
                'niveau' => 'Niveau à compléter',
                'autoeval' => 60,
                'apprentissages' => [
                    [
                        'code' => 'AC 1',
                        'titre' => 'Titre de l’apprentissage critique',
                        'analyse' => 'Ton analyse réflexive.',
                        'preuves' => [
                            ['legende' => 'Capture du code', 'image' => 'programmer-1.jpg'],
                        ],
                    ],
                ],
            ],
            'administrer' => [
                'titre' => 'Administrer',
                'intitule' => 'Administrer les réseaux et l’Internet',
                'resume' => 'Résumé de ce que tu as appris sur cette compétence.',
                'niveau' => 'Niveau à compléter',
                'autoeval' => 60,
                'apprentissages' => [
                    [
                        'code' => 'AC 1',
                        'titre' => 'Titre de l’apprentissage critique',
                        'analyse' => 'Ton analyse réflexive.',
                        'preuves' => [
                            ['legende' => 'Capture de la configuration', 'image' => 'administrer-1.jpg'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
