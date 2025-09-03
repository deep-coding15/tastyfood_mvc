<?php

namespace App\Models\Repositories;

//session_start();

require dirname(__DIR__, 3) . '/vendor/autoload.php';

use App\Models\Base\SQL;
use App\Models\Classes\Commande;
use Exception;
use InvalidArgumentException;

class CommandeModele extends SQL
{
  private static array $TYPE_AUTORISES = ['en_attente', 'en_cours', 'payee', 'livree', 'annulee'];

  public function __construct()
  {
    parent::__construct('commandes', 'id');
  }

  public function addCommandeToDB(Commande $commande): int | bool
  {
    $sql = "INSERT INTO commandes (id_client, prix_unitaire, statut, date_commande) 
                VALUES (:id_client, :prix_unitaire, :statut, :date_commande)";

    $stmt = $this->getPdo()->prepare($sql);
    //var_dump($commande);
    $stmt->execute([
      'id_client' => $commande->getIdClient(),
      'prix_unitaire' => $commande->getPrixUnitaire(),
      'statut' => $commande->getStatut(),
      'date_commande' => $commande->getDateCommande()->format('Y-m-d H:i:s')
    ]);
    if (!$stmt) {
      throw new Exception("La commande n'a pas  pu être ajouté dans la base de données.");
    }
    if ($stmt && $stmt->rowCount() > 0)
      $lastInsertId = $this->getPdo()->lastInsertId();
    return $lastInsertId ?? false;
  }

  public function addCommandeWithDetails(int $idCommande, array $details): bool
  {
    $id_commande = ($this->getOne($idCommande));
    //var_dump($id_commande);
    foreach ($details as $detail) {
      // Validation : un produit doit être soit un plat, soit un menu
      $isPlat = !empty($detail['id_plat']);
      $isMenu = !empty($detail['id_menu']);

      //echo 'id_plat: ';
      //var_dump($detail['id_plat']);

      if ($isPlat && $isMenu) {
        throw new Exception("Un produit ne peut pas être à la fois un plat et un menu.");
      }
      if (!$isPlat && !$isMenu) {
        throw new Exception("Un produit doit être soit un plat, soit un menu.");
      }
    }

    $this->getPdo()->beginTransaction();

    try {
      // 1. Insérer la commande
      //$id_commande = $this->addCommandeToDB($commande);
      // Récupérer l'id généré
      //$idCommande = $this->database->getConnection()->lastInsertId();

      // 2. Insérer les détails
      $sqlDetails = "INSERT INTO commande_details (id_commande, description, id_plat, id_menu, quantite, prix_unitaire) 
                           VALUES (:id_commande, :description, :id_plat, :id_menu, :quantite, :prix_unitaire)";
      $stmtDetails = $this->getPdo()->prepare($sqlDetails);

      foreach ($details as $detail) {
        $isPlat = !empty($detail['id_plat']);
        $isMenu = !empty($detail['id_menu']);

        $stmtDetails->execute([
          ':id_commande' => $idCommande,
          ':description' => $detail['description'] ?? '',
          ':id_plat' => $isPlat ? $detail['id_plat'] : null,
          ':id_menu' => $isMenu ? $detail['id_menu'] : null,
          ':quantite' => $detail['quantite'],
          ':prix_unitaire' => $detail['prix_unitaire'],
        ]);
      }

      $this->getPdo()->commit();
      return $idCommande;
    } catch (Exception $e) {
      $this->getPdo()->rollBack();
      throw $e;
    }
  }

    /**
   * The function `getCommandes` retrieves all records from the `commandes` table in a database using
   * PDO and returns them as an associative array.
   * The commands can be 'livree', 'en_attente', 'en_cous',  'payee', 'annulee'
   * @return array An array of associative arrays representing the rows fetched from the "commandes" table
   * in the database. Each associative array represents a single row with column names as keys and
   * corresponding values.
   */
  public function getCommandes()
  {
    $sql = 'SELECT * FROM commandes';
    $statement =  $this->getPdo()->query($sql);
    return $statement->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function getCommandeSuccessful()
  {
    $sql = "SELECT * FROM commandes c
        LEFT JOIN commande_details cd ON c.id_commande = cd.id_commande
        WHERE (statut = 'livree' or statut = 'payee') AND id_menu is not null";
    $statement =  $this->getPdo()->query($sql);
    return $statement->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function updateStatutCommande(int $id_commande, string $statut)
  {
    $sql = "UPDATE commandes SET statut = :statut WHERE id_commande = :id_commande";
    $statement = $this->getPdo()->prepare($sql);
    $statement->execute( [
      ':statut' => $statut,
      ':id_commande' => $id_commande,
    ]);
    // Retourne true si au moins 1 ligne a été modifiée
    return $statement->rowCount() > 0;
  }
  public function getCommandeByStatutType(string $type = 'en_cours'): array
  {
    if (!in_array($type, self::$TYPE_AUTORISES, true)) {
      throw new InvalidArgumentException("Statut de commande invalide : $type");
    }

    $sql = "SELECT * FROM commandes WHERE statut = ? ORDER BY created_at DESC";
    $statement = $this->getPdo()->prepare($sql);
    $statement->execute( [$type]);
    return $statement->fetchAll(\PDO::FETCH_ASSOC);
  }
  public function getCommandesByStatutAndUser(int $id_utilisateur, string $statut = 'en_cours'): array
  {
    // Statuts autorisés
    $statutsAutorises = ['en_cours', 'payee', 'annulee'];
    if (!in_array($statut, self::$TYPE_AUTORISES, true)) {
      throw new InvalidArgumentException("Statut de commande invalide : $statut");
    }

    $sql = "SELECT * FROM commandes 
      WHERE statut = ? AND id_utilisateur = ? 
      ORDER BY created_at DESC";

    $statement = $this->getPdo()->prepare($sql);
    $statement->execute( [$statut, $id_utilisateur]);
    return $statement->fetchAll(\PDO::FETCH_ASSOC);
  }
  public function getCommandesMenusSommeTotal()
  {
    $sql = "SELECT cd.quantite, cd.prix_unitaire
      FROM commande_details cd
      JOIN commandes c ON cd.id_commande = c.id_commande
      WHERE c.statut = 'livree' AND cd.id_menu is not null;
    ";

    $statement = $this->getPdo()->prepare($sql);
    $results = $statement->fetchAll(\PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($results as $result) {
      $total += $result['quantite'] * $result['prix_unitaire'];
    }
    return $total;
  }

  public function getCommandesSommeTotalById(int $id_commande)
  {
    $sql = "SELECT cd.quantite, cd.prix_unitaire
      FROM commande_details cd
      JOIN commandes c ON cd.id_commande = c.id_commande
      WHERE c.statut = 'livree'
      AND c.id_commande = :id_commande;
    ";

    $statement = $this->getPdo()->prepare($sql);
    $statement->execute( [':id_commande' => $id_commande]);
    $results = $statement->fetchAll(\PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($results as $result) {
      $total += $result['quantite'] * $result['prix_unitaire'];
    }
    return $total;
  }

}
