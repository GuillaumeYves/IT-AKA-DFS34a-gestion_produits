<?php

class NomLongueurHandler extends AbstractValidationHandler
{
    protected function verifier(Produit $produit): void
    {
        if (strlen(trim($produit->nom)) <= 3) {
            throw new InvalidArgumentException("Le nom doit contenir plus de 3 caractères.");
        }
    }
}
