<?php

class StockPositifHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if ($produit->stock < 0) {
            throw new InvalidArgumentException("Le stock ne peut pas être inférieur à 0.");
        }
    }
}
