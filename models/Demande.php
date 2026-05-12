<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des demandes
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Demande extends CI_Model
{
    /**
     *  Construteur de la classe Demande
     *  @author Elia - Lalaina
     *  @version 1.1.3
     */
    function __construct() {
        $this->patientTbl = 'demandes';
        $this->etudeTbl = 'etudes';
    }
    
    /**
     *  Sélectionner toutes les lignes des demandes selon les critére de recherche en paramétre d'entrée
     *  @param string $query : le critére de recherche soit :initialesPatient ou no Patient ou date de visite
     *  @author Smartellia
     *  @version 1.0
     */
	function fetch_data($query) {
		$this->db->select('*');
		$this->db->from('demandes');
		if($query != '') {
			$this->db->like('initialesPatient', $query);
			$this->db->or_like('noPatient', $query);
			$this->db->or_like('noCentre', $query);
			$this->db->or_like('date', $query);
		}
		$this->db->order_by('date', 'DESC');
		$this->return->db->get();
	}
	
	/**
     *  Selectionner toutes les informations des lignes de demandes  en statut "A rembourser" liees à l'étude en parametre d'entree
     *  @param string $statut : le statut de la demande : A rembourser
     *  @param number $idEtude : l'identifiant ded l'etude
     *  @author Elia
     *  @version 1.1.3
     */
    /* fiche 165 */
	//function getAcollade($statut,$idEtude){
    function getAcollade($statut, $idEtude, $limit = 100, $offset = 0){
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.nomPaiement AS nomPaiementnonPseudo');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_lastname AS payment_lastname_not_pseudo');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.payment_firstname AS payment_firstname_not_pseudo');
	    $this->db->select('demandes.paysPaiement AS paysPaiement');
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.ribPaiement AS ribPaiement');
		$this->db->select('demandes.ribPaiement AS ribPaiementnonPseudo');
	    $this->db->select('demandes.bicPaiement AS bicPaiement');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    
	    
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.paysTiers AS paysTiers');
	    $this->db->select('demandes.villeTiers AS villeTiers');
	    $this->db->select('demandes.zipTiers AS zipTiers');
	    $this->db->select('demandes.immeubleTiers AS immeubleTiers');
	    $this->db->select('demandes.rueTiers AS rueTiers');
	    
	    
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    
	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
	    
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
        $this->db->select('"edit" AS edition');
	    
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
	    $this->db->where("demandes.statut",$statut);
	    if(!empty($idEtude)){
	        $this->db->where("demandes.idEtude",$idEtude);
	    }
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        /* fiche 165 */
        $this->db->order_by('demandes.id ASC ');
        $this->db->limit((int)$limit, (int)$offset);


	    $query = $this->db->get();
	    return $query->result();
	    
	}
	/**
	 *  Selectionner toutes les informations des lignes de demandes filtrees par les criteres de recherche en parametre d'entree
	 *  @param array $params : le tableau de donnée contenant les critéres de recherche
	 *  @author Elia
	 *  @version 1.1.3
	 */
	
	function getRows($params = array()){
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    $this->db->select('demandes.adressePaiement AS adressePaiement');
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.paysTiers AS paysTiers');
	    $this->db->select('demandes.villeTiers AS villeTiers');
	    $this->db->select('demandes.zipTiers AS zipTiers');
	    $this->db->select('demandes.immeubleTiers AS immeubleTiers');
	    $this->db->select('demandes.rueTiers AS rueTiers');
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    $this->db->select('demandes.adminComment AS adminComment');
	    $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');

	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');        
	    $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date reelle de paiement by Bruce 17112021
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        /* fiche 041 */
	    $this->db->select('DATE_FORMAT(demandes.date_verif_attente, "%d/%m/%Y")  AS date_verif_attente');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_attente, "%d/%m/%Y")  AS date_valid_attente'); 
	    
	    //$this->db->select('demandes.nom_refus AS nom_refus');
	    //$this->db->select('demandes.role_refus AS role_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');

	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');
        $this->db->select('users.type_user AS typeUser'); // @Mahery 109
        $this->db->select('users.role AS user_role'); // @Mahery 109
        $this->db->select('typedevisite.nomVisite AS nomVisite');
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */
        
	    $this->db->order_by('demandes.id DESC');
	    //$query = $this->db->get();
	    //return $query->result();
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    //fetch data by conditions
	    if(array_key_exists("conditions",$params)){
	        foreach ($params['conditions'] as $key => $value) {
	            $this->db->where($key,$value);
	        }
	    }
	    
	    if(array_key_exists("id",$params)){
	        $this->db->where('id',$params['id']);
	        $query = $this->db->get();
	        $result = $query->row_array();
	    }else{
	        //set start and limit
	        if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
	            if ($params['limit'] > 0){
	                $offset = ($params['start']-1)*$params['limit'];
	                $this->db->limit($params['limit'],$offset);
	            }
	            
	        }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
	            if ($params['limit'] > 0){
	                $this->db->limit($params['limit']);
	            }
	        }
	        $query = $this->db->get();
	        if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
	            $result = $query->num_rows();
	        }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
	            $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
	        }else{
	            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
	        }
	    }
	    
	    //return fetched data
	    return $result;
	}

    




    
	/**
	 *  Selectionner toutes les informations des lignes de demandes filtrees par les criteres de recherche en parametre d'entree
	 *  @param array $params : le tableau de donnée contenant les critéres de recherche
	 *  @author Elia
	 *  @version 2.2.1
	 */
	/* fiche 041 */
	function getRows_attent($params = array()){
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.typePaiement AS typePaiement'); // @Mahery 109
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    $this->db->select('demandes.adressePaiement AS adressePaiement');	    
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.paysTiers AS paysTiers');
	    $this->db->select('demandes.villeTiers AS villeTiers');
	    $this->db->select('demandes.zipTiers AS zipTiers');
	    $this->db->select('demandes.immeubleTiers AS immeubleTiers');
	    $this->db->select('demandes.rueTiers AS rueTiers');
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    $this->db->select('demandes.adminComment AS adminComment');
	    $this->db->select('demandes.forLaboComment AS forLaboComment');
	    
	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');        
	    $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date reelle de paiement by Bruce 17112021
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
	    $this->db->select('DATE_FORMAT(demandes.date_verif_attente, "%d/%m/%Y")  AS date_verif_attente');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_attente, "%d/%m/%Y")  AS date_valid_attente'); 
	    
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');

	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');
        $this->db->select('users.type_user AS typeUser'); 
        $this->db->select('users.role AS user_role'); 
        $this->db->select('typedevisite.nomVisite AS nomVisite');
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
	    $this->db->order_by('demandes.id DESC');
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if (is_array($value)) {
                    $this->db->where_in($key, $value);
                } else {
                    $this->db->where($key, $value);
                }
            }
	    }
	    
	    if(array_key_exists("id",$params)){
	        $this->db->where('id',$params['id']);
	        $query = $this->db->get();
	        $result = $query->row_array();
	    }else{
	        if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
	            if ($params['limit'] > 0){
	                $offset = ($params['start']-1)*$params['limit'];
	                $this->db->limit($params['limit'],$offset);
	            }
	            
	        }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
	            if ($params['limit'] > 0){
	                $this->db->limit($params['limit']);
	            }
	        }
	        $query = $this->db->get();
	        if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
	            $result = $query->num_rows();
	        }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
	            $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
	        }else{
	            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
	        }
	    }
	    
	    return $result;
	}





	/**
	 *  Selectionner toutes les informations des lignes de demandes  filtrees par les criteres de recherche en parametre d'entree
	 *  @param array $params : le tableau de données contenant les critéres de recherche
	 *  @param number $id : L'identifiant du demandeur de la demande
	 *  @param number $idP : L'identifiant du patient ou tier concerné par la demande
	 *  @author Elia
	 *  @version 1.1.3
	 */
	function getRowsPatient($id,$idP,$params = array()){
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
      
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
		$this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    
	    
		$this->db->select('demandes.adresseTier AS adresseTier');
		$this->db->select('demandes.paysTiers AS paysTiers');
		$this->db->select('demandes.villeTiers AS villeTiers');
		$this->db->select('demandes.zipTiers AS zipTiers');
		$this->db->select('demandes.immeubleTiers AS immeubleTiers');
		$this->db->select('demandes.rueTiers AS rueTiers');
		
	
		$this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');

        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.cout_Kmfixe AS cout_Kmfixe');
        $this->db->select('etudes.cout_kmVP AS cout_kmVP');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->order_by('demandes.id DESC');
        //$query = $this->db->get();
        //return $query->result();
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $this->db->where('demandes.id_user', $id);
        $this->db->or_where('demandes.id_patient', $idP);
        //fetch data by conditions
       if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $offset = ($params['start']-1)*$params['limit'];
                    $this->db->limit($params['limit'],$offset);
                }
                
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $this->db->limit($params['limit']);
                }
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
    }
    
    /**
     *  Selectionner toutes les informations de toutes les lignes de demandes  filtrees par les criteres de recherche en parametre d'entree
     *  @param array $params : le tableau des donnees contenant les critéres de recherche
     *  @author Elia
     *  @version 1.1.3
     */
    function getAllRows($params = array())
	{
		$this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('demandes.numero_facture_MATPE AS numero_facture_MATPE');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');

        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
		$this->db->select('etudes.laboEmail AS laboEmail');
		$this->db->select('etudes.affiche_patient AS affiche_patient');
		$this->db->select('users.name AS nomDemandeur');
		$this->db->select('users.username AS prenomDemandeur');
		$this->db->select('users.type_user AS typeUser');
		
		$this->db->from($this->patientTbl);
		$this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->order_by('demandes.id DESC');
        //$query = $this->db->get();
        //return $query->result();
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $offset = ($params['start']-1)*$params['limit'];
                    $this->db->limit($params['limit'],$offset);
                }
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $this->db->limit($params['limit']);
                }
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
	}
    /**
     *  Selectionner toutes les informations de toutes les lignes de demandes  filtrees par les criteres de recherche en parametre d'entree
     *  @param array $params : le tableau des donnees contenant les critéres de recherche
     *  @author Bruce
     *  @version 1.1.3
     */
    function getAllRows_ci($params = array())
	{
		$this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('demandes.numero_facture_MATPE AS numero_facture_MATPE');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');

        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
		$this->db->select('etudes.laboEmail AS laboEmail');
		$this->db->select('etudes.affiche_patient AS affiche_patient');
		$this->db->select('users.name AS nomDemandeur');
		$this->db->select('users.username AS prenomDemandeur');

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
	    
		
		$this->db->from($this->patientTbl);
		$this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */
        
        //$this->db->where("demandes.idEtude=(select users.idEtude from users where users.id='".$params['conditions']['id_user']."')");/* faniry param fana */
        $this->db->order_by('demandes.id DESC');
        //$query = $this->db->get();
        //return $query->result();
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $offset = ($params['start']-1)*$params['limit'];
                    $this->db->limit($params['limit'],$offset);
                }
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $this->db->limit($params['limit']);
                }
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
	}
	
	/**
	 *  Selectionner toutes les informations des lignes de demandes lies a la liste des numero de centre en parametre d'entree
	 *  @param array $arr_noC : le tableau des donnees contenant la liste des numeros de centre 
	 *  @author Elia
	 *  @version 1.1.3
	 */
	public function getAllRowsIn($arr_noC) {
	    
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.typePaiement AS typePaiement');
	    $this->db->select('demandes.paymentMethod AS paymentMethod');
	    $this->db->select('demandes.statusRIB AS statusRIB');
	    $this->db->select('demandes.ribPaiement AS ribPaiement');
	    $this->db->select('demandes.ribUpload AS ribUpload');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
	    $this->db->select('demandes.payment_lastname AS payment_lastname');
	    $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.telephonePaiement AS telephonePaiement');
	    $this->db->select('demandes.adressePaiement AS adressePaiement');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.justificatif AS justificatif');
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    $this->db->select('demandes.adminComment AS adminComment');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	    $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');

	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	    //$this->db->where_in('demandes.noCentre', $arr_noC);
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    $this->db->order_by('demandes.id DESC');
	    
	    $query = $this->db->get();
	    return $query->result();
	}
	/**
	 *  Selectionner toutes les informations d'une demande du demandeur en parametre d'entree
	 *  @param number $id : L'identitifant de la demande (numero de la demande)
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.*');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');

        $this->db->select('nature.id AS idnature');/* faniry param fana*/
        
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
		$this->db->select('demandes.nature AS idNature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.statusRIB AS statusRIB');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement'); // ajout date réelle paiement by Bruce 17112021
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        //ajouter by bruce 17122021
        $this->db->select('demandes.lieu_depart AS lieu_depart');
        $this->db->select('demandes.lieu_arrivee AS lieu_arrivee');
        $this->db->select('demandes.distance_trajet AS distance_trajet');
        $this->db->select('demandes.nb_cv AS nb_cv');

        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
		$this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
		$this->db->select('etudes.laboEmail AS laboEmail');
		$this->db->select('etudes.affiche_patient AS affiche_patient');
		$this->db->select('etudes.cout_Kmfixe AS cout_Kmfixe');
		$this->db->select('etudes.cout_kmVP AS cout_kmVP');
        $this->db->select('etudes.pays AS pays');
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');

		$this->db->select('visite.description AS description');
		
		$this->db->select('users.name AS nomDemandeur');
		$this->db->select('users.username AS prenomDemandeur');
		$this->db->select('users.type_user AS type_user');
        $this->db->select('users.role AS user_role');
        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 145 */ 
        $this->db->select('code_pays.id as id_code_pays');
	    $this->db->select('code_pays.symbole_RIB as symbole_RIB');
        $this->db->select('code_pays.nombre_RIB AS nombre_RIB');
        $this->db->select('code_pays.nombre_BIC AS nombre_BIC');
        $this->db->select('code_pays.nombre_Tel AS nombre_Tel');
        /* fiche 170 */
        $this->db->select('parametrageetude.ribObligatoire AS ribObligatoire');

	    $this->db->select("
            CASE 
                WHEN users.type_user = 'T' THEN 'edit'
                WHEN users.type_user = 'C' AND demandes.typePaiement = 'TIER' THEN 'edit'
                ELSE 'voir'
            END AS edition
        ");
		
		$this->db->from($this->patientTbl);
		$this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('visite', 'visite.id = demandes.id_visite', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
        /*  fiche 145 */ 
        $this->db->join('code_pays','code_pays.id=demandes.idcodepays', 'left');
        /* fiche 170 */
        $this->db->join(
            'parametrageetude',
            'parametrageetude.idNature = demandes.nature AND parametrageetude.idEtudes = demandes.idEtude',
            'left'
        );
        
        $this->db->where('demandes.id',$id);
        
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 * Selectionner toutes les informations d'une demande du demandeur en parametre d'entree
	 * @param array $arr_id : le tableau de donnees contenant la liste selectionner
     * @param string $statut : le statut de la demande à selectionner
     * @param number $page : le numero de la paginnation en cours
     * @param number $limite : le nombre de ligne limite d'une paginnation
     * @param string $returntype : le type de resultat de recherche
     * @return boolean : retourne faux si aucun resultat de recherche trouve
     * @author Elia
	 * @version 1.1.3
	 */
    public function getByMultipleIdEtude($arr_id,$statut,$page=1, $limite,$returntype) {
        
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.statusRIB AS statusRIB');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date réelle paiement by Bruce 17112021
        /* fiche 041 */
	    $this->db->select('DATE_FORMAT(demandes.date_verif_attente, "%d/%m/%Y")  AS date_verif_attente');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_attente, "%d/%m/%Y")  AS date_valid_attente'); 

        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        
        $this->db->select('users.type_user AS typeUser'); // fiche 130
        $this->db->select('users.role AS user_role'); // fiche 130

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
	    
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */
	    
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        
        
        $this->db->order_by("DATE_FORMAT(`demandes`.`dateTreatment`, '%d/%m/%Y') desc", "");
        
        
        if($returntype == 'count'){
            $query = $this->db->get();
            $result = $query->num_rows();
        }else{
            if ($limite > 0){
                $offset = ($page-1)*$limite;
                $this->db->limit($limite,$offset);
            }
            $query = $this->db->get();
            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
        }
        return $result;
    }
    /**
     * Selectionner toutes les informations d'une liste des demandes dont les identitifants sont en parametre d'entree
     * @param array $arr_id : le tableau de donnees contenant la liste des numero de demande à selectionner
     * @author Elia
     * @version 1.1.3
     */
    
    public function getByMultipleId($arr_id) {
        
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.statusRIB AS statusRIB');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
	     $this->db->select('etudes.laboEmail AS laboEmail');
	     $this->db->select('etudes.affiche_patient AS affiche_patient');
	     
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->where_in('demandes.id', $arr_id);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc", "");
        
        $query = $this->db->get();
        return $query->result();
    }
    
     /**
     * Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $statut : le statut de la demande à chercher
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de lapage de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @return array  tableau de donnees resultat de  la recherche
     * @author Elia
     * @version 1.1.3
     */
    public function getSearch($statut, $search,$page,$limit){
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D�jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H�tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P�age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        
        
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        if($nature_depense != "") {
            $this->db->where('nature.code',$nature_depense);
        }else{
            $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
        }
        
        $this->db->order_by('demandes.id DESC');
        
        $offset = ($page-1)*$limit;
        $this->db->limit($limit,$offset);
        
        $query = $this->db->get();
        return $query->result();
    }
    /**
     * Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de lapage de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @param string $param :  le type de recherche 
     * @return boolean
     * @author Elia
     * @version 1.1.3
     */
    public function getAllSearch($search,$page,$limit,$param){
        
        $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'v�rif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D�jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H�tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P�age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
       
        
        //echo "nature_depense=".$nature_depense;
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('demandes.dateTreatment AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.typePaiement AS typePaiement');
	    $this->db->select('demandes.telephonePaiement AS telephonePaiement');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	    
	    $this->db->select('demandes.statusRIB AS statusRIB');
	    $this->db->select('demandes.ribPaiement AS ribPaiement');
	    $this->db->select('demandes.telephonePaiement AS telephonePaiement');
	    
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    
	    
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.paysTiers AS paysTiers');
	    $this->db->select('demandes.villeTiers AS villeTiers');
	    $this->db->select('demandes.zipTiers AS zipTiers');
	    $this->db->select('demandes.immeubleTiers AS immeubleTiers');
	    $this->db->select('demandes.rueTiers AS rueTiers');
	    
	    
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    $this->db->select('demandes.adminComment AS adminComment');
	    $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
	    
	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
	    $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
	    $this->db->select('demandes.no_labo_validation AS no_labo_validation');
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');
		$this->db->select('users.type_user AS typeUser');

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
	    
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */

	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    //Search
	    //$this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
	   
	    if ($search != ""){
	        if ($statut_search != ""){
	             $this->db->where('demandes.statut', $statut_search);
	        }elseif($nature_depense != "") {
	             $this->db->where('nature.code',$nature_depense);
	        }else{
    	        /* fiche 119 */
	            $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
	            
    	        
	        }
	    }
	    
	    $this->db->order_by('demandes.id DESC');
	    //set start and limit
	    if($page != "" && $limit!=""){
	        $offset = ($page-1)*$limit;
	        $this->db->limit($limit,$offset);
	    }elseif($page == "" && $limit!=""){
	        $this->db->limit($limit);
	    }
	    $query = $this->db->get();
	    //$this->db->order_by('demandes.id DESC');
	    if($param == 'count'){
	        $result = $query->num_rows();
	    
	    }else{
	        $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
	    }
	    
	    return $result;
    }
    /**
     * Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de la page de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @param array $param : tableau de donnees des criteres de recherche
     * @param array $arr_noC : tableau de donne de la liste des numero de centre à chercher
     * @return boolean faux si aucun resultat trouve
     * @author Lalaina
     * @version 1.1.3
     */
    public function getAllSearchCentreI($search,$page,$limit,$param,$arr_noC){
        
        $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'v?rif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D�jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H�tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P�age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        
        //echo "nature_depense=".$nature_depense;
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        
        $this->db->select('typedevisite.nomVisite AS nomVisite');        
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');        
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        $this->db->where_in('demandes.id_user', $arr_noC);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       // $this->db->where("demandes.idEtude=(select users.idEtude from users where users.id='".$arr_noC."')");/* faniry param fana */
        //Search
        //$this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        if ($search != ""){
            if ($statut_search != ""){
                $this->db->where('demandes.statut', $statut_search);
            }elseif($nature_depense != "") {
                $this->db->where('nature.code',$nature_depense);
            }else{
                /* fiche 119 */
                $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.adressePaiement LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
                
               
                
            }
        }
        
        $this->db->order_by('demandes.id DESC');
        //set start and limit
        if($page != "" && $limit!=""){
            $offset = ($page-1)*$limit;
            $this->db->limit($limit,$offset);
        }elseif($page == "" && $limit!=""){
            $this->db->limit($limit);
        }
        $query = $this->db->get();
        //$this->db->order_by('demandes.id DESC');
        if($param == 'count'){
            $result = $query->num_rows();
            
        }else{
            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
        }
        
        return $result;
    }
    
    /**
     * Selectionner les numero centre  de l'identitifant du demandeur est egale a $id
     * @param  $id l'identitifant du demandeur
     * @author Lalaina
     * @version 1.1.3
     */
    public function getBynoCentre($id)
    {
        $this->db->select('noCentre');
        $this->db->from($this->patientTbl);
        $this->db->where('id_user',$id);
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
     * Pour l'interface labo : Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de la page de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @param array  $arr_id : tableau de donnees de la liste des identitifant des etudes a chercher
     * @param string $statut : statut de la demande à chercher
     * @return boolean faux si aucun resultat trouve
     * @author Elia
     * @version 1.1.3
     */
    public function getSearchLabo($arr_id,$search,$statut,$page,$limit){
        $statut_search=$statut;//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'v�rif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D�jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H�tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P�age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        
        //echo "nature_depense=".$nature_depense;
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');        
       $this->db->select('typedevisite.nomVisite AS nomVisite');

        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        
       $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
       
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //Search
        //$this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        if ($search != ""){
            if ($statut_search != ""){
                $this->db->where('demandes.statut', $statut_search);
            }elseif($nature_depense != "") {
                $this->db->where('nature.code',$nature_depense);
            }else{
                /* fiche 119 */
                $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
                
               
                
            }
        }
        
        
        $this->db->order_by('demandes.id DESC');
        //set start and limit
        if($page != "" && $limit!=""){
            $offset = ($page-1)*$limit;
            $this->db->limit($limit,$offset);
        }elseif($page == "" && $limit!=""){
            $this->db->limit($limit);
        }
        $query = $this->db->get();
        
        
            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
        
        
        return $result;
    
    }
  
   /**
    * Pour l'onglet toutes : calcul du montant total des cout des demandes selectionnee selon les critere de recherche 
    * @param string $search  le mot clé de recherche 
    * @param number $idUser l'identitiant du demandeur des demandes
    * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
    * @author Elia
    * @version 1.1.3
    */
   public function get_totalmontant_demands($search,$idUser)
    {
        //$query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl);
        $this->db->select('SUM(demandes.cout) as totalmontant');
        $this->db->from($this->patientTbl);
       
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        if ($idUser > 0){
            $this->db->where('demandes.id_user', $idUser);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'v?rif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D?jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H?tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P?age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V?hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V?hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        if ($search != ""){
            if ($statut_search != ""){
                $this->db->where('demandes.statut', $statut_search);
            }elseif($nature_depense != "") {
                $this->db->where('nature.code',$nature_depense);
            }else{
                
                $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
            }
        }
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'onglet nouvelle du centre d'investigation : calcul du montant total des cout des demandes selectionnee selon les critere de recherche
     * @param string $search
     * @param array $idUser
     * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Lalaina,Bruce
     * @version 1.1.3
     */
    public function get_totalmontant_demands_ci($search,$idUser)
    {
        //$query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl);
        $this->db->select('SUM(demandes.cout) as totalmontant');
        $this->db->from($this->patientTbl);
        
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //$this->db->where("demandes.idEtude=(select users.idEtude from users where users.id='".$idUser."')");/* faniry param fana */
        if ($idUser > 0){
            $this->db->where('demandes.id_user', $idUser);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'v?rif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'D�jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'H�tel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'P�age') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'V�hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        if ($search != ""){
            if ($statut_search != ""){
                $this->db->where('demandes.statut', $statut_search);
            }elseif($nature_depense != "") {
                $this->db->where('nature.code',$nature_depense);
            }else{
                
                $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
            }
        }
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
        
    }
    
    /**
     * Selectionner les demandes dont le numero centre fait partie de laliste en parametre d'entree
     * @param string $noCentre
     * @author Elia
     * @version 1.1.3
     */
    public function getDemandeBynoCentre($noCentre)
    {
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        $this->db->where_in('noCentre',$noCentre);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     * Pour l'interface labo : calcul du montant total des cout des demandes selectionnee selon les critere de recherche
     * @param string $statut staut dela demande à chercher
     * @param array $arr_id liste des identitifant de l'etudes à chercher
     * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_totalmontant_demands_for_labo($arr_id,$statut)
    {
        $this->db->select('SUM(demandes.cout) AS totalmontant');
        $this->db->from($this->patientTbl);
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }



    
    /**
     * Pour l'interface labo : calcul du montant total des cout des demandes selectionnee selon les critere de recherche
     * @param string $statut staut dela demande à chercher
     * @param array $arr_id liste des identitifant de l'etudes à chercher
     * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    /* fiche 041 */
    public function get_totalmontant_demands_for_labo_attent($arr_id,$statut)
    {
        $NEW =$statut["statu1"];
        $ENATTENT =$statut["statu2"];

        $this->db->select('SUM(demandes.cout) AS totalmontant');
        $this->db->from($this->patientTbl);
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$NEW);
            $this->db->where('demandes.statut',$ENATTENT);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }


    /**
     * @param array $arr_id le tableau de donnée conteant laliste des etude à chercher
     * @param string $statut le statut de la demande à chercher
     * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_count_demands_for_labo($arr_id,$statut)
    {
        $this->db->select('COUNT(*) AS total');
        $this->db->from($this->patientTbl);
        if (!Empty($statut)){
            $this->db->like('demandes.statut',$statut);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["total"];
    }
    



    
    /**
     * @param array $arr_id le tableau de donnée conteant laliste des etude à chercher
     * @param string $statut le statut de la demande à chercher
     * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    /* fiche 041 */
    public function get_count_demands_for_labo_attent($arr_id,$statut)
    {
        $NEW =$statut["statu1"];
        $ENATTENT =$statut["statu2"];

        $this->db->select('COUNT(*) AS total');
        $this->db->from($this->patientTbl);
        if (!Empty($statut)){
            $this->db->like('demandes.statut',$NEW);
            $this->db->like('demandes.statut',$ENATTENT);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["total"];
    }


    
    /**
     * @param string $search le mot cle critére de recherche
     * @param array $arr_id le tableau de donnée contenant laliste des etude à chercher
     * @param string $statut le statut de la demande à chercher
     * @return $result le nombre total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_totalmontant_demands_search_labo($arr_id,$statut,$search)
    {
        $this->db->select('SUM(demandes.cout) AS totalmontant');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if ($search != ""){
            //Search
            $this->db->like('etudes.code', $search);
            $this->db->or_like('demandes.id', $search);
            $this->db->or_like('demandes.initialesPatient', $search);
            $this->db->or_like('demandes.noPatient', $search);
            $this->db->or_like('demandes.noCentre', $search);
            $this->db->or_like('demandes.nom', $search);
            $this->db->or_like('demandes.prenom', $search);
            $this->db->or_like('demandes.date', $search);
            //$this->db->or_like('nature', $query);
            $this->db->or_like('demandes.cout', $search);
            
        }
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'interface laboratoire
     * @param string $search le mot cle critére de recherche
     * @param array $arr_id le tableau de donnée contenant la liste des etude à chercher
     * @param string $statut le statut de la demande à chercher
     * @return $result le nombre total des demandes selectionnees selon le critere de recherche en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_count_demands_search_labo($arr_id,$statut,$search)
    {
        $this->db->select('COUNT(*) AS total');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["total"];
    }
    
    /**
     * @param string $statut le statut de la demande à chercher
     * @return $result le montant total des demande ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_totalmontant_demands_for_statut($statut, ?string $noLaboValidation = null)
    {
        if($noLaboValidation !== null){
            $query = $this->db->query("
            SELECT SUM(cout) as totalmontant from " . $this->patientTbl 
            . " JOIN " . $this->etudeTbl . " ON " . $this->patientTbl . ".idEtude = " . $this->etudeTbl . ".id"
            . " WHERE " . $this->etudeTbl . ".no_labo_validation = '" . $noLaboValidation . "' AND " . $this->patientTbl . ".statut = '".$statut."' AND " . $this->patientTbl . ".idDevise= '"
            . $this->session->userdata('iddevise')."'");
        }else{
            $query = $this->db->query("
            SELECT SUM(cout) as totalmontant from " . $this->patientTbl 
            . " JOIN " . $this->etudeTbl . " ON " . $this->patientTbl . ".idEtude = " . $this->etudeTbl . ".id"
            . " WHERE " . $this->patientTbl . ".statut = '".$statut."' AND " . $this->patientTbl . ".idDevise= '"
            . $this->session->userdata('iddevise')."'");
        }
        
        
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }


    
    /**
     * @param string $statut le statut de la demande à chercher
     * @return $result le montant total des demande ayant le statut en parametre d'entree
     * @author Faniry
     * @version 2.2.1
     */
    /* fiche 041 */
    public function get_totalmontant_demands_for_statut_attent($statut)
    {
        $NEW = $statut["statu1"];
        $ENATTENT = $statut["statu2"];

        $query = $this->db->query("
            SELECT SUM(cout) as totalmontant 
            FROM " . $this->patientTbl . " 
            WHERE statut IN ('".$NEW."', '".$ENATTENT."') 
            AND idDevise = '".$this->session->userdata('iddevise')."'
        ");

        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }




    /**
     * Pour l'onglet toutes
     * @param string $statut  le statut de la demande à chercher
     * @return $result le montant total des demandes ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_count_demands_for_statut($statut, string $noLaboValidation = "1")
    {
        
        $query = $this->db->query("
            SELECT COUNT(*) as total from " . $this->patientTbl 
            . " JOIN " . $this->etudeTbl . " ON " . $this->patientTbl . ".idEtude = " . $this->etudeTbl . ".id"
            . " WHERE " . $this->etudeTbl . ".no_labo_validation = '" . $noLaboValidation 
            . "' AND " . $this->patientTbl . ".statut = '".$statut."' AND " 
            . $this->patientTbl . ".idDevise= '".$this->session->userdata('iddevise')."'"
        );
        
        $result = $query->result_array();
        
        return $result[0]["total"];
    }

    



    /**
     * Pour l'onglet toutes
     * @param string $statut  le statut de la demande à chercher
     * @return $result le montant total des demandes ayant le statut en parametre d'entree
     * @version 2.2.1
     */
    /* fiche 041 */
    public function get_count_demands_for_statut_attent($statut, string $noLaboValidation = "1")
    {
        $NEW = $statut["statu1"];
        $ENATTENT = $statut["statu2"];
        $idDevise = $this->session->userdata('iddevise');

        $sql = "SELECT COUNT(*) as total 
                FROM " . $this->patientTbl . " 
                WHERE statut IN (?, ?) AND idDevise = ?";

        $query = $this->db->query($sql, array($NEW, $ENATTENT, $idDevise));
        $result = $query->row_array();

        return $result["total"];
    }


    /**
     * Pour l'onlget toutes
     * @param string $search le mot cle critére de recherche
     * @param string $statut  le statut de la demande à chercher
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_totalmontant_demands_search_statut($search,$statut)
    {
        //$query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl . " WHERE statut = '".$statut."' ");
        
        $this->db->select('SUM(demandes.cout) as totalmontant');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%'  OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /** @param string $search le mot cle critére de recherche
     * @param string $statut  le statut de la demande à chercher
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_count_demands_search_statut($search,$statut)
    {
        
       // $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE statut = '".$statut."' ");
        $this->db->select('COUNT(*) as total');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        if (!Empty($statut)){
            $this->db->where('demandes.statut',$statut);
        }
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        
        $query = $this->db->get();
        
        $result = $query->result_array();
         return $result[0]["total"];
    }
    /**
     * Pour l'interface patient
     * @param string $id  l'identifiant du demandeur
     * @return $result le montant total des demandes ayant le statut en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_totalmontant_demands_for_patient_ci($id)
    {
        $query = $this->db->query("SELECT SUM(cout)  as totalmontant from " . $this->patientTbl . " WHERE id_user = '".$id."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'interface patient
     * @param string $id  l'identifiant du demandeur
     * @return $result le montant total des demandes ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_totalmontant_demands_for_patient($id)
    {
        $query = $this->db->query("SELECT SUM(cout)  as totalmontant from " . $this->patientTbl . " WHERE id_user = '".$id."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'interface patient
     * @param string $id  l'identifiant du demandeur
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_count_demands_for_patient_ci($id)
    {
        
        $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE id_user = '".$id."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        
        return $result[0]["total"];
    }
    /**
     * Pour l'interface patient
     * @param string $id  l'identifiant du demandeur
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Elia
     * @version 1.1.3
     */
    public function get_count_demands_for_patient($id)
    {
        
        $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE id_user = '".$id."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        
        return $result[0]["total"];
    }
    
	/**
	 * REQUETE pour UNE tache CRON quotidienne parametree sur le seveur web
	 * @param  $yesterday : date de la veille
	 * @return $result le nombre des demandes de saisie hier
     * @author Elia
     * @version 1.1.3
     */
	public function get_yesterdays_demands_number($yesterday)
	{
		$query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE dateReception = '".$yesterday."' ");

		$result = $query->result_array();
		
		return $result[0]["total"];
	}
	/**
	 * REQUETE POUR UNE tache CRON quotidienne parametree sur le seveur web
	 * @param  $today : date du jour 
	 * @return $result les numéro de demande envoyé ce jour au laboratoire
	 * @author Elia
	 * @version 1.1.3
	 */
	public function get_today_demands_labo($today)
	{
	    $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->from($this->patientTbl);
	    $this->db->where("DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')='".$today."'");
	    $query = $this->db->get();
	    return $query->result();
	}
	/**
	 * Selectionner les etudes et adresse email liés aux demande envoyé au laboratoire ce jour
	 * @param  $today : date du jour 
	 * @return $result les etudes et adresse email liés aux demande envoéy au lbaoratoire ce jour
	 * @author Elia
	 * @version 1.1.3
	 */
	public function get_today_labo($today)
	{
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('etudes.laboEmail as laboEmail');
	    $this->db->select('etudes.code as code');
	    $this->db->from($this->patientTbl);
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->where("DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')='".$today."'");
	    $this->db->group_by("demandes.idEtude");
	   // $query = $this->db->query("SELECT `DISTINCT demandes`.`idEtude` AS `idEtude`, `etudes`.`laboEmail` as `laboemail` FROM `demandes` LEFT JOIN `etudes` ON `etudes`.`id` = `demandes`.`idEtude` WHERE DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y') ='".$today."'");
	
	    $query = $this->db->get();
	    return $query->result();
	}
	/**
	 * Selectionner les demandes en statut en parametre d'entree et les trier par la colonne en parametre d'entree
	 * @param  $statut : date du jour
	 * @param  $sort_by : nom de la colonne a trier
	 * @return $result les etudes et adresse email liés aux demande envoye au laboratoire ce jour
	 * @author Smartellia
	 * @version 1.0
	 */
    public function sort_by($statut, $sort_by)
    {
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        $this->db->where('statut', $statut);
        
        $this->db->order_by($sort_by, 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
    
     /**
	 * Selectionner les demandes en statut en parametre d'entree et les trier par la colonne en parametre d'entree
	 * @param  $statut : statut dela demande à chercher
     * @param  $labo : le laboratoire à chercher
     * @param  $sort_by : le nom de colonne à trier
     * @author Smartellia
     * @version 1.0
     */
	public function sort_labo_by($statut, $labo, $sort_by)
    {
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        $this->db->where('statut', $statut);
        $this->db->where('labo', $labo);
        
        $this->db->order_by($sort_by, 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
    
     /**
	 * Selectionner les demandes les trier par la colonne en parametre d'entree
	 * @param  $sort_by : le nom de colonne à trier
     * @author Smartellia
     * @version 1.0
     */
	public function sort_all_by($sort_by)
    {
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        $this->db->order_by($sort_by, 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
   /**
     * FONCTION NON UTILISEE  
	 * @param string $statut
	 * @param string $filter_criteria
	 * @param array $filter_criteria_array
	 * @author Smartellia
     * @version 1.0
     */
	public function getFiltered($statut, $filter_criteria, $filter_criteria_array)
	{
        // ici filtered
	$this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if(is_array($filter_criteria_array))
        {
            foreach($filter_criteria_array as $key => $value)
            {
                $this->db->or_like($filter_criteria,  $value);
                $this->db->where('statut', $statut);
            }
        }
        $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
	}
	
	/**
	 * FONCTION NON UTILISEE  
	 * @param string $filter_criteria
	 * @param array $filter_criteria_array
	 * @author Smartellia
     * @version 1.0
     */
	public function getAllDemandsFiltered($filter_criteria, $filter_criteria_array)
	{
	$this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	    
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
		foreach($filter_criteria_array as $key => $value)
		{
			$this->db->or_like($filter_criteria,  $value);
		}
        $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
	}
	
	/**
	 * FONCTION NON UTILISEE  
	 * @author Smartellia
     * @version 1.0
     */
	function getAllFiltered($status, $filter_criteria){
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        $this->db->where("statut", $status);
           
		$this->db->order_by($filter_criteria, 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
    /**
     * FONCTION NON UTILISEE
     * @author Smartellia
     * @version 1.0
     */
	public function getFilteredLabo($statut, $labo, $filter_criteria, $filter_criteria_array)
	{
	$this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('demandes.nature AS nature');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
		foreach($filter_criteria_array as $key => $value)
		{
			$this->db->or_like($filter_criteria,  $value);
			$this->db->where('statut', $statut);
			$this->db->where('labo', $labo);
		}
        $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
	}
    
    /**
     * Inserer une demande dans la base
     * @param array $data  tableau de donnée d'une demande de remboursement
     * @return $id|boolean
     * @author Elia
	 * @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->patientTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    /**
     * Mettre à jour une demande  : mettre à jour le role et le nom de la personne qui a réfusé la demande
     * @param number $id le numero de la demande
     * @param string $roler le role de l'utilisateur connecté
     * @param string $nomr le nom de l'utlisateur connecté 
     * @author Lalaina
     * @version 1.1.3
     */
    public function updateRefus($id, $roler, $nomr)
    {
        $this->db->set('role_refus', $roler);
        $this->db->set('nom_refus', $nomr);
       $this->db->where('id', (int) $id);
       $this->db->update($this->patientTbl);
        
    }
    
    /**
     * Inserer un lot de demande dans la base
     * @param array $data  tableau de donnée d'un lot de demande de remboursement
     * @return $id|boolean
     * @author Elia
     * @version 1.1.3
     */
    public function insertBatch($data = array()) {
        //insert user data to users table
        
        $insert = $this->db->insert_batch($this->patientTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();;
        }else{
            return false;
        }
    }
    
    /**
     * Mettre à jour le statut d'un lot de demande dans la base
     * @param array $post_array  tableau de donnée d'un lot de demande de remboursement
     * @param string $status le statut de la demande 
     * @author Elia
     * @version 1.1.3
     */
	public function bulk_validate($post_array, $status)
	{
                $dates       = new DateTime('now');
                $resultNow  = $dates->format('Y-m-d H:i:s');
		foreach($post_array as $key => $value)
		{
			$this->db->set('dateTreatment', date("d/m/Y"));
			$this->db->set('dateTreatment2', $resultNow);
			$this->db->set('statut', $status);
			
			$this->db->where('id', (int) $value);
			
			$this->db->update($this->patientTbl);
		}
	}
	
	/**
	 * Mettre à jour le statut et le statut laboratoire par  PENDING d'un lot de demande dans la base
	 * @param array $post_array  tableau de donnée d'un lot de demande de remboursement
	 * @param string $status le statut de la demande
	 * @author Elia
	 * @version 1.1.3
	 */
	public function bulk_pending($post_array, $status)
	{
                $dates       = new DateTime('now');
                $resultNow  = $dates->format('Y-m-d H:i:s');
		foreach($post_array as $key => $value)
		{
			$this->db->set('dateTreatment', date("d/m/Y"));
                        $this->db->set('dateTreatment2', $resultNow);
			$this->db->set('laboStatus', 'pending');
			$this->db->set('statut', $status);
			
			$this->db->where('id', (int) $value);
			
			$this->db->update($this->patientTbl);
		}
	}
	
    /**
     * Mettre à jour le statut d'une demande numero $id en 'verifie' et les informations en parametre d 'entree 
     * @param number $id :l'identifiant ou le numero de la demande mettre à  jour
     * @param number $nature :l'identifiant dela nature de dépense
     * @param DateTime $date :la date de visite
     * @param DateTime $dateTreatment :la date du traitement
     * @param number $cout :le motant de la depense
     * @param string $verificatorCommentFinal : le commentaire du verificateur
     * @param string $nb_cv : le nombre de chevaux pour le vehicule personnel
     * @param string $lieu_depart : adresse du depart
     * @param string $lieu_arrivee : adresse d 'arrivee
     * @param number $distance_trajet : le nombre en km de la distance entre les deux lieux
     * @param boolean $accompagnateur : si la nature de depense est pour l'accompgnateur du patient sinon 0
     * @author Elia
	 * @version 1.1.3
	 */
    public function verifyDemande($id, $nature, $date, $dateTreatment, $cout, $verificatorCommentFinal,$nb_cv,$lieu_depart,$lieu_arrivee,$distance_trajet,$accompagnateur)
	{
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
	    $this->db->set('nature', $nature);
    	$this->db->set('date', $date);
        $this->db->set('dateTreatment', $dateTreatment);
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_verif', $resultNow);
    	$this->db->set('cout', $cout);
    	$this->db->set('verificatorComment', $verificatorCommentFinal);
        $this->db->set('nb_cv', $nb_cv);
    	$this->db->set('lieu_depart', $lieu_depart);
    	$this->db->set('lieu_arrivee', $lieu_arrivee);
    	$this->db->set('distance_trajet', $distance_trajet);
    	$this->db->set('accompagnateur', $accompagnateur);
    	$this->db->set('statut', 'CHECKED');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    /**
     * Mettre à jour le statut d'une demande numero $id en 'verifie' 
     * @param number $id
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function verifyDemande1($id, $status = 'CHECKED')
    {
		$dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('statut', $status);
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_verif', $resultNow);
        $this->db->where('id', (int) $id);
        
        $this->db->update($this->patientTbl);
    }
     /**
     * Mettre à jour le statut d'une demande numero $id en 'valide' 
     * @param number $id
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function validateDemande1($id, $status = 'VALIDATED_PS')
    {
		$dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('statut', $status);
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_valid', $resultNow);
        $this->db->where('id', (int) $id);
        
        $this->db->update($this->patientTbl);
    }


    /* fiche 041 */
    /**
     * Mettre à jour le statut d'une demande numero $id en 'En attente de verification' 
     * @param number $id
     * @author Faniry
	 * @version 2.2.1
	 */
    public function verifyDemandeattente($id, $status = 'EN_ATTENT_VERIF')
    {
		$dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('statut', $status);
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_verif_attente', $resultNow);
        $this->db->where('id', (int) $id);
        
        $this->db->update($this->patientTbl);
    }

    
     /**
     * Mettre à jour le statut d'une demande numero $id en 'En attente de validation' 
     * @param number $id
     * @author Faniry
	 * @version 2.2.1
	 */
    public function validateDemandeattente($id)
    {
		$dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('statut', 'EN_ATTENT_VALID');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_valid_attente', $resultNow);
        $this->db->where('id', (int) $id);
        
        $this->db->update($this->patientTbl);
    }


    /**
     * Mettre à jour le statut d'une demande numero $id en 'verifie' et les informations en parametre d'entree
     * @param number $id  :l'identitiant ou le numero de la demande mettre à jour
     * @param number $nature : l'identifiant de la nature de depense
     * @param DateTime $date : la date de deplacement ou visite
     * @param DateTime $dateTreatment : la da te du traitement
     * @param number $cout : le montant de la nature de depense
     * @param string $validatorCommentFinal : le commentaire du validateur 
     * @param string $nb_cv : le nombre de chevaux pour le vehicule personnel
     * @param string $lieu_depart : adresse du depart
     * @param string $lieu_arrivee : adresse d 'arrivee
     * @param number $distance_trajet : le nombre en km de la distance entre les deux lieux
     * @param boolean $accompagnateur : si la nature de depense est pour l'accompgnateur du patient sinon 0
     * @author Elia
	 * @version 1.1.3
	 */
    public function validateDemande($id, $nature, $date, $dateTreatment, $cout, $validatorCommentFinal,$nb_cv,$lieu_depart,$lieu_arrivee,$distance_trajet,$accompagnateur)
    {
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('nature', $nature);
    	$this->db->set('date', $date);
        $this->db->set('dateTreatment', $dateTreatment);
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_valid', $resultNow);
        $this->db->set('cout', $cout);
    	$this->db->set('validatorComment', $validatorCommentFinal);
    	$this->db->set('nb_cv', $nb_cv);
    	$this->db->set('lieu_depart', $lieu_depart);
    	$this->db->set('lieu_arrivee', $lieu_arrivee);
    	$this->db->set('distance_trajet', $distance_trajet);
    	$this->db->set('accompagnateur', $accompagnateur);
    	$this->db->set('statut', 'VALIDATED_PS');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    
    /**
     * Mettre à jour le statut d'une demande numero $id en 'envoye au laboratoire' 
     * @param number $id :l'identitifant de la demande mettre à jour
     * @param DateTime $dateTreatment : dat edu traitement
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function sendToLabo($id, $dateTreatment) {
        $this->updateStatus($id, $dateTreatment, 'PENDING_LABO');
    }

    public function updateStatus($id, $dateTreatment, $statut) {
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_envoi', $resultNow);
        $this->db->set('dateTreatment', $dateTreatment);
        $this->db->set('statut', $statut);
        
        $this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    
    /**
     * Mettre à jour le statut d'une demande numero $id en 'Valide par labo' et les informations en parametre d 'entree
     * @param number $id : l'identitiant de la demande mettre à jour
     * @param DateTime $dateTreatment : la date du traitement
     * @param string $validatorLaboComment : le commentaire du laboratoire ou client validateur  ou adminstrateur validateur
     * @param string $laboStatus : le statut laboratoire de la demande 
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function validateDemandeLabo($id, $dateTreatment, $validatorLaboComment, $laboStatus) {
        $this->db->set('dateTreatment', $dateTreatment);
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_valid_labo', $resultNow);
        $this->db->set('validatorLaboComment', $validatorLaboComment);
        $this->db->set('laboStatus', $laboStatus);
        $this->db->set('statut', 'VALIDATED_LABO');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    
    /**
     * Mettre à jour le statut d'une demande numero $id en 'envoye au  labo' et les informations en parametre d'entree
     * @param number $id : l'identitifant de la demande mettre à jour
     * @param string $validatorLaboComment : le commentaire du validateur client
     * @param string $laboStatus : le statut laboratoire de la demande
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function pendingDemandeLabo($id, $validatorLaboComment, $laboStatus) {
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('validatorLaboComment', $validatorLaboComment);
        $this->db->set('laboStatus', $laboStatus);
        $this->db->set('date_envoi', $resultNow);
        $this->db->set('statut', 'PENDING_LABO');
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    
    /**
     * Mettre à jour le commentaire a l'attention du laboratoire d'une demande
     * @param number $id : l'identitifant de la demande à mettre a jour
     * @param string $forLaboComment : lecommentaire à l'attention du laloratoire
     * @author ELia
	 * @version 1.1.3
	 */
    public function pendingDemandeforLaboComment($id, $forLaboComment) {
        
        $this->db->set('forLaboComment', $forLaboComment);
        $this->db->where('id', (int) $id);
        
        $this->db->update($this->patientTbl);
    }
    /**
     * Mettre à jour le statut d'une demande numero $id en 'rembourse' et les informations en parametre d 'entree
     * @param number $id : l'identitifant de la demande mettre à jour
     * @param DateTime $dateTreatment : la date de traitement
     * @param string $payerComment : le commentaire du payeur
     * @param string $forLaboComment : le commentaire à l'attentnion du laboratoire
     * @author Elia
	 * @version 1.1.3
	 */
    public function pay(
        $id, 
        $dateTreatment, 
        $payerComment,
        $forLaboComment,
        $dateReellePaiement,
        $payerId
    ){
        $this->db->set('dateTreatment', $dateTreatment);
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');

        //ajout date reelle de paiement by Bruce 17112021
        $dataDate = explode("/", $dateReellePaiement);
        $datePaiement = new DateTime();
        $datePaiement->setDate($dataDate[2],$dataDate[1],$dataDate[0]);
        $datePaiementNow = $datePaiement->format('Y-m-d');       
        $this->db->set('date_reelle_paiement', $datePaiementNow);
        
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_paiement', $resultNow);
        $this->db->set('payerComment', $payerComment);
        $this->db->set('id_payeur', $payerId);
        if (!empty($forLaboComment)){
            $this->db->set('forLaboComment', $forLaboComment);
        }
    	$this->db->set('statut', 'PAID');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    
	/**
	 * Mettre à jour toutes les informations en parametre d 'entree d'une demande numero $id 
	 * @param number $id : l'identitifant ou le numero de la demande
	 * @param array $post_array : le tableau de donnée mettre à jour 
	 * @author Elia
	 * @version 1.1.3
	 */
	public function updateDemande($id, $post_array)
	{
		$data = $post_array;

		$this->db->where('id', $id);
		$this->db->update($this->patientTbl, $data);
	}
	/**
	 * Mettre à jour l'initial patient, le statut  et les pieces justifificatives d'une demande ,l'accompaganteur
	 * @param number $id : l'identitifant dela demande mettre à jour
	 * @param string $ribUpload : le nom du fichier conteant le scan du RIB
	 * @param string $justificatif : le nom du ficher contenant le scan de la piece jutuifacative de la nature de depense
	 * @param string $initialesPatient : l'intiali patient mettre à jour
	 * @param string $statut : le statut mettre à jour
	 * @param boolean $accompagnateur : l si la nature de depense concerne l 'accompaganteur ou 0 sinon
	 * @author Elia
	 * @version 1.1.3
	 */
	public function updatePJ($id, $ribUpload, $justificatif,$initialesPatient,$statut,$accompagnateur,$role,$name)
	{
	   
	    if($statut != ""){
	        $dates       = new DateTime('now');
	        $resultNow  = $dates->format('Y-m-d H:i:s');
	        switch($statut) {
	            case 'NEW':
	                
	               // $this->db->set('dateReception', $resultNow);
	                
	                break;
	            case 'CHECKED':
	                $this->db->set('date_verif', $resultNow);
	                break;
	            case 'VALIDATED_PS':
	                $this->db->set('date_valid', $resultNow);
	                break;
	            case 'PENDING_LABO':
	                $this->db->set('date_envoi', $resultNow);
	                break;
	            case 'VALIDATED_LABO':
	                $this->db->set('date_paiement', '');// dans le cas o� on remet � rembourser
	                $this->db->set('payerComment','');
	                $this->db->set('date_valid_labo', $resultNow);
	                break;
	            case 'PAID':
	                $this->db->set('date_paiement', $resultNow);
	                break;
	            case 'REJECTED':
	                $this->db->set('date_refus', $resultNow);
	                $this->db->set('role_refus', $role);
	                $this->db->set('nom_refus', $name);
	                break;
	            default:
	                // code block
	        }
	        $this->db->set('statut', $statut);
	    }
	    $this->db->set('ribUpload', $ribUpload);
	    $this->db->set('justificatif', $justificatif);
	    $this->db->set('initialesPatient',$initialesPatient);
	    $this->db->set('accompagnateur',$accompagnateur);
	    $this->db->where('id', $id);
	    $this->db->update($this->patientTbl);
	}
	/**
	 * Remettre une demande en statut 'nouvelle'
	 * @param number $id : l'identifiant de la demande mettre à  jour
	 * @param array $post_array : le tableau de donnée de la demande mettre à jour
	 * @author Elia
	 * @version 1.1.3
	 */
	public function updateDemande1($id, $post_array)
	{
	    $data = $post_array;
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
	    $this->db->set('statut', 'NEW');
	    $this->db->set('date_verif', '');
	    $this->db->set('date_valid', '');
	    $this->db->set('date_valid_labo', '');
	    $this->db->set('date_envoi', '');
	     $this->db->set('date_refus', '');
	    
	    $this->db->set('verificatorComment', '');
	    $this->db->set('validatorComment', '');
	    $this->db->set('validatorLaboComment', '');
	    
	    $this->db->set('correction', '1');
	    $this->db->set('dateTreatment', $resultNow);
	    $this->db->where('id', $id);
	    $this->db->update($this->patientTbl, $data);
	}
	/**
	 * Reinitialiser les commentaire d'une demande et mettre à jour ses informations avec le tableaud ed donnee en parametre d'entree
	 * @param number $id : l'identifiant de la demande mettre à jour
	 * @param array $post_array : le tableau de donnée de la demande mettre à jour
	 * @author Elia
	 * @version 1.1.3
	 */
	public function updateDemande2($id, $post_array)
	{
	    $data = $post_array;
	    
	    $this->db->set('verificatorComment', '');
	    $this->db->set('validatorComment', '');
	    $this->db->set('validatorLaboComment', '');
	    $this->db->set('adminComment', '');
	    
	       $this->db->where('id', $id);
	    $this->db->update($this->patientTbl, $data);
	}
	/**
	 * Mettre à jour une demande en statut 'Refuse' et son commentaire comme motif de refus
	 * @param number $id  : L'identitifiant dela demande mettre à jour
	 * @param DateTime $dateTreatment : la date de traitement
	 * @param string $Comment :  le commentaire du payeur
	 * @param string $forLaboComment : le commentaire à l'attention du laboratoire
	 * @author Elia
	 * @version 1.1.3
	 */
	public function rejectDemande($id, $dateTreatment, $Comment,$forLaboComment) {
        $this->db->set('dateTreatment', $dateTreatment);
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_refus', $resultNow);
		$this->db->set('payerComment', $Comment);
		$this->db->set('forLaboComment', $forLaboComment);
    	$this->db->set('statut', 'REJECTED');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
	
    /**
     * Pour le verificatieur : Mettre à jour une demande en statut 'Refuse' et son commentaire comme motif de refus
     * @param number $id  : L'identitifiant dela demande mettre à jour
	 * @param DateTime $dateTreatment : la date de traitement
	 * @param string $comment :  le commentaire du payeur
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function rejectDemandeChecker($id, $dateTreatment, $comment) {
        $this->db->set('dateTreatment', $dateTreatment);
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_refus', $resultNow);
        $this->db->set('verificatorComment', $comment);
       
    	$this->db->set('statut', 'REJECTED');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    /**
    * Pour le validateur : Mettre à jour une demande en statut 'Refuse' et son commentaire comme motif de refus
    * @param number $id  : L'identitifiant dela demande mettre à jour
	 * @param DateTime $dateTreatment : la date de traitement
	 * @param string $comment : le commentaire du payeur
     * @author Lalaina
	 * @version 1.1.3
	 */
	public function rejectDemandeValidator($id, $dateTreatment, $comment) {
        $this->db->set('dateTreatment', $dateTreatment);
        $dates       = new DateTime('now');
        $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment2', $resultNow);
        $this->db->set('date_refus', $resultNow);
        $this->db->set('validatorComment', $comment);
    	$this->db->set('statut', 'REJECTED');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
	/**
     * Pour le validateur labo : Mettre à jour une demande en statut 'Refuse' et son commentaire comme motif de refus
     * @param number $id  : L'identitifiant dela demande mettre à jour
	 * @param DateTime $dateTreatment : la date de traitement
	 * @param string $comment :  le commentaire du payeur
     * @author Lalaina
	 * @version 1.1.3
	 */
	public function rejectDemandeLabo($id, $dateTreatment, $comment) {
	    $dates       = new DateTime('now');
	    $resultNow  = $dates->format('Y-m-d H:i:s');
        $this->db->set('dateTreatment', $dateTreatment);
        $this->db->set('validatorLaboComment', $comment);
        $this->db->set('date_refus', $resultNow);
    	$this->db->set('statut', 'REJECTED');
    	$this->db->set('laboStatus', 'REJECTED');
    	
    	$this->db->where('id', (int) $id);
    	
    	$this->db->update($this->patientTbl);
    }
    /**
     * Selectionner toutes les demandes sasies par un demandeur dont l'identitifiant est en parametre d'entree
     * @param number $id : l'identifiant du demande 
     * @author Lalaina
	 * @version 1.1.3
	 */
    public function listedemandeparuser($id){
        $this->db->select('demandes.id AS id');
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        
        $this->db->select('users.type_user AS typeUser'); // @Mahery 109
        $this->db->select('users.role AS user_role'); // @Mahery 109
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        $this->db->where('id_user',$id);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $this->db->order_by('id DESC');
        $query = $this->db->get();
        return $query->result();
    }
   
    /**
     * Selectionner toutes les études des demandes saisie par un demandeur dont l'identitifiant est en parametre d'entree
     * @param number $idUser : l'identifiant du demande
     * @author Lalaina
     * @version 1.1.3
     */
    function listetudeparuser($idUser){
        $this->db->select('etudes.id AS id');
        $this->db->select('etudes.code AS code');
        $this->db->select('etudes.labo AS labo');
        
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->where('demandes.id_user',$idUser);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $this->db->group_by('demandes.idEtude');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * calcule le nombre de demande liée à une etude  creee pendant le mois et annee en parametre d'entree
     * @param number $SelectionM : le mois à selectionner
     * @param number $SelectionY : l'annee à electionner
     * @param number $study : l'identifiant de l 'etude à selectionner
     * @author Lalaina
     * @version 1.1.3
     */
    public function nb_demande_paretude($SelectionM,$SelectionY,$study){
        $query = $this->db->query("SELECT COUNT(id) as total FROM demandes WHERE MONTH(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionM."' AND YEAR(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionY."' AND idDevise= '".$this->session->userdata('iddevise')."' AND demandes.idEtude =  ".$study);
        $result = $query->result_array();
        return $result[0]["total"];
       
    }
    /**
     * calcule le nombre de  demande à statut NOUVELLE liée à une etude créee pendant le mois et l'année en parametre d'entrée
     * @param number $SelectionM : le mois à selectionner
     * @param number $SelectionY : l'année à electionner
     * @param number $study : l'identifiant de l'etude à selectionner
     * @author Lalaina
     * @version 1.1.3
     */
    public function nb_newdemande_paretude($SelectionM,$SelectionY,$study){
        $query = $this->db->query("SELECT COUNT(id) as total FROM demandes WHERE MONTH(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionM."' AND YEAR(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionY."' AND idDevise= '".$this->session->userdata('iddevise')."'  AND demandes.statut='NEW' AND demandes.idEtude =  ".$study);
        $result = $query->result_array();
        return $result[0]["total"];
        
    }
    /**
     * calcule le nombre de demande à statut valide par labo  liée à une etude  créee pendant le mois et annee en parametre d'entrée
     * @param number $SelectionM : le mois à selectionner
     * @param number $SelectionY : l'année à electionner
     * @param number $study : l'identifiant de l'etude à selectionner
     * @author Lalaina
     * @version 1.1.3
     */
    public function nb_dmdvalidelabo_paretude($SelectionM,$SelectionY,$study){
        $query = $this->db->query("SELECT COUNT(id) as total FROM demandes WHERE MONTH(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionM."' AND YEAR(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) = '".$SelectionY."' AND idDevise= '".$this->session->userdata('iddevise')."'  AND demandes.statut='VALIDATED_LABO' AND demandes.idEtude =  ".$study);
        $result = $query->result_array();
        return $result[0]["total"];
        
    }
   
    /**
     * Dectecte le doublon de demande selon les données de clé unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return boolean 
     * @author Elia
     * @version 1.1.3
     */
    public function getDoublon($params = array()){
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $this->db->limit($params['limit'],$params['start']);
                }
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                if ($params['limit'] > 0){
                    $this->db->limit($params['limit']);
                }
            }
            $query = $this->db->get();
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $query->num_rows();
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
            }else{
                $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
            }
        }
        
        //return fetched data
        return $result;
    }
    /**
     * Dectecte le doublon de demande selon les données de clé unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonVerificationValidation($params){
        $result =  $this->db->select('*')
                        ->from('demandes')
                        ->where("idEtude",$params['idEtude'])
                        ->where("noCentre",$params['noCentre'])
                        ->where("noPatient",$params['noPatient'])
                        ->where("nature",$params['nature'])
                        ->where("date",$params['date'])
                        ->where("cout",$params['cout'])
                        ->where("id!=",$params['id'])
                        ->get()
                        ->result();
            
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
     * Dectecte le doublon de demande selon les données de clé unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonVerificationValidationida205($params){
        $result =  $this->db->select('*')
                        ->from('demandes')
                        ->where("idEtude",$params['idEtude'])
                        ->where("noCentre",$params['noCentre'])
                        ->where("noPatient",$params['noPatient'])
                        ->where("nature",$params['nature'])
                        ->where("date",$params['date'])
                        ->where("cout",$params['cout'])
                        ->where("id!=",$params['id'])
                        ->where("accompagnateur",$params['accompagnateur'])
                        ->get()
                        ->result();
            
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
     * Dectecte le doublon de demande selon les données de clé unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertion($params){
        $result =  $this->db->select('*')
                        ->from('demandes')
                        ->where("idEtude",$params['idEtude'])
                        ->where("noCentre",$params['noCentre'])
                        ->where("noPatient",$params['noPatient'])
                        ->where("nature",$params['nature'])
                        ->where("date",$params['date'])
                        ->where("cout",$params['cout'])
                        ->get()
                        ->result();
            
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    
    /**
     * Dectecte le doublon de demande selon les données de clé unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertionida205($params){
                   
            $result =  $this->db->select('*')
                ->from('demandes')
                ->where("idEtude",$params['idEtude'])
                ->where("noCentre",$params['noCentre'])
                ->where("noPatient",$params['noPatient'])
                ->where("nature",$params['nature'])
                ->where("date",$params['date'])
                ->where("cout",$params['cout'])
                ->where("accompagnateur",$params['accompagnateur'])
                ->get()
                ->result();
                        
        if($result)
        {
            return $result;
        }
        else
        {
            return array();
        }
    }
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de recherche
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getUpdateBdd($params = array()){
        $this->db->select('demandes.id AS iddemande');
        $this->db->from($this->patientTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
        }
        $query = $this->db->get();
        $result = $query->row_array();
    }

    
    //ajout By Bruce 19012022
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de recherche
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function sumRembourseByDateGroupe($annee_encour,$mois_encour,$idGroupe)
    {
        $sql=" select
                       sum(cout) as cout_rembourse
               from demandes
               inner join etudes on etudes.id = demandes.idEtude
                        where 
                            MONTH(date_reelle_paiement)= ? and
                            YEAR(date_reelle_paiement)= ? and
                            id_groupe_etude= ?
                            and statut= ?";
            return $this->db->query($sql,array($mois_encour,$annee_encour,$idGroupe,'PAID'))->result();
    
    }
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array
     * @author Bruce
     * @version 1.1.3
     */
    public function sumRembourseByGroupeAvance($idGroupe)
    {
        $sql=" select sum(cout) as cout_rembourse
               from demandes
               inner join etudes on etudes.id = demandes.idEtude
                        where
                        id_groupe_etude= ?
                        and statut= ?";
            return $this->db->query($sql,array($idGroupe,'PAID'))->result();
    
    }
    //ajout By Bruce 19012022
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array
     * @author Bruce
     * @version 1.1.3
     */
    public function sumRembourseByGroupe($idGroupe)
    {
        $sql=" select sum(cout) as cout_rembourse
               from demandes
               inner join etudes on etudes.id = demandes.idEtude
                        where
                        id_groupe_etude= ?
                        and statut= ?";
            return $this->db->query($sql,array($idGroupe,'PAID'))->result();
    
    }
    //ajout By Bruce 19012022 statut !='PAID' and
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function sumTotalARembourse20mois($idGroupe)
    {
        $sql=" select sum(cout) as cout_rembourse
               from demandes
               inner join etudes on etudes.id = demandes.idEtude
                        where
                            id_groupe_etude = ? and
                            
                            statut != ? and
                            cout > ? and
                            nature != ?";
            return $this->db->query($sql,array($idGroupe, 'REJECTED', 0, '23'))->result();
    
    }
    //ajout By Bruce 19012022
    /**
     * calcule nombre de mois de remboursement selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function nombreMoisRembourseByGroupe($idGroupe)
    {
        $sql=" select COUNT(DISTINCT DATE_FORMAT(date_reelle_paiement, '%Y-%m')) AS nombre_mois_paiement
               from demandes
               inner join etudes on etudes.id = demandes.idEtude
                        where
                        id_groupe_etude = ?
                        and statut = ?
                        and DATE_FORMAT(date_reelle_paiement, '%Y-%m-%d')!= ?
                        and date_reelle_paiement is not null";
            return $this->db->query($sql,array($idGroupe, 'PAID', '0000-00-00'))->result();
    
    }
    //ajout By Bruce 19012022
    /**
     * selectionner les identifiants des demandes selon les critére de recherche en parametre d'entrée
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function maxDateRembourseByEtude($idEtude)
    {               
        $sql=" select 
                      max(date_reelle_paiement) as max_date_paiement
               from demandes
                        where 
                        idEtude= '".$idEtude."'               
                        and statut= 'PAID'
                        and DATE_FORMAT(date_reelle_paiement, '%Y-%m-%d')!='0000-00-00'
                        and date_reelle_paiement is not null";
            return $this->db->query($sql)->result();             
    
    }

    /**
     * selectionner les identifiants des demandes selon les critére de recherche
     * @param array $params :le tableau de donnees composant le critére de somme remboursement
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
      public function getAllDemande() {

            $requete= "select demandes.id AS id,
            demades.idEtude as idEtude,
        
            etudes.code AS codeEtude,
        
            users.name AS nomDemandeur,
        
            users.username AS prenomDemandeur,
        
            demandes.nom AS nomPatient,
        
            demandes.prenom AS prenomPatient,
        
            demandes.initialesPatient AS initialesPatient,
        
            demandes.noPatient AS numPatient,
        
            demandes.noCentre AS numCentre,
        
            demandes.nomPaiement AS nomPaiement,

            demandes.payment_lastname AS payment_lastname,

            demandes.payment_firstname AS payment_firstname,
        
            DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        
            nature.code AS natureDepense,
        
            demandes.cout AS cout,
        
            demandes.statut AS statut,
        
            DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        
            DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y') AS date_soumission,
        
            DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y') AS date_validation_labo,
        
            DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y') AS date_saisie_p,
        
            DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y') AS date_reelle_p,
        
            DATE_FORMAT(demandes.date_refus, '%d/%m/%Y') AS date_dernier_refu,
        
            DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y') AS date_dernier_statu,
        
            demandes.validatorLaboComment AS commentaire_labo,
        
            demandes.payerComment AS commentaire_p,
        
            demandes.forLaboComment AS attention_labo,
        
            demandes.numero_cheque AS numero_cheque,
        
            DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y') AS dateTreatment2,
        
            demandes.nature_GESRP AS nature_GESRP,
        
            demandes.nature AS idNature,
        
            demandes.laboStatus AS laboStatus,
        
            demandes.adressePatient AS adressePatient,

            demandes.beneficiary_category AS beneficiary_category
        
            demandes.adresseTier AS adresseTier,
        
            demandes.typePaiement AS typePaiement,
        
            demandes.paymentMethod AS paymentMethod,
        
            demandes.statusRIB AS statusRIB,
        
            demandes.ribPaiement AS ribPaiement,
        
            demandes.ribUpload AS ribUpload,
        
            demandes.emailPaiement AS emailPaiement,
        
            demandes.telephonePaiement AS telephonePaiement,
        
            demandes.accompagnateur AS accompagnateur,
        
            
        
            demandes.adressePatient AS adressePatient,
        
            
        
            demandes.adresseTier AS adresseTier,
        
            
        
            demandes.immeubleTiers AS immeubleTiers,
        
            demandes.justificatif AS justificatif,
        
            
        
            demandes.verificatorComment AS verificatorComment,
        
            demandes.validatorComment AS validatorComment,
        
            demandes.nom_refus AS nom_refus,
        
            demandes.role_refus AS role_refus,
        
            demandes.adminComment AS adminComment,    
        
            DATE_FORMAT(demandes.date_verif, '%d/%m/%Y') AS date_verif,
        
            DATE_FORMAT(demandes.date_valid, '%d/%m/%Y') AS date_valid,
        
            demandes.lieu_depart AS lieu_depart,
        
            demandes.lieu_arrivee AS lieu_arrivee,
        
            demandes.distance_trajet AS distance_trajet,
        
            demandes.nb_cv AS nb_cv,
        
            demandes.id_user AS id_user,
        
            demandes.id_visite AS id_visite,
        
            etudes.labo AS labo,
        
            etudes.laboEmail AS laboEmail,
        
            etudes.affiche_patient AS affiche_patient,
        
          
        
            etudes.cout_Kmfixe AS cout_Kmfixe,
        
            etudes.cout_kmVP AS cout_kmVP,
        
            visite.description AS description,   
        
            users.username AS prenomDemandeur,
        
            users.type_user AS type_user from demandes
        
            
        
            left join users on users.id = demandes.id_user
        
            left join etudes on etudes.id = demandes.idEtude
        
            left join visite on visite.id = demandes.id_visite
        
            left join nature on nature.id = demandes.nature";
        
            
        
               
        
                  $query= $this->db->query($requete);
        
                  return $query->result();
        
               
        
                  
        
          }
          /**
           *  Get all demande by bimestre
           *  @author Bruce
           *  @version 2.0.1
           */
        public function getAllDemandebyannee($mois1,$mois2) {
              $requete= "select demandes.id AS id,
              demandes.idEtude as idEtude,
              etudes.code AS codeEtude,
              users.name AS nomDemandeur,
              users.username AS prenomDemandeur,
              demandes.nom AS nomPatient,
              demandes.prenom AS prenomPatient,
              demandes.initialesPatient AS initialesPatient,
              demandes.noPatient AS numPatient,
              demandes.noCentre AS numCentre,
              demandes.nomPaiement AS nomPaiement,
              demandes.payment_lastname AS payment_lastname,
              demandes.payment_firstname AS payment_firstname,
              DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
              nature.code AS natureDepense,
              demandes.cout AS cout,
              demandes.statut AS statut,
              DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
              DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
              DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
              DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
              DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y') AS date_reelle_p,
              DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
              DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
              demandes.validatorLaboComment AS commentaire_labo,
              demandes.payerComment AS commentaire_p,
              demandes.forLaboComment AS attention_labo,
              demandes.numero_cheque AS numero_cheque,
              DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
              demandes.nature_GESRP AS nature_GESRP,
              demandes.nature AS idNature,
              demandes.laboStatus AS laboStatus,
              demandes.adressePatient AS adressePatient,
              demandes.beneficiary_category AS beneficiary_category,
              demandes.adresseTier AS adresseTier,
              demandes.typePaiement AS typePaiement,
              demandes.paymentMethod AS paymentMethod,
              demandes.statusRIB AS statusRIB,
              demandes.ribPaiement AS ribPaiement,
              demandes.ribUpload AS ribUpload,
              demandes.emailPaiement AS emailPaiement,
              demandes.telephonePaiement AS telephonePaiement,
              demandes.accompagnateur AS accompagnateur,
              
              demandes.adressePatient AS adressePatient,
              demandes.paysPatient AS paysPatient,
              demandes.villePatient AS villePatient,
              demandes.zipPatient AS zipPatient,
              demandes.immeublePatient AS immeublePatient,
              demandes.ruePatient AS ruePatient,
              
              demandes.adresseTier AS adresseTier,
              demandes.paysTiers AS paysTiers,
              demandes.villeTiers AS villeTiers,
              demandes.zipTiers AS zipTiers,
              
              demandes.immeubleTiers AS immeubleTiers,
              demandes.rueTiers AS rueTiers,
              demandes.justificatif AS justificatif,
              
              demandes.verificatorComment AS verificatorComment,
              demandes.validatorComment AS validatorComment,
              demandes.nom_refus AS nom_refus,
              demandes.role_refus AS role_refus,
              demandes.adminComment AS adminComment,
              DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
              DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
              
              demandes.lieu_depart AS lieu_depart,
              demandes.lieu_arrivee AS lieu_arrivee,
              demandes.distance_trajet AS distance_trajet,
              demandes.nb_cv AS nb_cv,
              demandes.id_user AS id_user,
              demandes.id_visite AS id_visite,
              etudes.labo AS labo,
              etudes.laboEmail AS laboEmail,
              etudes.affiche_patient AS affiche_patient,
             
              etudes.cout_Kmfixe AS cout_Kmfixe,
              etudes.cout_kmVP AS cout_kmVP,
              visite.description AS description,
              users.username AS prenomDemandeur,
              users.type_user AS type_user from demandes
              
              left join users on users.id = demandes.id_user
              left join etudes on etudes.id = demandes.idEtude
              left join visite on visite.id = demandes.id_visite
              left join nature on nature.id = demandes.nature 
              where 
              DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%Y/%m') IN (?,?)";
                     
            $query= $this->db->query($requete, array($mois1,$mois2));
            return $query->result();
                          
        }
          /**
           *  Get all demande
           *  @author Bruce
           *  @version 1.1.3
           */
          public function getAllDemandebylistEtude($email) {
            
            $requete= "select demandes.id AS id,
            demandes.idEtude as idEtude,
              etudes.code AS codeEtude,
              users.name AS nomDemandeur,
              users.username AS prenomDemandeur,
              demandes.nom AS nomPatient,
              demandes.prenom AS prenomPatient,
              demandes.initialesPatient AS initialesPatient,
              demandes.noPatient AS numPatient,
              demandes.noCentre AS numCentre,
              demandes.nomPaiement AS nomPaiement,
              demandes.payment_lastname AS payment_lastname,
              demandes.payment_firstname AS payment_firstname,
              DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
              nature.code AS natureDepense,
              demandes.cout AS cout,
              demandes.statut AS statut,
              DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
              DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
              DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
              DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,        
              DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y') AS date_reelle_p,
              
              DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
              DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
              demandes.validatorLaboComment AS commentaire_labo,
              demandes.payerComment AS commentaire_p,
              demandes.forLaboComment AS attention_labo,
              demandes.numero_cheque AS numero_cheque,
              DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
              demandes.nature_GESRP AS nature_GESRP,
              demandes.nature AS idNature,
              demandes.laboStatus AS laboStatus,
              demandes.adressePatient AS adressePatient,
              demandes.beneficiary_category AS beneficiary_category,
              demandes.adresseTier AS adresseTier,
              demandes.typePaiement AS typePaiement,
              demandes.paymentMethod AS paymentMethod,
              demandes.statusRIB AS statusRIB,
              demandes.ribPaiement AS ribPaiement,
              demandes.ribUpload AS ribUpload,
              demandes.emailPaiement AS emailPaiement,
              demandes.telephonePaiement AS telephonePaiement,
              demandes.accompagnateur AS accompagnateur,
              
              demandes.adressePatient AS adressePatient,
              demandes.paysPatient AS paysPatient,
              demandes.villePatient AS villePatient,
              demandes.zipPatient AS zipPatient,
              demandes.immeublePatient AS immeublePatient,
              demandes.ruePatient AS ruePatient,
              
              demandes.adresseTier AS adresseTier,
              demandes.paysTiers AS paysTiers,
              demandes.villeTiers AS villeTiers,
              demandes.zipTiers AS zipTiers,
              
              demandes.immeubleTiers AS immeubleTiers,
              demandes.rueTiers AS rueTiers,
              demandes.justificatif AS justificatif,
              
              demandes.verificatorComment AS verificatorComment,
              demandes.validatorComment AS validatorComment,
              demandes.nom_refus AS nom_refus,
              demandes.role_refus AS role_refus,
              demandes.adminComment AS adminComment,        
              DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
              DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
              
              demandes.lieu_depart AS lieu_depart,
              demandes.lieu_arrivee AS lieu_arrivee,
              demandes.distance_trajet AS distance_trajet,
              demandes.nb_cv AS nb_cv,
              demandes.id_user AS id_user,
              demandes.id_visite AS id_visite,
              etudes.labo AS labo,
              etudes.laboEmail AS laboEmail,
              etudes.affiche_patient AS affiche_patient,
              
              etudes.cout_Kmfixe AS cout_Kmfixe,
              etudes.cout_kmVP AS cout_kmVP,
              visite.description AS description,		
              users.username AS prenomDemandeur,
              users.type_user AS type_user from demandes
              
              left join users on users.id = demandes.id_user
              left join etudes on etudes.id = demandes.idEtude
              left join visite on visite.id = demandes.id_visite
              left join nature on nature.id = demandes.nature where demandes.idEtude IN (select etudes.id from etudes where etudes.laboEmail like '%".$email."%') order by demandes.id";
              
                     
                          $query= $this->db->query($requete);
                          return $query->result();
                     
                          
          }
          /**
           *  Get all demande by bimestre and study
           *  @author Bruce
           *  @version 2.0.1
           */
          public function getAllDemandebyanneelisteEtude($mois1,$mois2,$email) {
              $requete= "select demandes.id AS id,
              demandes.idEtude as idEtude,
              etudes.code AS codeEtude,
              users.name AS nomDemandeur,
              users.username AS prenomDemandeur,
              demandes.nom AS nomPatient,
              demandes.prenom AS prenomPatient,
              demandes.initialesPatient AS initialesPatient,
              demandes.noPatient AS numPatient,
              demandes.noCentre AS numCentre,
              demandes.nomPaiement AS nomPaiement,
              demandes.payment_lastname AS payment_lastname,
              demandes.payment_firstname AS payment_firstname,
              DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
              nature.code AS natureDepense,
              demandes.cout AS cout,
              demandes.statut AS statut,
              DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
              DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
              DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
              DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
              DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y') AS date_reelle_p,
              
              DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
              DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
              demandes.validatorLaboComment AS commentaire_labo,
              demandes.payerComment AS commentaire_p,
              demandes.forLaboComment AS attention_labo,
              demandes.numero_cheque AS numero_cheque,
              DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
              demandes.nature_GESRP AS nature_GESRP,
              demandes.nature AS idNature,
              demandes.laboStatus AS laboStatus,
              demandes.adressePatient AS adressePatient,
              demandes.beneficiary_category AS beneficiary_category,
              demandes.adresseTier AS adresseTier,
              demandes.typePaiement AS typePaiement,
              demandes.paymentMethod AS paymentMethod,
              demandes.statusRIB AS statusRIB,
              demandes.ribPaiement AS ribPaiement,
              demandes.ribUpload AS ribUpload,
              demandes.emailPaiement AS emailPaiement,
              demandes.telephonePaiement AS telephonePaiement,
              demandes.accompagnateur AS accompagnateur,
              
              demandes.adressePatient AS adressePatient,
              demandes.paysPatient AS paysPatient,
              demandes.villePatient AS villePatient,
              demandes.zipPatient AS zipPatient,
              demandes.immeublePatient AS immeublePatient,
              demandes.ruePatient AS ruePatient,
              
              demandes.adresseTier AS adresseTier,
              demandes.paysTiers AS paysTiers,
              demandes.villeTiers AS villeTiers,
              demandes.zipTiers AS zipTiers,
              
              demandes.immeubleTiers AS immeubleTiers,
              demandes.rueTiers AS rueTiers,
              demandes.justificatif AS justificatif,
              
              demandes.verificatorComment AS verificatorComment,
              demandes.validatorComment AS validatorComment,
              demandes.nom_refus AS nom_refus,
              demandes.role_refus AS role_refus,
              demandes.adminComment AS adminComment,
              DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
              DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
              
              demandes.lieu_depart AS lieu_depart,
              demandes.lieu_arrivee AS lieu_arrivee,
              demandes.distance_trajet AS distance_trajet,
              demandes.nb_cv AS nb_cv,
              demandes.id_user AS id_user,
              demandes.id_visite AS id_visite,
              etudes.labo AS labo,
              etudes.laboEmail AS laboEmail,
              etudes.affiche_patient AS affiche_patient,
              
              etudes.cout_Kmfixe AS cout_Kmfixe,
              etudes.cout_kmVP AS cout_kmVP,
              visite.description AS description,
              users.username AS prenomDemandeur,
              users.type_user AS type_user from demandes
              
              left join users on users.id = demandes.id_user
              left join etudes on etudes.id = demandes.idEtude
              left join visite on visite.id = demandes.id_visite
              left join nature on nature.id = demandes.nature
              where
              
              DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%Y/%m') IN (?,?)
              and demandes.idEtude IN (select etudes.id from etudes where etudes.laboEmail like ?)";
              
                     
                          $query= $this->db->query($requete,array($mois1,$mois2,"%".$email."%"));
                          return $query->result();
                     
                          
          }
    
    /**
     * Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de lapage de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @param string $param :  le type de recherche 
     * @return boolean
     * @author Bruce
     * @version 1.1.3
     */
    public function getAllSearchWithEtude($search,$page,$limit,$param,$idEtude){
        
        $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'vérif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'Déjeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'Hôtel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'Péage') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
       
        
        //echo "nature_depense=".$nature_depense;
	    $this->db->select('demandes.id AS id');            
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('demandes.numero_cheque AS numero_cheque');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
	    $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
	    
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.statut AS statut');
	    $this->db->select('demandes.laboStatus AS laboStatus');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
	    $this->db->select('demandes.payment_lastname AS payment_lastname');
	    $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.telephonePaiement AS telephonePaiement');
	    $this->db->select('demandes.accompagnateur AS accompagnateur');
	    
	    $this->db->select('demandes.statusRIB AS statusRIB');
	    $this->db->select('demandes.ribPaiement AS ribPaiement');
	    $this->db->select('demandes.telephonePaiement AS telephonePaiement');
	    
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    
	    $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
	    $this->db->select('demandes.paysPatient AS paysPatient');
	    $this->db->select('demandes.villePatient AS villePatient');
	    $this->db->select('demandes.zipPatient AS zipPatient');
	    $this->db->select('demandes.immeublePatient AS immeublePatient');
	    $this->db->select('demandes.ruePatient AS ruePatient');
	    
	    
	    $this->db->select('demandes.adresseTier AS adresseTier');
	    $this->db->select('demandes.paysTiers AS paysTiers');
	    $this->db->select('demandes.villeTiers AS villeTiers');
	    $this->db->select('demandes.zipTiers AS zipTiers');
	    $this->db->select('demandes.immeubleTiers AS immeubleTiers');
	    $this->db->select('demandes.rueTiers AS rueTiers');
	    
	    
	    $this->db->select('demandes.verificatorComment AS verificatorComment');
	    $this->db->select('demandes.validatorComment AS validatorComment');
	    $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
	    $this->db->select('demandes.payerComment AS payerComment');
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    $this->db->select('demandes.adminComment AS adminComment');
	    $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
	    
	    $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
	    $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
	    $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
	    $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajouter by Bruce 07012022
	    $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
	    $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
	    
	    
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */
        
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    //Search
	    //$this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        $this->db->where("(etudes.id='".$idEtude."')", NULL, FALSE);
	    if ($search != ""){
	        if ($statut_search != ""){
	             $this->db->where('demandes.statut', $statut_search);
	        }elseif($nature_depense != "") {
	             $this->db->where('nature.code',$nature_depense);
	        }else{
    	        /* fiche 119 */
	            $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
	          
    	        
	        }
	    }
	    
	    $this->db->order_by('demandes.id DESC');
	    //set start and limit
	    if($page != "" && $limit!=""){
	        $offset = ($page-1)*$limit;
	        $this->db->limit($limit,$offset);
	    }elseif($page == "" && $limit!=""){
	        $this->db->limit($limit);
	    }
	    $query = $this->db->get();
	    //$this->db->order_by('demandes.id DESC');
	    if($param == 'count'){
	        $result = $query->num_rows();
	    
	    }else{
	        $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
	    }
	    
	    return $result;
    }
    
   /**
    * Pour l'onglet toutes : calcul du montant total des cout des demandes selectionnee selon les critere de recherche 
    * @param string $search  le mot clé de recherche 
    * @param number $idUser l'identitiant du demandeur des demandes
    * @return $result le montant total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
    * @author Bruce
    * @version 1.1.3
    */
   public function get_totalmontant_demandsWithEtude($search,$idUser,$idEtude)
   {
       //$query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl);
       $this->db->select('SUM(demandes.cout) as totalmontant');
       $this->db->from($this->patientTbl);
      
       $this->db->join('users', 'users.id = demandes.id_user', 'left');
       $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
       $this->db->join('nature', 'nature.id = demandes.nature', 'left');
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       $this->db->where("(etudes.id='".$idEtude."')", NULL, FALSE);
       if ($idUser > 0){
           $this->db->where('demandes.id_user', $idUser);
       }
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       $statut_search="";//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
       
       if(strpos($search, 'v?rif') !== false){$statut_search="NEW";}
       if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
       if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
       if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
       if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
       if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
       if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
       
       $nature_depense ="";
       if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
       if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
       if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
       if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
       if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
       if(strpos($search, 'D?jeuner') !== false){$nature_depense="nature_deplacement_lunch";}
       if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
       if(strpos($search, 'H?tel') !== false){$nature_depense="nature_deplacement_hotel";}
       if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
       if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
       if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
       if(strpos($search, 'P?age') !== false){$nature_depense="nature_deplacement_toll";}
       if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
       if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
       if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
       if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
       if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
       if(strpos($search, 'V?hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
       if(strpos($search, 'V?hicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
       if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
       if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
       if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
       
       if ($search != ""){
           if ($statut_search != ""){
               $this->db->where('demandes.statut', $statut_search);
           }elseif($nature_depense != "") {
               $this->db->where('nature.code',$nature_depense);
           }else{
               
               $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
           }
       }
       
       $query = $this->db->get();
       $result = $query->result_array();
       return $result[0]["totalmontant"];
   }
    
   /**
    *  Selectionner toutes les informations de toutes les lignes de demandes  filtrees par les criteres de recherche en parametre d'entree
    *  @param array $params : le tableau des donnees contenant les critères de recherche
    *  @author Bruce
    *  @version 1.1.3
    */
   function getAllRowsWithEtude($params = array(),$idEtude)
   {
       $this->db->select('demandes.id AS id');            
	    $this->db->select('demandes.idEtude AS idEtude');
       $this->db->select('demandes.nom AS nom');
       $this->db->select('demandes.prenom AS prenom');
       $this->db->select('demandes.visite AS visite');
       $this->db->select('demandes.numero_cheque AS numero_cheque');
       $this->db->select('demandes.numero_facture_MATPE AS numero_facture_MATPE');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
       $this->db->select('nature.code AS nature');
       $this->db->select('demandes.nature_GESRP AS nature_GESRP');
       $this->db->select('demandes.cout AS cout');
       $this->db->select('demandes.statut AS statut');
       $this->db->select('demandes.laboStatus AS laboStatus');
       $this->db->select('demandes.accompagnateur AS accompagnateur');
       
       $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
       $this->db->select('demandes.paysPatient AS paysPatient');
       $this->db->select('demandes.villePatient AS villePatient');
       $this->db->select('demandes.zipPatient AS zipPatient');
       $this->db->select('demandes.immeublePatient AS immeublePatient');
       $this->db->select('demandes.ruePatient AS ruePatient');
       
       $this->db->select('demandes.adresseTier AS adresseTier');
       $this->db->select('demandes.paysTiers AS paysTiers');
       $this->db->select('demandes.villeTiers AS villeTiers');
       $this->db->select('demandes.zipTiers AS zipTiers');
       $this->db->select('demandes.immeubleTiers AS immeubleTiers');
       $this->db->select('demandes.rueTiers AS rueTiers');
       
       $this->db->select('demandes.noPatient AS noPatient');
       $this->db->select('demandes.noCentre AS noCentre');
       $this->db->select('demandes.typePaiement AS typePaiement');
       $this->db->select('demandes.paymentMethod AS paymentMethod');
       $this->db->select('demandes.ribPaiement AS ribPaiement');
       $this->db->select('demandes.ribUpload AS ribUpload');
       $this->db->select('demandes.nomPaiement AS nomPaiement');
       $this->db->select('demandes.payment_lastname AS payment_lastname');
       $this->db->select('demandes.payment_firstname AS payment_firstname');
       $this->db->select('demandes.emailPaiement AS emailPaiement');
       $this->db->select('demandes.telephonePaiement AS telephonePaiement');
       $this->db->select('demandes.adressePaiement AS adressePaiement');
       $this->db->select('demandes.initialesPatient AS initialesPatient');
       $this->db->select('demandes.justificatif AS justificatif');
       
       $this->db->select('demandes.verificatorComment AS verificatorComment');
       $this->db->select('demandes.validatorComment AS validatorComment');
       $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
       $this->db->select('demandes.payerComment AS payerComment');
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       $this->db->select('demandes.adminComment AS adminComment');
       $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
       
       $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
       $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
       $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
       $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
       $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
       $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajouter by Bruce 07012022
       $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
       
       $this->db->select('demandes.id_user AS id_user');
       $this->db->select('demandes.id_visite AS id_visite');
       $this->db->select('etudes.code AS codeEtude');
       $this->db->select('etudes.labo AS labo');
       $this->db->select('etudes.laboEmail AS laboEmail');
       $this->db->select('etudes.affiche_patient AS affiche_patient');
       $this->db->select('etudes.no_labo_validation AS no_labo_validation');
       $this->db->select('users.name AS nomDemandeur');
       $this->db->select('users.username AS prenomDemandeur');

       /*  fiche 104 */
       $this->db->select('typedevisite.nomVisite AS nomVisite');
       /*  fiche 104 */  
       
       
       $this->db->from($this->patientTbl);
       $this->db->join('users', 'users.id = demandes.id_user', 'left');
       $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
       $this->db->join('nature', 'nature.id = demandes.nature', 'left');

       /*  fiche 104 */
       $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
       /*  fiche 104 */
       
       $this->db->order_by('demandes.id DESC');
       //$query = $this->db->get();
       //return $query->result();
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       $this->db->where("(etudes.id='".$idEtude."')", NULL, FALSE);
       //fetch data by conditions
       if(array_key_exists("conditions",$params)){
           foreach ($params['conditions'] as $key => $value) {
               $this->db->where($key,$value);
           }
       }
       
       if(array_key_exists("id",$params)){
           $this->db->where('id',$params['id']);
           $query = $this->db->get();
           $result = $query->row_array();
       }else{
           //set start and limit
           if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $offset = ($params['start']-1)*$params['limit'];
                   $this->db->limit($params['limit'],$offset);
               }
           }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $this->db->limit($params['limit']);
               }
           }
           $query = $this->db->get();
           if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
               $result = $query->num_rows();
           }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
               $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
           }else{
               $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
           }
       }
       
       //return fetched data
       return $result;
   }
   
   
    /**
     * @param string $search le mot cle critère de recherche
     * @param array $arr_id le tableau de donnée contenant laliste des etude à chercher
     * @param string $statut le statut de la demande à chercher avec status paiement invalide
     * @return $result le nombre total des demandes selectionnees seleon le critere de recehrche en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_totalmontant_demands_search_labo_with_invalide_statu($arr_id,$statut,$search,$statut_invalide)
    {
        $this->db->select('SUM(demandes.cout) AS totalmontant');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if ($search != ""){
            //Search
            $this->db->like('etudes.code', $search);
            $this->db->or_like('demandes.id', $search);
            $this->db->or_like('demandes.initialesPatient', $search);
            $this->db->or_like('demandes.noPatient', $search);
            $this->db->or_like('demandes.noCentre', $search);
            $this->db->or_like('demandes.nom', $search);
            $this->db->or_like('demandes.prenom', $search);
            $this->db->or_like('demandes.date', $search);
            //$this->db->or_like('nature', $query);
            $this->db->or_like('demandes.cout', $search);
            
        }
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statut_invalide));
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'interface laboratoire
     * @param string $search le mot cle critère de recherche
     * @param array $arr_id le tableau de donnée contenant la liste des etude à chercher
     * @param string $statut le statut de la demande à chercher avec status paiement invalide
     * @return $result le nombre total des demandes selectionnees selon le critere de recherche en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_count_demands_search_labo_with_invalide_statu($arr_id,$statut,$search,$statut_invalide)
    {
        $this->db->select('COUNT(*) AS total');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statut_invalide));
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["total"];
    }
    /**
     * Pour l'interface laboratoire
     * @param string $search le mot cle critère de recherche
     * @param array $arr_id le tableau de donnée contenant la liste des etude à chercher
     * @param string $statut le statut de la demande à chercher avec status paiement invalide
     * @return $result le nombre total des demandes selectionnees selon le critere de recherche en parametre d'entree et par etude
     * @author Bruce
     * @version 1.1.3
     */
    public function get_count_demands_search_labo_with_invalide_statuEtude($arr_id,$statut,$search,$statut_invalide,$idEtude)
    {
        $this->db->select('COUNT(*) AS total');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statut_invalide));
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $this->db->where('demandes.idEtude', $idEtude);
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["total"];
    }
    /**
     * Pour l'interface labo : Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
     * @param string $search : le mot clé de la recheche
     * @param number $page : le numero de la page de paginnation en cours
     * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
     * @param array  $arr_id : tableau de donnees de la liste des identitifant des etudes a chercher
     * @param string $statut : statut de la demande à chercher  avec status paiement invalide
     * @return boolean faux si aucun resultat trouve
     * @author Bruce
     * @version 1.1.3
     */
    public function getSearchLabo_with_invalide_statu($arr_id,$search,$statut,$page,$limit,$statut_invalide){
        $statut_search=$statut;//'NEW','CHECKED','VALIDATED_PS','PENDING_LABO','VALIDATED_LABO','PAID','REJECTED','CORRECTED'
        
        if(strpos($search, 'vérif') !== false){$statut_search="NEW";}
        if(strpos($search, 'valider') !== false){$statut_search="CHECKED";}
        if(strpos($search, 'envoyer') !== false){$statut_search="VALIDATED_PS";}
        if(strpos($search, 'en attente') !== false){$statut_search="PENDING_LABO";}
        if(strpos($search, 'rembours') !== false){$statut_search="VALIDATED_LABO";}
        if(strpos($search, 'rembourser') !== false){$statut_search="PAID";}
        if(strpos($search, 'refus') !== false){$statut_search="REJECTED";}
        
        $nature_depense ="";
        if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
        if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
        if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
        if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
        if(strpos($search, 'Déjeuner') !== false){$nature_depense="nature_deplacement_lunch";}
        if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
        if(strpos($search, 'Hôtel') !== false){$nature_depense="nature_deplacement_hotel";}
        if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
        if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
        if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
        if(strpos($search, 'Péage') !== false){$nature_depense="nature_deplacement_toll";}
        if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
        if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
        if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
        if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
        if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
        if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
        if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
        if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
        if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
        
        
        //echo "nature_depense=".$nature_depense;
        $this->db->select('demandes.id AS id');            
	    $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajouter by Bruce 07012022
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        //$this->db->select('etudes.montant_dispo AS montant_dispo');
        
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');
        $this->db->select('users.type_user AS type_user');
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
        
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
       
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        //Search
        //$this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        if ($search != ""){
            if ($statut_search != ""){
                $this->db->where_in('demandes.statut', array($statut_search,$statut_invalide));
            }elseif($nature_depense != "") {
                $this->db->where('nature.code',$nature_depense);
            }else{
                
                $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
                
               
                
            }
        }
        
        
        $this->db->order_by('demandes.id DESC');
        //set start and limit
        if($page != "" && $limit!=""){
            $offset = ($page-1)*$limit;
            $this->db->limit($limit,$offset);
        }elseif($page == "" && $limit!=""){
            $this->db->limit($limit);
        }
        $query = $this->db->get();
        
        
            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
        
        
        return $result;
    
    }
    /**
	 * Selectionner toutes les informations d'une demande du demandeur en parametre d'entree
	 * @param array $arr_id : le tableau de donnees contenant la liste des s à selectionner
     * @param string $statut : le statut de la demande à selectionner et statut paiement invalide
     * @param number $page : le numero de la paginnation en cours
     * @param number $limite : le nombre de ligne limite d'une paginnation
     * @param string $returntype : le type de resultat de recherche
     * @return boolean : retourne faux si aucun resultat de recherche trouve
     * @author Bruce
	 * @version 1.1.3
	 */
    public function getByMultipleIdEtude_with_invalide_statu($arr_id,$statut,$page=1, $limite,$returntype,$statu_invalide) {
        
        $this->db->select('demandes.id AS id');
        $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.statusRIB AS statusRIB');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date réelle paiement by Bruce 17112021
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
        $this->db->select('etudes.laboEmail AS laboEmail');
        $this->db->select('etudes.affiche_patient AS affiche_patient');
        //$this->db->select('etudes.montant_dispo AS montant_dispo');
        $this->db->select('users.name AS nomDemandeur');
        $this->db->select('users.username AS prenomDemandeur');

        /*  fiche 104 */
        $this->db->select('typedevisite.nomVisite AS nomVisite');
        /*  fiche 104 */
	    
        
        $this->db->from($this->patientTbl);
        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');

        /*  fiche 104 */
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        /*  fiche 104 */
        
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statu_invalide));
        }
        if (!Empty($arr_id)){
            $this->db->where_in('demandes.idEtude', $arr_id);
        }else{
            $this->db->where_in('demandes.idEtude', 0);
        }
        
        
        $this->db->order_by("DATE_FORMAT(`demandes`.`dateTreatment`, '%d/%m/%Y') desc", "");
        
        
        if($returntype == 'count'){
            $query = $this->db->get();
            $result = $query->num_rows();
        }else{
            if ($limite > 0){
                $offset = ($page-1)*$limite;
                $this->db->limit($limite,$offset);
            }
            $query = $this->db->get();
            $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
        }
        return $result;
    }
    /**
     * Pour l'onlget toutes
     * @param string $search le mot cle critère de recherche
     * @param string $statut  le statut de la demande à chercher et statut paiement invalide
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_totalmontant_demands_search_statut_with_invalide_statu($search,$statut,$statu_invalide)
    {
        //$query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl . " WHERE statut = '".$statut."' ");
        
        $this->db->select('SUM(demandes.cout) as totalmontant');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statu_invalide));
        }
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%'  OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /** @param string $search le mot cle critère de recherche
     * @param string $statut  le statut de la demande à chercher et statut paiement invalide
     * @return $result le nombre total des demandes ayant le statut en parametre d'entree
     * @author Bruce
     * @version 1.1.3
     */
    public function get_count_demands_search_statut_with_invalide_statu($search,$statut,$statut_invalide)
    {
        
       // $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE statut = '".$statut."' ");
        $this->db->select('COUNT(*) as total');
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
        if (!Empty($statut)){
            $this->db->where_in('demandes.statut',array($statut,$statut_invalide));
        }
        //Search
        $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%')", NULL, FALSE);
        
        
        $query = $this->db->get();
        
        $result = $query->result_array();
         return $result[0]["total"];
    }
    
    /**
    * Selectionner toutes les informations des demandes selon les criteres de recherche en parametre d'entree
    * @param string $statut : le statut de la demande à chercher
    * @param string $search : le mot clé de la recheche
    * @param number $page : le numero de lapage de paginnation en cours
    * @param number $limit : le nombre de ligne max a afficher sur toutes les pages de paginnation
    * @return array  tableau de donnees resultat de  la recherche
    * @author Elia
    * @version 1.1.3
    */
   public function getSearch_with_invalide_statu($statut, $search,$page,$limit,$statu_invalide){
       
       $nature_depense ="";
       if(strpos($search, 'Ambulance  VSL Taxi Aller') !== false){$nature_depense="nature_deplacement_ambulance_go";}
       if(strpos($search, 'Ambulance  VSL Taxi  Retour') !== false){$nature_depense="nature_deplacement_ambulance_return";}
       if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_airplane_jump";}
       if(strpos($search, 'Avion') !== false){$nature_depense="nature_deplacement_return_plane";}
       if(strpos($search, 'Compensation') !== false){$nature_depense="nature_deplacement_wage_compensation";}
       if(strpos($search, 'Déjeuner') !== false){$nature_depense="nature_deplacement_lunch";}
       if(strpos($search, 'Diner') !== false){$nature_depense="nature_deplacement_having_dinner";}
       if(strpos($search, 'Hôtel') !== false){$nature_depense="nature_deplacement_hotel";}
       if(strpos($search, 'appartement') !== false){$nature_depense="nature_deplacement_the_location_of_apartmenet";}
       if(strpos($search, 'Logement') !== false){$nature_depense="nature_deplacement_housing_of_relatives";}
       if(strpos($search, 'Parking') !== false){$nature_depense="nature_deplacement_car_park";}
       if(strpos($search, 'Péage') !== false){$nature_depense="nature_deplacement_toll";}
       if(strpos($search, 'Train Aller') !== false){$nature_depense="nature_deplacement_train_go";}
       if(strpos($search, 'Train Retour') !== false){$nature_depense="nature_deplacement_train_back";}
       if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_go";}
       if(strpos($search, 'Transports') !== false){$nature_depense="nature_deplacement_public_transport_back";}
       if(strpos($search, 'biologique') !== false){$nature_depense="nature_deplacement_public_biological_sampling";}
       if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_go";}
       if(strpos($search, 'Véhicule') !== false){$nature_depense="nature_deplacement_public_biological_vehicle_back";}
       if(strpos($search, 'Traitement') !== false){$nature_depense="nature_deplacement_traitement";}
       if(strpos($search, 'Soin') !== false){$nature_depense="nature_deplacement_soin";}
       if(strpos($search, 'Radiologie') !== false){$nature_depense="nature_deplacement_radiologie";}
       
       $this->db->select('demandes.id AS id');
       $this->db->select('demandes.idEtude AS idEtude');
       $this->db->select('demandes.nom AS nom');
       $this->db->select('demandes.prenom AS prenom');
       $this->db->select('demandes.visite AS visite');
       $this->db->select('demandes.numero_cheque AS numero_cheque');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
       
       $this->db->select('nature.code AS nature');
       $this->db->select('demandes.nature_GESRP AS nature_GESRP');
       $this->db->select('demandes.cout AS cout');
       $this->db->select('demandes.statut AS statut');
       $this->db->select('demandes.laboStatus AS laboStatus');
       $this->db->select('demandes.nomPaiement AS nomPaiement');
       $this->db->select('demandes.payment_lastname AS payment_lastname');
       $this->db->select('demandes.payment_firstname AS payment_firstname');
       $this->db->select('demandes.emailPaiement AS emailPaiement');
       $this->db->select('demandes.typePaiement AS typePaiement');
       $this->db->select('demandes.noPatient AS noPatient');
       $this->db->select('demandes.noCentre AS noCentre');
       $this->db->select('demandes.initialesPatient AS initialesPatient');
       $this->db->select('demandes.accompagnateur AS accompagnateur');
       
       $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
       $this->db->select('demandes.paysPatient AS paysPatient');
       $this->db->select('demandes.villePatient AS villePatient');
       $this->db->select('demandes.zipPatient AS zipPatient');
       $this->db->select('demandes.immeublePatient AS immeublePatient');
       $this->db->select('demandes.ruePatient AS ruePatient');
       
       
       $this->db->select('demandes.adresseTier AS adresseTier');
       $this->db->select('demandes.paysTiers AS paysTiers');
       $this->db->select('demandes.villeTiers AS villeTiers');
       $this->db->select('demandes.zipTiers AS zipTiers');
       $this->db->select('demandes.immeubleTiers AS immeubleTiers');
       $this->db->select('demandes.rueTiers AS rueTiers');
       
       
       $this->db->select('demandes.verificatorComment AS verificatorComment');
       $this->db->select('demandes.validatorComment AS validatorComment');
       $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
       $this->db->select('demandes.payerComment AS payerComment');
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       $this->db->select('demandes.adminComment AS adminComment');
       $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
       
       $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
       $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
       $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
       $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
       $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
       $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajouter by Bruce 07012022
       $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
       
       $this->db->select('demandes.id_user AS id_user');
       $this->db->select('demandes.id_visite AS id_visite');
       $this->db->select('etudes.code AS codeEtude');
       $this->db->select('etudes.labo AS labo');
       $this->db->select('etudes.laboEmail AS laboEmail');
       $this->db->select('etudes.affiche_patient AS affiche_patient');
       //$this->db->select('etudes.montant_dispo AS montant_dispo');
       
       $this->db->select('users.name AS nomDemandeur');
       $this->db->select('users.username AS prenomDemandeur');       
        $this->db->select('users.type_user AS type_user');
       $this->db->select('typedevisite.nomVisite AS nomVisite');
       
       $this->db->from($this->patientTbl);
       $this->db->join('users', 'users.id = demandes.id_user', 'left');
       $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
       $this->db->join('nature', 'nature.id = demandes.nature', 'left');
       
       $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       
       
       if (!Empty($statut)){
           $this->db->where_in('demandes.statut',array($statut,$statu_invalide));
       }
       if($nature_depense != "") {
           $this->db->where('nature.code',$nature_depense);
       }else{
           //Search
           /* fiche 119 */
           $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR demandes.payment_lastname LIKE '%".$search."%' OR demandes.payment_firstname LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
       }
       
       $this->db->order_by('demandes.id DESC');
       
       $offset = ($page-1)*$limit;
       $this->db->limit($limit,$offset);
       
       $query = $this->db->get();
       return $query->result();
   }
   /**
    * @param string $statut le statut de la demande à chercher et statut paiement invalide
    * @return $result le montant total des demande ayant le statut en parametre d'entree
    * @author Bruce
    * @version 1.1.3
    */
   public function get_totalmontant_demands_for_statut_with_invalide_statu($statut,$statu_invalide)
   {
       $query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl . " WHERE statut IN ( '".$statut."','".$statu_invalide."') and idDevise= '".$this->session->userdata('iddevise')."'");
       
       $result = $query->result_array();
       return $result[0]["totalmontant"];
   }
   /**
    * @param string $statut le statut de la demande à chercher et statut paiement invalide
    * @return $result le montant total des demande ayant le statut en parametre d'entree et par etude
    * @author Bruce
    * @version 1.1.3
    */
   public function get_totalmontant_demands_for_statut_with_invalide_statuEtude($statut,$statu_invalide,$idEtude)
   {
       $query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl . " WHERE statut IN ( '".$statut."','".$statu_invalide."') and idDevise= '".$this->session->userdata('iddevise')."' and idEtude='".$idEtude."'");
       
       $result = $query->result_array();
       return $result[0]["totalmontant"];
   }
   /**
    * Pour l'onglet toutes
    * @param string $statut  le statut de la demande à chercher et statut paiiement invalide
    * @return $result le montant total des demandes ayant le statut en parametre d'entree
    * @author Bruce
    * @version 1.1.3
    */
   public function get_count_demands_for_statut_with_invalide_statu($statut,$statu_invalide)
   {
       
       $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE statut IN ( '".$statut."','".$statu_invalide."') and idDevise= '".$this->session->userdata('iddevise')."'");
       
       $result = $query->result_array();
       
       return $result[0]["total"];
   }
   /**
    * Pour l'onglet toutes
    * @param string $statut  le statut de la demande à chercher et statut paiiement invalide
    * @return $result le montant total des demandes ayant le statut en parametre d'entree et par etude
    * @author Bruce
    * @version 1.1.3
    */
   public function get_count_demands_for_statut_with_invalide_statuEtude($statut,$statu_invalide,$idEtude)
   {
       
       $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE statut IN ( '".$statut."','".$statu_invalide."') and idDevise= '".$this->session->userdata('iddevise')."' and idEtude= '".$idEtude."'");
       
       $result = $query->result_array();
       
       return $result[0]["total"];
   }
   /**
    *  Selectionner toutes les informations des lignes de demandes filtrees par les criteres de recherche en parametre d'entree
    *  @param array $params : le tableau de donnée contenant les critères de recherche et statut paiement invalide
    *  @author Bruce
    *  @version 1.1.3
    */
   
   function getRows_with_invalide_statu($params = array(),$statu_invalide){
       $this->db->select('demandes.id AS id');
       $this->db->select('demandes.idEtude AS idEtude');
       $this->db->select('demandes.nom AS nom');
       $this->db->select('demandes.prenom AS prenom');
       $this->db->select('demandes.visite AS visite');
       $this->db->select('demandes.numero_cheque AS numero_cheque');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
       
       $this->db->select('nature.code AS nature');
       $this->db->select('demandes.nature_GESRP AS nature_GESRP');
       $this->db->select('demandes.cout AS cout');
       $this->db->select('demandes.statut AS statut');
       $this->db->select('demandes.laboStatus AS laboStatus');
       $this->db->select('demandes.nomPaiement AS nomPaiement');
       $this->db->select('demandes.payment_lastname AS payment_lastname');
       $this->db->select('demandes.payment_firstname AS payment_firstname');
       $this->db->select('demandes.emailPaiement AS emailPaiement');
       $this->db->select('demandes.noPatient AS noPatient');
       $this->db->select('demandes.noCentre AS noCentre');
       $this->db->select('demandes.initialesPatient AS initialesPatient');
       $this->db->select('demandes.accompagnateur AS accompagnateur');
       
       $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
       $this->db->select('demandes.paysPatient AS paysPatient');
       $this->db->select('demandes.villePatient AS villePatient');
       $this->db->select('demandes.zipPatient AS zipPatient');
       $this->db->select('demandes.immeublePatient AS immeublePatient');
       $this->db->select('demandes.ruePatient AS ruePatient');
       
       
       $this->db->select('demandes.adresseTier AS adresseTier');
       $this->db->select('demandes.paysTiers AS paysTiers');
       $this->db->select('demandes.villeTiers AS villeTiers');
       $this->db->select('demandes.zipTiers AS zipTiers');
       $this->db->select('demandes.immeubleTiers AS immeubleTiers');
       $this->db->select('demandes.rueTiers AS rueTiers');
       
       
       $this->db->select('demandes.verificatorComment AS verificatorComment');
       $this->db->select('demandes.validatorComment AS validatorComment');
       $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
       $this->db->select('demandes.payerComment AS payerComment');
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       $this->db->select('demandes.adminComment AS adminComment');
       $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
       
       $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
       $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
       $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
       $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
       $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');        
       $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date reelle de paiement by Bruce 17112021
       $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
       
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       
       $this->db->select('demandes.id_user AS id_user');
       $this->db->select('demandes.id_visite AS id_visite');
       $this->db->select('etudes.code AS codeEtude');
       $this->db->select('etudes.labo AS labo');
       $this->db->select('etudes.laboEmail AS laboEmail');
       $this->db->select('etudes.affiche_patient AS affiche_patient');
       //$this->db->select('etudes.montant_dispo AS montant_dispo');
       
       $this->db->select('users.name AS nomDemandeur');
       $this->db->select('users.username AS prenomDemandeur');
       
       $this->db->from($this->patientTbl);
       $this->db->join('users', 'users.id = demandes.id_user', 'left');
       $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
       $this->db->join('nature', 'nature.id = demandes.nature', 'left');
       $this->db->order_by('demandes.id DESC');
       //$query = $this->db->get();
       //return $query->result();
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       //fetch data by conditions
       if(array_key_exists("conditions",$params)){
           foreach ($params['conditions'] as $key => $value) {
                if ($key=="statut") {
                    $this->db->where_in($key,array($value,$statu_invalide));
                }else{
                    $this->db->where($key,$value);
                }
                    
           }
       }
       
       if(array_key_exists("id",$params)){
           $this->db->where('id',$params['id']);
           $query = $this->db->get();
           $result = $query->row_array();
       }else{
           //set start and limit
           if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $offset = ($params['start']-1)*$params['limit'];
                   $this->db->limit($params['limit'],$offset);
               }
               
           }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $this->db->limit($params['limit']);
               }
           }
           $query = $this->db->get();
           if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
               $result = $query->num_rows();
           }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
               $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
           }else{
               $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
           }
       }
       
       //return fetched data
       return $result;
   }
   /**
    *  Selectionner toutes les informations des lignes de demandes filtrees par les criteres de recherche en parametre d'entree
    *  @param array $params : le tableau de donnée contenant les critères de recherche et statut paiement invalide et par etude
    *  @author Bruce
    *  @version 1.1.3
    */
   
   function getRows_with_invalide_statuEtude($params = array(),$statu_invalide,$idEtude){
       $this->db->select('demandes.id AS id');
       $this->db->select('demandes.idEtude AS idEtude');
       $this->db->select('demandes.nom AS nom');
       $this->db->select('demandes.prenom AS prenom');
       $this->db->select('demandes.visite AS visite');
       $this->db->select('demandes.numero_cheque AS numero_cheque');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
       $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
       $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
       
       $this->db->select('nature.code AS nature');
       $this->db->select('demandes.nature_GESRP AS nature_GESRP');
       $this->db->select('demandes.cout AS cout');
       $this->db->select('demandes.statut AS statut');
       $this->db->select('demandes.laboStatus AS laboStatus');
       $this->db->select('demandes.nomPaiement AS nomPaiement');
       $this->db->select('demandes.payment_lastname AS payment_lastname');
       $this->db->select('demandes.payment_firstname AS payment_firstname');
       $this->db->select('demandes.emailPaiement AS emailPaiement');
       $this->db->select('demandes.typePaiement AS typePaiement');
       $this->db->select('demandes.noPatient AS noPatient');
       $this->db->select('demandes.noCentre AS noCentre');
       $this->db->select('demandes.initialesPatient AS initialesPatient');
       $this->db->select('demandes.accompagnateur AS accompagnateur');
       
       $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
       $this->db->select('demandes.paysPatient AS paysPatient');
       $this->db->select('demandes.villePatient AS villePatient');
       $this->db->select('demandes.zipPatient AS zipPatient');
       $this->db->select('demandes.immeublePatient AS immeublePatient');
       $this->db->select('demandes.ruePatient AS ruePatient');
       
       
       $this->db->select('demandes.adresseTier AS adresseTier');
       $this->db->select('demandes.paysTiers AS paysTiers');
       $this->db->select('demandes.villeTiers AS villeTiers');
       $this->db->select('demandes.zipTiers AS zipTiers');
       $this->db->select('demandes.immeubleTiers AS immeubleTiers');
       $this->db->select('demandes.rueTiers AS rueTiers');
       
       
       $this->db->select('demandes.verificatorComment AS verificatorComment');
       $this->db->select('demandes.validatorComment AS validatorComment');
       $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
       $this->db->select('demandes.payerComment AS payerComment');
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       $this->db->select('demandes.adminComment AS adminComment');
       $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
       
       $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
       $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
       $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
       $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
       $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');        
       $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');//ajout date reelle de paiement by Bruce 17112021
       $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
       
       $this->db->select('demandes.nom_refus AS nom_refus');
       $this->db->select('demandes.role_refus AS role_refus');
       
       $this->db->select('demandes.id_user AS id_user');
       $this->db->select('demandes.id_visite AS id_visite');
       $this->db->select('etudes.code AS codeEtude');
       $this->db->select('etudes.labo AS labo');
       $this->db->select('etudes.laboEmail AS laboEmail');
       $this->db->select('etudes.affiche_patient AS affiche_patient');
       //$this->db->select('etudes.montant_dispo AS montant_dispo');
       
       $this->db->select('users.name AS nomDemandeur');
       $this->db->select('users.username AS prenomDemandeur');
       $this->db->select('users.role AS user_role'); // @Mahery 109
       $this->db->select('users.type_user AS type_user'); // @Mahery 109
       /*  fiche 104 */
       $this->db->select('typedevisite.nomVisite AS nomVisite');
       /*  fiche 104 */
       
       
       $this->db->from($this->patientTbl);
       $this->db->join('users', 'users.id = demandes.id_user', 'left');
       $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
       $this->db->join('nature', 'nature.id = demandes.nature', 'left');

       /*  fiche 104 */
       $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
       /*  fiche 104 */
       
       $this->db->order_by('demandes.id DESC');
       //$query = $this->db->get();
       //return $query->result();
       $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
       $this->db->where('demandes.idEtude', $idEtude);
       //fetch data by conditions
       if(array_key_exists("conditions",$params)){
           foreach ($params['conditions'] as $key => $value) {
                if ($key=="statut") {
                    $this->db->where_in($key,array($value,$statu_invalide));
                }else{
                    $this->db->where($key,$value);
                }
                    
           }
       }
       
       if(array_key_exists("id",$params)){
           $this->db->where('id',$params['id']);
           $query = $this->db->get();
           $result = $query->row_array();
       }else{
           //set start and limit
           if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $offset = ($params['start']-1)*$params['limit'];
                   $this->db->limit($params['limit'],$offset);
               }
               
           }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
               if ($params['limit'] > 0){
                   $this->db->limit($params['limit']);
               }
           }
           $query = $this->db->get();
           if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
               $result = $query->num_rows();
           }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
               $result = ($query->num_rows() > 0)?$query->row_array():FALSE;
           }else{
               $result = ($query->num_rows() > 0)?$query->result():FALSE;//$query->result_array():FALSE;
           }
       }
       
       //return fetched data
       return $result;
   }
   /**
	 *  Get all demande
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllDemandePaid() {
        $requete= "select demandes.id AS id,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.idEtude AS idEtude,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS numPatient,
        demandes.noCentre AS numCentre,
        demandes.nomPaiement AS nomPaiement,
        demandes.payment_lastname AS payment_lastname,
        demandes.payment_firstname AS payment_firstname,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        nature.code AS natureDepense,
        demandes.cout AS cout,
        demandes.statut AS statut,
        DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
        DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
        DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
        DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y')  AS date_reelle_p,
        
        DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
        DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
        demandes.validatorLaboComment AS commentaire_labo,
        demandes.payerComment AS commentaire_p,
        demandes.forLaboComment AS attention_labo,
        demandes.numero_cheque AS num_facture,
        DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
        demandes.nature_GESRP AS nature_GESRP,
        demandes.nature AS idNature,
        demandes.laboStatus AS laboStatus,
        demandes.adressePatient AS adressePatient,
        demandes.beneficiary_category AS beneficiary_category,
        demandes.adresseTier AS adresseTier,
        demandes.typePaiement AS typePaiement,
        demandes.paymentMethod AS paymentMethod,
        demandes.statusRIB AS statusRIB,
        demandes.ribPaiement AS ribPaiement,
        demandes.ribUpload AS ribUpload,
        demandes.emailPaiement AS emailPaiement,
        demandes.telephonePaiement AS telephonePaiement,
        demandes.accompagnateur AS accompagnateur,
        
        demandes.adressePatient AS adressePatient,
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
        demandes.adresseTier AS adresseTier,
        demandes.paysTiers AS paysTiers,
        demandes.villeTiers AS villeTiers,
        demandes.zipTiers AS zipTiers,
        
        demandes.immeubleTiers AS immeubleTiers,
        demandes.rueTiers AS rueTiers,
        demandes.justificatif AS justificatif,
        
        demandes.verificatorComment AS verificatorComment,
        demandes.validatorComment AS validatorComment,
        demandes.nom_refus AS nom_refus,
        demandes.role_refus AS role_refus,
        demandes.adminComment AS adminComment,        
        DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
        DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
        
        
        
        demandes.lieu_depart AS lieu_depart,
        demandes.lieu_arrivee AS lieu_arrivee,
        demandes.distance_trajet AS distance_trajet,
        demandes.nb_cv AS nb_cv,
        demandes.id_user AS id_user,
        demandes.id_visite AS id_visite,
        etudes.labo AS labo,
        etudes.laboEmail AS laboEmail,
        etudes.affiche_patient AS affiche_patient,
        
        etudes.cout_Kmfixe AS cout_Kmfixe,
        etudes.cout_kmVP AS cout_kmVP,
        visite.description AS description,		
        users.username AS prenomDemandeur,
        users.type_user AS type_user from demandes
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.statut ='PAID'";
        
               
                    $query= $this->db->query($requete);
                    return $query->result();
               
                    
    }
   /**
	 *  Get all demande
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllDemandePaidbyannee($annee) {
        $requete= "select demandes.id AS id,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.idEtude AS idEtude,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS numPatient,
        demandes.noCentre AS numCentre,
        demandes.nomPaiement AS nomPaiement,
        demandes.payment_lastname AS payment_lastname,
        demandes.payment_firstname AS payment_firstname,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        nature.code AS natureDepense,
        demandes.cout AS cout,
        demandes.statut AS statut,
        DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
        DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
        DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
        DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y')  AS date_reelle_p,
        
        DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
        DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
        demandes.validatorLaboComment AS commentaire_labo,
        demandes.payerComment AS commentaire_p,
        demandes.forLaboComment AS attention_labo,
        demandes.numero_cheque AS num_facture,
        DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
        demandes.nature_GESRP AS nature_GESRP,
        demandes.nature AS idNature,
        demandes.laboStatus AS laboStatus,
        demandes.adressePatient AS adressePatient,
        demandes.adresseTier AS adresseTier,
        demandes.typePaiement AS typePaiement,
        demandes.paymentMethod AS paymentMethod,
        demandes.statusRIB AS statusRIB,
        demandes.ribPaiement AS ribPaiement,
        demandes.ribUpload AS ribUpload,
        demandes.emailPaiement AS emailPaiement,
        demandes.telephonePaiement AS telephonePaiement,
        demandes.accompagnateur AS accompagnateur,
        
        demandes.adressePatient AS adressePatient,
        demandes.beneficiary_category AS beneficiary_category,
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
        demandes.adresseTier AS adresseTier,
        demandes.paysTiers AS paysTiers,
        demandes.villeTiers AS villeTiers,
        demandes.zipTiers AS zipTiers,
        
        demandes.immeubleTiers AS immeubleTiers,
        demandes.rueTiers AS rueTiers,
        demandes.justificatif AS justificatif,
        
        demandes.verificatorComment AS verificatorComment,
        demandes.validatorComment AS validatorComment,
        demandes.nom_refus AS nom_refus,
        demandes.role_refus AS role_refus,
        demandes.adminComment AS adminComment,        
        DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
        DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
        
        
        
        demandes.lieu_depart AS lieu_depart,
        demandes.lieu_arrivee AS lieu_arrivee,
        demandes.distance_trajet AS distance_trajet,
        demandes.nb_cv AS nb_cv,
        demandes.id_user AS id_user,
        demandes.id_visite AS id_visite,
        etudes.labo AS labo,
        etudes.laboEmail AS laboEmail,
        etudes.affiche_patient AS affiche_patient,
       
        etudes.cout_Kmfixe AS cout_Kmfixe,
        etudes.cout_kmVP AS cout_kmVP,
        visite.description AS description,		
        users.username AS prenomDemandeur,
        users.type_user AS type_user from demandes
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.statut='PAID' and DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%Y') =".$annee."";
        
               
                    $query= $this->db->query($requete);
                    return $query->result();
               
                    
    }
    
	/**
	 *  Get all demande
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllDemandePaidbylistEtude($email) {
        $requete= "select demandes.id AS id,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.idEtude AS idEtude,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS numPatient,
        demandes.noCentre AS numCentre,
        demandes.nomPaiement AS nomPaiement,
        demandes.beneficiary_category AS beneficiary_category,
        demandes.payment_lastname AS payment_lastname,
        demandes.payment_firstname AS payment_firstname,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        nature.code AS natureDepense,
        demandes.cout AS cout,
        demandes.statut AS statut,
        DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
        DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
        DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
        DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y')  AS date_reelle_p,
        
        DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
        DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
        demandes.validatorLaboComment AS commentaire_labo,
        demandes.payerComment AS commentaire_p,
        demandes.forLaboComment AS attention_labo,
        demandes.numero_cheque AS num_facture,
        DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
        demandes.nature_GESRP AS nature_GESRP,
        demandes.nature AS idNature,
        demandes.laboStatus AS laboStatus,
        demandes.adressePatient AS adressePatient,
        demandes.adresseTier AS adresseTier,
        demandes.typePaiement AS typePaiement,
        demandes.paymentMethod AS paymentMethod,
        demandes.statusRIB AS statusRIB,
        demandes.ribPaiement AS ribPaiement,
        demandes.ribUpload AS ribUpload,
        demandes.emailPaiement AS emailPaiement,
        demandes.telephonePaiement AS telephonePaiement,
        demandes.accompagnateur AS accompagnateur,
        
        demandes.adressePatient AS adressePatient,
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
        demandes.adresseTier AS adresseTier,
        demandes.paysTiers AS paysTiers,
        demandes.villeTiers AS villeTiers,
        demandes.zipTiers AS zipTiers,
        
        demandes.immeubleTiers AS immeubleTiers,
        demandes.rueTiers AS rueTiers,
        demandes.justificatif AS justificatif,
        
        demandes.verificatorComment AS verificatorComment,
        demandes.validatorComment AS validatorComment,
        demandes.nom_refus AS nom_refus,
        demandes.role_refus AS role_refus,
        demandes.adminComment AS adminComment,        
        DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
        DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
        
        
        
        demandes.lieu_depart AS lieu_depart,
        demandes.lieu_arrivee AS lieu_arrivee,
        demandes.distance_trajet AS distance_trajet,
        demandes.nb_cv AS nb_cv,
        demandes.id_user AS id_user,
        demandes.id_visite AS id_visite,
        etudes.labo AS labo,
        etudes.laboEmail AS laboEmail,
        etudes.affiche_patient AS affiche_patient,
        
        etudes.cout_Kmfixe AS cout_Kmfixe,
        etudes.cout_kmVP AS cout_kmVP,
        visite.description AS description,		
        users.username AS prenomDemandeur,
        users.type_user AS type_user from demandes
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.statut='PAID' and demandes.idEtude IN (select etudes.id from etudes where etudes.laboEmail like '%".$email."%')";
        
               
                    $query= $this->db->query($requete);
                    return $query->result();
               
                    
    }
	/**
	 *  Get all demande
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllDemandePaidbyanneelisteEtude($annee,$email) {
        $requete= "select demandes.id AS id,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.idEtude AS idEtude,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS numPatient,
        demandes.noCentre AS numCentre,
        demandes.nomPaiement AS nomPaiement,
        demandes.beneficiary_category AS beneficiary_category,
        demandes.payment_lastname AS payment_lastname,
        demandes.payment_firstname AS payment_firstname,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        nature.code AS natureDepense,
        demandes.cout AS cout,
        demandes.statut AS statut,
        DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%d/%m/%Y') AS creation_date,
        DATE_FORMAT(demandes.date_envoi, '%d/%m/%Y')  AS date_soumission,
        DATE_FORMAT(demandes.date_valid_labo, '%d/%m/%Y')  AS date_validation_labo,
        DATE_FORMAT(demandes.date_paiement, '%d/%m/%Y')  AS date_saisie_p,
        DATE_FORMAT(demandes.date_reelle_paiement, '%d/%m/%Y')  AS date_reelle_p,
        
        DATE_FORMAT(demandes.date_refus, '%d/%m/%Y')  AS date_dernier_refu,
        DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y')  AS date_dernier_statu,
        demandes.validatorLaboComment AS commentaire_labo,
        demandes.payerComment AS commentaire_p,
        demandes.forLaboComment AS attention_labo,
        demandes.numero_cheque AS num_facture,
        DATE_FORMAT(demandes.dateTreatment2, '%d/%m/%Y')  AS dateTreatment2,
        demandes.nature_GESRP AS nature_GESRP,
        demandes.nature AS idNature,
        demandes.laboStatus AS laboStatus,
        demandes.adressePatient AS adressePatient,
        demandes.adresseTier AS adresseTier,
        demandes.typePaiement AS typePaiement,
        demandes.paymentMethod AS paymentMethod,
        demandes.statusRIB AS statusRIB,
        demandes.ribPaiement AS ribPaiement,
        demandes.ribUpload AS ribUpload,
        demandes.emailPaiement AS emailPaiement,
        demandes.telephonePaiement AS telephonePaiement,
        demandes.accompagnateur AS accompagnateur,
        
        demandes.adressePatient AS adressePatient,
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
        demandes.adresseTier AS adresseTier,
        demandes.paysTiers AS paysTiers,
        demandes.villeTiers AS villeTiers,
        demandes.zipTiers AS zipTiers,
        
        demandes.immeubleTiers AS immeubleTiers,
        demandes.rueTiers AS rueTiers,
        demandes.justificatif AS justificatif,
        
        demandes.verificatorComment AS verificatorComment,
        demandes.validatorComment AS validatorComment,
        demandes.nom_refus AS nom_refus,
        demandes.role_refus AS role_refus,
        demandes.adminComment AS adminComment,        
        DATE_FORMAT(demandes.date_verif, '%d/%m/%Y')  AS date_verif,
        DATE_FORMAT(demandes.date_valid, '%d/%m/%Y')  AS date_valid,
        
        
        
        demandes.lieu_depart AS lieu_depart,
        demandes.lieu_arrivee AS lieu_arrivee,
        demandes.distance_trajet AS distance_trajet,
        demandes.nb_cv AS nb_cv,
        demandes.id_user AS id_user,
        demandes.id_visite AS id_visite,
        etudes.labo AS labo,
        etudes.laboEmail AS laboEmail,
        etudes.affiche_patient AS affiche_patient,
        
        etudes.cout_Kmfixe AS cout_Kmfixe,
        etudes.cout_kmVP AS cout_kmVP,
        visite.description AS description,		
        users.username AS prenomDemandeur,
        users.type_user AS type_user from demandes
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.statut='PAID' and DATE_FORMAT(STR_TO_DATE(demandes.dateReception, '%d/%m/%Y'), '%Y') =".$annee." and demandes.idEtude IN (select etudes.id from etudes where etudes.laboEmail like '%".$email."%')";
        
               
                    $query= $this->db->query($requete);
                    return $query->result();
               
                    
    }
    
	/**
	 *  Get demande by id
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getdemandeByIdobjet($id)  {
        $this->db->where("id", $id);
        $q = $this->db->get('demandes');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }

    
	/**
	 *  Get demande by email
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getdemandeByemailrib($emailPaiement,$rib4)
    {               
        $sql=" select *
               from demandes
                        where 
                        emailPaiement= '".$emailPaiement."'               
                        and ribPaiement like '%".$rib4."%'
                        and LENGTH(ribPaiement)>9
            ";
            return $this->db->query($sql)->result();             
    
    }
    
    /**
     * Mettre à jour le patient d'une demande
     * @param number $id_patient
     * @author Bruce
	 * @version 1.1.3
	 */
    public function updateDemandePatient($id_patient,$id)
    {
       $this->db->set('id_patient', $id_patient);
        $this->db->where_in('id',$id);
        
        $this->db->update($this->patientTbl);
    }
    
    
    /**
     * @param string $statut le statut de la demande à chercher
     * @return $result le montant total des demande ayant le statut et etude en parametre d'entree
     * @author Bruce
     * @version 1.1.4
     */
    public function get_totalmontant_demands_for_statut_etude($statut,$id_etude)
    {
        $query = $this->db->query("SELECT SUM(cout) as totalmontant from " . $this->patientTbl . " WHERE statut = '".$statut."' and  idEtude = '".$id_etude."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        return $result[0]["totalmontant"];
    }
    /**
     * Pour l'onglet toutes
     * @param string $statut  le statut de la demande à chercher
     * @return $result le montant total des demandes ayant le statut et etude en parametre d'entree
     * @author Bruce
     * @version 1.1.4
     */
    public function get_count_demands_for_statut_etude($statut,$id_etude)
    {
        
        $query = $this->db->query("SELECT COUNT(*) as total from " . $this->patientTbl . " WHERE statut = '".$statut."' and  idEtude = '".$id_etude."' and idDevise= '".$this->session->userdata('iddevise')."'");
        
        $result = $query->result_array();
        
        return $result[0]["total"];
    }

    /**
     * get max traitement
     * @author Bruce
     * @version 2.0.1
     *
     */ 
    public function maxDatetraitement($id) {
        $this->db->select("DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment, '%d/%m/%Y'), '%d/%m/%Y') AS maxDatetraitement");
       
        $this->db->from('demandes');
        $this->db->join('etudes','etudes.id=demandes.idEtude');
        $this->db->where('etudes.id_groupe_etude',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * get max traitement
     * @author Bruce
     * @version 2.0.1
     *
     */ 
    public function maxDatetraitement2($id) {

        $this->db->select("DATE_FORMAT(STR_TO_DATE(demandes.dateTreatment2, '%d/%m/%Y'), '%d/%m/%Y') AS maxDatetraitement2");
        $this->db->from('demandes');
        $this->db->join('etudes','etudes.id=demandes.idEtude');
        $this->db->where('etudes.id_groupe_etude',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
     * get somme montant validée
     * @author Bruce
     * @version 2.0.1
     *
     */ 
    public function sum_montantligneValidee($id) {

        $this->db->select("sum(cout) AS sum_montantligneValidee");
        $this->db->from('demandes');
        $this->db->join('etudes','etudes.id=demandes.idEtude');
        $this->db->where('etudes.id_groupe_etude',$id);
        $this->db->where('demandes.statut!=',"REJECTED");
        $this->db->where('demandes.statut!=',"PAID");
        $query = $this->db->get();
        return $query->row_object();
    }
    
    /**
     * Recuperation de donnee de la table demande
     * @param string $id
     * @author Bruce
     * @version 2.0.1.1
     */
    public function demandeById($id) {
                    
        $this->db->select('demandes.*,etudes.code as codeEtude,etudes.affiche_Patient as affiche_Patient');
        $this->db->select('demandes.id AS id');
        $this->db->select('demandes.idEtude AS idEtude');
        $this->db->select('demandes.nom AS nom');
        $this->db->select('demandes.prenom AS prenom');
        $this->db->select('demandes.visite AS visite');
        $this->db->select('demandes.numero_cheque AS numero_cheque');
        $this->db->select('demandes.numero_facture_MATPE AS numero_facture_MATPE');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
        $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment, "%d/%m/%Y")  AS dateTreatment');
        $this->db->select('DATE_FORMAT(demandes.dateTreatment2, "%d/%m/%Y")  AS dateTreatment2');
        $this->db->select('nature.code AS nature');
        $this->db->select('demandes.nature_GESRP AS nature_GESRP');
        $this->db->select('demandes.cout AS cout');
        $this->db->select('demandes.statut AS statut');
        $this->db->select('demandes.laboStatus AS laboStatus');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
        
        $this->db->select('demandes.adressePatient AS adressePatient');
	    $this->db->select('demandes.beneficiary_category AS beneficiary_category');
        $this->db->select('demandes.paysPatient AS paysPatient');
        $this->db->select('demandes.villePatient AS villePatient');
        $this->db->select('demandes.zipPatient AS zipPatient');
        $this->db->select('demandes.immeublePatient AS immeublePatient');
        $this->db->select('demandes.ruePatient AS ruePatient');
        
        $this->db->select('demandes.adresseTier AS adresseTier');
        $this->db->select('demandes.paysTiers AS paysTiers');
        $this->db->select('demandes.villeTiers AS villeTiers');
        $this->db->select('demandes.zipTiers AS zipTiers');
        $this->db->select('demandes.immeubleTiers AS immeubleTiers');
        $this->db->select('demandes.rueTiers AS rueTiers');
        
        $this->db->select('demandes.noPatient AS noPatient');
        $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.typePaiement AS typePaiement');
        $this->db->select('demandes.paymentMethod AS paymentMethod');
        $this->db->select('demandes.ribPaiement AS ribPaiement');
        $this->db->select('demandes.ribUpload AS ribUpload');
        $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
        $this->db->select('demandes.emailPaiement AS emailPaiement');
        $this->db->select('demandes.telephonePaiement AS telephonePaiement');
        $this->db->select('demandes.adressePaiement AS adressePaiement');
        $this->db->select('demandes.initialesPatient AS initialesPatient');
        $this->db->select('demandes.justificatif AS justificatif');
        
        $this->db->select('demandes.verificatorComment AS verificatorComment');
        $this->db->select('demandes.validatorComment AS validatorComment');
        $this->db->select('demandes.validatorLaboComment AS validatorLaboComment');
        $this->db->select('demandes.payerComment AS payerComment');
        $this->db->select('demandes.nom_refus AS nom_refus');
        $this->db->select('demandes.role_refus AS role_refus');
        $this->db->select('demandes.adminComment AS adminComment');
        $this->db->select('demandes.forLaboComment AS forLaboComment');
	    $this->db->select('demandes.is_duplicated AS is_duplicated');
        $this->db->select('demandes.duplicationComment AS duplicationComment');
        $this->db->select('demandes.date_reelle_paiement AS date_reelle_paiement');
        
        $this->db->select('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")  AS date_verif');
        $this->db->select('DATE_FORMAT(demandes.date_valid, "%d/%m/%Y")  AS date_valid');
        $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
        $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');
        $this->db->select('DATE_FORMAT(demandes.date_paiement, "%d/%m/%Y")  AS date_paiement');
        $this->db->select('DATE_FORMAT(demandes.date_refus, "%d/%m/%Y")  AS date_refus');
        $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
        
        $this->db->select('demandes.id_user AS id_user');
        $this->db->select('demandes.id_visite AS id_visite');
        $this->db->select('etudes.code AS codeEtude');
        $this->db->select('etudes.labo AS labo');
		$this->db->select('etudes.laboEmail AS laboEmail');
		$this->db->select('etudes.affiche_patient AS affiche_patient');
		$this->db->select('users.type_user AS type_user');
		$this->db->select('users.name AS nomDemandeur');
		$this->db->select('users.username AS prenomDemandeur');
        $this->db->select('users.type_user AS typeUser'); // @Mahery 109
        $this->db->select('users.role AS userRole'); // @Mahery 109
        $this->db->select('typedevisite.nomVisite AS nomVisite');

        $this->db->from('demandes');

        $this->db->join('users', 'users.id = demandes.id_user', 'left');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
        $this->db->where('demandes.id', $id);
    
        $query = $this->db->get();
        $result= $query->result();
        if($result){
            return $result;
        }else{
            return null;
        }
    
    }

    /* fiche 165 */
    function countAcollade($statut, $idEtude)
    {
        $this->db->from($this->patientTbl);
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');

        $this->db->where("demandes.nomPaiement <>", '');
        $this->db->where("demandes.nomPaiement <>", '?');
        $this->db->where("demandes.nomPaiement <>", 'OK');
        $this->db->where("demandes.statut", $statut);

        if (!empty($idEtude)) {
            $this->db->where("demandes.idEtude", $idEtude);
        }

        $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));

        return (int) $this->db->count_all_results();
    }

    public function isWithoutLabo($id): bool {
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
        $this->db->from('demandes');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
        $this->db->where('demandes.id', $id);
        $query = $this->db->get();
        $result= $query->result();
        return $result[0]->no_labo_validation === "1";
    }

    public function getVerificationDates(): array {
        $this->db->select('YEAR(demandes.date_verif) AS verif_date_year')
        ->select('MONTH(demandes.date_verif) AS verif_date_month')
        ->distinct()
        ->from('demandes');
        $query = $this->db->get();
        $result= $query->result();
        return $result;
    }

    /* fiche 041 */
    /**
     * Récupère le statut d'un enregistrement par son ID
     *
     * @param int $id
     * @return string|null
     */
    public function getStatut($id) {
        $this->db->select('statut');
        $this->db->from($this->patientTbl);
        $this->db->where('id', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->statut;
        }
        return null; // si aucun résultat
    }

    public function findByIds(array $ids): array {
        $query = $this->db->select('id, noCentre, noPatient, cout, beneficiary_category, payment_firstname, payment_lastname, emailPaiement, ribPaiement, nomPaiement')
            ->from('demandes')
            ->where_in('demandes.id', $ids)
            ->get();
        $result= $query->result();
        return $result;
    }

    public function getForReviews($month, $year): array {
        $this->db->select('demandes.id AS id');
        $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select('demandes.nom AS nom');
	    $this->db->select('demandes.prenom AS prenom');
	    $this->db->select('demandes.visite AS visite');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.date, "%d/%m/%Y"), "%d/%m/%Y") AS date');
	    $this->db->select('DATE_FORMAT(STR_TO_DATE(demandes.dateReception, "%d/%m/%Y"), "%d/%m/%Y") AS dateReception');
	    $this->db->select('nature.code AS nature');
	    $this->db->select('demandes.nature_GESRP AS nature_GESRP');
	    $this->db->select('demandes.cout AS cout');
	    $this->db->select('demandes.nomPaiement AS nomPaiement');
        $this->db->select('demandes.payment_lastname AS payment_lastname');
        $this->db->select('demandes.payment_firstname AS payment_firstname');
	    $this->db->select('demandes.noPatient AS noPatient');
	    $this->db->select('demandes.noCentre AS noCentre');
        $this->db->select('demandes.accompagnateur AS accompagnateur');
	    $this->db->select('demandes.initialesPatient AS initialesPatient');
	    $this->db->select('DATE_FORMAT(demandes.demand_of_review_date, "%d/%m/%Y") AS demand_of_review_date');
	    $this->db->select('DATE_FORMAT(demandes.date_envoi, "%d/%m/%Y")  AS date_envoi');
	    $this->db->select('DATE_FORMAT(demandes.date_valid_labo, "%d/%m/%Y")  AS date_valid_labo');       
	    $this->db->select('DATE_FORMAT(demandes.date_reelle_paiement, "%d/%m/%Y")  AS date_reelle_paiement');
        $this->db->select('COUNT(*) OVER (PARTITION BY demandes.id_user) AS total_per_user');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('users.name AS nomDemandeur');
	    $this->db->select('users.username AS prenomDemandeur');
        $this->db->select('users.type_user AS typeUser');
        $this->db->select('users.role AS user_role');
        $this->db->select('typedevisite.nomVisite AS nomVisite');
	    $this->db->from($this->patientTbl);
	    $this->db->join('users', 'users.id = demandes.id_user', 'left');
	    $this->db->join('etudes', 'etudes.id = demandes.idEtude', 'left');
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');
	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    $this->db->where('demandes.statut', "PAID");
	    $this->db->where('demandes.typePaiement', "TIER");
        $this->db->where('nature.code', "nature_deplacement_ambulance_go");
        $this->db->or_where('nature.code', "nature_deplacement_ambulance_return");
	    $this->db->where('MONTH(demandes.date_reelle_paiement) =', $month);
	    $this->db->where('YEAR(demandes.date_reelle_paiement) =', $year);
        $this->db->order_by('demandes.id DESC');
        
        $query = $this->db->get();
        $result = $query->result();
	    return $result;
    }

    public function getRealPaymentDates(): array {
        $this->db->select('YEAR(demandes.date_reelle_paiement) AS year')
        ->select('MONTH(demandes.date_reelle_paiement) AS month')
        ->distinct()
        ->from('demandes');
        $query = $this->db->get();
        $result= $query->result();
        return $result;
    }

    public function updateByMultipleIds(array $ids, array $data){
        $this->db->where_in('id', $ids);
        $this->db->update($this->patientTbl, $data);
    }
}
