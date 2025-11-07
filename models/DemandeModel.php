<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des demandes
 * @author Bruce
 * @version 1.0
 *
 */
class DemandeModel extends CI_Model
{
    /**
     *  Construteur de la classe Demande
     *  @author EBruce
     *  @version 1.0
     */
    function __construct() {
        $this->Table = 'demandes';
        
    }
    
	/**
	 *  Récuperation des demandes par utilisateur
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getDemandeById_userDevise($id_user,$devise) {
        $requete= "
        select 
        detail.idDemande AS idDemande,
        detail.numDemande AS numDemande,
        detail.numDemande AS num_demand,
        detail.codeEtude AS codeEtude,
        detail.codeEtude AS study,
        detail.nomDemandeur AS nomDemandeur,
        detail.prenomDemandeur AS prenomDemandeur,
        detail.nomPatient AS nomPatient,
        detail.prenomPatient AS prenomPatient,
        detail.initialesPatient AS initialesPatient,
        detail.noPatient AS noPatient,
        detail.noPatient AS num_patient,
        detail.noCentre AS noCentre,
        detail.noCentre AS num_center,
        detail.nomPaiement AS nomPaiement,
        detail.date_visite AS date_visite,
        detail.date_visite AS date_visit,
        detail.dateVisite AS dateVisite,
        detail.natureDepense AS natureDepense,
        detail.cout AS cout,
        detail.statut AS statut,
        detail.creation_date AS creation_date,
        detail.date_soumission  AS date_soumission,
        detail.date_validation_labo  AS date_validation_labo,
        detail.date_saisie_p  AS date_saisie_p,
        detail.date_reelle_p  AS date_reelle_p,        
        detail.date_dernier_refu  AS date_dernier_refu,
        detail.date_dernier_statu  AS date_dernier_statu,
        detail.commentaire_labo AS commentaire_labo,
        detail.commentaire_p AS commentaire_p,
        detail.attention_labo AS attention_labo,
        detail.num_facture AS num_facture,
        detail.dateTreatment2  AS dateTreatment2,
        detail.nature_GESRP AS nature_GESRP,
        detail.idNature AS idNature,
        detail.laboStatus AS laboStatus,
        detail.adressePatient AS adressePatient,
        detail.adresseTier AS adresseTier,
        detail.typePaiement AS typePaiement,
        detail.paymentMethod AS paymentMethod,
        detail.statusRIB AS statusRIB,
        detail.ribPaiement AS ribPaiement,
        detail.ribUpload AS ribUpload,
        detail.emailPaiement AS emailPaiement,
        detail.telephonePaiement AS telephonePaiement,
        detail.accompagnateur AS accompagnateur,
        detail.flag_demande AS flag_demande,
        
        detail.adressePatient AS adressePatient,
        detail.paysPatient AS paysPatient,
        detail.villePatient AS villePatient,
        detail.zipPatient AS zipPatient,
        detail.immeublePatient AS immeublePatient,
        detail.ruePatient AS ruePatient,
        
        detail.adresseTier AS adresseTier,
        detail.paysTiers AS paysTiers,
        detail.villeTiers AS villeTiers,
        detail.zipTiers AS zipTiers,
        
        detail.immeubleTiers AS immeubleTiers,
        detail.rueTiers AS rueTiers,
        detail.justificatif AS justificatif,
        
        detail.verificatorComment AS verificatorComment,
        detail.validatorComment AS validatorComment,
        detail.nom_refus AS nom_refus,
        detail.role_refus AS role_refus,
        detail.adminComment AS adminComment,        
        detail.date_verif  AS date_verif,
        detail.date_valid  AS date_valid,
        
        
        
        detail.lieu_depart AS lieu_depart,
        detail.lieu_arrivee AS lieu_arrivee,
        detail.distance_trajet AS distance_trajet,
        detail.nb_cv AS nb_cv,
        detail.id_user AS id_user,
        detail.id_visite AS id_visite,
        detail.labo AS labo,
        detail.laboEmail AS laboEmail,
        detail.affiche_patient AS affiche_patient,
        
        detail.cout_Kmfixe AS cout_Kmfixe,
        detail.cout_kmVP AS cout_kmVP,
        detail.description AS description,		
        detail.action AS action,
        detail.tous AS tous,
        detail.type_user AS type_user 

        from
        (select 
        demandes.id AS idDemande,
        demandes.id AS numDemande,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS noPatient,
        demandes.noCentre AS noCentre,
        demandes.nomPaiement AS nomPaiement,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS date_visite,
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
        CASE WHEN demandes.role_refus='labo' THEN 0 ELSE 1 END AS flag_demande,
        
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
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
        'action' AS action,
        'tous' AS tous,
        users.type_user AS type_user 
        from demandes        
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.id_user='".$id_user."' and etudes.idDevise='".$devise."'
        
        group by demandes.id 

        UNION

        select 
        demandes.id AS idDemande,
        demandes.id AS numDemande,
        etudes.code AS codeEtude,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS noPatient,
        demandes.noCentre AS noCentre,
        demandes.nomPaiement AS nomPaiement,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS date_visite,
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
        CASE WHEN demandes.role_refus='labo' THEN 0 ELSE 1 END AS flag_demande,
        
        demandes.paysPatient AS paysPatient,
        demandes.villePatient AS villePatient,
        demandes.zipPatient AS zipPatient,
        demandes.immeublePatient AS immeublePatient,
        demandes.ruePatient AS ruePatient,
        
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
        'action' AS action,
        'tous' AS tous,
        users.type_user AS type_user 
        from demandes        
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature 
        where (demandes.id_patient IN (select id_patient from patient where patient.id_user='".$id_user."') and etudes.idDevise='".$devise."')
        or (demandes.id_patient IN (select id_tier from tier where tier.id_user='".$id_user."') and etudes.idDevise='".$devise."')
        group by demandes.id ) detail
        group by detail.idDemande order by detail.idDemande
        ";
        
            
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des demandes ci par utilisateur et etude
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getDemandeCiById_userId_etude($id_user,$id_etude) {
        $requete= "select 
        demandes.id AS idDemande,
        demandes.id AS numDemande,
        demandes.id AS num_demand,
        etudes.code AS codeEtude,
        etudes.code AS study,
        users.name AS nomDemandeur,
        users.username AS prenomDemandeur,
        demandes.nom AS nomPatient,
        demandes.prenom AS prenomPatient,
        demandes.initialesPatient AS initialesPatient,
        demandes.noPatient AS noPatient,
        demandes.noPatient AS num_patient,
        demandes.noCentre AS noCentre,
        demandes.noCentre AS num_center,
        demandes.nomPaiement AS nomPaiement,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS date_visite,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS dateVisite,
        DATE_FORMAT(STR_TO_DATE(demandes.date, '%d/%m/%Y'), '%d/%m/%Y') AS date_visit,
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
        CASE WHEN demandes.role_refus='labo' THEN 0 ELSE 1 END AS flag_demande,
        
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
        'action' AS action,
        'tous' AS tous,
        users.type_user AS type_user from demandes        
        
        left join users on users.id = demandes.id_user
        left join etudes on etudes.id = demandes.idEtude
        left join visite on visite.id = demandes.id_visite
        left join nature on nature.id = demandes.nature where demandes.idEtude='".$id_etude."' and demandes.noCentre IN (SELECT DISTINCT(cinvestigation.NoCentre) from cinvestigation where cinvestigation.idCentreInvest='".$id_user."')";
        
            
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des demandes ci par utilisateur et etude avec parametre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function findById($id)  {
        $this->db->select('demandes.*,
                            users.name as nomDemandeur,
                            users.username as prenomDemandeur,
                            users.type_user as type_userDemandeur,
                            nature.code as labelnature,
                            etudes.affiche_Patient as affiche_Patient,
                            etudes.id as id_etude,
                            etudes.code as code,
                            etudes.symboleRib as symboleRib,
                            etudes.nombreRib as nombreRib,
                            etudes.nombreBic as nombreBic,
                            etudes.nombrePhone as nombrePhone,
                            etudes.cout_kmVP as cout_kmVP')
        ->join('users','users.id=demandes.id_user')
        ->join('nature', 'nature.id = demandes.nature', 'left')
        ->join('etudes', 'etudes.id = demandes.idEtude', 'left')
        ->where("demandes.id", $id);
        $q = $this->db->get("demandes");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
	 *  Récuperation des natures de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllNature() {
        $requete= "select * from nature"; 
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des natures de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function findnatureById($id)  {
        $this->db->select('nature.*')
        ->where("nature.id", $id);
        $q = $this->db->get("nature");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
	 *  Récuperation des chevaux de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllChevaux() {
        $requete= "select * from baremekmcv"; 
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des natures de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function _set($data) {
        return array(
            'noCentre'          => $data['noCentre'],
            'typePaiement'      => $data['typePaiement'],
            'noPatient'         => $data['noPatient'],
            'nom'               => $data['nom'],
            'prenom'            => $data['prenom'],
            'nomPaiement'       => $data['nomPaiement'],
            'initialesPatient'  => $data['initialesPatient'],
            'emailPaiement'     => $data['emailPaiement'],
            'telephonePaiement' => $data['telephonePaiement'],
            'adressePaiement'   => $data['adressePaiement'],
            'paysPaiement'   => $data['paysPaiement'],
            'villePaiement'   => $data['villePaiement'],
            'codepostalPaiement'   => $data['codepostalPaiement'],
            'ruePaiement'   => $data['ruePaiement'],
            'nature'            => $data['nature'],
            'id_nb_cv'             => $data['id_nb_cv'],
            'date'              => $data['date'],
            'lieu_depart'       => $data['lieu_depart'],
            'numero_cheque'     => $data['numero_cheque'],
            'lieu_arrivee'      => $data['lieu_arrivee'],
            'cout'              => $data['cout'],
            'distance_trajet'   => $data['distance_trajet'],
            'ribPaiement'       => $data['ribPaiement'],
            'dateTreatment'     =>$data['dateTreatment'],
            'bicPaiement'       =>$data['bicPaiement'],
            'name_bankPaiement' =>$data['name_bankPaiement'],
            'justificatif' =>$data['justificatif'],
            'ribUpload' =>$data['ribUpload'] ,
            'accompagnateur' =>$data['accompagnateur'],
            'statut'            => 'NEW',
            'correction'        => '1'       
        );
    }
    /**
	 *  Modification des natures de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function updateDemandeByid($data, $id) {
        $this->db->set($this->_set($data))
                            ->where('id', (int) $id)
                            ->update("demandes");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    /**
	 *  Récuperation des natures de depense 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getNatureById($id)  {
        $this->db->select('*')
        ->where("nature.id", $id);
        $q = $this->db->get("nature");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }
    /**
	 *  Récuperation des patients 
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllpatientByuser($id_user) {
        $requete= "select * from patient where id_centreInvestigation='".$id_user."' order by noPatient ASC, prenom ASC, nom ASC"; 
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des etudes par code et devise
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getEtudeByCodeAndDevise($code,$devise) {
        $requete= "select * from etudes where code='".$code."' and idDevise='".$devise."'"; 
        $result =$this->db->query($requete)->result();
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
	 *  Récuperation des numero centre par numero et etude
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getNoCentreByNoAndEtude($noCentre,$idEtude) {
        $requete= "select * from numcentre where noCentre='".$noCentre."' and id_etudes='".$idEtude."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation des tires par id_createur
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getTiersByCreateur($id_createur) {

        $requete= "select * from tier where id_createur='".$id_createur."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation des tires par id_centreInvestigation
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getTiersByCI($id_centreInvestigation) {

        $requete= "select * from tier where id_centreInvestigation='".$id_centreInvestigation."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation des demandes par user et type de paiement Patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getLastFileRibPatientP($id_user) {

        $requete= "select demandes.*,etudes.symboleRib as symboleRib from demandes
        inner join etudes on etudes.id= demandes.idEtude
        where id_user='".$id_user."' and typePaiement='PATIENT'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation des demandes par Id_patient et type de paiement Patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getLastFileRibPatientC($id_patient) {

        $requete= "select  DISTINCT(demandes.ribPaiement) as distinct_rib, demandes.*,etudes.symboleRib as symboleRib from demandes
        inner join etudes on etudes.id= demandes.idEtude
        where id_patient='".$id_patient."' and typePaiement='PATIENT' group by ribPaiement"; 
       // where id_patient='".$id_patient."' and typePaiement='PATIENT' group by ribPaiement order by demandes.id DESC LIMIT 25 "; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation liste symbole
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getListeSymbole() {

        $requete= "select DISTINCT(etudes.symboleRib) as symboleRib from etudes"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation des demandes par Id_patient et type de paiement Tier
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getLastFileRibTier($id_patient) {

        $requete= "select demandes.*,etudes.symboleRib as symboleRib from demandes
        inner join etudes on etudes.id= demandes.idEtude
        where id_patient='".$id_patient."' and typePaiement='TIER'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation utilisateur par mail
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getUserByMail($mail) {

        $requete= "select * from users
        where email='".$mail."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation patient par mail
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getPatientByMail($mail) {

        $requete= "select * from patient
        where email='".$mail."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
	 *  Récuperation patient par mail
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function getTierByMail($mail) {

        $requete= "select * from tier
        where email='".$mail."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    
    /**
	 *  Récuperation patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setPatient($data) {
        return array(
            'id_centreInvestigation' => $data['id_centreInvestigation'],
			'id_user' => $data['id_user'],
			'noPatient' => $data['noPatient'],
			'email' => $data['email'],
			'nom' => $data['nom'],
			'prenom' => $data['prenom'],
			'justificatif' => $data['justificatif'],
			'adresse' => $data['adresse'],
			'tel' => $data['tel'],
			'idEtude' => $data['idEtude'] ,
			'paysPaiement' => $data['paysPaiement'],
			'villePaiement' => $data['villePaiement'],
			'codepostalPaiement' => $data['codepostalPaiement'],
			'ruePaiement' => $data['ruePaiement'],                                                    
			'ribFirst' => $data['ribFirst'],
			'ribLast' =>$data['ribLast'],
			'bicPaiementFirst' => $data['bicPaiementFirst'],
			'bicPaiementLast' => $data['bicPaiementLast'],
			'name_bankPaiementFirst' => $data['name_bankPaiementFirst'],
			'name_bankPaiementLast' => $data['name_bankPaiementLast'],
			'lastRibupload' => $data['lastRibupload'],
			'firstRibupload' => $data['firstRibupload'],
			'id_createur' => $data['id_createur']
            
        );
    }
    /**
	 *  Récuperation patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setPatientUpdate($data) {
        return array(
			'id_user' => $data['id_user'],
			'noPatient' => $data['noPatient'],
			'email' => $data['email'],
			'nom' => $data['nom'],
			'prenom' => $data['prenom'],
			'justificatif' => $data['justificatif'],
			'adresse' => $data['adresse'],
			'tel' => $data['tel'],
			'idEtude' => $data['idEtude'] ,
			'paysPaiement' => $data['paysPaiement'],
			'villePaiement' => $data['villePaiement'],
			'codepostalPaiement' => $data['codepostalPaiement'],
			'ruePaiement' => $data['ruePaiement'], 
			'ribLast' =>$data['ribLast'],
			'bicPaiementLast' => $data['bicPaiementLast'],
			'name_bankPaiementLast' => $data['name_bankPaiementLast'],
			'lastRibupload' => $data['lastRibupload']
        );
    }
    
    /**
	 *  Modification patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function updatePatient($data, $id) {
        $this->db->set($this->_setPatientUpdate($data))
                            ->where('id_patient', (int) $id)
                            ->update("patient");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
   /* public function updatePatient($data, $id) {
        return $this->_setPatientUpdate($data);                     
    }*/
    
    /**
	 *  Insertion dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function insertPatient($data) {
        $this->db->set($this->_setPatient($data))
                            ->insert("patient");
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
	 *  Set Tiers dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setTier($data) {
        return array(
            'id_centreInvestigation' => $data['id_centreInvestigation'],
             'id_user' => $data['id_user'],
             'email' => $data['email'],
             'nom' => $data['nom'],
             'ribFirst' =>$data['ribFirst'],
             'ribLast' =>$data['ribLast'],
             'justificatif' => $data['justificatif'],
             'adresse' =>$data['adresse'],
             'tel' => $data['tel'],
             'paysPaiement' => $data['paysPaiement'],
             'villePaiement' => $data['villePaiement'],
             'codepostalPaiement' => $data['codepostalPaiement'],
             'ruePaiement' => $data['ruePaiement'],
             'bicPaiementFirst' => $data['bicPaiementFirst'],
             'bicPaiementLast' => $data['bicPaiementLast'],
             'name_bankPaiementFirst' =>$data['name_bankPaiementFirst'],
             'name_bankPaiementLast' => $data['name_bankPaiementLast'],
             'lastRibupload' => $data['lastRibupload'],
             'firstRibupload' => $data['firstRibupload'],
             'id_createur' => $data['id_createur'],
             'idEtude' => $data['idEtude']     
        );
    }
    
    /**
	 *  Modification Tiers dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setTierUpdate($data) {
        return array(
            'id_user' => $data['id_user'],
            'email' => $data['email'],
            'nom' => $data['nom'],
            'ribLast' =>$data['ribLast'],
            'justificatif' => $data['justificatif'],
            'adresse' =>$data['adresse'],
            'tel' => $data['tel'],
            'paysPaiement' => $data['paysPaiement'],
            'villePaiement' => $data['villePaiement'],
            'codepostalPaiement' => $data['codepostalPaiement'],
            'ruePaiement' => $data['ruePaiement'],
            'bicPaiementLast' => $data['bicPaiementLast'],
            'name_bankPaiementLast' => $data['name_bankPaiementLast'],
            'lastRibupload' => $data['lastRibupload'],
            'idEtude' => $data['idEtude']     
        );
    }
    /**
	 *  Modification Tiers dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function updateTier($data, $id) {
        $this->db->set($this->_setTierUpdate($data))
                            ->where('id_tier', (int) $id)
                            ->update("tier");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    
    /**
	 *  Insertion Tiers dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function insertTier($data) {
        $this->db->set($this->_setTier($data))
                            ->insert("tier");
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }
    /**
	 *  Modification Tiers dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setUserUpdate($data) {
        return array(
			'ribPaiementLast' =>$data['ribPaiementLast'],
			'adresse' => $data['adresse'],
			'tel' => $data['tel'],
			'pays' => $data['pays'],
			'ville' => $data['ville'],
			'codepostal' => $data['codepostal'],
			'rue' => $data['rue'],							
			'bicPaiementLast' => $data['bicPaiementLast'],
			'name_bankPaiementLast' => $data['name_bankPaiementLast'],
			'ribUploadLast' =>$data['ribUploadLast']     
        );
    }
    /**
	 *  Modification user dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function updateUser($data, $id) {
        $this->db->set($this->_setUserUpdate($data))
                            ->where('id', (int) $id)
                            ->update("users");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }

    /**
	 *  Insertion demande dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setInsertDemande($data) {
        return array(
            'noCentre'          => $data['noCentre'],
            'typePaiement'      => $data['typePaiement'],
            'noPatient'         => $data['noPatient'],
            'nom'               => $data['nom'],
            'prenom'            => $data['prenom'],
            'nomPaiement'       => $data['nomPaiement'],
            'initialesPatient'  => $data['initialesPatient'],
            'emailPaiement'     => $data['emailPaiement'],
            'telephonePaiement' => $data['telephonePaiement'],
            'adressePaiement'   => $data['adressePaiement'],
            'paysPaiement'   => $data['paysPaiement'],
            'villePaiement'   => $data['villePaiement'],
            'codepostalPaiement'   => $data['codepostalPaiement'],
            'ruePaiement'   => $data['ruePaiement'],
            'nature'            => $data['nature'],
            'id_nb_cv'             => $data['id_nb_cv'],
            'date'              => $data['date'],
            'lieu_depart'       => $data['lieu_depart'],
            'numero_cheque'     => $data['numero_cheque'],
            'lieu_arrivee'      => $data['lieu_arrivee'],
            'cout'              => $data['cout'],
            'distance_trajet'   => $data['distance_trajet'],
            'ribPaiement'       => $data['ribPaiement'],
            'dateTreatment'     =>$data['dateTreatment'],
            'dateReception'     =>$data['dateReception'],
            'bicPaiement'       =>$data['bicPaiement'],
            'name_bankPaiement' =>$data['name_bankPaiement'],
            'justificatif' =>$data['justificatif'],
            'ribUpload' =>$data['ribUpload'] ,
            'accompagnateur' =>$data['accompagnateur'],
            'id_patient' =>$data['id_patient'],
            'statusRib' =>$data['statusRib'],
            'statut'            => 'NEW',
            'idEtude' =>$data['idEtude'],
            'id_user' =>$data['id_user'] ,
            'idDevise' =>$data['idDevise'] ,
            'nb_cv'=>$data['nb_cv'],
            'carte_grise'=>$data['carte_grise'],
            'chequeNumber'=>$data['chequeNumber'],
            'paymentMethod'=>$data['paymentMethod'] ,
            'ibanPaiement'=>$data['ibanPaiement'] ,
            "verificatorComment"=>$data['verificatorComment'],
            "validatorComment"=>$data['validatorComment'],
            "validatorLaboComment"=>$data['validatorLaboComment'],
            "verificatorLaboComment"=>$data['verificatorLaboComment'],
            "payerComment"=>$data['payerComment'] ,
            "laboStatus"=>$data['laboStatus'],
            "ruePatient"=>$data['ruePatient'] ,
            "immeublePatient"=>$data['immeublePatient'],
            "zipPatient"=>$data['zipPatient'],
            "villePatient"=>$data['villePatient'],
            "paysPatient"=>$data['paysPatient'],
            "rueTiers"=>$data['rueTiers'],
            "immeubleTiers"=>$data['immeubleTiers'],
            "zipTiers"=>$data['zipTiers'],
            "villeTiers"=>$data['villeTiers'],
            "paysTiers"=>$data['paysTiers'],
            "id_visite"=>$data['id_visite']  
        );
    }
    /**
	 *  Insertion demande dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function insertDemande($data) {
        $this->db->set($this->_setInsertDemande($data))
                            ->insert("demandes");
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }
        return NULL;                     
    }
    /**
	 *  Modification demande dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function updatePatientDemande($id, $id_patient) {
        $this->db->set("id_patient",(int) $id_patient)
                            ->where('id', (int) $id)
                            ->update("demandes");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    /**
	 *  Insertion demande dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setUserLastDemande($data) {
        return array(
            'ribPaiementLast' =>$data['ribPaiementLast'],							
			'bicPaiementLast' => $data['bicPaiementLast'],
			'name_bankPaiementLast' => $data['name_bankPaiementLast'],
			'ribUploadLast' =>$data['ribUploadLast']    
        );
    }
    public function updateUserLastDemande($data, $id) {
        $this->db->set($this->_setUserLastDemande($data))
                            ->where('id', (int) $id)
                            ->update("users");
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    /**
	 *  Récuperation des rib par Id_patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function checkFirstRibPatient($id_patient) {

        $requete= "select * from patient
        where id_patient='".$id_patient."'"; 
        $result =$this->db->query($requete)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    /**
     * Dectecte le doublon de demande selon les donn?e de cl? unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertion($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("nature",$data['nature'])
            ->where("date",$data['date'])
            ->where("cout",$data['cout'])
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
     * Dectecte le doublon de demande selon les donn?e de cl? unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertionida205($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("nature",$data['nature'])
            ->where("date",$data['date'])
            ->where("cout",$data['cout'])
            ->where("accompagnateur",$data['accompagnateur'])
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertionAller($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("nature in (1,3,13,15,18,25,26,27,28,29)")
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertionRetour($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("nature in (2,4,14,16,19,25,26,27,28,29)")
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonInsertionAllerRetour($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("nature in (1,2,3,4,13,14,15,16,18,19,25,26,27,28,29)")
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

    //****** */
    
    /**
     * Dectecte le doublon de demande selon les donn?e de cl? unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonModification($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("nature",$data['nature'])
            ->where("date",$data['date'])
            ->where("cout",$data['cout'])
            ->where("id!=",$data['id'])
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
     * Dectecte le doublon de demande selon les donn?e de cl? unique en parametre d'entree
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonModificationida205($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("nature",$data['nature'])
            ->where("date",$data['date'])
            ->where("cout",$data['cout'])
            ->where("accompagnateur",$data['accompagnateur'])
            ->where("id!=",$data['id'])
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonModificationAller($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("id!=",$data['id'])
            ->where("nature in (1,3,13,15,18,25,26,27,28,29)")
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonModificationRetour($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("id!=",$data['id'])
            ->where("nature in (2,4,14,16,19,25,26,27,28,29)")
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
     * Dectecte le doublon de demande selon les donnée de clé unique en parametre d'entree
     * @param array $data : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getDoublonModificationAllerRetour($data){
                   
        $result =  $this->db->select('*')
            ->from('demandes')
            ->where("idEtude",$data['idEtude'])
            ->where("noCentre",$data['noCentre'])
            ->where("noPatient",$data['noPatient'])
            ->where("date",$data['date'])
            ->where("id!=",$data['id'])
            ->where("nature in (1,2,3,4,13,14,15,16,18,19,25,26,27,28,29)")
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
	 *  Récuperation des numero centre par numero et etude
	 *  @author Bruce
	 *  @version 1.1.4
	 */
    public function checkNumCentreByEtudeAndId($noCentre,$idEtude,$id) {
        $requete= "select * from cinvestigation where NoCentre=? and IdEtude=? and idCentreInvest=?"; 
        $result =$this->db->query($requete,array($noCentre,$idEtude,$id))->result();
        if($result){
            return $result;
        }else{
            return array();
        }
    }

    /**
	 *  Insertion dans la table patient
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function insertNumcentreAndEtudeUser($noCentre,$idEtude,$id) {
        $this->db->set($this->_setNucentreAndEtudeUser($noCentre,$idEtude,$id))
                            ->insert("cinvestigation");
        if($this->db->affected_rows() === 1) {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
     /**
	 *  Récuperation cinvestigation
	 *  @author Bruce
	 *  @version 1.0
	 */
    public function _setNucentreAndEtudeUser($noCentre,$idEtude,$id) {
        return array(
            'idCentreInvest' => $id,
			'NoCentre' => $noCentre,
			'IdEtude' => $idEtude
        );
    }
}
