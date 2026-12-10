<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\ProcessoRepository;

class ProcessosController extends AbstractController
{
    #[Route('/processos', name: 'app_processos', methods: ['GET'])]
    public function index(
        Request $request,
        ProcessoRepository $processoRepository
    ): Response
    {
        $number = trim($request->query->getString('process_number'));
        $party = trim($request->query->getString('party'));
        $status = trim($request->query->getString('status'));
        $sort = trim($request->query->getString('sort'));

        $allowedSorts = [
            '',
            'movement_asc',
            'number_asc',
            'number_desc'
        ];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = '';
        }

        $processos = $processoRepository->search(
            $number,
            $party,
            $status
        );

        $processes = [];

        // Contabilizar processos por situação
        $totals = [
            'in-progress' => 0,
            'awaiting-action' => 0,
            'closed' => 0
        ];

        foreach ($processos as $processo) {
            $situacao = $processo->getSituacao();

            if (isset($totals[$situacao])) {
                $totals[$situacao]++;
            }
        }

        // Indicadores
        $indicators = [
            [
                'class' => 'card-status--total',
                'icon' => 'bi-folder2',
                'number' => count($processos),
                'status' => 'Processos encontrados'
            ],
            [
                'class' => 'card-status--in-progress',
                'icon' => 'bi-arrow-repeat',
                'number' => $totals['in-progress'],
                'status' => 'Em andamento'
            ],
            [
                'class' => 'card-status--awaiting-action',
                'icon' => 'bi-hourglass-split',
                'number' => $totals['awaiting-action'],
                'status' => 'Aguardando ato'
            ],
            [
                'class' => 'card-status--closed',
                'icon' => 'bi-check-circle',
                'number' => $totals['closed'],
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
                'value' => $number
            ],
            [
                'name' => 'party',
                'label' => 'Parte',
                'icon' => 'bi-person',
                'type' => 'text',
                'placeholder' => 'Nome da parte',
                'value' => $party
            ],
            [
                'name' => 'status',
                'label' => 'Situação',
                'type' => 'select',
                'value' => $status,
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

        foreach ($processos as $processo) {
            $partes = [];

            foreach ($processo->getPartes() as $parte) {
                $partes[] = $parte->getNome();
            }

            $ultimaMovimentacao = null;

            foreach ($processo->getMovimentacoes() as $movimentacao) {
                if (
                    $ultimaMovimentacao === null ||
                    $movimentacao->getDataMovimentacao() >
                    $ultimaMovimentacao->getDataMovimentacao()
                ) {
                    $ultimaMovimentacao = $movimentacao;
                }
            }

            $situacao = $processo->getSituacao();

            $situacaoLabel = match ($situacao) {
                'in-progress' => 'Em andamento',
                'awaiting-action' => 'Aguardando ato',
                'closed' => 'Baixado',
                default => 'Não informado'
            };

            $processes[] = [
                'id' => $processo->getId(),
                'number' => $processo->getNumeroProcesso(),
                'parties' => implode(' × ', $partes),
                'class' => $processo->getClasse(),
                'status' => [
                    'class' => 'badge-status--' . $situacao,
                    'label' => $situacaoLabel
                ],
                'lastMovement' => [
                    'title' => $ultimaMovimentacao?->getTitulo()
                        ?? 'Sem movimentações',
                    'date' => $ultimaMovimentacao?->getDataMovimentacao()?->format('d/m/Y H:i')
                        ?? '',
                    'timestamp' => $ultimaMovimentacao?->getDataMovimentacao()?->getTimestamp()
                ],
                'favorite' => false
            ];
        }

        usort($processes, function ($a, $b) use ($sort) {
            return match ($sort) {
                'number_asc' => strcmp(
                    $a['number'],
                    $b['number']
                ),

                'number_desc' => strcmp(
                    $b['number'],
                    $a['number']
                ),

                'movement_asc' =>
                    ($a['lastMovement']['timestamp'] ?? PHP_INT_MAX)
                    <=>
                    ($b['lastMovement']['timestamp'] ?? PHP_INT_MAX),

                default =>
                    ($b['lastMovement']['timestamp'] ?? PHP_INT_MIN)
                    <=>
                    ($a['lastMovement']['timestamp'] ?? PHP_INT_MIN)
            };
        });

        return $this->render('processos/index.html.twig', [
            'title' => 'Consulta de processos',
            'description' => 'Pesquise e acompanhe processos judiciais de forma rápida e segura.',
            'indicators' => $indicators,
            'fields' => $fields,
            'processes' => $processes,
            'sort' => $sort
        ]);
    }

    #[Route('/processos/{id}/detalhes', name: 'app_processos_details', methods: ['GET'])]
    public function details(
        int $id,
        ProcessoRepository $processoRepository
    ): Response
    {
        $processo = $processoRepository->find($id);

        if (!$processo) {
            throw $this->createNotFoundException('Processo não encontrado.');
        }

        $movimentacoes = $processo->getMovimentacoes()->toArray();

        usort($movimentacoes, fn ($a, $b) =>
            $b->getDataMovimentacao() <=> $a->getDataMovimentacao()
        );

        return $this->render('_components/drawer/layouts/process.html.twig', [
            'processo' => $processo,
            'movimentacoes' => $movimentacoes
        ]);
    }
}