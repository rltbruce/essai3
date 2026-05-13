<?php

require dirname(__DIR__, 2) . "/vendor/autoload.php";

use App\Services\EmailService;
use App\Traits\Controllers\Request;
use App\Traits\Controllers\Response;

class Reviews extends CI_Controller {

    use Request;
    use Response;

    private $months = [
        '1' => 'Janvier',
        '2' => 'Février',
        '3' => 'Mars',
        '4' => 'Avril',
        '5' => 'Mai',
        '6' => 'Juin',
        '7' => 'Juillet',
        '8' => 'Août',
        '9' => 'Septembre',
        '10' => 'Octobre',
        '11' => 'Novembre',
        '12' => 'Décembre'
    ];

    public function __construct() {
        parent::__construct();
        $this->load->model("Demande");
        $this->load->model("user");
    }

    public function index() {
        $this->middleware([
            "GET"
        ], true, ["administrator", "validator", "administratorpseudo", "validatorpseudo"])
            ->init();

        $user = $this->user->getRows([
            "id" => $this->session->userdata('userId')
        ]);
        $month = $this->input->get('mois') ?? date('m');
        $year = $this->input->get('annee') ?? date('Y');
        $demands_for_reviews = $this->Demande->getForReviews($month, $year);
        $demands = [];
        foreach ($demands_for_reviews as $demand) {
            $demands[$demand->prenomDemandeur . " " . $demand->nomDemandeur][] = $demand;
        }
        
        $this->load->view("reviews/index", [
            "active_page" => "reviews",
            "demands" => $demands,
            "months" => $this->months,
            "month" => $month,
            "year" => $year,
            "real_payment_dates" => $this->Demande->getRealPaymentDates(),
            "user" => $user
        ]);
    }

    public function ask(){
        $this->middleware([
            "POST"
        ], true, ["administrator", "validator", "administratorpseudo", "validatorpseudo"])
            ->init();
        
        try {
            $demander_id = $this->input->post('demanderId');
            $demands_ids = $this->input->post("demandsIds");
            $user = $this->user->getColumnsById(["email", "username", "name"], (int)$demander_id);

            $email_sent = (new EmailService($this))
                ->sendReviewAskingEmail([
                    "email" => $user->email,
                    "name" => $user->username . " " . $user->name
                ], $demands_ids);
            
            if(!$email_sent){
                throw new Exception(trans("review_asking_failed"));
            }

            $this->Demande->updateByMultipleIds(explode(", ", $demands_ids), [
                "demand_of_review_date" => date("Y-m-d")
            ]);

            echo $this->response()
                ->setStatusCode(200)
                ->setJSON([
                    "success" => true,
                    "message" => trans("review_asking_sent")
                ])->send();
            exit;
        }catch(Exception $e){
            echo $this->response()
                ->setStatusCode($e->getCode())
                ->setJSON([
                    "success" => false,
                    "message" => $e->getMessage(),
                    "error" => trans("review_asking_failed")
                ])->send();

            exit;
        }
    }
}
