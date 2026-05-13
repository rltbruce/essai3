<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Historique_etude
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class HistoriqueAmendementModel extends CI_Model{
    /**
     *  Construteur de la classe Historique_amendement
     *  @author Bruce
     *  @version 1.1.3
     */
    public function __construct() {
        $this->historique = 'historique_amendement';
    }
	/**
	 *  Insert from historique_etude avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function add($historique_amendement) {
        $this->db->set($this->_set($historique_amendement))
                            ->set('date_creation', 'NOW()', false)
                            ->insert($this->historique);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }
    }
	/**
	 *  Set from historique_etude avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function _set($historique) {
        return array(
            'id_user'      => $historique['id_user'],
            'id_amendement'      => $historique['id_amendement'],
            'ip'           => $historique['ip'],
            'description'  => $historique['description'],
            'action'  => $historique['action']
        );
    }
	/**
	 *  Get By Id Etude from historique_etude avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getById($id) {
        $result =  $this->db->select("historique_amendement.*,CONCAT(users.name,' ',users.username) as nom_user")
                        ->from($this->historique)
                        ->join('users','users.id=historique_amendement.id_user')
                        ->where("id_amendement", $id)
                        ->order_by("historique_amendement.id")
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }else{
            return null;
        }
    }
}

