<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
     * Une classe du tableau de bord Bareme kmcoefficient
     * @author PharmaSpecific
     * @version 1.1.3
     *
     */ 
class Baremekmcoefficient_model extends CI_Model
{
    protected $table = 'baremekmcoefficient';

    /**
    * Ajouter de baremekmcoefficient
    * @author Bruce
    * @version 1.1.3
    */
    public function add($baremekmcoefficient)
    {
        $this->db->set($this->_set($baremekmcoefficient))
                            ->insert($this->table);
        if($this->db->affected_rows() === 1)
        {
            return $this->db->insert_id();
        }else{
            return null;
        }                    
    }


	/**
	 *  Modification de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function update($id, $baremekmcoefficient)
    {
        $this->db->set($this->_set($baremekmcoefficient))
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
	 *  Modification de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function _set($baremekmcoefficient)
    {
        return array(
            'km_5000'           =>      $baremekmcoefficient['km_5000'],
            'km_5000_addition'  =>      $baremekmcoefficient['km_5000_addition'],
            'km_5000_20000'     =>      $baremekmcoefficient['km_5000_20000'] ,
            'km_5000_20000_addition'  =>      $baremekmcoefficient['km_5000_20000_addition'] ,
            'km_20000'                =>      $baremekmcoefficient['km_20000'] ,
            'km_20000_addition'       =>      $baremekmcoefficient['km_20000_addition'] ,
            'annee'                   =>      $baremekmcoefficient['annee'] ,
            'id_baremekmcv'           =>      $baremekmcoefficient['id_baremekmcv']                      
        );
    }

    
	/**
	 *  Suppression de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function delete($id)
    {
        $this->db->where('id', (int) $id)->delete($this->table);
        if($this->db->affected_rows() === 1)
        {
            return true;
        }else{
            return null;
        }  
    }

	/**
	 *  Recherche de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function findAll()
    {
        $result =  $this->db->select('baremekmcoefficient.*,baremekmcv.nombre_cheveaux as nombre_cheveaux')
                        ->from($this->table)
                        ->join('baremekmcv','baremekmcv.id=baremekmcoefficient.id_baremekmcv')
                        ->order_by('annee')
                        ->order_by('id')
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
	 *  Recherche de baremekmcoefficient
     *  @param string $id : Identificateur de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function findByIdtab($id)
    {
        $result =  $this->db->select('id as id_baremekmcoefficient,description,nombre_cheveaux')
                        ->from($this->table)
                        ->where("id", $id)
                        ->order_by('id')
                        ->get()
                        ->result();
        if($result)
        {
            return $result;
        }else{
            return null;
        }                 
    }


    /**
	 *  Recherche de baremekmcoefficient par id
     *  @param string $id : Identificateur de baremekmcoefficient
	 *  @author Elia
	 *  @version 1.1.3
	 */
    public function findById($id)
    {
        $this->db->where("id", $id);
        $q = $this->db->get($this->table);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }
    /**
     * Dectecte le doublon dans l'insertion nombre dechevaux
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function checkDoublonInsertion($nombre_cheveaux,$annee){
        $result =  $this->db->select('*')
                        ->from('baremekmcoefficient')
                        ->where("id_baremekmcv",$nombre_cheveaux)
                        ->where("annee",$annee)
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
     * Dectecte le doublon pendant modification nombre dechevaux
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function checkDoublonModification($nombre_cheveaux,$annee,$id){
        $result =  $this->db->select('*')
                        ->from('baremekmcoefficient')
                        ->where("id_baremekmcv",$nombre_cheveaux)
                        ->where("annee",$annee)
                        ->where("id!=",$id)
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
     * GET bareme kilometrique par nombre dechevaux et année
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getbaremekmCoefficientBycv($id_baremekmcv,$annee){
        $result =  $this->db->select('*')
                        ->from('baremekmcoefficient')
                        ->where("id_baremekmcv",$id_baremekmcv)
                        ->where("annee",$annee)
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
     * GET bareme kilometrique par nombre dechevaux et année
     * @param array $params : le tableau de donnees composant le critere d'unicite 
     * @return array 
     * @author Bruce
     * @version 1.1.3
     */
    public function getcoutById_nb_cvAnnee($id,$annee)
    {
        $this->db->where("id_baremekmcv", $id);
        $this->db->where("annee", $annee);
        $q = $this->db->get($this->table);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return null;
    }

}
