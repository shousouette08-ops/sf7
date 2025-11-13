<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TpController extends AbstractController
{
    private array $messages = [
"hamza", "sara", "moumou"
];

    #[Route('/', name: 'app_tp')]

    //#[Route('/tp', name: 'app_tp')]
    public function index(): Response
    {
        return new Response("Hello ".implode(', ', $this->messages));
       // return new Response("Hello group MDW31");

       // return $this->render('tp/index.html.twig', [
         //   'controller_name' => 'saya ',
            

    //    ]);/
    }
   #[Route('/messages/{id}', name: 'app_show_one')]
public function showOne($id): Response
{
return new Response($this->messages[$id]);
} 
}
