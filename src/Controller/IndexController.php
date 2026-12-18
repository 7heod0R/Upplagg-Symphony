<?php
// src/Controller/DefaultController.php
namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class IndexController extends AbstractController
 {
     
     #[Route('/', name: 'index')]
     public function index()
     {
        
        return $this->render('default/index.html.twig', [
            'message' => 'Gestion des projets',
        ]); // $this->render() retourne un objet Response
     }
}
