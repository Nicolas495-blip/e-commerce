<?php
    function fiche_produit($id) {
        $st = Flight::db()->prepare(
            'SELECT p.*, c.nom AS categorie_nom
             FROM produit p
             JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;   // fetch() renvoie false si rien
    }