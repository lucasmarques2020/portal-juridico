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
                'placeholder' => 'Ex.: 0001234-56.2024.8.19.0001',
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

        $processes = [
            [
                'id' => 1,
                'number' => '0001234-56.2024.8.19.0001',
                'parties' => 'João da Silva × Município de Vila Nova',
                'class' => 'Ação Civil Pública',
                'status' => [
                    'class' => 'badge-status--in-progress',
                    'label' => 'Em andamento'
                ],
                'lastMovement' => [
                    'title' => 'Despacho',
                    'date' => '17/11/2026 14:32'
                ],
                'favorite' => true
            ],
            [
                'id' => 2,
                'number' => '0009876-11.2023.8.19.0001',
                'parties' => 'Maria Santos × Estado do Rio Claro',
                'class' => 'Mandado de Segurança',
                'status' => [
                    'class' => 'badge-status--awaiting-action',
                    'label' => 'Aguardando ato'
                ],
                'lastMovement' => [
                    'title' => 'Conclusão ao juiz',
                    'date' => '16/11/2026 10:21'
                ],
                'favorite' => false
            ],
            [
                'id' => 3,
                'number' => '0012345-77.2022.8.19.0001',
                'parties' => 'Empresa Alfa Ltda. × Fazenda Estadual',
                'class' => 'Execução Fiscal',
                'status' => [
                    'class' => 'badge-status--in-progress',
                    'label' => 'Em andamento'
                ],
                'lastMovement' => [
                    'title' => 'Juntada de petição',
                    'date' => '14/11/2026 18:05'
                ],
                'favorite' => true
            ],
            [
                'id' => 4,
                'number' => '0011111-22.2021.8.19.0001',
                'parties' => 'Carlos Pereira × Instituto de Previdência',
                'class' => 'Ação Previdenciária',
                'status' => [
                    'class' => 'badge-status--closed',
                    'label' => 'Baixado'
                ],
                'lastMovement' => [
                    'title' => 'Arquivamento',
                    'date' => '10/11/2026 09:03'
                ],
                'favorite' => false
            ],
            [
                'id' => 5,
                'number' => '0020456-39.2024.8.19.0001',
                'parties' => 'Ana Ribeiro × Banco Horizonte S.A.',
                'class' => 'Procedimento Comum Cível',
                'status' => [
                    'class' => 'badge-status--awaiting-action',
                    'label' => 'Aguardando ato'
                ],
                'lastMovement' => [
                    'title' => 'Expedição de intimação',
                    'date' => '09/11/2026 15:40'
                ],
                'favorite' => false
            ],
            [
                'id' => 6,
                'number' => '0031678-05.2023.8.19.0001',
                'parties' => 'Condomínio Solar × Pedro Almeida',
                'class' => 'Cobrança',
                'status' => [
                    'class' => 'badge-status--in-progress',
                    'label' => 'Em andamento'
                ],
                'lastMovement' => [
                    'title' => 'Audiência designada',
                    'date' => '08/11/2026 11:12'
                ],
                'favorite' => true
            ],
            [
                'id' => 7,
                'number' => '0044890-61.2022.8.19.0001',
                'parties' => 'Luciana Costa × Construtora Pilar Ltda.',
                'class' => 'Indenização por Danos Morais',
                'status' => [
                    'class' => 'badge-status--closed',
                    'label' => 'Baixado'
                ],
                'lastMovement' => [
                    'title' => 'Trânsito em julgado',
                    'date' => '05/11/2026 17:25'
                ],
                'favorite' => false
            ],
            [
                'id' => 8,
                'number' => '0052013-84.2024.8.19.0001',
                'parties' => 'Ministério Público × Rafael Moura',
                'class' => 'Ação Penal',
                'status' => [
                    'class' => 'badge-status--in-progress',
                    'label' => 'Em andamento'
                ],
                'lastMovement' => [
                    'title' => 'Decisão',
                    'date' => '04/11/2026 13:50'
                ],
                'favorite' => false
            ],
            [
                'id' => 9,
                'number' => '0067234-18.2023.8.19.0001',
                'parties' => 'Beatriz Lima × Operadora Saúde Mais',
                'class' => 'Obrigação de Fazer',
                'status' => [
                    'class' => 'badge-status--awaiting-action',
                    'label' => 'Aguardando ato'
                ],
                'lastMovement' => [
                    'title' => 'Conclusão ao juiz',
                    'date' => '01/11/2026 08:44'
                ],
                'favorite' => true
            ],
            [
                'id' => 10,
                'number' => '0078345-50.2021.8.19.0001',
                'parties' => 'Marcos Vieira × Transportes Rota Sul',
                'class' => 'Ação de Despejo',
                'status' => [
                    'class' => 'badge-status--closed',
                    'label' => 'Baixado'
                ],
                'lastMovement' => [
                    'title' => 'Arquivamento',
                    'date' => '29/10/2026 16:10'
                ],
                'favorite' => false
            ],
            [
                'id' => 11,
                'number' => '0089456-93.2024.8.19.0001',
                'parties' => 'Fernanda Rocha × Município de Vila Nova',
                'class' => 'Mandado de Segurança',
                'status' => [
                    'class' => 'badge-status--in-progress',
                    'label' => 'Em andamento'
                ],
                'lastMovement' => [
                    'title' => 'Juntada de documento',
                    'date' => '27/10/2026 10:05'
                ],
                'favorite' => false
            ],
            [
                'id' => 12,
                'number' => '0090567-26.2022.8.19.0001',
                'parties' => 'Paulo Martins × Seguradora Atlântica',
                'class' => 'Procedimento Comum Cível',
                'status' => [
                    'class' => 'badge-status--awaiting-action',
                    'label' => 'Aguardando ato'
                ],
                'lastMovement' => [
                    'title' => 'Expedição de mandado',
                    'date' => '24/10/2026 14:18'
                ],
                'favorite' => false
            ]
        ];

        return $this->render('processos/index.html.twig', [
            'title' => 'Consulta de processos',
            'description' => 'Pesquise e acompanhe processos judiciais de forma rápida e segura.',
            'indicators' => $indicators,
            'fields' => $fields,
            'processes' => $processes
        ]);
    }
}