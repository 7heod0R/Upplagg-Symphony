<?php
namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Espace;
use App\Entity\LLog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use App\Form\EspaceType;
use Doctrine\ORM\EntityManagerInterface;

class EspaceController extends AbstractController {

    // Q8 : enregistre une action de l'utilisateur connecté dans les logs
    private function log(EntityManagerInterface $entityManager, string $acces, ?string $message = null): void {
        $user = $this->getUser();
        $login = $user ? $user->getUserIdentifier() : 'anonyme';
        $role = $user ? implode(',', $user->getRoles()) : 'PUBLIC';
        $entityManager->getRepository(LLog::class)
            ->enregistrerLog($login, $role, 'EspaceController', 'espace', $acces, $message);
    }

    #[Route("/espace/new", name:"new_espace")]
    public function new(EntityManagerInterface $entityManager, Request $request) {
        $form = $this->createFormBuilder()
                ->add('nomE', TextType::class, ['required' => true])
                ->getForm();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $unEspace = new Espace();
            $unEspace->setNomE($form->get("nomE")->getData());
            $entityManager->persist($unEspace);
            $entityManager->flush();
            $this->log($entityManager, 'Create', 'Espace n°' . $unEspace->getId() . ' créé');
            return $this->redirectToRoute('detail_espace', array('id' => $unEspace->getId()));
        }
        return $this->render('espace/new.html.twig', array(
                    'form' => $form->createView(),
        ));
    }

    #[Route("/espace/detail/{id}", name:"detail_espace")]
    public function detail(EntityManagerInterface $entityManager, $id) {
        $unEspace = $entityManager->getRepository(Espace::class)->find($id);
        $lesProjets = $unEspace->getLesProjets();

        return $this->render('espace/detail.html.twig', array(
                    'unEspace' => $unEspace,
                    'lesProjets' => $lesProjets
        ));
    }

    #[Route("/espace/liste", name:"liste_espaces")]
    public function liste(EntityManagerInterface $entityManager) {
        $lesEspaces = $entityManager->getRepository(Espace::class)->findAll();
        $this->log($entityManager, 'Read');

        return $this->render('espace/liste.html.twig', [
                    'lesEspaces' => $lesEspaces,
        ]);
    }

    #[Route("/espace/upd/{id}", name:"upd_espace")]
    public function upd(EntityManagerInterface $entityManager, $id, Request $request) {
        $unEspace = $entityManager->getRepository(Espace::class)->find($id);
        $form = $this->createForm(EspaceType::class, $unEspace);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $unEspace = $form->getData();
            $entityManager->persist($unEspace);
            $entityManager->flush();
            $this->log($entityManager, 'Update', 'Espace n°' . $id . ' modifié');
        }
        return $this->render('espace/upd.html.twig', [
                    'form' => $form->createView(),
        ]);
    }

    #[Route("/espace/del/{id}", name:"del_espace")]
    public function delEspace(EntityManagerInterface $entityManager, $id) {
        $unEspace = $entityManager->getRepository(Espace::class)->find($id);
        $entityManager->remove($unEspace);
        $entityManager->flush();
        $this->log($entityManager, 'Delete', 'Espace n°' . $id . ' supprimé');

        return $this->redirectToRoute('liste_espaces');
    }
}
