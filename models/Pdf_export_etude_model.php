<?php use phpDocumentor\Reflection\Types\String_;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
    /**
     *  Une classe de traitement des Pdf_export_etude_model
     *  @author Bruce
     *  @version 1.1.3
     */
class Pdf_export_etude_model extends CI_Model
{
    /**
     *  Construteur de la classe Pdf_export_etude_model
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
    public function moyenneTraitementEtudeVerificationpdf()
    {
        $sql=" 
            SELECT detail.nomEtude AS nomEtude,AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_verif AS date_verif,
                STR_TO_DATE(demandes.dateReception,'%d/%m/%Y') AS dateReception,
                DATEDIFF(demandes.date_verif, STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_verif is not null 
                            and dateReception is not null 
                            AND date_verif !='0000-00-00 00:00:00'
                            and dateReception !='0000-00-00 00:00:00'
                            and DATE_FORMAT(demandes.date_verif,'%Y')<='2021' 
                    group by demandes.id) AS detail
            GROUP BY detail.idEtude
                  ";
        return $this->db->query($sql)->result();
    }

    
    /**
     *  Requete pour la recuperation de la statistique de traitement etude creation/verification total
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeVerificationTotalpdf()
    {
        $sql=" 
            SELECT AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_verif AS date_verif,
                STR_TO_DATE(demandes.dateReception,'%d/%m/%Y') AS dateReception,
                DATEDIFF(demandes.date_verif, STR_TO_DATE(demandes.dateReception,'%d/%m/%Y')) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_verif is not null 
                            and dateReception is not null 
                            AND date_verif !='0000-00-00 00:00:00'
                            and dateReception !='0000-00-00 00:00:00'
                            and DATE_FORMAT(demandes.date_verif,'%Y')<='2021' 
                    group by demandes.id) AS detail
                  ";
        return $this->db->query($sql)->row();
    }

    /**
     *  Requete pour la recuperation de la statistique de traitement etude verification/validationn
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeValidationpdf()
    {
        $sql=" 
            SELECT detail.nomEtude AS nomEtude,AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_verif AS date_verif,
                demandes.date_valid AS date_valid,
                DATEDIFF(demandes.date_valid, demandes.date_verif) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_verif is not null 
                            and date_valid is not null 
                            AND date_verif !='0000-00-00 00:00:00'
                            and date_valid !='0000-00-00 00:00:00'
                            and DATE_FORMAT(demandes.date_valid,'%Y')<='2021' 
                    group by demandes.id) AS detail
                GROUP BY detail.idEtude
                  ";
        return $this->db->query($sql)->result();
    }
    
    /**
     *  Requete pour la recuperation de la statistique de traitement etude verification/validationn Total
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeValidationTotalpdf()
    {
        $sql=" 
            SELECT AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_verif AS date_verif,
                demandes.date_valid AS date_valid,
                DATEDIFF(demandes.date_valid, demandes.date_verif) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_verif is not null 
                            and date_valid is not null 
                            AND date_verif !='0000-00-00 00:00:00'
                            and date_valid !='0000-00-00 00:00:00'
                            and DATE_FORMAT(demandes.date_valid,'%Y')<='2021' 
                    group by demandes.id) AS detail
                  ";
        return $this->db->query($sql)->row();
    }
    /**
     *  Requete pour la recuperation de la statistique de traitement etude validation/envoie au labo
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeEnvoiepdf()
    {
        $sql=" 
            SELECT detail.nomEtude AS nomEtude,AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_envoi AS date_envoi,
                demandes.date_valid AS date_valid,
                DATEDIFF(demandes.date_envoi, demandes.date_valid) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_envoi is not null 
                            and date_valid is not null 
                            AND date_envoi !='0000-00-00 00:00:00'
                            and date_valid !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_envoi,'%Y')<='2021'
                    group by demandes.id) AS detail
                GROUP BY detail.idEtude
                  ";
        return $this->db->query($sql)->result();
    }
    /**
     *  Requete pour la recuperation de la statistique de traitement etude validation/envoie au labo Total
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeEnvoieTotalpdf()
    {
        $sql=" 
            SELECT AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_envoi AS date_envoi,
                demandes.date_valid AS date_valid,
                DATEDIFF(demandes.date_envoi, demandes.date_valid) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_envoi is not null 
                            and date_valid is not null 
                            AND date_envoi !='0000-00-00 00:00:00'
                            and date_valid !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_envoi,'%Y')<='2021'
                    group by demandes.id) AS detail
                  ";
        return $this->db->query($sql)->row();
    }
    /**
     *  Requete pour la recuperation de la statistique de traitement etude envoie au labo/validation labo
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeValidationLabopdf()
    {
        $sql=" 
            SELECT detail.nomEtude AS nomEtude,AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_envoi AS date_envoi,
                demandes.date_valid_labo AS date_valid_labo,
                DATEDIFF(demandes.date_valid_labo, demandes.date_envoi) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_envoi is not null 
                            and date_valid_labo is not null 
                            AND date_envoi !='0000-00-00 00:00:00'
                            and date_valid_labo !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_valid_labo,'%Y')<='2021'
                    group by demandes.id) AS detail
                GROUP BY detail.idEtude
                  ";
        return $this->db->query($sql)->result();
    }
    
    /**
     *  Requete pour la recuperation de la statistique de traitement etude envoie au labo/validation labo Total
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeValidationLaboTotalpdf()
    {
        $sql=" 
            SELECT AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_envoi AS date_envoi,
                demandes.date_valid_labo AS date_valid_labo,
                DATEDIFF(demandes.date_valid_labo, demandes.date_envoi) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_envoi is not null 
                            and date_valid_labo is not null 
                            AND date_envoi !='0000-00-00 00:00:00'
                            and date_valid_labo !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_valid_labo,'%Y')<='2021'
                    group by demandes.id) AS detail
                  ";
        return $this->db->query($sql)->row();
    }
     
    /**
     *  Requete pour la recuperation de la statistique de traitement etude validation labo/remboursée
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeRemboursepdf()
    {
        $sql=" 
            SELECT detail.nomEtude AS nomEtude,AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_paiement AS date_paiement,
                demandes.date_valid_labo AS date_valid_labo,
                DATEDIFF(demandes.date_paiement, demandes.date_valid_labo) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_paiement is not null 
                            and date_valid_labo is not null 
                            AND date_paiement !='0000-00-00 00:00:00'
                            and date_valid_labo !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_paiement,'%Y')<='2021'
                    group by demandes.id) AS detail
                GROUP BY detail.idEtude
                  ";
        return $this->db->query($sql)->result();
    }
    /**
     *  Requete pour la recuperation de la statistique de traitement etude validation labo/remboursée Total
     *  @author Bruce
     *  @version 1.1.3
     */
    public function moyenneTraitementEtudeRembourseTotalpdf()
    {
        $sql=" 
            SELECT AVG(detail.DateD) AS moyenn
            FROM (select etudes.nomEtude as nomEtude,
                        etudes.id as idEtude, 
                demandes.id as id,
                demandes.date_paiement AS date_paiement,
                demandes.date_valid_labo AS date_valid_labo,
                DATEDIFF(demandes.date_paiement, demandes.date_valid_labo) AS DateD
            
                from demandes
                    inner join etudes on etudes.id=demandes.idEtude
                    where date_paiement is not null 
                            and date_valid_labo is not null 
                            AND date_paiement !='0000-00-00 00:00:00'
                            and date_valid_labo !='0000-00-00 00:00:00' 
                            and DATE_FORMAT(demandes.date_paiement,'%Y')<='2021'
                    group by demandes.id) AS detail
                  ";
        return $this->db->query($sql)->row();
    }
}
