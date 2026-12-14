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
                'resume' => 'Modules : SAE1.03 : découvrir un dispositif de transmission, R1.04 : Électronique, R1.13 - Mathématiques du signal',
                'niveau' => 'Niveau',
                'autoeval' => 95,
                'apprentissages' => [
                    [
                        'code' => 'AC 12.01',
                        'titre' => 'Mesurer et analyser les signaux',
                        'analyse' => 'Durant cette AC, plusieurs TP ont demandé d’utiliser la notion de courbe et de fonction dans d’autres thématiques. Ces thématiques peuvent être l’électricité (R1.04), les mathématiques (R1.13) et le réseau (SAE 1.03). J’ai très bien apprécié ce module, car il m’a permis d’en apprendre plus sur les signaux et leurs utilisations. Comme le travail était individuel durant cette AC, j’ai pu combler plus efficacement mes lacunes. Pour moi, la notion qui a le mieux fonctionné est l’oscilloscope, car il m’a permis de mieux m’en servir à l’avenir. Je me suis principalement servi des connaissances apprises durant mon année de terminale STI2D et des documents techniques fournis avec les différents TP. Comme je l’ai dit auparavant, les notions de fonctions et de signaux peuvent être transférables dans bien d’autres domaines. Par exemple, le module de mathématiques du signal va nous permettre de basculer sur les séries de Fourier. La prochaine fois que j’aurai ce genre de modules, je ne chercherai pas sur Internet et je prendrai plus de temps pour chercher dans les documents techniques.',
                        'contextes' => [
                        [
                            'titre' => 'R1.04',
                            'texte' => 'Courbe tracée sous GeoGebra avec la méthode des tangentes (méthode de Newton)',

                        ],
                        [
                            'titre' => 'R1.04',
                            'texte' => 'Capture d’un signal carré faite avec l’oscilloscope Tektronix TDS 2012B',

                        ],
                        [
                            'titre' => 'SAE 1.03',
                            'texte' => 'Relevé de mesures Wi-Fi (canaux, nombre de points d’accès, niveau de signal, bruit et rapport signal sur bruit) réalisé avec un testeur NETSCOUT AirCheck G2.',

                        ],
                        ],
                        'preuves' => [
                            ['legende' => 'R1.04 : méthode des tangentes sous GeoGebra', 'image' => 'connecter-4.jpg'],
                            ['legende' => 'R1.04 : capture d’un signal à l’oscilloscope', 'image' => 'connecter-3.jpg'],
                            ['legende' => 'SAE 1.03 : relevé de mesures Wi-Fi', 'image' => 'connecter-2.jpg'],
                            ['legende' => 'SAE 1.03 : testeur NETSCOUT AirCheck G2', 'image' => 'connecter-1.jpg'],

                        ],
                    ],
                ],
            ],
            'programmer' => [
                'titre' => 'Programmer',
                'intitule' => 'Créer des outils et applications informatiques pour les R&T',
                'resume' => 'Modules : R1.07 - Fondamentaux de la Programmation',
                'niveau' => 'Niveau',
                'autoeval' => 50,
                'apprentissages' => [
                    [
                        'code' => 'AC 13.02',
                        'titre' => 'Lire, exécuter, corriger et modifier un programme',
                        'analyse' => 'Durant cette AC, nous avons pu apprendre les langages de programmation Python et C. Le R1.07 nous a fait découvrir les différences et les similitudes de ces deux langages, ainsi que leur utilisation. J’étais un peu perdu, car il s’agit d’un langage de programmation que je n’avais jamais appris auparavant. Puis j’ai été un peu plus confiant lorsque j’ai tenté de constituer mon premier programme en C. Étant donné que je possède déjà quelques bases en langage Arduino, le langage C me posait moins de souci que le langage Python. J’ai réussi à bien comprendre les tableaux en langage C, ainsi que les boucles. Bien que le cours du module soit très complet pour comprendre les notions du début, je me suis principalement aidé d’Internet pour rechercher des problèmes plus précis. Le module R1.07 m’a donc bien aidé à apprendre les bases de la programmation, ainsi que la lecture et la retranscription d’algorithmes. Je considère donc cette AC comme un complément majeur aux côtés des notions apprises avec le langage Arduino. Mon plan d’action est maintenant de mieux maîtriser les lacunes présentes dans le langage Python. Cependant, ce n’est pas une priorité pour le moment, car je retravaille principalement les notions de configuration des switchs.',
                        'contextes' => [
                        [
                            'titre' => 'R1.07',
                            'texte' => 'L’exercice 2 de ce TP nous demandait de créer un programme d’affranchissement de lettres, avec des conditions données, en langage C et en Python.',

                        ],
                        [
                            'titre' => 'R1.07',
                            'texte' => 'Programme de l’exercice 2 du TP 2, découpé en plusieurs morceaux. La fonction affranchissement(poids, ctimbre) calcule d’abord le nombre de timbres selon la tranche de poids de la lettre. Elle vérifie ensuite que le poids n’est pas trop élevé (plus de 3000, ou plus de 250 pour un timbre gris), puis calcule le tarif selon la couleur du timbre et l’affiche. Le programme principal (main) teste la fonction avec un poids de 100000000 et un timbre rouge.',

                        ],
                        ],
                        'preuves' => [
                            ['legende' => 'R1.07 : début du programme en C (bibliothèques, fonction et variables)', 'image' => 'programmer-1.jpg'],
                            ['legende' => 'R1.07 : nombre de timbres selon le poids de la lettre', 'image' => 'programmer-2.jpg'],
                            ['legende' => 'R1.07 : vérification des limites de poids et calcul du tarif', 'image' => 'programmer-3.jpg'],
                            
                        ],
                    ],
                ],
            ],
            'administrer' => [
                'titre' => 'Administrer',
                'intitule' => 'Administrer les réseaux et l’Internet',
                'resume' => 'Modules : R1.01b : initiation aux réseaux informatiques, R1.07 - Fondamentaux de la Programmation, SAE1.03 : découvrir un dispositif de transmission, R103 - Réseaux locaux et équipements actifs ',
                'niveau' => 'Niveau',
                'autoeval' => 85,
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
