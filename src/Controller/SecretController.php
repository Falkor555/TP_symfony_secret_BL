<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SecretController extends AbstractController
{
    #[Route('/secret', name: 'app_secret')]
    public function index(): Response
    {
        return $this->render('secret/index.html.twig', [
            'controller_name' => 'SecretController',
        ]);
    }
}
