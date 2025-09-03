<?php
namespace App\Services;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Config\ConstanteServer;
use Dotenv\Dotenv;
use Stripe\Checkout\Session;
use \Stripe\Stripe;

class StripePayment implements IPayment
{
  public function __construct()
  {
    $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2)); //va charger le fichier .env par defaut
    $dotenv->load();
    Stripe::setApiKey($_ENV['STRIPE_SECRET_API_KEY']);
    Stripe::setApiVersion('2024-09-30.acacia');
  }

  /**
   * The function `creerSession` creates a payment session with specified line items and redirects to
   * success or cancel URLs.
   * 
   * @param array items The `creerSession` function takes in three parameters:
   * @param string successUrl The `successUrl` parameter in the `creerSession` function is the URL
   * where the user will be redirected to after a successful payment transaction. This URL typically
   * indicates a successful completion of the payment process and may include a thank you message or
   * a confirmation page.
   * @param string cancelUrl The `cancelUrl` parameter in the `creerSession` function is a string
   * that represents the URL where the user will be redirected if they choose to cancel the payment
   * process. This URL is typically used to handle scenarios where the user decides not to proceed
   * with the payment and wants to cancel the transaction
   * 
   * @return string The function `creerSession` is returning a string which is the URL of the session
   * created for payment processing.
   */
   function creerSession(
    array $items,
    array $metadata,
    string $successUrl = "http://localhost/php/tastyfood_mvc/public/plat/commande/confirmation",
    string $cancelUrl = 'http://localhost/php/tastyfood_mvc/public/plat/commande/echec'
  ): string {


    //var_dump($line_items);
    $session = Session::create([
      //'payment_method_types' => ['card'],
      'mode' => 'payment',
      'line_items' => $items,
      'success_url' => $successUrl,
      'cancel_url' => $cancelUrl,
      'billing_address_collection' => 'required',
      'shipping_address_collection' => [
        'allowed_countries' => ["MA"]
      ],
      'metadata' => $metadata
    ]);
    return $session->url;
  }

  /**
   * Summary of paiementPlat
   * @param int $id_plat
   * @param array $infoMenu = [
   *  - 'order_id' : id de la commande
   *  - 'item_id'
   *  - 'quantity'
   *  - 'item_type'
   *  - 'user_id'
   *  - 'prix'
   *  - 'nom'
   * ]
   * @return 
   */
  public function paiementPlat(int $user_id, array $item)
  {
    //var_dump($item);
    $line_item = [
      'quantity' => $item['quantity'],
      'price_data' => [
        'currency' => 'mad',
        'unit_amount' => intval($item['prix'] * 100),
        'product_data' => [
          'name' => $item['nom']
        ]
      ]
    ];
    $metadata = [
      'order_id' => $item['order_id'],
      'item_id' => $item['item_id'],
      'quantity' => $item['quantity'],
      'item_type' => 'plat',
      'user_id' => $user_id,
      'prix_unitaire' => $item['prix'] * $item['quantity'],
    ];
    $urlSession = $this->creerSession([$line_item], $metadata);
    //todo: faire un webhook pour notifier le serveur du paiement
    /* $stripeWebhookHandler = new StripeWebhookHandler();
        $stripeWebhookHandler->handle(); */
    return $urlSession;
  }
  /**
   * Summary of paiementMenu
   * @param int $id_menu
   * @param array $items = [
   *  [
   *      - 'quantite'
   *      - 'prix'
   *      - 'nom"
   *  ],
   * [
   *      - 'quantite'
   *      - 'prix'
   *      - 'nom"
   *  ]
   * ]
   * @param array $infoMenu = [
   *  - 'order_id' //numero de commande
   *  - 'item_id'
   *  - 'quantity'
   *  - 'item_type'
   *  - 'user_id'
   *  - 'prix_unitaire'
   * ]
   * @return string
   */
  public function paiementMenu(int $user_id, array $infoMenu, array $items)
  {
    $line_items = array_map(function ($item) {
      return [
        'quantity' => $item['quantite'],
        'price_data' => [
          'currency' => 'mad',
          'unit_amount' => intval($item['prix'] * 100),
          'product_data' => [
            'name' => $item['nom']
          ]
        ]
      ];
    }, $items);

    $metadata = [
      'order_id' => $infoMenu['order_id'],
      'item_id' => $infoMenu['item_id'],
      'quantity' => $infoMenu['quantity'],
      'item_type' => 'menu',
      'user_id' => $user_id,
      'prix_unitaire' => $infoMenu['prix_unitaire'] * $infoMenu['quantity'],
    ];

    $session_id = $this->creerSession($line_items, $metadata);
    return $session_id;
  }
}

//todo: pour une future amelioration
/* class StripeClient
{
    private \Stripe\StripeClient $stripeClient;
    private $customer = null;
    public function __construct() {
        $dotenv = Dotenv::createImmutable(ConstanteServer::base_path(), '.env');
        $dotenv->load();
        $this->stripeClient = new \Stripe\StripeClient($_ENV['STRIPE_SECRET_API_KEY']);
        //Stripe::setApiKey($_ENV['STRIPE_SECRET_API_KEY']);
        //Stripe::setApiVersion('2024-09-30.acacia');
    }
    
    public function create(int $name, string $email)
    {
        $this->customer = $this->stripeClient->customers->create([
            'name' => $name,
            'email' => $email,
        ]);
    }
} */