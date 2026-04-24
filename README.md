# Gestion de Produits

## Fonctionnalités

- Ajouter un produit
- Modifier un produit
- Supprimer un produit
- Validation des données (prix ≥ 0, stock ≥ 0, nom > 3 caractères)

## Structure du projet

```
main.php
src/
  Application/
    CommandInvoker.php
    Commands/
      AjouterProduitCommand.php
      ModifierProduitCommand.php
      SupprimerProduitCommand.php
      CommandInterface.php
    Validation/
      AbstractValidationHandler.php
      PrixPositifHandler.php
      StockPositifHandler.php
      NomLongueurHandler.php
      ValidationChainFactory.php
      ValidationHandlers.php
  Domain/
    Produit.php
    ProduitRepositoryInterface.php
  Infrastructure/
    Database/
      DatabaseConnection.php
      env_loader.php
    Queries/
      ProduitQueries.php
    Repository/
      ProduitRepository.php
.env
```

## Installation

1. **Cloner le dépôt**
2. **Créer la base de données**
   ```sql
   CREATE DATABASE gestion_produits;
   USE gestion_produits;
   CREATE TABLE produits (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nom VARCHAR(255) NOT NULL,
     prix DECIMAL(10,2) NOT NULL,
     stock INT NOT NULL
   );
   ```
3. **Configurer le fichier `.env`**
   Exemple :
   ```env
   DB_HOST=127.0.0.1
   DB_NAME=gestion_produits
   DB_USER=root
   DB_PASS=motdepasse
   ```
4. **Lancer le projet**
   ```bash
   php main.php
   ```

## Patterns utilisés

- **Command** : chaque action (ajout, modif, suppression) est une commande dédiée.
- **Chain of Responsibility** : chaque validation est un maillon de la chaîne.
