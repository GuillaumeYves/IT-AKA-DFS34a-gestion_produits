<?php

class SupprimerProduitCommand implements CommandInterface
{
    public function __construct(
        private ProduitRepository $repository,
        private int $id,
    ) {}

    public function execute()
    {
        $this->repository->supprimer($this->id);
    }
}
