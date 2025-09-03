<?php
namespace App\Services;

interface IPayment
{
    /**
     * Crée une session de paiement
     *
     * @param array $items Tableau de produits (nom, prix, quantité)
     * @param string $successUrl URL de redirection après succès
     * @param string $cancelUrl URL de redirection après annulation
     * @return string URL vers la page de paiement
     */
    
    public function creerSession(array $metadata, array $items, string $successUrl, string $cancelUrl): string;
}
