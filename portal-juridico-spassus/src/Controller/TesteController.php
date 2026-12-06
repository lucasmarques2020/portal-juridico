<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TesteController extends AbstractController
{
    #[Route('/teste-twig', name: 'app_teste_twig', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('teste/index.html.twig', [
            'title' => 'Portal Jurídico Spassus',
            'message' => 'Symfony e Twig funcionando!'
        ]);
    }
}