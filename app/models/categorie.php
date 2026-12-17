<?php
namespace App\Models;

use PDO;

class Categorie {

public function __construct(private PDO $db) {}

public function findAllCategorie(): array
    {
        return $this->db->query('SELECT * FROM categorie;')->fetchAll();
    }

}