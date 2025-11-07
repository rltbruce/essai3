<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des etudes
 * @author Bruce
 * @version 1.1.3
 *
 */
class EtudeModel extends CI_Model
{
    /**
     *  Construteur de la classe Etude
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        $this->Table = 'etudes';
        
    }
    
	/**
	 *  Get all etude
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getAllEtude() {
        $requete= "select id,code from etudes";
            
        $result =$this->db->query($requete)->result();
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
	 *  Get all etude
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    function getAllEtudes()
    {
        $sql = "select * FROM etudes ORDER BY code ASC" ;
        return $this->db->query($sql)->result();
    }
	/**
	 *  Get etude by Code avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getEtudeByCodeMobile($code)
    {
        $sql = "select * FROM etudes where lower(code)=?" ;
        $result =$this->db->query($sql,array($code))->result();
        if($result)
        {
            return $result;
        }else{
            return array();
        }
    }
	/**
	 *  Get etude by devise avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getetudeByDevise($devise) {
        $requete= "select * from etudes where idDevise='".$devise."' order by code asc";      
            
        $result =$this->db->query($requete)->result();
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
	 *  Get etude by code avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function getetudeByCode($code) {
        $requete= "select * from etudes where code='".$code."' order by code asc";      
            
        $result =$this->db->query($requete)->result();
        if($result)
        {   
            return $result;
        }
        else
        {
            return array();
        }
    } 
}
