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
        // Dados mocks
        $indicators = [
            [
                'class' => 'card-status--total',
                'icon' => 'bi-folder2',
                'number' => 12,
                'status' => 'Processos encontrados'
            ],
            [
                'class' => 'card-status--in-progress',
                'icon' => 'bi-arrow-repeat',
                'number' => 5,
                'status' => 'Em andamento'
            ],
            [
                'class' => 'card-status--awaiting-action',
                'icon' => 'bi-hourglass-split',
                'number' => 4,
                'status' => 'Aguardando ato'
            ],
            [
                'class' => 'card-status--closed',
                'icon' => 'bi-check-circle',
                'number' => 3,
                'status' => 'Baixados'
            ]
        ];

        return $this->render('processos/index.html.twig', [
            'title' => 'Consulta de processos',
            'indicators' => $indicators
        ]);
    }
}