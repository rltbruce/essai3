<?php

class Statistiques extends CI_Controller
{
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

    /**
     * permet de spécifier que l'opération en cours concerne l'onglet "Vérification de la saisie de date de paiement"
     */
    private bool $isInputDateVerification = false;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('StatV');
        $this->load->model('ValidatorStat');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('AdminStat');
    }

    /**
     * Affiche les nombre et % des demandes ayant étè corrigé par les vérificateurs
     * @param number $id : l'identifiant de la demande concernée
     * @return l'affichage du tableau de bord onglet "satistique Patient"
     * @author Lalaina
     * @version 1.1.3
     */
    public function hundredPercentVerification()
    {
        if($this->session->userdata('userId') == null){
            redirect('users/login');
        }
        
        $data = $this->getData();
        $this->load->view('dashboard/verification-100-pourcent', $data);
    }

    private function getData($tenPercent = false): array {
        $month = $this->input->get('mois') ?? date('m');
        $year = $this->input->get('annee') ?? date('Y');
        $fetched_stats = $tenPercent ? $this->ValidatorStat->fetch($month, $year): $this->StatV->fetch($month, $year);
        $fetched_stats = $this->isInputDateVerification ? $this->AdminStat->fetch($month, $year) : $fetched_stats;
        
        $fetched_stats = array_map(function($stat){
            $modified_fields = explode(",", $stat->champs_modifies);
            $unique_modified_fields = array_unique($modified_fields);
            $matched_verified_cells_nb = $stat->demands_count*21;
            $duplicated_count = (int)$stat->duplicated_count+(int)$stat->duplicated_by_admin_count;
            $data = [
                'verification_date' => $stat->verification_date,
                'verificator_initiale' => strtoupper($stat->lastname[0] . $stat->firstname[0]),
                'study_code' => $stat->study_code,
                /* fiche 041 */
                'new_count' => property_exists($stat, "new_count") ? $stat->new_count : 0,
                'attenteverif_count' => property_exists($stat, "attenteverif_count") ? $stat->attenteverif_count : 0,
                
                'demands_count' => $stat->demands_count,
                'matched_verified_cells_nb' => $matched_verified_cells_nb,
                'error_nb' => count($modified_fields),
                'error_type' => $this->isInputDateVerification 
                    ? $modified_fields[0]
                    : implode(", ", array_map(function($field){ return trans($field); }, $unique_modified_fields)),
                'duplicated_count' => $duplicated_count,
                'input_error_percent' => number_format(count($modified_fields)*100/$matched_verified_cells_nb, 2, ',', ' ') . "%",
                'duplicate_percent' => number_format($duplicated_count*100/$stat->demands_count, 2, ',', ' ') . "%",
            ];
            
            if($this->isInputDateVerification){
                $data['stat_count'] = $stat->stat_count;
                $data["payer_initiale"] = isset($stat->payer_lastname[0]) ? strtoupper($stat->payer_lastname[0] . $stat->payer_firstname[0]) : "";
            }
            return $data;
        }, $fetched_stats);
        
        return [
            "months" => $this->months,
            "month" => $month,
            "year" => $year,
            "stats" => $fetched_stats,
            "user" => $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            )),
            "verification_dates" => $this->demande->getVerificationDates(),
            "active_page" => 'verification-100-pourcent'
        ];
    }


    /**
     * Affiche les nombre et % des demandes ayant étè corrigé par les vérificateurs
     * @param number $id : l'identifiant de la demande concernée
     * @return l'affichage du tableau de bord onglet "satistique Patient"
     * @author Lalaina
     * @version 1.1.3
     */
    public function tenPercentVerification() {
        if($this->session->userdata('userId') == null){
            redirect('users/login');
        }

        $data = $this->getData(true);
        $this->load->view('dashboard/verification-10-pourcent', $data);
    }

    public function paymentInputDateVerification() {
        if($this->session->userdata('userId') == null){
            redirect('users/login');
        }

        $this->isInputDateVerification = true;

        $data = $this->getData();
        $this->load->view('dashboard/verification-saisie-date-paiement', $data);
    }

    
    /* fiche 041 */
    public function validationLabo()
    {
        if ($this->session->userdata('userId') == null) {
            redirect('users/login');
        }

        $data = $this->getValidationLaboData();
        $this->load->view('dashboard/statistique-validation-labo', $data);
    }


    private function getValidationLaboData()
    {
        $month = $this->input->get('mois') ?? date('m');
        $year = $this->input->get('annee') ?? date('Y');

        // Récupérer les statistiques via le modèle StatV
        $fetched_stats = $this->StatV->fetchValidationLabo($month, $year);

        return [
            "months" => $this->months,
            "month" => $month,
            "year" => $year,
            "stats" => $fetched_stats,
            "user" => $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            )),
            "verification_dates" => $this->demande->getVerificationDates(),
            "active_page" => 'statistique-validation-labo'
        ];
    }
}