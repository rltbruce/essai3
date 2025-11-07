<?php

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du la creation pdf
 * @author Bruce
 * @version 1.1.4
 *
 */  
class MobileExportPdfController extends CI_Controller
{
    /**
     *  Construteur de la classe pdf
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('demandeModel');
        $this->load->model('demande');
        $this->load->model('Audittrail');
        $this->load->model('user');
    }
    

    /**
     * Affiche et generer un fichier pdf contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.4
     */
    function extractPdfNouvelDemande()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');

        $this->load->helper('pdf_helper');
        $json = json_decode(file_get_contents('php://input'), true);
        $lang  =$json['lang'];
			$language ="";
			switch (strval($lang)) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$this->lang->load('information', $language);
        $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.pdf';
        $directoryName = dirname(__FILE__) ."/../../export_demande_mobile/pdfTemporaire/";
                
                //Check if the directory already exists.
        if(!is_dir($directoryName))
        {
            mkdir($directoryName, 0777,true);
        }
       // create new PDF document
            //$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf = new TCPDF('L', 'mm', 'A2', true, 'UTF-8', false);
            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Pharmaspecific Author');

            $pdf->SetTitle('BUDGET PHARMASPECIFIC');
            $pdf->SetSubject('Budget');
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');
            // disable header and footer
            $pdf->setPrintHeader(false);

            // set header and footer fonts
            $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10,0,10,true);
            $pdf->SetHeaderMargin(30);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
                require_once(dirname(__FILE__).'/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();

            $adresse= trans('adresse_pdf') ;//"PHARMASPECIFIC - Remboursement Patient";

            $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf') ;
            $infos = trans('infos_pdf') ;
            $infos1 = trans('infos1_pdf') ;
                    
            $html = '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px;">Pharmaspecific | Remboursement patients</p>
                    <table border="0" cellspacing="1" cellpadding="4" width="100%" style="font-family:Helvetica">
                    <tr style="height:100% !important;">
                        <th  style="text-align: left;width:5.1%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireexcel') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('address') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('status') .'
                        </th>
                        <th  style="text-align: left;width:7.3%;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('creation_dateexcel') .'
                        </th>
                    </tr>';

        //$beneficiaire = json_decode($beneficiaire);
        $id_demande = array();
        $id_demande = $json['ids_demande'];
         
        $montant=0;
        foreach ($id_demande as $value)
        {   
            $demande = $this->demandeModel->findById($value);
            $initialp="";
            if ($demande->affiche_Patient) {
                if (intval($demande->affiche_Patient)==1) {
                    $initialp=$demande->initialesPatient;
                }
            } 
            $adresse = $demande->adresseTier;
            if (!empty($demande->adressePatient)) {
                $adresse =$demande->adressePatient;
            }
            $nature = $this->demandeModel->findnatureById($demande->nature);
            $html.='<tr style="height:100% !important;">
                   <td style="text-align: center;width:5.1%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                   '.$demande->id.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->code.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->nomDemandeur.' '.$demande->prenomDemandeur .'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->nom.' '.$demande->prenom.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$initialp.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->noPatient.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->noCentre.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->nomPaiement.'
                   </td>
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->date.'
                   </td> 
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.html_entity_decode(trans($nature->code) ).'
                   </td> 
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$adresse.'
                   </td> 
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->cout.'
                   </td> 
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.html_entity_decode(trans($demande->statut) ).'
                   </td> 
                   <td style="text-align: center;width:7.3%;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                   '.$demande->dateReception.'
                   </td>                      
               </tr>';
            $montant = $montant + floatval($demande->cout);
           
                    
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="14" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ).'
                    </td>
                </tr>';
        $html.='</table>';
            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_demande_mobile/pdfTemporaire/".$fileName, "F");
        echo json_encode($fileName);
        //echo json_encode($json);
    }

    /**
     * Affiche et generer un fichier pdf contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.4
     */
    function extractPdfVoirDemande()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');

        $this->load->helper('pdf_helper');
        $json = json_decode(file_get_contents('php://input'), true);
        $lang  =$json['lang'];
			$language ="";
			switch (strval($lang)) {
				case 'fr': 
					$language = "french";
					break;
				case 'en':
					$language = "english";
					break;
				case 'es':
					$language = "espagnol";
					break;
				case 'nl':
					$language = "neerlandais";
					break;
			}
			$this->session->set_userdata('site_lang', $language);
			$this->lang->load('information', $language);
        $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.pdf';
        $directoryName = dirname(__FILE__) ."/../../export_demande_mobile/pdfTemporaire/";

        $getDemande = $this->demande->getById($json['id']);
        $demandes_data = $this->Audittrail->getByDemande($json['id']);
        $data=array();
        $data['demande'] = $getDemande;
        $user = $this->user->getRows(array('id' => $getDemande->id_user));
        $data['user'] = $user;  
        $id_demande =$json['id'];
        $date_verification = "";
        $comment_verification = "";
        
        $date_labo = "";
        $comment_labo = "";
        
        $date_validation = "";
        $comment_validation ="";
        
        $label_refus="";
        $date_refus ="";
        $comment_refus="";
        
        $date_paiement ="";
        $comment_paiement =""; 
        foreach($demandes_data as $info){
                
            $id_demande = $info->id_demande;
            switch ($info->action) {
                
                case 'CHECK_REQUEST'://verifi?
                    $date_verification = $info->date_modif;
                    $comment_verification = $info->verificatorComment;
                   break;
                   
                case 'VALIDATE_REQUEST'://valid?
                    $date_validation = $info->date_modif;
                    $comment_validation = $info->validatorComment;
                    break;
               
                case 'SEND_LABO_REQUEST':// envoy? au labo
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    break;
                case 'VALIDATE_LABO_REQUEST': //valid? par labo
                    $date_labo = $info->date_modif;
                    $comment_labo = $info->validatorLaboComment;
                    
                    break;
                case 'ACCEPT_REMB_REQUEST': //rembours? A FAIRE
                    $date_paiement = $info->date_modif;
                    $comment_paiement = $info->payerComment;
                    
                    break;
                case 'REFUSE_REQUEST' OR 'REFUSE_REMB_REQUEST' OR 'REFUSE_CHECKED_REQUEST' OR 'REFUSE_AFTER_CHECKED_REQUEST' OR 'REFUSE_MASSE_NEW_REQUEST':
                    
                    $label_refus = trans($info->action) ;
                    $date_refus = $info->date_modif;
                    $comment_refus= $info->verificatorComment.' '. $info->validatorComment.' '.$info->payerComment;
                   break;
            }
            
        }
        
        $data['demandeinfo']  = array(
            'id' => $id_demande,
            'verificateur' => 'PHARMASPECIFIC',
            'date_verification' => $date_verification,
            'comment_verification' => $comment_verification,
            'date_validation' => $date_validation,
            'comment_validation' => $comment_validation,
            'date_labo' => $date_labo,
            'comment_labo' => $comment_labo,
            'date_refus' => $date_refus,
            'label_refus'  => $label_refus,
            'comment_refus' => $comment_refus,
            'date_paiement'  => $date_paiement,
            'comment_paiement' => $comment_paiement,
        );  
                //Check if the directory already exists.
        if(!is_dir($directoryName))
        {
            mkdir($directoryName, 0777,true);
        }
       // create new PDF document
            //$pdf1 = new TCPDF_IMPORT(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf = new TCPDF('L', 'mm', 'A2', true, 'UTF-8', false);
            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Pharmaspecific Author');

            $pdf->SetTitle('BUDGET PHARMASPECIFIC');
            $pdf->SetSubject('Budget');
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');
            // disable header and footer
            $pdf->setPrintHeader(false);

            // set header and footer fonts
            $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            $pdf->SetMargins(10,0,10,true);
            $pdf->SetHeaderMargin(30);
            $pdf->SetFooterMargin(10);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            //$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
                require_once(dirname(__FILE__).'/../lang/eng.php');
                $pdf->setLanguageArray($l);
            }

            // ---------------------------------------------------------

            // set font
            $pdf->SetFont('dejavusans', '', 10);
            $pdf->SetAutoPageBreak(TRUE, 15);
            // add a page
            $pdf->AddPage();
            $titre = "ETUDE ".$data['demande']->codeEtude. " - DEMANDE N° : ".$data['demande']->id."<br>FORMULAIRE DE DEMANDE DE REMBOURSEMENT<br>DANS LE CADRE D'UNE ETUDE CLINIQUE";
            $adresse= trans('adresse_pdf') ;//"PHARMASPECIFIC - Remboursement Patient";

            $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
            $infos0 = trans('infos0_pdf') ;
            $infos = trans('infos_pdf') ;
            $infos1 = trans('infos1_pdf') ; 
            
            $NumCentre=$data['demande']->noCentre;
            $NumPatient=$data['demande']->noPatient;
            $InitialPatient=$data['demande']->initialesPatient;
            $NomPatient =$data['demande']->prenom.' '.$data['demande']->nom;
            $NomDemandeur =$data['demande']->prenomDemandeur.' '.$data['demande']->nomDemandeur;
            $type_userDemandeur =$data['demande']->type_user;
            $beneficiaire = $data['demande']->nomPaiement;
            $email= $data['demande']->emailPaiement;
            $tel = $data['demande']->telephonePaiement;
            $adressePaiement =$data['demande']->adressePaiement;
            $RIB =$data['demande']->ribPaiement;
            $detail_nature ="";
            if ($data['demande']->nature  == 'nature_deplacement_public_biological_vehicle_go' || $data['demande']->nature=='nature_deplacement_public_biological_vehicle_back'){
                $detail_nature = '<b>Véhicule :</b> '.$data['demande']->nb_cv.'<br><b>Lieu de départ :</b>'.$data['demande']->lieu_depart.'<br><b>Lieu d arrivée : </b>'.$data['demande']->lieu_arrivee.'<br><b>Distance du trajet : </b>'.$data['demande']->distance_trajet;
            }

            $infoPaiement = "A  payer au patient";
            switch ($data['demande']->typePaiement) {
                case 'PATIENT':
                    $infoPaiement = "A  mon attention";
                    if ($type_userDemandeur == 'C'){
                        $infoPaiement = "A  payer au patient";
                    }
                
                    break;
                case 'TIER':
                    $infoPaiement = "A  payer à un tiers";
                    break;
            }

            //

            $verificateur= 'PHARMASPECIFIC';


            //VERIFICATION
            $verification = '';
            $date_verif = new DateTime($data['demandeinfo']['date_verification']);
            if($data['demandeinfo']['date_verification'] == '') {
                $verification = "Demande en attente de vérification";
            } else {
                $verification = "Vérifiée par Pharmaspecific <br>le ".$date_verif->format('d/m/Y H:m:s');
            }
            if (!empty( $data['demandeinfo']['comment_verification'])){
                $verification .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$data['demandeinfo']['comment_verification'].'</i></p>';
            }
            // VALIDATION
            $validation ="";
            $date_valid = new DateTime($data['demandeinfo']['date_validation']);

            if($data['demandeinfo']['date_validation'] == '') {
                $validation = 'Demande en attente de Validation';
            } else {
                $validation = "Validée par Pharmaspecific <br>le ".$date_valid->format('d/m/Y H:m:s');
            }

            if (!empty( $data['demandeinfo']['comment_validation'])){
                $validation .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$data['demandeinfo']['comment_validation'].'</i></p>';
            }

            //VALIDATION LABO
            $laboratoire ="";
            $date_labo = new DateTime($data['demandeinfo']['date_labo']);
            //$dateheure = explode(" ", $data['demandeinfo']['date_labo']) ;
            if($data['demandeinfo']['date_labo'] == '') {
                $laboratoire = "Demande en attente de Validation du Laboratoire";
            } else {
                $laboratoire = "Validée par le laboratoire <br>le ".$date_labo->format('d/m/Y H:m:s');
            }

            if (!empty( $data['demandeinfo']['comment_labo'])){
                $laboratoire .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$data['demandeinfo']['comment_labo'].'</i></p>';
            }
            //PAIEMENT
            $paiement ="N/A";
            $date_paiement = new DateTime($data['demandeinfo']['date_paiement']);
            if($data['demandeinfo']['date_paiement'] != '') {
            
                $paiement = "Rembours� <br>le ".$date_paiement->format('d/m/Y H:m:s');
            }

            if (!empty( $data['demandeinfo']['comment_paiement'])){
                $laboratoire .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$data['demandeinfo']['comment_paiement'].'</i></p>';
            }
            //REFUS

            $Refus = "N/A";
            $date_refus = new DateTime($data['demandeinfo']['date_refus']);

            if($data['demandeinfo']['date_refus'] != '') {
                
                $Refus = $data['demandeinfo']['label_refus'].'<br>le '.$date_refus->format('d/m/Y H:m:s');
            }

            if (!empty( $data['demandeinfo']['comment_refus'])){
                $Refus .='<p style="text-align: left ;font-size:6px; color:gray"><i>'.$data['demandeinfo']['comment_refus'].'</i></p>';
            }


            // create some HTML content
            $logo = site_url("assets/images/logo.png");
            $justificatif = site_url('documents/' . $data['demande']->justificatif);
            $rib=site_url('documents/rib/' . $data['demande']->ribUpload);
        
            $html = '<br><br><img src="'.$logo.'" height="35"><h4 style="text-align: center;">'.$titre.'</h4>
    
                    <p style="text-align: center;font-size:9px">'.$adresse.'<br>'.$adresse1.'</p>
                    <p style="text-align: center;font-size:7px"><i>'.$infos0.'<br>'.$infos.'<br>'.$infos1.'</i></p>
                        
                    <table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
                    <tr>
                            <th colspan="3" style="text-align: center;font-size:12px; color:white;background-color:gray" >Identification Confidentielle du Patient</th>
                    </tr>
                    <tr>
                            <td  style="text-align: left;font-size:8px "><b>Numéro du Centre : </b>'.$NumCentre.'</td>
                            <td style="text-align: center;font-size:8px" ><b>Numéro du Patient : </b>'.$NumPatient.'</td>
                            <td style="text-align: rigth;font-size:8px" ><b>Initiales du Patient :</b> '.$InitialPatient.'</td>
                    </tr>
                                
                    </table>
                    <br><br>
                    <table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
                    <tr>
                            <th colspan="2" style="text-align: center;font-size:12px; color:white;background-color:gray" >Informations Concernant le Paiement : <i>'.$infoPaiement.'</i></th>
                    </tr>
                    <tr>
                            <td  style="text-align: left;font-size:8px "><b>Le Patient/Demandeur : </b>'.$NomPatient.' / '.$NomDemandeur. '</td>
                            <td style="text-align: left;font-size:8px" ><b>Le Bénéficiaire : </b>'.$beneficiaire.'</td>
                                
                        </tr>
                        <tr>
                            <td  style="text-align: left;font-size:8px "><b>Email : </b>'.$email.'</td>
                            <td style="text-align: left;font-size:8px" ><b>N° de téléphone : </b>'.$tel.'</td>
                                
                        </tr>
                        <tr>
                            <td  style="text-align: left;font-size:8px "><b>RIB : </b>'.$RIB.'</td>
                            <td style="text-align: left;font-size:8px" ><b>Adresse : </b>'.$adressePaiement.'</td>
                                
                        </tr>
                                
                                
                    </table>
                    <br><br><br> <br>
                    <table border="0" cellspacing="0" cellpadding="4" width="100%" style="border: 0.5px solid #ccc;">
                    <tr>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray; border: 0.5px solid #ccc;" >Nature de la Dépense</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Date de la Visite</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Coût en Euros</th>
                    </tr>
                    <tr>
                            <td  style="text-align:left;font-size:8px ">'.trans($data['demande']->nature) .'<br>'.$detail_nature.'</td>
                            <td style="text-align: center;font-size:8px" >'.$data['demande']->date.'</td>
                            <td style="text-align: rigth;font-size:8px" >'.$data['demande']->cout.'</td>
                                
                        </tr>
                        <tr>
                            <td  colspan="2" style="text-align: right;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;"><b>Montant &agrave; Rembourser (ttc) en Euros</b></td>
                            <td style="text-align: rigth;font-size:10px; color:white;background-color:gray;border: 0.5px solid #ccc;" ><b>'.$data['demande']->cout.'</b></td>
                                
                        </tr>
                                
                                
                                
                                
                    </table>
                    <br> <br> <br> <br>
                    <table   border="0" cellspacing0"1" cellpadding="4" width="100%" style="border:0.5px solid #ccc;">
                    <tr>
                            <th colspan="5" style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Suivi de la validation de la Demande a statut : '.trans($data['demande']->statut) .'</th>
                                
                    </tr>
                    <tr>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Vérification</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Validation</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Validation du Laboratoire</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Paiement</th>
                            <th  style="text-align: center;font-size:12px; color:white;background-color:gray;border: 0.5px solid #ccc;" >Refus</th>
                                
                    </tr>
                    <tr>
                            <td  style="text-align: left ;font-size:8px" >'.$verification.'</td>
                            <td  style="text-align: left ;font-size:8px" >'.$validation.'</td>
                            <td  style="text-align: left ;font-size:8px" >'.$laboratoire.'</td>
                            <td  style="text-align: left ;font-size:8px" >'.$paiement.'</td>
                            <td  style="text-align: left ;font-size:8px" >'.$Refus.'</td>
                    </tr>
                            

                    </table>';
                    $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_demande_mobile/pdfTemporaire/".$fileName, "F");
        echo json_encode($fileName);
        //echo json_encode($json);0345911051
    }

} 