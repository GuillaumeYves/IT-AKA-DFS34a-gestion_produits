<?php

class CommandInvoker
{
    private AbstractValidationHandler $chain;

    public function __construct()
    {
        $prix  = new PrixPositifHandler();
        $stock = new StockPositifHandler();
        $nom   = new NomLongueurHandler();

        $prix->setSuivant($stock)->setSuivant($nom);

        $this->chain = $prix;
    }

    public function validerEtExecuter(Produit $produit, CommandInterface $command)
    {
        $this->chain->valider($produit);
        return $command->execute();
    }

    public function executer(CommandInterface $command)
    {
        return $command->execute();
    }
}
