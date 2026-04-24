<?php

class ProduitRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DatabaseConnection::getInstance();
    }

    public function ajouter(Produit $produit): int
    {
        $stmt = $this->pdo->prepare(ProduitQueries::INSERT);
        $stmt->execute([
            ':nom'   => $produit->nom,
            ':prix'  => $produit->prix,
            ':stock' => $produit->stock,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function modifier(Produit $produit)
    {
        $stmt = $this->pdo->prepare(ProduitQueries::UPDATE);
        $stmt->execute([
            ':id'    => $produit->id,
            ':nom'   => $produit->nom,
            ':prix'  => $produit->prix,
            ':stock' => $produit->stock,
        ]);
    }

    public function supprimer(int $id)
    {
        $stmt = $this->pdo->prepare(ProduitQueries::DELETE);
        $stmt->execute([':id' => $id]);
    }

    public function trouverTous(): array
    {
        return $this->pdo->query(ProduitQueries::SELECT_ALL)->fetchAll();
    }
}
