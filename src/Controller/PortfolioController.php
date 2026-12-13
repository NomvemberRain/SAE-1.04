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
                'resume' => 'Modules : R1.01b : initiation aux réseaux informatiques, R1.07 - Fondamentaux de la Programmation, SAE1.03 : découvrir un dispositif de transmission, R103 - Réseaux locaux et équipements actifs ',
                'niveau' => 'Niveau',
                'autoeval' => 80,
                'apprentissages' => [
                    [
                        'code' => 'AC 11.02',
                        'titre' => "Maîtriser les lois fondamentales de l'électricité afin d'intervenir sur des équipements de réseaux et télécommunications",
                        'analyse' => 'Durant cette AC, la SAE 1.03 nous demandait d’établir un devis de la salle G07. Je me suis occupé de référencer les équipements réseau et d’en faire un tableau contenant diverses données sur ceux-ci. J’ai eu une sensation de facilité concernant le module R1.01b durant les TP. Le fait d’être en binôme m’a permis de me faire aider à certains moments d’hésitation. Cela m’a aussi aidé à valider certaines de mes compétences, quand je devais l’aider à mon tour. La partie chiffrage de la salle G07 m’a posé problème, parce que c’était la première fois que je faisais un devis. J’ai principalement mobilisé des connaissances de ma classe de terminale STI2D. L’écart par rapport au référentiel de compétences n’est donc pas si grand. J’ai su juste après que je pouvais configurer les adresses IP depuis l’interface des paramètres, plutôt que de passer par la commande « ncpa.cpl ». Cette commande pourrait me servir si je ne trouve pas l’option dans l’interface Windows. Afin d’approfondir cette AC sur l’aspect configuration réseau, je me suis mis à installer d’autres versions de l’OS Windows, pour mieux comprendre des architectures de systèmes numériques plus anciennes.',
                        'contextes' => [
                        [
                            'titre' => 'R1.01b',
                            'texte' => 'Deux machines ont été branchées par le biais d’un câble droit. La carte réseau détecte automatiquement le type de câble. On voit que leurs adresses IPv4 sont passées à des adresses en 169.254 par le mécanisme APIPA (Automatic Private IP Addressing), qui intervient lorsque le client DHCP ne parvient pas à obtenir une adresse IP valide depuis le serveur DHCP du réseau local. Comprendre ce mécanisme nous permet de mieux comprendre les principes de communication.',

                        ],
                        [
                            'titre' => 'SAE 1.03',
                            'texte' => 'Le chiffrage de cette salle m’a permis de mieux comprendre l’architecture d’un réseau informatique. Le fait d’avoir abouti à un chiffrage complet d’une salle informatique prouve la mise en pratique des connaissances apprises durant les autres modules. Je devais notamment vérifier la compatibilité et le format de chaque pièce pour répondre aux exigences et aux normes demandées.',

                        ],
                        ],
                        'preuves' => [
                            ['legende' => 'R1.01b : adresses APIPA entre deux machines', 'image' => 'administrer-1.jpg'],
                            ['legende' => 'SAE 1.03 : chiffrage de la salle G07', 'image' => 'administrer-2.jpg'],

                        ],
                    ],
                ],
            ],
        ];
    }
}
