<?php

namespace App\Entity;

use App\Repository\ProcessoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoRepository::class)]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $numeroProcesso = null;

    #[ORM\Column(length: 100)]
    private ?string $classe = null;

    #[ORM\Column(length: 200)]
    private ?string $assunto = null;

    #[ORM\Column(length: 30)]
    private ?string $situacao = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dataDistribuicao = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descricao = null;

    /**
     * @var Collection<int, Parte>
     */
    #[ORM\OneToMany(targetEntity: Parte::class, mappedBy: 'processo')]
    private Collection $partes;

    /**
     * @var Collection<int, Movimentacao>
     */
    #[ORM\OneToMany(targetEntity: Movimentacao::class, mappedBy: 'processo')]
    private Collection $movimentacoes;

    public function __construct()
    {
        $this->partes = new ArrayCollection();
        $this->movimentacoes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroProcesso(): ?string
    {
        return $this->numeroProcesso;
    }

    public function setNumeroProcesso(string $numeroProcesso): static
    {
        $this->numeroProcesso = $numeroProcesso;

        return $this;
    }

    public function getClasse(): ?string
    {
        return $this->classe;
    }

    public function setClasse(string $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getAssunto(): ?string
    {
        return $this->assunto;
    }

    public function setAssunto(string $assunto): static
    {
        $this->assunto = $assunto;

        return $this;
    }

    public function getSituacao(): ?string
    {
        return $this->situacao;
    }

    public function setSituacao(string $situacao): static
    {
        $this->situacao = $situacao;

        return $this;
    }

    public function getDataDistribuicao(): ?\DateTimeImmutable
    {
        return $this->dataDistribuicao;
    }

    public function setDataDistribuicao(\DateTimeImmutable $dataDistribuicao): static
    {
        $this->dataDistribuicao = $dataDistribuicao;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }

    /**
     * @return Collection<int, Parte>
     */
    public function getPartes(): Collection
    {
        return $this->partes;
    }

    public function addParte(Parte $parte): static
    {
        if (!$this->partes->contains($parte)) {
            $this->partes->add($parte);
            $parte->setProcesso($this);
        }

        return $this;
    }

    public function removeParte(Parte $parte): static
    {
        if ($this->partes->removeElement($parte)) {
            // set the owning side to null (unless already changed)
            if ($parte->getProcesso() === $this) {
                $parte->setProcesso(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Movimentacao>
     */
    public function getMovimentacoes(): Collection
    {
        return $this->movimentacoes;
    }

    public function addMovimentaco(Movimentacao $movimentaco): static
    {
        if (!$this->movimentacoes->contains($movimentaco)) {
            $this->movimentacoes->add($movimentaco);
            $movimentaco->setProcesso($this);
        }

        return $this;
    }

    public function removeMovimentaco(Movimentacao $movimentaco): static
    {
        if ($this->movimentacoes->removeElement($movimentaco)) {
            // set the owning side to null (unless already changed)
            if ($movimentaco->getProcesso() === $this) {
                $movimentaco->setProcesso(null);
            }
        }

        return $this;
    }
}
