<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Projet;
use App\Entity\Materiau;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use App\Form\ProjetType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Doctrine\ORM\EntityManagerInterface;


class ProjetController extends AbstractController {

     #[Route("/projet/new", name:"new_projet")]
    public function new(EntityManagerInterface $entityManager,Request $request) {

        $form = $this->createFormBuilder()
                ->add('nomP',
                        TextType::class,
                        ['required' => true]
                )
                ->add('schemaP',
                        TextType::class,
                        ['required' => true]
                )
                ->getForm();

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $unProjet = new Projet();
            $unProjet->setNomP($form->get("nomP")->getData());
            $unProjet->setSchemaP($form->get("schemaP")->getData());
            $entityManager->persist($unProjet);
            $entityManager->flush();
            return $this->redirectToRoute('detail_projet', array('id' => $unProjet->getId()));
        }
        return $this->render('projet/new.html.twig', [
                    'form' => $form->createView(),
        ]);
    }

     #[Route("/projet/detail/{id}", name:"detail_projet")]
    public function detail(EntityManagerInterface $entityManager,$id) {
        $unProjet = $entityManager->getRepository(Projet::class)->find($id);
        $unEspace = $unProjet->getUnEspace();
        $lesMateriaux = $unProjet->getLesMateriaux();

        return $this->render('projet/detail.html.twig', [
                    'unProjet' => $unProjet,
                    'unEspace' => $unEspace,
                    'lesMateriaux' => $lesMateriaux
        ]);
    }

    #[Route("/projet/liste", name:"liste_projets")]
    public function liste(EntityManagerInterface $entityManager,) {
        $lesProjets = $entityManager->getRepository(Projet::class)->findAll();

        return $this->render('projet/liste.html.twig', [
                    'lesProjets' => $lesProjets,
        ]);
    }

     #[Route("/projet_materiau/del/{idP}/{idM}", name:"del_projet_materiau")]
    public function delProjetMateriau(EntityManagerInterface $entityManager,$idP, $idM) {
        $leProjet = $entityManager->getRepository(Projet::class)->find($idP);
        $unMateriau = $entityManager->getRepository(Materiau::class)->find($idM);
        $leProjet->getLesMateriaux()->removeElement($unMateriau);
        $entityManager->flush();

        return $this->redirectToRoute('upd_projet', array('id' => $idP));
    }

     #[Route("/projet/upd/{id}", name:"upd_projet")]
    public function upd(EntityManagerInterface $entityManager,$id, Request $request) {
        $unProjet = $entityManager->getRepository(Projet::class)->find($id);

        $form = $this->createForm(ProjetType::class, $unProjet);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $unProjet = $form->getData();
            $entityManager->persist($unProjet);
            $entityManager->flush();
        }

        // ajouter des materiaux
        $lesMateriaux = $entityManager->getRepository(Materiau::class)->findAll();
        $choixMateriaux = array();
        $choixMateriaux["aucun"] = null;
        foreach ($lesMateriaux as $unMateriau) {
            $choixMateriaux[$unMateriau->getNomM()] = $unMateriau;
        }

        $formBuilder = $this->createFormBuilder()
                ->add('materiau', ChoiceType::class, [
            'choices' => $choixMateriaux
                ]
        );

        $form2 = $formBuilder->getForm();
        $form2->handleRequest($request);
        if ($form2->isSubmitted() && $form2->isValid()) {
            $unMateriau = $form2->getData()["materiau"];
            $unProjet->addMateriau($unMateriau);
            $entityManager->persist($unProjet);
            $entityManager->flush();
        }

        return $this->render('projet/upd.html.twig', [
                    'form' => $form->createView(),
                    'form2' => $form2->createView(),
                    'lesMateriaux' => $unProjet->getLesMateriaux(),
                    'unProjet' => $unProjet
        ]);
    }

     #[Route("/projet/del/{id}", name:"del_projet")]
    public function delProjet(EntityManagerInterface $entityManager,$id) {
        $leProjet = $entityManager->getRepository(Projet::class)->find($id);
        $entityManager->remove($leProjet);
        $entityManager->flush();

        return $this->redirectToRoute('liste_projets');
    }

}
