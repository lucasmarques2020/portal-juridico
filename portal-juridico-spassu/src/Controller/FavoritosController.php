<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'app_favoritos', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('favoritos/index.html.twig', [
            'title' => 'Portal Jurídico spassu',
            'message' => 'Symfony e Twig funcionando!'
        ]);
    }
}