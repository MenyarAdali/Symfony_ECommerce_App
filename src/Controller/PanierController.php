<?php

namespace App\Controller;

use App\Entity\Livre;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class PanierController extends AbstractController
{
    #[Route('/panier', name: 'app_panier')]
    public function index(SessionInterface $session, EntityManagerInterface $em): Response
    {
        // 1. Récupérer le panier depuis la session
        $panier = $session->get('panier', []); // [] = valeur par défaut si panier vide
        
        // 2. Transformer les IDs en objets Livre complets
        $panierWithData = [];
        $total = 0;
        
        foreach ($panier as $id => $quantity) {
            $livre = $em->getRepository(Livre::class)->find($id);
            if ($livre) {
                $panierWithData[] = [
                    'livre' => $livre,
                    'quantity' => $quantity,
                    'subtotal' => $livre->getPrix() * $quantity
                ];
                $total += $livre->getPrix() * $quantity;
            }
        }
        
        return $this->render('panier/index.html.twig', [
            'items' => $panierWithData,
            'total' => $total,
        ]);
    }

    #[Route('/panier/add/{id}', name: 'app_panier_add')]
    public function add(
        int $id,
        SessionInterface $session,
        EntityManagerInterface $em,
        Request $request
    ): Response {
        // 1. Vérifier que le livre existe
        $livre = $em->getRepository(Livre::class)->find($id);
        
        if (!$livre) {
            $this->addFlash('error', 'Livre introuvable');
            return $this->redirectToRoute('app_panier');
        }
        
        // 2. Récupérer le panier actuel de la session
        $panier = $session->get('panier', []);
        
        // 3. Ajouter le livre au panier (ou augmenter la quantité)
        if (isset($panier[$id])) {
            $panier[$id]++; // Augmenter la quantité
        } else {
            $panier[$id] = 1; // Ajouter le livre avec quantité = 1
        }
        
        // 4. Sauvegarder le panier dans la session
        $session->set('panier', $panier);
        
        // 5. Message de confirmation
        $this->addFlash('success', 'Livre ajouté au panier !');
        
        // 6. Rediriger vers la page précédente ou vers le panier
        $referer = $request->headers->get('referer');
        return $this->redirect($referer ?: $this->generateUrl('app_panier'));
    }

    #[Route('/panier/remove/{id}', name: 'app_panier_remove')]
    public function remove(int $id, SessionInterface $session): Response
    {
        // 1. Récupérer le panier
        $panier = $session->get('panier', []);
        
        // 2. Supprimer le livre du panier
        if (isset($panier[$id])) {
            unset($panier[$id]);
        }
        
        // 3. Sauvegarder
        $session->set('panier', $panier);
        
        $this->addFlash('success', 'Livre retiré du panier');
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/panier/update/{id}', name: 'app_panier_update')]
    public function update(
        int $id,
        Request $request,
        SessionInterface $session
    ): Response {
        // 1. Récupérer la nouvelle quantité depuis le formulaire
        $quantity = $request->request->get('quantity');
        
        // 2. Récupérer le panier
        $panier = $session->get('panier', []);
        
        // 3. Mettre à jour la quantité
        if (isset($panier[$id]) && $quantity > 0) {
            $panier[$id] = $quantity;
        } elseif ($quantity <= 0) {
            // Si quantité = 0, retirer du panier
            unset($panier[$id]);
        }
        
        // 4. Sauvegarder
        $session->set('panier', $panier);
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/panier/clear', name: 'app_panier_clear')]
    public function clear(SessionInterface $session): Response
    {
        // Vider complètement le panier
        $session->remove('panier');
        
        $this->addFlash('success', 'Panier vidé');
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/panier/valider', name: 'app_panier_valider')]
    public function valider(
        SessionInterface $session,
        EntityManagerInterface $em
    ): Response {
        // Récupérer le panier
        $panier = $session->get('panier', []);
        
        if (empty($panier)) {
            $this->addFlash('error', 'Votre panier est vide');
            return $this->redirectToRoute('app_panier');
        }
        
        // ICI : Logique pour créer une commande en base de données
        // Par exemple : créer une entité Commande avec les livres du panier
        
        // Une fois la commande validée, vider le panier
        $session->remove('panier');
        
        $this->addFlash('success', 'Commande validée avec succès !');
        
        return $this->redirectToRoute('app_acceuil');
    }
}