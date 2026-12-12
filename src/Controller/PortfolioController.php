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
                    'ac' => "AC11.04 - Principes fondamentaux des systèmes d'exploitation",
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
                    'ressource' => 'R1.05',
                    'image' => 'images/portfolio/connecter.jpg',
                    'contexte' => "En R1.05, TP1 : câblage cuivre d'un réseau local Ethernet. TP2 : soudure d'une fibre optique, puis test.",
                    'preuve' => "[À COMPLÉTER : ce que montre ta photo ou ta capture]",
                    'note' => 2,
                    'evaluation' => "[À COMPLÉTER : ce qui a marché, ce qui a été difficile]",
                    'analyse' => "Paires torsadées, fibre optique, soudure, test. On me demande de travailler ça car le câblage est la base physique de tout réseau.",
                    'conclusion' => "[À COMPLÉTER : ce que tu retiens, ce que tu aurais dû faire]",
                    'plan' => "[À COMPLÉTER : quoi, comment, avant quelle date]",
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
                    'ac' => "AC13.04 - Connaître l'architecture et les technologies d'un site Web",
                    'ressource' => 'R1.09 - SAE 1.04',
                    'image' => 'images/portfolio/programmer.png',
                    'contexte' => "Pour la SAE 1.04, j'ai créé ce site de présentation avec Symfony et le thème Bootswatch.",
                    'preuve' => "La capture montre le contrôleur CvController avec deux routes : /cv affiche mon CV, et /cv/telecharger affiche un formulaire puis envoie le PDF.",
                    'note' => 3,
                    'evaluation' => "Attendu atteint : j'explique le trajet d'une requête, et mon site a plusieurs routes et un formulaire. Moins bien : le site n'est pas encore en ligne.",
                    'analyse' => "Client/serveur, MVC, routes, Twig, HTML, CSS, Bootstrap. On me demande de travailler ça car un site web est souvent la vitrine ou l'outil interne d'une entreprise.",
                    'conclusion' => "Un framework sépare la logique et l'affichage. J'aurais dû faire plus de commits au début du projet.",
                    'plan' => "Avant l'oral du 16 décembre 2026 : terminer le portfolio et répéter deux fois une modification en direct.",
                ],
                [
                    'ac' => 'AC13.02 - Lire, exécuter, corriger et modifier un programme',
                    'ressource' => 'R1.07',
                    'image' => 'images/portfolio/programmer2.png',
                    'contexte' => "En R1.07, j'ai fait des TP de programmation en Python et en C. Dans le TD iCal, j'ai complété et corrigé un programme Python existant qui lit un emploi du temps.",
                    'preuve' => "La capture montre mon code Python du TD iCal, que j'ai corrigé et complété.",
                    'note' => 2,
                    'evaluation' => "Attendu atteint : j'arrive bien à comprendre et à pratiquer le Python. Moins bien : j'ai du mal avec les tableaux, que ce soit en C ou en Python.",
                    'analyse' => "Variables, boucles, conditions, tableaux et listes, messages d'erreur. On me demande de travailler ça car en entreprise on modifie souvent des scripts écrits par d'autres.",
                    'conclusion' => "Les tableaux sont partout dans les programmes. J'aurais dû refaire les exercices sur les tableaux jusqu'à bien les comprendre.",
                    'plan' => "Avant le 4 janvier 2027 : refaire seul 3 exercices sur les tableaux, d'abord en Python puis en C, 30 minutes deux fois par semaine.",
                ],
            ],
        ]);
    }
}