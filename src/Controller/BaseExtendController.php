<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BaseExtendController extends AbstractController
{
    #[Route('/base/extend', name: 'app_base_extend')]
    public function index(): Response
    {
        return $this->render('base_extend/index.html.twig', [
            'controller_name' => 'BaseExtendController',
        ]);
    }
}
