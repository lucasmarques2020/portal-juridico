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

        $fields = [
            [
                'name' => 'process_number',
                'label' => 'Número do processo',
                'icon' => 'bi-search',
                'type' => 'text',
                'placeholder' => 'Digite o número do processo',
                'value' => ''
            ],
            [
                'name' => 'party',
                'label' => 'Parte',
                'icon' => 'bi-person',
                'type' => 'text',
                'placeholder' => 'Nome da parte',
                'value' => ''
            ],
            [
                'name' => 'status',
                'label' => 'Situação',
                'type' => 'select',
                'value' => '',
                'options' => [
                    [
                        'value' => '',
                        'label' => 'Todas'
                    ],
                    [
                        'value' => 'in-progress',
                        'label' => 'Em andamento'
                    ],
                    [
                        'value' => 'awaiting-action',
                        'label' => 'Aguardando ato'
                    ],
                    [
                        'value' => 'closed',
                        'label' => 'Baixado'
                    ]
                ]
            ]
        ];

        return $this->render('processos/index.html.twig', [
            'title' => 'Consulta de processos',
            'description' => 'Pesquise e acompanhe processos judiciais de forma rápida e segura.',
            'indicators' => $indicators,
            'fields' => $fields
        ]);
    }
}