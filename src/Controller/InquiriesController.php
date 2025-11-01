<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InquiriesController extends AbstractController
{
    #[Route('/inquiries', name: 'app_inquiries')]
    public function index(): Response
    {
        return $this->render('inquiries/index.html.twig', [
            'controller_name' => 'InquiriesController',
        ]);
    }
}
