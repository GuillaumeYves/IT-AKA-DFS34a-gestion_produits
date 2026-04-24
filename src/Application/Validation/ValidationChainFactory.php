
<?php
require_once __DIR__ . '/AbstractValidationHandler.php';
require_once __DIR__ . '/PrixPositifHandler.php';
require_once __DIR__ . '/StockPositifHandler.php';
require_once __DIR__ . '/NomLongueurHandler.php';

class ValidationChainFactory
{
    public static function create(): AbstractValidationHandler
    {
        $prix  = new PrixPositifHandler();
        $stock = new StockPositifHandler();
        $nom   = new NomLongueurHandler();

        $prix->setSuivant($stock)->setSuivant($nom);

        return $prix;
    }
}
