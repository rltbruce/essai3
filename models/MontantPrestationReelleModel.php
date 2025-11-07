<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


/**
 * Classe s'occupant des requêtes à la table 'budget_prestation_reelle_recu'
 * 
 * @author Mahery
 * @version 2.0.1
 *
 */
class MontantPrestationReelleModel extends CI_Model{
    /**
     *  Construteur 
     *  @author Mahery
     *  @version 2.0.1
     */
    public function __construct() {
        $this->prestation_reelle_recuTbl = 'budget_prestation_reelle_recu';
    }

    /**
     * récupère les données du montant réel réçu à partir de l'id de la prestaion
     * 
     * @param int $id_prestation
     * @author Mahery
     * @version 2.0.1
     *
     */
    public function findById_prestation($id_prestation)
    {
        $this->db->select('*');
        $this->db->from($this->prestation_reelle_recuTbl);
        $this->db->where("id_budget_prestation",$id_prestation);
	    $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
	 *  Set avance
	 *  @author Mahery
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
        return $this->db->set($data)->insert($this->prestation_reelle_recuTbl);
    }

    /**
     * Récupère le justificatif d'un montant réelle réçu d'une prestation
     * 
     * @author Mahery
     * @version 2.0.1
     */
    public function findAttachmentByPrestationId($id) {
        $this->db->select('justificatif');
        $this->db->from($this->prestation_reelle_recuTbl);
        $this->db->where("id_budget_prestation",$id);
        
	    $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Recuperation montant réel recu de la table budget_prestation_reelle_recu
     * @param string $objet du groupe
     * @author Bruce
     * @version 2.0.1
     */
    public function sumReelleRecu_budget_prestationByObjet($objet,$paid_on) {
        if (is_array($objet) && count($objet)>0) {
            $this->db->select('sum(b_pr_r.montant) as sum_montant_reel_recu');
            $this->db->from('budget_facture b_pr');
            $this->db->join('budget_prestation_reelle_recu b_pr_r', 'b_pr.id = b_pr_r.id_budget_prestation');
            $this->db->where('b_pr_r.created_at  = (SELECT MAX(created_at) FROM budget_prestation_reelle_recu WHERE id_budget_prestation = b_pr.id)', NULL, FALSE);
            $this->db->where('b_pr.paid_on IS NOT NULL');
            $this->db->where('DATE(b_pr.paid_on)<=',$paid_on);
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
            $this->db->order_by('b_pr.id');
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