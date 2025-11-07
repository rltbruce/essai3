<?php


if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Une classe du tableau de bord Automatique mail budget
 * @author PharmaSpecific
 * @version 1.1.3
 *
 */  
class Automatique_mail_budget extends CI_Controller
{   
    /**
     *  Construteur de la classe Automatique mail
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.3
     */
    function __construct()
    {
        parent :: __construct ();
        //$this -> load -> library ( "session" );
        //$this -> load -> helper ( 'url' );
        $this->load->model('etude');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
        $this->load->model('demande_co');
        $this->load->model('tresorie_j');
        $this->load->model('tresorie_f');
    }
    /**
     *  Envoie mail automatique sur la demande C.O OUI/NON/URGENT
     *  @author Bruce
     *  @version 1.1.3
     */ 
    function demande_co()
    {
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        $dateNow = date("d/m/Y", time());
        $surveillance= $this->budget_avance->surveillance();
        $data=array();
        $dataAinserer=array();
        $dataMail='';
        foreach ($surveillance as $key => $value) {
            if ($value->fond_restant_commande< ($value->somme_prev_rembourse5mois/2)) {
                //URGENT;
                $demande_co_inserer= $this->demande_co->findByIdtab($value->id_etude);
                if (count($demande_co_inserer)>0) {
                    if (intval($demande_co_inserer[0]->nbr_jour)>=15){
                        
                        $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                        $dataMail.= "\r\n";
                        $dataMail.= trans('situation') .': URGENT';
                        $dataMail.= "\r\n";
                        $dataMail.= "\r\n";
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'situation' => 'URGENT',
                            'nbr_jour' => 0
                        );
                        $this->demande_co->update($demande_co_inserer[0]->id, $data_insert);
                    }else{
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'situation' => 'URGENT',
                            'nbr_jour' => intval($demande_co_inserer[0]->nbr_jour) + 1
                        );
                        $this->demande_co->update($demande_co_inserer[0]->id, $data_insert);
                    }                    
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'situation' => 'URGENT',
                        'nbr_jour' => 1
                    );
                    $this->demande_co->add($data_insert);
                    $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                    $dataMail.= "\r\n";
                    $dataMail.= trans('situation') .': URGENT';
                    $dataMail.= "\r\n";
                    $dataMail.= "\r\n";
                }
            }else if ($value->fond_restant_commande<$value->somme_prev_rembourse5mois) {
                $demande_co_inserer= $this->demande_co->findByIdtab($value->id_etude);
                if (count($demande_co_inserer)>0) {
                    if (intval($demande_co_inserer[0]->nbr_jour)>=15){
                        $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                        $dataMail.= "\r\n";
                        $dataMail.= trans('situation') .': OUI';
                        $dataMail.= "\r\n";
                        $dataMail.= "\r\n";
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'situation' => 'OUI',
                            'nbr_jour' => 0
                        );
                        $this->demande_co->update($demande_co_inserer[0]->id, $data_insert);
                    }else{
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'situation' => 'OUI',
                            'nbr_jour' => intval($demande_co_inserer[0]->nbr_jour) + 1
                        );
                        $this->demande_co->update($demande_co_inserer[0]->id, $data_insert);
                    }                    
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'situation' => 'OUI',
                        'nbr_jour' => 1
                    );
                    $this->demande_co->add($data_insert);
                    $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                    $dataMail.= "\r\n";
                    $dataMail.= trans('situation') .': OUI';
                    $dataMail.= "\r\n";
                    $dataMail.= "\r\n";
                }
            }else{
                $demande_co_inserer= $this->demande_co->findByIdtab($value->id_etude);
                if (count($demande_co_inserer)>0) {
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'situation' => 'NON',
                        'nbr_jour' => 0
                    );
                    $this->demande_co->update($demande_co_inserer[0]->id, $data_insert);                   
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'situation' => 'NON',
                        'nbr_jour' => 0
                    );
                    $this->demande_co->add($data_insert);
                } 
            }
            
        }
        if ($dataMail !='') {
            $this->load->library('email');
            $config = array(
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.ionos.fr',
                'smtp_port' => 465,
                'smtp_user' => 'noreply@pharmaspecific.com',
                'smtp_pass' => 'Noreply321!',
                'mailtype' => 'text',
                'charset' => 'utf-8',
                'wordwrap' => 'TRUE',
                'wrapchars' => 100,
                'send_multipart' => 'TRUE',
                'header' => 'Content-type:text/html'
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");

            $message = utf8_encode('Bonjour, ');
            $message .= "\r\n";
            $message .= "Demande d'avance de fond à faire:";
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= $dataMail;
            $message .= 'Excellente journée !'; 
            $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
            //$this->email->to('fbadji@pharmaspecific.fr,ntoucet@pharmaspecific.fr,shammer@pharmaspecific.fr,vmontanari@pharmaspecific.fr');
            $this->email->to('bralaibetarafina@pharmaspecific.fr');
                
            $this->email->subject('Demande d\'avance de fond à faire ');
            $this->email->message($message);
            $envoieMail= false;
            if ($this->email->send()){
                $envoieMail= true;
            }
            $this->email->clear();
           // echo $dataMail;
        }
        
    } 
    /**
     *  Envoie mail automatique sur la tresorie jour J
     *  @author Bruce
     *  @version 1.1.3
     */
    function tresorie_j()
    {
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        $dateNow = date("d/m/Y", time());
        $surveillance= $this->budget_avance->surveillance();
        $data=array();
        $dataAinserer=array();
        $dataMail='';
        foreach ($surveillance as $key => $value) {
            if ($value->fond_restant< ($value->somme_prev_rembourse5mois/2)) {
                //URGENT;
                $tresorie_j_inserer= $this->tresorie_j->findByIdtab($value->id_etude);
                if (count($tresorie_j_inserer)>0) {
                    if (intval($tresorie_j_inserer[0]->nbr_jour)>=15){
                        
                        $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                        $dataMail.= "\r\n";
                        $dataMail.= "\r\n";
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'nbr_jour' => 0
                        );
                        $this->tresorie_j->update($tresorie_j_inserer[0]->id, $data_insert);
                    }else{
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'nbr_jour' => intval($tresorie_j_inserer[0]->nbr_jour) + 1
                        );
                        $this->tresorie_j->update($tresorie_j_inserer[0]->id, $data_insert);
                    }                    
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 1
                    );
                    $this->tresorie_j->add($data_insert);
                    $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                    $dataMail.= "\r\n";
                    $dataMail.= "\r\n";
                }
            }else{
                $tresorie_j_inserer= $this->tresorie_j->findByIdtab($value->id_etude);
                if (count($tresorie_j_inserer)>0){
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 0
                    );
                    $this->tresorie_j->update($tresorie_j_inserer[0]->id, $data_insert);                   
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 0
                    );
                    $this->tresorie_j->add($data_insert);
                } 
            }
            
        }
        if ($dataMail !='') {
            $this->load->library('email');
            $config = array(
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.ionos.fr',
                'smtp_port' => 465,
                'smtp_user' => 'noreply@pharmaspecific.com',
                'smtp_pass' => 'Noreply321!',
                'mailtype' => 'text',
                'charset' => 'utf-8',
                'wordwrap' => 'TRUE',
                'wrapchars' => 100,
                'send_multipart' => 'TRUE',
                'header' => 'Content-type:text/html'
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");

            $message = utf8_encode('Bonjour, ');
            $message .= "\r\n";
            $message .= "Demande d'avance de fond à faire: le fond restant est inférieur à la moitié de la somme prévisionnelle à rembourser pour 5mois";
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= $dataMail;
            $message .= 'Excellente journée !';
            $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
            //$this->email->to('remboursementpatient@pharmaspecific.fr,craboanarijaona@pharmaspecific.fr,vmontanari@pharmaspecific.fr');
            $this->email->to('bralaibetarafina@pharmaspecific.fr');
                
            $this->email->subject("Demande d'avance de fond urgent à faire");
            $this->email->message($message);
            $envoieMail= false;
            if ($this->email->send()){
                $envoieMail= true;
            }
            $this->email->clear();
           // echo $dataMail;
        }
        
    }

     /**
     *  Envoie mail automatique sur la tresorie future
     *  @author Bruce
     *  @version 1.1.3
     */
    function tresorie_f()
    {
        set_time_limit(0);
        ini_set ('memory_limit', '1000000M');
        $dateNow = date("d/m/Y", time());
        $surveillance= $this->budget_avance->surveillance();
        $data=array();
        $dataAinserer=array();
        $dataMail='';
        foreach ($surveillance as $key => $value) {
            if (($value->fond_restant-$value->ecart)< ($value->somme_prev_rembourse5mois/2)) {
                //URGENT;
                $tresorie_f_inserer= $this->tresorie_f->findByIdtab($value->id_etude);
                if (count($tresorie_f_inserer)>0) {
                    if (intval($tresorie_f_inserer[0]->nbr_jour)>=15){
                        
                        $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                        $dataMail.= "\r\n";
                        $dataMail.= "\r\n";
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'nbr_jour' => 0
                        );
                        $this->tresorie_f->update($tresorie_f_inserer[0]->id, $data_insert);
                    }else{
                        $data_insert = array(
                            'idEtude' => $value->id_etude,
                            'nbr_jour' => intval($tresorie_f_inserer[0]->nbr_jour) + 1
                        );
                        $this->tresorie_f->update($tresorie_f_inserer[0]->id, $data_insert);
                    }                    
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 1
                    );
                    $this->tresorie_f->add($data_insert);
                    $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                    $dataMail.= "\r\n";
                    $dataMail.= "\r\n";
                }
            }else{
                $tresorie_f_inserer= $this->tresorie_f->findByIdtab($value->id_etude);
                if (count($tresorie_f_inserer)>0){
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 0
                    );
                    $this->tresorie_f->update($tresorie_f_inserer[0]->id, $data_insert);                   
                }else{
                    $data_insert = array(
                        'idEtude' => $value->id_etude,
                        'nbr_jour' => 0
                    );
                    $this->tresorie_f->add($data_insert);
                } 
            }
            
        }
        if ($dataMail !='') {
            $this->load->library('email');
            $config = array(
                'protocol' => 'smtp',
                'smtp_host' => 'ssl://smtp.ionos.fr',
                'smtp_port' => 465,
                'smtp_user' => 'noreply@pharmaspecific.com',
                'smtp_pass' => 'Noreply321!',
                'mailtype' => 'text',
                'charset' => 'utf-8',
                'wordwrap' => 'TRUE',
                'wrapchars' => 100,
                'send_multipart' => 'TRUE',
                'header' => 'Content-type:text/html'
            );
            $this->email->initialize($config);
            $this->email->set_newline("\r\n");

            $message = utf8_encode('Bonjour, ');
            $message .= "\r\n";
            $message .= "Demande d'avance de fond à faire: le fond restant-trésorerie futur est inférieur à la moitié de la somme prévisionnelle à rembourser pour 5mois";
            $message .= "\r\n";
            $message .= "\r\n";
            $message .= $dataMail;
            $message .= 'Excellente journée !';
            $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
            //$this->email->to('craboanarijaona@pharmaspecific.fr,ntoucet@pharmaspecific.fr,shammer@pharmaspecific.fr');
            $this->email->to('bralaibetarafina@pharmaspecific.fr');
                
            $this->email->subject("Demande d'avance de fond urgent à faire");
            $this->email->message($message);
            $envoieMail= false;
            if ($this->email->send()){
                $envoieMail= true;
            }
            $this->email->clear();
           // echo $dataMail;
        }
        
    }
    
     /**
     *  Envoie mail automatique sur la demande de fond non payées
     *  @author Bruce
     *  @version 1.1.3
     */
    function demande_nonpayer()
    {
            set_time_limit(0);
            ini_set ('memory_limit', '1000000M');
            $dateNow = date("d/m/Y", time());
            $surveillance= $this->budget_avance->surveillance();
            $dataMail='';
            $retard=0;
            $retard2=array();
            foreach ($surveillance as $key => $value) {
                $retard = 30-$value->nbr_retard;
                array_push($retard2, $retard);
                $retard_in=0;
				if($retard<0){
					$retard_in = -1*$retard;	
                }
                if (intval($retard_in) >=15) {
                    $dataMail.= trans('registration_study_name') .': '.$value->nomEtude;
                    $dataMail.= "\r\n";
                    $dataMail.= 'Nombre jour de retard: '.$retard_in;
                    $dataMail.= "\r\n";
                    $dataMail.= "\r\n";
                    
                }
                
            }
            if ($dataMail !='') {
                $this->load->library('email');
                $config = array(
                    'protocol' => 'smtp',
                    'smtp_host' => 'ssl://smtp.ionos.fr',
                    'smtp_port' => 465,
                    'smtp_user' => 'noreply@pharmaspecific.com',
                    'smtp_pass' => 'Noreply321!',
                    'mailtype' => 'text',
                    'charset' => 'utf-8',
                    'wordwrap' => 'TRUE',
                    'wrapchars' => 100,
                    'send_multipart' => 'TRUE',
                    'header' => 'Content-type:text/html'
                );
                $this->email->initialize($config);
                $this->email->set_newline("\r\n");
    
                $message = utf8_encode('Bonjour, ');
                $message .= "\r\n";
                $message .= "Mail de relance des demandes de fonds non payées";
                $message .= "\r\n";
                $message .= "\r\n";
                $message .= $dataMail;
                $message .= 'Excellente journée !';
                $this->email->from('noreply@pharmaspecific.com', 'Administrateur pharmaspecific');
                //$this->email->to('craboanarijaona@pharmaspecific.fr,ntoucet@pharmaspecific.fr,shammer@pharmaspecific.fr');
                $this->email->to('bralaibetarafina@pharmaspecific.fr');
                    
                $this->email->subject('Demandes de fonds non payées ');
                $this->email->message($message);
                $envoieMail= false;
                if ($this->email->send()){
                    $envoieMail= true;
                }
                $this->email->clear();
                
            }
            //echo json_encode($retard2);
        }
   
}
