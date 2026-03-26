<?php

require dirname(__DIR__, 2) . "/vendor/autoload.php";

use App\Services\PaymentService;
use App\Traits\Controllers\Request;
use App\Traits\Controllers\Response;
use Dotenv\Dotenv;

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . "helpers" . DIRECTORY_SEPARATOR . "api_helper.php";

class Payments extends CI_Controller {

    use Request;
    use Response;

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('payment');

        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
    }

    public function index() {
        $this->middleware(
            ["POST", "GET"], 
            true, 
            ["administrator", "validator", "administratorpseudo", "validatorpseudo"]
        )->init();

        if ($this->getMethod() === "GET") {
            $date = new DateTime($this->input->get("date") ?? "now");
            $payments = $this->payment->findAllByDate($date);
            $user = $this->user->getRows([
                "id" => $this->session->userdata('userId')
            ]);
            $this->load->view("payments/index", [
                "user" => $user,
                "payments" => $payments,
                "active_page" => "payments",
                "date" => $date
            ]);
            return;
        }

        $this->form_validation->set_rules('demands_ids', 'Demands IDs', 'required|regex_match[/^(\d+)(,\d+)*$/]');

        if ($this->form_validation->run() == FALSE) {
            echo $this->response()
                ->setStatusCode(400)
                ->setJSON([
                    "error" => trans("invalid_data")
                ])->send();

            exit;
        }
        
        try {
            $paymentService = new PaymentService($this);
            $paid = $paymentService->pay(
                explode(",",$this->input->post("demands_ids")), 
                (int)$this->session->userdata('userId')
            );
            if($paid) {
                echo $this->response()
                    ->setStatusCode(200)
                    ->setJSON([
                        "success" => trans("payment_success"),
                        "url" => site_url("/payments")
                    ])->send();
                exit;
            }
            echo $this->response()
                ->setStatusCode(500)
                ->setJSON([
                    "error" => trans("payment_error")
                ])->send();
            exit;
        } catch (\App\Exceptions\PaymentException $e) {
            echo $this->response()
                ->setStatusCode($e->getCode())
                ->setJSON([
                    "error" => trans("payment_failed")
                ])->send();

            exit;
        }
    }

    public function webhooks() {
        $middleware = $this->middleware(["POST"]);
        if($_ENV['MODE'] === "production") {
            // autoriser seulement les IP de Bridge pour la prod
            $middleware->security([
                "63.32.31.5",
                "52.215.247.62",
                "34.249.92.209"
            ], function() {
                // verifier le webhook secret à partir du header BridgeApi-Signature
                $headers = getallheaders();
                if (!isset($headers['BridgeApi-Signature'])) {
                    return false;
                }
                $payload = file_get_contents("php://input");
                $computed_signature = strtoupper(hash_hmac("sha256", $payload, $_ENV['BRIDGE_WEBHOOK_SECRET']));
                $signatures = explode(", ", $headers['BridgeApi-Signature']);
                foreach ($signatures as $signature) {
                    $key_value_signature = explode("=", $signature);
                    if($key_value_signature[0] !== "v1") {
                        continue;
                    }
                    if ($key_value_signature[1] === $computed_signature) {
                        return true;
                    }
                }

                return false;
            });
        }
        $middleware->init();
        
        try {
            $payload = file_get_contents("php://input");
            $data = json_decode($payload, true);
            if(json_last_error() !== JSON_ERROR_NONE) {
                echo $this->response()
                    ->setStatusCode(400)
                    ->setJSON([
                        "error" => "Invalid JSON"
                    ])->send();

                exit;
            }

            (new PaymentService($this))
                ->updatePaymentByWebhook($data['content'], $data['timestamp'], $data['type']);

            echo $this->response()
                ->setStatusCode(200)
                ->send();
        } catch (\Exception $e) {
            echo $this->response()
                ->setStatusCode(500)
                ->setJSON([
                    "error" => "Internal Server Error"
                ])->send();

            exit;
        }
    }

    public function transactions() {
        $this->middleware([
            "GET"
        ], true, ["administrator", "validator", "administratorpseudo", "validatorpseudo"])->init();

        $payment_id = $this->input->get("payment_id");
        if($payment_id === null) {
            redirect("payments/index");
            return;
        }

        $payment_link_id_row = $this->payment->findColumnsById(["payment_link_id"], $payment_id);
        if($payment_link_id_row === null) {
            redirect("payments/index");
            return;
        }

        $payment_service = new PaymentService($this);
        $payment = $payment_service
            ->get($payment_link_id_row->payment_link_id);
        // Mettre à jour les données du paiement dans la base de données
        $this->payment->updateBy([
            "payment_link_id" => $payment["id"]
        ], [
            "payment_link_status" => $payment['status'],
            "payment_status" => $payment['payment_status'],
            "updated_at" => (new DateTime())->format('Y-m-d H:i:s')
        ]);
        
        $this->load->view("payments/transactions", [
            "transactions" => $payment['transactions'],
            "created_at" => (new DateTime($payment['created_at']))->format('d-m-Y H:i:s'),
            "status" => $payment['status']
        ]);
    }
}