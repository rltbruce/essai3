<?php
use phpDocumentor\Reflection\Types\String_;
defined('BASEPATH') OR exit('No direct script access allowed');
require dirname(__FILE__) .'/../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class CodePays extends CI_Controller {
    /**
     *  Construteur de la classe Legal
     *  Chargement de tous les models utiliser
     *  @author Faniry
     *  @version 2.2.1
     */
    
    public function __Construct()
    {
        parent::__construct();
        $this->load->model('code_Pays');
        $this->load->model('user');
    }
    
    /**
     *  dashboard 
     *  @author Faniry
     *  @version 2.2.1
     */
	public function code_pays()
	{
        $datacodePays = $this->code_Pays->getAllCodePays();

            if ($this->session->userdata('isUserLoggedIn')) {
                $user = $this->user->getRows(array(
                    'id' => $this->session->userdata('userId')
                ));

                $data['user'] = $user;
                $data['active_page'] = 'code_pays';
                $data['codePay'] = $datacodePays; 

                $this->load->view('dashboard/codepays', $data);
            
        }else{
            redirect('users/login');
        }
    }
    /**
     *  view ajout groupe
     *  @author Faniry
     *  @version 2.2.1
     */
	public function ajoutcodepays()
        {
         if (isset($_POST) && ! empty($_POST)) {
             unset($_POST["formSubmit"]);
             $query = $this->input->get("query");

             $symbole_RIB = $this->input->post('symbole_RIB');
             $nombre_RIB = $this->input->post('nombre_RIB');
             $nombre_BIC = $this->input->post('nombre_BIC');
             $nombre_Tel = $this->input->post('nombre_Tel');
 
             $con['returnType'] = 'single';
             $con['conditions'] = array(
                'symbole_RIB' => $symbole_RIB,
             );
             $checkcodepays = $this->code_Pays->getDoublon($con);
 
             $status_msg = array(
                 'msg' => "",
             );
             if ($checkcodepays) {
 
                 $status_msg = array(
                     'msg' => "|" . trans('Code pays')  . " " . trans('exist_base'),
                 );
             } else {
                 $this->code_Pays->insertDatas($_POST);

                 $status_msg = array(
                     'msg' => "|" . trans('ajout_codepays'),
                 );
             }
 
             $this->session->set_flashdata('status_msg', $status_msg);
             redirect("codePays/code_pays");

            }
            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['active_page'] = 'ajoutcodepays';
            $this->load->view('dashboard/newcodepays', $data);
        }
    
        /**
         * Modification d'une nature : onglet Modification nature
         * @author Faniry
         * @version 2.2.1
         */


        public function modifiercodepays($id = 0)
        {
            if (isset($_POST) && ! empty($_POST)) {
                unset($_POST["formSubmit"]);

                $symbole_RIB = $this->input->post('symbole_RIB');
                $nombre_RIB = $this->input->post('nombre_RIB');
                $nombre_BIC = $this->input->post('nombre_BIC');
                $nombre_Tel = $this->input->post('nombre_Tel');

                // Vérification du doublon pour le champ 'code' (en excluant l'ID actuel)
                $checkcodepays = $this->code_Pays->checkDoubloncodepaysById($symbole_RIB, $id);

                $status_msg = array(
                    'msg' => "",
                );
                // Si un doublon est trouvé
                if ($checkcodepays) {
                    $status_msg = array(
                        'msg' => '<span style="color: red;">' . "|" . trans(' Symbole de RIB ') . " " . trans('exist_base'),
                    );
                } else {
                    // Si pas de doublon, on met à jour les données
                    $dataUpdates = array(
                        'symbole_RIB' => $symbole_RIB,
                        'nombre_RIB' => $nombre_RIB,
                        'nombre_BIC' => $nombre_BIC,
                        'nombre_Tel' => $nombre_Tel,
                    );

                    $this->code_Pays->editDatas($id, $dataUpdates);
                    
                    $status_msg = array(
                        'msg' => "|" . trans('modif_nature') . " " . trans('est un succès'),
                    );
                    
                }

                // Enregistrer le message dans la session
                $this->session->set_flashdata('status_msg', $status_msg);
                redirect("codePays/code_pays");
            }

            $user = $this->user->getRows(array(
                'id' => $this->session->userdata('userId')
            ));
            $data['user'] = $user;
            $data['active_page'] = 'editcodepays';
            $data['codepay'] = $this->code_Pays->getAllCodePays();
            $data['codepays'] = $this->code_Pays->getById($id);

            $this->load->view('dashboard/editcodepays', $data);
        }

    /**
     * Affiche et generer un fichier excel contena les informations de l'Acollade
     * @author Faniry
     * @version 2.2.1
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
                trans('symboleRib') ,
                trans('nombre_Rib') ,
                trans('nombre_Bic') ,
                trans('nombre_Phone')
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
            $object->getActiveSheet(0)->getColumnDimension('T')->setWidth(30);
            $object->getActiveSheet(0)->getColumnDimension('U')->setWidth(30);
            $column = 1;
            
            $object->getActiveSheet(0)->getStyle("A1:D1")->applyFromArray($styleTitre);
            $object->getActiveSheet(0)->getStyle("A1:D1")->getAlignment()->setWrapText(true);
            $object->getActiveSheet(0)->setAutoFilter("A1:D1");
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
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $value->symboleRib);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $value->nombre_Rib);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $value->nombre_Bic);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $value->nombre_Phone);
                    
                    
                    $object->getActiveSheet()->getStyle("A".$ligne.":D".$ligne)->applyFromArray($stylecontenu);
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
     * @author Faniry
     * @version 2.2.1
     */
    public function extractPdf()
    {
        if ($this->session->userdata('isUserLoggedIn')) {
            $this->load->helper('pdf_helper');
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
                            '.trans('symboleRib') .'
                            </th>
                            <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nombre_Rib') .'
                            </th>
                            <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nombre_Bic') .'
                            </th>
                            <th  style="text-align: left;font-size:8px; color:white;background-color:rgb(27, 58, 77);border-left:1px solid white" >
                            '.trans('nombre_Phone') .'
                            </th>
                        </tr>';
            $groupe = array();
            $groupe = json_decode($this->input->post('data'));
            if (is_array($groupe) || is_object($groupe))
            {
                foreach ($groupe as $value) {
                    $html.='
                            <tr style="height:100px !important;">
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;">
                                '.$value->symboleRib.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nombre_Rib.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nombre_Bic.'
                                </td>
                                <td style="text-align: center;font-size:8px; color:black;background-color:rgb(240, 240, 240);border-bottom: 0.5px solid #ccc;" >
                                '.$value->nombre_Phone.'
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