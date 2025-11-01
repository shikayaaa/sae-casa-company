<?php

namespace App\DataFixtures;

use App\Entity\Properties;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PropertyFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $samples = [
            ['title' => 'Modern Family Home', 'price' => 250000, 'type' => 'house'],
            ['title' => 'Luxury Condo Unit', 'price' => 180000, 'type' => 'condo'],
            ['title' => 'Downtown Apartment', 'price' => 150000, 'type' => 'apartment'],
        ];

        foreach ($samples as $data) {
            $property = new Properties();
            $property->setTitle($data['title']);
            $property->setPrice($data['price']);
            $property->setPropertyType($this->getReference('property_type_' . $data['type']));

            $manager->persist($property);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PropertyTypeFixtures::class,
        ];
    }
}
