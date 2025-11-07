<?php

/**
 * Une classe de traitement des Importation date
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */

class Importation_date_model extends CI_model {
	protected $table = 'demandes';
	
    /**
     *  Verifier de demande existe
     *  @param array $id_demande : les identitiant 
     *  @author Elia
     *  @version 1.1.3
     */
	public function verifierdemandeexiste($id_demande) {               
        $result =  $this->db->select('*')
                        ->from($this->table)
                        ->where('id',$id_demande)
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }else{
            return array();
        }                 
    }
    
    /**
     *  Modifivation de demande
     *  @param array id, $demande : les identitiant
     *  @author Elia
     *  @version 1.1.3
     */
	public function update_demande($id, $demande) {
        $this->db->set($this->_set($demande))
                            ->where('id', (int) $id)
                            ->update($this->table);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }                      
    }
    /**
     *  Set de demande
     *  @param array  $demande : les identitiant
     *  @author Elia
     *  @version 1.1.3
     */
	public function _set($demande) {
        return array(
            'date_reelle_paiement'           =>      $demande['date_reelle_paiement']                      
        );
    }
}