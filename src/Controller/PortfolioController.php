<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PortfolioController extends AbstractController
{
    #[Route('/portfolio', name: 'app_portfolio')]
    public function index(): Response
    {
        return $this->render('portfolio/index.html.twig');
    }

    #[Route('/portfolio/administrer', name: 'app_portfolio_administrer')]
    public function administrer(): Response
    {
        return $this->render('portfolio/competence.html.twig', [
            'titre' => "Administrer les réseaux et l'Internet",
            'preuves' => [
                [
                    'ac' => "AC11.02 - Comprendre l'architecture des systèmes numériques, le codage de l'information, les communications et l'Internet",
                    'ressource' => 'R1.01b - R1.02 - R1.03 · TP du 21/10/2026',
                    'image' => 'images/portfolio/administrer.png',
                    'contexte' => "Lors d'un TP en binôme, nous devions étudier le câblage réseau de la salle (armoire, prises), puis relier nos PC à l'aide d'un switch et tester la connexion par un ping vers le serveur.",
                    'preuve' => "La capture Wireshark montre qu'avant d'envoyer un ping à 192.168.102.42, mon PC envoie une requête ARP en broadcast pour obtenir l'adresse MAC du serveur. Ensuite, les requêtes et réponses ICMP du ping s'échangent.",
                    'note' => 3,
                    'evaluation' => "Attendu atteint : j'ai réussi les TP et je comprends le fonctionnement du ping et de l'ARP. Moins bien : je suis encore lent, j'ai besoin de temps pour bien comprendre, mais j'y arrive.",
                    'analyse' => "Modèle OSI, adresses IP et MAC, ports, ARP. On me demande de travailler ça car un technicien réseau doit savoir analyser les échanges pour trouver l'origine d'une panne.",
                    'conclusion' => "J'aurais dû m'entraîner davantage en refaisant les manipulations moi-même, et utiliser les filtres de Wireshark pour trouver plus vite les bonnes trames.",
                    'plan' => "Avant le 4 janvier 2027 : refaire seul le TP Wireshark (ping et ARP) avec les filtres icmp et arp, 30 minutes par semaine, avec YouTube et l'IA pour m'expliquer ce que je ne comprends pas.",
                ],
            ],
        ]);
    }

        #[Route('/portfolio/connecter', name: 'app_portfolio_connecter')]
    public function connecter(): Response
    {
        return $this->render('portfolio/competence.html.twig', [
            'titre' => 'Connecter les entreprises et les usagers',
            'preuves' => [
                [
                    'ac' => 'AC12.03 - Déployer des supports de transmission',
                    'ressource' => 'R1.05 · TP2 câblage fibre · fin septembre 2026',
                    'image' => 'images/portfolio/connecter.jpg',
                    'contexte' => "En TP en binôme, nous devions terminer le câblage en fibre optique de notre armoire : souder deux fibres, les ranger dans une cassette, puis tester le câblage.",
                    'preuve' => "La photo montre mon armoire après le TP : les fibres soudées sont enroulées et rangées dans la cassette, puis reliées aux connecteurs verts. Après le test au laser rouge, la perte mesurée était quasi nulle (0 dB).",
                    'note' => 4,
                    'evaluation' => "Attendu atteint : mes soudures sont réussies, avec une perte quasi nulle (0 dB), conforme à la norme. Je n'ai pas eu de difficulté particulière.",
                    'analyse' => "Fibre optique, soudure, mesure de perte en dB. On me demande ça car un technicien doit savoir poser et tester un câble réseau.",
                    'conclusion' => "J'ai appris à souder une fibre optique et à vérifier un câblage avec des mesures.",
                    'plan' => "Avant fin janvier 2027 : relire mon TP2 pour revoir les étapes de la soudure et de la mesure, afin de ne pas les oublier. Une séance de 30 minutes.",
                ],
            ],
        ]);
    }
        #[Route('/portfolio/programmer', name: 'app_portfolio_programmer')]
    public function programmer(): Response
    {
        return $this->render('portfolio/competence.html.twig', [
            'titre' => 'Créer des outils et applications informatiques pour les R&T',
            'preuves' => [
                [
                    'ac' => 'AC13.02 - Lire, exécuter, corriger et modifier un programme',
                    'ressource' => 'R1.07 - R1.08 - SAE 1.05',
                    'image' => 'images/portfolio/programmer.png',
                    'contexte' => "En R1.07, j'ai fait des TP de programmation en Python et en C. Dans le TD iCal, j'ai complété et corrigé un programme Python existant qui lit un emploi du temps.",
                    'preuve' => "Avant, le texte des cours était coupé en deux. J'ai ajouté 2 lignes de code qui recollent les morceaux. Après, le texte est entier et le programme trouve les 35 cours.",
                    'note' => 3,
                    'evaluation' => "Attendu atteint : j'arrive bien à comprendre et à pratiquer le Python, et j'ai réussi à corriger ce programme. Moins bien : les tableaux me posent encore problème, en C comme en Python. Ici, j'ai utilisé lignes[-1] (la dernière case de la liste), mais j'ai eu besoin des indications du sujet.",
                    'analyse' => "Variables, boucles, conditions, tableaux et listes, messages d'erreur. On me demande de travailler ça car en entreprise on modifie souvent des scripts écrits par d'autres.",
                    'conclusion' => "Les tableaux sont partout dans les programmes. J'aurais dû refaire les exercices sur les tableaux jusqu'à bien les comprendre.",
                    'plan' => "Avant le 4 janvier 2027 : refaire seul 3 exercices sur les tableaux, d'abord en Python puis en C, 30 minutes deux fois par semaine.",
                ],
            ],
        ]);
    }
}