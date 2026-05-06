<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require dirname(__DIR__, 2) .DIRECTORY_SEPARATOR . 'vendor/autoload.php';


/**
 * Une classe de la fiche de demande
 * @author PharmaSpecific
 * @version 1.0.0
 *
 */
class Demandes extends CI_Controller {
    private array $helpers = ["pseudonymization_helper"];

    use \App\Traits\Controllers\HelpersTrait;
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models utiliser
     *  itnitialisaiton de tous les variables constantes :  status de la demande - action sur la demande- statut du RIB,
     *  @author Elia
     *  @version 2.1
     */
    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        $this->load->model('demande');
        $this->load->model('historiqueRelance');
        $this->load->model('Audittrail');
        $this->load->model('visite');
        $this->load->model('nature');
		$this->load->model('etude');
        $this->load->model('StatP');
		$this->load->model('StatV');
		$this->load->model('ValidatorStat');
        $this->load->model('AdminStat');
		$this->load->model('devise');
        $this->load->model('baremekmcv_model');
        $this->load->model('baremekmcoefficient_model');
        $this->load->model('parametrageetude');
        $this->load->model('typedeVisite');
        $this->load->model('AdminStat');
        $this->load->model('ValidatorStat');
        /* fiche 145 */
        $this->load->model('code_Pays');

		$this->data = array();
        $this->demande_status = array(
            'NEW'               =>  'nouvelle',
            'CORRECTED'         =>  'corrig&eacute;',
            'CHECKED'           =>  'v&eacute;rifi&eacute;e',
            'VALIDATED_PS'      =>  'valid&eacute;e par PHARMASPECIFIC',
            'PENDING_LABO' => 'A valider par le Labo',
            'VALIDATED_LABO' => 'valid&eacute;e par le Labo',
            'PAID'              =>  'pay&eacute;e',
            'REJECTED'          =>  'refus&eacute;e',
            'REJECTED_VERIF' => 'refus�e par le v�rificateur',
            'REJECTED_VALID' => 'refus�e par le validateur',
            'REJECTED_ADMIN' => 'refus�e par administrateur',
            'REJECTED_LABO' => 'refus�e par le Labo',
            /* fiche 041 */
            'EN_ATTENT_VERIF' => 'en attente de le vérification',
            'EN_ATTENT_VALID' => 'en attente de le validation',
        );
		
        $this->demande_action= array(
            'CHECK_REQUEST' => 'Validation demande',
            'VALIDATE_REQUEST' => 'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;',
            'REFUSE_REQUEST' => 'Refus demande',
            'MODIFY_NEW_REQUEST' => 'Modification demande',
            'SEND_LABO_REQUEST' => 'Envoi demande au responsable labo',
            'ACCEPT_REMB_REQUEST' => 'Accepte remboursement du demande client',
            'REFUSE_REMB_REQUEST' => 'Refus remboursement du demande client',
            'REFUSE_CHECKED_REQUEST' => 'Refus demande d&eacute;j&agrave;? v&eacute;rifi&eacute;',
            'REFUSE_AFTER_CHECKED_REQUEST' => 'Refus demande apr&egrave;s v&eacute;rification',
            'WAITING_REQUEST' => 'Modification demande &agrave;? "en attente"',
            'VALIDATE_MASSE_NEW_REQUEST' => 'Validation en masse des nouvelles demandes',
            'REFUSE_MASSE_NEW_REQUEST' => 'Refus en masse des nouvelles demandes',
            'UPDATE_MASSE_WAITING_REQUEST' => 'Mise &agrave;? jour en masse des demandes en statut "en attente"',
            'VALIDATE_LABO_REQUEST' => 'Validation demande par Labo',
            'REFUSE_LABO_REQUEST' => 'Refus demande par Labo',
            'FOR_LABO_COMMENT' => "Commentaire ? l'attention du Labo",
            /* fiche 041 */
            'EN_ATTENT_VERIF' => 'En attente de le vérification',
            'EN_ATTENT_VALID' => 'En attente de le validation',
            'EN_ATTENT_VERIFVERIF' => 'Vérification de la demande',
            'EN_ATTENT_VALIDVALID' => 'Validation de la demande',
            
        );
        
        $this->rib_status = array(
            'first_demand'      =>  trans('first_demand'),
	         'new_rib'           =>  trans('new_rib'),
	           'returning_patient' =>  trans('returning_patient'),
	           'returning_tier'    =>  trans('returning_tier')
        );
	
	    
        if(!$this->session->userdata('isUserLoggedIn')){
            redirect('users/login');
        } else {
            $this->data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            $this->data["nature"] = $this->nature->getAllNatures();
        }

        $this->loadHelpers($this->helpers);
    }
    /**
     *
     * @return String $ipaddress : adresse Ip de l'utlisateur connect?
     * @author Smartellia
     * @version 1.0
     */
    public function getClientIpServer() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
    /**
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifiée
     * @author Lalaina
     * @version 2.1
     */
    public function arr_compare1($arr1, $arr2, $role_user){   
        /* fiche 170 */     
        $arr2['ribPaiement'] = $arr2['ribPaiement'] ?? '';
        $arr2['bicPaiement'] = $arr2['bicPaiement'] ?? '';
        $arr2['name_bankPaiement'] = $arr2['name_bankPaiement'] ?? '';
        $arr2['idcodepays'] = $arr2['idcodepays'] ?? null;
        $arr2['accompagnateur'] = $arr2['accompagnateur'] ?? 0;
        $arr2['no_centre'] = $arr2['no_centre'] ?? ($arr2['noCentre'] ?? '');
        $arr2['no_patient'] = $arr2['no_patient'] ?? ($arr2['noPatient'] ?? '');
        $arr2['code'] = $arr2['code'] ?? '';
        $arr2['duplicated-demand'] = $arr2['duplicated-demand'] ?? '';
        $arr2['duplicationComment'] = $arr2['duplicationComment'] ?? '';
        $arr2['nature'] = $arr2['nature'] ?? null;
        $arr2['typePaiement'] = $arr2['typePaiement'] ?? '';
        $arr2['adressePaiement'] = $arr2['adressePaiement'] ?? '';
        $arr2['codepostalPaiement'] = $arr2['codepostalPaiement'] ?? '';
        $arr2['emailPaiement'] = $arr2['emailPaiement'] ?? '';
        $arr2['telephonePaiement'] = $arr2['telephonePaiement'] ?? '';
        $arr2['date'] = $arr2['date'] ?? '';
        $arr2['cout'] = $arr2['cout'] ?? '';
        $arr2['numero_cheque'] = $arr2['numero_cheque'] ?? '';
        $arr2['lieu_depart'] = $arr2['lieu_depart'] ?? '';
        $arr2['lieu_arrivee'] = $arr2['lieu_arrivee'] ?? '';
        $arr2['distance_trajet'] = $arr2['distance_trajet'] ?? '';

        $nature2 = '';
        if (!empty($arr2['nature'])) {
            $nature1 = $this->nature->getById($arr2['nature']);
            if ($nature1) {
                $nature2 = $nature1->code;
            }
        }

        $etude2 = '';
        if (!empty($arr2['code'])) {
            $etude1 = $this->etude->getById($arr2['code']);
            if ($etude1) {
                $etude2 = $etude1->code;
            }
        }

        $codepays2 = '';
        if (!empty($arr2['idcodepays'])) {
            $codepays1 = $this->code_Pays->getById($arr2['idcodepays']);
            if ($codepays1) {
                $codepays2 = $codepays1->symbole_RIB;
            }
        }

        $donnee_modif = "";
        $donneeModifier=array();
        $donneeModifier = array();
        
        if(isset($arr1['typePaiement'])
            && isset($arr2['typePaiement'])
            && $arr1['typePaiement'] !== $arr2['typePaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'type_paiement',
                'label2'=>'changeto',
                'oldVal'=>$arr1['typePaiement'],
                'newVal'=>$arr2['typePaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        
        if(isset($arr1['adressePaiement'])
            && isset($arr2['adressePaiement'])
            && $arr1['adressePaiement'] !== $arr2['adressePaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'payment_address',
                'label2'=>'changeto',
                'oldVal'=>$arr1['adressePaiement'],
                'newVal'=>$arr2['adressePaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        if(
            isset($arr1['codepostalPaiement'])
            && isset($arr2['codepostalPaiement'])
            && $arr1['codepostalPaiement'] !== $arr2['codepostalPaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'codepostalPaiement',
                'label2'=>'changeto',
                'oldVal'=>$arr1['codepostalPaiement'],
                'newVal'=>$arr2['codepostalPaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
            
        }
        
        if(
            isset($arr1['emailPaiement'])
            && isset($arr2['emailPaiement'])
            && $arr1['emailPaiement'] !== $arr2['emailPaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'payment_email',
                'label2'=>'changeto',
                'oldVal'=>$arr1['emailPaiement'],
                'newVal'=>$arr2['emailPaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        
        if(
            isset($arr1['telephonePaiement'])
            && isset($arr2['telephonePaiement'])
            && $arr1['telephonePaiement'] !== $arr2['telephonePaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'payment_phone',
                'label2'=>'changeto',
                'oldVal'=>$arr1['telephonePaiement'],
                'newVal'=>$arr2['telephonePaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        //Modifier by Bruce 17122021
        /* fiche 145 */
        if(
            isset($arr1['ribPaiement'])
            && isset($arr2['ribPaiement'])
            && $arr1['ribPaiement'] !== $arr2['ribPaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'RIB',
                'label2'=>'changeto',
                'oldVal'=>$arr1['ribPaiement'],
                'newVal'=>$arr2['ribPaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        if(isset($arr1['idcodepays'])
            && $arr1['idcodepays'] !== $codepays2
        ){

            $modifierCurrent=array(
                'label1'=>'symboleRib',
                'label2'=>'changeto',
                'oldVal'=>$arr1['idcodepays'],
                'newVal'=>$codepays2
            );
            array_push($donneeModifier,$modifierCurrent);
        }

        if(
            isset($arr1['bicPaiement'])
            && isset($arr2['bicPaiement'])
            && $arr1['bicPaiement'] !== $arr2['bicPaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'bicPaiement',
                'label2'=>'changeto',
                'oldVal'=>$arr1['bicPaiement'],
                'newVal'=>$arr2['bicPaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        if(
            isset($arr1['name_bankPaiement'])
            && isset($arr2['name_bankPaiement'])
            && $arr1['name_bankPaiement'] !== $arr2['name_bankPaiement']
        ){
            $modifierCurrent=array(
                'label1'=>'name_bank',
                'label2'=>'changeto',
                'oldVal'=>$arr1['name_bankPaiement'],
                'newVal'=>$arr2['name_bankPaiement']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        
        // NATURE
        $natureIdNew = trim((string)($arr2['nature'] ?? ''));
        $natureLabelNew = '';

        if ($natureIdNew !== '' && ctype_digit($natureIdNew)) {
            $natureNewObj = $this->nature->getById((int)$natureIdNew);
            if ($natureNewObj) {
                $natureLabelNew = $natureNewObj->code;
            }
        }

        $natureOldId = trim((string)($arr1['nature'] ?? ''));
        $natureOldLabel = '';

        if ($natureOldId !== '' && ctype_digit($natureOldId)) {
            $natureOldObj = $this->nature->getById((int)$natureOldId);
            if ($natureOldObj) {
                $natureOldLabel = $natureOldObj->code;
            }
        } else {
            $natureOldLabel = $natureOldId;
        }

        // Détermine si la nature a réellement changé
        $natureChanged = false;

        // Cas 1 : les deux sont des IDs numériques
        if ($natureOldId !== '' && $natureIdNew !== '' && ctype_digit($natureOldId) && ctype_digit($natureIdNew)) {
            $natureChanged = ((int)$natureOldId !== (int)$natureIdNew);
        } else {
            // Cas 2 : fallback sur les libellés
            $natureChanged = ((string)$natureOldLabel !== (string)$natureLabelNew);
        }

        // Sécurité supplémentaire : si les libellés sont identiques, on n’enregistre pas de modif
        if ($natureChanged && (string)$natureOldLabel !== (string)$natureLabelNew) {
            $modifierCurrent = array(
                'label1' => 'nature_of_expense',
                'label2' => 'changeto',
                'oldVal' => $natureOldLabel,
                'newVal' => $natureLabelNew
            );
            array_push($donneeModifier, $modifierCurrent);
        }
        
        if($arr1['date'] !== $arr2['date']){
            $modifierCurrent=array(
                'label1'=>'date_visit',
                'label2'=>'changeto',
                'oldVal'=>$arr1['date'],
                'newVal'=>$arr2['date']
            );
            array_push($donneeModifier,$modifierCurrent);
        }
        if($arr1['cout'] !== $arr2['cout']){
            $modifierCurrent=array(
                'label1'=>'total_cost_including_tax',
                'label2'=>'changeto',
                'oldVal'=>$arr1['cout'],
                'newVal'=>$arr2['cout']
            );
            array_push($donneeModifier,$modifierCurrent);
        }

        // CODE ETUDE Modifier by Bruce 17122021
        if($arr1['codeEtude'] !== $etude2){
            $modifierCurrent=array(
                'label1'=>'study',
                'label2'=>'changeto',
                'oldVal'=>$arr1['codeEtude'],
                'newVal'=>$etude2
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }
        // NUM CENTRE
        if($arr1['noCentre'] !== $arr2['no_centre']){
            $modifierCurrent=array(
                'label1'=>'num_center',
                'label2'=>'changeto',
                'oldVal'=>$arr1['noCentre'],
                'newVal'=>$arr2['no_centre']
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }

        // NO PATIENT
        if($arr1['noPatient'] !== $arr2['no_patient']){
            $modifierCurrent=array(
                'label1'=>'num_patient',
                'label2'=>'changeto',
                'oldVal'=>$arr1['noPatient'],
                'newVal'=>$arr2['no_patient']
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }
        
        if($role_user=='administrator' && isset($arr2['nom_patient'])){                    
            // NOM PATIENT
            if($arr1['nom_patient'] !== $arr2['nom_patient']){
                $modifierCurrent=array(
                    'label1'=>'name',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['nom_patient'],
                    'newVal'=>$arr2['nom_patient']
                );
                array_push($donneeModifier,$modifierCurrent);
            
            }
            // PRENOM PATIENT
            if($arr1['prenom_patient'] !== $arr2['prenom_patient']){
                $modifierCurrent=array(
                    'label1'=>'firstname',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['prenom_patient'],
                    'newVal'=>$arr2['prenom_patient']
                );
                array_push($donneeModifier,$modifierCurrent);
            
            }
            }			
        
        if($role_user === "administrator"){
            if(isset($arr2['nomPaiement']) && $arr1['nomPaiement'] !== $arr2['nomPaiement']){
				$modifierCurrent=array(
					'label1'=>'payment_name',
					'label2'=>'changeto',
					'oldVal'=>$arr1['nomPaiement'],
					'newVal'=>$arr2['nomPaiement']
				);
				array_push($donneeModifier,$modifierCurrent);
			}
			if(isset($arr2['payment_lastname']) && $arr1['payment_lastname'] !== $arr2['payment_lastname']){
				$modifierCurrent=array(
					'label1'=>'payment_name',
					'label2'=>'changeto',
					'oldVal'=>$arr1['payment_lastname'],
					'newVal'=>$arr2['payment_lastname']
				);
				array_push($donneeModifier,$modifierCurrent);
			}

            if(isset($arr2['payment_firstname']) && $arr1['payment_firstname'] !== $arr2['payment_firstname']){
				$modifierCurrent=array(
					'label1'=>'payment_name',
					'label2'=>'changeto',
					'oldVal'=>$arr1['payment_firstname'],
					'newVal'=>$arr2['payment_firstname']
				);
				array_push($donneeModifier,$modifierCurrent);
			}

            if(isset($arr1['statut']) && 
                isset($arr2['statut']) && $arr1['statut'] !== $arr2['statut']
                ){
                $modifierCurrent=array(
                    'label1'=>'statut',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['statut'],
                    'newVal'=>$arr2['statut']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
        }
        // LIEU DE DEPART
        if($arr1['lieu_depart'] !== $arr2['lieu_depart']){
            $modifierCurrent=array(
                'label1'=>'lieu_depart',
                'label2'=>'changeto',
                'oldVal'=>$arr1['lieu_depart'],
                'newVal'=>$arr2['lieu_depart']
            );
            array_push($donneeModifier,$modifierCurrent);
       
        }        
        // LIEU D'ARRIVEE
        if($arr1['lieu_arrivee'] !== $arr2['lieu_arrivee']){
            $modifierCurrent=array(
                'label1'=>'lieu_arrivee',
                'label2'=>'changeto',
                'oldVal'=>$arr1['lieu_arrivee'],
                'newVal'=>$arr2['lieu_arrivee']
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }      
          
         // DISTANCE TRAJET
         if($arr1['distance_trajet'] !== $arr2['distance_trajet']){
            $modifierCurrent=array(
                'label1'=>'distance_trajet',
                'label2'=>'changeto',
                'oldVal'=>$arr1['distance_trajet'],
                'newVal'=>$arr2['distance_trajet']
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }        
                
        // NB CV
		if(isset($arr2['nb_cv']))
		{	
            $nb_cv1 = $this->baremekmcv_model->getById($arr1['id_nb_cv']);
            $nb_cvold='';
            if ($nb_cv1) {
                $nb_cvold = $nb_cv1->nombre_cheveaux;
            }
            $nb_cv2 = $this->baremekmcv_model->getById($arr2['nb_cv']);
            $nb_cvnew = $nb_cv2->nombre_cheveaux;		
			if($arr1['id_nb_cv'] !== $arr2['nb_cv']){
                $modifierCurrent=array(
                    'label1'=>'choose_the_number_of_horses',
                    'label2'=>'changeto',
                    'oldVal'=>$nb_cvold,
                    'newVal'=>$nb_cvnew
                );
                array_push($donneeModifier,$modifierCurrent);
			
			}            
		}       
        // NUMERO CHQ ou facture
        if($arr1['numero_cheque'] !== $arr2['numero_cheque']){
            $modifierCurrent=array(
                'label1'=>'num_fact',
                'label2'=>'changeto',
                'oldVal'=>$arr1['numero_cheque'],
                'newVal'=>$arr2['numero_cheque']
            );
            array_push($donneeModifier,$modifierCurrent);
        
        }
        if(isset($arr2['type_visite']))
		{	
            $typ_v1 = $this->typedeVisite->getById($arr1['idTypeVisite']);
            $typ_vold = "";
            if ($typ_v1) {                
                $typ_vold = $typ_v1->nomVisite;
            }
            $typ_vnew = "";
            $typ_v2 = $this->typedeVisite->getById($arr2['type_visite']);
            if ($typ_v2) {               
                $typ_vnew = $typ_v2->nomVisite;	
            }	
            if(($arr1['idTypeVisite'] !== $arr2['type_visite']) && ($arr1['idTypeVisite']!=null || $arr2['type_visite']!=null)){
                $modifierCurrent=array(
                        'label1'=>'type_visite',
                        'label2'=>'changeto',
                        'oldVal'=>$typ_vold,
                        'newVal'=>$typ_vnew
                );
                array_push($donneeModifier,$modifierCurrent);
                
            }
		}   
                
        $oldDuplicated = $arr1['duplicated-demand'] ?? '';
        $newDuplicated = $arr2['duplicated-demand'] ?? '';

        // normalisation
        if ($oldDuplicated === 'off' || $oldDuplicated === null) {
            $oldDuplicated = '';
        }
        if ($newDuplicated === 'off' || $newDuplicated === null) {
            $newDuplicated = '';
        }

        if ($oldDuplicated !== $newDuplicated) {
            array_push($donneeModifier, [
                'label1' => 'duplicated-demand',
                'label2' => 'changeto',
                'oldVal' => $oldDuplicated,
                'newVal' => $newDuplicated
            ]);
        }

        if($arr1['duplicationComment'] !== $arr2['duplicationComment']){
            array_push($donneeModifier,[
                'label1'=>'duplicationComment',
                'label2'=>'changeto',
                'oldVal'=>$arr1['duplicationComment'],
                'newVal'=>$arr2['duplicationComment']
            ]);
        }
        if($arr1['beneficiary_category'] !== $arr2['beneficiary_category']){
            array_push($donneeModifier,[
                'label1'=>'beneficiary_category',
                'label2'=>'changeto',
                'oldVal'=>$arr1['beneficiary_category'],
                'newVal'=>$arr2['beneficiary_category']
            ]);
        }

        $donneeModifierUnique = array();
        $alreadySeen = array();

        foreach ($donneeModifier as $item) {
            $signature = ($item['label1'] ?? '') . '|' . ($item['oldVal'] ?? '') . '|' . ($item['newVal'] ?? '');
            if (!in_array($signature, $alreadySeen, true)) {
                $alreadySeen[] = $signature;
                $donneeModifierUnique[] = $item;
            }
        }

        return json_encode($donneeModifierUnique);     
    }

    

    /* fiche 129 */
    /**
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifiée
     * @author faniry
     * @version 2.1.1 
     */
    /* fiche 170 */
    public function arr_comparePseudo($arr1, $arr2, $role_user){
        $arr2['nature'] = $arr2['nature'] ?? null;
        $arr2['noPatient'] = $arr2['noPatient'] ?? ($arr2['no_patient'] ?? '');
        $arr2['codeEtude'] = $arr2['codeEtude'] ?? ($arr2['code'] ?? '');
        $arr2['noCentre'] = $arr2['noCentre'] ?? ($arr2['no_centre'] ?? '');
        $arr2['date'] = $arr2['date'] ?? '';
        $arr2['cout'] = $arr2['cout'] ?? '';
        $arr2['lieu_depart'] = $arr2['lieu_depart'] ?? '';
        $arr2['lieu_arrivee'] = $arr2['lieu_arrivee'] ?? '';
        $arr2['distance_trajet'] = $arr2['distance_trajet'] ?? '';
        $arr2['numero_cheque'] = $arr2['numero_cheque'] ?? '';
        $arr2['duplicated-demand'] = $arr2['duplicated-demand'] ?? '';
        $arr2['duplicationComment'] = $arr2['duplicationComment'] ?? '';

        $nature2 = '';
        if (!empty($arr2['nature'])) {
            $nature1 = $this->nature->getById($arr2['nature']);
            if ($nature1) {
                $nature2 = $nature1->code;
            }
        }

        $donneeModifier = array();

        // NATURE
        $natureIdNew = trim((string)($arr2['nature'] ?? ''));
        $natureLabelNew = '';

        if ($natureIdNew !== '' && ctype_digit($natureIdNew)) {
            $natureNewObj = $this->nature->getById((int)$natureIdNew);
            if ($natureNewObj) {
                $natureLabelNew = $natureNewObj->code;
            }
        }

        $natureOldId = trim((string)($arr1['nature'] ?? ''));
        $natureOldLabel = '';

        if ($natureOldId !== '' && ctype_digit($natureOldId)) {
            $natureOldObj = $this->nature->getById((int)$natureOldId);
            if ($natureOldObj) {
                $natureOldLabel = $natureOldObj->code;
            }
        } else {
            $natureOldLabel = $natureOldId;
        }

        // Détermine si la nature a réellement changé
        $natureChanged = false;

        // Cas 1 : les deux sont des IDs numériques
        if ($natureOldId !== '' && $natureIdNew !== '' && ctype_digit($natureOldId) && ctype_digit($natureIdNew)) {
            $natureChanged = ((int)$natureOldId !== (int)$natureIdNew);
        } else {
            // Cas 2 : fallback sur les libellés
            $natureChanged = ((string)$natureOldLabel !== (string)$natureLabelNew);
        }

        // Sécurité supplémentaire : si les libellés sont identiques, on n’enregistre pas de modif
        if ($natureChanged && (string)$natureOldLabel !== (string)$natureLabelNew) {
            $modifierCurrent = array(
                'label1' => 'nature_of_expense',
                'label2' => 'changeto',
                'oldVal' => $natureOldLabel,
                'newVal' => $natureLabelNew
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        if ((string)$natureOldId !== (string)$natureIdNew) {
            $modifierCurrent = array(
                'label1' => 'nature_of_expense',
                'label2' => 'changeto',
                'oldVal' => $natureOldLabel,
                'newVal' => $natureLabelNew
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // NUM PATIENT
        if (($arr1['noPatient'] ?? '') !== $arr2['noPatient']) {
            $modifierCurrent = array(
                'label1' => 'num_patient',
                'label2' => 'changeto',
                'oldVal' => $arr1['noPatient'] ?? '',
                'newVal' => $arr2['noPatient']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // ETUDE
        if (($arr1['codeEtude'] ?? '') !== $arr2['codeEtude']) {
            $modifierCurrent = array(
                'label1' => 'study',
                'label2' => 'changeto',
                'oldVal' => $arr1['codeEtude'] ?? '',
                'newVal' => $arr2['codeEtude']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // NUM CENTRE
        if (($arr1['noCentre'] ?? '') !== $arr2['noCentre']) {
            $modifierCurrent = array(
                'label1' => 'num_center',
                'label2' => 'changeto',
                'oldVal' => $arr1['noCentre'] ?? '',
                'newVal' => $arr2['noCentre']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // DATE
        if (($arr1['date'] ?? '') !== $arr2['date']) {
            $modifierCurrent = array(
                'label1' => 'date_visit',
                'label2' => 'changeto',
                'oldVal' => $arr1['date'] ?? '',
                'newVal' => $arr2['date']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // COUT
        if (($arr1['cout'] ?? '') !== $arr2['cout']) {
            $modifierCurrent = array(
                'label1' => 'total_cost_including_tax',
                'label2' => 'changeto',
                'oldVal' => $arr1['cout'] ?? '',
                'newVal' => $arr2['cout']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // LIEU DE DEPART
        if (($arr1['lieu_depart'] ?? '') !== $arr2['lieu_depart']) {
            $modifierCurrent = array(
                'label1' => 'lieu_depart',
                'label2' => 'changeto',
                'oldVal' => $arr1['lieu_depart'] ?? '',
                'newVal' => $arr2['lieu_depart']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // LIEU D'ARRIVEE
        if (($arr1['lieu_arrivee'] ?? '') !== $arr2['lieu_arrivee']) {
            $modifierCurrent = array(
                'label1' => 'lieu_arrivee',
                'label2' => 'changeto',
                'oldVal' => $arr1['lieu_arrivee'] ?? '',
                'newVal' => $arr2['lieu_arrivee']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // DISTANCE TRAJET
        if (($arr1['distance_trajet'] ?? '') !== $arr2['distance_trajet']) {
            $modifierCurrent = array(
                'label1' => 'distance_trajet',
                'label2' => 'changeto',
                'oldVal' => $arr1['distance_trajet'] ?? '',
                'newVal' => $arr2['distance_trajet']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // NB CV
        if (isset($arr2['nb_cv'])) {
            $nb_cv1 = $this->baremekmcv_model->getById($arr1['id_nb_cv'] ?? null);
            $nb_cvold = '';
            if ($nb_cv1) {
                $nb_cvold = $nb_cv1->nombre_cheveaux;
            }

            $nb_cv2 = $this->baremekmcv_model->getById($arr2['nb_cv']);
            $nb_cvnew = '';
            if ($nb_cv2) {
                $nb_cvnew = $nb_cv2->nombre_cheveaux;
            }

            if (($arr1['id_nb_cv'] ?? '') !== $arr2['nb_cv']) {
                $modifierCurrent = array(
                    'label1' => 'choose_the_number_of_horses',
                    'label2' => 'changeto',
                    'oldVal' => $nb_cvold,
                    'newVal' => $nb_cvnew
                );
                array_push($donneeModifier, $modifierCurrent);
            }
        }

        // NUMERO FACTURE / CHQ
        if (($arr1['numero_cheque'] ?? '') !== $arr2['numero_cheque']) {
            $modifierCurrent = array(
                'label1' => 'num_fact',
                'label2' => 'changeto',
                'oldVal' => $arr1['numero_cheque'] ?? '',
                'newVal' => $arr2['numero_cheque']
            );
            array_push($donneeModifier, $modifierCurrent);
        }

        // TYPE VISITE
        if (isset($arr2['type_visite'])) {
            $typ_v1 = $this->typedeVisite->getById($arr1['idTypeVisite'] ?? null);
            $typ_vold = "";
            if ($typ_v1) {
                $typ_vold = $typ_v1->nomVisite;
            }

            $typ_vnew = "";
            $typ_v2 = $this->typedeVisite->getById($arr2['type_visite']);
            if ($typ_v2) {
                $typ_vnew = $typ_v2->nomVisite;
            }

            if ((($arr1['idTypeVisite'] ?? null) !== $arr2['type_visite']) && (($arr1['idTypeVisite'] ?? null) != null || $arr2['type_visite'] != null)) {
                $modifierCurrent = array(
                    'label1' => 'type_visite',
                    'label2' => 'changeto',
                    'oldVal' => $typ_vold,
                    'newVal' => $typ_vnew
                );
                array_push($donneeModifier, $modifierCurrent);
            }
        }

        // DOUBLON
        $oldDuplicated = $arr1['duplicated-demand'] ?? '';
        $newDuplicated = $arr2['duplicated-demand'] ?? '';

        $valuesOff = array('', null, 'off', 0, '0', false);

        if (in_array($oldDuplicated, $valuesOff, true)) {
            $oldDuplicated = '';
        }
        if (in_array($newDuplicated, $valuesOff, true)) {
            $newDuplicated = '';
        }

        if ($oldDuplicated !== $newDuplicated) {
            array_push($donneeModifier, [
                'label1' => 'duplicated-demand',
                'label2' => 'changeto',
                'oldVal' => $oldDuplicated,
                'newVal' => $newDuplicated
            ]);
        }

        if($arr1['beneficiary_category'] !== $arr2['beneficiary_category']){
            array_push($donneeModifier,[
                'label1'=>'beneficiary_category',
                'label2'=>'changeto',
                'oldVal'=>$arr1['beneficiary_category'],
                'newVal'=>$arr2['beneficiary_category']
            ]);
        }

        return json_encode($donneeModifier);
        // COMMENTAIRE DOUBLON
        $oldDupComment = $arr1['duplicationComment'] ?? '';
        $newDupComment = $arr2['duplicationComment'] ?? '';

        if ($oldDupComment !== $newDupComment) {
            array_push($donneeModifier, [
                'label1' => 'duplicationComment',
                'label2' => 'changeto',
                'oldVal' => $oldDupComment,
                'newVal' => $newDupComment
            ]);
        }

        $donneeModifierUnique = array();
        $alreadySeen = array();

        foreach ($donneeModifier as $item) {
            $signature = ($item['label1'] ?? '') . '|' . ($item['oldVal'] ?? '') . '|' . ($item['newVal'] ?? '');
            if (!in_array($signature, $alreadySeen, true)) {
                $alreadySeen[] = $signature;
                $donneeModifierUnique[] = $item;
            }
        }


        return json_encode($donneeModifierUnique);
    }





    /**
     * Affiche toutes les informations de la demande concernée en statut "nouvelle" donc à verifer ou à refuser
     * Mettre à jour les informations de la demande concernée et son statut ? vérifiée ou refusée suivi d'envoi d'email de notification 
     * @param number $id
     * @author Elia -Lalaina
     * @version 1.1.3
     */
    public function verifier(int $id = 0) {
        
        $data = $this->data;
        
        $getDemande = $this->demande->getById($id);
        if ($getDemande->idNature) {
            $typeVisites = $this->etude->getTypeVisitesForNature($getDemande->idNature, $getDemande->idEtude);
            $data['typeVisites'] = $typeVisites;
        } else {
            $data['typeVisites'] = [];  
        }
        
        $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
        $date_v=explode("/",$getDemande->date);
        $annee=0;
        if (count($date_v)!=0) {
            $annee = $date_v[2];
        }
        $data["chevauxDemande"] = $this->baremekmcoefficient_model->getcoutById_nb_cvAnnee($getDemande->id_nb_cv,$annee);
        $data['demande'] = $getDemande;
        $cout_kmVP= $getDemande->cout_kmVP;
        $demandes_data = $this->Audittrail->getByDemande($id);
        $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['etude'] = $this->etude->getAllEtudes();

        $costs = $this->etude->getNaturesForEtude($getDemande->idEtude);
        $data["parametrages"] = $costs;
        $data['natureDemandeId'] = $getDemande->idnature;
            $parametragepj = $this->parametrageetude->getByNature($getDemande->idnature,$getDemande->idEtude);
            $data["parametragespj"] = !empty($parametragepj) ? $parametragepj[0] : null;

        //recuperation etude rataché à la demande ajouter by Bruce 07022022
        $data["etudeDemande"] = $this->etude->getById($getDemande->idEtude);

        /* fiche 145 */
        $data["codepays"] = $this->code_Pays->getAllCode();
        $data["paysConditions"] = [];
            foreach ($data["codepays"] as $pays) {
                $data["paysConditions"][$pays['id']] = [
                    'nombre_BIC' => $pays['nombre_BIC'],
                    'nombre_RIB' => $pays['nombre_RIB'],
                    'nombre_Tel' => $pays['nombre_Tel'],
                    'symbole_RIB' => $pays['symbole_RIB']
                ];
            }
        // les infos sur les suivi des statut et comentaite 
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
        $verificateur ="";
        $editeur ="";
        $description ="";
        $date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
        $forLaboComment ="";
        
        foreach($demandes_data as $info){
            
            $id_demande = $info->id_demande;
            switch ($info->action) {
                
                case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom.' '.$info->nom;
                    $date_edit = $info->date_modif;
                    $description = $info->description;
                   
                    break;
                    
                case 'CHECK_REQUEST':
                        $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        
                        break;
            }
            
        }
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'editeur' => $editeur,
            'verificateur' => $verificateur,
            'description' => $description,
            'date_verification' => $date_verification,
            'date_edit' => $date_edit,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'forLaboComment' => $forLaboComment// ajout commentaire ? l'attention du labo ( code ER)
        );
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        
        //Si le demandeur est un tiers 06102021
        $con1['returnType'] = 'single';
        $con1['conditions'] = array(
            'id'=>$getDemande->id_user
        );
        $UserT = $this->user->getRows($con1); 
        $data['usr'] = $UserT;

        // Definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
        $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;
        $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
        $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
        $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
        $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
            return $part !== $reverse_name_parts[0];
        })) : $data["demande"]->payment_firstname;
        $data['payment_lastname'] = $this->is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
        $data['payment_firstname'] = $this->is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;
        $this->load->view('demandes/checkDevise', $data);
        
        // DEBUT TRAITEMENT DE MISE A JOUR**************************
        if(isset($_POST["formSubmit"]))
        { 
            //ajout controle de doublon
            $dataCherchDoublon = [];
            $noCentre_         = $this->input->post('noCentre');
            $noPatient_         = $this->input->post('noPatient');
            $idEtude_           = $this->input->post('idEtude');
            $nature_            = $this->input->post('nature');
            $date_              = $this->input->post('date');
            $cout_              = $this->input->post('cout');  
                 
            if($this->input->post('no_centre')!="" && $this->input->post('no_centre')!=null)
            {
                $noCentre_=$this->input->post('no_centre');
                
            }
            if($this->input->post('no_patient')!="" && $this->input->post('no_patient')!=null)
            {
                $noPatient_=$this->input->post('no_patient');
            }
                        
            if($this->input->post('code')!="" && $this->input->post('code')!=null)
            {
                $idEtude_=$this->input->post('code');
            }

            $is_duplicated = $this->input->post('duplicated-demand') == 'on';
            $double = [];
            $dataCherchDoublon = [
                'noCentre'          => $noCentre_,
                'noPatient'         => $noPatient_,
                'idEtude'           => intval($idEtude_),
                'nature'            => $nature_,
                'date'              => $date_,
                'cout'              => floatval($cout_),
                'id'                => $id
            ];
                
            if (intval($idEtude_) == 183) {
                if (isset($_POST['accompagnateur'])){
                     $dataCherchDoublon['accompagnateur'] = isset($_POST['accompagnateur']) ? 1 : 0;
                }
            }

            // plus besoin de vérifier le doublon si c'est déjà marqué par l'utilisateur
            if(!$is_duplicated){
                $double = intval($idEtude_) == 183 
                    ? $this->demande->getDoublonVerificationValidationida205($dataCherchDoublon)
                    : $this->demande->getDoublonVerificationValidation($dataCherchDoublon);
            }

             if (count($double)==0) {
                $config = array(
                    'upload_path' => "./documents/",
                    'allowed_types' => "gif|jpg|png|jpeg|pdf",
                    'overwrite' => TRUE,
                    'max_size' => "8000000"
             );
            $this->load->library('upload', $config);
               
                // extraire l' initiale patient
				$nom ="";
				$prenom ="";
            if ($this->input->post('nom') != ""){
                $nom = strip_tags($this->input->post('nom'));
            }
            if ($this->input->post('prenom') != ""){
                $prenom = strip_tags($this->input->post('prenom'));
            }
            $initialesPatient ="";
            if ($prenom != "" && $nom != ""){
                $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
            }
            
            // uploader le RIB
            $resultat_insertion_rib='';
                if (!empty($_FILES["ribToDropboxPatient"]["name"])) {
                    $target_dir = "documents/rib/";

                    $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                    $filename = "RIB_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;
                    $target_file = $target_dir . $filename;
                    //à commenter pour tester 
                    move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);

                    //test si PJ envoyé ajouter by Bruce 12112021
                    if (!file_exists($target_file)) {
                        $resultat_insertion_rib = trans('pjrib_non_envoye') . pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                    }

                    $ribUpload = $filename;
                } else {
                    $ribUpload = $getDemande->ribUpload;
                }

                // uploader la PJ
                $resultat_insertion_pj = '';
                if (!empty($_FILES["depenses_justificatif"]["name"])) {
                    $target_dir = "documents/";

                    $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                    //filename modifier by Bruce 12112021
                    $nomfichier = "PJ_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;

                    $target_file = $target_dir . $nomfichier;

                    move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);

                    //test si PJ envoyé ajouter by Bruce 12112021
                    if (!file_exists($target_file)) {
                        $resultat_insertion_pj = trans('pj_non_envoye') . pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                    }
                    $justificatif = $nomfichier;
                } else {
                    $justificatif = $getDemande->justificatif;
                }

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;

                $old_values = [
                    'noCentre'          => $getDemande->noCentre,
                    'noPatient'         => $getDemande->noPatient,
                    'codeEtude'         => $getDemande->codeEtude,
                    'nature'            => $getDemande->idnature,
                    'date'              => $getDemande->date,
                    'cout'              => $getDemande->cout,
                    'lieu_depart'       => $getDemande->lieu_depart,
                    'lieu_arrivee'      => $getDemande->lieu_arrivee,
                    'distance_trajet'   => $getDemande->distance_trajet,
                    'nb_cv'             => $getDemande->nb_cv,
                    'id_nb_cv'          => $getDemande->id_nb_cv,
                    'beneficiary_category' => $getDemande->beneficiary_category,
                    'numero_cheque'     => $getDemande->numero_cheque,
                    'idTypeVisite'      => $getDemande->idTypeVisite,
                    'duplicated-demand' => $getDemande->is_duplicated_by_admin || $getDemande->is_duplicated === "1" ? "on" : "off",
                    'duplicationComment'=> $getDemande->duplicationComment === null ? '' : $getDemande->duplicationComment,
                    /* fiche 145 */
                    'idcodepays'    => $getDemande->id_code_pays,
                    'idTypeVisite'      => $getDemande->idTypeVisite
                ];
                if (!$data["auth_user_is_pseudonymized"]) {
                    $simple_admin_values = [
                        'initialesPatient'  => $getDemande->initialesPatient,
                        'nom_patient'               => $getDemande->nom,
                        'prenom_patient'            => $getDemande->prenom,
                        'typePaiement'      => $getDemande->typePaiement,
                        'nomPaiement'       => $getDemande->nomPaiement,
                        'payment_lastname'  => $getDemande->payment_lastname,
                        'payment_firstname' => $getDemande->payment_firstname,
                        'adressePaiement'   => $getDemande->adressePaiement,
                        'paysPaiement'      => $getDemande->paysPaiement,
                        'villePaiement'     => $getDemande->villePaiement,
                        'codepostalPaiement'=> $getDemande->codepostalPaiement,
                        'ruePaiement'       => $getDemande->ruePaiement,
                        'emailPaiement'     => $getDemande->emailPaiement,
                        'telephonePaiement' => $getDemande->telephonePaiement,
                        'ribPaiement'       => $getDemande->ribPaiement,
                        'bicPaiement'       => $getDemande->bicPaiement,
                        'name_bankPaiement' => $getDemande->name_bankPaiement,
                        'ribUpload'         => $getDemande->ribUpload,
                        /* fiche 145 */
                        'idcodepays'    => $getDemande->id_code_pays,
                        'justificatif'      => $getDemande->justificatif
                    ];
                    $old_values = array_merge($simple_admin_values, $old_values);
                } 
                
                $accompagnateur = 0;
                if (isset($_POST['accompagnateur'])) {
                    $accompagnateur = 1;
                }
                // liberer la valeur porst submit avant  de les envoyer aux parametre du model
                unset($_POST["formSubmit"]);

                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id' => $this->session->userdata('userId')));
                [$beneficiary_category,$payment_lastname, $payment_firstname] = $this->getBeneficiaryCategoryAndName();
                if (
                    ($data["auth_user_is_pseudonymized"] && $type_user_demande === "P")
                    || ($data["auth_user_is_pseudonymized"] && ($type_user_demande === "C" && $type_demande == "PATIENT"))
                ) {
                    $detail_modifaudit = $this->arr_comparePseudo($old_values, $_POST, $user['role']);
                } else {
                    $detail_modifaudit = $this->arr_compare1($old_values, $_POST, $user['role']);
                }

                // stockage des statistiques vérificateur
                $stat_verificateur_id = $this->storeStat($old_values);
                if($stat_verificateur_id === null){
                    $this->session->set_flashdata('error_msg', array("msg" => trans('error_processing_verification')));
                    redirect($this->uri->uri_string());
                }

                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
                    'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'detail_modif'  => $detail_modifaudit
                );

                // DEBUT TRAITMENT DEU STATISTIQUE D'ERREUR
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d');
                list($year, $month, $day) = explode("-", $resultNow);
                $i = 0;

                $user_role = $users["role"];
                if (in_array($user_role, ["checker"])) { // si l'utisateur connecte est un verificateur on va calculer le statistique
                    $con['returnType'] = 'single';
                    $con['conditions'] = array(
                        'id_patient' => $users['id'],
                        'mois' => $month,
                        'annee' => $year,
                    );
                    $checkLogin = $this->StatP->getRows($con);
                    if ($checkLogin) {
                        $row = $this->db->get_where('stat_patient', array('id_patient' => $users['id'], 'mois' => $month, 'annee' => $year))->row();
                        $data = (array) $row;
                        $iD = $data['id'];
                        $nb_demande = $data['nb_demande'];
                        $nb_corrige = $data['nb_corrige'];
                        if (empty($datas['description'])) {
                            $nb_demande++;
                        } else {
                            $nb_corrige++;
                            $nb_demande++;
                        }

                        $this->StatP->updateStatP($iD, $nb_demande, $nb_corrige);
                    } else { //else $checkLogin
                        if (empty($datas['description'])) {
                            $datast = array(
                                'id_patient' => $users['id'],
                                'mois' => $month,
                                'annee' => $year,
                                'nb_demande'   => $i + 1,
                                'nb_corrige'   => $i,
                            );
                        } else {
                            $datast = array(
                                'id_patient' => $users['id'],
                                'mois' => $month,
                                'annee' => $year,
                                'nb_corrige'   => $i + 1,
                                'nb_demande'   => $i + 1,
                            );
                        }
                        $this->StatP->insertStatP($datast);
                    }
                }

                //insertion de l'audit trail
                if (!empty(json_decode($datas['detail_modif']))) {
                    $this->Audittrail->insertData($datas);
                }
                //accompagnateur  : la nature de d?pense est pour  l'accompgnateur (code de ER)
                $accompagnateur = 0;
                if (isset($_POST['accompagnateur'])) {
                    $accompagnateur = 1;
                }

                // mise ? jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif, $initialesPatient, "", $accompagnateur, "", "");
                //initialisation nom et prenom ajouter by Bruce 12112021
                $nom = "";
                $prenom = "";
                // extraire l' initiale patient
                if ($this->input->post('nom') != "" && $this->input->post('nom') != null) {
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != "" && $this->input->post('prenom') != null) {
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient = "";
                if ($prenom != "" && $nom != "" && $prenom != " " && $nom != " ") {
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                // ajout indicateur pour la nature de depense des accompagnteurs
                $accompagnateur = 0;
                if (isset($_POST['accompagnateur'])) {
                    $accompagnateur = 1;
                }
                // mise ? jour de la demande (les rib et pj)
                $this->demande->updatePJ($id, $ribUpload, $justificatif, $initialesPatient, "", $accompagnateur, "", "");

                //mise � jours info patient pendant la verification d'une demande 04112021
                $noCentre          = $this->input->post('noCentre');
                $noPatient         = $this->input->post('noPatient');
                $idEtude           = $this->input->post('idEtude');
                $noms               = $this->input->post('nom');
                $prenoms            = $this->input->post('prenom');

                if (in_array($user['role'], ['administrator', 'checker', 'administratorpseudo', 'checkerpseudo'])) {
                    if ($this->input->post('no_centre') != "" && $this->input->post('no_centre') != null) {
                        $noCentre = $this->input->post('no_centre');
                    }
                    if ($this->input->post('no_patient') != "" && $this->input->post('no_patient') != null) {
                        $noPatient = $this->input->post('no_patient');
                    }

                    if ($this->input->post('code') != "" && $this->input->post('code') != null) {
                        $idEtude = $this->input->post('code');
                    }
                    //nom et prenom patient devient modifiable si le demandeur est tiers 04112021
                    if (isset($user['type_user']) == 'T') {

                        if ($this->input->post('nom_patient') != "" && $this->input->post('nom_patient') != null) {
                            $noms = $this->input->post('nom_patient');
                        }
                        if ($this->input->post('prenom_patient') != "" && $this->input->post('prenom_patient') != null) {
                            $prenoms = $this->input->post('prenom_patient');
                        }
                    }
                }
                if ($prenoms != "" && $noms != "") {
                    $initialesPatient = ucfirst($prenoms[0]) . ucfirst($noms[0]);
                }
                // ajout code Etude, num patient, num centre, initiales patient pour �tre mis � jour by Lalaina 24092021
                $type_visite = null;
                if ($this->input->post('type_visite') != "" && $this->input->post('type_visite') != null) {
                    $type_visite = $this->input->post('type_visite');
                }
                $dataUpdate = array(
                    'noCentre'          => $noCentre,
                    'noPatient'         => $noPatient,
                    'idEtude'           => $idEtude,
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'beneficiary_category' => $beneficiary_category,
                    'nom'               => $noms,
                    'prenom'            => $prenoms,
                    'initialesPatient'  => $initialesPatient,
                    'payment_lastname'  => $payment_lastname,
                    'payment_firstname' => $payment_firstname,
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'paysPaiement'   => $this->input->post('paysPaiement'),
                    'villePaiement'   => $this->input->post('villePaiement'),
                    'codepostalPaiement'   => $this->input->post('codepostalPaiement'),
                    'ruePaiement'   => $this->input->post('ruePaiement'),
                    'bicPaiement'   => $this->input->post('bicPaiement'),
                    'name_bankPaiement'   => $this->input->post('name_bankPaiement'),
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    /* fiche 145 */
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'idcodepays'       => $this->input->post('idcodepays'),

                    'nature'            => $this->input->post('nature'),
                    'date'              => $this->input->post('date'),
                    'cout'              => $this->input->post('cout'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    'idTypeVisite'      => $type_visite,
                    'id_nb_cv'             => $this->input->post('nb_cv'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                    'verificatorComment' => $this->input->post('verificatorComment'),
                    'accompagnateur'    => $accompagnateur,
                    'dateTreatment'         => date("d/m/Y"),
                    'forLaboComment' => $this->input->post('forLaboComment'), //ajout commentaire ? l'attention du labo (code de ER)
                    'is_duplicated' => $is_duplicated ? 1 : 0,
                    'duplicationComment'     => $this->input->post('duplicationComment') === "" 
                        ? ($is_duplicated ? "N/A" : "") 
                        : $this->input->post('duplicationComment'),
                    'stat_verificateur_id' => $stat_verificateur_id,
                );

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;

                if (($data["auth_user_is_pseudonymized"] && $type_user_demande === "P") || ($data["auth_user_is_pseudonymized"] && ($type_user_demande === "C" && $type_demande == "PATIENT"))) {

                    // Si l'utilisateur a un rôle pseudonymisé, ne mettre à jour que ces champs spécifiques
                    $dataUpdate = array(
                        'noCentre'          => $noCentre,
                        'noPatient'         => $noPatient,
                        'idEtude'           => $idEtude,
                        'beneficiary_category' => $beneficiary_category,
                        'nature'           => $this->input->post('nature'),
                        'date'             => $this->input->post('date'),
                        'cout'             => $this->input->post('cout'),
                        'numero_cheque'    => $this->input->post('numero_cheque'),
                        'distance_trajet'   => $this->input->post('distance_trajet'),
                        'id_nb_cv'             => $this->input->post('nb_cv'),
                        'lieu_depart'       => $this->input->post('lieu_depart'),
                        'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                        'verificatorComment' => $this->input->post('verificatorComment'),
                        'idTypeVisite'      => $type_visite,
                        'is_duplicated' => $is_duplicated ? 1 : 0,
                        'forLaboComment' => $this->input->post('forLaboComment'),
                        'duplicationComment'     => $this->input->post('duplicationComment') === "" 
                            ? ($is_duplicated ? "N/A" : "") 
                            : $this->input->post('duplicationComment')
                    );
                }
                
                $this->demande->updateDemande($id, $dataUpdate);


                $LesModification = "";

                $dates       = new DateTime('now');
                $resultNow  = $dates->format('Y-m-d H:i:s');
                $users      = $this->user->getRows(array('id' => $this->session->userdata('userId')));

                //Commentaire v&eacute;rificateur
                $verificatorComment = $this->input->post('verificatorComment') === "" ? "N/A" : $this->input->post('verificatorComment');
                //Commentaire? l'attention du labo
                $forLaboComment = $this->input->post('forLaboComment') === "" ? "N/A" : $this->input->post('forLaboComment');
                /* fiche 041 */
                $currentStatut = $this->demande->getStatut($id);
                switch ($this->input->post('statut')) {
                    /* fiche 041 */
                    case 'verified':
                        if (in_array($currentStatut, ['NEW', 'EN_ATTENT_VERIF'])) {
                            $modifierCurrent = array(array(
                                'label1' => 'statut',
                                'label2' => 'changeto',
                                'oldVal' => $currentStatut,
                                'newVal' => $is_duplicated ? "REJECTED" : "CHECKED"
                            ));
                        }

                        $datas = array(
                            'id_user'       => $users['id'],
                            'id_demande'    => $id,
                            'mail'          => $users['email'],
                            'pseudo'        => $users['name'],
                            'prenom'        => $users['username'],
                            'action'        => 'CHECK_REQUEST',
                            'date_modif'    => $resultNow,
                            'role'          => $users['role'],
                            'ip'            => $this->getClientIpServer(),
                            'detail_modif'   => json_encode($modifierCurrent),
                            'verificatorComment'   => $verificatorComment,
                            'duplicationComment' => $this->input->post('duplicationComment') === "" ? "N/A" : $this->input->post('duplicationComment')
                        );
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->verifyDemande1($id, $is_duplicated ? "REJECTED" : "CHECKED");

                        //insertion alert non envoie rib ajouter by Bruce 12112021
                        $status_file_msg = array();
                        if ($resultat_insertion_rib != '') {
                            $status_file_msg['msg_rib'] = "|" . $resultat_insertion_rib;
                        }
                        if ($resultat_insertion_pj != '') {
                            $status_file_msg['msg_pj'] = "|" . $resultat_insertion_pj;
                        }
                        if (count($status_file_msg) != 0) {
                            $this->session->set_flashdata('status_file_msg', $is_duplicated ? trans("rejected_for_duplicate") : $status_file_msg);
                        }
                        redirect($is_duplicated ? 'dashboard/rejected' : 'dashboard/checked');
                        break;
                    case 'refused':
                        //$LesModification .= "Statut <b>" .trans('NEW'). " </b> " .trans('changeto'). " <b> " .trans('refused'). "</b> <br>";
                        /* fiche 041 */
                        if (in_array($currentStatut, ['NEW', 'EN_ATTENT_VERIF'])) {
                            $modifierCurrent = array(array(
                            'label1' => 'statut',
                            'label2' => 'changeto',
                            'oldVal' => $currentStatut,
                            'newVal' => 'REJECTED'
                            ));
                        }
                        $datas = array(
                            'id_user'               => $users['id'],
                            'id_demande'            => $id,
                            'mail'                  => $users['email'],
                            'pseudo'                => $users['name'],
                            'prenom'                => $users['username'],
                            'action'                => 'REFUSE_REQUEST',
                            'date_modif'            => $resultNow,
                            'role'                  => $users['role'],
                            'ip'                    => $this->getClientIpServer(),
                            //'description'           => $LesModification,
                            'detail_modif'   => json_encode($modifierCurrent),
                            'duplicationComment' => $this->input->post('duplicationComment') === "" ? "N/A" : $this->input->post('duplicationComment')
                        );


                        //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                        $roler = $users['role'];
                        $nomr = $users['name'];
                        $this->demande->updateRefus($id, $roler, $nomr);
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->rejectDemandeChecker($id, date("d/m/Y"), $_POST['verificatorComment']);

                        // envoi mail de notification au patient : email du paiement et email demandeur de la demande refus?e 

                        $sDestinataire = $this->input->post('emailPaiement');
                        $sExpediteur = $this->config->item('from_email');
                        $SujetMail = trans('mail_subject');



                        $sMsgNotification =   utf8_encode(trans('hello'));
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= str_replace("%s", $id, trans('mail_notification_refus1'));
                        $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2'));
                        $sMsgNotification .= "\r\n";
                        //suppression utf8_encode pour les commentaires saisies 30/07/2021
                        $sMsgNotification .= str_replace("%s", $verificatorComment, trans('mail_notification_refus3'));
                        $sMsgNotification .= "\r\n";

                        $sMsgNotification .= utf8_encode(trans('more_info'));

                        $sMsgNotification .= "\r\n";
                        $lien_confirm = "https://remboursement.pharmaspecific.com/";
                        $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= trans('mail_inscription4');

                        $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);

                        $status_msg = array("msg" => "|" . trans('msg_after_refused_request'));
                        $this->session->set_flashdata('status_msg', $status_msg);
                        redirect("dashboard/rejected");
                        break;
                        /* fiche 041 */
                        case 'en_attent_verif':
                        $modifierCurrent = array(array(
                            'label1' => 'statut',
                            'label2' => 'changeto',
                            'oldVal' => 'NEW',
                            'newVal' => $is_duplicated ? "REJECTED" : "EN_ATTENT_VERIF"
                        ));
                        $datas = array(
                            'id_user'               => $users['id'],
                            'id_demande'            => $id,
                            'mail'                  => $users['email'],
                            'pseudo'                => $users['name'],
                            'prenom'                => $users['username'],
                            'action'                => 'EN_ATTENT_VERIFVERIF',
                            'date_modif'            => $resultNow,
                            'role'                  => $users['role'],
                            'ip'                    => $this->getClientIpServer(),
                            'detail_modif'   => json_encode($modifierCurrent),
                            'verificatorComment'   => $verificatorComment,
                            'duplicationComment' => $this->input->post('duplicationComment') === "" ? "N/A" : $this->input->post('duplicationComment')
                        );
                        
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->verifyDemandeattente($id, $is_duplicated ? "REJECTED" : "EN_ATTENT_VERIF");

                        redirect("dashboard");
                        break;
                }
            } else {
                $statu_msg = array(
                    "msg" => " | " . 'Cette modification est en doublon avec une autre demande'
                );
                $this->session->set_flashdata('doublon_msg', $statu_msg);
                redirect($this->uri->uri_string());
            }
        } // FIN TRAITEMENT DE MISE A JOUR**********************************************s

    }

    private function getBeneficiaryCategoryAndName(): array {
        // calculer le nom paiement ici car on en a besoin pour l'audittrail
        // on en aura également besoin en bas pour les données du patient
        $beneficiary_category = $this->input->post('beneficiary_category');
        [$payment_lastname, $payment_firstname] = $beneficiary_category === "personne" 
            ? [$this->input->post('tierName'), $this->input->post('tierFirstName')] 
            : [$this->input->post('tierCompanyName'), ""];
        // modifier nomPaiement dans $_POST pour pouvoir l'utiliser dans les comparaisons
        $_POST["payment_lastname"] = $payment_lastname;
        $_POST["payment_firstname"] = $payment_firstname;
        $_POST["beneficiary_category"] = $beneficiary_category;
        return [$beneficiary_category, $payment_lastname, $payment_firstname];
    }

    /**
     * Stocke les statistiques de modifications effectuées par un vérificateur
     */
    private function storeStat(array $old_values, bool $verificator = true): ?int {
        try {
            $user_id = (int)$this->session->userdata('userId');
            $modified_fields = array_keys(array_filter($old_values, function ($value,$key) {
                return array_key_exists($key, $this->input->post()) && $value !== $this->input->post($key);
            }, ARRAY_FILTER_USE_BOTH));
            if($verificator){
                $data = [ 
                    "champs_modifies" => implode(",", $modified_fields),
                    "id_verificateur" => $user_id
                ];
                return $this->StatV->insertStatV($data);
            }
            
            $data = [ 
                "modified_fields" => implode(",", $modified_fields),
                "validator_id" => $user_id 
            ];
            return $this->ValidatorStat->insert($data);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Affiche toutes les informations de la demande d'un patient 
     * Mettre à jour les informations de la demande d'un patient dans le cas ou le statut est refusé et deviendra "à verifier" 
     * @param number $id
     * @author Elia -Lalaina
     * @version 2.1
     */
    public function viewcomment($id){
            $data = $this->data;
            
            $demandes_data = $this->Audittrail->getByDemande($id);
            $getDemande = $this->demande->getById($id);

            /* fiche 104 */
                if ($getDemande->idNature) {
                    $typeVisites = $this->etude->getTypeVisitesForNature($getDemande->idNature, $getDemande->idEtude);
                    $data['typeVisites'] = $typeVisites;
                } else {
                    $data['typeVisites'] = [];  
                }
            /* fiche 104 */
            
                $costs = $this->etude->getNaturesForEtude($getDemande->idEtude);
                //echo json_encode($costs);
                $data["parametrages"] = $costs;
                $data['natureDemandeId'] = $getDemande->idnature;
                // echo ($natureDemandeId);
                $parametragepj = $this->parametrageetude->getByNature($getDemande->idnature,$getDemande->idEtude);
                
                if (count($parametragepj)!=0) {
                    $data["parametragespj"] = $parametragepj[0];
                }


            
            $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
            $date_v=explode("/",$getDemande->date);
            $annee=0;
            if (count($date_v)!=0) {
                $annee = $date_v[2];
            }
            $data["chevauxDemande"] = $this->baremekmcoefficient_model->getcoutById_nb_cvAnnee($getDemande->id_nb_cv,$annee);
            $getDemande = $this->demande->getById($id);
            $cout_kmVP= $getDemande->cout_kmVP;
            $data['demande'] = $getDemande;

            $data["etudeDemande"] = $this->etude->getById($getDemande->idEtude);

            /* fiche 145 */
                $data["codepays"] = $this->code_Pays->getAllCode();
                $data["paysConditions"] = [];
                    foreach ($data["codepays"] as $pays) {
                        $data["paysConditions"][$pays['id']] = [
                            'nombre_BIC' => $pays['nombre_BIC'],
                            'nombre_RIB' => $pays['nombre_RIB'],
                            'nombre_Tel' => $pays['nombre_Tel'],
                            'symbole_RIB' => $pays['symbole_RIB']
                        ];
                    }

			$res = $this->Audittrail->detailAuditTrail($id);
            $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['detailsAudit'] = $res;
            $data['user'] = $user;
            $data['status'] = $this->demande_status;
            $data['demandeinfo']  = array(
                'id_demande' => $id
            );
            $id_demande =$id;
            $verificateur ="";
            $editeur ="";
            $date_edit = "";
            $description ="";
            $date_verification = "";
            $comment_verification = "";
            $date_labo = "";
            $comment_labo = "";
            $date_validation = "";
            $comment_validation ="";
            
            foreach($demandes_data as $info){
                
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom. ' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->description;
                        break;
                    case 'CHECK_REQUEST':
                        $verificateur = $info->prenom. ' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        
                        break;
                    case 'SEND_LABO_REQUEST':
                        $date_envoi_labo = $info->date_modif;
                        $nom_envoie_labo = $info->prenom.' '.$info->nom;
                        break;
                    case 'VALIDATE_LABO_REQUEST':
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        $nom_valide_labo = $info->prenom.' '.$info->nom;
                        break;
                        //'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;' OR
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        break;
                        
                    case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        
                        break;
                    case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                        $nom_refus = $info->prenom. ' '.$info->nom;
                        $role = $info->role;
                        $mail = $info->mail;
                        $label_refus = $info->action;
                        $date_verification = $info->date_modif;
                        $verificateur = $info->prenom. ' '.$info->nom;
                        $comment_verification = $info->verificatorComment;
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        break;
                }
                
            }
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
                'verificateur' => $verificateur,
                'editeur' => $verificateur,
                'date_edit' => $date_edit,
                'description' => $description,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
               /* 'temppj'=> $temppj,
                'temprib'=> $temprib,
                'path'=>  $path*/
                
            );
            $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
            $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
             //Si le demandeur est un tiers 06102021
            $con1['returnType'] = 'single';
            $con1['conditions'] = array(
                'id'=>$getDemande->id_user
            );
            $UserT = $this->user->getRows($con1); 
            $data['usr'] = $UserT;
            if(isset($_POST["formSubmite"]))
            {
                $val = true ;
                $i = 3;
                $ii = $i+1;
                if ($val == true ) {
                    $config = array(
                        'upload_path' => "./documents/",
                        'allowed_types' => "gif|jpg|png|jpeg|pdf",
                        'overwrite' => TRUE,
                        'max_size' => "8000000"
                    );
                    $this->load->library('upload', $config);
                    $datas_patients = $this->session->userdata('dataPatient');
                   // $dataEtudes = $this->etude->getById($datas_patients['idEtude']);
                    
                    if(!empty($_FILES["ribToDropboxPatient"]["name"]))
                    {
                        $srcfile='documents/rib';
                        $dstfile='temp/rib';

                       $ribUpload = $this->input->post('nouveau-justificatifRib');
                    }
                    
                    else
                    {
                        $ribUpload = $getDemande->ribUpload;
                    }
                    if(!empty($_FILES["depenses_justificatif"]["name"]))
                    {
                        $srcfile='documents/';
                        $dstfile='temp/';
                       $justificatif = $this->input->post('nouveau-justificatif');
                    }
                    
                    else
                    {
                        $justificatif = $getDemande->justificatif;
                    }
                }
                
                $old_values = [
                        'noCentre'          => $getDemande->noCentre,
                        'noPatient'         => $getDemande->noPatient,
                        'codeEtude'         => $getDemande->codeEtude,
                        'nature'            => $getDemande->idnature,
                        'date'              => $getDemande->date,
                        'visite'            => $getDemande->visite,
                        'cout'              => $getDemande->cout,
                        'lieu_depart'       => $getDemande->lieu_depart,
                        'lieu_arrivee'      => $getDemande->lieu_arrivee,
                        'distance_trajet'   => $getDemande->distance_trajet,
                        'id_nb_cv'          => $getDemande->id_nb_cv,
                        'numero_cheque'    => $getDemande->numero_cheque,
                        'idTypeVisite'      => $getDemande->idTypeVisite,
                        'duplicated-demand'            => $getDemande->is_duplicated_by_admin === "1" || $getDemande->is_duplicated === "1" ? "on" : "off",
                        'duplicationComment'            => $getDemande->duplicationComment
                ];
                if (
                    !$data["auth_user_is_pseudonymized"]
                    || ($data["auth_user_is_pseudonymized"] && $type_user_demande === "C" && $type_demande == "TIER")
                ) {
                    $simple_admin_values = [
                        'initialesPatient'  => $getDemande->initialesPatient,
                        'nom_patient'               => $getDemande->nom,
                        'prenom_patient'            => $getDemande->prenom,
                        'typePaiement'      => $getDemande->typePaiement,
                        'nomPaiement'       => $getDemande->nomPaiement,
                        'payment_lastname'  => $getDemande->payment_lastname,
                        'payment_firstname' => $getDemande->payment_firstname,
                        'adressePaiement'   => $getDemande->adressePaiement,
                        'paysPaiement'      => $getDemande->paysPaiement,
                        'villePaiement'     => $getDemande->villePaiement,
                        'codepostalPaiement' => $getDemande->codepostalPaiement,
                        'ruePaiement'   => $getDemande->ruePaiement,
                        'bicPaiement'   => $getDemande->bicPaiement,
                        'name_bankPaiement' => $getDemande->name_bankPaiement,
                        'emailPaiement'     => $getDemande->emailPaiement,
                        'telephonePaiement' => $getDemande->telephonePaiement,
                        'ribPaiement'       => $getDemande->ribPaiement,
                        'ribUpload'         => $getDemande->ribUpload,
                        'justificatif'      => $getDemande->justificatif,
                    ];
                    $old_values = array_merge($old_values, $simple_admin_values);
                } 

                
                unset($_POST["formSubmite"]);
                
                
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
                    'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'detail_modif'  => $this->arr_compare2($old_values,$_POST,$UserT['type_user']),
                );

                [$beneficiary_category,$payment_lastname, $payment_firstname] = $this->getBeneficiaryCategoryAndName();

                if (!empty(json_decode($datas['detail_modif']))) { 
                    $this->Audittrail->insertData($datas);
                }
                if ($this->input->post('nom') != ""){
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != ""){
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient ="";
                if ($prenom != "" && $nom != ""){
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                $nomP =$this->input->post('nom');
                $prenomP=$this->input->post('prenom');
                if ($UserT['type_user']=="T") {
                    $nomP =$this->input->post('nom_patient');
                    $prenomP=$this->input->post('prenom_patient');
                }
                // ajout data update by bruce 17122021
                $dataUpdate = array(
                    
                    'noCentre'          => $this->input->post('noCentre'),
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'nom'               => $nomP,
                    'noPatient'         => $this->input->post('noPatient'),
                    'prenom'            => $prenomP,
                    'beneficiary_category' => $beneficiary_category,
                    'payment_lastname'       => $payment_lastname,
                    'payment_firstname' => $payment_firstname,
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'paysPaiement'   => $this->input->post('paysPaiement'),
                    'villePaiement'   => $this->input->post('villePaiement'),
                    'codepostalPaiement'   => $this->input->post('codepostalPaiement'),
                    'ruePaiement'   => $this->input->post('ruePaiement'),
                    'nature'            => $this->input->post('nature'),
                    /* fiche 104 */
                    'idTypeVisite'      => $this->input->post('type_visite'),
                    'is_duplicated' => $is_duplicated ? 1 : 0,
                    /* fiche 104 */
                    'id_nb_cv'             => $this->input->post('nb_cv'),
                    'date'              => $this->input->post('date'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                    'cout'              => $this->input->post('cout'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    /* fiche 145 */
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'idcodepays'       => $this->input->post('idcodepays'),

                    'bicPaiement'       =>$this->input->post('bicPaiement'),
                    'name_bankPaiement' =>$this->input->post('name_bankPaiement')
                );


                $this->demande->updateDemande1($id, $dataUpdate); // Mise à jour data update by bruce 17122021
                //accompagnateur
                $accompagnateur =0;
                if (isset($_POST['accompagnateur'])){
                    $accompagnateur =1;
                }
                
                // mise ? jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif,$initialesPatient,"",$accompagnateur,"","");
                
                
                
                $status_msg = array("msg" => "|" .trans('demande_update'));
                
                $this->session->set_flashdata('status_msg', $status_msg);
                
                redirect('dashboard');
            }

            // Definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
            $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
            $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;
            $data["demand_payment_type"] = $data["demande"]->typePaiement;
            $data["pseudonymize_demand"] = $this->is_user_pseudonymized && strtolower($data["demande"]->typePaiement) === "patient";
            $data["pseudonymize_demander"] = $this->is_user_pseudonymized && $data["demande"]->type_user === "P";
            $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
            $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
            $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
            $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
                return $part !== $reverse_name_parts[0];
            })) : $data["demande"]->payment_firstname;
            $data['payment_lastname'] = $this->is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
            $data['payment_firstname'] = $this->is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;

            $this->load->view('demandes/viewcomment', $data);
        } 
        
    /**
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donn?e modifiée
     * @author Lalaina
     * @version 1.1.3
     */
     public function arr_compare2($arr1, $arr2,$tupe_user){
            $nature1 = $this->nature->getById($arr2['nature']);
            $nature2 = $nature1->code;
            
            $donneeModifier=array();
            if($arr1['noCentre'] !== $arr2['noCentre']){
                $modifierCurrent=array(
                    'label1'=>'num_center',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['noCentre'],
                    'newVal'=>$arr2['noCentre']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['noPatient'] !== $arr2['noPatient']){
                $modifierCurrent=array(
                    'label1'=>'num_patient',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['noPatient'],
                    'newVal'=>$arr2['noPatient']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['nature'] !== $nature2){
                $modifierCurrent=array(
                    'label1'=>'nature_of_expense',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['nature'],
                    'newVal'=>$nature2
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['cout'] !== $arr2['cout']){
                $modifierCurrent=array(
                    'label1'=>'total_cost_including_tax',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['cout'],
                    'newVal'=>$arr2['cout']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            if($arr1['date'] !== $arr2['date']){
                $modifierCurrent=array(
                    'label1'=>'date_visit',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['date'],
                    'newVal'=>$arr2['date']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['typePaiement'] !== $arr2['typePaiement']){
                $modifierCurrent=array(
                    'label1'=>'type_paiement',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['typePaiement'],
                    'newVal'=>$arr2['typePaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }

            if($tupe_user=='T'){                    
                // NOM PATIENT
                if($arr1['nom_patientnom'] !== $arr2['nom_patient']){
                    $modifierCurrent=array(
                        'label1'=>'name',
                        'label2'=>'changeto',
                        'oldVal'=>$arr1['nom_patient'],
                        'newVal'=>$arr2['nom_patient']
                    );
                    array_push($donneeModifier,$modifierCurrent);
                
                }
                // PRENOM PATIENT
                if($arr1['prenom_patient'] !== $arr2['prenom_patient']){
                    $modifierCurrent=array(
                        'label1'=>'firstname',
                        'label2'=>'changeto',
                        'oldVal'=>$arr1['prenom_patient'],
                        'newVal'=>$arr2['prenom_patient']
                    );
                    array_push($donneeModifier,$modifierCurrent);
                
                }			
            
                if(isset($arr2['nomPaiement']) && $arr1['nomPaiement'] !== $arr2['nomPaiement']){
                    $modifierCurrent=array(
                        'label1'=>'payment_name',
                        'label2'=>'changeto',
                        'oldVal'=>$arr1['nomPaiement'],
                        'newVal'=>$arr2['nomPaiement']
                    );
                    array_push($donneeModifier,$modifierCurrent);
                }
                if(isset($arr2['payment_lastname']) && $arr1['payment_lastname'] !== $arr2['payment_lastname']){
                    $modifierCurrent=array(
                        'label1'=>'payment_name',
                        'label2'=>'changeto',
                        'oldVal'=>$arr1['payment_lastname'],
                        'newVal'=>$arr2['payment_lastname']
                    );
                    array_push($donneeModifier,$modifierCurrent);
                }

                if(isset($arr2['payment_firstname']) && $arr1['payment_firstname'] !== $arr2['payment_firstname']){
                    $modifierCurrent=array(
                        'label1'=>'payment_name',
                        'label2'=>'changeto',
                        'oldVal'=>$arr1['payment_firstname'],
                        'newVal'=>$arr2['payment_firstname']
                    );
                    array_push($donneeModifier,$modifierCurrent);
                }
            }
            
            if($arr1['adressePaiement'] !== $arr2['adressePaiement']){
                $modifierCurrent=array(
                    'label1'=>'payment_address',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['adressePaiement'],
                    'newVal'=>$arr2['adressePaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            
            if($arr1['codepostalPaiement'] !== $arr2['codepostalPaiement']){
                $modifierCurrent=array(
                    'label1'=>'codepostalPaiement',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['codepostalPaiement'],
                    'newVal'=>$arr2['codepostalPaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['emailPaiement'] !== $arr2['emailPaiement']){
                $modifierCurrent=array(
                    'label1'=>'email_address',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['emailPaiement'],
                    'newVal'=>$arr2['emailPaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
                //$donnee_modif  .= "- Email patient <b>".$arr1['emailPaiement']."</b>" .trans('changeto'). "<b>".$arr2['emailPaiement']."</b><br>";
            }
            
            if($arr1['telephonePaiement'] !== $arr2['telephonePaiement']){
                $modifierCurrent=array(
                    'label1'=>'payment_phone',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['telephonePaiement'],
                    'newVal'=>$arr2['telephonePaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            /* fiche 145 */
            if($arr1['ribPaiement'] !== $arr2['ribPaiement']){
                $modifierCurrent=array(
                    'label1'=>'RIB',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['ribPaiement'],
                    'newVal'=>$arr2['ribPaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['idcodepays'] !== $arr2['idcodepays']){
                $modifierCurrent=array(
                    'label1'=>'symboleRib',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['idcodepays'],
                    'newVal'=>$arr2['idcodepays']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['bicPaiement'] !== $arr2['bicPaiement']){
                $modifierCurrent=array(
                    'label1'=>'bicPaiement',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['bicPaiement'],
                    'newVal'=>$arr2['bicPaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
            
            if($arr1['name_bankPaiement'] !== $arr2['name_bankPaiement']){
                $modifierCurrent=array(
                    'label1'=>'name_bank',
                    'label2'=>'changeto',
                    'oldVal'=>$arr1['name_bankPaiement'],
                    'newVal'=>$arr2['name_bankPaiement']
                );
                array_push($donneeModifier,$modifierCurrent);
            }
        	if(isset($arr2['nb_cv']))
            {	
                $nb_cv1 = $this->baremekmcv_model->getById($arr1['id_nb_cv']);
                $nb_cvold = $nb_cv1->nombre_cheveaux;
                $nb_cv2 = $this->baremekmcv_model->getById($arr2['nb_cv']);
                $nb_cvnew = $nb_cv2->nombre_cheveaux;		
                if($arr1['id_nb_cv'] !== $arr2['nb_cv']){
                    $modifierCurrent=array(
                        'label1'=>'registration_nb_chevaux',
                        'label2'=>'changeto',
                        'oldVal'=>$nb_cvold,
                        'newVal'=>$nb_cvnew
                    );
                    array_push($donneeModifier,$modifierCurrent);
                
                }
            }

        	if(isset($arr2['type_visite']))
            {	
                $typ_v1 = $this->typedeVisite->getById($arr1['idTypeVisite']);
                $typ_vold = "";
                if($typ_v1){                    
                    $typ_vold = $typ_v1->nomVisite;
                }
                $typ_v2 = $this->typedeVisite->getById($arr2['type_visite']);
                $typ_vnew = "";
                if($typ_v2){               
                    $typ_vnew = $typ_v2->nomVisite;	
                }	
                if(($arr1['idTypeVisite'] !== $arr2['type_visite']) && ($arr1['idTypeVisite']!=null || $arr2['type_visite']!=null)){
                    $modifierCurrent=array(
                        'label1'=>'type_visite',
                        'label2'=>'changeto',
                        'oldVal'=>$typ_vold,
                        'newVal'=>$typ_vnew
                    );
                    array_push($donneeModifier,$modifierCurrent);
                
                }
            }
        
            
            return json_encode($donneeModifier);
        }
    /**
     * @param array $arr1
     * @param array $arr2
     * @return String $donnee_modif : la donnée modifi?e
     * Comparaison du tableau de chaines $arr1 et $arr2
     * @author Lalaina
     * @version 1.1.3
     */
    public function arr_compare($arr1, $arr2){
            
            $arrs_diffs = array_diff($arr1, $arr2);
            $nature1 = $this->nature->getById($arr2['nature']);
            $nature2 = $nature1->code;
            
            if(!empty($arrs_diffs)){
                $donnee_modif = trans ('data_modified')." : <br>";
            }else{
                $donnee_modif = "";
            }
            if($arr1['statut'] !== $arr2['statut']){
                $donnee_modif  .= "- Status <b>" .$this->demande_status[$arr1['statut']]. "</b> " . trans('changeto') . " <b>" .$this->demande_status[$arr2['statut']]."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nom'] !== $arr2['nom']){
                $donnee_modif  .= "-" .trans ('name'). " <b>" .$arr1['nom']. "</b>" . trans('changeto') . " <b>" .$arr2['nom']."</b> <br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['prenom'] !== $arr2['prenom']){
                $donnee_modif  .= "-".trans ('firstname')." <b>".$arr1['prenom']."</b> ". trans('changeto') ." <b>".$arr2['prenom']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['noCentre'] !== $arr2['noCentre']){
                $donnee_modif  .= "-".trans ('num_center')." <b>".$arr1['noCentre']."</b> ".trans('changeto')." <b>".$arr2['noCentre']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['noPatient'] !== $arr2['noPatient']){
                $donnee_modif  .= "-".trans ('num_patient')." <b>".$arr1['noPatient']."</b> ".trans('changeto'). "<b>".$arr2['noPatient']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nature'] !== $nature2){
                $donnee_modif  .= "-".trans ('nature_of_expense')." <b>".trans ($arr1['nature']) ." </b>" . trans('changeto')." <b>".trans($nature2)."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['cout'] !== $arr2['cout']){
                $donnee_modif  .= "-".trans ('total_cost_including_tax')." <b>".$arr1['cout']."</b>" .trans('changeto') ." <b>". $arr2['cout']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['typePaiement'] !== $arr2['typePaiement']){
                $donnee_modif  .= "-".trans ('type_paiement')." <b>".$arr1['typePaiement']."</b> ".trans('changeto')." <b>".$arr2['typePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['nomPaiement'] !== $arr2['nomPaiement']){
                $donnee_modif  .= "-".trans ('patient_name')." <b>".$arr1['nomPaiement']."</b> ".trans('changeto')." <b>".$arr2['nomPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['adressePaiement'] !== $arr2['adressePaiement']){
                $donnee_modif  .= "-".trans ('payment_address')." <b>".$arr1['adressePaiement']."</b>" .trans('changeto')." <b>".$arr2['adressePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['emailPaiement'] !== $arr2['emailPaiement']){
                $donnee_modif  .= "- Email patient <b>".$arr1['emailPaiement']."</b>" .trans('changeto'). "<b>".$arr2['emailPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['telephonePaiement'] !== $arr2['telephonePaiement']){
                $donnee_modif  .= "-".trans ('payment_phone')." <b>".$arr1['telephonePaiement']."</b>" .trans('changeto'). "<b>".$arr2['telephonePaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            if($arr1['ribPaiement'] !== $arr2['ribPaiement']){
                $donnee_modif  .= "- RIB patient <b>".$arr1['ribPaiement']."</b>" .trans('changeto')." <b>".$arr2['ribPaiement']."</b><br>";
            }else{
                $donnee_modif .= "";
            }
            
            return $donnee_modif;
        }
	/**
	 * Mettre à jour les informations de la demande concernée
     * @param number $id : identifiant de la demande mettre à jour
     * @author Elia - Lalaina
     * @version 2.1
     */
    public function maj($id = 0){
        $data = $this->data;
        $data['nature_deplacement'] = [
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;?ner',
            'H&agrave;?tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        ];
        $responseDemande = $this->demande->getById($id);
        $getDemande = clone $responseDemande;
        $data['demande'] = $responseDemande;
        $cout_kmVP = $getDemande->cout_kmVP; //ajout pour cout fixe

        $demandes_data = $this->Audittrail->getByDemande($id);
        $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
        $date_v = explode("/", $getDemande->date);
        $annee = 0;
        if (count($date_v) != 0) {
            $annee = $date_v[2];
        }
        $data["chevauxDemande"] = $this->baremekmcoefficient_model->getcoutById_nb_cvAnnee($getDemande->id_nb_cv, $annee);
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data_toPseudo = [];
        $is_pseudouser = $user['role'] == "checkerpseudo" || $user['role'] == "validatorpseudo" || $user['role'] == "administratorpseudo";
        if ($is_pseudouser) {
            $data['demande']->nom = pseudonymizeName($data['demande']->nom, "");
            $data['demande']->prenom = pseudonymizeName("", $data['demande']->prenom);
            $data_toPseudo = [
                'name' => $getDemande->nom,
                'firstname' => $getDemande->prenom
            ];

            if ($data['demande']->type_user == "P") {
                $data['demande']->nomDemandeur = pseudonymizeName($data['demande']->nomDemandeur, "");
                $data['demande']->prenomDemandeur = pseudonymizeName("", $data['demande']->prenomDemandeur);
            }
            if ($data['demande']->typePaiement == "PATIENT") {
                if($data["demande"]->payment_lastname === null){
                $data['demande']->nomPaiement = pseudonymizeBeneficiaryName($data['demande']->nomPaiement);
                }else {
                    $data['demande']->payment_lastname = pseudonymizeName($data['demande']->payment_lastname, "");
                    $data['demande']->payment_firstname = pseudonymizeName("", $data['demande']->payment_firstname);
                }
                $data['demande']->emailPaiement = pseudonymizeEmail($data['demande']->emailPaiement, $getDemande->nom, $getDemande->prenom);
                $data['demande']->telephonePaiement = pseudonymizePhone($data['demande']->telephonePaiement);
                $data['demande']->adressePaiement = pseudonymizeAddress($data['demande']->adressePaiement);
                $data['demande']->ribPaiement = pseudonymizeRib($data['demande']->ribPaiement);
                $data['demande']->bicPaiement = pseudonymizeBic($data['demande']->bicPaiement);
                $data['demande']->ruePaiement = "";
                $data['demande']->name_bankPaiement = pseudonymizeBankName($data['demande']->name_bankPaiement);

                $data_toPseudo = [
                    'name' => $getDemande->nom,
                    'firstname' => $getDemande->prenom,
                    'beneficiary_name' => $getDemande->nomPaiement,
                    'payment_lastname' => $getDemande->payment_lastname,
                    'payment_firstname' => $getDemande->payment_firstname,
                    'rib'              => $getDemande->ribPaiement,
                    'bic'              => $getDemande->bicPaiement,
                    'address'          => $getDemande->adressePaiement,
                    'email'            => $getDemande->emailPaiement,
                    'phone'            => $getDemande->telephonePaiement,
                    'bank'             => $getDemande->name_bankPaiement
                ];
            }

            foreach ($res as $audit) {

                if (!empty(json_decode($audit->detail_modif))) {
                    $audit->detail_modif = pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif), (array)$data_toPseudo);
                }
                $usraudit = $this->user->getById($audit->id_user);
                if ($usraudit->type_user == "P") {
                    $audit->nomUser = pseudonymizeName($usraudit->nom, "");
                    $audit->prenomUser = pseudonymizeName("", $usraudit->prenom);
                } else {
                    $audit->nomUser = $usraudit->nom;
                    $audit->prenomUser = $usraudit->prenom;
                }
            }
        } else {
            foreach ($res as $audit) {

                $usraudit = $this->user->getById($audit->id_user);
                $audit->nomUser = $usraudit->nom;
                $audit->prenomUser = $usraudit->prenom;
            }
        }
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['etude'] = $this->etude->getAllEtudes();

        $costs = $this->etude->getNaturesForEtude($getDemande->idEtude);
        $data["parametrages"] = $costs;
        $data['natureDemandeId'] = $getDemande->idnature;
        $parametragepj = $this->parametrageetude->getByNature($getDemande->idnature, $getDemande->idEtude);
        $data["parametragespj"] = array();
        if (!empty($parametragepj)) {
            $data["parametragespj"] = $parametragepj[0];
        }

        //recuperation etude rataché à la demande ajouter by Bruce 07022022
        $data["etudeDemande"] = $this->etude->getById($getDemande->idEtude);

        /* fiche 145 */
        $data["codepays"] = $this->code_Pays->getAllCode();
        $data["paysConditions"] = [];
            foreach ($data["codepays"] as $pays) {
                $data["paysConditions"][$pays['id']] = [
                    'nombre_BIC' => $pays['nombre_BIC'],
                    'nombre_RIB' => $pays['nombre_RIB'],
                    'nombre_Tel' => $pays['nombre_Tel'],
                    'symbole_RIB' => $pays['symbole_RIB']
                ];
            }

        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        $id_demande = $id;
        $editeur = "";
        $verificateur = "";
        $validateur = "";
        $nom_labo = "";
        $payeur = "";
        $description = "";
        $date_verification = "";
        $comment_verification = "";
        $date_edit = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $date_paiement = "";
        $date_reelle_paiement = "";
        $comment_validation = "";
        $comment_paiement = "";
        $adminComment = "";
        $forLaboComment = $getDemande->forLaboComment; // afficher le commentaire ? l'attention dulabo ( code ER)
        foreach ($demandes_data as $info) {

            $id_demande = $info->id_demande;
            switch ($info->action) {
                case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom . ' ' . $info->nom;
                    $date_edit = $info->date_modif;
                    $description = $info->description;
                    $adminComment = $info->adminComment;
                    break;
                case 'CHECK_REQUEST':
                    $verificateur = $info->prenom . ' ' . $info->nom;
                    $date_verification = $info->date_modif;
                    $comment_verification = $info->verificatorComment;

                    break;
                case 'SEND_LABO_REQUEST':
                    $date_envoi_labo = $info->date_modif;
                    $nom_envoie_labo = $info->prenom . ' ' . $info->nom;
                    break;
                case 'VALIDATE_LABO_REQUEST':
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    $nom_valide_labo = $info->prenom . ' ' . $info->nom;
                    break;
                //'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;' OR
                case 'VALIDATE_REQUEST':
                    $date_validation = $info->date_modif;
                    $comment_validation = $info->validatorComment;
                    $validateur = $info->prenom . ' ' . $info->nom;

                    break;
                case 'ACCEPT_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    //$comment_payment = $info->payerComment;
                    $payeur = $info->prenom . ' ' . $info->nom;
                    $comment_paiement = $info->payerComment;
                    break;
                case 'REFUSE_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    // $comment_paiement = $info->payerComment;
                    $payeur = $info->prenom . ' ' . $info->nom;
                    $comment_paiement = $info->payerComment;
                    break;
            }
        }

        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'editeur' => $editeur,
            'verificateur' => $verificateur,
            'description' => $description,
            'date_edit' => $date_edit,
            'date_verification' => $date_verification,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'validateur' => $validateur,
            'nom_labo' => $nom_labo,
            'comment_paiement' => $comment_paiement,
            'adminComment' => $adminComment,
            'forLaboComment' => $forLaboComment // ajout commentaire ? l'attention du labo ( code ER)
        );
        /* fiche 129 */
        // Definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
        $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));


        if (isset($_POST["formSubmit"])) {
            $dataCherchDoublon = array(); //ajout controle de doublon by Bruce29112021
            $noCentre_         = $this->input->post('noCentre');
            $noPatient_         = $this->input->post('noPatient');
            $idEtude_           = $this->input->post('idEtude');
            $nature_            = $this->input->post('nature');
            $date_              = $this->input->post('date');
            $cout_              = $this->input->post('cout');

            if ($this->input->post('no_centre') != "" && $this->input->post('no_centre') != null) {
                $noCentre_ = $this->input->post('no_centre');
            }
            if ($this->input->post('no_patient') != "" && $this->input->post('no_patient') != null) {
                $noPatient_ = $this->input->post('no_patient');
            }

            if ($this->input->post('code') != "" && $this->input->post('code') != null) {
                $idEtude_ = $this->input->post('code');
            }


            $double = [];
            // on vérifie le doublon seulement si l'utilisateur n'a pas marqué la demande comme tel
            $is_duplicated = $this->input->post('duplicated-demand') === "on";
            if (!$is_duplicated) {
                $dataCherchDoublon = [
                    'noCentre'          => $noCentre_,
                    'noPatient'         => $noPatient_,
                    'idEtude'           => intval($idEtude_),
                    'nature'            => $nature_,
                    'date'              => $date_,
                    'cout'              => floatval($cout_),
                    'id'                => $id
                ];
                if (intval($idEtude_) == 183 && isset($_POST['accompagnateur'])) {
                    $dataCherchDoublon['accompagnateur'] = 1;
                }
                $double = $this->demande->getDoublonVerificationValidation($dataCherchDoublon);
            }

            if (count($double) == 0) {
                $val = true;
                $i = 2;
                $ii = $i + 1;
                if ($val == true) {
                    $config = [
                        'upload_path' => "./documents/",
                        'allowed_types' => "gif|jpg|png|jpeg|pdf",
                        'overwrite' => TRUE,
                        'max_size' => "8000000"
                    ];
                    $this->load->library('upload', $config);
                    $datas_patients = $this->session->userdata('dataPatient');
                    $nom = "";
                    $prenom = "";
                    $initialesPatient = "";
                    if ($this->input->post('nom') != "") {
                        $nom = strip_tags($this->input->post('nom'));
                    }
                    if ($this->input->post('prenom') != "") {
                        $prenom = strip_tags($this->input->post('prenom'));
                    }

                    if ($prenom != "" && $nom != "" && $prenom != " " && $nom != " ") {
                        $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                    }

                    $resultat_insertion_rib = '';
                    if (!empty($_FILES["ribToDropboxPatient"]["name"])) {
                        $target_dir = "documents/rib/";
                        $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                        $filename = "RIB_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;
                        $target_file = $target_dir . $filename;

                        move_uploaded_file($_FILES["ribToDropboxPatient"]["tmp_name"], $target_file);

                        //test si PJ envoyé ajouter by Bruce 12112021
                        if (!file_exists($target_file)) {
                            $resultat_insertion_rib = trans('pjrib_non_envoye') . pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                        }

                        $ribUpload = $filename;
                    } else {
                        $ribUpload = $getDemande->ribUpload;
                    }

                    $resultat_insertion_pj = '';
                    if (!empty($_FILES["depenses_justificatif"]["name"])) {
                        $target_dir = "documents/";

                        $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);
                        //$filename modifier by Bruce 12112021
                        $nomfichier = "PJ_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;

                        $target_file = $target_dir . $nomfichier;

                        move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);

                        //test si PJ envoyé ajouter by Bruce 12112021
                        if (!file_exists($target_file)) {
                            $resultat_insertion_pj = trans('pj_non_envoye') . pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                        }
                        $justificatif = $nomfichier;
                    } else {
                        $justificatif = $getDemande->justificatif;
                    }
                }

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;

                $old_values = [
                        'noCentre'          => $getDemande->noCentre,
                        'noPatient'         => $getDemande->noPatient,
                        'codeEtude'         => $getDemande->codeEtude,
                        'nature'            => $getDemande->idnature,
                        'date'              => $getDemande->date,
                        'cout'              => $getDemande->cout,
                        'lieu_depart'       => $getDemande->lieu_depart,
                        'lieu_arrivee'      => $getDemande->lieu_arrivee,
                        'distance_trajet'   => $getDemande->distance_trajet,
                        'id_nb_cv'          => $getDemande->id_nb_cv,
                        'numero_cheque'    => $getDemande->numero_cheque,
                        'idTypeVisite'      => $getDemande->idTypeVisite,
                        'statut' => $getDemande->statut,
                        'beneficiary_category' => $getDemande->beneficiary_category,
                        'duplicated-demand'            => $getDemande->is_duplicated_by_admin === "1" || $getDemande->is_duplicated === "1" ? "on" : "off",
                        'duplicationComment'            => $getDemande->duplicationComment === null ? '' : $getDemande->duplicationComment
                ];
                if (!$data["auth_user_is_pseudonymized"]) {
                    $simple_admin_values = [
                        'initialesPatient'  => $getDemande->initialesPatient,
                        'nom_patient'               => $getDemande->nom,
                        'prenom_patient'            => $getDemande->prenom,
                        'typePaiement'      => $getDemande->typePaiement,
                        'nomPaiement'       => $getDemande->nomPaiement,
                        'payment_lastname'  => $getDemande->payment_lastname,
                        'payment_firstname' => $getDemande->payment_firstname,
                        'adressePaiement'   => $getDemande->adressePaiement,
                        'paysPaiement'      => $getDemande->paysPaiement,
                        'villePaiement'     => $getDemande->villePaiement,
                        'codepostalPaiement' => $getDemande->codepostalPaiement,
                        'ruePaiement'   => $getDemande->ruePaiement,
                        'bicPaiement'   => $getDemande->bicPaiement,
                        'name_bankPaiement' => $getDemande->name_bankPaiement,
                        'emailPaiement'     => $getDemande->emailPaiement,
                        'telephonePaiement' => $getDemande->telephonePaiement,
                        'ribPaiement'       => $getDemande->ribPaiement,
                        'ribUpload'         => $getDemande->ribUpload,
                        /* fiche 145 */
                        'idcodepays'    => $getDemande->id_code_pays,
                        'justificatif'      => $getDemande->justificatif,
                    ];
                    $old_values = array_merge($old_values, $simple_admin_values);
                }  

                unset($_POST["formSubmit"]);

                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id' => $this->session->userdata('userId')));

                //Commentaire administrateur
                $adminComment = $_POST['adminComment'];
                $adminChange = "";
                if ($adminComment == "") {
                    $adminComment = "N/A";
                }

                //Commentaire ? l'attention du labo (code ER)
                $forLaboComment = $_POST['forLaboComment'];
                if ($forLaboComment == "") {
                    $forLaboComment = "N/A";
                }

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;
                [$beneficiary_category, $payment_lastname, $payment_firstname] = $this->getBeneficiaryCategoryAndName();

                if (($data["auth_user_is_pseudonymized"] && $type_user_demande === "P")
                    || ($data["auth_user_is_pseudonymized"] && ($type_user_demande === "C" && $type_demande == "PATIENT"))
                ){

                    $detail_modifaudit = $this->arr_comparePseudo($old_values, $_POST, $user['role']);
                } else {
                    $detail_modifaudit = $this->arr_compare1($old_values, $_POST, $user['role']);
                }

                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
                    'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'detail_modif' => $detail_modifaudit,
                    'adminComment'   => $adminComment
                );
                if (!empty(json_decode($datas['detail_modif']))) {
                    $this->Audittrail->insertData($datas);
                }
                /* fiche 129 */
                if (in_array($users['role'], ['administrator'])) {

                    if ($this->input->post('nom_patient') != "") {
                        $nom = strip_tags($this->input->post('nom_patient'));
                    }
                    if ($this->input->post('prenom_patient') != "") {
                        $prenom = strip_tags($this->input->post('prenom_patient'));
                    }

                    $initialesPatient = "";
                    if ($prenom != "" && $nom != "") {
                        $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                        $dataNomPrenom = array(
                            'nom'      => $nom,
                            'prenom'      => $prenom,
                            'adminComment'      => $adminComment,
                            'forLaboComment'      => $forLaboComment,
                        );
                        $this->demande->updateDemande($id, $dataNomPrenom);
                    }
                }

                $statut = "";
                if ($this->input->post('ancien_statut') != $this->input->post('statut')) {
                    $statut = $this->input->post('statut');
                }
                //accompagnateur
                $accompagnateur = 0;
                if (isset($_POST['accompagnateur'])) {
                    $accompagnateur = 1;
                }

                // mise ? jour de la demande (les rib et pj et accompagnateur)
                $this->demande->updatePJ($id, $ribUpload, $justificatif, $initialesPatient, $statut, $accompagnateur, $user['role'], $user['username'] . " " . $user['name']);
                $datePaiementNow = null;
                //ajout date reelle de paiement by Bruce 06012022
                if ($this->input->post('date_reelle_paiement') != '') {
                    $dataDate = explode("/", $this->input->post('date_reelle_paiement'));
                    $dateP = new DateTime();
                    $dateP->setDate($dataDate[2], $dataDate[1], $dataDate[0]);
                    $datePaiementNow = $dateP->format('Y-m-d');
                }
                $date_saisie_paiement = null;
                if ($datePaiementNow != null) {
                    $dates       = new DateTime('now');
                    $date_saisie_paiement   = $dates->format('Y-m-d H:i:s');
                }
                
                $type_visite = null;
                if ($this->input->post('type_visite') != "" && $this->input->post('type_visite') != null) {
                    $type_visite = $this->input->post('type_visite');
                }

                
                // stockage des statistiques admin liés à la saisie de date réelle de paiement
                $admin_stat_id = null;
                $dateReellePaiement = null;

                if (!empty($getDemande->date_reelle_paiement)) {
                    $dateObj = DateTime::createFromFormat('d/m/Y', $getDemande->date_reelle_paiement);

                    if ($dateObj === false) {
                        $dateObj = DateTime::createFromFormat('Y-m-d', $getDemande->date_reelle_paiement);
                    }

                    if ($dateObj !== false) {
                        $dateReellePaiement = $dateObj->format('Y-m-d');
                    }
                }

                if ($dateReellePaiement !== $datePaiementNow) {
                    $admin_stat_id = $this->AdminStat->insert([
                        "admin_id" => $user["id"],
                        "demand_id" => $id,
                        "errors" => $_POST['adminComment'] === "" ? "N/A" : $_POST['adminComment']
                    ]);

                    if ($admin_stat_id === null) {
                        $this->session->set_flashdata('error_msg', array("msg" => trans('error_processing_verification')));
                        redirect($this->uri->uri_string());
                    }
                }
                

                // ajout code Etude, num patient, num centre, initiales patient pour ?tre mis ? jour by Lalaina 24092021
                $dataUpdate = array(
                    'noCentre'          => $this->input->post('no_centre'),
                    'noPatient'         => $this->input->post('no_patient'),
                    'idEtude'         => $this->input->post('code'),
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'beneficiary_category' => $beneficiary_category,
                    'payment_lastname'  => $payment_lastname,
                    'payment_firstname' => $payment_firstname,
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'paysPaiement'      => $this->input->post('paysPaiement'),
                    'villePaiement'     => $this->input->post('villePaiement'),
                    'codepostalPaiement' => $this->input->post('codepostalPaiement'),
                    'ruePaiement'       => $this->input->post('ruePaiement'),
                    'bicPaiement'       => $this->input->post('bicPaiement'),
                    'name_bankPaiement' => $this->input->post('name_bankPaiement'),
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    /* fiche 145 */
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'idcodepays'       => $this->input->post('idcodepays'),
                    
                    'nature'            => $this->input->post('nature'),
                    'date'              => $this->input->post('date'),
                    'cout'              => $this->input->post('cout'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    'id_nb_cv'             => $this->input->post('nb_cv'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                    'date_reelle_paiement'      => $datePaiementNow,
                    'date_paiement'      => $date_saisie_paiement,
                    'idTypeVisite'      => $type_visite,
                    'is_duplicated_by_admin'     => $is_duplicated ? 1 : 0,
                    'duplicationComment'     => $this->input->post('duplicationComment') === "" 
                        ? ($is_duplicated ? "N/A" : "") 
                        : $this->input->post('duplicationComment'),
                    'admin_stat_id' => $admin_stat_id,
                    'payment_date_modification_date' => $admin_stat_id ? (new Datetime())->format('Y-m-d H:i:s') : null
                );

                if($is_duplicated){
                    $dataUpdate['statut'] = 'REJECTED';
                }

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;
                // Si l'utilisateur a un rôle pseudonymisé, ne mettre à jour que ces champs spécifiques
                if (($data["auth_user_is_pseudonymized"] && $type_user_demande === "P")
                    || (
                        $data["auth_user_is_pseudonymized"]
                        && ($type_user_demande === "C" && $type_demande == "PATIENT")
                    )
                ) {
                    $dataUpdate = [
                        'noCentre'          => $this->input->post('no_centre'),
                        'beneficiary_category' => $beneficiary_category,
                        'noPatient'         => $this->input->post('no_patient'),
                        'idEtude'         => $this->input->post('code'),
                        'nature'           => $this->input->post('nature'),
                        'date'             => $this->input->post('date'),
                        'cout'             => $this->input->post('cout'),
                        'numero_cheque'    => $this->input->post('numero_cheque'),
                        'distance_trajet'   => $this->input->post('distance_trajet'),
                        'id_nb_cv'             => $this->input->post('nb_cv'),
                        'lieu_depart'       => $this->input->post('lieu_depart'),
                        'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                        'idTypeVisite'      => $type_visite,
                        'duplicationComment'     => $this->input->post('duplicationComment') === "" 
                            ? ($is_duplicated ? "N/A" : "") 
                            : $this->input->post('duplicationComment'),
                        'is_duplicated_by_admin' => $is_duplicated ? 1 : 0
                    ];
                }

                $this->demande->updateDemande($id, $dataUpdate);
                $infopayer = $this->demande->getById($id);
                $emailPaiement = $infopayer->emailPaiement;
                // envoi mail de notification au patient quand sa demande est refus?e
                if ($this->input->post('statut') == 'REJECTED') {
                    $sDestinataire = $emailPaiement;
                    $sExpediteur = $this->config->item('from_email');
                    $SujetMail = trans('mail_subject');

                    $sMsgNotification =   utf8_encode(trans('hello'));
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= str_replace("%s", $id, trans('mail_notification_refus1'));
                    $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2'));
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= str_replace("%s", $adminComment, trans('mail_notification_refus3'));
                    $sMsgNotification .= "\r\n";

                    $sMsgNotification .= utf8_encode(trans('more_info'));

                    $sMsgNotification .= "\r\n";
                    $lien_confirm = "https://remboursement.pharmaspecific.com/";
                    $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= "\r\n";
                    $sMsgNotification .= utf8_encode(trans('mail_inscription4'));

                    $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);

                    $status_msg = array("msg" => "|" . trans('msg_after_refused_request'));
                    $this->session->set_flashdata('status_msg', $status_msg);
                }

                if ($this->input->post('statut') == 'PAID') {

                    //Envoyer un email au patient quand il est pay
                    $infopayer = $this->demande->getById($id);
                    $email_patient = $infopayer->emailPaiement;
                    $infodemandeur = $this->user->getById($infopayer->id_user);
                    //$Patient = $this->config->item('copy_email');//************ pour test $etude->laboEmail;
                    $this->load->library('email');
                    $config = array(
                        'protocol'  => 'smtp',
                        'smtp_host' => 'ssl://smtp.ionos.fr',
                        'smtp_port' => 465,
                        'smtp_user' => 'noreply@pharmaspecific.com',
                        'smtp_pass' => 'Noreply321!',
                        'mailtype'  => 'text',
                        'charset'   => 'utf-8',
                        'wordwrap' => 'TRUE',
                        'wrapchars' => 100,
                        'send_multipart' => 'TRUE',
                        'header' => 'Content-type:text/html',
                    );
                    $this->email->initialize($config);
                    $this->email->set_newline("\r\n");

                    $message  = trans('hello') . ", ";
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= trans('msg_email_payer');
                    $message .= "\r\n";
                    $message .= trans('num_demand') . ": " . $id;
                    $message .= "\r\n";
                    $message .= trans('study') . ": " . $infopayer->codeEtude;
                    $message .= "\r\n";
                    $message .= trans('mdate_visit') . $infopayer->date;
                    $message .= "\r\n";
                    $message .= trans('nature_of_expense') . ": " . trans($infopayer->nature);
                    $message .= "\r\n";
                    $message .= trans('cout') . ": " . $infopayer->cout;
                    $message .= "\r\n";
                    $message .= trans('num_fact') . ": " . $infopayer->numero_cheque . "  " . $infopayer->payerComment;
                    $message .= "\r\n";
                    $message .= "\r\n";
                    $message .= trans('mail_inscription4');

                    $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
                    $this->email->to(array($email_patient, $infodemandeur->email));

                    $this->email->bcc('formulairepatient2@pharmaspecific.fr', 1);
                    $this->email->subject(trans('sujet_msg'));
                    $this->email->message($message);

                    if (!$this->email->send()) {
                        $status_msg = array('msg' => trans('echec_mail') . $this->email->print_debugger());
                    } else {
                        $status_msg = array("msg" => "|" . trans('email_payer'));
                    }
                    $this->email->clear();
                }

                $status_msg = array("msg" => "|" . trans('demande_update'));

                $this->session->set_flashdata('status_msg', $status_msg);
                //insertion alert non envoie rib ajouter by Bruce 12112021
                $status_file_msg = array();
                if ($resultat_insertion_rib != '') {
                    $status_file_msg['msg_rib'] = "|" . $resultat_insertion_rib;
                }
                if ($resultat_insertion_pj != '') {
                    $status_file_msg['msg_pj'] = "|" . $resultat_insertion_pj;
                }
                if (count($status_file_msg) != 0) {
                    $this->session->set_flashdata('status_file_msg', $is_duplicated ? trans("rejected_for_duplicate") : $status_file_msg);
                }
                redirect('toutes/demands');
            } else {
                $statu_msg = array(
                    "msg" => " | " . 'Cette modification est en doublon avec une autre demande'
                );
                $this->session->set_flashdata('doublon_msg', $statu_msg);
                redirect($this->uri->uri_string());
            }
        }

        $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
        $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
        $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
        $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
            return $part !== $reverse_name_parts[0];
        })) : $data["demande"]->payment_firstname;
        $data['payment_lastname'] = $this->is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
        $data['payment_firstname'] = $this->is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;
        $this->load->view('demandes/updateCoutFixe', $data);
    }
    /**
     * Mettre à jour les informations de la demande concernée et son statut par "validée" ou "refusée" suivi d'un mail de notification
     * @param number $id : identifiant de la demande ? mettre à jour
     * @author Lalaina
     * @version 2.1
     */
    public function valider($id = 0) {
        $data = $this->data;
        $getDemande = $this->demande->getById($id);
        /* fiche 104 */
        if ($getDemande->idNature) {
            $typeVisites = $this->etude->getTypeVisitesForNature($getDemande->idNature, $getDemande->idEtude);
            $data['typeVisites'] = $typeVisites;
        } else {
            $data['typeVisites'] = [];  
        }
        /* fiche 104 */
        $data["liste_chevaux"] = $this->baremekmcv_model->findAll();
        $date_v=explode("/",$getDemande->date);
        $annee=0;
        if (count($date_v)!=0) {
            $annee = $date_v[2];
        }
        $data["chevauxDemande"] = $this->baremekmcoefficient_model->getcoutById_nb_cvAnnee($getDemande->id_nb_cv,$annee);
        $data['demande'] = $getDemande;
        $demandes_data = $this->Audittrail->getByDemande($id);
        $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['etude'] = $this->etude->getAllEtudes();
        $costs = $this->etude->getNaturesForEtude($getDemande->idEtude);
        $data["parametrages"] = $costs;
        $data['natureDemandeId'] = $getDemande->idnature;
        $parametragepj = $this->parametrageetude->getByNature($getDemande->idnature,$getDemande->idEtude);
        $data["parametragespj"] = $parametragepj[0];

        //recuperation etude rataché à la demande ajouter by Bruce 07022022
        $data["etudeDemande"] = $this->etude->getById($getDemande->idEtude);

        /* fiche 145 */
        $data["codepays"] = $this->code_Pays->getAllCode();
        $data["paysConditions"] = [];
            foreach ($data["codepays"] as $pays) {
                $data["paysConditions"][$pays['id']] = [
                    'nombre_BIC' => $pays['nombre_BIC'],
                    'nombre_RIB' => $pays['nombre_RIB'],
                    'nombre_Tel' => $pays['nombre_Tel'],
                    'symbole_RIB' => $pays['symbole_RIB']
                ];
            }

        $data['demandeinfo']  = array(
            'id_demande' => $id
        );

        $id_demande = $id;
        $verificateur = "";
        $validateur = "";
        $editeur = "";
        $description = "";
        $date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation = "";
        $forLaboComment = $getDemande->forLaboComment; // afficher le commentaire ? l'attention dulabo ( code ER)

        foreach ($demandes_data as $info) {
            $id_demande = $info->id_demande;
            switch ($info->action) {

                case 'MODIFY_NEW_REQUEST':
                    $verificateur = $info->prenom . ' ' . $info->nom;
                    $date_verification = $info->date_modif;
                    $description = $info->description;

                    break;

                case 'VALIDATE_REQUEST':
                    $validateur = $info->prenom . ' ' . $info->nom;
                    $date_validation = $info->date_modif;
                    $comment_validation = $info->validatorComment;
                    $description = $info->description;
                    break;
            }
        }

        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'verificateur' => $validateur,
            'validateur' => $validateur,
            'editeur' => $editeur,
            'description' => $description,
            'date_edit' => $date_edit,
            'date_verification' => $date_verification,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'forLaboComment' => $forLaboComment // ajout commentaire ? l'attention du labo ( code ER)
        );
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        //Si le demandeur est un tiers 06102021
        $con1['returnType'] = 'single';
        $con1['conditions'] = array(
            'id' => $getDemande->id_user
        );
        $UserT = $this->user->getRows($con1);
        $data['usr'] = $UserT;
        /* fiche 129 */
        // Definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
        $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;
        $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
        $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
        $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
        $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
            return $part !== $reverse_name_parts[0];
        })) : $data["demande"]->payment_firstname;
        $data['payment_lastname'] = $this->is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
        $data['payment_firstname'] = $this->is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;
        $this->load->view('demandes/validate', $data);
        // DEBUT TRAITEMENT DE MISE A JOUR**************************
        if (isset($_POST["formSubmit"])) {
            $dataCherchDoublon = array(); //ajout controle de doublon by Bruce29112021
            $noCentre_         = $this->input->post('noCentre');
            $noPatient_         = $this->input->post('noPatient');
            $idEtude_           = $this->input->post('idEtude');
            $nature_            = $this->input->post('nature');
            $date_              = $this->input->post('date');
            $cout_              = $this->input->post('cout');

            if ($this->input->post('no_centre') != "" && $this->input->post('no_centre') != null) {
                $noCentre_ = $this->input->post('no_centre');
            }
            if ($this->input->post('no_patient') != "" && $this->input->post('no_patient') != null) {
                $noPatient_ = $this->input->post('no_patient');
            }

            if ($this->input->post('code') != "" && $this->input->post('code') != null) {
                $idEtude_ = $this->input->post('code');
            }

            $double = [];
            $is_duplicated = $this->input->post('duplicated-demand') == 'on';
            if(!$is_duplicated) {
                $dataCherchDoublon = array(
                    'noCentre'          => $noCentre_,
                    'noPatient'         => $noPatient_,
                    'idEtude'           => intval($idEtude_),
                    'nature'            => $nature_,
                    'date'              => $date_,
                    'cout'              => floatval($cout_),
                    'id'                => $id
                );
                if(intval($idEtude_) && isset($_POST['accompagnateur'])) {
                    $dataCherchDoublon['accompagnateur'] = 1;
                }
                $double = $this->demande->getDoublonVerificationValidation($dataCherchDoublon);
            }

            if (count($double) == 0) {
                $config = array(
                    'upload_path' => "./documents/",
                    'allowed_types' => "gif|jpg|png|jpeg|pdf",
                    'overwrite' => TRUE,
                    'max_size' => "8000000"
                );
                $this->load->library('upload', $config);

                // extraire l' initiale patient
                //Initialisation nom et prenom ajouter by Bruce 03022022
                $prenom = "";
                $nom = "";
                if ($this->input->post('nom') != "") {
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != "") {
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient = "";
                if ($prenom != "" && $nom != "" && $prenom != " " && $nom != " ") {
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                // uploader le RIB
                $resultat_insertion_rib = '';
                if (!empty($_FILES["ribToDropboxPatient"]["name"])) {
                    $target_dir = "documents/rib/";

                    $file_extension = pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_EXTENSION);
                    $filename = "RIB_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;
                    $target_file = $target_dir . $filename;
                    //à commenter pour tester
                    move_uploaded_file($_FILES["ribToDropboxPatient"]["name"], $target_file);

                    //test si PJ envoyé ajouter by Bruce 12112021
                    if (!file_exists($target_file)) {
                        $resultat_insertion_rib = trans('pjrib_non_envoye') . pathinfo($_FILES["ribToDropboxPatient"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                    }
                    $ribUpload = $filename;
                } else {
                    $ribUpload = $getDemande->ribUpload;
                }

                // uploader la PJ
                $resultat_insertion_pj = '';
                if (!empty($_FILES["depenses_justificatif"]["name"])) {
                    $target_dir = "documents/";

                    $file_extension = pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_EXTENSION);

                    //$filename modifier by Bruce 12112021
                    $nomfichier = "PJ_" . $this->input->post('codeEtude') . "_" . $this->input->post('noCentre') . "_" . $initialesPatient . "_" . $this->input->post('noPatient') . "_" . date("Ymdhis") . "." . $file_extension;

                    $target_file = $target_dir . $nomfichier;
                    //à commenter pour tester
                    move_uploaded_file($_FILES["depenses_justificatif"]["tmp_name"], $target_file);

                    //test si PJ envoyé ajouter by Bruce 12112021
                    if (!file_exists($target_file)) {
                        $resultat_insertion_pj = trans('pj_non_envoye') . pathinfo($_FILES["depenses_justificatif"]["name"], PATHINFO_BASENAME) . " " . trans('pj_non_envoye1');
                    }
                    $justificatif = $nomfichier;
                } else {
                    $justificatif = $getDemande->justificatif;
                }

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;
                $old_values = [
                        'noCentre'          => $getDemande->noCentre,
                        'noPatient'         => $getDemande->noPatient,
                        'codeEtude'         => $getDemande->codeEtude,
                        'nature'            => $getDemande->idnature,
                        'date'              => $getDemande->date,
                        'cout'              => $getDemande->cout,
                        'lieu_depart'       => $getDemande->lieu_depart,
                        'lieu_arrivee'      => $getDemande->lieu_arrivee,
                        'distance_trajet'   => $getDemande->distance_trajet,
                        'id_nb_cv'          => $getDemande->id_nb_cv,
                        'numero_cheque'    => $getDemande->numero_cheque,
                        'idTypeVisite'      => $getDemande->idTypeVisite,
                        'statut' => $getDemande->statut,
                        'beneficiary_category' => $getDemande->beneficiary_category,
                        'duplicated-demand'            => $getDemande->is_duplicated_by_admin === "1" || $getDemande->is_duplicated === "1" ? "on" : "off",
                        'duplicationComment'            => $getDemande->duplicationComment === null ? '' : $getDemande->duplicationComment,
                        /* fiche 145 */
                        'idcodepays'    => $getDemande->id_code_pays,
                ];
                if (!$data["auth_user_is_pseudonymized"]) {
                    $simple_admin_values = [
                        'initialesPatient'  => $getDemande->initialesPatient,
                        'nom_patient'               => $getDemande->nom,
                        'prenom_patient'            => $getDemande->prenom,
                        'typePaiement'      => $getDemande->typePaiement,
                        'nomPaiement'       => $getDemande->nomPaiement,
                        'payment_lastname'  => $getDemande->payment_lastname,
                        'payment_firstname' => $getDemande->payment_firstname,
                        'adressePaiement'   => $getDemande->adressePaiement,
                        'paysPaiement'      => $getDemande->paysPaiement,
                        'villePaiement'     => $getDemande->villePaiement,
                        'codepostalPaiement' => $getDemande->codepostalPaiement,
                        'ruePaiement'   => $getDemande->ruePaiement,
                        'bicPaiement'   => $getDemande->bicPaiement,
                        'name_bankPaiement' => $getDemande->name_bankPaiement,
                        'emailPaiement'     => $getDemande->emailPaiement,
                        'telephonePaiement' => $getDemande->telephonePaiement,
                        'ribPaiement'       => $getDemande->ribPaiement,
                        'ribUpload'         => $getDemande->ribUpload,
                        /* fiche 145 */
                        'idcodepays'    => $getDemande->id_code_pays,
                        'justificatif'      => $getDemande->justificatif,
                    ];
                    $old_values = array_merge($old_values, $simple_admin_values);
                } 
                
                // liberer la valeur porst submit avant  de les envoyer aux parametre du model
                unset($_POST["formSubmit"]);
                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d H:i:s');
                $users       = $this->user->getRows(array('id' => $this->session->userdata('userId')));
                [$beneficiary_category,$payment_lastname, $payment_firstname] = $this->getBeneficiaryCategoryAndName();
                if (($data["auth_user_is_pseudonymized"] && $type_user_demande === "P")
                    || ($data["auth_user_is_pseudonymized"] && ($type_user_demande === "C" && $type_demande == "PATIENT"))
                ){
                    $detail_modifaudit = $this->arr_comparePseudo($old_values, $_POST, $users['role']);
                } else {
                    $detail_modifaudit = $this->arr_compare1($old_values, $_POST, $users['role']);
                }

                // stockage des statistiques vérificateur
                $validator_stat_id = $this->storeStat($old_values, false);
                if($validator_stat_id === null){
                    $this->session->set_flashdata('error_msg', array("msg" => trans('error_processing_verification')));
                    redirect($this->uri->uri_string());
                }

                $datas = array(
                    'id_user'      => $users['id'],
                    'id_demande'   => $id,
                    'mail'         => $users['email'],
                    'pseudo'       => $users['name'],
                    'prenom'       => $users['username'],
                    'action'       => 'MODIFY_NEW_REQUEST',
                    'date_modif'   => $resultNow,
                    'role'         => $users['role'],
                    'ip'           => $this->getClientIpServer(),
                    'detail_modif'  => $detail_modifaudit
                );

                $dates       = new DateTime('now');
                $resultNow   = $dates->format('Y-m-d');
                list($year, $month, $day) = explode("-", $resultNow);
                $i = 0;
                //$users       = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
                $user_role = $users["role"];
                
                //insertion de l'audit trail
                if (!empty(json_decode($datas['detail_modif']))) {
                    $this->Audittrail->insertData($datas);
                }

                if ($this->input->post('nom') != "") {
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != "") {
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient = "";
                if ($prenom != "" && $nom != "") {
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }
                // ajout indicateur pour la nature de depense des accompagnteurs
                $accompagnateur = 0;
                if (isset($_POST['accompagnateur'])) {
                    $accompagnateur = 1;
                }
                // mise ? jour de la demande (les rib et pj)
                $this->demande->updatePJ($id, $ribUpload, $justificatif, $initialesPatient, "", $accompagnateur, "", "");
                // extraire l' initiale patient
                if ($this->input->post('nom') != "") {
                    $nom = strip_tags($this->input->post('nom'));
                }
                if ($this->input->post('prenom') != "") {
                    $prenom = strip_tags($this->input->post('prenom'));
                }
                $initialesPatient = "";
                if ($prenom != "" && $nom != "") {
                    $initialesPatient = ucfirst($prenom[0]) . ucfirst($nom[0]);
                }

                //mise ? jours info patient pendant la validation d'une demande 04112021
                $noCentre          = $this->input->post('noCentre');
                $noPatient         = $this->input->post('noPatient');
                $idEtude           = $this->input->post('idEtude');
                $noms               = $this->input->post('nom');
                $prenoms            = $this->input->post('prenom');

                if (in_array($user['role'], ['administrator', 'validator', 'administratorpseudo', 'validatorpseudo'])) {
                    if ($this->input->post('no_centre') != "" && $this->input->post('no_centre') != null) {
                        $noCentre = $this->input->post('no_centre');
                    }
                    if ($this->input->post('no_patient') != "" && $this->input->post('no_patient') != null) {
                        $noPatient = $this->input->post('no_patient');
                    }

                    if ($this->input->post('code') != "" && $this->input->post('code') != null) {
                        $idEtude = $this->input->post('code');
                    }
                    //nom et prenom patient devient modifiable si le demandeur est tiers 04112021
                    if (isset($user['type_user']) == 'T') {

                        if ($this->input->post('nom_patient') != "" && $this->input->post('nom_patient') != null) {
                            $noms = $this->input->post('nom_patient');
                        }
                        if ($this->input->post('prenom_patient') != "" && $this->input->post('prenom_patient') != null) {
                            $prenoms = $this->input->post('prenom_patient');
                        }
                    }
                }
                if ($prenoms != "" && $noms != "") {
                    $initialesPatient = ucfirst($prenoms[0]) . ucfirst($noms[0]);
                }

                $type_visite = null;
                if ($this->input->post('type_visite') != "" && $this->input->post('type_visite') != null) {
                    $type_visite = $this->input->post('type_visite');
                }
                // ajout code Etude, num patient, num centre, initiales patient pour ?tre mis ? jour by Lalaina 24092021
                $dataUpdate = array(
                    'noCentre'          => $noCentre,
                    'noPatient'         => $noPatient,
                    'idEtude'           => $idEtude,
                    'typePaiement'      => $this->input->post('typePaiement'),
                    'beneficiary_category' => $beneficiary_category,
                    'nom'               => $noms,
                    'prenom'            => $prenoms,
                    'initialesPatient'  => $initialesPatient,
                    'payment_lastname'  => $payment_lastname,
                    'payment_firstname' => $payment_firstname,
                    'adressePaiement'   => $this->input->post('adressePaiement'),
                    'paysPaiement'   => $this->input->post('paysPaiement'),
                    'villePaiement'   => $this->input->post('villePaiement'),
                    'codepostalPaiement'   => $this->input->post('codepostalPaiement'),
                    'ruePaiement'   => $this->input->post('ruePaiement'),
                    'bicPaiement'   => $this->input->post('bicPaiement'),
                    'name_bankPaiement' => $this->input->post('name_bankPaiement'),
                    'emailPaiement'     => $this->input->post('emailPaiement'),
                    'telephonePaiement' => $this->input->post('telephonePaiement'),
                    /* fiche 145 */
                    'ribPaiement'       => $this->input->post('ribPaiement'),
                    'idcodepays'       => $this->input->post('idcodepays'),
                    
                    'nature'            => $this->input->post('nature'),
                    'date'              => $this->input->post('date'),
                    'cout'              => $this->input->post('cout'),
                    'numero_cheque'     => $this->input->post('numero_cheque'),
                    'distance_trajet'   => $this->input->post('distance_trajet'),
                    'idTypeVisite'      => $type_visite,
                    'id_nb_cv'             => $this->input->post('nb_cv'),
                    'lieu_depart'       => $this->input->post('lieu_depart'),
                    'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                    'validatorComment' => $this->input->post('validatorComment'),
                    'accompagnateur'    => $accompagnateur,
                    'dateTreatment'         => date("d/m/Y"),
                    'forLaboComment' => $this->input->post('forLaboComment'), //ajout commentaire ? l'attention du labo (code de ER)
                    'is_duplicated' => $is_duplicated ? 1 : 0,
                    'duplicationComment'     => $this->input->post('duplicationComment') === "" 
                        ? ($is_duplicated ? "N/A" : "") 
                        : $this->input->post('duplicationComment'),
                    "validator_stat_id" => $validator_stat_id
                );

                $type_user_demande = $getDemande->type_user;
                $type_demande = $getDemande->typePaiement;

                if (
                    ($data["auth_user_is_pseudonymized"] && $type_user_demande === "P")
                    || ($data["auth_user_is_pseudonymized"] && ($type_user_demande === "C" && $type_demande == "PATIENT"))
                ) {
                    // Si l'utilisateur a un rôle pseudonymisé, ne mettre à jour que ces champs spécifiques
                    $dataUpdate = array(
                        'idEtude'           => $this->input->post('idEtude'),
                        'noPatient'         => $this->input->post('noPatient'),
                        'noCentre'          => $this->input->post('noCentre'),
                        'beneficiary_category' => $beneficiary_category,
                        'nature'           => $this->input->post('nature'),
                        'date'             => $this->input->post('date'),
                        'cout'             => $this->input->post('cout'),
                        'numero_cheque'    => $this->input->post('numero_cheque'),
                        'distance_trajet'   => $this->input->post('distance_trajet'),
                        'id_nb_cv'             => $this->input->post('nb_cv'),
                        'lieu_depart'       => $this->input->post('lieu_depart'),
                        'lieu_arrivee'      => $this->input->post('lieu_arrivee'),
                        'verificatorComment' => $this->input->post('verificatorComment'),
                        'idTypeVisite'      => $type_visite,
                        'forLaboComment' => $this->input->post('forLaboComment')
                    );
                }

                $this->demande->updateDemande($id, $dataUpdate);

                $LesModification = "";

                $dates       = new DateTime('now');
                $resultNow  = $dates->format('Y-m-d H:i:s');
                $users      = $this->user->getRows(array('id' => $this->session->userdata('userId')));

                //Commentaire v&eacute;rificateur
                $validatorComment = $_POST['validatorComment'];
                $validatorChange = "";

                if ($validatorComment == "") {
                    $validatorComment = "N/A";
                }


                /* fiche 041 */
                $currentStatut = $this->demande->getStatut($id);


                switch ($this->input->post('statut')) {
                    /* fiche 041 */
                    case 'validated':
                        if (in_array($currentStatut, ['CHECKED', 'EN_ATTENT_VALID'])) {
                            $modifierCurrent = array(array(
                                'label1' => 'statut',
                                'label2' => 'changeto',
                                'oldVal' => $currentStatut,
                                'newVal' => $is_duplicated ? 'REJECTED' : 'VALIDATED_PS'
                            ));
                        }
                        $datas = array(
                            'id_user'       => $users['id'],
                            'id_demande'    => $id,
                            'mail'          => $users['email'],
                            'pseudo'        => $users['name'],
                            'prenom'        => $users['username'],
                            'action'        => 'VALIDATE_REQUEST',
                            'date_modif'    => $resultNow,
                            'role'          => $users['role'],
                            'ip'            => $this->getClientIpServer(),
                            'detail_modif'   => json_encode($modifierCurrent),
                            'validatorComment'   => $validatorComment
                        );
                        $this->Audittrail->insertData($datas);
                        $this->demande->validateDemande1($id, $is_duplicated ? "REJECTED" : "VALIDATED_PS");

                        $is_without_labo = $this->demande->isWithoutLabo($id);
                        $status_msg_text = $is_without_labo ? trans('status_validated_without_labo') : trans('msg_after_validate_tosend-tolab_request');
                        $status_msg_text = $is_duplicated ? trans('rejected_for_duplicate') : $status_msg_text;
                        $status_msg = array("msg" => "|" . $status_msg_text);
                        $this->session->set_flashdata('status_msg', $status_msg);
                        
                        //insertion alert non envoie rib ajouter by Bruce 12112021
                        $status_file_msg = array();
                        if ($resultat_insertion_rib != '') {
                            $status_file_msg['msg_rib'] = "|" . $resultat_insertion_rib;
                        }
                        if ($resultat_insertion_pj != '') {
                            $status_file_msg['msg_pj'] = "|" . $resultat_insertion_pj;
                        }
                        if (count($status_file_msg) != 0) {
                            $this->session->set_flashdata('status_file_msg', $is_duplicated ? trans("rejected_for_duplicate") : $status_file_msg);
                        }
                        
                        if($is_without_labo){
                            redirect('dashboard/validated-without-labo');
                            return;
                        }

                        redirect($is_duplicated ? 'dashboard/rejected' : 'dashboard/validated_ps');
                        break;
                    case 'refused':
                        /* fiche 041 */
                        if (in_array($currentStatut, ['CHECKED', 'EN_ATTENT_VALID'])) {
                            $modifierCurrent = array(array(
                                'label1' => 'statut',
                                'label2' => 'changeto',
                                'oldVal' => $currentStatut,
                                'newVal' => 'REJECTED'
                            ));
                        }

                        $datas = array(
                            'id_user'               => $users['id'],
                            'id_demande'            => $id,
                            'mail'                  => $users['email'],
                            'pseudo'                => $users['name'],
                            'prenom'                => $users['username'],
                            'action'                => 'REFUSE_CHECKED_REQUEST',
                            'date_modif'            => $resultNow,
                            'role'                  => $users['role'],
                            'ip'                    => $this->getClientIpServer(),
                            'detail_modif'          => json_encode($modifierCurrent),
                            'validatorComment'      => $_POST['validatorComment']
                        );
                        //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                        $roler = $users['role'];
                        $nomr = $users['name'];
                        $this->demande->updateRefus($id, $roler, $nomr);
                        $this->Audittrail->insertData($datas);

                        $this->demande->rejectDemandeValidator($id, date("d/m/Y"), $_POST['validatorComment']);

                        // envoi mail de notification au patient : email du paiement de la demande refus?e

                        $sDestinataire = $this->input->post('emailPaiement');
                        $sExpediteur = $this->config->item('from_email');
                        $SujetMail = trans('mail_subject');


                        $sMsgNotification =   utf8_encode(trans('hello'));
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .=  str_replace("%s", $id, trans('mail_notification_refus1'));
                        $sMsgNotification .= str_replace("%s", "PHARMASPECIFIC", trans('mail_notification_refus2'));
                        $sMsgNotification .= "\r\n";
                        //suppression utf8_encode pour les commentaires saisies 30/07/2021
                        $sMsgNotification .= str_replace("%s", $_POST['validatorComment'], trans('mail_notification_refus3'));
                        $sMsgNotification .= "\r\n";

                        $sMsgNotification .= utf8_encode(trans('more_info'));

                        $sMsgNotification .= "\r\n";
                        $lien_confirm = "https://remboursement.pharmaspecific.com/";
                        $sMsgNotification .= html_entity_decode($lien_confirm, ENT_HTML5);
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= "\r\n";
                        $sMsgNotification .= trans('mail_inscription4');

                        $this->envoiMailNotification($sDestinataire, $sExpediteur, $SujetMail, $sMsgNotification);


                        $status_msg = array("msg" => "|" . trans('msg_after_refused_request'));

                        $this->session->set_flashdata('status_msg', $status_msg);

                        redirect("dashboard/rejected");
                        break;

                        /* fiche 041 */
                        case 'en_attent_valid':
                            $modifierCurrent = array(array(
                                'label1' => 'statut',
                                'label2' => 'changeto',
                                'oldVal' => 'CHECKED',
                                'newVal' => $is_duplicated ? "REJECTED" : "EN_ATTENT_VALID"
                            ));

                        $datas = array(
                            'id_user'               => $users['id'],
                            'id_demande'            => $id,
                            'mail'                  => $users['email'],
                            'pseudo'                => $users['name'],
                            'prenom'                => $users['username'],
                            'action'                => 'EN_ATTENT_VALIDVALID',
                            'date_modif'            => $resultNow,
                            'role'                  => $users['role'],
                            'ip'                    => $this->getClientIpServer(),
                            'detail_modif'          => json_encode($modifierCurrent),
                            'validatorComment'      => $_POST['validatorComment']
                        );
                        
                        //insertion de l'audit trail
                        $this->Audittrail->insertData($datas);
                        $this->demande->validateDemandeattente($id, $is_duplicated ? "REJECTED" : "EN_ATTENT_VALID");

                        redirect("dashboard/checked");
                        break;
                }
            } else {
                $statu_msg = array(
                    "msg" => " | " . 'Cette modification est en doublon avec une autre demande'
                );
                $this->session->set_flashdata('doublon_msg', $statu_msg);
                redirect($this->uri->uri_string());
            }
            // FIN TRAITEMENT DE MISE A JOUR**********************************************
        }
     }
    /**
     * Mettre à jour les informations de la demande concernée et son statut par "validée par labo" ou "refusée" suivi d'un mail de notification
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function validerlabo($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "PENDING_LABO");
        
    	$data = $this->data;
        
        $data['demande'] = $this->demande->getById($id);
        
        
        
        $this->load->view('demandes/validateLabo', $data);
        
        // SI la demander est ? valider
        if($this->input->post('validation_labo_status') == 'validated' OR $this->input->post('validation_labo_status') == 'hors_bareme')
        {
            $validatorLaboComment = $_POST['validatorLaboComment'];
            
            $dateTreatment = date("d/m/Y");
            
            if($_POST["validation_labo_status"] == "validated") {
                $laboStatus = "Valid&eacute;";
            }
            else if($_POST["validation_labo_status"] == "hors_bareme") {
                $laboStatus = "Hors bar&egrave;me";
            }
            
            $validatorLaboComment = $laboStatus . "<br />" . $validatorLaboComment;
            
        	$this->demande->validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus);
    	
    		$status_msg = array("msg" => "|" .trans('msg_after_validate_request'));
        	$this->session->set_flashdata('status_msg', $status_msg);
        	
        	redirect("dashboard/pending_labo");
        }
        
        //Si la demnde est ? mettre en attente
        if($this->input->post('validation_labo_status') == 'en_attente')
        {
            $validatorLaboComment = $_POST['validatorLaboComment'];
            
            $laboStatus = "En attente";
            
        	$this->demande->pendingDemandeLabo($id, $validatorLaboComment, $laboStatus);
            
            $status_msg = array("msg" => "|" .trans('msg_after_pending_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
        	
        	redirect("dashboard/pending_labo");
        }
        
        //si la demande est ? R?fuser
        if($this->input->post('validation_labo_status') == 'refused')
        {
           
        	$this->demande->rejectDemande($id, date("d/m/Y"));
        	
        	
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * Charger la vue du paiemnt stripe (NON FOCNTIONNEL)
     * @param number $id : identifiant de la demande mettre à jour
     * @author Elia
     * @version 1.1.3
     */
    public function paiementStripe($id = 0) {
       // $this->checkDemandStatus($id, "VALIDATED_LABO");
        $this->load->view('demandes/paiementStripe');
        
    }
    /**
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function payer($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "VALIDATED_LABO");
        
    	$data = $this->data;
        $data['nature_deplacement'] = array(
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;?ner',
            'H&agrave;?tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        );
        $responseDemande = $this->demande->getById($id);
        $getDemande = clone $responseDemande;
        $data['demande'] = $responseDemande;
        $demandes_data = $this->Audittrail->getByDemande($id);        
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
		$res = $this->Audittrail->detailAuditTrail($id);
        $data_toPseudo = array();
        if ($user['role'] == "checkerpseudo" || $user['role'] == "validatorpseudo" || $user['role'] == "administratorpseudo") {
            
            $data['demande']->nom = pseudonymizeName($data['demande']->nom,"");
            $data['demande']->prenom = pseudonymizeName("",$data['demande']->prenom);
            $data_toPseudo = [
                'name' => $getDemande->nom,
                'firstname' => $getDemande->prenom];
            
            if($data['demande']->type_user=="P"){                    
                    $data['demande']->nomDemandeur = pseudonymizeName($data['demande']->nomDemandeur,"");
                    $data['demande']->prenomDemandeur = pseudonymizeName("",$data['demande']->prenomDemandeur);
            }
            if ($data['demande']->typePaiement=="PATIENT") {
                $data['demande']->payment_lastname = $data["demande"]->payment_lastname ? pseudonymizeName($data['demande']->payment_lastname,"") : $data['demande']->payment_lastname;
                $data['demande']->payment_firstname = $data["demande"]->payment_firstname ? pseudonymizeName("",$data['demande']->payment_firstname) : $data['demande']->payment_firstname;
                $data['demande']->nomPaiement = $data["demande"]->payment_lastname === null ? pseudonymizeBeneficiaryName($data['demande']->nomPaiement) : $data['demande']->nomPaiement;
                $data['demande']->emailPaiement =pseudonymizeEmail($data['demande']->emailPaiement, $getDemande->nom, $getDemande->prenom);
                $data['demande']->telephonePaiement =pseudonymizePhone($data['demande']->telephonePaiement);
                $data['demande']->adressePaiement =pseudonymizeAddress($data['demande']->adressePaiement);
                $data['demande']->ribPaiement =masquerRIB($data['demande']->ribPaiement);
                $data['demande']->bicPaiement =pseudonymizeBic($data['demande']->bicPaiement);
                $data['demande']->ruePaiement ="";                
                $data['demande']->name_bankPaiement =pseudonymizeBankName($data['demande']->name_bankPaiement);
                
                $data_toPseudo = [
                    'name' => $getDemande->nom,
                    'firstname' => $getDemande->prenom,
                    'beneficiary_name' => $getDemande->nomPaiement,
                    'payment_lastname' => $getDemande->payment_lastname,
                    'payment_firstname' => $getDemande->payment_firstname,
                    'rib'              => $getDemande->ribPaiement,
                    'bic'              => $getDemande->bicPaiement,
                    'address'          => $getDemande->adressePaiement,
                    'email'            => $getDemande->emailPaiement,
                    'phone'            => $getDemande->telephonePaiement,
                    'bank'             => $getDemande->name_bankPaiement];
            }            
            //var_dump($data_toPseudo) ;
            foreach($res as $audit){
                
                if (!empty(json_decode($audit->detail_modif))) {
                        $audit->detail_modif = pseudonymizeDetail_modifAuditrail(json_decode($audit->detail_modif),(array)$data_toPseudo);
                       //var_dump($audit->detail_modif) ;
                }
                $usraudit = $this->user->getById($audit->id_user);
                
                if ($usraudit->type_user=="P") {                    
                    $audit->nomUser= pseudonymizeName($usraudit->nom,"");
                    $audit->prenomUser= pseudonymizeName("",$usraudit->prenom);
                }else{                   
                    $audit->nomUser= $usraudit->nom;
                    $audit->prenomUser= $usraudit->prenom;
                }
            }
        }else{
            foreach($res as $audit){                
                
                $usraudit = $this->user->getById($audit->id_user);                
                $audit->nomUser= $usraudit->nom;
                $audit->prenomUser= $usraudit->prenom;
            }
        }
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
		$validateur ="";
		$nom_labo="";
		$payeur="";
		$description="";
        $date_verification = "";
        $comment_verification = "";
		$date_edit = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $date_paiement = "";
        $comment_validation ="";
        $comment_paiement ="";
        $forLaboComment =$getDemande->forLaboComment; // afficher le commentaire ? l'attention dulabo ( code ER)
        
        foreach($demandes_data as $info){
            
                $id_demande = $info->id_demande;
                
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom.' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->detail_modif;
                        break;
                   case 'CHECK_REQUEST':
                       $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        $description = $info->detail_modif;
                        break;
                   case 'SEND_LABO_REQUEST':
                       $date_envoi_labo = $info->date_modif;
                       $nom_envoie_labo = $info->prenom.' '.$info->nom;
                       $description = $info->detail_modif;
                       break;
                   case 'VALIDATE_LABO_REQUEST':
                       $date_labo = $info->date_modif;
                       $comment_labo = $info->validatorLaboComment;
                       $nom_valide_labo = $info->prenom.' '.$info->nom;
                       $description = $info->detail_modif;
                       break;
                        //'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;' OR 
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                        $description = $info->detail_modif;
                            break;
                    case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        //$comment_payment = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
                        $comment_paiement = $info->payerComment;
                        $description = $info->detail_modif;
                        break;
					case 'REFUSE_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                       // $comment_paiement = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
                        $comment_paiement = $info->payerComment;
                        $description = $info->detail_modif;
                        break;
				}
               
            }
            
            
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
				'editeur' => $editeur,
                'verificateur' => $verificateur,
                'description' => $description,
				'date_edit' => $date_edit,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
				'validateur' => $validateur,
				'nom_labo' => $nom_labo,
                'comment_paiement' => $comment_paiement,
                'forLaboComment' => $forLaboComment// ajout commentaire ? l'attention du labo ( code ER)
            );
        
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $data['InfoDevise'] = $this->devise->getById($this->session->userdata('iddevise'));
        $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
        $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
        $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
        $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
            return $part !== $reverse_name_parts[0];
        })) : $data["demande"]->payment_firstname;
        $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
        $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;
        $data['payment_lastname'] = $this->is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
        $data['payment_firstname'] = $this->is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;
        $this->load->view('demandes/toPay', $data);
        
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $users      = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        
        if($this->input->post('payment_status') == 'paid') {
            $dateTreatment = date("d/m/Y");
            
            $payerComment = $this->input->post('payerComment');
            $forLaboComment = $this->input->post('forLaboComment');
            $dateReellePaiement = $this->input->post('dateReellePaiement'); //ajout date réelle de paiement by Bruce 17112021
            //$detail_modif = "Statut <b>" .trans('VALIDATED_LABO') . "</b>" .trans('changeto') . "<b>" .trans('PAID') . "</b><br>";
            $modifierCurrent=array(array(
                'label1'=>'statut',
                'label2'=>'changeto',
                'oldVal'=>'VALIDATED_LABO',
                'newVal'=>'PAID'
            ));
            $datas = array(
                'id_user'               => $users['id'],
                'id_demande'            => $id,
                'mail'                  => $users['email'],
                'pseudo'                => $users['name'],
				'prenom'                => $users['username'],
                'action'                => 'ACCEPT_REMB_REQUEST',
                'date_modif'            => $resultNow,
                'role'                  => $users['role'],
                'ip'                    => $this->getClientIpServer(),
                'payerComment'          => $payerComment,
                'detail_modif'   => json_encode($modifierCurrent)
            );
            $this->Audittrail->insertData($datas);
			
            $this->demande->pay($id, $dateTreatment, $payerComment,$forLaboComment,$dateReellePaiement, $users['id']); //ajout date réelle de paiement by Bruce 17112021
    	
            $status_msg = array("msg" => "|" .trans('msg_rembourser_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
    
            //Envoyer un email au patient quand il est pay?
            $infopayer = $this->demande->getById($id);
            $email_patient = $infopayer->emailPaiement;            
            $infodemandeur = $this->user->getById($infopayer->id_user);
            //$Patient = $this->config->item('copy_email');//************ pour test $etude->laboEmail;
            $this->load->library('email');
            $config = array(
                'protocol'  => 'smtp',
                'smtp_host' => 'ssl://smtp.ionos.fr',
                'smtp_port' => 465,
                'smtp_user' => 'noreply@pharmaspecific.com',
                'smtp_pass' => 'Noreply321!',
                'mailtype'  => 'text',
                'charset'   => 'utf-8',
                'wordwrap' => 'TRUE',
                'wrapchars' => 100,
                'send_multipart'=> 'TRUE',
                'header' => 'Content-type:text/html',
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");
            
            $message  = trans('hello') .", ";
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= trans('msg_email_payer') ;
            $message .= "\r\n";
            $message .= trans('num_demand') .": ".$id;
            $message .= "\r\n";
            $message .= trans('study') .": ".$infopayer->codeEtude;
            $message .= "\r\n";
            $message .= trans('mdate_visit') .$infopayer->date;
            $message .= "\r\n";
            $message .= trans('nature_of_expense') .": ".trans($infopayer->nature) ;
            $message .= "\r\n";
            $message .= trans('cout') .": ".$infopayer->cout;
            $message .= "\r\n";
            //ajout commentaire paiement dans le detail de l'email 27072021
            $message .= trans('num_fact') .": ".$infopayer->numero_cheque."  ".$infopayer->payerComment;
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= trans('mail_inscription4') ;
            
            $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
            $this->email->to(array($email_patient,$infodemandeur->email));
            
            $this->email->bcc('formulairepatient2@pharmaspecific.fr',1);
            $this->email->subject(trans('sujet_msg') );
            $this->email->message($message)  ;
            
            if (!$this->email->send()){
                $status_msg = array('msg' => trans('echec_mail').$this->email->print_debugger());
                $this->session->set_flashdata('status_msg', $status_msg);
            }else{
                $status_msg = array("msg" => "|" .trans('email_payer') );
                $this->session->set_flashdata('status_msg', $status_msg);
            }
            $this->email->clear();
            // unset($this->email);
            
            
             redirect("validated_labo/validated_labo");
        }
        
        if($this->input->post('payment_status') == 'refused') {
           
				$dateTreatment = date("d/m/Y");
                $payerComment = $this->input->post('payerComment');
                $forLaboComment = $this->input->post('forLaboComment');
                //$detail_modif = "Statut <b>" .trans('VALIDATED_LABO'). "</b>" .trans('changeto'). "<b>" .trans('REJECTED'). "</b><br>";
                $modifierCurrent=array(array(
                    'label1'=>'statut',
                    'label2'=>'changeto',
                    'oldVal'=>'VALIDATED_LABO',
                    'newVal'=>'REJECTED'
                ));
                $datas = array(
                    'id_user'               => $users['id'],
                    'id_demande'            => $id,
                    'mail'                  => $users['email'],
                    'pseudo'                => $users['name'],
					'prenom'                => $users['username'],
                    'action'                => 'REFUSE_REMB_REQUEST',
                    'date_modif'            => $resultNow,
                    'role'                  => $users['role'],
                    'ip'                    => $this->getClientIpServer(),
                    'detail_modif'   => json_encode($modifierCurrent)
                );
                 //Enregistrer le nom_refus et role_refus dans la base by Lalaina 27072021
                 $roler = $users['role'];
                 $nomr = $users['name'];
                 $this->demande->updateRefus($id, $roler, $nomr);
                $this->Audittrail->insertData($datas);
                
                $this->demande->rejectDemande($id, $dateTreatment, $payerComment,$forLaboComment);
			
        	// envoi mail de notification au patient : email du paiement de la demande refus?e
        	
        	$sDestinataire= $getDemande->emailPaiement;
        	$sExpediteur=$this->config->item('from_email');
        	$SujetMail=trans('mail_subject');
        	
        	
        	$sMsgNotification =   utf8_encode(trans('hello'));
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .=  utf8_encode(str_replace("%s", $id,trans('mail_notification_refus1')));
        	$sMsgNotification .= utf8_encode(str_replace("%s", "PHARMASPECIFIC",trans('mail_notification_refus2')));
        	$sMsgNotification .= "\r\n";
            //suppression utf8_encode pour les commentaires saisies 30/07/2021
        	$sMsgNotification .= str_replace("%s",$payerComment,trans('mail_notification_refus3'));
        	$sMsgNotification .= "\r\n";
        	
        	$sMsgNotification .= utf8_encode(trans('more_info'));
        	
        	$sMsgNotification .= "\r\n";
        	$lien_confirm = "https://remboursement.pharmaspecific.com/";
        	$sMsgNotification .= html_entity_decode($lien_confirm,ENT_HTML5);
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .= "\r\n";
        	$sMsgNotification .= utf8_encode(trans('mail_inscription4'));
        	
        	$this->envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification);
        	
        	
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));

                $this->session->set_flashdata('status_msg', $status_msg);

                redirect("dashboard/rejected");
        }
    }
    /**
     * @param number $id : identifiant de la demande concernée
     * Affiche les date de relance de la demande concernée
     * @author Lalaina
     * @version 1.1.3
     */
    public function historiqueRelance($id = 0){
        $data['relance'] = $this->historiqueRelance->getHistoriqueRelanceById($id);
        $this->load->view('demandes/historiqueRelance', $data);
    }
    /**
     * Mettre à jour  la date de relance de la demande concernée suivi d'un mail de notification
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina - Elia
     * @version 1.1.3
     */
    public function relancer($id = 0) {
        $datarelance = $this->demande->getById($id);
        $etude = $this->etude->getById($datarelance->id);
        
        $responsablelabo = $etude->laboEmail;
        $date = new DateTime('now');
        $resultNow = $date->format('Y-m-d H:i:s');
        $data_histo = array(
            "id_demande"=>$id,
            "date_relance"=>$resultNow
        );
        
        $this->historiqueRelance->insertData($data_histo);
        
        //Envoyer un email au labo
        $this->load->library('email');
        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.ionos.fr',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@pharmaspecific.com',
            'smtp_pass' => 'Noreply321!',
            'mailtype'  => 'text',
            'charset'   => 'utf-8',
            'wordwrap' => 'TRUE',
            'wrapchars' => 100,
            'send_multipart'=> 'TRUE',
            'header' => 'Content-type:text/html',
        );
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        
        $message  = utf8_encode('Bonjour, ');
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= utf8_encode("Ce mail notifie que Pharmaspecific vous relance la validation la demande de remboursement ci dessous : ");
        $message .= "\r\n";
        $message .= utf8_encode("N? de la demande : ").$id;
        $message .= "\r\n";
        $message .= utf8_encode("Code Etude  : ").$datarelance->codeEtude;
        $message .= "\r\n";
        $message .= utf8_encode("Code Visite : ").$datarelance->visite;
        $message .= "\r\n";
        $message .= utf8_encode("Nature de la d?pense : ").trans($datarelance->nature);
        $message .= "\r\n";
        $message .= "\r\n";
        $message .= utf8_encode("Exc?llente journ?e");
        
        $this->email->from($this->config->item('from_email'), 'Administrateur pharmaspecific');
        $this->email->to($responsablelabo);
        $this->email->cc('remboursementpatient@pharmaspecific.fr','Webmaster Pharmaspecific');
        $this->email->subject('Relance pour validation remboursement');
        $this->email->message($message)  ;
        
        if (!$this->email->send()){
            $status_msg = array('msg' => 'Echec Envoi mail :'.$this->email->print_debugger());
            $this->session->set_flashdata('status_msg', $status_msg);
        }else{
            $status_msg = array("msg" => "|" .trans('msg_relancer_request'));
            $this->session->set_flashdata('status_msg', $status_msg);
        }
        $this->email->clear();
        // unset($this->email);
        
    
	        redirect("dashboard/pending_labo");
    }
    /**
     * Mettre à jour le statut de la demande par "payé" ou "refusée" suivi d'un mail de notificatoin
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina
     * @version 1.1.3
     */
	public function voirp($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
       
        $this->checkDemandStatus($id, "PAID");
        
    	$data = $this->data;
        $data['demande'] = $this->demande->getById($id);
        $res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;

        // Definir l' utilisateur connecté comme "pseudonymisé" s'il possède un de ces roles @Mahery 109
        $this->is_user_pseudonymized = $user["role"] === "administratorpseudo" || $user["role"] === "checkerpseudo" || $user["role"] === "validatorpseudo";
        $data["auth_user_is_pseudonymized"] = $this->is_user_pseudonymized;

        $this->load->view('demandes/viewPaid', $data);
        
        if($this->input->post('payment_status') == 'paid') {
        	$dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
    	
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));
            $this->session->set_flashdata('status_msg', $status_msg);

            redirect("dashboard/rejected");
        }
        
        if($this->input->post('payment_status') == 'refused') {
        	$this->demande->rejectDemande($id, date("d/m/Y"));
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * Affiche toutes les informations de la demande concern?e 
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina
     * @version 1.1.3
     */
    public function voir($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "REJECTED");
        
    	$data = $this->data;
        $data['demande'] = $this->demande->getById($id);
        $demandes_data = $this->Audittrail->getByDemande($id);
        
		$res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
		$validateur ="";
		$nom_labo="";
		$payeur="";
		$nom_refus="";
		$description="";
		$date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
		$date_paiement = "";
        $comment_paiement ="";
		$role ="";
		$mail ="";
		$label_refus="";
        foreach($demandes_data as $info){
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    case 'MODIFY_NEW_REQUEST':
                        $editeur = $info->prenom.' '.$info->nom;
                        $date_edit = $info->date_modif;
                        $description = $info->description;
                        break;
                   case 'CHECK_REQUEST':
                       $verificateur = $info->prenom.' '.$info->nom;
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                        break;
                   case 'SEND_LABO_REQUEST':
                       $date_envoi_labo = $info->date_modif;
                       $nom_envoie_labo = $info->prenom.' '.$info->nom;
                       break;
                   case 'VALIDATE_LABO_REQUEST':
                       $date_labo = $info->date_modif;
                       $comment_labo = $info->validatorLaboComment;
                       $nom_valide_labo = $info->prenom.' '.$info->nom;
                       break;
                        //'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;' OR 
                    case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                            break;
					case 'ACCEPT_REMB_REQUEST':
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        $payeur = $info->prenom.' '.$info->nom;
							break;
					case 'REFUSE_REQUEST' OR 'REFUSE_LABO_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
					    $nom_refus = $info->prenom.' '.$info->nom;
						$role = $info->role;
						$mail = $info->mail;
						$label_refus = $info->action;
						$date_verification = $info->date_modif;
						$verificateur = $info->prenom.' '.$info->nom;
						$comment_paiement = $info->payerComment;
						$date_paiement = $info->date_modif;
							break;
                }
               
            }
            
            if($label_refus ==''){
                $label_refus="REFUSE_REQUEST";
            }
            $data['demandeinfo']  = array(
                'id' => $id_demande,
				'editeur' => $editeur,
                'verificateur' => $verificateur,
				'date_edit' => $date_edit,
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'description' => $description,
				'validateur' => $validateur,
				'nom_labo' => $nom_labo,
				'payeur' => $payeur,
				'date_paiement' => $date_paiement,
                'comment_paiement' => $comment_paiement,
				'nom_refus' => $nom_refus,
				'role' => $role,
				'mail' => $mail,
				'refus' => $this->demande_action[$label_refus],
                'coderefus' => $label_refus
				
            );
            
        //echo "<script> alert $this->demande_action [$label_refus]</script>"; 
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $name_parts = $data['demande']->payment_lastname === null ? explode(" ", $data['demande']->nomPaiement) : [];
        $reverse_name_parts = count($name_parts) > 0 ? array_reverse($name_parts) : [];
        $payment_lastname = count($reverse_name_parts) > 0 ? $reverse_name_parts[0] : $data["demande"]->payment_lastname;
        $payment_firstname = count($name_parts) > 0 ? implode(" ", array_filter($name_parts, function($part) use($reverse_name_parts) {
            return $part !== $reverse_name_parts[0];
        })) : $data["demande"]->payment_firstname;
        $is_user_pseudonymized = $user['role'] === "administratorpseudo" || $user['role'] === "validatorpseudo" || $user['role'] === "checkerpseudo";
        $data['payment_lastname'] = $is_user_pseudonymized ? pseudonymizeName($payment_lastname, "") : $payment_lastname;
        $data['payment_firstname'] = $is_user_pseudonymized ? pseudonymizeName("", $payment_firstname) : $payment_firstname;
        $this->load->view('demandes/viewRefused', $data);
        
        if($this->input->post('payment_status') == 'paid') {
        	$dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
    	
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));

            $this->session->set_flashdata('status_msg', $status_msg);

            redirect("dashboard/rejected");
        }
        
        if($this->input->post('payment_status') == 'refused') {
        	$this->demande->rejectDemande($id, date("d/m/Y"));
			
        	$status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
        	
			$this->session->set_flashdata('status_msg', $status_msg);
				
			redirect("dashboard/rejected");
        }
    }
    /**
     * Affiche toutes les informations de la demande en attente de validation labo concernée 
     * Mettre à jour le statutde lademende concernée par "Validée par labo" ou  "Refusée" 
     * @param number $id : identifiant de la demande mettre à jour
     * @author Lalaina
     * @version 1.1.3
     */
    public function voir_enAttente_labo($id = 0) {
        //Rediriger vers la page users si $id ne correspond pas
        $this->checkDemandStatus($id, "PENDING_LABO");
        
        $data = $this->data;
        $data['nature_deplacement'] = array(
            'Ambulance / VSL Taxi - Aller',
            'Ambulance / VSL Taxi - Retour',
            'Avion Aller',
            'Avion retour',
            'Compensation de salaire',
            'D&eacute;jeuner',
            'D&agrave;?ner',
            'H&agrave;?tel',
            'Location d\'un appartement',
            'Logement chez un proche',
            'Parking',
            'P&eacute;age',
            'Train Aller',
            'Train Retour',
            'Transports en commun - Aller',
            'Transports en commun - Retour',
            'Pr&eacute;l&egrave;vement biologique',
            'V&eacute;hicule Personnel - Aller',
            'V&eacute;hicule Personnel - Retour',
        );
        $data['demande'] = $this->demande->getById($id);
        $demandes_data = $this->Audittrail->getByDemande($id);
        
		$res = $this->Audittrail->detailAuditTrail($id);
        $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
        $data['detailsAudit'] = $res;
        $data['user'] = $user;
        $data['status'] = $this->demande_status;
        $data['demandeinfo']  = array(
            'id_demande' => $id
        );
        
        $id_demande =$id;
		$editeur ="";
        $verificateur ="";
        $validateur ="";
        $nom_labo="";
        $payeur="";
        $nom_refus="";
        $description="";
		$date_edit = "";
        $date_verification = "";
        $comment_verification = "";
        $date_labo = "";
        $comment_labo = "";
        $date_validation = "";
        $comment_validation ="";
        $date_paiement = "";
        $comment_paiement ="";
        $role ="";
        $mail ="";
        
        foreach($demandes_data as $info){
            
            $id_demande = $info->id_demande;
            switch ($info->action) {
				case 'MODIFY_NEW_REQUEST':
                    $editeur = $info->prenom.' '.$info->nom;
                    $date_edit = $info->date_modif;
                   
                    break;                
                case 'CHECK_REQUEST':
                    $verificateur = $info->prenom.' '.$info->nom;
                    $date_verification = $info->date_modif;
                    $comment_verification = $info->verificatorComment;
                    break;
                case 'SEND_LABO_REQUEST':
                    $date_envoi_labo = $info->date_modif;
                    $nom_envoie_labo = $info->prenom.' '.$info->nom;
                    break;
                case 'VALIDATE_LABO_REQUEST':
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    $nom_valide_labo = $info->prenom.' '.$info->nom;
                    break;
                    //'Validation demande d&eacute;j&agrave;? v&eacute;rifi&eacute;' OR
                case 'VALIDATE_REQUEST':
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        $validateur = $info->prenom.' '.$info->nom;
                        $description = $info->description;
                        break;
                case 'ACCEPT_REMB_REQUEST':
                    $date_paiement = $info->date_modif;
                    $comment_paiement = $info->payerComment;
                    $payeur = $info->prenom.' '.$info->nom;
                    break;
                case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                    $nom_refus = $info->prenom.' '.$info->nom;
                    $role = $info->role;
                    $mail = $info->mail;
                    $date_paiement = $info->date_modif;
                    $comment_paiement = $info->payerComment;
                    break;
            }
            
        }
        
        
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'verificateur' => $verificateur,
            'date_verification' => $date_verification,
			'editeur' => $editeur,
            'date_edit' => $date_edit,            
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'validateur' => $validateur,
            'nom_labo' => $nom_labo,
            'payeur' => $payeur,
            'description' => $description,
            'date_paiement' => $date_paiement,
            'comment_paiement' => $comment_paiement,
            'nom_refus' => $nom_refus,
            'role' => $role,
            'mail' => $mail,
           
            
        );
        //echo "<script> alert $this->demande_action [$label_refus]</script>";
        
        $data['user']= $this->user->getRows(array('id'=>$this->session->userdata('userId')));
        $this->load->view('demandes/viewPendingLabo', $data);
        
        if($this->input->post('payment_status') == 'paid') {
            $dateTreatment = date("d/m/Y");
            
            $this->demande->pay($id, $dateTreatment);
            
            $status_msg = array("msg" => "|" .trans('msg_payer_request'));
            
            $this->session->set_flashdata('status_msg', $status_msg);
            
            redirect("dashboard/pending_labo");
        }
        
        if($this->input->post('payment_status') == 'refused') {
            $this->demande->rejectDemande($id, date("d/m/Y"));
            
            $status_msg = array("msg" => "|" .trans('msg_after_refused_request'));
            
            $this->session->set_flashdata('status_msg', $status_msg);
            
            redirect("dashboard/pendig_labo");
        }
    }
    /**
     *
     * FUNCTION NON UTILISEE
     */
    private function checkDemandStatus($id, $status) {
        $statusDemand = $this->demande->getById($id);
        
		if(is_array($status))
		{
			if(is_object($statusDemand))
			{
				if(!in_array($statusDemand->statut, $status))
				{
					redirect("users");
				}
			}
			else
			{
				redirect("users");
			}
		}
		else
		{
			if(is_object($statusDemand))
			{
				if($statusDemand->statut != $status)
				{
					redirect("users");
				}
			}
			else
			{
				redirect("users");
			}
		}
    }
    /**
     * Affiche et generer un fichier pdf contena ttoutes les informations de la demande concernée
     * @param number $id : identifiant de la demande concerné
     * @author Elia
     * @version 1.1.3
     */
    public function pdf_demande($id)
    {
        
        $getDemande = $this->demande->getById($id);
        $demandeUser = (array) $getDemande ;
        $user_demande = $demandeUser['id_user'];
        
        if ($this->session->userdata('isUserLoggedIn') && ($user_demande == $this->session->userdata('userId'))) {
            $data = $this->data;
            $demandes_data = $this->Audittrail->getByDemande($id);
            $getDemande = $this->demande->getById($id);
            $data['demande'] = $getDemande;
          
            
         
            $user = $this->user->getRows(array('id' => $this->session->userdata('userId')));
           $data['user'] = $user;
            $data['status'] = $this->demande_status;
            $data['demandeinfo']  = array(
                'id_demande' => $id
            );
            
            $id_demande =$id;
            $date_verification = "";
            $comment_verification = "";
            
            $date_labo = "";
            $comment_labo = "";
            
            $date_validation = "";
            $comment_validation ="";
            
            $label_refus="";
            $date_refus ="";
            $comment_refus="";
            
            $date_paiement ="";
            $comment_paiement ="";
            
            foreach($demandes_data as $info){
                
                $id_demande = $info->id_demande;
                switch ($info->action) {
                    
                    case 'CHECK_REQUEST'://verifi?
                        $date_verification = $info->date_modif;
                        $comment_verification = $info->verificatorComment;
                       break;
                       
                    case 'VALIDATE_REQUEST'://valid?
                        $date_validation = $info->date_modif;
                        $comment_validation = $info->validatorComment;
                        break;
                   
                    case 'SEND_LABO_REQUEST':// envoy? au labo
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        break;
                    case 'VALIDATE_LABO_REQUEST': //valid? par labo
                        $date_labo = $info->date_modif;
                        $comment_labo = $info->validatorLaboComment;
                        
                        break;
                    case 'ACCEPT_REMB_REQUEST': //rembours? A FAIRE
                        $date_paiement = $info->date_modif;
                        $comment_paiement = $info->payerComment;
                        
                        break;
                    case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                        
                        $label_refus = trans($info->action);
                        $date_refus = $info->date_modif;
                        $comment_refus= $info->verificatorComment.' '. $info->validatorComment.' '.$info->payerComment;
                       break;
                }
                
            }
            
            
            
            $data['demandeinfo']  = array(
                'id' => $id_demande,
                'verificateur' => 'PHARMASPECIFIC',
                'date_verification' => $date_verification,
                'comment_verification' => $comment_verification,
                'date_validation' => $date_validation,
                'comment_validation' => $comment_validation,
                'date_labo' => $date_labo,
                'comment_labo' => $comment_labo,
                'date_refus' => $date_refus,
                'label_refus'  => $label_refus,
                'comment_refus' => $comment_refus,
                'date_paiement'  => $date_paiement,
                'comment_paiement' => $comment_paiement,
            );
            
            $data['user'] = $this->user->getRows(array('id'=>$this->session->userdata('userId')));
            
            
            
            $this->load->helper('pdf_helper');
            $this->load->view('patients/FormulairePDF/contentpdf',$data);
            
        }else{
        
            redirect('users/login');
       
        }
         
    }
    
    /**
     * Envoyer un email de notification au patient
     * @param string $sDestinataire : adresse email du destinataire,
     * @param string $sExpediteur : adresse email de l'expediteur,
     * @param string $SujetMail : Le sujet du mail
     * @param string $sMsgNotification : le message corps du mail
     * @return boolean $envoieMail : vrai si l'email est envoyer , faux en cas d'echec d'envoi mail
     * @author Elia
     * @version 1.1.3
     */
    public function envoiMailNotification($sDestinataire,$sExpediteur,$SujetMail,$sMsgNotification)
    {
        //SMTP & mail configuration
        $this->load->library('email');
        
        $config = array(
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.ionos.fr',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@pharmaspecific.com',
            'smtp_pass' => 'Noreply321!',
            'mailtype'  => 'text',
            'charset'   => 'utf-8',
            'wordwrap' => 'TRUE',
            'wrapchars' => 100,
            'send_multipart'=> 'TRUE',
            'header' => 'Content-type:text/html',
        );
        
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        
        /* Set email content and send */
        $this->email->from($sExpediteur, 'Pharmaspecific');
        $this->email->cc('formulairepatient2@pharmaspecific.fr');
        //$this->email->bcc('remboursementpatient@pharmaspecific.fr',1);
        $this->email->to($sDestinataire);
        $this->email->subject($SujetMail);
        $this->email->message($sMsgNotification);
        
        $envoieMail= false;
        if ($this->email->send()){
            $envoieMail= true;
        }
        
       // $this->email->clear();
        return $envoieMail;
    }
    
}