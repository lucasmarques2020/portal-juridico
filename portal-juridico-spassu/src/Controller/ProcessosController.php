<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProcessosController extends AbstractController
{
    #[Route('/processos', name: 'app_processos', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('processos/index.html.twig', [
            'title' => 'Portal Jurídico spassu',
            'message' => 'Symfony e Twig funcionando!'
        ]);
    }
}