<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    private static array $books = [];

    // ====== HOME ======
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->render('home/index.html.twig', [
            'books' => self::$books
        ]);
    }

    // ====== AUTH (DEMO) ======
    #[Route('/register', name: 'app_register')]
    public function register(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $this->addFlash('success', "Compte créé (démo) : $email");

            return $this->redirectToRoute('app_home');
        }

        return $this->render('registration/register.html.twig');
    }

    #[Route('/login', name: 'app_login')]
    public function login(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $this->addFlash('success', "Connecté (démo) : $email");

            return $this->redirectToRoute('app_home');
        }

        return $this->render('security/login.html.twig');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): Response
    {
        return $this->redirectToRoute('app_home');
    }

    // ====== BOOK (FAKE CRUD) ======
    #[Route('/book/create', name: 'book_create')]
    public function bookCreate(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $title  = $request->request->get('title');
            $author = $request->request->get('author');

            self::$books[] = [
                'title' => $title,
                'author' => $author
            ];

            $this->addFlash('success', "Livre créé : $title");

            return $this->redirectToRoute('app_home');
        }

        return $this->render('book/create.html.twig');
    }

    #[Route('/book/{index}/delete', name: 'book_delete')]
    public function bookDelete(int $index): Response
    {
        if (isset(self::$books[$index])) {
            $title = self::$books[$index]['title'];
            array_splice(self::$books, $index, 1);

            $this->addFlash('success', "Livre supprimé : $title");
        }

        return $this->redirectToRoute('app_home');
    }

    // ====== PAGES LEGALES ======
    #[Route('/legal', name: 'legal')]
    public function legal(): Response
    {
        return $this->render('pages/legal.html.twig');
    }

    #[Route('/cgu', name: 'cgu')]
    public function cgu(): Response
    {
        return $this->render('pages/cgu.html.twig');
    }

    #[Route('/cgv', name: 'cgv')]
    public function cgv(): Response
    {
        return $this->render('pages/cgv.html.twig');
    }

    #[Route('/privacy', name: 'privacy')]
    public function privacy(): Response
    {
        return $this->render('pages/privacy.html.twig');
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('pages/about.html.twig');
    }
}
