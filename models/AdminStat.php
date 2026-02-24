<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Une classe de traitement des ValidatorStat
 * @author Mahery
 * @version 2.2.1
 */
class AdminStat extends CI_Model
{
    private string $table_name = 'admin_stat';

    public function insert($data)
    {
        $this->db->insert($this->table_name, $data);
        return $this->db->insert_id();
    }
    
    public function fetch(?int $month = null, ?int $year = null)
    {
        $this->db->select('
            users.name as lastname, 
            users.username as firstname,
            payer_user.name as payer_lastname, 
            payer_user.username as payer_firstname,
            etudes.code as study_code,
            COUNT(' . $this->table_name . '.id) as stat_count,
            COUNT(DISTINCT demandes.id) as demands_count, 
            SUM(demandes.is_duplicated) as duplicated_count,
            SUM(demandes.is_duplicated_by_admin) as duplicated_by_admin_count, 
            DATE_FORMAT(demandes.payment_date_modification_date, "%d/%m/%Y") as verification_date,
            GROUP_CONCAT(' . $this->table_name . '.errors SEPARATOR ", ") as champs_modifies'
        )
            ->from($this->table_name)
            ->join('users', 'users.id = ' . $this->table_name . '.admin_id')
            ->join('demandes', 'demandes.id = ' . $this->table_name . '.demand_id')
            ->join('users as payer_user', 'payer_user.id = demandes.id_payeur', 'left')
            ->join('etudes', 'etudes.id = demandes.idEtude')
            ->where('MONTH(demandes.payment_date_modification_date) =', $month ?? date('n'))
            ->where('YEAR(demandes.payment_date_modification_date) =', $year ?? date('Y'))
            ->where('demandes.statut', 'PAID')
            ->group_by('users.id, DATE_FORMAT(demandes.payment_date_modification_date, "%d/%m/%Y"), demandes.idEtude')
            ->order_by('demandes.payment_date_modification_date', 'DESC');
        
        return $this->db->get()->result();
    }
}
