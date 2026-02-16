<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement budget 
 * @author Bruce
 * @version 1.1.4
 *
 */
class Budget_avance extends CI_Model
{
    /**
     *  Construteur de la classe budget
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct() {
        $this->budget_avance = 'budget_avance';
        
    }

    /**
     * Inserer un lot avance dans la base
     * @param array $data  tableau de donnee d'un lot de l'avance de fond
     * @return |boolean
     * @author Bruce
     * @version 1.1.4
     */
    public function insertBatch($data = array()) {
        //insert user data to budget_avance table
        
        $insert = $this->db->insert_batch($this->budget_avance, $data);
        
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
     * Recuperation de donnee de la table budget_avance
     * @param string $nom_etude le nom de l'etude
     * @author Bruce
     * @version 1.1.4
     */
    public function budget_avanceByObjet($objet) {
        if (is_array($objet) && count($objet)>0) {
            
            $this->db->select('ba.*, bar.montant as montant_reel_recu, bar.justificatif');
            $this->db->from('budget_avance ba');

            // Ajouté par Mahery pour la v2.0.1
            //$this->db->join('(SELECT id_budget_avance, montant, justificatif,
              //    ROW_NUMBER() OVER (PARTITION BY id_budget_avance ORDER BY id DESC) as rn 
             //     FROM budget_avance_reelle_recu) bar', 'ba.id = bar.id_budget_avance AND bar.rn = 1', 'left');
             $this->db->join('budget_avance_reelle_recu bar', 'bar.id_budget_avance = ba.id AND bar.id = (SELECT MAX(budget_avance_reelle_recu.id) FROM budget_avance_reelle_recu WHERE id_budget_avance = ba.id)', 'left');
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
            $this->db->order_by('ba.id');
        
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
     * Recuperation de donnee sur la survaillance d'appel de fond et budget
     * @author Bruce
     * @version 1.1.4
     */
    public function surveillance() {
        $req="select * from surveillances";
        $rep= $this->db->query($req)->result();
        return $rep;
    }

    
    /**
     * Recuperation total_with_vat de la table budget_avance
     * @param string $objet du groupe
     * @author Bruce
     * @version 2.0.1
     */
    public function sum_budget_avanceByObjet($objet,$created_at) {
        if (is_array($objet) && count($objet)>0) {
            $this->db->select('sum(total_with_vat) as sum_montant');
            $this->db->from('budget_avance');
            $this->db->where('DATE(created_at)<=', $created_at);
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
     * Recuperation montant_recu de la table budget_avance
     * @param string $objet du groupe
     * @author Bruce
     * @version 2.0.1
     */
    public function sumRecu_budget_avanceByObjet($objet,$paid_on) {
        if (is_array($objet) && count($objet)>0) {
            $this->db->select('sum(montant_recu) as sum_montant_recu');
            $this->db->from('budget_avance');
            $this->db->where('paid_on is not null');
            $this->db->where('Date(paid_on)<=', $paid_on);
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
     * Recuperation de donnee de la table budget_avance
     * @param string $nom_etude le nom de l'etude
     * @author Bruce
     * @version 1.1.4
     */
    public function maxupdatedDate_budget_avanceByObjet($objet,$updated_at) {
        if (is_array($objet) && count($objet)>0) {
            
            $this->db->select('max(updated_at) as max_updated_at');
            $this->db->from('budget_avance');
            $this->db->where("DATE_FORMAT(updated_at, '%Y-%m-%d')<=", $updated_at);
            //if (is_array($objet)) {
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
            //}
            //$this->db->order_by('id');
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
     * Recuperation de donnee de la table budget_avance
     * @param string $nom_etude le nom de l'etude
     * @author Bruce
     * @version 1.1.4
     */
    public function minNbrRetard_budget_avanceByObjet($objet,$paid_on) {
        if (is_array($objet) && count($objet)>0) {
            $this->db->select('min(created_at) as min_nbr_retard,id as id_nbr_retard');
            $this->db->from('budget_avance');
            $this->db->group_start();
            $this->db->where("DATE_FORMAT(created_at, '%Y-%m-%d') <=",$paid_on);
            $this->db->where('budget_avance.paid_on is null');
            $this->db->or_where("DATE_FORMAT(paid_on, '%Y-%m-%d') >",$paid_on);
            $this->db->group_end();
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
            //}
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
     * get rows from the objet avanceavec
     * @author Bruce
     * @version 1.1.4C
     *
     */
    
    public function getavanceById($id)
    {
        $this->db->select('*');
        $this->db->from($this->budget_avance);
        $this->db->where("id",$id);
        $query = $this->db->get();
        return $query->result_array();
    }
    /**
	 * Modifier avance
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function updateAvance($id,$data) {
        $this->db->set($data)
                            ->where('id', (int) $id)
                            ->update($this->budget_avance);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }
    }
    
    /**
	 * Ajouter avance
	 *  @author Bruce
	 *  @version 2.0.1
	 */
    public function add($data)
    {
        $this->db->set($data)
                            ->insert($this->budget_avance);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }

    /**
     * récupère le numéro facture de l'avance
     * @param int $id id de l'avance
     * @author Mahery
     * @version 2.0.1
     */
    public function getInvoiceRefById($id) {
        $this->db->select('full_invoice_ref');
        $this->db->from($this->budget_avance);
        $this->db->where("id",$id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getIdByColumn($column, $value) {
        $this->db->select('id');
        $this->db->from($this->budget_avance);
        $this->db->where($column, $value);
        $query = $this->db->get();
        return $query->row()->id ?? null;
    }
}
