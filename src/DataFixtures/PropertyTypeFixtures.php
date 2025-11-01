<?php

namespace App\DataFixtures;

use App\Entity\PropertyType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PropertyTypeFixtures extends Fixture
{
    public const TYPES = [
        ['name' => 'House', 'description' => 'Standalone residential property ideal for families.'],
        ['name' => 'Apartment', 'description' => 'A residential unit within a multi-story building.'],
        ['name' => 'Condo', 'description' => 'Privately owned unit within a shared complex with amenities.'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::TYPES as $data) {
            $type = new PropertyType();
            $type->setName($data['name']);
            $type->setDescription($data['description']);
            $manager->persist($type);

            // Save reference for linking in other fixtures
            $this->addReference('property_type_' . strtolower($data['name']), $type);
        }

        $manager->flush();
    }
}
