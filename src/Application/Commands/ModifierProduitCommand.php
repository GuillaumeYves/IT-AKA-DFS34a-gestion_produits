<?php

class ModifierProduitCommand implements CommandInterface
{
    public function __construct(
        private ProduitRepository $repository,
        private Produit $produit,
    ) {}

    public function execute()
    {
        $this->repository->modifier($this->produit);
    }
}
