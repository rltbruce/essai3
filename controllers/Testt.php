<?php


if (!defined('BASEPATH')) exit('No direct script access allowed');

class TestT extends CI_Controller
{
    function __construct()
    {
        parent :: __construct ();
        $this -> load -> library ( "session" );
        $this -> load -> helper ( 'url' );
    }
    
    
        public function suppressionDocumentPseudo(){
            if ($this->session->userdata('isUserLoggedIn')) {
                $directory = rawurldecode(FCPATH."documents/pseudo/");

                if (is_dir($directory)) { 
                    $files = glob($directory . '*');
                    var_dump($files);
                    foreach ($files as $file) {
                        var_dump($file);
                        if (is_file($file)) {
                            unlink($file);
                        }
                    }
                }
            }
	   }
  
    public function selectadmintesteur()
    {
        $query =$this->db->query("SELECT * FROM users WHERE email LIKE '%admintesteur@pharmaspecific.fr%'");
        $user = $query->result();
        
        var_dump($user);
        die();
    }
}
