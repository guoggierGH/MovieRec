<?php
    namespace App\Controller;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Annotation\Route;
    use App\Repository\UsuarioRepository;
    class UsuarioController extends AbstractController
    {
        #[Route('/usuarios', name: 'usuarios')]
        public function index(UsuarioRepository $usuarioRepository): Response
        {
            $usuarios = $usuarioRepository->findAll();
            return $this->render('usuario/index.html.twig', [
                'usuarios' => $usuarios,
            ]);
        }
    }

    public function createUsuario(EntityManagerInterface $entityManager): Response
    {
        $usuario = new Usuario();
        $usuario->setCorreo('Usuario@gmail.com');
        $usuario->setContraseña('123');
        $usuario->setNombre('Juan');
        $usuario->setApellido('Perez');
        $usuario->setFechaNacimiento('01/01/2000');

        $entityManager->persist($usuario);
        $entityManager->flush();
        return new Response('Usuario creado con ID ' . $usuario->getId());
    }