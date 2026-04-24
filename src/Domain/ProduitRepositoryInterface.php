
<?php
require_once __DIR__ . '/Produit.php';

interface ProduitRepositoryInterface
{
    public function ajouter(Produit $produit): int;
    public function modifier(Produit $produit): void;
    public function supprimer(int $id): void;
    public function trouverTous(): array;
}
