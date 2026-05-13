<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Excel_export_statistique_model
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Excel_export_statistique_model extends CI_Model
{
    /**
     *  Construteur de la classe Excel_export_statistique_model
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        
    }
    /**
     *  Requete pour la recuperation de la statistique de traitement etude creation/verification
     *  @author Bruce
     *  @version 1.1.3
     */
    public function nbr_demande_moi_annee_typeuser($mois,$annee,$typeuser)
    {
       $this->db->select("etudes.id as id_etude, etudes.code as codeEtude");
        
        $this->db ->select("(select count(demandes.id) from demandes
                                inner join users on users.id=demandes.id_user
                                where users.type_user='".$typeuser."'
                                    and demandes.idEtude=id_etude
                                    and DATE_FORMAT(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y'),'%Y') = ".$annee."
                                    and DATE_FORMAT(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y'),'%c') = ".$mois."
                                    ) as nbrdemande",FALSE);
        
     
        $result =  $this->db->from('etudes')                   
                        ->order_by('code ASC')             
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
     *  Requete pour la recuperation de la statistique de traitement etude creation/verification
     *  @author Bruce
     *  @version 1.1.3
     */
    public function nbr_demande_moi_annee_typeuserDemandeur($mois,$annee,$typeuser)
    {
       $this->db->select("etudes.id as id_etude, etudes.code as codeEtude");
        
        $this->db ->select("(select count(demandes.id) from demandes
                                inner join users on users.id=demandes.id_user
                                where users.type_user!='".$typeuser."'
                                    and demandes.idEtude=id_etude
                                    and DATE_FORMAT(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y'),'%Y') = ".$annee."
                                    and DATE_FORMAT(STR_TO_DATE(demandes.dateReception,'%d/%m/%Y'),'%c') = ".$mois."
                                    ) as nbrdemande",FALSE);
        
     
        $result =  $this->db->from('etudes')                   
                        ->order_by('code ASC')             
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
}
