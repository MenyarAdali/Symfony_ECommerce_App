<?php
namespace App\Controller;

use App\Repository\EditeurRepository;
use App\Repository\CategorieRepository;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AcceuilController extends AbstractController
{
    #[Route('/', name: 'app_acceuil')]
    public function index(EditeurRepository $editeurRepository,
        CategorieRepository $categorieRepository,
        LivreRepository $livreRepository): Response
    {
        $editeurs = $editeurRepository->findAll();
        $categories = $categorieRepository->findAll();
        $livres = $livreRepository->findAll();
        return $this->render('acceuil/index.html.twig', [
            'editeurs' => $editeurs,
            'categories' => $categories,
            'livres' => $livres,
        ]);
    }
}
