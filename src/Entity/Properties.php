<?php

namespace App\Entity;

use App\Repository\PropertiesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PropertiesRepository::class)]
class Properties
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 15, scale: 2)]
    private ?string $price = null;

    #[ORM\Column(length: 255)]
    private ?string $location = null;

    #[ORM\Column(length: 255)]
    private ?string $status = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $created_at = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updated_at = null;

    // ✅ Many properties belong to one property type
    #[ORM\ManyToOne(inversedBy: 'properties')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PropertyType $propertyType = null;

    // ✅ One property has many features
    #[ORM\OneToMany(mappedBy: 'property', targetEntity: PropertyFeatures::class, cascade: ['persist', 'remove'])]
    private Collection $features;

    // ✅ One property has many images
    #[ORM\OneToMany(mappedBy: 'property', targetEntity: PropertyImages::class, cascade: ['persist', 'remove'])]
    private Collection $images;

    public function __construct()
    {
        $this->features = new ArrayCollection();
        $this->images = new ArrayCollection();
    }

    // ---------------- Getters & Setters ----------------

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }

    public function getPrice(): ?string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }

    public function getLocation(): ?string { return $this->location; }
    public function setLocation(string $location): static { $this->location = $location; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getCreatedAt(): ?\DateTimeInterface { return $this->created_at; }
    public function setCreatedAt(\DateTimeInterface $created_at): static { $this->created_at = $created_at; return $this; }

    public function getUpdatedAt(): ?\DateTimeInterface { return $this->updated_at; }
    public function setUpdatedAt(\DateTimeInterface $updated_at): static { $this->updated_at = $updated_at; return $this; }

    public function getPropertyType(): ?PropertyType { return $this->propertyType; }
    public function setPropertyType(?PropertyType $propertyType): static { $this->propertyType = $propertyType; return $this; }

    public function getFeatures(): Collection { return $this->features; }
    public function addFeature(PropertyFeatures $feature): static {
        if (!$this->features->contains($feature)) {
            $this->features->add($feature);
            $feature->setProperty($this);
        }
        return $this;
    }
    public function removeFeature(PropertyFeatures $feature): static {
        if ($this->features->removeElement($feature) && $feature->getProperty() === $this) {
            $feature->setProperty(null);
        }
        return $this;
    }

    public function getImages(): Collection { return $this->images; }
    public function addImage(PropertyImages $image): static {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setProperty($this);
        }
        return $this;
    }
    public function removeImage(PropertyImages $image): static {
        if ($this->images->removeElement($image) && $image->getProperty() === $this) {
            $image->setProperty(null);
        }
        return $this;
    }
}
