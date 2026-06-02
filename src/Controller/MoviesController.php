<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Form\MovieType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MoviesController extends AbstractController
{
    #[Route('/movies', name: 'app_movies')]
    public function index(MovieRepository $movieRepository): Response
    {
        $movies = $movieRepository->findAll();
        return $this->render('movies/liste.html.twig', [
            'controller_name' => 'MoviesController',
            'movies' => $movies,
        ]);
    }

    #[Route('/movies/nouveau', name: 'app_movies_nouveau')]
        public function nouveau(Request $request, EntityManagerInterface $em): Response
        {
            $movie = new Movie();
            $form = $this->createForm(MovieType::class, $movie);

            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $em->persist($movie);
                $em->flush();
                return $this->redirectToRoute('app_movies');
            }

            return $this->render('movies/nouveau.html.twig', [
                'controller_name' => 'MoviesController',
                'form' => $form->createView(),
            ]);
        }

    #[Route('/movies/{id}', name: 'app_detail_movies')]
    public function show(int $id, MovieRepository $movieRepository): Response
    {
        $movie = $movieRepository->find($id);

        if (!$movie) {
            throw $this->createNotFoundException('Le film n\'existe pas');
        }

        return $this->render('movies/detail.html.twig', [
            'movie' => $movie,
        ]);
    }
    
}
