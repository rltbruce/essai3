<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement budget prestation 
 * @author Bruce
 * @version 1.1.4
 *
 */
class Budget_facture extends CI_Model
{
    /**
     *  Construteur de la classe budget prestataion
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        $this->budget_facture = 'budget_facture';
        
    }

    /**
     * Inserer un lot avance dans la base
     * @param array $data  tableau de donnee d'un lot de prestation
     * @return |boolean
     * @author Bruce
     * @version 1.1.4
     */
    public function insertBatch($data = array()) {
        
        $insert = $this->db->insert_batch($this->budget_facture, $data);
        
        return $insert;
    }
    /**
     * Suppression de donnee d'une table de la base
     * @param string $nomTable le nom de la table
     * @return |boolean
     * @author Bruce
     * @version 1.1.4
     */
    public function truncateTable($nomTable) {
        
       //$insert = $this->db->truncate($nomTable);
       $this->db->where('1','1');
       $insert = $this->db->delete($nomTable);
        
        return $insert;
        
    }
    /**
     * Recuperation de donnee de la table budget_facture
     * @param string $nom_etude le nom de l'etude
     * @author Bruce
     * @version 1.1.4
     */
   /* public function budget_factureBynomEtude($nom_etude) {
        $this->db->select('*');
        $this->db->from('budget_facture');
        $this->db->like('title', $nom_etude);
        $this->db->order_by('id');
        $query = $this->db->get();

        $result= $query->result();
        if($result)
        {
            return $result;
        }else{
            return null;
        }
    }*/
     /**
     * Recuperation de donnee de la table budget_prestation
     * @param string $nom_etude le nom de l'etude
     * @author Bruce
     * @version 1.1.4
     */
    public function budget_prestationByObjet($objet) {
        if (is_array($objet) && count($objet)>0) {
            
            $this->db->select('bf.*, bfr.montant as montant_reel_recu, bfr.justificatif');
            $this->db->from('budget_facture bf');

            // Ajout? par Mahery pour la v2.0.1
           // $this->db->join('(SELECT id_budget_prestation, montant, justificatif,
               //   ROW_NUMBER() OVER (PARTITION BY id_budget_prestation ORDER BY id DESC) as rn
               //   FROM budget_prestation_reelle_recu) bfr', 'bf.id = bfr.id_budget_prestation AND bfr.rn = 1', 'left');
               $this->db->join('budget_prestation_reelle_recu bfr', 'bfr.id_budget_prestation = bf.id AND bfr.id = (SELECT MAX(budget_prestation_reelle_recu.id) FROM budget_prestation_reelle_recu WHERE id_budget_prestation = bf.id)', 'left');
            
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
            $this->db->order_by('bf.id');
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
    
     /**
     * Recuperation total_with_vat de la table budget_prestation
     * @param string $objet de l'etude
     * @author Bruce
     * @version 2.0.1
     */
    public function sum_budget_prestationByObjet($objet,$created_at) {
        if (is_array($objet) && count($objet)>0) {
            
            $this->db->select('sum(total_with_vat) as sum_montant');
            $this->db->from('budget_facture');
            $this->db->where('Date(created_at) <=', $created_at);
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
            $this->db->order_by('id');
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
     /**
     * Recuperation total_with_vat de la table budget_prestation
     * @param string $objet de l'etude
     * @author Bruce
     * @version 2.0.1
     */
    public function sumRecu_budget_prestationByObjet($objet,$paid_on) {
        if (is_array($objet) && count($objet)>0) {
            
            $this->db->select('sum(montant_recu) as sum_montant_recu');
            $this->db->from('budget_facture');
            $this->db->where('paid_on is not null');
            $this->db->where('Date(paid_on) <=', $paid_on);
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
            $this->db->order_by('id');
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
    
    /**
     * get rows from the objet prestation
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function getprestationById($id)
    {
        $this->db->select('*');
        $this->db->from($this->budget_facture);
        $this->db->where("id",$id);
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 * Modifier prestation
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function updatePrestation($id,$data) {
        $this->db->set($data)
                            ->where('id', (int) $id)
                            ->update($this->budget_facture);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }
    
    /**
	 * Ajouter prestation
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function add($data)
    {
        $this->db->set($data)
                            ->insert($this->budget_facture);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }

    /**
     * r?cup?re le num?ro facture de la prestation
     * @param int $id id de la prestation
     * @author Mahery
     * @version 2.0.1
     */
    public function getInvoiceRefById($id) {
        $this->db->select('full_invoice_ref');
        $this->db->from($this->budget_facture);
        $this->db->where("id",$id);
        $query = $this->db->get();
        return $query->result_array();
    }

}
