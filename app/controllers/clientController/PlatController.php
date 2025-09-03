<?php
namespace App\Controllers\ClientController;

use App\Models\Repositories\CommandeModele;
if(session_status() === PHP_SESSION_NONE)
  session_start();

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';
//echo dirname(__DIR__, 3) . '/vendor/autoload.php';

use DateTime;
use Stripe\Stripe;

use App\controllers\base\WebController;
use App\Models\Classes\Commande;
use App\Models\Classes\Plat;
use App\Models\Repositories\PlatModele;
use App\Services\StripePayment;
use App\utils\Template;
use Stripe\StripeClient;

class PlatController extends WebController
{
  private PlatModele $platModele;
  private CommandeModele $commandeModele;
  private StripePayment $stripePayment;
  function __construct()
  {
    $this->platModele = new PlatModele();
    $this->commandeModele = new CommandeModele();
    $this->stripePayment = new StripePayment();
  }
  function liste($page = 0, $type = 6)
  {
    // Récupère les clients en base.
    $lesPlats = $this->platModele->liste(10, $page, $type);

    return Template::render(
      "views/client/plat/liste_plat.php",
      array(
        "page" => $page, 
        "types" => $type,
        "plats" => $lesPlats
        )
    );
  }
  function accueil(string $page = 'default'){
    $types = [
        'accompagnement' => 'Accompagnements',
        'dessert'        => 'Desserts',
        'entree'         => 'Entrees',
        'resistance'     => 'Plat de resistance',
        'boisson'        => 'Boissons',
    ];

    $type = $types[$page] ?? null;
    $plats = $type 
        ? $this->platModele->getPlatsByTypeName($type)
        : $this->platModele->getPlats();
        //var_dump($plats);
    return Template::render(
        "/views/client/plat/liste_plat.php",
        [
            "type" => $type,
            "plats" => $plats
        ]
    );
  }

  public function platCommander(int $platId)
  {    
    if (!isset($_SESSION['user'])) {
        // Redirige ou affiche une erreur
        return Template::render("views/error.php", ["message" => "Utilisateur non connecté"]);
    }
    $plat = $this->platModele->getOne($platId);
    //$stripe = new StripePayment();
    //var_dump($_SESSION);

    //$urlSession = $stripe->paiementPlat($_SESSION['user']['id'], []);
    return Template::render(
      /* $urlSession */
      filepath: "views/client/plat/platcommande.php",
      variables: array(
        "id" => $_SESSION["user"]["id"],
        "plat" => $plat,
      )
    );
  }
  public function platCommande(int $platId){
    if (!isset($_SESSION['user'])) {
        // Redirige ou affiche une erreur
        return Template::render("views/error.php", ["message" => "Utilisateur non connecté"]);
    }    
    $plat = $this->platModele->getOne($platId);

    $commande = new Commande($_SESSION['client']['id'], null, $plat->prix);
    $id = $this->commandeModele->addCommandeToDB($commande);
    //$stripe = new StripePayment();
    $quantity = $_POST['quantity'] ?? 1;
    $urlSession = $this->stripePayment->paiementPlat($_SESSION['client']['id'], [
      'quantity' => $quantity,
      'prix' => $plat->prix * $quantity,
      'nom' => $plat->nom,
      'order_id' => $id,
      'item_id' => $platId,
    ]);
    //var_dump($urlSession);
    header("Location: " . $urlSession);
    exit;
    /* return Template::render(
      $urlSession
    ); */
  }

  public function confirmation(){
    return Template::render(
      "/views/client/result/confirmation.php"
    );
  }
  public function echec(){
    return Template::render(
      "/views/client/result/echec.php"
    );
  }
}