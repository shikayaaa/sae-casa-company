<?php

namespace App\Entity;

use App\Repository\PropertyFeaturesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PropertyFeaturesRepository::class)]
class PropertyFeatures
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $feature_name = null;

    #[ORM\Column(length: 255)]
    private ?string $feature_value = null;

    // ✅ Relation: Many features belong to one property
    #[ORM\ManyToOne(inversedBy: 'features')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Properties $property = null;

    // ------------------- Getters & Setters -------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFeatureName(): ?string
    {
        return $this->feature_name;
    }

    public function setFeatureName(string $feature_name): static
    {
        $this->feature_name = $feature_name;
        return $this;
    }

    public function getFeatureValue(): ?string
    {
        return $this->feature_value;
    }

    public function setFeatureValue(string $feature_value): static
    {
        $this->feature_value = $feature_value;
        return $this;
    }

    public function getProperty(): ?Properties
    {
        return $this->property;
    }

    public function setProperty(?Properties $property): static
    {
        $this->property = $property;
        return $this;
    }
}
