<?php
namespace App\Models;

use PDO;

class Produits {

public function __construct(private PDO $db) {}

public function tous_les_produits(): array
    {
        return $this->db->query('SELECT * FROM produit;')->fetchAll();
    }

public function produits_par_categorie($idCategorie): array
{
    $requete = $this->db->prepare(
        'SELECT * FROM produit WHERE categorie_id = ?'
    );

    $requete->execute([$idCategorie]);

    return $requete->fetchAll();
}

public function derniers_produits($idCategorie, $limite): array
{
    $requete = $this->db->prepare(
        'SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?'
    );

    $requete->execute([$idCategorie, $limite]);

    return $requete->fetchAll();
}

public function fiche_produits(int $id): ?array
{
    $requete = $this->db->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p
         JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $requete->execute([$id]);

    return $requete->fetch() ?: null;
}

public function produits_similaires(int $id, int $categorieId, int $limite): array
{
    $requete = $this->db->prepare(
        'SELECT * FROM produit
         WHERE id != :id
         ORDER BY (categorie_id = :cat) DESC, id DESC
         LIMIT :limite'
    );

    $requete->bindValue(':id', $id, PDO::PARAM_INT);
    $requete->bindValue(':cat', $categorieId, PDO::PARAM_INT);
    $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
    $requete->execute();

    return $requete->fetchAll();
}
}