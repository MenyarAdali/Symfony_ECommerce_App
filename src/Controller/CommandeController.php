<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Entity\Livre;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/commande')]
class CommandeController extends AbstractController
{
    /**
     * Afficher le récapitulatif avant validation
     */
    #[Route('/recapitulatif', name: 'app_commande_recapitulatif')]
    #[IsGranted('ROLE_USER')]
    public function recapitulatif(
        SessionInterface $session,
        EntityManagerInterface $em
    ): Response {
        $panier = $session->get('panier', []);
        
        if (empty($panier)) {
            $this->addFlash('error', 'Votre panier est vide');
            return $this->redirectToRoute('app_panier');
        }

        // Récupérer les détails des livres
        $panierDetails = [];
        $montantTotal = 0;

        foreach ($panier as $livreId => $quantite) {
            $livre = $em->getRepository(Livre::class)->find($livreId);
            
            if ($livre) {
                $sousTotal = $livre->getPrix() * $quantite;
                $panierDetails[] = [
                    'livre' => $livre,
                    'quantite' => $quantite,
                    'sousTotal' => $sousTotal
                ];
                $montantTotal += $sousTotal;
            }
        }

        return $this->render('commande/recapitulatif.html.twig', [
            'panierDetails' => $panierDetails,
            'montantTotal' => $montantTotal,
        ]);
    }

    /**
     * Valider la commande et l'enregistrer en base de données
     */
    #[Route('/valider', name: 'app_commande_valider', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function valider(
        EntityManagerInterface $em,
        SessionInterface $session
    ): Response {
        $user = $this->getUser();
        
        // Récupérer le panier de la session
        $panier = $session->get('panier', []);
        
        if (empty($panier)) {
            $this->addFlash('error', 'Votre panier est vide');
            return $this->redirectToRoute('app_panier');
        }

        // Créer la commande
        $commande = new Commande();
        $commande->setUser($user);
        $commande->setDateCommande(new \DateTimeImmutable());
        $commande->setStatut('En attente');
        
        $montantTotal = 0;

        // Créer les lignes de commande
        foreach ($panier as $livreId => $quantite) {
            $livre = $em->getRepository(Livre::class)->find($livreId);
            
            if ($livre) {
                $ligneCommande = new LigneCommande();
                $ligneCommande->setCommande($commande);
                $ligneCommande->setLivre($livre);
                $ligneCommande->setQuantite($quantite);
                $ligneCommande->setPrixUnitaire($livre->getPrix());
                
                // Calculer le sous-total
                $sousTotal = $livre->getPrix() * $quantite;
                $ligneCommande->setSousTotal($sousTotal);
                
                $montantTotal += $sousTotal;
                
                $em->persist($ligneCommande);
            }
        }
        
        $commande->setMontantTotal($montantTotal);
        $em->persist($commande);
        $em->flush();

        // Vider le panier de la session
        $session->remove('panier');

        $this->addFlash('success', '✅ Votre commande a été validée avec succès ! Numéro de commande: #' . $commande->getId());
        
        return $this->redirectToRoute('app_acceuil');
    }

    /**
     * Page de confirmation après validation de commande
     */
    #[Route('/confirmation/{id}', name: 'app_commande_confirmation')]
    #[IsGranted('ROLE_USER')]
    public function confirmation(
        Commande $commande
    ): Response {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->getUser() !== $this->getUser()) {
            $this->addFlash('error', 'Vous n\'avez pas accès à cette commande');
            return $this->redirectToRoute('app_acceuil');
        }

        return $this->render('commande/confirmation.html.twig', [
            'commande' => $commande,
        ]);
    }

    /**
     * Liste de toutes les commandes de l'utilisateur connecté
     */
    #[Route('/mes-commandes', name: 'app_mes_commandes')]
    #[IsGranted('ROLE_USER')]
    public function mesCommandes(
        CommandeRepository $commandeRepository
    ): Response {
        $commandes = $commandeRepository->findBy(
            ['user' => $this->getUser()],
            ['dateCommande' => 'DESC']
        );

        return $this->render('commande/mes_commandes.html.twig', [
            'commandes' => $commandes,
        ]);
    }

    /**
     * Détails d'une commande spécifique
     */
    #[Route('/details/{id}', name: 'app_commande_details')]
    #[IsGranted('ROLE_USER')]
    public function details(
        Commande $commande
    ): Response {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->getUser() !== $this->getUser()) {
            $this->addFlash('error', 'Vous n\'avez pas accès à cette commande');
            return $this->redirectToRoute('app_mes_commandes');
        }

        return $this->render('commande/details.html.twig', [
            'commande' => $commande,
        ]);
    }

    /**
     * Annuler une commande (si statut = "En attente")
     */
    #[Route('/annuler/{id}', name: 'app_commande_annuler', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function annuler(
        Commande $commande,
        EntityManagerInterface $em
    ): Response {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->getUser() !== $this->getUser()) {
            $this->addFlash('error', 'Vous n\'avez pas accès à cette commande');
            return $this->redirectToRoute('app_mes_commandes');
        }

        // Vérifier que la commande peut être annulée
        if ($commande->getStatut() !== 'En attente') {
            $this->addFlash('error', 'Cette commande ne peut plus être annulée');
            return $this->redirectToRoute('app_commande_details', ['id' => $commande->getId()]);
        }

        $commande->setStatut('Annulée');
        $em->flush();

        $this->addFlash('success', 'La commande #' . $commande->getId() . ' a été annulée');
        
        return $this->redirectToRoute('app_mes_commandes');
    }
}