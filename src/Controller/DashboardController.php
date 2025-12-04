<?php

namespace App\Controller;

use App\Entity\Auteur;
use App\Entity\Livre;
use App\Entity\Editeur;
use App\Entity\Categorie;
use App\Entity\User;
use App\Controller\LivreCrudController;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function index(): Response
    {
        // Récupérer les statistiques
        $livresCount = $this->entityManager->getRepository(Livre::class)->count([]);
        $auteursCount = $this->entityManager->getRepository(Auteur::class)->count([]);
        $editeursCount = $this->entityManager->getRepository(Editeur::class)->count([]);
        $categoriesCount = $this->entityManager->getRepository(Categorie::class)->count([]);
        $usersCount = $this->entityManager->getRepository(User::class)->count([]);
        
        // Récupérer les 5 derniers livres
        $recentLivres = $this->entityManager->getRepository(Livre::class)
            ->createQueryBuilder('l')
            ->orderBy('l.id', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        return $this->render('admin/dashboard.html.twig', [
            'livres_count' => $livresCount,
            'auteurs_count' => $auteursCount,
            'editeurs_count' => $editeursCount,
            'categories_count' => $categoriesCount,
            'users_count' => $usersCount,
            'recent_livres' => $recentLivres,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Bibliothèque');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        
        // Section for book management
        yield MenuItem::section('Gestion des Livres');
        yield MenuItem::linkToCrud('Livres', 'fas fa-book', Livre::class);
        yield MenuItem::linkToCrud('Auteurs', 'fas fa-user-pen', Auteur::class);
        yield MenuItem::linkToCrud('Éditeurs', 'fas fa-building', Editeur::class);
        yield MenuItem::linkToCrud('Catégories', 'fas fa-tags', Categorie::class);
        
        // Section for user management
        yield MenuItem::section('Administration');
        yield MenuItem::linkToCrud('Utilisateurs', 'fas fa-users', User::class);
    }
}