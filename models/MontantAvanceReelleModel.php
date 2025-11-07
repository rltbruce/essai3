<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class MontantAvanceReelleModel extends CI_Model{
    /**
     *  Construteur de la classe tableau de bord
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */
    public function __construct() {
        $this->avance_reelle_recuTbl = 'budget_avance_reelle_recu';
    }
    /**
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function findById_avance($id_avance)
    {
        $this->db->select('*');
        $this->db->from($this->avance_reelle_recuTbl);
        $this->db->where("id_budget_avance",$id_avance);
	    $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
	 *  Check doublon objet AVANCE
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function checkDoublonObjetAvance($objet)
    {
        $result =  $this->db->select('*')
                        ->from($this->objet_avanceTbl)
                        ->where("objet",$objet)
                        ->get()
                        ->result();
        if ($result) {
            return $result;
        }else{
            return array();
        }
    }
    
    /**
    * Ajouter de avance
    * @author Bruce
    * @version 2.0.1
    */
    public function addObjetAvance($avance)
    {
        $this->db->set($this->_set($avance))
                            ->insert($this->objet_avanceTbl);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
    
    /**
	 *  Set avance
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function _set($avance)
    {
        return array(
            'objet'=>$avance['objet'],
            'id_groupe_etude'=>$avance['id_groupe_etude']
        );
    }
    
    /**
     * insert une nouvelle ligne dans la BDD
     * 
     * @param array $data les données à inserer
     * @author Mahery
     */
    public function new($data) {
        return $this->db->set($data)->insert($this->avance_reelle_recuTbl);
    }

    /**
     * Récupère le justificatif d'un montant réelle réçu d'une avance
     * 
     * @author Mahery
     * @version 2.0.1
     */
    public function findAttachmentByAvanceId($id) {
        $this->db->select('justificatif');
        $this->db->from($this->avance_reelle_recuTbl);
        $this->db->where("id_budget_avance",$id);
        
	    $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Recuperation montant réel recu de la table budget_avance_reelle_recu
     * @param string $objet du groupe
     * @author Mahery
     * @version 2.0.1
     */
    public function sumReelleRecu_budget_avanceByObjet($objet,$paid_on) {
        if (is_array($objet) && count($objet)>0) {
            $this->db->select('sum(b_av_r.montant) as sum_montant_reel_recu');
            $this->db->from('budget_avance b_av');
            $this->db->join('budget_avance_reelle_recu b_av_r', 'b_av.id = b_av_r.id_budget_avance');
            $this->db->where('b_av_r.created_at  = (SELECT MAX(created_at) FROM budget_avance_reelle_recu WHERE id_budget_avance = b_av.id)', NULL, FALSE);
            $this->db->where('b_av.paid_on IS NOT NULL');
            $this->db->where('DATE(b_av.paid_on)<=',$paid_on);
            if (count($objet)>1) {
                $this->db->group_start();
                foreach ($objet as $val) {
                    $this->db->or_like('title', $val);
                }
                $this->db->group_end();
            }else{
                foreach ($objet as $val) {
                    $this->db->like('title', $val);
                }
            }
            $this->db->order_by('b_av.id');
            $query = $this->db->get();

            $result= $query->result();
            if($result)
            {
                return $result;
            }else{
                return null;
            }
        }else{
            return null;
        }        
    }
}