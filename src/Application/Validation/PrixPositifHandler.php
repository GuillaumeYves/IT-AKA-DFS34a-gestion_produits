<?php

class PrixPositifHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if ($produit->prix < 0) {
            throw new InvalidArgumentException("Le prix ne peut pas être inférieur à 0.");
        }
    }
}
