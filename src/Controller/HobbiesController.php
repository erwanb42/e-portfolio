<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HobbiesController extends AbstractController
{
    #[Route('/hobbies', name: 'app_hobbies')]
    public function index(): Response
    {
        return $this->render('hobbies/index.html.twig', [
            'controller_name' => 'HobbiesController',
        ]);
    }
}
