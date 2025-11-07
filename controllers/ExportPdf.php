<?php
// Include the main TCPDF library (search for installation path).

class ExportPdf extends CI_Controller
{
    /**
     *  Construteur de la classe pdf
     *  Chargement de tous les models  utiliser
     *  @author Faniry
     *  @version 1.1.3
     */
    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('user');
        
        $this->load->model('pdf_export_etude_model');
        $this->load->model('pdf_export_model');

        $this->load->model('demande');
        $this->load->model('client');
        $this->load->model('Audittrail');
        $this->load->model('historiqueRelance');
        $this->load->model('etude');
        $this->load->model('StatP');
        $this->load->model('StatV');
        $this->load->model('devise');
        $this->load->model('centre');
        $this->load->model('cinvestigation');
        $this->load->model('patient');
        $this->load->model('tier');
        $this->load->model('historique_etude');
        $this->load->model('budget_avance');
        $this->load->model('budget_facture');
        $this->demande_status = array(
            'NEW' => 'nouvelle',
            'CORRECTED' => 'corrig&eacute;',
            'CHECKED' => 'vérifiée',
            'VALIDATED_PS' => 'vérifiée par PHARMASPECIFIC',
            'PENDING_LABO' => '? valider par le Labo',
            'VALIDATED_LABO' => 'validée par le Labo',
            'PAID' => 'remboursée',
            'REJECTED' => 'refusée',
            'REJECTED_VERIF' => 'refusée par le vérificateur',
            'REJECTED_VALID' => 'refusée par le validateur',
            'REJECTED_ADMIN' => 'refusée par administrateur',
            'REJECTED_LABO' => 'refusée par le Labo'
        );
        $this->gender = array(
            'M' => 'Homme',
            'F' => 'Femme'
        );
        $this->role = array(
            'administrator' => 'Administrateur',
            'checker' => 'Verificateur',
            'validator' => 'Validateur',
            'patients' => 'Patient',
            'labo' => 'Labo'
        );

        $this->typeuser = array(
            'H' => 'Pharmaspecific',
            'L' => 'Laboratoire',
            'P' => 'Patient',
            'C' => 'Centre Investigation',
            'T' => 'Prestataire'
        );

        $this->status = array(
            /* Faniry supprimer utilisateur ajouter supprimer 24-10-22 */
            '2' => 'supprimer;',
            '1' => 'Activ&eacute;',
            '0' => 'Desactiv&eacute;'
        );

        $this->rib_status = array(
            'first_demand' => 'PremiÃ¨re demande',
            'new_rib' => 'Nouveau RIB',
            'returning_patient' => 'DÃ©jÃ  fait une demande auparavant',
            'returning_tier' => 'DÃ©jÃ  fait une demande auparavant'
        );
        $this->demande_action = array(
            'CHECK_REQUEST' => 'Validation demande',
            'VALIDATE_REQUEST' => 'Validation demande  dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_REQUEST' => 'Refus demande',
            'MODIFY_NEW_REQUEST' => 'Modification demande',
            'SEND_LABO_REQUEST' => 'Envoi demande au responsable labo',
            'ACCEPT_REMB_REQUEST' => 'Accepte remboursement du demande client',
            'REFUSE_REMB_REQUEST' => 'Refus remboursement du demande client',
            'REFUSE_CHECKED_REQUEST' => 'Refus demande dÃ©jÃ  vÃ©rifiÃ©',
            'REFUSE_AFTER_CHECKED_REQUEST' => 'Refus demande aprÃ¨s vÃ©rification',
            'WAITING_REQUEST' => 'Modification demande Ã  "en attente"',
            'VALIDATE_MASSE_NEW_REQUEST' => 'Validation en masse des nouvelles demandes',
            'REFUSE_MASSE_NEW_REQUEST' => 'Refus en masse des nouvelles demandes',
            'UPDATE_MASSE_WAITING_REQUEST' => 'Mise Ã jour en masse des demandes en statut "en attente"',
            'VALIDATE_LABO_REQUEST' => 'Validation demande par Labo',
            // 'REFUSE_LABO_REQUEST' => 'Refus demande par Labo',
            'FOR_LABO_COMMENT' => "Commentaire � l'attention du Labo"
        );

        $this->limit_page = 5000;
    }

    
  /**
 * Affiche et generer un fichier pdf contena les informations de En attente vérification Labo et En attente validation Labo
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfPending_Labo()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfpending_labo".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_pending_labo/pdf/";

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


           
            $user = json_decode($this->input->post('user',true));
            
            if ($user == "validator") {
                $html = '<p></p>
                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                            '.trans('num_demand') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('demandeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('patient') .'
                            </th>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('initials') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_patient') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_center') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('beneficiaireexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_visit') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nature_of_expense') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('status') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('creation_dateexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('submission_date') .' 
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_of_raise') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('labo_comment') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_fact') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('commentary_for_laboexcel') .'
                            </th>
                        </tr>';
                }else{
                    if ($user == "labo") {
                        $html = '<p></p>
                                <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                <tr>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                    '.trans('num_demand') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('study') .'
                                    </th>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('initials') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_patient') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_center') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_visit') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('nature_of_expense') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('amount')  . ' ' . trans('in_euros')  .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('status') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('creation_dateexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('submission_date') .' 
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_of_raise') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('labo_comment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('commentary_for_laboexcel') .'
                                    </th>
                                </tr>';
                        }else{
                            if ($user == "checker") {
                                $html = '<p></p>
                                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                        <tr>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                            '.trans('num_demand') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('study') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('demandeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('patient') .'
                                            </th>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('initials') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_patient') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_center') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('beneficiaireexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_visit') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('nature_of_expense') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('status') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('creation_dateexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('submission_date') .' 
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_fact') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('commentary_for_laboexcel') .'
                                            </th>
                                        </tr>';
                                }else{
                                    $html = '<p></p>
                                            <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                            <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                            <tr>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                                '.trans('num_demand') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('study') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('demandeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('patient') .'
                                                </th>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('initials') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_patient') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_center') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('beneficiaireexcel').'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_visit').'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('nature_of_expense').'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('amount')  . ' ' . trans('in_euros')  .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('status') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('creation_dateexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('submission_date') .' 
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_of_raise') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('labo_comment') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_fact') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('commentary_for_laboexcel') .'
                                                </th>
                                            </tr>';
                                }
                        }
                }

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        $lieu = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                if ($user=="validator") {
                    $html.='<tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->id.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->codeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomDemandeur.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->showinitialPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numCentre.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomBeneficiaire.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->dateVisite.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->natureDepense.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->montant.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->statut.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->creation_date.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_soumission.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_relance.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->commentaire_labo.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->num_facture.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->attention_labo.'
                                </td>                      
                            </tr>';
                }else{
                    if ($user == "labo") {
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                        $html.='<tr style="height:100px !important;">
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                    '.$value->id.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->codeEtude.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->initialPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numCentre.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->dateVisite.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->natureDepense.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->montant.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->statut.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->creation_date.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_soumission.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$relance.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->attention_labo.'
                                    </td>                      
                                </tr>';
                    }else{
                        if ($user=="checker") {
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->showinitialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->num_facture.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }else{
                             $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }; 
                            }
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->showinitialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$relance.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->num_facture.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }
                    }
                }
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_pending_labo/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
     
    }  


/**
 * Affiche et generer un fichier pdf contena les informations de Nouvelles
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfNouvelDemande()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfnouvel_demande".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_nouvel_demande/pdf/";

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
                    <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                    <tr>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('address') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('status') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('creation_dateexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_fact') .'
                        </th>
                    </tr>';
                    /*ligne 814,815,816 Ajouter par Faniry  15052023 */
                

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                $html.='<tr style="height:100px !important;">
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                            '.$value->id.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->codeEtude.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomDemandeur.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->showinitialPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numCentre.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomBeneficiaire.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->dateVisite.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->natureDepense.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->adresse.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->montant.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->statut.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->creation_date.'
                            </td>    
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numFacture.'
                            </td>                    
                        </tr>';
                /* ligne 872,873,874 Ajouter par Faniry  15052023 */
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_nouvel_demande/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
    }


/**
 * Affiche et generer un fichier pdf contena les informations de Liste des verifiées
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfChecked()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfChecked".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_checked/pdf/";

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


            $html= '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                    <tr>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('status') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('creation_dateexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('verification_date') .'
                        </th>
                    </tr>';
                

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                $html.= '<tr style="height:100px !important;">
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                            '.$value->id.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->codeEtude.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomDemandeur.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->showinitialPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numCentre.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomBeneficiaire.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->dateVisite.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->natureDepense.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->montant.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->statut.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->creation_date.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_verif.'
                            </td>                      
                        </tr>';
                
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.= '<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.= '</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_checked/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
    }


/**
 * Affiche et generer un fichier pdf contena les informations de A envoyer au labo
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfValidated_ps()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfValidated_ps".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_validated_ps/pdf/";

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


            $html= '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                    <tr>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireexcel').'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('status') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('creation_dateexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('validation_date') .'
                        </th>
                    </tr>';
                

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                $html.= '<tr style="height:100px !important;">
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                            '.$value->id.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->codeEtude.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomDemandeur.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->showinitialPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numCentre.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomBeneficiaire.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->dateVisite.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->natureDepense.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->montant.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->statut.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->creation_date.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_valid.'
                            </td>                      
                        </tr>';
                
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.= '<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.= '</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_validated_ps/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
    }




/**
 * Affiche et generer un fichier pdf contena les informations de Valiées par Labo
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfValedated_labo()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfvaledated_labo".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_valedated_labo/pdf/";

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


           
            $user = json_decode($this->input->post('user',true));
            
            if ($user == "validator") {
                $html= '<p></p>
                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                            '.trans('num_demand') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('demandeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('patient') .'
                            </th>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('initials') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_patient') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_center') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('beneficiaireexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_visit') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nature_of_expense') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('status') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('creation_dateexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('submission_date') .' 
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_of_raise') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_valid') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('labo_comment') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_fact') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('commentary_for_laboexcel') .'
                            </th>
                        </tr>';
                }else{
                    if ($user == "labo") {
                        $html= '<p></p>
                                <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                <tr>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                    '.trans('num_demand') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('study') .'
                                    </th>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('initials') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_patient') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_center') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_visit') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('nature_of_expense') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('amount')  . ' ' . trans('in_euros')  .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('status') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('creation_dateexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('submission_date') .' 
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_of_raise') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_valid') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('labo_comment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('commentary_for_laboexcel') .'
                                    </th>
                                </tr>';
                        }else{
                            if ($user == "checker") {
                                $html= '<p></p>
                                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                        <tr>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                            '.trans('num_demand') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('study') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('demandeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('patient') .'
                                            </th>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('initials') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_patient') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_center') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('beneficiaireexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_visit') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('nature_of_expense') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('status') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('creation_dateexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('submission_date') .' 
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_valid') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('labo_comment') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_fact') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('commentary_for_laboexcel') .'
                                            </th>
                                        </tr>';
                                }else{
                                    $html= '<p></p>
                                            <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                            <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                            <tr>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                                '.trans('num_demand') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('study') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('demandeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('patient') .'
                                                </th>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('initials') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_patient') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_center') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('beneficiaireexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_visit') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('nature_of_expense') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('amount')  . ' ' . trans('in_euros')  .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('status') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('creation_dateexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('submission_date') .' 
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_of_raise') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_valid') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('labo_comment') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_fact') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('commentary_for_laboexcel') .'
                                                </th>
                                            </tr>';
                                }
                        }
                }

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        $lieu = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                if ($user == "validator") {
                    /* Commenter by Faniry debut 10032023 */
                    /* $html.='<tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->id.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->codeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomDemandeur.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->initialPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numCentre.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomBeneficiaire.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->dateVisite.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->natureDepense.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->montant.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->statut.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->creation_date.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_soumission.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_relance.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_validation_labo.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->commentaire_labo.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->num_facture.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->attention_labo.'
                                </td>                      
                            </tr>'; */
                        /* Commenter by Faniry fin 10032023 */



                            /* Ajouter by Faniry debut 10032023 */
                            $dateValidationNow = trans($value->date_validation_labo) ;
                            //echo ' -'. $dateValidationNow .'</br>';
                            $now_date = new DateTime("now");
                            $now_date = $now_date->format('d/m/Y');
                            //echo ' '. $now_date .'</br>';
                            //Extraction des donn�
                            if($dateValidationNow!== null  && $dateValidationNow!=='' ) {
                            
                                list($jour1, $mois1, $annee1) = explode('/', $dateValidationNow);
                                list($jour2, $mois2, $annee2) = explode('/', $now_date);
                                //Calcul des timestamp
                                $timestamp1 = mktime(0,0,0,$mois1,$jour1,$annee1);
                                $timestamp2 = mktime(0,0,0,$mois2,$jour2,$annee2);
                                $nbJours = abs($timestamp2 - $timestamp1)/86400;//(60*60)
                                //echo "Nombre de jours : ".$nbJours.'</br>';
                                if ($nbJours >="14") {
                                    $html.='<tr style="height:100px !important;">
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                '.$value->id.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->codeEtude.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomDemandeur.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->initialPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->numPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->numCentre.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomBeneficiaire.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->dateVisite.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->natureDepense.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->montant.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->statut.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->creation_date.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->date_soumission.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->date_relance.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->date_validation_labo.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->commentaire_labo.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->num_facture.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->attention_labo.'
                                                </td>                      
                                            </tr>';
                                    }else{  
                                        $html.='<tr style="height:100px !important;">
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                    '.$value->id.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->codeEtude.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomDemandeur.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->initialPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numCentre.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomBeneficiaire.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->dateVisite.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->natureDepense.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->montant.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->statut.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->creation_date.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_soumission.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_relance.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_validation_labo.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->commentaire_labo.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->num_facture.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->attention_labo.'
                                                    </td>                      
                                                </tr>';
                                    }
                             }

                            /* Ajouter by Faniry fin 10032023 */

                }else{
                    if ($user == "labo") {
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                        $html.='<tr style="height:100px !important;">
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                    '.$value->id.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->codeEtude.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->initialPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numCentre.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->dateVisite.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->natureDepense.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->montant.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->statut.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->creation_date.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_soumission.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$relance.'
                                    </td>  
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_validation_labo.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->attention_labo.'
                                    </td>                      
                                </tr>';
                    }else{
                        if ($user=="checker") {
                             /* Commenter by Faniry debut 10032023 */
                            /* $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_validation_labo.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->num_facture.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>'; */
                                     /* Commenter by Faniry fin 10032023 */

                            /* Ajouter by Faniry debut 10032023 */
                            $dateValidationNow = trans($value->date_validation_labo) ;
                            //echo ' -'. $dateValidationNow .'</br>';
                            $now_date = new DateTime("now");
                            $now_date = $now_date->format('d/m/Y');
                            //echo ' '. $now_date .'</br>';
                            //Extraction des donn�
                            if($dateValidationNow!== null  && $dateValidationNow!=='' ) {
                            
                                list($jour1, $mois1, $annee1) = explode('/', $dateValidationNow);
                                list($jour2, $mois2, $annee2) = explode('/', $now_date);
                                //Calcul des timestamp
                                $timestamp1 = mktime(0,0,0,$mois1,$jour1,$annee1);
                                $timestamp2 = mktime(0,0,0,$mois2,$jour2,$annee2);
                                $nbJours = abs($timestamp2 - $timestamp1)/86400;//(60*60)
                                //echo "Nombre de jours : ".$nbJours.'</br>';
                                if ($nbJours >="14") {
                                            $html.='<tr style="height:100px !important;">
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                        '.$value->id.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->codeEtude.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomDemandeur.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->initialPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numCentre.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomBeneficiaire.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->dateVisite.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->natureDepense.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->montant.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->statut.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->creation_date.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->date_soumission.'
                                                        </td>  
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->date_validation_labo.'
                                                        </td>  
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->commentaire_labo.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->num_facture.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->attention_labo.'
                                                        </td>                      
                                                    </tr>';
                                    }else{  
                                        $html.='<tr style="height:100px !important;">
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                    '.$value->id.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->codeEtude.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomDemandeur.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->initialPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numCentre.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomBeneficiaire.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->dateVisite.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->natureDepense.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->montant.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->statut.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->creation_date.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_soumission.'
                                                    </td>  
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_validation_labo.'
                                                    </td>  
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->commentaire_labo.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->num_facture.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->attention_labo.'
                                                    </td>                      
                                                </tr>';
                                    }
                             }    
                             /* Ajouter by Faniry fin 10032023 */

                        }else{
                                $relance="";
                                foreach ($value->date_relance as $key => $val) {
                                    if ($relance!="") {
                                        $relance.="\n"."-".$val;
                                    }else{
                                        $relance.="-".$val;
                                    }; 
                                }
                                /* Commenter by Faniry debut 10032023 */
                                /* $html.='<tr style="height:100px !important;">
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                '.$value->id.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->codeEtude.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomDemandeur.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->initialPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->numPatient.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->numCentre.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->nomBeneficiaire.'
                                                </td>
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->dateVisite.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->natureDepense.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->montant.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->statut.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->creation_date.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->date_soumission.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$relance.'
                                                </td>  
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->commentaire_labo.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->date_validation_labo.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->num_facture.'
                                                </td> 
                                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                '.$value->attention_labo.'
                                                </td>                      
                                            </tr>'; */
                                        /* Commenter by Faniry fin 10032023 */

                                        /* Ajouter by Faniry debut 10032023 */
                                $dateValidationNow = trans($value->date_validation_labo) ;
								//echo ' -'. $dateValidationNow .'</br>';
								$now_date = new DateTime("now");
								$now_date = $now_date->format('d/m/Y');
								//echo ' '. $now_date .'</br>';
								//Extraction des donn�
                                if($dateValidationNow!== null  && $dateValidationNow!=='' ) {
								
									list($jour1, $mois1, $annee1) = explode('/', $dateValidationNow);
									list($jour2, $mois2, $annee2) = explode('/', $now_date);
									//Calcul des timestamp
									$timestamp1 = mktime(0,0,0,$mois1,$jour1,$annee1);
									$timestamp2 = mktime(0,0,0,$mois2,$jour2,$annee2);
									$nbJours = abs($timestamp2 - $timestamp1)/86400;//(60*60)
									//echo "Nombre de jours : ".$nbJours.'</br>';
									if ($nbJours >="14") {
                                                $html.='<tr style="height:100px !important;">
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                    '.$value->id.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->codeEtude.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomDemandeur.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->initialPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numPatient.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->numCentre.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->nomBeneficiaire.'
                                                    </td>
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->dateVisite.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->natureDepense.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->montant.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->statut.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->creation_date.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_soumission.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$relance.'
                                                    </td>  
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->commentaire_labo.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->date_validation_labo.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->num_facture.'
                                                    </td> 
                                                    <td style="text-align: center;font-size:8px; color:red;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                    '.$value->attention_labo.'
                                                    </td>                      
                                                </tr>';
										}else{  
											$html.='<tr style="height:100px !important;">
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                                        '.$value->id.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->codeEtude.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomDemandeur.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->initialPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numPatient.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->numCentre.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->nomBeneficiaire.'
                                                        </td>
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->dateVisite.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->natureDepense.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->montant.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->statut.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->creation_date.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->date_soumission.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$relance.'
                                                        </td>  
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->commentaire_labo.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->date_validation_labo.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->num_facture.'
                                                        </td> 
                                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                                        '.$value->attention_labo.'
                                                        </td>                      
                                                    </tr>';
										}
								 }
                                 /* Ajouter by Faniry fin 10032023 */
    
                        }
                    }
                }
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_valedated_labo/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
     
    }  



/**
 * Affiche et generer un fichier pdf contena les informations de Remboursées
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfPaid()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfpaid".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_paid/pdf/";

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


           
            $user = json_decode($this->input->post('user',true));
            
            if ($user == "validator") {
                $html= '<p></p>
                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                            '.trans('num_demand') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('demandeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('patient') .'
                            </th>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('initials') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_patient') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_center') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('beneficiaireexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_visit') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nature_of_expense') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('status') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('creation_dateexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_saisi_payment') .' 
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_reelle_paiementexcel') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_fact') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('commentary_for_laboexcel') .'
                            </th>
                        </tr>';
                }else{
                    if ($user == "labo") {
                        $html= '<p></p>
                                <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                <tr>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                    '.trans('num_demand') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('study') .'
                                    </th>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('initials') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_patient') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_center') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_visit') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('nature_of_expense').'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('amount')  . ' ' . trans('in_euros')  .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('status') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('creation_dateexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('submission_date') .' 
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_of_raise') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_valid') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_saisi_payment') .' 
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_reelle_paiementexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('labo_comment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('commentary_for_laboexcel') .'
                                    </th>
                                </tr>';
                        }else{
                            if ($user == "checker") {
                                $html= '<p></p>
                                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                        <tr>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                            '.trans('num_demand') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('study') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('demandeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('patient') .'
                                            </th>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('initials') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_patient') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_center') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('beneficiaireexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_visit') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('nature_of_expense') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('status') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('creation_dateexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_saisi_payment') .' 
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_reelle_paiementexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_fact') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('commentary_for_laboexcel') .'
                                            </th>
                                        </tr>';
                                }else{
                                    $html= '<p></p>
                                            <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                            <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                            <tr>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                                '.trans('num_demand') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('study') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('demandeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('patient') .'
                                                </th>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('initials') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_patient') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_center') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('beneficiaireexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_visit') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('nature_of_expense') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('amount')  . ' ' . trans('in_euros')  .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('status') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('creation_dateexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('submission_date') .' 
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_of_raise') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_valid') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_saisi_payment') .' 
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_reelle_paiementexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('labo_comment') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('ComentateurPayeur') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_fact') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('commentary_for_laboexcel') .'
                                                </th>
                                            </tr>';
                                }
                        }
                }

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        $lieu = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                if ($user == "validator") {
                    $html.='<tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->id.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->codeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomDemandeur.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->initialPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numCentre.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomBeneficiaire.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->dateVisite.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->natureDepense.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->montant.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->statut.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->creation_date.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_saisie_p.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_reelle_p.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->num_facture.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->attention_labo.'
                                </td>                     
                            </tr>';
                }else{
                    if ($user == "labo") {
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                        $html.='<tr style="height:100px !important;">
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                    '.$value->id.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->codeEtude.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->initialPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numCentre.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->dateVisite.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->natureDepense.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->montant.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->statut.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->creation_date.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_soumission.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$relance.'
                                    </td>  
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_validation_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_saisie_p.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_reelle_p.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->attention_labo.'
                                    </td>                      
                                </tr>';
                    }else{
                        if ($user=="checker") {
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_saisie_p.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_reelle_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->num_facture.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }else{
                             $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }; 
                            }
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$relance.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_validation_labo.'
                                        </td>   
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_saisie_p.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_reelle_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_p.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->num_facture.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }
                    }
                }
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_paid/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
     
    }  


    /**
     * Affiche et generer un fichier pdf contena les informations de Refusées
     * @author Faniry
     * @version 1.1.3
     */
    public function extractPdfRejected()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfRejected".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_rejected/pdf/";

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


           
            $user = json_decode($this->input->post('user',true));
            
            if ($user == "validator") {
                $html= '<p></p>
                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                            '.trans('num_demand') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('demandeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('patient') .'
                            </th>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('initials') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_patient') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_center') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('beneficiaireexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_visit') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nature_of_expense') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('status') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('creation_dateexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('refund_date') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('commentary_for_laboexcel') .'
                            </th>
                        </tr>';
                }else{
                    if ($user == "labo") {
                        $html= '<p></p>
                                <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                <tr>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                    '.trans('num_demand') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('study') .'
                                    </th>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('initials') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_patient') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_center') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_visit') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('nature_of_expense').'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('amount')  . ' ' . trans('in_euros')  .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('status') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('creation_dateexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('submission_date') .' 
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_of_raise') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_valid') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('refund_date') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('labo_comment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('commentary_for_laboexcel') .'
                                    </th>
                                </tr>';
                        }else{
                            if ($user == "checker") {
                                $html= '<p></p>
                                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                        <tr>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                            '.trans('num_demand') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('study') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('demandeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('patient') .'
                                            </th>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('initials') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_patient') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_center') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('beneficiaireexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_visit') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('nature_of_expense') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('status') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('creation_dateexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('refund_date') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('commentary_for_laboexcel') .'
                                            </th>
                                        </tr>';
                                }else{
                                    $html= '<p></p>
                                            <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                            <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                            <tr>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                                '.trans('num_demand') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('study') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('demandeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('patient') .'
                                                </th>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('initials') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_patient') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_center') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('beneficiaireexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_visit') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('nature_of_expense') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('amount')  . ' ' . trans('in_euros')  .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('status') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('creation_dateexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('submission_date') .' 
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_of_raise') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_valid') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('refund_date') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('labo_comment') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('ComentateurPayeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('commentary_for_laboexcel') .'
                                                </th>
                                            </tr>';
                                }
                        }
                }

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        $lieu = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                if ($user == "validator") {
                    $html.='<tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->id.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->codeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomDemandeur.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->initialPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numCentre.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomBeneficiaire.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->dateVisite.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->natureDepense.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->montant.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->statut.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->creation_date.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_dernier_statu.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->attention_labo.'
                                </td>                     
                            </tr>';
                }else{
                    if ($user == "labo") {
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                        $html.='<tr style="height:100px !important;">
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                    '.$value->id.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->codeEtude.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->initialPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numCentre.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->dateVisite.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->natureDepense.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->montant.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->statut.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->creation_date.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_soumission.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$relance.'
                                    </td>  
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_validation_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_dernier_statu.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_labo.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->attention_labo.'
                                    </td>                      
                                </tr>';
                    }else{
                        if ($user=="checker") {
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_statu.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }else{
                             $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }; 
                            }
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$relance.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_validation_labo.'
                                        </td>   
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_statu.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_p.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }
                    }
                }
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_rejected/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
     
    }  
    

/**
 * Affiche et generer un fichier pdf contena les informations de Tous
 * @author Faniry
 * @version 1.1.3
 */
    public function extractPdfToutes()
    {
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
        
        

        if ($this->session->userdata('isUserLoggedIn')) {
            // Include the main TCPDF library (search for installation path).
            $this->load->helper('pdf_helper');

            $pdfName = "Reporting_pdfToutes".time().".pdf" ;
            $directoryName = dirname(__FILE__) ."/../../export_toutes/pdf/";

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


           
            $user = json_decode($this->input->post('user',true));
            
            if ($user == "validator") {
                $html= '<p></p>
                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                        <tr>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                            '.trans('num_demand') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('demandeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('patient') .'
                            </th>
                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('initials') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_patient') .'
                            </th>
                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('num_center') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('beneficiaireexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_visit') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nature_of_expense') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('status') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('creation_dateexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('submission_date') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_of_raise') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_valid') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_saisi_payment') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('date_reelle_paiementexcel') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('refund_date') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('statut_date') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('labo_comment') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('ComentateurPayeur') .'
                            </th>
                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('commentary_for_laboexcel').'
                            </th>
                        </tr>';
                }else{
                    if ($user == "labo") {
                        $html= '<p></p>
                                <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                <tr>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                    '.trans('num_demand') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('study') .'
                                    </th>
                                    <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('initials') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_patient') .'
                                    </th>
                                    <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('num_center') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_visit') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('nature_of_expense') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('amount')  . ' ' . trans('in_euros')  .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('status') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('creation_dateexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('submission_date') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_of_raise') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_valid') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_saisi_payment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('date_reelle_paiementexcel') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('refund_date') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('statut_date') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('labo_comment') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('ComentateurPayeur') .'
                                    </th>
                                    <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                    '.trans('commentary_for_laboexcel') .'
                                    </th>
                                </tr>';
                        }else{
                            if ($user == "checker") {
                                $html= '<p></p>
                                        <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                        <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                        <tr> 
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                            '.trans('num_demand') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('study') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('demandeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('patient') .'
                                            </th>
                                            <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('initials') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_patient') .'
                                            </th>
                                            <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('num_center') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('beneficiaireexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_visit') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('nature_of_expense') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('amount')  . ' ' . trans('in_euros')  .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('status') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('creation_dateexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('submission_date') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_valid') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_saisi_payment') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('date_reelle_paiementexcel') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('refund_date') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('statut_date') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('labo_comment') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('ComentateurPayeur') .'
                                            </th>
                                            <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                            '.trans('commentary_for_laboexcel') .'
                                            </th>
                                        </tr>';
                                }else{
                                    $html= '<p></p>
                                            <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                                            <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                                            <tr>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                                                '.trans('num_demand') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('study') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('demandeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('patient') .'
                                                </th>
                                                <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('initials') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_patient') .'
                                                </th>
                                                <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('num_center') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('beneficiaireexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_visit') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('nature_of_expense') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('amount')  . ' ' . trans('in_euros')  .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('status') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('creation_dateexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('submission_date') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_of_raise') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_valid') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_saisi_payment') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('date_reelle_paiementexcel') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('refund_date') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('statut_date') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('labo_comment') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('ComentateurPayeur') .'
                                                </th>
                                                <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                                                '.trans('commentary_for_laboexcel') .'
                                                </th>
                                            </tr>';
                                }
                        }
                }

        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        $lieu = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                if ($user == "validator") {
                    $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                    $html.='<tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->id.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->codeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomDemandeur.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->initialPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numPatient.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->numCentre.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nomBeneficiaire.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->dateVisite.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->natureDepense.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->montant.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->statut.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->creation_date.'
                                </td> 
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_soumission.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$relance.'
                                </td>   
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_validation_labo.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_saisie_p.'
                                </td>  
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_reelle_p.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_dernier_refu.'
                                </td>    
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->date_dernier_statu.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->commentaire_labo.'
                                </td>  
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->commentaire_p.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->attention_labo.'
                                </td>                    
                            </tr>';
                }else{
                    if ($user == "labo") {
                        $relance="";
                        foreach ($value->date_relance as $key => $val) {
                            if ($relance!="") {
                                $relance.="\n"."-".$val;
                            }else{
                                $relance.="-".$val;
                            }
                        }
                        $html.='<tr style="height:100px !important;">
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                    '.$value->id.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->codeEtude.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->initialPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numPatient.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->numCentre.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->dateVisite.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->natureDepense.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->montant.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->statut.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->creation_date.'
                                    </td> 
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_soumission.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$relance.'
                                    </td>   
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_validation_labo.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_saisie_p.'
                                    </td>  
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_reelle_p.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_dernier_refu.'
                                    </td>    
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->date_dernier_statu.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_labo.'
                                    </td>  
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->commentaire_p.'
                                    </td>
                                    <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                    '.$value->attention_labo.'
                                    </td>                      
                                </tr>';
                    }else{
                        if ($user=="checker") {
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_validation_labo.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_saisie_p.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_reelle_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_refu.'
                                        </td>    
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_statu.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                      
                                    </tr>';
                        }else{
                             $relance="";
                            foreach ($value->date_relance as $key => $val) {
                                if ($relance!="") {
                                    $relance.="\n"."-".$val;
                                }else{
                                    $relance.="-".$val;
                                }; 
                            }
                            $html.='<tr style="height:100px !important;">
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                        '.$value->id.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->codeEtude.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomDemandeur.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->initialPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numPatient.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->numCentre.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->nomBeneficiaire.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->dateVisite.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->natureDepense.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->montant.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->statut.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->creation_date.'
                                        </td> 
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_soumission.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$relance.'
                                        </td>   
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_validation_labo.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_saisie_p.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_reelle_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_refu.'
                                        </td>    
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->date_dernier_statu.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_labo.'
                                        </td>  
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->commentaire_p.'
                                        </td>
                                        <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                        '.$value->attention_labo.'
                                        </td>                     
                                    </tr>';
                        }
                    }
                }
                $montant = $montant + floatval($value->montant);
                $montantTotal = $montantTotal + floatval($value->montant);
            }
        }
        $html.='<tr style="height:100px !important;">
                    <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                        '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                    </td>
                </tr>';
        $html.='</table>';

            
        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, false, true, false, '');

        // reset pointer to the last page
        $pdf->lastPage();
            
        $pdf->Output(dirname(__FILE__)."/../../export_toutes/pdf/".$pdfName, "F");

        echo $pdfName;


        //============================================================+
        // END OF FILE
        //============================================================+ 

           
        }else{
    
            redirect('users/login');
       
        }
     

} 
  


    /**
 * Affiche et generer un fichier pdf contena les informations de l'etude
 * @author Bruce
 * @version 1.1.3
 */
public function extractPdfEtude()
{
    if ($this->session->userdata('isUserLoggedIn')) {
        $this->load->helper('pdf_helper');
        //$this->load->view('patients/FormulairePDF/budgetpdf');      
        // Include the main TCPDF library (search for installation path).
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
        require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');

        $pdfName = 'Remboursement-patient-' . time() . '.pdf';
          
        set_time_limit(0);
		    ini_set ('memory_limit', '80000M');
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
        $pdf->SetMargins(10,15,10,false);
        //$pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(10);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/../lang/eng.php')) {
            require_once(dirname(__FILE__).'/../lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // ---------------------------------------------------------

        // set font
        $pdf->SetFont('dejavusans', '', 10);
        //$pdf->SetAutoPageBreak(TRUE, 15);
        // add a page
        $pdf->AddPage();

        $adresse= trans('adresse_pdf') ;//"PHARMASPECIFIC - Remboursement Patient";

        $adresse1= "Parc Descartes Nobel, 23 rue Nobel,77420 champs sur marne - France";
        $infos0 = trans('infos0_pdf') ;
        $infos = trans('infos_pdf') ;
        $infos1 = trans('infos1_pdf') ;
        
     
        $html = '<p></p>
                <p style="text-align: center;font-size:9px;margin-top: 20px">PHARMASPECIFIC</p>
                <table border="0" cellspacing="1" cellpadding="4" width="100%" style="font-family:Helvetica;width:100% ">
                    <tr>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('code') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('etude') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.'Labo'.'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.'Email labo' .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nometprenom') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('monnaie') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('affiche_initial') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('cout_fixeKmexcel') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('cout_VPkmexcel') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('pays') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('taskOrder') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('dateTaskOrder') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('changeOrderTotal') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('dateChangeOrderDernier') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('purchaseOrder') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('datePurchaseOrder') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('billCode') .'
                        </th>
                        <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('dateBillCode') .'
                        </th>
                    </tr>';
        $groupe = array();
        $groupe = json_decode($this->input->post('data'));
        if (is_array($groupe) || is_object($groupe))
        {
            foreach ($groupe as $value) {
                $email="";
                    foreach ($value->email as $key => $val) {
                        if ($email!="") {
                                $email.="\n"."-".$val;
                        }else{
                            $datemai=$value->email;
                                if (count($datemai)>1) {
                                    $email.="-".$val;
                                }else{
                                    $email.=$val;
                                }
                        }
                    }
                $nometprenom="";
                    foreach ($value->nometprenom as $key => $val) {
                        if ($nometprenom!="") {
                            $nometprenom.="\n"."-".$val;
                        }else{
                            $datcur=$value->nometprenom;
                            if (count($datcur)>1) {
                                $nometprenom.="-".$val;
                            }else{
                                $nometprenom.=$val;
                            }
                        }
                    }
                $html.='
                        <tr style="height:100px !important;">
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                            '.$value->code.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->etude.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->labo.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$email.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$nometprenom.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->monnaie.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->initial.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->coutfixe.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->coutparkm.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->pays.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->contrat.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_contrat.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->amendement.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_amendement.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->purchase.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_purchase.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->bill.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->date_bill.'
                            </td>
                        </tr>';
            }
        }
        
        $html.= '</table>';

        //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
        //$pdf->setCellPadding(10);
        $pdf->writeHTML($html, true, true, true, false, '');
        
        //$pdf->writeHTMLCell(0,0,10,5,$html,0,1,0, false, '', false);

        // reset pointer to the last page
        $pdf->lastPage();
        
        $pdf->Output(dirname(__FILE__) ."/../../export_temporaire/pdf/".$pdfName, "F");

        $result=array(
            'status'=>true,
            'name'=>$pdfName,
            'filePathParent'=>"export_temporaire",
            'filePathChild'=>"pdf"
        );
       
        $this->output->set_content_type('application/json')->set_output(json_encode($result));


        //============================================================+
        // END OF FILE
        //============================================================+
    }else{
    
        redirect('users/login');
   
    }
     
}

/**
 * Affiche et generer un fichier pdf contena les informations de l'Audit trail
 * @author Faniry
 * @version 1.1.3
 */
public function extractPdfAudit()
{
    require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_config_alt.php');
    require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf.php');
    require_once(dirname(__FILE__) .'/../views/patients/FormulairePDF/tcpdf_import.php');
    
    

    if ($this->session->userdata('isUserLoggedIn')) {
        // Include the main TCPDF library (search for installation path).
        $this->load->helper('pdf_helper');

        $pdfName = "Reporting_pdfAudit".time().".pdf" ;
        $directoryName = dirname(__FILE__) ."/../../export_audit/pdf/";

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


        $html= '<p></p>
                    <p style="text-align: center;font-size:9px;margin-top: 20px">Pharmaspecific | Remboursement patients</p>
                    <table border="0" cellspacing0"1" cellpadding="4" width="100%" style="font-family:Helvetica">
                    <tr>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white " >
                        '.trans('num_demand') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('study') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('demandeur') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('patient') .'
                        </th>
                        <th  style="text-align: left;width:50px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('initials') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_patient') .'
                        </th>
                        <th  style="text-align: left;width:60px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('num_center') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('beneficiaireexcel') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('date_visit') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('nature_of_expense') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('amount')  . ' ' . trans('in_euros')  .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('status') .'
                        </th>
                        <th  style="text-align: left;width:80px;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                        '.trans('creation_dateexcel') .'
                        </th>
                    </tr>';
            
        $demande = array();
        $demande = json_decode($this->input->post('data'));
        $devise = $this->input->post('devise');
        $montantTotal = 0;
        if (is_array($demande) || is_object($demande))
        { 
            $montant=0;
            foreach ($demande as $key => $value)
            { 
                $html.='<tr style="height:100px !important;">
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                            '.$value->id.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->codeEtude.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomDemandeur.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->initialPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numPatient.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->numCentre.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->nomBeneficiaire.'
                            </td>
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->dateVisite.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->natureDepense.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->montant.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->statut.'
                            </td> 
                            <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                            '.$value->creation_date.'
                            </td>               
                        </tr>';
                }
            
            $montant = $montant + floatval($value->montant);
            $montantTotal = $montantTotal + floatval($value->montant);
        }
    
    
    $html.='<tr style="height:100px !important;">
                <td colspan="22" style="padding:10px !important;text-align: left;font-size:9px; color:white;background-color:rgb(27, 58, 77);border-bottom: 0.5px solid #ccc;">
                    '.trans('total_amount_select_excel') .': '.$montantTotal.' '.$devise.'
                </td>
            </tr>';
    $html.='</table>';

        
    //$pdf->Image($out_img, 15, 140, 75, 113, 'PDF', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
    //$pdf->setCellPadding(10);
    $pdf->writeHTML($html, true, false, true, false, '');

    // reset pointer to the last page
    $pdf->lastPage();
        
    $pdf->Output(dirname(__FILE__)."/../../export_audit/pdf/".$pdfName, "F");

    echo $pdfName;


    //============================================================+
    // END OF FILE
    //============================================================+ 

       
    }else{

        redirect('users/login');
   
    }
 
} 



}