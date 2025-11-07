<?php


if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Une classe des Paystripe
 * @author Bruce
 * @version 1.1.4
 *
 */
class Paystripe extends CI_Controller
{
    /**
     *  Construteur de la classe Paystripe
     *  Chargement de tous les models à utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - role de l'utilisateur,
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct()
    {
        parent :: __construct ();
        $this -> load -> library ( "session" );
        $this -> load -> helper ( 'url' );
    }
    
    
    /**
     *  Affichage page d'accuielle
     *  @author Bruce
     *  @version 1.1.4
     */
    public function index ()
    {
        if(!isset($_POST['prix'])){
            $this->load->view('paystripe/index' );
        }else{
            $this->paystripe();
        }
    }
    
    
    /**
     *  Affichage page paystripe
     *  @author Bruce
     *  @version 1.1.4
     */
    public function paystripe()
    {
        if(isset($_POST['prix']) && !empty($_POST['prix'])){
            echo "paiementStripe = ".$_POST["prix"];
            // Nous appelons l'autoloader pour avoir acc�s � Stripe
            require_once('vendor/autoload.php');
            
            // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
            \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
            
            // Nous cr�ons l'intention de paiement et stockons la r�ponse dans la variable $intent
            $intent = \Stripe\PaymentIntent::create([
                'amount' => $_POST['prix']*100, // Le prix doit �tre transmis en centimes
                'currency' => 'eur',
            ]);
            //var_dump($intent);
            $data['intent'] = $intent;
            $this->load->view('paystripe/paiement',$data );
            
        }else{
            $this->load->view('paystripe/index' );
        }
        
        
    }
    
    /**
     *  Affichage page d'étude
     *  @author Bruce
     *  @version 1.1.4
     */
    public function client() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $client = \Stripe\Customer::all(['limit' => 100]);
        
        echo "objet => ".$client['object']."<br>";
        
        foreach ($client->data as $key => $txn) {
            echo "********DEBUT************************ "."<br>";
            
            $date_arrivee =date("d/m/Y",$txn->arrival_date);
            $date_creation =date("d/m/Y",$txn->created);
            
            echo "ID: {$txn->id}"."<br>";
            echo "OBJET : {$txn->object}"."<br>";
            echo "account balance: {$txn->account_balance}"."<br>";
            
            echo "balance: {$txn->balance}"."<br>";
            echo "default source: {$txn->default_source}"."<br>";
            echo "email: {$txn->email}"."<br>";
            echo "balance_transaction: {$txn->balance_transaction}"."<br>";
            
            echo "address: {$txn->address}"."<br>";
            
            echo "date arriv�e: ".$date_arrivee."<br>";
            echo "cr��: ".$date_creation."<br>";
            echo "monnaie: {$txn->currency}"."<br>";
            echo "name: {$txn->name}"."<br>";
            echo "phone: {$txn->phone}"."<br>";
            echo "subscriptions: {$txn->subscriptions}"."<br>";
            echo "sources: {$txn->sources}"."<br>";
            echo "metadata: {$txn->metadata}"."<br>";
            
          
            
            echo "********FIN************************"."<br>";
        }
        
        
        echo "<pre>";
        var_dump($client);
        echo "</pre>";
        die();
        
    }
    /**
     *  Affichage page de solde
     *  @author Bruce
     *  @version 1.1.4
     */
    public function solde() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $balance = \Stripe\Balance::retrieve();
        
        echo "objet => ".$balance['object']."<br>";
        echo "available => ".$balance['available'][0]['amount']."<br>";
        $solde = $balance['pending'][0]['amount']/100;
        echo "pending => ".$solde." Euro<br>";
        
        echo "<pre>";
        var_dump($balance);
        echo "</pre>";
        die();
        
    }
    /**
     *  Affichage page des charges
     *  @author Bruce
     *  @version 1.1.4
     */
    public function lescharges() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $charges = \Stripe\Charge::all(['limit' => 100]);
        
        echo "objet => ".$charges['object']."<br>";
        
        foreach ($charges->data as $key => $txn) {
            echo "********DEBUT************************ "."<br>";
            $montant =$txn->amount/100;
            $amount_captured  =$txn->amount_captured/100;
            $amount_refunded =$txn->amount_refunded/100;
            
            $date_arrivee =date("d/m/Y",$txn->arrival_date);
            $date_creation =date("d/m/Y",$txn->created);
            
            echo "ID: {$txn->id}"."<br>";
            echo "OBJET : {$txn->object}"."<br>";
            echo "montant:".$montant."<br>";
            echo "amount captured:".$amount_captured."<br>";
            echo "amount refunded:".$amount_refunded."<br>";
            
            echo "application: {$txn->application}"."<br>";
            echo "application_fee: {$txn->application_fee}"."<br>";
            echo "application_fee_amount: {$txn->application_fee_amount}"."<br>";
            echo "balance_transaction: {$txn->balance_transaction}"."<br>";
            
            echo "billing_details: {$txn->billing_details}"."<br>";
            
            echo "date arriv�e: ".$date_arrivee."<br>";
            echo "cr��: ".$date_creation."<br>";
            echo "monnaie: {$txn->currency}"."<br>";
            echo "Client: {$txn->customer}"."<br>";
            echo "description: {$txn->descriptor}"."<br>";
            echo "description calculated statement: {$txn->calculated_statement_descriptor}"."<br>";
            echo "destination: {$txn->destination}"."<br>";
            echo "metadata: {$txn->metadata}"."<br>";
            
            
            echo "outcome: {$txn->outcome}"."<br>";
            echo "paid: {$txn->paid}"."<br>";
            
            echo "source_type: {$txn->source_type}"."<br>";
            echo "statut: {$txn->status}"."<br>";
            echo "type: {$txn->type}"."<br>";
            
            echo "********FIN************************"."<br>";
        }
        
        echo "<pre>";
        var_dump($charges);
        echo "</pre>";
        die();
        
    }
    
    /**
     *  Affichage page des payouts
     *  @author Bruce
     *  @version 1.1.4
     */
    public function payouts() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $payouts = \Stripe\Payout::all(['limit' => 500]);
        
        echo "objet => ".$payouts['object']."<br>";
           
        foreach ($payouts->data as $key => $txn) {
            echo "********DEBUT************************ "."<br>";
            $montant =$txn->amount/100;
            $date_arrivee =date("d/m/Y",$txn->arrival_date);
            $date_creation =date("d/m/Y",$txn->created);
            
            echo "ID: {$txn->id}"."<br>";
            echo "OBJET : {$txn->object}"."<br>";
            echo "montant:".$montant."<br>";
            
            echo "automatique: {$txn->automatic}"."<br>";
            echo "balance_transaction: {$txn->balance_transaction}"."<br>";
            echo "date arriv�e: ".$date_arrivee."<br>";
            echo "cr��: ".$date_creation."<br>";
            echo "monnaie: {$txn->currency}"."<br>";
            echo "description: {$txn->description}"."<br>";
            echo "destination: {$txn->destination}"."<br>";
            echo "metadata: {$txn->metadata}"."<br>";
            
            echo "source_type: {$txn->source_type}"."<br>";
            echo "statut: {$txn->status}"."<br>";
            echo "type: {$txn->type}"."<br>";

           echo "********FIN************************"."<br>";  
        }
           
       
       /* echo "<pre>";
        var_dump($payouts);
        echo "</pre>";*/
        die();
        
    }
    /**
     *  Affichage page des accounts
     *  @author Bruce
     *  @version 1.1.4
     */
    public function accounts() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $accounts = \Stripe\Account::all(['limit' => 500]);
        echo "<pre>";
        var_dump($accounts);
        echo "</pre>";
        die();
        
    }
    
    /**
     *  Affichage page des creation du Compte
     *  @author Bruce
     *  @version 1.1.4
     */
    public function creerCompte() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $account = \Stripe\Account::create([
        'type' => 'express',
        'country' => 'FR',
        'email' => 'srabemananjara@pharmaspecific.fr',
        'capabilities' => [
            'card_payments' => ['requested' => true],
            'transfers' => ['requested' => true],
        ],
    ]);
        $account1 = \Stripe\Account::create([
            'type' => 'express',
            'country' => 'FR',
            'email' => 'lrakotoarisoa@pharmaspecific.fr',
            'capabilities' => [
                'card_payments' => ['requested' => true],
                'transfers' => ['requested' => true],
            ],
        ]);
        echo "<pre>";
        var_dump($account);
        echo "</pre>";
        echo "<pre>";
        var_dump($account1);
        echo "</pre>";
        die();
        
    }
    /**
     *  Affichage page des creation du Payou
     *  @author Bruce
     *  @version 1.1.4
     */
    public function creerPayout() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
       
        $payout= \Stripe\Payout::create([
            'amount' => 20000,
            'currency' => 'eur',
        ]);
        echo "<pre>";
        var_dump($payout);
        echo "</pre>";
        die();
        
    }
    
    /**
     *  Affichage page des creation du Charge
     *  @author Bruce
     *  @version 1.1.4
     */
    public function creerCharge() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        $Charges = \Stripe\Charge::create([
        'amount' => 7000,
        'currency' => 'eur',
        'source' => 'tok_visa',
         
        'description' => 'My First Test Charge (created for API docs)',
        
            ]);
       
        echo "<pre>";
        var_dump($Charges);
        echo "</pre>";
        die();
        
    }
    /**
     *  Affichage page des recharge
     *  @author Bruce
     *  @version 1.1.4
     */
    public function recharge() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
    
        $topup = \Stripe\Topup::create([
        'amount' => 700,
        'currency' => 'US',
        'description' => 'recharge 700 euro',
        'statement_descriptor' => 'recharger',
    ]);
    }
    
    //acct_1JXo8fRRKWk0u16b tranferer 200euro
    /**
     *  Affichage page des transfert
     *  @author Bruce
     *  @version 1.1.4
     */
    public function transfert() {
        // Nous appelons l'autoloader pour avoir acc�s � Stripe
        require_once('vendor/autoload.php');
        // Nous instancions Stripe en indiquand la cl� priv�e, pour prouver que nous sommes bien � l'origine de cette demande
        \Stripe\Stripe::setApiKey($this->config->item('stripe_secret'));
        //acct_1JXp1wRSMQDap8sx
        //acct_1JXp1uRDFNGZbh3Y
        //acct_1JXo8fRRKWk0u16b
        
        //acct_1JbnSzRMmDyYGT8D
        //acct_1JbnT1RHTJ14qgJ0
        $transfert = \Stripe\Transfer::create([
            'amount' => 400,
            'currency' => 'eur',
            'destination' => 'acct_1JbnSzRMmDyYGT8D',
            'transfer_group' => 'ORDER_95',
        ]);
    }
}
