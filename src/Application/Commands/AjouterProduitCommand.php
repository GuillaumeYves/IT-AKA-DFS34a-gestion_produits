<?php

class AjouterProduitCommand implements CommandInterface
{
    public function __construct(
        private ProduitRepository $repository,
        private Produit $produit,
    ) {}

    public function execute()
    {
        return $this->repository->ajouter($this->produit);
    }
}
