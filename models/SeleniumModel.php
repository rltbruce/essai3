<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class SeleniumModel extends CI_Model{
    function __construct() {
    }
    
    public function getUserByMail($mail) {
        $sql = "select users.login_code as login_code
                    FROM users 
                    where users.email='".$mail."'" ;
        $result =$this->db->query($sql)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }

    public function getNatureInKatalon() {
        $sql = "select *
                    FROM nature" ;
        $result =$this->db->query($sql)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
    public function getMaxNumDemande($mail) {
        $sql = "select demandes.id as id
                    FROM demandes 
                    where demandes.id=(select max(dem.id) from demandes as dem)" ;
        $result =$this->db->query($sql)->result();
        if($result){   
            return $result;
        }else{
            return array();
        }
    }
}

