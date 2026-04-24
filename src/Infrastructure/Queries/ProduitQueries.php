<?php

class ProduitQueries
{
    public const INSERT     = 'INSERT INTO produits (nom, prix, stock) VALUES (:nom, :prix, :stock)';
    public const UPDATE     = 'UPDATE produits SET nom = :nom, prix = :prix, stock = :stock WHERE id = :id';
    public const DELETE     = 'DELETE FROM produits WHERE id = :id';
    public const SELECT_ALL = 'SELECT id, nom, prix, stock FROM produits ORDER BY id';
}
