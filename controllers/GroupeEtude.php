<?php
use phpDocumentor\Reflection\Types\String_;
defined('BASEPATH') OR exit('No direct script access allowed');
require dirname(__FILE__) .'/../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class GroupeEtude extends CI_Controller {
    /**
     *  Construteur de la classe Legal
     *  Chargement de tous les models utiliser
     *  @author Bruce
     *  @version 1.1.4C
     */
    
    public function __Construct()
    {
        parent::__construct();
        $this->load->model('groupeEtudeModel');
        $this->load->model('etude');
        $this->load->model('user');
        $this->load->model('objetAvanceModel');
        $this->load->model('objetPrestationModel');
    }
    
    /**
     *  dashboard groupe
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function groupe_etude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data = array();
            $data['active_page'] = 'clients';
            $users = $this->user->getRows(array('id' => $this->session->userdata('userId')));
            $data['user'] = $users;
            $resulteGroupe = $this->groupeEtudeModel->findAllGroupe();
            $dataGroupe = array();
            if ($resulteGroupe){
                foreach ($resulteGroupe as $key => $value){
                    $etudes = $this->etude->findById_groupe_etude($value->id);
                    $objetAvance = $this->objetAvanceModel->findById_groupe_etude($value->id);
                    //$objetPrestation = $this->objetPrestationModel->findById_groupe_etude($value->id);
                    $dataGroupe[$key]['id'] = $value->id;
                    $dataGroupe[$key]['nom'] = $value->nom;
                    $dataGroupe[$key]['etudes'] = $etudes;
                    $dataGroupe[$key]['objetAvance'] = $objetAvance;
                    //$dataGroupe[$key]['objetPrestation'] = $objetPrestation;
                }

            }
            $data['groupe']= $dataGroupe;
            $this->load->view("dashboard/groupeEtude",$data);
        }else{
            redirect('users/login');
        }
    }
    /**
     *  view ajout groupe
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function ajoutGroupe_etude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $data['etude'] = $this->etude->findAllEtude();
            $this->load->view("dashboard/ajoutGroupe_etude",$data);
        }else{
            redirect('users/login');
        }
    }
    
    /**
     *  creation groupe
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function creationGroupe_etude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $nom_groupe = $this->input->post('nom_groupe');
            if ($nom_groupe!="") {
                $dataDoublon = $this->groupeEtudeModel->checkDoublonGroupe(strtolower($nom_groupe));
                if (!empty($dataDoublon)) {
                    $response=array('result'=> false,
                        'nom_groupe'=> true,
                        'doublon'=> true
                    );
                    echo json_encode($response);
                }else{
                    $dataGR=array('nom_groupe'=> $nom_groupe);
                    $data = $this->groupeEtudeModel->addGroupe($dataGR);
                    if ($data) {
                        $response=array('result'=> true,
                            'nom_groupe'=> true,
                            'doublon'=> false,
                            'id_groupe'=> $data
                        );
                       echo json_encode($response);
                    }else{
                        $response=array('result'=> false,
                            'nom_groupe'=> true,
                            'doublon'=> false,
                            'id_groupe'=> 0
                        );
                        echo json_encode($response);
                    }
                }
            }else{
                $response=array('result'=> false,
                            'nom_groupe'=> false,
                            'doublon'=> false,
                            'id_groupe'=> 0
                        );
               echo json_encode($response);
            }
           
        }
    }
    
    /**
     *  creation groupe d'etude
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function creationEtude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $idEtude = $this->input->post('idEtude');
            $idGroupe = $this->input->post('idGroupe');
            if ($idEtude!="") {
                $dataDoublon = $this->groupeEtudeModel->checkDoublonEtude($idEtude);
                
                if (!empty($dataDoublon)) {
                    $response=array('result'=> false,
                                    'doublon'=> true,
                                    'etude'=> true,
                                    'idEtude'=> $data
                        );
                        echo json_encode($response);
                }else{
                    $data = $this->groupeEtudeModel->updateEtude($idEtude,$idGroupe);
                    if ($data) {
                        $response=array('result'=> true,
                                        'doublon'=> false,
                                        'etude'=> true,
                                        'idEtude'=> $data,
                                        'etudeid'=> $idEtude,
                                        'idGroupe'=> $idGroupe,
                        );
                        echo json_encode($response);
                    }else{
                        $response=array('result'=> false,
                                        'doublon'=> false,
                                        'etude'=> true,
                                        'idEtude'=> 0
                        );
                        echo json_encode($response);
                    }
                }
                
            }else{
                $response=array('result'=> false,
                                'doublon'=> false,
                                'etude'=> false,
                            'idEtude'=> null
                );
               echo json_encode($response);
            }
           
        }
    }
    /**
     *  Suppression groupe d'etude
     *  @author Bruce
     *  @version 2.0.1
     */
    public function supprimerEtude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
           
            $idEtude = $this->input->post('idEtude');
            $res =$this->groupeEtudeModel->supprimerGroupeEtude($idEtude);
            if($res!=null) {
                $response=array('result'=> true);
                echo json_encode($response);
            }else{

                $response=array('result'=> false);
                echo json_encode($response);
            }
        }
    }
    
    /**
     * Creation objet avance
     *  @author Bruce
     *  @version 2.0.1
     */
	public function creationObjetAvance()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $objet = $this->input->post('objet');
            $idGroupe = $this->input->post('idGroupe');
            if ($objet!="") {
                $dataDoublon = $this->objetAvanceModel->checkDoublonObjetAvance($objet);
                
                if (!empty($dataDoublon)) {
                    $response=array('result'=> false,
                                    'doublon'=> true,
                                    'objet'=> true,
                                    'idObjet'=> 0
                        );
                        echo json_encode($response);
                }else{
                    $data=array('objet'=> $objet,
                                'id_groupe_etude'=> $idGroupe
                        );
                    $id_avance = $this->objetAvanceModel->addObjetAvance($data);
                    if ($id_avance) {
                        $response=array('result'=> true,
                                        'doublon'=> false,
                                        'objet'=> true,
                                        'idObjet'=> $id_avance
                        );
                        echo json_encode($response);
                    }else{
                        $response=array('result'=> false,
                                        'doublon'=> false,
                                        'objet'=> true,
                                        'idObjet'=> $id_avance
                        );
                        echo json_encode($response);
                    }
                }
                
            }else{
                $response=array('result'=> false,
                                'doublon'=> false,
                                'objet'=> false,
                                'idObjet'=> null
                );
               echo json_encode($response);
            }
           
        }
    }

    /**
     *  Suppression objet avance
     *  @author Bruce
     *  @version 2.0.1
     */
    public function supprimerAvance()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
           
            $idAvance = $this->input->post('idAvance');
            $res =$this->objetAvanceModel->supprimerAvance($idAvance);
           
            if($res!=null) {
                $response=array('result'=> true);
                echo json_encode($response);
            }else{

                $response=array('result'=> false,
                    'id'=> $this->input->post('idAvance'),
                );
                echo json_encode($response);
            }
        }
    }
        
    /**
     *  view ajout groupe
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function editGroupe_etude($id=0)
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $data['groupe'] =$this->groupeEtudeModel->getGroupeById($id);
            $data['etude'] = $this->etude->findById_groupe_etude($id);
            $data['objetAvance'] = $this->objetAvanceModel->findById_groupe_etude($id);
           
            $data['etudeAll'] = $this->etude->findAllEtude();
            $this->load->view("dashboard/editGroupe_etude",$data);
           
        }else{
            redirect('users/login');
        }
    }

    
    /**
     *  creation groupe
     *  @author Bruce
     *  @version 1.1.4C
     */
	public function modificationGroupe_etude()
	{
        if ($this->session->userdata('isUserLoggedIn')) {
            $data=array();
            $id_groupe = $this->input->post('id_groupe');
            $nom_groupe = $this->input->post('nom_groupe');
            if ($nom_groupe!="") {
                $dataDoublon = $this->groupeEtudeModel->checkDoublonGroupeById(strtolower($nom_groupe),$id_groupe);
                if (!empty($dataDoublon)) {
                    $response=array('result'=> false,
                        'nom_groupe'=> true,
                        'doublon'=> true
                    );
                    echo json_encode($response);
                }else{
                    $dataGR=array('nom_groupe'=> $nom_groupe);
                    $data = $this->groupeEtudeModel->updateGroupe($dataGR,$id_groupe);
                    if ($data) {
                        $response=array('result'=> true,
                            'nom_groupe'=> true,
                            'doublon'=> false,
                            'id_groupe'=> $data
                        );
                       echo json_encode($response);
                    }else{
                        $response=array('result'=> false,
                            'nom_groupe'=> true,
                            'doublon'=> false,
                            'id_groupe'=> null,
                            '121'=> $dataGR,
                            '1212'=> $id_groupe
                        );
                        echo json_encode($response);
                    }
                }
            }else{
                $response=array('result'=> false,
                            'nom_groupe'=> false,
                            'doublon'=> false,
                            'id_groupe'=>null
                        );
               echo json_encode($response);
            }
           
        }
    }

    /**
     * Affiche et generer un fichier excel contena les informations de l'Acollade
     * @author Bruce
     * @version 1.1.3
     */
    public function extractExcel()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $object->setActiveSheetIndex(0);
            $fileName = 'Remboursement-patient-' . time() . '.xlsx';
            $styleTitre = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        
                ),
            'font' => array
                (
                    'name'  => 'Arial Narrow',
                    'bold'  => true,
                    'size'  => 12
                ),
            'fill' => array(
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => array('rgb' => 'CACCCC')
                )
            );
            
            $stylecontenu = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                )
            );
            $stylefooter = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => '961D7B')
                ),
                'font' => array
                        (
                            'color' => array('rgb' => 'FFFFFF')
                        )
            );
            $stylefooterTotal = array
            (
                'borders' => array
                (
                    'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                ),
            'alignment' => array
                (
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ),
                'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => 'f5ceec')
                ),
                'font' => array
                        (
                             'bold'  => true,
                            'color' => array('rgb' => '4a033a')
                        )
            );
            $table_columns = array(
                trans('nom_groupe') ,
                trans('study') ,
                trans('liste_objet_avance')
            );
            
            $object->getActiveSheet(0)->getColumnDimension('A')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('B')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('C')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('D')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('E')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('F')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('G')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('H')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('I')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('J')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('K')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('L')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('M')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('N')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('O')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('P')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('Q')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('R')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('S')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);//version 1.1.4B 058 Bruce
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:C1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:C1")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->setAutoFilter("A1:C1");
            foreach ($table_columns as $field) {
                $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
                $column ++;
            }
            $groupe = array();
            $groupe = json_decode($this->input->post('data'));
            $ligne =2;

            if (is_array($groupe) || is_object($groupe))
            {
                foreach ($groupe as $value) {
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->nomGroupe);

                    $valuesCodeEtude = array_filter(explode("- ", $value->codeEtude));
                    $formattedValuesCodeEtude = array_map(fn($v) => "- " . $v, $valuesCodeEtude);
                    $cellValueCodeEtude = implode("\n", $formattedValuesCodeEtude);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, " ".$cellValueCodeEtude);
                    $object->getActiveSheet()->getStyle("B".$ligne)->getAlignment()->setWrapText(true);
                    $object->getActiveSheet(0)->getRowDimension(2)->setRowHeight(-1);
                    
                    $valuesObjet = array_filter(explode("- ", $value->objet));
                    $formattedValuesObjet = array_map(fn($v) => "- " . $v, $valuesObjet);
                    $cellValueObjet = implode("\n", $formattedValuesObjet);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, " ".$cellValueObjet);
                    $object->getActiveSheet()->getStyle("C".$ligne)->getAlignment()->setWrapText(true);
                    $object->getActiveSheet(0)->getRowDimension(3)->setRowHeight(-1);
                    
                    
                    $object->getActiveSheet()->getStyle("A".$ligne.":C".$ligne)->applyFromArray($stylecontenu);
                    $ligne ++;
                }
            }
                        
            $object_writer = new Xlsx($object);
            $directoryName = dirname(__FILE__) ."/../../export_temporaire/excel/";
            $filePath = $directoryName. $fileName;
            $object_writer->save($filePath);
                        
            $result=array(
                            'status'=>true,
                            'name'=>$fileName,
                            'filePathParent'=>"export_temporaire",
                            'filePathChild'=>"excel"
                        );
                       
            $this->output->set_content_type('application/json')->set_output(json_encode($result));
            
        }else{
        
            redirect('users/login');
    
        }
    }

    /**
     * Affiche et generer un fichier pdf contena les informations du groupe
     * @author Bruce
     * @version 1.1.3
     */
    public function extractPdf()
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
            $pdf = new TCPDF('P', 'mm', 'A2', true, 'UTF-8', false);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Pharmaspecific Author');

            $pdf->SetTitle('BUDGET PHARMASPECIFIC');
            $pdf->SetSubject('Budget');
            $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

            // disable header and footer
            $pdf->setPrintHeader(true);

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
                            '.trans('nom_groupe') .'
                            </th>
                            <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('study') .'
                            </th>
                            <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('liste_objet_avance') .'
                            </th>
                        </tr>';
            $groupe = array();
            $groupe = json_decode($this->input->post('data'));
            if (is_array($groupe) || is_object($groupe))
            {
                foreach ($groupe as $value) {
                    $valuesCodeEtude = array_filter(explode("- ", $value->codeEtude));
                    $formattedValuesCodeEtude = array_map(fn($v) => "- " . $v, $valuesCodeEtude);
                    $cellValueCodeEtude = implode("<br>", $formattedValuesCodeEtude);

                    $valuesObjet = array_filter(explode("- ", $value->objet));
                    $formattedValuesObjet = array_map(fn($v) => "- " . $v, $valuesObjet);
                    $cellValueObjet = implode("<br>", $formattedValuesObjet);
                    $html.='
                            <tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->nomGroupe.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$cellValueCodeEtude.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$cellValueObjet.'
                                </td>
                            </tr>';
                }
            }
            $html.= '</table>';
            $pdf->writeHTML($html, true, true, true, false, '');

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
}