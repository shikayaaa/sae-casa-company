<?php

namespace App\Controller;

use App\Entity\Properties;
use App\Form\PropertiesType;
use App\Repository\PropertiesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/properties')]
final class PropertiesController extends AbstractController
{
    #[Route(name: 'app_properties_index', methods: ['GET'])]
    public function index(PropertiesRepository $propertiesRepository): Response
    {
        return $this->render('properties/index.html.twig', [
            'properties' => $propertiesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_properties_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $property = new Properties();
        $form = $this->createForm(PropertiesType::class, $property);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($property);
            $entityManager->flush();

            return $this->redirectToRoute('app_properties_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('properties/new.html.twig', [
            'property' => $property,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_properties_show', methods: ['GET'])]
    public function show(Properties $property): Response
    {
        return $this->render('properties/show.html.twig', [
            'property' => $property,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_properties_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Properties $property, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PropertiesType::class, $property);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_properties_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('properties/edit.html.twig', [
            'property' => $property,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_properties_delete', methods: ['POST'])]
    public function delete(Request $request, Properties $property, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$property->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($property);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_properties_index', [], Response::HTTP_SEE_OTHER);
    }
}
