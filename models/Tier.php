<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     *  Une classe de traitement des Tier
     *  @author Bruce
     *  @version 1.1.3
     */
    class Tier extends CI_Model{
    /**
     *  Construteur de la classe Tier
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->tierTbl = 'tier';
    }
    /**
	 *  Get All rows from  tier avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->tierTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key,$value);
            }
            
            
        }
        $query = $this->db->get();
        $result = $query->result_array();
        
        return $result;
    }
    /**
	 *  Get By Id from  tier avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getTierById($id)
    {
        $this->db->select('*');
        $this->db->from($this->tierTbl);
        $this->db->where('id_tier',$id);
        $query = $this->db->get();
        return $query->row_array();
    }
    /**
	 *  Get rows from the Tier of the user avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllTierByInvestigation($id)
    {
        $this->db->select('*');
        $this->db->from($this->tierTbl);
        $this->db->where('id_centreInvestigation',$id);
        $this->db->order_by('prenom, nom ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 *  Get object from the Tier of the user avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getById($id = 0) {
        $this->db->select('*');
        $this->db->from($this->tierTbl);
        $this->db->where('id_tier',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Insert from the Tier avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function insert($data = array()) {
        //insert user data to users table
        $insert = $this->db->insert($this->tierTbl, $data);
        
        //return the status
        if($insert){
            return $this->db->insert_id();
        }else{
            return false;
        }
    }
    /**
	 *  Update from the Tier avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateTier($data = array(),$nom)
    {
        $this->db->where("nom",$nom);
        $this->db->update($this->tierTbl, $data);
    }
    /**
	 *  Get Tier by Id avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getTiersById($id = 0) {
        $this->db->select('tier.*');       
        $this->db->from($this->tierTbl);
        $this->db->where('id_tier',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get Tier by user avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function getUserTier($id) {
       /* tier.firstRibupload AS ribUploadFirst,
                            tier.lastRibupload AS ribUploadLast,*/
        $this->db->select('tier.id_tier AS id_user,
                            tier.prenom AS username,
                            tier.nom AS name,
                            tier.email AS email,
                            tier.tel AS tel,
                            tier.adresse AS adresse,
                            tier.paysPaiement AS pays,
                            tier.villePaiement AS ville,
                            tier.ruePaiement AS rue,
                            tier.codepostalPaiement AS codepostal,
                            tier.ribFirst AS ribPaiementFirst,
                            tier.ribLast AS ribPaiementLast,
                            
                            tier.bicPaiementFirst AS bicPaiementFirst,
                            tier.bicPaiementLast AS bicPaiementLast,
                            tier.firstRibupload AS ribUploadFirst,
                            tier.lastRibupload AS ribUploadLast,
                            tier.name_bankPaiementFirst AS name_bankPaiementFirst,
                            tier.name_bankPaiementLast AS name_bankPaiementLast');
        //$this->db->select('etudes.*');
       // $this->db->select('devise.symbole_rib as symbole_rib,devise.symbole as symbole');
       
        $this->db->from('tier');
        //$this->db->join('etudes','etudes.id=tier.idEtude');
       // $this->db->join('devise','devise.id=etudes.idDevise');
        $this->db->where('tier.id_tier',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get Tier by mail avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function gettierByemailrib($emailPaiement,$rib4)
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
                        THEN name_bankLast
                    WHEN LENGTH(ribFirst) > 9
                        THEN name_bankFirst
                END AS name_bankFinal 
               from tier
                        where 
                        (email= '".$emailPaiement."'               
                        and ribLast like '%".$rib4."%'
                        and LENGTH(ribLast)>9)
                        or ( email= '".$emailPaiement."' and ribFirst like '%".$rib4."%'
                        and LENGTH(ribFirst)>9)
            ";
            return $this->db->query($sql)->result();             
    
    }
}