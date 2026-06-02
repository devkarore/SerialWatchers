<?php

namespace App\Controller;

use App\Entity\Director;
use App\Form\DirectorType;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\DirectorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DirectorController extends AbstractController
{
    #[Route('/directors', name: 'app_director')]
    public function index(DirectorRepository $directorRepository): Response
    {
        $directors = $directorRepository->findAll();
        return $this->render('director/liste.html.twig', [
            'controller_name' => 'DirectorController',
            'directors' => $directors,
        ]);
    }

    #[Route('/director/nouveau', name: 'app_director_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em): Response
    {
        $director = new Director(); 
        $form = $this->createForm(DirectorType::class, $director);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($director);
            $em->flush();

            return $this->redirectToRoute('app_director');
        }

        
        return $this->render('director/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/directors/{id}', name: 'app_detail_director')]
    public function show(int $id, DirectorRepository $directorRepository): Response
    {
        $director = $directorRepository->find($id);

        if(!$director){
            throw $this->createNotFoundException('Le directeur n\'existe pas');
        }

        return $this->render('director/detail.html.twig', [
            'director' => $director,
        ]);
    }

    
}
