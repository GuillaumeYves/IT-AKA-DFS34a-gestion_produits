<?php

abstract class AbstractValidationHandler
{
    private ?AbstractValidationHandler $suivant = null;

    public function setSuivant(AbstractValidationHandler $handler): AbstractValidationHandler
    {
        $this->suivant = $handler;
        return $handler;
    }

    public function valider(Produit $produit): void
    {
        $this->verifier($produit);
        if ($this->suivant !== null) {
            $this->suivant->valider($produit);
        }
    }

    abstract protected function verifier(Produit $produit): void;
}
