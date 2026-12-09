<?php

namespace App\DataFixtures;

use App\Entity\Processo;
use App\Entity\Parte;
use App\Entity\Movimentacao;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProcessoFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Dados mocks dos processos
        $processes = [
            [
                'numeroProcesso' => '0001234-56.2024.8.19.0001',
                'classe' => 'Ação Civil Pública',
                'assunto' => 'Responsabilidade administrativa',
                'situacao' => 'in-progress',
                'dataDistribuicao' => '2024-03-15',
                'descricao' => 'Ação referente à responsabilidade administrativa do município.',
                'parteAtiva' => 'João da Silva',
                'partePassiva' => 'Município de Vila Nova',
                'ultimaMovimentacao' => 'Despacho',
                'dataUltimaMovimentacao' => '2026-11-17 14:32:00'
            ],
            [
                'numeroProcesso' => '0009876-11.2023.8.19.0001',
                'classe' => 'Mandado de Segurança',
                'assunto' => 'Direito administrativo',
                'situacao' => 'awaiting-action',
                'dataDistribuicao' => '2023-05-10',
                'descricao' => 'Mandado de segurança referente à revisão de ato administrativo.',
                'parteAtiva' => 'Maria Santos',
                'partePassiva' => 'Estado do Rio Claro',
                'ultimaMovimentacao' => 'Conclusão ao juiz',
                'dataUltimaMovimentacao' => '2026-11-16 10:21:00'
            ],
            [
                'numeroProcesso' => '0012345-77.2022.8.19.0001',
                'classe' => 'Execução Fiscal',
                'assunto' => 'Débitos tributários',
                'situacao' => 'in-progress',
                'dataDistribuicao' => '2022-08-20',
                'descricao' => 'Processo relacionado à cobrança de débitos tributários.',
                'parteAtiva' => 'Empresa Alfa Ltda.',
                'partePassiva' => 'Fazenda Estadual',
                'ultimaMovimentacao' => 'Juntada de petição',
                'dataUltimaMovimentacao' => '2026-11-14 18:05:00'
            ],
            [
                'numeroProcesso' => '0011111-22.2021.8.19.0001',
                'classe' => 'Ação Previdenciária',
                'assunto' => 'Benefício previdenciário',
                'situacao' => 'closed',
                'dataDistribuicao' => '2021-06-12',
                'descricao' => 'Ação referente à revisão de benefício previdenciário.',
                'parteAtiva' => 'Carlos Pereira',
                'partePassiva' => 'Instituto de Previdência',
                'ultimaMovimentacao' => 'Arquivamento',
                'dataUltimaMovimentacao' => '2026-11-10 09:03:00'
            ],
            [
                'numeroProcesso' => '0020456-39.2024.8.19.0001',
                'classe' => 'Procedimento Comum Cível',
                'assunto' => 'Contratos bancários',
                'situacao' => 'awaiting-action',
                'dataDistribuicao' => '2024-04-18',
                'descricao' => 'Processo referente à revisão de cláusulas contratuais bancárias.',
                'parteAtiva' => 'Ana Ribeiro',
                'partePassiva' => 'Banco Horizonte S.A.',
                'ultimaMovimentacao' => 'Expedição de intimação',
                'dataUltimaMovimentacao' => '2026-11-09 15:40:00'
            ],
            [
                'numeroProcesso' => '0031678-05.2023.8.19.0001',
                'classe' => 'Cobrança',
                'assunto' => 'Despesas condominiais',
                'situacao' => 'in-progress',
                'dataDistribuicao' => '2023-07-22',
                'descricao' => 'Ação de cobrança referente a despesas condominiais.',
                'parteAtiva' => 'Condomínio Solar',
                'partePassiva' => 'Pedro Almeida',
                'ultimaMovimentacao' => 'Audiência designada',
                'dataUltimaMovimentacao' => '2026-11-08 11:12:00'
            ],
            [
                'numeroProcesso' => '0044890-61.2022.8.19.0001',
                'classe' => 'Indenização por Danos Morais',
                'assunto' => 'Responsabilidade civil',
                'situacao' => 'closed',
                'dataDistribuicao' => '2022-09-05',
                'descricao' => 'Ação de indenização relacionada a uma controvérsia contratual.',
                'parteAtiva' => 'Luciana Costa',
                'partePassiva' => 'Construtora Pilar Ltda.',
                'ultimaMovimentacao' => 'Trânsito em julgado',
                'dataUltimaMovimentacao' => '2026-11-05 17:25:00'
            ],
            [
                'numeroProcesso' => '0052013-84.2024.8.19.0001',
                'classe' => 'Ação Penal',
                'assunto' => 'Direito penal',
                'situacao' => 'in-progress',
                'dataDistribuicao' => '2024-02-10',
                'descricao' => 'Processo penal fictício destinado à demonstração do sistema.',
                'parteAtiva' => 'Ministério Público',
                'partePassiva' => 'Rafael Moura',
                'ultimaMovimentacao' => 'Decisão',
                'dataUltimaMovimentacao' => '2026-11-04 13:50:00'
            ],
            [
                'numeroProcesso' => '0067234-18.2023.8.19.0001',
                'classe' => 'Obrigação de Fazer',
                'assunto' => 'Cobertura de tratamento médico',
                'situacao' => 'awaiting-action',
                'dataDistribuicao' => '2023-11-14',
                'descricao' => 'Ação relacionada à cobertura de tratamento por operadora de saúde.',
                'parteAtiva' => 'Beatriz Lima',
                'partePassiva' => 'Operadora Saúde Mais',
                'ultimaMovimentacao' => 'Conclusão ao juiz',
                'dataUltimaMovimentacao' => '2026-11-01 08:44:00'
            ],
            [
                'numeroProcesso' => '0078345-50.2021.8.19.0001',
                'classe' => 'Ação de Despejo',
                'assunto' => 'Locação de imóvel',
                'situacao' => 'closed',
                'dataDistribuicao' => '2021-10-08',
                'descricao' => 'Processo referente ao encerramento de contrato de locação.',
                'parteAtiva' => 'Marcos Vieira',
                'partePassiva' => 'Transportes Rota Sul',
                'ultimaMovimentacao' => 'Arquivamento',
                'dataUltimaMovimentacao' => '2026-10-29 16:10:00'
            ],
            [
                'numeroProcesso' => '0089456-93.2024.8.19.0001',
                'classe' => 'Mandado de Segurança',
                'assunto' => 'Ato administrativo municipal',
                'situacao' => 'in-progress',
                'dataDistribuicao' => '2024-06-25',
                'descricao' => 'Mandado de segurança relacionado a procedimento administrativo municipal.',
                'parteAtiva' => 'Fernanda Rocha',
                'partePassiva' => 'Município de Vila Nova',
                'ultimaMovimentacao' => 'Juntada de documento',
                'dataUltimaMovimentacao' => '2026-10-27 10:05:00'
            ],
            [
                'numeroProcesso' => '0090567-26.2022.8.19.0001',
                'classe' => 'Procedimento Comum Cível',
                'assunto' => 'Contrato de seguro',
                'situacao' => 'awaiting-action',
                'dataDistribuicao' => '2022-12-02',
                'descricao' => 'Ação referente ao cumprimento de contrato de seguro.',
                'parteAtiva' => 'Paulo Martins',
                'partePassiva' => 'Seguradora Atlântica',
                'ultimaMovimentacao' => 'Expedição de mandado',
                'dataUltimaMovimentacao' => '2026-10-24 14:18:00'
            ]
        ];

        foreach ($processes as $data) {
            // Cadastrar processo
            $processo = new Processo();
            $processo->setNumeroProcesso($data['numeroProcesso']);
            $processo->setClasse($data['classe']);
            $processo->setAssunto($data['assunto']);
            $processo->setSituacao($data['situacao']);
            $processo->setDataDistribuicao(
                new \DateTimeImmutable($data['dataDistribuicao'])
            );
            $processo->setDescricao($data['descricao']);

            $manager->persist($processo);

            // Dados das partes
            $partes = [
                [
                    'nome' => $data['parteAtiva'],
                    'polo' => 'Ativo'
                ],
                [
                    'nome' => $data['partePassiva'],
                    'polo' => 'Passivo'
                ]
            ];

            // Cadastrar partes vinculadas ao processo
            foreach ($partes as $item) {
                $parte = new Parte();
                $parte->setNome($item['nome']);
                $parte->setPolo($item['polo']);
                $parte->setProcesso($processo);

                $manager->persist($parte);
            }

            // Data da última movimentação
            $ultimaData = new \DateTimeImmutable(
                $data['dataUltimaMovimentacao']
            );

            // Histórico fictício de movimentações
            $movimentacoes = [
                [
                    'titulo' => $data['ultimaMovimentacao'],
                    'data' => $ultimaData,
                    'descricao' => 'Registro de movimentação processual: '
                        . $data['ultimaMovimentacao'] . '.'
                ],
                [
                    'titulo' => 'Juntada de documento',
                    'data' => $ultimaData->modify('-2 days'),
                    'descricao' => 'Documento anexado aos autos do processo.'
                ],
                [
                    'titulo' => 'Juntada de petição',
                    'data' => $ultimaData->modify('-5 days'),
                    'descricao' => 'Petição apresentada e registrada nos autos.'
                ]
            ];

            // Cadastrar movimentações vinculadas ao processo
            foreach ($movimentacoes as $item) {
                $movimentacao = new Movimentacao();
                $movimentacao->setTitulo($item['titulo']);
                $movimentacao->setDataMovimentacao($item['data']);
                $movimentacao->setDescricao($item['descricao']);
                $movimentacao->setProcesso($processo);

                $manager->persist($movimentacao);
            }
        }

        $manager->flush();
    }
}