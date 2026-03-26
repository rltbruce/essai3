<?php
namespace App\Services;

use DateTime;
use DateTimeZone;

class PaymentService {
    private $controller;

    public function __construct($controller)
    {
        $this->controller = $controller;
    }

    /**
     * @param int[] $demand_ids
     */
    public function pay(array $demand_ids, int $emitter_id) {
        $emitter = $this->controller->user->getById($emitter_id);
        if(!$emitter) {
            throw new \App\Exceptions\PaymentException("Emmitter not found");
        }
        $demands = $this->controller->demande->findByIds($demand_ids);
        
        $payment_data = [
            "user" => [
                "first_name" => $emitter->prenom,
                "last_name" => $emitter->nom,
                "email" => $_ENV["MODE"] === "development" ? $_ENV["BRIDGE_EMITTER_EMAIL"] : $emitter->email
            ],
            "expired_date" => (new DateTime("+1 month", new DateTimeZone("UTC")))->format("Y-m-d\TH:i:s\Z"),
            "client_reference" => "Pharmaspecific",
            "transactions" => array_map(function($demand){
                $name_parts = $demand->payment_lastname === null ? explode(" ", $demand->nomPaiement) : [];
                $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
                $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $demand->payment_lastname;
                $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
                    return $part !== $reverse_name_parts[0];
                })) : $demand->payment_firstname;
                $beneficiary = [
                        "email" => $demand->emailPaiement,
                        "iban" => $_ENV["MODE"] === "development" ? "FR0530003000402916465922J55" : $demand->ribPaiement
                ];
                if($demand->beneficiary_category === "personne") {
                    $beneficiary["first_name"] = $_ENV["MODE"] === "development" ? "Your Company" : $payment_firstname;
                    $beneficiary["last_name"] = $_ENV["MODE"] === "development" ? "Your Company" : $payment_lastname;
                } else {
                    $beneficiary["company_name"] = $_ENV["MODE"] === "development" ? "Your Company" : $payment_lastname;
                }
                return [
                    "amount" => floatval($demand->cout),
                    "currency" => "EUR",
                    "end_to_end_id" => $demand->id,
                    "client_reference" => $demand->noCentre . "-" . $demand->noPatient,
                    "label" => $demand->id . "-" . $demand->noCentre . "-" . $demand->noPatient,
                    "beneficiary" => $beneficiary
                ];
            }, $demands)
        ];
        $response = post($_ENV["BRIDGE_API_URL"], $payment_data, [
            "Accept" => "application/json",
            "Bridge-Version" => "2025-01-15",
            "Content-Type" => "application/json",
            "Client-Id" => $_ENV["BRIDGE_CLIENT_ID"],
            "Client-Secret" => $_ENV["BRIDGE_CLIENT_SECRET"]
        ]);
        if(isset($response['errors'])) {
            throw new \App\Exceptions\PaymentException($response['errors'][0]['message'], 422);
        }
        
        $this->controller->db->trans_start();
        try {
            $payment_id = $this->controller->payment->insert([
                "emitter_id" => $emitter_id,
                "payment_link_id" => $response['id'],
                "created_at" => (new DateTime())->format('Y-m-d H:i:s'),
                "expired_at" => (new DateTime("+1 month"))->format('Y-m-d H:i:s')
            ]);
            $payment_query_error = $this->controller->payment->db->error();
            if($payment_query_error['code'] !== 0) {
                throw new \Exception($payment_query_error['message'], $payment_query_error['code']);
            }
            foreach($demands as $demand){
                $this->controller->demande->updateDemande($demand->id, [
                    "payment_id" => $payment_id,
                    "statut" => "PAID",
                    "date_reelle_paiement" => (new DateTime())->format('Y-m-d H:i:s')
                ]);
            }

            $demand_query_error = $this->controller->demande->db->error();
            if($demand_query_error['code'] !== 0) {
                throw new \Exception($demand_query_error['message'], $demand_query_error['code']);
            }

            $this->controller->db->trans_complete();
            return true;
        } catch (\Exception $e) {
            $this->controller->db->trans_rollback();

            post($_ENV["BRIDGE_API_URL"] . "/" . $response['id'] . "/revoke", [], [
                "Bridge-Version" => "2025-01-15",
                "Client-Id" => $_ENV["BRIDGE_CLIENT_ID"],
                "Client-Secret" => $_ENV["BRIDGE_CLIENT_SECRET"]
            ]);

            return false;
        }
    }

    public function updatePaymentByWebhook($content, $timestamp, $type) {
        if($type === "payment.link.updated") {
            $this->controller->payment->updateBy([
                    "payment_link_id" => $content['payment_link_id']
                ],
                [
                    "payment_link_status" => $content['payment_link_status'],
                    "payment_status" => $content['payment_link_fund_status'],
                    "updated_at" => (new DateTime($timestamp))->format('Y-m-d H:i:s')
                ]
            );
        }
    }

    public function get(string $payment_link_id) {
        return get($_ENV["BRIDGE_API_URL"] . "/" . $payment_link_id, [
            "Bridge-Version" => "2025-01-15",
            "Client-Id" => $_ENV["BRIDGE_CLIENT_ID"],
            "Client-Secret" => $_ENV["BRIDGE_CLIENT_SECRET"]
        ]);
    }
}
