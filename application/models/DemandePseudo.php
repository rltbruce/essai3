<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des demandes
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class DemandePseudo extends CI_Model
{
    /**
     *  Construteur de la classe Demande
     *  @author Elia - Lalaina
     *  @version 1.1.3
     */
    function __construct() {
        $this->patientTbl = 'demandes';
        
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
	 *  Selectionner toutes les informations des lignes de demandes filtrees par les criteres de recherche en parametre d'entree
	 *  @param array $params : le tableau de donnée contenant les critéres de recherche
	 *  @author Elia
	 *  @version 1.1.3
	 */
	
	function getRows($params = array()){
	    $this->db->select('demandes.id AS id');
		$this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select("SUBSTRING(demandes.nom,1,2) AS nom");
	    $this->db->select("SUBSTRING(demandes.prenom,1,1) AS prenom");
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
	    $this->db->select("CASE WHEN demandes.typePaiement = 'PATIENT' THEN CONCAT(LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', -1), 2),' ',LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', 1), 1)) ELSE demandes.nomPaiement END AS nomPaiement");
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
	    
	    $this->db->select('demandes.nom_refus AS nom_refus');
	    $this->db->select('demandes.role_refus AS role_refus');
	    
	    $this->db->select('demandes.id_user AS id_user');
	    $this->db->select('demandes.id_visite AS id_visite');
	    $this->db->select('etudes.code AS codeEtude');
	    $this->db->select('etudes.labo AS labo');
	    $this->db->select('etudes.laboEmail AS laboEmail');
	    $this->db->select('etudes.affiche_patient AS affiche_patient');
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomDemandeur");
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomDemandeur");

        $this->db->select('typedevisite.nomVisite AS nomVisite');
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
	    $this->db->select("SUBSTRING(demandes.nom,1,2) AS nom");
	    $this->db->select("SUBSTRING(demandes.prenom,1,1) AS prenom");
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
	    $this->db->select("CASE WHEN demandes.typePaiement = 'PATIENT' THEN CONCAT(LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', -1), 2),' ',LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', 1), 1)) ELSE demandes.nomPaiement END AS nomPaiement");
        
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
	    //$this->db->select('etudes.montant_dispo AS montant_dispo');
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomDemandeur");	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomDemandeur");

        $this->db->select('typedevisite.nomVisite AS nomVisite');
        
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
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');        
        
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
    	        
	            $this->db->where("(etudes.code LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.nom LIKE '%".$search."%' OR demandes.prenom LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
	          
    	        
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
	    $this->db->select("SUBSTRING(demandes.nom,1,2) AS nom");
	    $this->db->select("SUBSTRING(demandes.prenom,1,1) AS prenom");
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
	    $this->db->select("CASE WHEN demandes.typePaiement = 'PATIENT' THEN CONCAT(LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', -1), 2),' ',LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', 1), 1)) ELSE demandes.nomPaiement END AS nomPaiement");
        $this->db->select('demandes.nomPaiement AS nomPaiementnonPseudo');
		$this->db->select('demandes.paysPaiement AS paysPaiement');
	    $this->db->select('demandes.emailPaiement AS emailPaiement');
	
	   $this->db->select('
		CASE 
			WHEN demandes.typePaiement = "PATIENT"
			THEN CONCAT(
				LEFT(demandes.ribPaiement, 2), 
				REPEAT("*", LENGTH(demandes.ribPaiement) - 2 - 4),
				RIGHT(demandes.ribPaiement, 4)
			)
			ELSE demandes.ribPaiement
		END AS ribPaiement
	');
	    $this->db->select('CASE WHEN demandes.typePaiement = "PATIENT" THEN REPEAT("*",LENGTH(demandes.bicPaiement)) ELSE demandes.bicPaiement END AS bicPaiement');
        
		$this->db->select('demandes.ribPaiement AS ribPaiementnonPseudo');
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
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomDemandeur");	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomDemandeur");

        $this->db->select('typedevisite.nomVisite AS nomVisite');
       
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
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

         $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');
        
	    
	    $this->db->where("demandes.nomPaiement <>",'');
	    $this->db->where("demandes.nomPaiement <>",'?');
	    $this->db->where("demandes.nomPaiement <>",'OK');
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
	    $this->db->select("SUBSTRING(demandes.nom,1,2) AS nom");
	    $this->db->select("SUBSTRING(demandes.prenom,1,1) AS prenom");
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
	    $this->db->select("CASE WHEN demandes.typePaiement = 'PATIENT' THEN CONCAT(LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', -1), 2),' ',LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', 1), 1)) ELSE demandes.nomPaiement END AS nomPaiement");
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
        $this->db->select('etudes.no_labo_validation AS no_labo_validation');
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomDemandeur");	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomDemandeur");

        $this->db->select('typedevisite.nomVisite AS nomVisite');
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
	    $this->db->join('nature', 'nature.id = demandes.nature', 'left');

	    $this->db->join('typedevisite', 'typedevisite.id = demandes.idTypeVisite', 'left');     

	    $this->db->where('demandes.idDevise', $this->session->userdata('iddevise'));
	    
	    if ($search != ""){
	        if ($statut_search != ""){
	             $this->db->where('demandes.statut', $statut_search);
	        }elseif($nature_depense != "") {
	             $this->db->where('nature.code',$nature_depense);
	        }else{
    	        /* fiche 119 */
	            $this->db->where("(etudes.code LIKE '%".$search."%' OR typedevisite.nomVisite LIKE '%".$search."%' OR demandes.id LIKE '%".$search."%' OR demandes.initialesPatient LIKE '%".$search."%' OR demandes.noPatient LIKE '%".$search."%' OR demandes.noCentre LIKE '%".$search."%' OR demandes.date LIKE '%".$search."%' OR demandes.cout LIKE '%".$search."%' OR demandes.nomPaiement LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_verif,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_envoi,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_valid_labo,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_paiement,'%d/%m/%Y') LIKE '%".$search."%' OR DATE_FORMAT(demandes.date_refus,'%d/%m/%Y') LIKE '%".$search."%' OR users.name LIKE '%".$search."%' OR users.username LIKE '%".$search."%')", NULL, FALSE);
	                	        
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
    *  Selectionner toutes les informations de toutes les lignes de demandes  filtrees par les criteres de recherche en parametre d'entree
    *  @param array $params : le tableau des donnees contenant les critères de recherche
    *  @author Bruce
    *  @version 1.1.3
    */
   function getAllRowsWithEtude($params = array(),$idEtude)
   {
       $this->db->select('demandes.id AS id');
	   $this->db->select('demandes.idEtude AS idEtude');
	    $this->db->select("SUBSTRING(demandes.nom,1,2) AS nom");
	    $this->db->select("SUBSTRING(demandes.prenom,1,1) AS prenom");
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
        $this->db->select("CASE WHEN demandes.typePaiement = 'PATIENT' THEN CONCAT(LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', -1), 2),' ',LEFT(SUBSTRING_INDEX(demandes.nomPaiement, ' ', 1), 1)) ELSE demandes.nomPaiement END AS nomPaiement");
       $this->db->select('demandes.emailPaiement AS emailPaiement');
       $this->db->select('demandes.telephonePaiement AS telephonePaiement');
       $this->db->select('demandes.adressePaiement AS adressePaiement');
		$this->db->select('demandes.beneficiary_category AS beneficiary_category');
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
      // $this->db->select('etudes.montant_dispo AS montant_dispo');
      
	   $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.name,1,2) ELSE users.name END AS nomDemandeur");
	    
        $this->db->select("CASE WHEN users.type_user = 'P' THEN SUBSTRING(users.username,1,1) ELSE users.username END AS prenomDemandeur");

     
       $this->db->select('typedevisite.nomVisite AS nomVisite');
       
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

   
}