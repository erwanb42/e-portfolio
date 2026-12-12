<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CvController extends AbstractController
{
    #[Route('/cv', name: 'app_cv')]
    public function index(): Response
    {
        $competences = [
            'Réseaux' => 'Adressage IP, Packet Tracer, Wireshark',
            'Systèmes' => 'Linux (ligne de commande)',
            'Cybersécurité' => "Bonnes pratiques d'hygiène informatique",
            'Développement web' => 'HTML, CSS, PHP, Symfony, Bootstrap',
            'Outils' => 'Git, GitHub, VS Code',
            'Savoir-être' => "Persévérance, rigueur, esprit d'équipe, autonomie",
            'Télécoms' => 'Câblage cuivre, recette de liaisons, audit Wi-Fi',
        ];

        return $this->render('cv/index.html.twig', [
            'poste' => 'Administrateur systèmes et DevOps',
            'competences' => $competences,
        ]);
    }
}