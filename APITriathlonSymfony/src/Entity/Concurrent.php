<?php

namespace App\Entity;

use App\Repository\ConcurrentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ConcurrentRepository::class)]
class Concurrent
{
    #[ORM\Id]
    #[ORM\Column(length: 6)]
    #[Groups(['Concurrents.Read'])]
    private ?string $dossardC = null;

    #[ORM\Column(length: 50)]
    #[Groups(['Concurrents.Read'])]
    private ?string $nomC = null;

    #[ORM\Column(length: 10)]
    #[Groups(['Concurrents.Read'])]
    private ?string $genreC = null;

    #[ORM\Column(length: 3)]
    #[Groups(['Concurrents.Read'])]
    private ?string $categorieC = null;

    #[ORM\Column(options: ["default" => 0])]
    #[Groups(['Concurrents.Write'])]
    private ?float $natationC = 0;

    #[ORM\Column(options: ["default" => 0])]
    #[Groups(['Concurrents.Write'])]
    private ?float $cyclismeC = 0;

    #[ORM\Column(options: ["default" => 0])]
    #[Groups(['Concurrents.Write'])]
    private ?float $courseC = 0;

    public function getDossardC(): ?string
    {
        return $this->dossardC;
    }

    public function setDossardC(string $dossardC): static
    {
        $this->dossardC = $dossardC;

        return $this;
    }

    public function getNomC(): ?string
    {
        return $this->nomC;
    }

    public function setNomC(string $nomC): static
    {
        $this->nomC = $nomC;

        return $this;
    }

    public function getGenreC(): ?string
    {
        return $this->genreC;
    }

    public function setGenreC(string $genreC): static
    {
        $this->genreC = $genreC;

        return $this;
    }

    public function getCategorieC(): ?string
    {
        return $this->categorieC;
    }

    public function setCategorieC(string $categorieC): static
    {
        $this->categorieC = $categorieC;

        return $this;
    }

    public function getNatationC(): ?float
    {
        return $this->natationC;
    }

    public function setNatationC(float $natationC): static
    {
        $this->natationC = $natationC;

        return $this;
    }

    public function getCyclismeC(): ?float
    {
        return $this->cyclismeC;
    }

    public function setCyclismeC(float $cyclismeC): static
    {
        $this->cyclismeC = $cyclismeC;

        return $this;
    }

    public function getCourseC(): ?float
    {
        return $this->courseC;
    }

    public function setCourseC(float $courseC): static
    {
        $this->courseC = $courseC;

        return $this;
    }
}
