<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CvController extends AbstractController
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
        ];

        return $this->render('cv/index.html.twig', [
            'poste' => 'Administrateur systèmes et DevOps',
            'competences' => $competences,
        ]);
    }

    #[Route('/cv/telecharger', name: 'app_cv_telecharger')]
    public function telecharger(Request $request): Response
    {
        $erreur = null;

        if ($request->isMethod('POST')) {
            $nom = trim($request->request->get('nom', ''));
            $prenom = trim($request->request->get('prenom', ''));
            $email = trim($request->request->get('email', ''));

            if ($nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = 'Merci de remplir tous les champs avec un email valide.';
            } else {
                $chemin = $this->getParameter('kernel.project_dir') . '/public/files/CV_Erwan_BOYER.pdf';
                return $this->file($chemin, 'CV_Erwan_BOYER.pdf');
            }
        }

        return $this->render('cv/telecharger.html.twig', [
            'erreur' => $erreur,
        ]);
    }
}