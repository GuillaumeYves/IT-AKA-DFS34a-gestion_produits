<?php

require_once __DIR__ . '/src/Domain/Produit.php';

require_once __DIR__ . '/src/Infrastructure/Database/DatabaseConnection.php';
require_once __DIR__ . '/src/Infrastructure/Queries/ProduitQueries.php';
require_once __DIR__ . '/src/Infrastructure/Repository/ProduitRepository.php';

require_once __DIR__ . '/src/Application/Commands/CommandInterface.php';
require_once __DIR__ . '/src/Application/Commands/AjouterProduitCommand.php';
require_once __DIR__ . '/src/Application/Commands/ModifierProduitCommand.php';
require_once __DIR__ . '/src/Application/Commands/SupprimerProduitCommand.php';

require_once __DIR__ . '/src/Application/Validation/AbstractValidationHandler.php';
require_once __DIR__ . '/src/Application/Validation/PrixPositifHandler.php';
require_once __DIR__ . '/src/Application/Validation/StockPositifHandler.php';
require_once __DIR__ . '/src/Application/Validation/NomLongueurHandler.php';

require_once __DIR__ . '/src/Application/CommandInvoker.php';

$repository = new ProduitRepository();
$invoker    = new CommandInvoker();

echo "--- Ajout de produits ---\n";

$p1  = new Produit(null, 'Clavier mecanique', 89.99, 50);
$id1 = $invoker->validerEtExecuter($p1, new AjouterProduitCommand($repository, $p1));
echo "Produit ajoute : ID #$id1\n";

$p2  = new Produit(null, 'Souris sans fil', 34.50, 120);
$id2 = $invoker->validerEtExecuter($p2, new AjouterProduitCommand($repository, $p2));
echo "Produit ajoute : ID #$id2\n";

$p3  = new Produit(null, 'Ecran 27 pouces', 349.00, 15);
$id3 = $invoker->validerEtExecuter($p3, new AjouterProduitCommand($repository, $p3));
echo "Produit ajoute : ID #$id3\n";

echo "\n--- Modification du produit #$id1 ---\n";

$pMod = new Produit($id1, 'Clavier mecanique RGB', 99.99, 45);
$invoker->validerEtExecuter($pMod, new ModifierProduitCommand($repository, $pMod));
echo "Produit #$id1 modifie\n";

echo "\n--- Suppression du produit #$id2 ---\n";

$invoker->executer(new SupprimerProduitCommand($repository, $id2));
echo "Produit #$id2 supprime\n";

echo "\n--- Tentatives invalides ---\n";

$invalides = [
    ['label' => 'Prix negatif',   'produit' => new Produit(null, 'Produit A', -5.00, 10)],
    ['label' => 'Stock negatif',  'produit' => new Produit(null, 'Produit B', 20.00, -3)],
    ['label' => 'Nom trop court', 'produit' => new Produit(null, 'AB', 15.00, 5)],
];

foreach ($invalides as $cas) {
    try {
        $invoker->validerEtExecuter($cas['produit'], new AjouterProduitCommand($repository, $cas['produit']));
    } catch (InvalidArgumentException $e) {
        echo "[{$cas['label']}] " . $e->getMessage() . "\n";
    }
}

echo "\n--- Liste des produits ---\n";

foreach ($repository->trouverTous() as $row) {
    echo "ID: {$row['id']} | Nom: {$row['nom']} | Prix: {$row['prix']} | Stock: {$row['stock']}\n";
}
