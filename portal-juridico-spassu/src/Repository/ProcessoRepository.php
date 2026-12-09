<?php

namespace App\Repository;

use App\Entity\Processo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Processo>
 */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    /**
     * @return Processo[]
     */
    public function search(
        string $number = '',
        string $party = '',
        string $status = ''
    ): array {
        $qb = $this->createQueryBuilder('p');

        // Buscar pelo número do processo
        if ($number !== '') {
            $qb->andWhere('p.numeroProcesso LIKE :number')
                ->setParameter('number', '%' . $number . '%');
        }

        // Buscar pelo nome da parte
        if ($party !== '') {
            $qb->innerJoin('p.partes', 'parte')
                ->andWhere('parte.nome LIKE :party')
                ->setParameter('party', '%' . $party . '%')
                ->distinct();
        }

        // Filtrar pela situação
        if ($status !== '') {
            $qb->andWhere('p.situacao = :status')
                ->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}