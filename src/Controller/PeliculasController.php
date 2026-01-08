<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\PeliculasRepository;
class PeliculasController extends AbstractController
{
    #[Route('/', name: 'peliculas')]
    public function index(PeliculasRepository $peliculasRepository): Response
    {
        $peliculas = $peliculasRepository->findAll();
        return $this->render('pelicula/index.html.twig', [
            'peliculas' => $peliculas,
        ]);
    }

    #[Route('/pelicula{id}', name: 'pelicula_detalle')]
    public function detalle(PeliculasRepository $peliculasRepository, int $id): Response
    {
        $pelicula = $peliculasRepository->find($id);
        if (!$pelicula) {
            throw $this->createNotFoundException('La película no existe');
        }
        return $this->render('pelicula/detalle.html.twig', [
            'pelicula' => $pelicula,
        ]);
    }
}