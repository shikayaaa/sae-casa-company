<?php

namespace App\Entity;

use App\Repository\PropertyImagesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PropertyImagesRepository::class)]
class PropertyImages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $image_url = null;

    #[ORM\Column]
    private ?bool $is_main = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $uploaded_at = null;

    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Properties $property = null;

    public function getId(): ?int { return $this->id; }
    public function getImageUrl(): ?string { return $this->image_url; }
    public function setImageUrl(string $image_url): static { $this->image_url = $image_url; return $this; }
    public function isMain(): ?bool { return $this->is_main; }
    public function setIsMain(bool $is_main): static { $this->is_main = $is_main; return $this; }
    public function getUploadedAt(): ?\DateTimeImmutable { return $this->uploaded_at; }
    public function setUploadedAt(\DateTimeImmutable $uploaded_at): static { $this->uploaded_at = $uploaded_at; return $this; }

    public function getProperty(): ?Properties { return $this->property; }
    public function setProperty(?Properties $property): static { $this->property = $property; return $this; }
}
