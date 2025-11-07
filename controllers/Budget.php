<?php

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du tableau de bord
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

class Budget extends CI_Controller
{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande, gendre -role - type - status de l'utilisateur,
     *  Maximun de ligne page de pagination
     *  @author Elia
     *  @version 1.1.3
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('etude');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
        $this->load->model('etude');
        $this->load->model('objetAvanceModel');
        $this->load->model('objetPrestationModel');
        $this->load->model('amendementModel');
        $this->load->model('groupeEtudeModel');
        $this->load->model('client');
        $this->load->model('montantAvanceReelleModel');
        $this->load->model('montantPrestationReelleModel');
    }
    
    /**
    * Affichage Avance de fond par etude : onglet Budget/Budget avance
    * @author Bruce
    * @version 1.1.4
    */

    public function budgetAvance($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
          
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $allGroupe = $this->groupeEtudeModel->findAllGroupe();
            $query=0;
            $objet_avance = array();
            $idGroupe=0;
            $nomGroupe="";
            $somme_avance_recu=0;
            $data_budget = array();
            $data_avance=array();
            if (isset($_GET) && ! empty($_GET)) {
                if ($_GET['query']!=0) {
                    $query=$_GET['query'];
                }
                foreach ($allGroupe as $key => $val) {
                    if ($val->id === $_GET['query']) {
                        $idGroupe=$val->id;
                        $nomGroupe=$val->nom;
                        $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                        $objet_avance= array_column($objet_avanc, 'objet');
                    }
                }
                
            }else{
                
                if (isset($_POST) && ! empty($_POST)) {
                    foreach ($allGroupe as $key => $val) {
                        if ($val->id === $_POST["idGroupe"]) {
                      
                            $idGroupe=$val->id;
                            $nomGroupe=$val->nom;
                            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                            $objet_avance= array_column($objet_avanc, 'objet');
                        }
                    }
                    $query=$_POST["idGroupe"];
                    $m=$this->input->post('mois');
                    $mois_encour=$m;
                    $annee_encour=$this->input->post('annees');
                    
                }else{
                    foreach ($allGroupe as $key => $val) {
                        if ($key === 0) {
                            $idGroupe=$val->id;
                            $nomGroupe=$val->nom;
                            $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($val->id);
                            $objet_avance= array_column($objet_avanc, 'objet');
                        }
                    }
                    $mois_encour= date('m');
                    $annee_encour= date('Y');
                }
            }
            $sum_rembourse=$this->demande->sumRembourseByDateGroupe($annee_encour,$mois_encour,$idGroupe);
            $sum_rembourse_total=$this->demande->sumRembourseByGroupeAvance($idGroupe);
            $sumTolalARembourse20mois=$this->demande->sumTotalARembourse20mois($idGroupe);
            $nombre_mois_paiement=$this->demande->nombreMoisRembourseByGroupe($idGroupe);
            
            if (!empty($objet_avance)) {
                $data_avance= $this->budget_avance->budget_avanceByObjet($objet_avance);
            }
            
            if (!empty($data_avance)) {
                
                foreach ($data_avance as $key2 => $value) {
                    
                    $data_budget[$key2]['nomGroupe'] = $nomGroupe;
                    $data_budget[$key2]['id'] =  $value->id;
                    $data_budget[$key2]['title']  =  $value->title;
                    $data_budget[$key2]['full_invoice_ref'] =  $value->full_invoice_ref;
                    $data_budget[$key2]['total_with_vat'] =  $value->total_with_vat;
                    $data_budget[$key2]['invoiced_on'] =  $value->invoiced_on;
                    $data_budget[$key2]['montant_recu'] = 0;
                    if ($value->paid_on) {
                        $data_budget[$key2]['montant_recu'] = $value->total_with_vat;
                    }
                    $data_budget[$key2]['libelle'] =  $value->libelle;
                    $data_budget[$key2]['ecart'] =  $value->total_with_vat - $value->montant_reel_recu; // modified by Mahery v2.0.1
                    $data_budget[$key2]['paid_on'] =  $value->paid_on;

                    /**
                     * @author Mahery
                     * @version 2.0.1
                     */
                    $data_budget[$key2]['montant_reel_recu'] = $value->montant_reel_recu;

                    $file_extension = $value->justificatif ? explode(".", $value->justificatif)[1] : null;
                    $attachment_url = $file_extension ? $this->getUrlToShowAttachmentViaExt($file_extension, $value->justificatif) : null;
                    
                    $data_budget[$key2]["file_extension"] = $file_extension;
                    $data_budget[$key2]['attachment_url'] = $attachment_url;

                    $somme_avance_recu += floatval($value->montant_reel_recu); // modified by Mahery
                    // Fin Mahery v2.0.1
                }
            }
            
            $response = array();
            $response['user'] = $users;
            $response['active_page'] = 'budget';
            $response['responsee'] =$data_budget;
            
            if ($this->input->post('mois') == '') {
                $response['selection'] = array(
                    'm' => $mois_encour,
                    'an' => $annee_encour
                );
            } else {
                $m=$this->input->post('mois');
                $response['selection'] = array(
                    'm' => $m,
                    'an' => $this->input->post('annees')
                );
            }
            $response["groupe"] = $allGroupe;
            $response["groupe_Encours"] = $idGroupe;
            
            $response['sum_rembourse'] = 0;
            $response['somme_avance_recu'] = $somme_avance_recu;
            $response['sum_rembourse_total'] = 0;
            $response['sumTolalARembourse20mois'] = 0;
            
            if (!empty($sum_rembourse) && $sum_rembourse[0]->cout_rembourse) {
                $response['sum_rembourse'] =$sum_rembourse[0]->cout_rembourse;
            }
            
            if (!empty($sum_rembourse_total) && $sum_rembourse_total[0]->cout_rembourse) {
                $response['sum_rembourse_total'] =$sum_rembourse_total[0]->cout_rembourse;
            }
           
            if (!empty($sumTolalARembourse20mois) && $sumTolalARembourse20mois[0]->cout_rembourse) {
                $response['sumTolalARembourse20mois'] =$sumTolalARembourse20mois[0]->cout_rembourse;
            }
            $response['ecart_remboursement'] = $response['sumTolalARembourse20mois']-$response['sum_rembourse_total'];
            $sum_moyenne_rembourse_mois = $response['sum_rembourse_total'];
            $sum_previ_rembourse_5mois= $response['sum_rembourse_total']*5;
           
            if (!empty($nombre_mois_paiement)) {
                $nombre_mois=$nombre_mois_paiement[0]->nombre_mois_paiement;
                if (intval($nombre_mois)>0) {
                    $sum_moyenne_rembourse_mois = $response['sum_rembourse_total']/(intval($nombre_mois));
                    $sum_previ_rembourse_5mois = ($response['sum_rembourse_total']/(intval($nombre_mois)))*5;
                }
            }
            
            $response['sum_moyenne_rembourse_mois'] = $sum_moyenne_rembourse_mois;
            
            $response['sum_previ_rembourse_5mois'] = $sum_previ_rembourse_5mois;
            /*$userData = array();
			$userData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $userData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');*/
            
            $this->load->view('dashboard/budget_avance', $response);
			
        }else{
            redirect('users/login');
        }
    }    

    /**
    * Affichage prestation de fond par etude : onglet Budget/Budget prestation
    * @author Bruce
    * @version 1.1.4
    */
    public function budget_facture($page_search=1){
        if ($this->session->userdata('isUserLoggedIn')) {
            //- Recuperer tous les informations à propos de l'utilisateur -//
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            //-Liste etude-//
            $allEtude= $this->etude->getAllEtude();
            
            $query=0;
            $objet_prestation=array();
            $idEtude=0;
            $somme_facture_recu =0;
            $data_budget=array();
            $data_facture=array();
            if (isset($_GET) && ! empty($_GET)) {
                if ($_GET['query']!=0) {
                    $query=$_GET['query'];
                }
                foreach ($allEtude as $key => $val) {
                    if ($val->id === $_GET['query']) {
                        $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                        $objet_prestation= array_column($objet_prest, 'objet');
                    }
                }
                $idEtude=$_GET['query'];
                
            }else{
                
                if (isset($_POST) && ! empty($_POST)) {
                    foreach ($allEtude as $key => $val) {
                        if ($val->id === $_POST["idEtude"]) {
                        $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                        $objet_prestation= array_column($objet_prest, 'objet');
                        }
                    }
                    $idEtude=$_POST["idEtude"];
                    $query=$_POST["idEtude"];
                }else{
                    foreach ($allEtude as $key => $val) {
                        if ($key === 0) {
                            $objet_prest = $this->objetPrestationModel->findById_etude($val->id);
                            $objet_prestation= array_column($objet_prest, 'objet');
                            $idEtude=$val->id;
                        }
                    }
                }
            }
            if (!empty($objet_prestation)) {
                $data_facture= $this->budget_facture->budget_prestationByObjet($objet_prestation);
            }
            $etude_row = $this->client->findById($idEtude);
            $codeEtude="";
            if ($etude_row) {
                $codeEtude=$etude_row->code;
            }
            
            $somm_fact_demarrage=0;
            if (!empty($data_facture)) {
                foreach ($data_facture as $key2 => $value) {
                
                    $data_budget[$key2]['nomEtude'] = $codeEtude;
                    $data_budget[$key2]['id'] =  $value->id;
                    $data_budget[$key2]['title']  =  $value->title;
                    $data_budget[$key2]['full_invoice_ref'] =  $value->full_invoice_ref;
                    $data_budget[$key2]['total_with_vat'] =  $value->total_with_vat;
                    $data_budget[$key2]['total'] =  $value->total;
                    $data_budget[$key2]['invoiced_on'] =  $value->invoiced_on;
                    $data_budget[$key2]['montant_recu'] = 0;
                    if ($value->paid_on) {
                        $data_budget[$key2]['montant_recu'] = $value->total_with_vat;
                    }
                    $data_budget[$key2]['libelle'] =  $value->libelle;
                    $data_budget[$key2]['ecart'] =  $value->total_with_vat - $value->montant_reel_recu; // modified by Mahery v2.0.1
                    $data_budget[$key2]['paid_on'] =  $value->paid_on;

                    /**
                     * @author Mahery
                     * @version 2.0.1
                     */
                    $data_budget[$key2]['montant_reel_recu'] = $value->montant_reel_recu;

                    $file_extension = $value->justificatif ? explode(".", $value->justificatif)[1] : null;
                    $attachment_url = $file_extension ? $this->getUrlToShowAttachmentViaExt($file_extension, $value->justificatif, "prestation") : null;
                    
                    $data_budget[$key2]["file_extension"] = $file_extension;
                    $data_budget[$key2]['attachment_url'] = $attachment_url;

                    $somme_facture_recu += floatval($value->montant_reel_recu); // modified by Mahery v2.0.1
                    $facture_demarrage = false;
                    //$facture_demarrage = strpos($value->libelle, "Administrative fees");
                    $pattern = "/\b(administrative fees|administratives fees|frais administratifs)\b/i";
                    if (preg_match($pattern, $value->libelle, $matches)) {
                        $facture_demarrage = true;
                    }

                    if ($facture_demarrage === true) {
                        $somm_fact_demarrage +=floatval($data_budget[$key2]['montant_reel_recu']);
                    }
                }
            }
            
    
            $response = array();
            
            $response['user'] = $users;
            $response['active_page'] = 'budget';
            $response['responsee'] =$data_budget;
        
            $response["etudes"] = $allEtude;
            $response["etude_Encours"] = $idEtude;
            $response['somme_facture_recu'] = $somme_facture_recu;
            $response['somm_total_fact_prest'] = $somme_facture_recu-$somm_fact_demarrage;
            
            //Redirection vers page de modification mot de passe si mot de passe expirée
			$userData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $userData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			/*$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');
			if ($dateNow > $dateModifPwd) {
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                $this->load->view('dashboard/budget_facture', $response);
			//}
        }else{
            redirect('users/login');
        }
    }
    
     /**
    * Recuperation somme rembourse par mois/année/etude
    * @author Bruce
    * @version 1.1.3
    */
    public function getSomRemboursebyMoiAnnee(){
        $mois = $this->input->post('mois');
        $annees = $this->input->post('annees');
        $idGroupe =$this->input->post('idGroupe');
        $sum_rembourse=$this->demande->sumRembourseByDateGroupe($annees,$mois,$idGroupe);
        echo json_encode($sum_rembourse);
    }
    /**
    * Affichage Surveillance de fond par etude : onglet Budget surveillance
    * @author Bruce
    * @version 21.1.4
    */
    public function budget_surveillance(){
        if ($this->session->userdata('isUserLoggedIn')) {
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $dateBudgetView = date('d/m/Y');
            $date = DateTime::createFromFormat('d/m/Y', $dateBudgetView);
            $dateBudget = $date->format('Y-m-d');
            $data = array();
            $response['user'] = $users;
            $response['active_page'] = 'budget_surveillance';
            if (isset($_POST) && ! empty($_POST)) {
                
                $dateBudgetView=$_POST["date"];
                $date = DateTime::createFromFormat('d/m/Y', $dateBudgetView);
                $dateBudget = $date->format('Y-m-d');
                $allEtude= $this->etude->getAllEtudeByDateContrat($dateBudget);
             
                foreach($allEtude as $key=>$value){
                    $data[$key]['id']=$value->id;
                    $data[$key]['code']=$value->code;
                    $data[$key]['nomEtude']=$value->nomEtude;
                    $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($value->id_groupe_etude);
                    $data[$key]['sum_avance']=0;
                    $data[$key]['sum_montant_recu']=0;
                    $data[$key]['sum_montant_reel_recu']=0;
                    $data[$key]['sum_prestation_recu']=0;
                    $data[$key]['sum_montant_reel_recu_p']=0;
                    $data[$key]['objet_avance']=null;
                    $data[$key]['objet_prestation']=null;
                    $sumAvance= array();
                    $sumPrestation= array();
                    $objet_avance= array();
                    if ($objet_avanc) {
                        $objet_avance= array_column($objet_avanc, 'objet');
                        $data[$key]['objet_avance']=$objet_avance;
                        $sumAvance= $this->budget_avance->sum_budget_avanceByObjet($objet_avance,$dateBudget);
                        $sumAvanceRecu= $this->budget_avance->sumRecu_budget_avanceByObjet($objet_avance,$dateBudget);
                        $sumAvanceReelRecu= $this->montantAvanceReelleModel->sumReelleRecu_budget_avanceByObjet($objet_avance,$dateBudget);
                        
                        if (!empty($sumAvance) && $sumAvance[0]->sum_montant) {
                            $data[$key]['sum_avance'] = $sumAvance[0]->sum_montant;
                        }

                        if (!empty($sumAvanceRecu) && $sumAvanceRecu[0]->sum_montant_recu) {
                            $data[$key]['sum_montant_recu'] = $sumAvanceRecu[0]->sum_montant_recu;
                        }
                       
                        if ($sumAvanceReelRecu && $sumAvanceReelRecu[0]->sum_montant_reel_recu) {
                            $data[$key]['sum_montant_reel_recu'] = $sumAvanceReelRecu[0]->sum_montant_reel_recu;
                        }
                    }
                    
                    $objet_prestat = $this->objetPrestationModel->findById_etude($value->id);
                    $data[$key]['sum_prestation']=0;
                    if ($objet_prestat){
                        $objet_prestation= array_column($objet_prestat, 'objet');
                        $data[$key]['objet_prestation']=$objet_prestation;
                        $sumPrestation= $this->budget_facture->sum_budget_prestationByObjet($objet_prestation,$dateBudget);
                        $sumPrestationRecu= $this->budget_facture->sumRecu_budget_prestationByObjet($objet_prestation,$dateBudget);
                        $sumPrestationReelRecu= $this->montantPrestationReelleModel->sumReelleRecu_budget_prestationByObjet($objet_prestation,$dateBudget);
                        if (!empty($sumPrestation) && $sumPrestation[0]->sum_montant){
                            $data[$key]['sum_prestation']=$sumPrestation[0]->sum_montant;
                        }
                        if (!empty($sumPrestationRecu) && $sumPrestationRecu[0]->sum_montant_recu){
                            $data[$key]['sum_prestation_recu']=$sumPrestationRecu[0]->sum_montant_recu;
                        }                       
                        if ($sumPrestationReelRecu && $sumPrestationReelRecu[0]->sum_montant_reel_recu) {
                            $data[$key]['sum_montant_reel_recu_p'] = $sumPrestationReelRecu[0]->sum_montant_reel_recu;
                        }
                    }
                    $data[$key]['montant_contrat']=$value->taskOrder;
                    $amendement = $this->amendementModel->getByIdObjetAndDate($value->id,$dateBudget);
                    if ($amendement) {
                        $data[$key]['montant_contrat']= floatval($value->taskOrder)+floatval($amendement->sum_montant);
                    }
                    $data[$key]['fond_restant_contrat']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_avance'])-floatval($data[$key]['sum_prestation']);
                    $data[$key]['som_restante_avant_limite_to']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_montant_reel_recu'])-floatval($data[$key]['sum_montant_reel_recu_p']);
                    $sum_rembourse_total=$this->demande->sumRembourseByGroupe($value->id_groupe_etude,$dateBudget);
                    $sum_rembourse_total_value = 0;

                    if (!empty($sum_rembourse_total)) {
                        if ($sum_rembourse_total[0]->cout_rembourse) {
                            $sum_rembourse_total_value =$sum_rembourse_total[0]->cout_rembourse;
                        }
                    }
                    $data[$key]['sum_previ_rembourse_5mois']= $sum_rembourse_total_value*5;
                    $data[$key]['tresorerie_j'] = 0;
                    $data[$key]['tresorerie_j']=floatval($data[$key]['sum_montant_reel_recu'] ?? $data[$key]['sum_montant_recu']) - floatval($sum_rembourse_total_value); // modified by Mahery 19122024
                    
                    $data[$key]['tresorerie_f']=0;
                    $data_sum_montantligneValidee=$this->demande->sum_montantligneValidee($value->id_groupe_etude,$dateBudget);
                    if ($data_sum_montantligneValidee) {
                        $data[$key]['tresorerie_f']= $data[$key]['tresorerie_j'] - floatval($data_sum_montantligneValidee->sum_montantligneValidee);
                    }
                    $maxDatetraitement=$this->demande->maxDatetraitement($value->id_groupe_etude,$dateBudget);
                    $data[$key]['maxDatetraitement']=null;
                    if ($maxDatetraitement) {
                        $data[$key]['maxDatetraitement']=$maxDatetraitement->maxDatetraitement;
                    }
                    $maxDatetraitement2=$this->demande->maxDatetraitement2($value->id_groupe_etude,$dateBudget);
                    $data[$key]['maxDatetraitement2']=null;
                    if ($maxDatetraitement2) {
                        $data[$key]['maxDatetraitement2']=$maxDatetraitement2->maxDatetraitement2;
                    }
                    
                    $max_updated_at= $this->budget_avance->maxupdatedDate_budget_avanceByObjet($objet_avance,$dateBudget);
                    $data[$key]['max_updated_at_avance'] = null;
                    if ($max_updated_at) {
                        $data[$key]['max_updated_at_avance']=$max_updated_at[0]->max_updated_at;
                    }
                    $datemax = max($data[$key]['maxDatetraitement'], $data[$key]['maxDatetraitement2'], $data[$key]['max_updated_at_avance']);
                   // echo $datemax;
                    $dateT = DateTime::createFromFormat('d/m/Y', $datemax);
                    //$datemaxObj = new DateTime($dateT);
                    $data[$key]['date_maj_budget'] = "";
                    if ($dateT ) {
                        
                    $datemaxFormattee = $dateT->format('d/m/Y');
                    $data[$key]['date_maj_budget'] = $datemaxFormattee;
                    }                    
                    $data[$key]['fond_non_payer'] = floatval($data[$key]['sum_avance']) - floatval($data[$key]['sum_montant_reel_recu'] ?? $data[$key]['sum_montant_recu']); // modified by Mahery 19/12/2024
                    $min_nbr_retard = $this->budget_avance->minNbrRetard_budget_avanceByObjet($objet_avance,$dateBudget);
                    
                    $data[$key]['nbr_retard']=0;
                    if ($min_nbr_retard) {
                        $data[$key]['min_nbr_retard']=$min_nbr_retard[0]->min_nbr_retard;
                        $dateFacture = new DateTime($min_nbr_retard[0]->min_nbr_retard);
                        $dateFacture->setTime(0, 0, 0);
                        $dateEcheance = clone $dateFacture;
                        $dateEcheance->modify('+30 days');
                        $dateEcheance->setTime(0, 0, 0);
                        $dateActuelle = new DateTime($dateBudget);
                        $dateActuelle->setTime(0, 0, 0);
                        
                        
                        // Calcul du retard en jours si la date actuelle dépasse la date d'échéance
                        if ($dateActuelle > $dateEcheance) {
                            $interval = $dateEcheance->diff($dateActuelle);
                            $data[$key]['nbr_retard'] = $interval->days;
                        }
                    }

                }

            }else{
                
                $allEtude= $this->etude->getAllEtudeByDateContrat($dateBudget);
                foreach($allEtude as $key=>$value){
                    $data[$key]['id']=$value->id;
                    $data[$key]['code']=$value->code;
                    $data[$key]['nomEtude']=$value->nomEtude;
                    $objet_avanc = $this->objetAvanceModel->findObjetById_groupe_etude($value->id_groupe_etude);
                    $data[$key]['sum_avance']=0;
                    $data[$key]['sum_montant_recu']=0;
                    $data[$key]['sum_montant_reel_recu']=0;
                    $data[$key]['sum_prestation_recu']=0;
                    $data[$key]['sum_montant_reel_recu_p']=0;
                    $data[$key]['objet_avance']=null;
                    $data[$key]['objet_prestation']=null;
                    $sumAvance= array();
                    $sumPrestation= array();
                    $objet_avance= array();
                    if ($objet_avanc) {
                        $objet_avance= array_column($objet_avanc, 'objet');
                        $data[$key]['objet_avance']=$objet_avance;
                        $sumAvance= $this->budget_avance->sum_budget_avanceByObjet($objet_avance,$dateBudget);
                        $sumAvanceRecu= $this->budget_avance->sumRecu_budget_avanceByObjet($objet_avance,$dateBudget);
                        $sumAvanceReelRecu = $this->montantAvanceReelleModel->sumReelleRecu_budget_avanceByObjet($objet_avance,$dateBudget);
                        
                        if (!empty($sumAvance) && $sumAvance[0]->sum_montant) {
                            $data[$key]['sum_avance'] = $sumAvance[0]->sum_montant;
                        }

                        if (!empty($sumAvanceRecu) && $sumAvanceRecu[0]->sum_montant_recu) {
                            $data[$key]['sum_montant_recu'] = $sumAvanceRecu[0]->sum_montant_recu;
                        }

                        // added by Mahery 17122024
                        if ($sumAvanceReelRecu  && $sumAvanceReelRecu[0]->sum_montant_reel_recu) {
                            $data[$key]['sum_montant_reel_recu'] = $sumAvanceReelRecu[0]->sum_montant_reel_recu;
                        } 
                    }

                    $objet_prestat = $this->objetPrestationModel->findById_etude($value->id);
                    $data[$key]['sum_prestation']=0;
                    if ($objet_prestat){
                        $objet_prestation= array_column($objet_prestat, 'objet');
                        $data[$key]['objet_prestation']=$objet_prestation;
                        $sumPrestation= $this->budget_facture->sum_budget_prestationByObjet($objet_prestation,$dateBudget);
                        $sumPrestationRecu= $this->budget_facture->sumRecu_budget_prestationByObjet($objet_prestation,$dateBudget);  
                        $sumPrestationReelRecu= $this->montantPrestationReelleModel->sumReelleRecu_budget_prestationByObjet($objet_prestation,$dateBudget);                      
                        if (!empty($sumPrestation) && $sumPrestation[0]->sum_montant){
                            $data[$key]['sum_prestation']=$sumPrestation[0]->sum_montant;
                        }
                        if (!empty($sumPrestationRecu) && $sumPrestationRecu[0]->sum_montant_recu){
                            $data[$key]['sum_prestation_recu']=$sumPrestationRecu[0]->sum_montant_recu;
                        } 

                        if ($sumPrestationReelRecu && $sumPrestationReelRecu[0]->sum_montant_reel_recu) {
                            $data[$key]['sum_montant_reel_recu_p'] = $sumPrestationReelRecu[0]->sum_montant_reel_recu;
                        }
                    }
                    $data[$key]['montant_contrat']=$value->taskOrder;
                    $amendement = $this->amendementModel->getByIdObjetAndDate($value->id,$dateBudget);
                    if ($amendement) {
                        $data[$key]['montant_contrat']= floatval($value->taskOrder)+floatval($amendement->sum_montant);
                    }
                    $data[$key]['fond_restant_contrat']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_avance'])-floatval($data[$key]['sum_prestation']);
                    $data[$key]['som_restante_avant_limite_to']= floatval($data[$key]['montant_contrat'])-floatval($data[$key]['sum_montant_reel_recu'] ?? $data[$key]['sum_montant_recu'])-floatval($data[$key]['sum_montant_reel_recu_p'] ?? $data[$key]['sum_prestation_recu']);
                    
                    $sum_rembourse_total=$this->demande->sumRembourseByGroupe($value->id_groupe_etude,$dateBudget);
                    $sum_rembourse_total_value = 0;

                    if (!empty($sum_rembourse_total)) {
                        if ($sum_rembourse_total[0]->cout_rembourse) {
                            $sum_rembourse_total_value =$sum_rembourse_total[0]->cout_rembourse;
                        }
                    }
                    $data[$key]['sum_previ_rembourse_5mois']= $sum_rembourse_total_value*5;
                    $data[$key]['tresorerie_j'] = 0;
                    $data[$key]['tresorerie_j']=floatval($data[$key]['sum_montant_reel_recu'] ?? $data[$key]['sum_montant_recu']) - floatval($sum_rembourse_total_value); // modified by Mahery 19122024
                    
                    $data[$key]['tresorerie_f']=0;
                    $data_sum_montantligneValidee=$this->demande->sum_montantligneValidee($value->id_groupe_etude,$dateBudget);
                    
                    if ($data_sum_montantligneValidee) {
                        $data[$key]['tresorerie_f']= $data[$key]['tresorerie_j'] - floatval($data_sum_montantligneValidee->sum_montantligneValidee);
                    }
                    $maxDatetraitement=$this->demande->maxDatetraitement($value->id_groupe_etude,$dateBudget);
                    $data[$key]['maxDatetraitement']=null;
                    if ($maxDatetraitement) {
                        $data[$key]['maxDatetraitement']=$maxDatetraitement->maxDatetraitement;
                    }
                    $maxDatetraitement2=$this->demande->maxDatetraitement2($value->id_groupe_etude,$dateBudget);
                    $data[$key]['maxDatetraitement2']=null;
                    if ($maxDatetraitement2) {
                        $data[$key]['maxDatetraitement2']=$maxDatetraitement2->maxDatetraitement2;
                    }
                    
                    $max_updated_at= $this->budget_avance->maxupdatedDate_budget_avanceByObjet($objet_avance,$dateBudget);
                    $data[$key]['max_updated_at_avance'] = null;
                    if ($max_updated_at) {
                        $data[$key]['max_updated_at_avance']=$max_updated_at[0]->max_updated_at;
                    }
                    $datemax = max($data[$key]['maxDatetraitement'], $data[$key]['maxDatetraitement2'], $data[$key]['max_updated_at_avance']);
                    //echo $datemax;
                    //var_dump($datemax);
                    $datemaxFormattee="";
                    if($datemax!="" && $datemax!=null){
                        //$datemaxObj = new DateTime($datemax);
                       // $datemaxFormattee = $datemaxObj->format('d/m/Y');
                       $datemaxFormattee = DateTime::createFromFormat("d/m/Y", $datemax);
                    }
                    $data[$key]['date_maj_budget'] = $datemaxFormattee;
                    
                    $data[$key]['fond_non_payer'] = floatval($data[$key]['sum_avance']) - floatval($data[$key]['sum_montant_reel_recu'] ?? $data[$key]['sum_montant_recu']); // modified by Mahery 19122024
                    
                    $min_nbr_retard = $this->budget_avance->minNbrRetard_budget_avanceByObjet($objet_avance,$dateBudget);
                    
                    $data[$key]['nbr_retard']=0;
                    if ($min_nbr_retard) {
                        $data[$key]['min_nbr_retard']=$min_nbr_retard[0]->min_nbr_retard;
                        $dateFacture = new DateTime($min_nbr_retard[0]->min_nbr_retard);
                        $dateFacture->setTime(0, 0, 0);
                        $dateEcheance = clone $dateFacture;
                        $dateEcheance->modify('+30 days');
                        $dateEcheance->setTime(0, 0, 0);
                        $dateActuelle = new DateTime();
                        $dateActuelle->setTime(0, 0, 0);
                        
                        // Calcul du retard en jours si la date actuelle dépasse la date d'échéance
                        if ($dateActuelle > $dateEcheance) {
                            $interval = $dateEcheance->diff($dateActuelle);
                            $data[$key]['nbr_retard'] = $interval->days;
                        }
                    }

                }
            }
            $response['dateBudget'] = $dateBudgetView;
            $response['data_budget_surveillance'] = $data;
            //Redirection vers page de modification mot de passe si mot de passe expirée
			$userData = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
			$dateModifPwd = $userData['dateModifPwd'];
			$dateModifPwd = strtotime("+3 months", strtotime($dateModifPwd));
			$dateModifPwd = strftime ( '%Y-%m-%d' , $dateModifPwd );
			$dates = new DateTime('now');
			$dateNow  = $dates->format('Y-m-d');
			/*if ($dateNow > $dateModifPwd) {
				redirect('users/mdpReseted?langue='.$this->session->userdata('site_lang'));
			}else{*/
                // Load the view
                //var_dump($response["data_budget_surveillance"]); die();
                $this->load->view('dashboard/budget_surveillance', $response); 
			//}
        }else{
            redirect('users/login');
        }
    }
    
    /**
     *  view "modification du budget"
     * 
     *  @author Mahery
     *  @version 2.0.1
     */
	public function editavance($id=0)
	{        
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['real_advance_amount'] = null;

            $real_advance_amounts = $this->montantAvanceReelleModel->findById_avance($id);
            if (!empty($real_advance_amounts)) {
                $data['real_advance_amount'] = $real_advance_amounts[count($real_advance_amounts)-1];
                $data['is_update'] = true;
            }
            
            $data['historical'] = $this->createRealAmountEditionHistorical($real_advance_amounts);
            $data['avance_id'] = $id;
            
            $this->load->view("dashboard/budget/editBudget_avance", $data);
        }else{
            redirect('users/login');
        }
    }

    /**
     *  création de l'historique pour l'ajout du montant réel réçu
     * 
     *  @author Mahery
     *  @version 2.0.1
     */
    private function createRealAmountEditionHistorical($real_amounts) {
        if(empty($real_amounts)) { return []; }

        $historical = [];
        $count_loop = 0;
        foreach($real_amounts as $real_amount) {
            $historical[] = [
                "action" => $real_amount["TYPE"],
                "action_details" => [
                    "amounts" => $count_loop === 0
                        ? [$real_amount["montant"]]
                        : [$real_amounts[$count_loop-1]["montant"], $real_amount["montant"]],
                    "attachment" => $real_amount["justificatif"]
                ],
                "action_date" => (new DateTime($real_amount["created_at"]))->format("d/m/Y H:i:s"),
                "user" => $real_amount["user"]
            ];

            $count_loop++;
        }

        return $historical;
    }

    /**
     *  insert le montant réel reçu de l'avance ou de la prestation
     * 
     *  @param number  $id id de l'avance ou de la prestation
     *  @param string $type avance|prestation
     *  @author Mahery
     *  @version 2.0.1
     */
    public function insertBudgetRealAmount($id, $type) {
        $is_user_logged_in = $this->session->userdata('isUserLoggedIn');
        if($is_user_logged_in && $this->getMethod() === "POST") {            
            $budget_model = $type === "avance" ? $this->budget_avance :  $this->budget_facture;
            // Vérifier si l'avance de $avance_id existe réellement, sinon retourner une erreur
            $invoice_ref_result = $budget_model->getInvoiceRefById($id);
            if(empty($invoice_ref_result)) {
                http_response_code(401);

                echo json_encode(['success'=>false, "error_type"=>"non-existant"]);

                die();
            }

            $validation_result = $this->validateAvanceFormData($invoice_ref_result[0]["full_invoice_ref"], $type);
            $form_errors = $validation_result[0];
            if(!empty($form_errors)) {
                http_response_code(401);

                echo json_encode([
                    "success" => false,
                    "errors" => $form_errors
                ]);

                die();
            }

            try {
                $user_creator = $this->user->getUserFullnameById($this->session->userdata('userId'));
                $file_extension = explode(".", $_FILES["justificatif_ChangeOrder"]['name'])[1];
                
                $budget_real_amount_model = $type === "avance" ? $this->montantAvanceReelleModel : $this->montantPrestationReelleModel;
                $common_data_to_store = [
                    "montant" => $this->input->post('montant', true),
                    "justificatif" => $validation_result[1] . "." . $file_extension,
                    "TYPE" => $this->input->post("is_update")==="IS_UPDATE" ? "editing" : "inserting",
                    "created_at" => (new DateTime())->format("Y-m-d H:i:s"),
                    "user" => $user_creator[0]["name"] . " " . $user_creator[0]["username"]
                ];
                $data_to_store = $type === "avance" ? array_merge($common_data_to_store, ["id_budget_avance" => $id])
                    :  array_merge($common_data_to_store, ["id_budget_prestation" => $id]);

                $is_amount_inserted = $budget_real_amount_model->new($data_to_store);
                if(!$is_amount_inserted){
                    http_response_code(500);

                    echo json_encode([
                        "success" => false,
                        "error_type" => "not-inserted"
                    ]);

                    die();
                }
                
                echo json_encode([
                    "success" => true
                ]);
    
                die();
            }catch(Exception $e) {
                http_response_code(500);

                echo json_encode([
                    "success" => false,
                    "error_type" => "not-inserted"
                ]);

                die();
            }
            
        }elseif($is_user_logged_in && $this->getMethod() === "GET") {
            http_response_code(405);

            echo "Cette page n'existe pas";

            die();
        }else {
            redirect('users/login');
        }
    }

    /**
     * valide les données envoyés depuis le formulaire pour l'insertion du montant réel reçu de l'avance
     * 
     * @param string $invoice_ref numéro de facture
     * @param string $type type du budget "avance"|"prestation"
     * @author Mahery
     * @version 2.0.1
     * @return array [form_errors, file_name]
     */
    private function validateAvanceFormData($invoice_ref, $type) {
        $this->load->library("form_validation");
        $this->load->library("upload");

        $this->form_validation->set_rules("montant", "Montant", "required|numeric");

        $exploded_date = explode(" ", (new DateTime())->format("Y-m-d H:i:s"));
        $filename_prefix = $type === "avance" ? "Av_" : "Pr_";
        $file_name = $filename_prefix . $invoice_ref . "_" . $exploded_date[0] . array_reduce(explode(":", $exploded_date[1]), function($prev, $value){
            return $prev . $value;
        }, "");
        
        $upload_path = "documents" . DIRECTORY_SEPARATOR . "budget" . DIRECTORY_SEPARATOR . "facture_" . $type;
        if(!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $upload_config = [
            "upload_path" => $upload_path,
            "allowed_types" => "jpg|jpeg|png|pdf",
            "max_size" => 2048,
            "file_name" => $file_name
        ];
        $this->upload->initialize($upload_config);

        $form_errors = [];
        if(!$this->form_validation->run()) {
            $form_errors["string"] = validation_errors();
        }elseif(!$this->upload->do_upload('justificatif_ChangeOrder')) {
            $form_errors["attachment"] = $this->upload->display_errors();
        }

        return [$form_errors, $file_name];
    }

    /**
     * récupère l'url pour afficher la pièce jointe
     * 
     * @param string $file_extension
     * @param string $filename
     * @param string $budget_type "avance"|"prestation"
     */
    private function getUrlToShowAttachmentViaExt($file_extension, $filename, $budget_type = "avance") {
        $this->session->set_userdata(['attachment_dir'=> ('budget' . DIRECTORY_SEPARATOR . "facture_" . $budget_type . DIRECTORY_SEPARATOR)]);

        if($file_extension==="jpeg" || $file_extension==="jpg" || $file_extension==="png") {
            return site_url("showFilePjIm") . DIRECTORY_SEPARATOR . "1920" . DIRECTORY_SEPARATOR . "1080" . DIRECTORY_SEPARATOR . $filename;
        }else {
            return site_url("showFilePjPd") . DIRECTORY_SEPARATOR . $filename;
        }
    }

    /**
     * 
     * @author Mahery
     * @version 2.0.1
     * @return view edit_prestation
     */
    public function editPrestation($id) {
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['real_prestation_amount'] = null;

            $real_prestation_amounts = $this->montantPrestationReelleModel->findById_prestation($id);
            if (!empty($real_prestation_amounts)) {
                $data['real_prestation_amount'] = $real_prestation_amounts[count($real_prestation_amounts)-1];
                $data['is_update'] = true;
            }
            
            $data['historical'] = $this->createRealAmountEditionHistorical($real_prestation_amounts);
            $data['prestation_id'] = $id;
            
            $this->load->view("dashboard/budget/edit_prestation_budget", $data);
        }else{
            redirect('users/login');
        }
    }
    
protected function getMethod() {
    return $_SERVER["REQUEST_METHOD"];
}
}