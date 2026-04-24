
<?php
require_once __DIR__ . '/../../Domain/Produit.php';
require_once __DIR__ . '/AbstractValidationHandler.php';

class PrixPositifHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if ($produit->prix < 0) {
            throw new InvalidArgumentException("Le prix ne peut pas être inférieur à 0.");
        }
    }
}

class StockPositifHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if ($produit->stock < 0) {
            throw new InvalidArgumentException("Le stock ne peut pas être inférieur à 0.");
        }
    }
}

class NomLongueurHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if (strlen(trim($produit->nom)) <= 3) {
            throw new InvalidArgumentException("Le nom doit contenir plus de 3 caractères.");
        }
    }
}
