<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Patient
 * @author Bruce
 * @version 1.1.3
 *
 */
class Patient extends CI_Model{
    /**
     *  Construteur de la classe Patient
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->patientTbl = 'patient';
    }
    /**
	 *  Get Rows  avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
            
            $query = $this->db->get();
            $result = $query->row_array();
        }

        //return fetched data
        return $result;
    }
    /**
	 *  Get Patient by id avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getPatientById($id)
    {
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        $this->db->where('id_patient',$id);
        $query = $this->db->get();
        return $query->row_array();
    }
    /**
	 *  Get All Patient By Investigation avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllPatientByInvestigation($id)
    {
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        $this->db->where('id_centreInvestigation',$id);
        $this->db->order_by('noPatient, prenom, nom ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get By id avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->patientTbl);
        $this->db->where('id_patient',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Insert from patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->patientTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;
        }
    }
    /**
	 *  Update from patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updatePatient($data = array(),$id)
    {
        $this->db->where("id_patient",$id);
        $this->db->update($this->patientTbl, $data);
    }
    
    /**
	 *  Get user Patient from patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserPatient($id) {
       /* patient.firstRibupload AS ribUploadFirst,
        patient.lastRibupload AS ribUploadLast,*/
        $this->db->select('patient.id_patient AS id_user,
                            patient.prenom AS username,
                            patient.nom AS name,
                            patient.email AS email,
                            patient.tel AS tel,
                            patient.adresse AS adresse,
                            patient.paysPaiement AS pays,
                            patient.villePaiement AS ville,
                            patient.ruePaiement AS rue,
                            patient.codepostalPaiement AS codepostal,
                            patient.ribFirst AS ribPaiementFirst,
                            patient.ribLast AS ribPaiementLast,
                           
                            patient.bicPaiementFirst AS bicPaiementFirst,
                            patient.bicPaiementLast AS bicPaiementLast,
                            patient.firstRibupload AS ribUploadFirst,
                            patient.lastRibupload AS ribUploadLast,
                            patient.name_bankPaiementFirst AS name_bankPaiementFirst,
                            patient.name_bankPaiementLast AS name_bankPaiementLast');
        //$this->db->select('etudes.*');
        //$this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from('patient');
        //$this->db->join('etudes','etudes.id=patient.idEtude');
       // $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('patient.id_patient',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get patient By email rib from patient avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getpatientByemailrib($emailPaiement,$rib4)
    {               
        $sql=" select *, CASE 
                            WHEN LENGTH(ribLast) > 9
                                THEN ribLast
                            WHEN LENGTH(ribFirst) > 9
                                THEN ribFirst
                        END AS ribFinal, 
                        CASE 
                        WHEN LENGTH(ribLast) > 9
                            THEN bicPaiementLast
                        WHEN LENGTH(ribFirst) > 9
                            THEN bicPaiementFirst
                    END AS bicFinal, 
                    CASE 
                    WHEN LENGTH(ribLast) > 9
                        THEN name_bankPaiementLast
                    WHEN LENGTH(ribFirst) > 9
                        THEN name_bankPaiementFirst
                END AS name_bankFinal   
               from patient
                        where 
                        (email= '".$emailPaiement."'               
                        and ribLast like '%".$rib4."%'
                        and LENGTH(ribLast)>9)
                        or (email= '".$emailPaiement."' and ribFirst like '%".$rib4."%'
                        and LENGTH(ribFirst)>9)
            ";
            return $this->db->query($sql)->result();             
    
    }

}