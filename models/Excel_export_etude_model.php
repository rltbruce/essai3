<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des Excel_export_etude_model
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */
class Excel_export_etude_model extends CI_Model
{
    /**
     *  Construteur de la classe Excel_export_etude_model
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct() {
        
    }
    
	/**
	 *  Nombre de jours de remboursement valide avec paramètre
	 *  @author Bruce
	 *  @version 1.1.3
	 */
    public function nbrjrsvalide_rembourse($mois,$annee)
    {
        $sql=" 
            select etudes.code as code, 
                demandes.id as id,
                demandes.date_paiement AS date_paiement,
                demandes.date_valid_labo AS date_valid_labo,
                ABS(DATEDIFF(demandes.date_paiement, demandes.date_valid_labo)) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_paiement is not null 
                            and date_valid_labo is not null 
                            AND date_paiement !='0000-00-00 00:00:00'
                            and date_valid_labo !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_valid_labo,'%c')=".$mois."
                            and DATE_FORMAT(demandes.date_valid_labo,'%Y')=".$annee."
                            and statut='PAID'
                    group by demandes.id
                
                  ";
        return $this->db->query($sql)->result();
    }
}
