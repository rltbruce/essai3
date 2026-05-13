<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     *  Une classe de traitement des StatV
     *  @author Bruce
     *  @version 1.1.3
     */
class StatV extends CI_Model{
    /**
     *  Construteur de la classe StatV
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->stat_verificateur = 'stat_verificateur';
    }
    /**
	 *  Insert from  stat_verificateur avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function insertStatV($data){
        $this->db->insert($this->stat_verificateur, $data);
        return $this->db->insert_id();
    }
    /**
	 *  Update from  stat_verificateur avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    public function updateStatV($iD, $nb_demande, $nb_corrige)
    {
        //$datast = $post_array;
        //$this->db->set('id_patient', $id_patient);
        $this->db->set('nb_demande', $nb_demande);
        $this->db->set('nb_corrige', $nb_corrige);
        //$this->db->set('mois', $mois);
        //$this->db->set('annee', $annee);
        $this->db->where('id', $iD);
        $this->db->update($this->stat_verificateur);
    }
    /**
	 *  Get By Id from  stat_verificateur avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getById($id = 0){
        $this->db->select('stat_verificateur.id_verificateur AS id_verificateur');
        $this->db->select('stat_verificateur.mois AS mois');
        $this->db->select('stat_verificateur.annee AS annee');
        $this->db->from($this->stat_verificateur);
        $this->db->where('stat_verificateur.id',$id);
        $query = $this->db->get();
        return $query->row_object();
    }
    /**
	 *  Get All rows from  stat_verificateur
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getAllRows()
    {
        $this->db->select('stat_verificateur.id_verificateur AS id_verificateur');
        $this->db->select('stat_verificateur.mois AS mois');
        $this->db->select('stat_verificateur.annee AS annee');
        $this->db->select('stat_verificateur.nb_demande AS nb_demande');
        $this->db->select('stat_verificateur.nb_corrige AS nb_corrige');
        $this->db->from($this->stat_verificateur);
        // $this->db->order_by("STR_TO_DATE(`demandes`.`dateTreatment`, '%d/%m/%Y') desc, demandes.dateTreatment2 DESC", "");
        $query = $this->db->get();
        return $query->result();
    }
    /**
	 *  Get All rows from  stat_verificateur avec parametre
     *  @author Bruce
     *  @version 1.1.3
	 */
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->stat_verificateur);
        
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
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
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
     * Récupère les statistiques de vérification 100%
     * @param int $month : le mois. Par defaut le mois courant
     * @param int $year : l'année. Par defaut l'année courante
     */
    public function fetch(?int $month = null, ?int $year = null): array {
        /* fiche 041 */
        /* $this->db->select('
            users.name as lastname, 
            users.username as firstname, 
            etudes.code as study_code, 
            COUNT(demandes.id) as demands_count, 
            SUM(demandes.is_duplicated) as duplicated_count,
            SUM(demandes.is_duplicated_by_admin) as duplicated_by_admin_count, 
            DATE_FORMAT(demandes.date_verif, "%d/%m/%Y") as verification_date,
            GROUP_CONCAT(' . $this->stat_verificateur . '.champs_modifies SEPARATOR ", ") as champs_modifies')
            ->from($this->stat_verificateur)
            ->join('users', 'users.id = ' . $this->stat_verificateur . '.id_verificateur')
            ->join('demandes', 'demandes.stat_verificateur_id = ' . $this->stat_verificateur . '.id')
            ->join('etudes', 'etudes.id = demandes.idEtude')
            ->where('MONTH(demandes.date_verif) =', $month ?? date('n'))
            ->where('YEAR(demandes.date_verif) =', $year ?? date('Y'))
            ->where('demandes.statut', 'CHECKED')
            ->or_where('demandes.statut', 'REJECTED')
            ->group_by('users.id, DATE_FORMAT(demandes.date_verif, "%d/%m/%Y"), demandes.idEtude')
            ->order_by('demandes.date_verif', 'DESC'); */
            
        $month = $month ?? (int) date('n');
        $year  = $year  ?? (int) date('Y');

        $subquery1 = "
            (
                SELECT COUNT(*)
                FROM demandes d2
                WHERE d2.statut = 'NEW'
                AND MONTH(STR_TO_DATE(d2.dateReception, '%d/%m/%Y')) = {$month}
                AND YEAR(STR_TO_DATE(d2.dateReception, '%d/%m/%Y')) = {$year}
                AND d2.idEtude = demandes.idEtude
            ) AS new_count
        ";
        $subquery2 = "
            (
                SELECT COUNT(*)
                FROM demandes d2
                WHERE d2.statut = 'EN_ATTENT_VERIF'
                AND MONTH(STR_TO_DATE(d2.dateReception, '%d/%m/%Y')) = {$month}
                AND YEAR(STR_TO_DATE(d2.dateReception, '%d/%m/%Y')) = {$year}
                AND d2.idEtude = demandes.idEtude
            ) AS attenteverif_count
        ";

        $this->db->select("
            users.name as lastname, 
            users.username as firstname, 
            etudes.code as study_code, 
            COUNT(demandes.id) as demands_count, 
            SUM(demandes.is_duplicated) as duplicated_count,
            SUM(demandes.is_duplicated_by_admin) as duplicated_by_admin_count,
            {$subquery1},
            {$subquery2},
            DATE_FORMAT(demandes.date_verif, '%d/%m/%Y') as verification_date,
            GROUP_CONCAT(stat_verificateur.champs_modifies SEPARATOR ', ') as champs_modifies
        ", false);

        $this->db->from('stat_verificateur')
            ->join('users', 'users.id = stat_verificateur.id_verificateur')
            ->join('demandes', 'demandes.stat_verificateur_id = stat_verificateur.id')
            ->join('etudes', 'etudes.id = demandes.idEtude')
            ->where('MONTH(demandes.date_verif)', $month)
            ->where('YEAR(demandes.date_verif)', $year)
            ->where_in('demandes.statut', ['CHECKED', 'REJECTED']);

        $this->db->group_by('users.id');
        $this->db->group_by('DATE_FORMAT(demandes.date_verif, "%d/%m/%Y")', false);
        $this->db->group_by('demandes.idEtude');

        $this->db->order_by('demandes.date_verif', 'DESC');
        
        return $this->db->get()->result();
    }
    public function fetchValidationLabo(int $month, int $year): array
    {
        $this->db->select("
            etudes.code AS study_code,
            COUNT(CASE WHEN DATEDIFF(CURRENT_DATE, demandes.date_valid_labo) <= 14 THEN 1 END) AS nb_demande_14j,
            COUNT(CASE WHEN DATEDIFF(CURRENT_DATE, demandes.date_valid_labo) > 14 THEN 1 END) AS nb_demande_plus_14j
        ");
        $this->db->from('demandes');
        $this->db->join('etudes', 'etudes.id = demandes.idEtude');
        $this->db->where('MONTH(demandes.date_valid_labo)', $month);
        $this->db->where('YEAR(demandes.date_valid_labo)', $year);
        $this->db->where('demandes.statut', 'VALIDATED_LABO'); // Statut correspondant aux demandes validées par le labo

        $this->db->group_by('etudes.code');
        $this->db->order_by('etudes.code');

        return $this->db->get()->result();
    }
}

