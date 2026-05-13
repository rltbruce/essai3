<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de traitement des date de relance d'une demande
 * @author Faniry
 * @version 2.2.0
 *
 */
class Login_logs extends CI_Model
{
    
    /**
     *  Construteur de la classe Login_logs
     *  @author Faniry
     *  @version 2.2.0
     */
    function __construct() {
        $this->login_tbl = 'login_logs';
    }
    /**
     * Enregistrer une tentative de connexion dans la table login_logs
     *
     * @param string $email L'adresse email de l'utilisateur
     * @param string $status Le statut de la connexion ('SUCCES' ou 'ECHEC')
     * @param string $ip_address L'adresse IP de l'utilisateur
     * @param string $user_agent Le User-Agent de l'utilisateur
     * @param string $utilisateur_prs Indicateur si l'utilisateur est dans PRS ('0' ou '1')
     * @return bool Retourne true si l'insertion réussit, false sinon
     */
    public function insert_login_log($email, $status, $ip_address, $user_agent, $utilisateur_prs) {
        // Préparer les données à insérer
        $data = array(
            'email' => $email,
            'ip_address' => $ip_address,
            'user_agent' => $user_agent,
            'status' => $status,
            'date' => date('Y-m-d H:i:s'),
            'utilisateur_prs' => $utilisateur_prs
        );
        
        // Insérer les données dans la table login_logs
        return $this->db->insert($this->login_tbl, $data);
    }

    /**
     * Récupérer les logs de connexion par email
     *
     * @param string $email L'email de l'utilisateur
     * @return array Les logs associés à cet email
     */
    public function get_logs_by_email($email) {
        $this->db->select('*');
        $this->db->from($this->login_tbl);
        $this->db->where('Email', $email);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    function getAllRows()
    {
        $this->db->select('login_logs.id AS id');
        $this->db->select('login_logs.email AS email');
        $this->db->select('login_logs.ip_address AS ip_address');
        $this->db->select('login_logs.user_agent AS user_agent');
        $this->db->select('login_logs.status AS status');
        $this->db->select('login_logs.date AS date');
        $this->db->select('login_logs.utilisateur_prs AS utilisateur_prs');
        $this->db->from($this->login_tbl); $query = $this->db->get();
        return $query->result();
    }

    /**
     * Récupérer les logs de connexion par date
     *
     * @param string $date La date à filtrer
     * @return array Les logs filtrés
     */

    // Méthode pour récupérer les logs filtrés par date
    public function get_logs_by_date($date) {
        // Convertir la date au format 'Y-m-d' (format accepté par MySQL)
        $formatted_date = date('Y-m-d', strtotime(str_replace('/', '-', $date)));  // Convertir 'dd/mm/yyyy' en 'yyyy-mm-dd'

        // Construire la requête avec la date formatée
        $this->db->select('login_logs.id AS id');
        $this->db->select('login_logs.email AS email');
        $this->db->select('login_logs.ip_address AS ip_address');
        $this->db->select('login_logs.user_agent AS user_agent');
        $this->db->select('login_logs.status AS status');
        $this->db->select('login_logs.date AS date');
        $this->db->select('login_logs.utilisateur_prs AS utilisateur_prs');
        $this->db->from($this->login_tbl);
        $this->db->where('DATE(login_logs.date)', $formatted_date); // Filtrer par date

        // Exécuter la requête et retourner les résultats
        $query = $this->db->get();
        return $query->result();
        // Formater la date avant de la retourner
        foreach ($result as &$log) {
            // Formater la date comme 'd/m/Y H:i:s'
            $log->date = date('d/m/Y H:i:s', strtotime($log->date));
        }

        return $result;
    }
}
