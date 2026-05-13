<?php
use phpDocumentor\Reflection\Types\String_;

if (! defined('BASEPATH'))
    exit('No direct script access allowed');
/**
 * Une classe du la creation fichier excel
 * @author Bruce
 * @version 1.1.4
 *
 */
// Import autoload
require dirname(__FILE__) .'/../../vendor/autoload.php';

// Import the core class of PhpSpreadsheet
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Import the Xlsx writer class
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;    
class MobileExportExcelController extends CI_Controller
{
    /**
     *  Construteur de la classe excel
     *  Chargement de tous les models à utiliser
     *  @author Bruce
     *  @version 1.1.4
     */
    function __construct()
    {
        parent::__construct();
        $this->load->model('demandeModel');
    }
    

    /**
     * Affiche et generer un fichier excel contena les informations de nouvel demande
     * @author Bruce
     * @version 1.1.4
     */
    function extractExcelNouvelDemande()
    {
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
        // Créer new Spreadsheet object
        $object = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $object->setActiveSheetIndex(0);
        $fileName = 'Pharmaspecific Remboursement patients-' . time() . '.xlsx';
        $directoryName = dirname(__FILE__) ."/../../export_demande_mobile/excelTemporaire/";
                
                //Check if the directory already exists.
        if(!is_dir($directoryName))
        {
            mkdir($directoryName, 0777,true);
        }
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
                //'name'  => 'Arial Narrow',
                'bold'  => true,
                'size'  => 12
            ),
        'fill' => array(
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                 //'color' => array('rgb' => 'E05CC2')
                 //'color' => array('rgb' => 'CACCCC')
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
                    //'color' => array('rgb' => '91317c')
            ),
            'font' => array
                (
                //     'name'  => 'Arial Narrow',
                     'bold'  => true,
                //     'size'  => 12,
                   // 'color' => array('rgb' => 'FFFFFF')
                )
        );
        // $table_columns = array("N� Demande","Code Etude","Demandeur","Nom du Patient","Numero Patient","Nom","Prenom","Date de demande","Nature");
        $table_columns = array(
            trans('num_demand') ,
            trans('study') ,
            trans('demandeur') ,
            trans('patient') ,
            trans('initials') ,
            trans('num_patient') ,
            trans('num_center') ,
            trans('beneficiaireexcel') ,
            trans('date_visit') ,
            trans('nature_of_expense') ,
            trans('addresse') ,
            trans('amount')  . ' ' . '(' . str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ) . ')',
            trans('status') ,
            trans('creation_dateexcel') 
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
        $object->getActiveSheet(0)->getRowDimension(1)->setRowHeight(30);
        $column = 1;
            
        $object->getActiveSheet(0)->getStyle("A1:N1")->applyFromArray($styleTitre);
        $object->getActiveSheet(0)->getStyle("A1:N1")->getAlignment()->setWrapText(true);
        foreach ($table_columns as $field) {
            $object->getActiveSheet(0)->setCellValueByColumnAndRow($column, 1, $field);
            $column ++;
        }

        //$beneficiaire = json_decode($beneficiaire);
        $id_demande = array();
        $id_demande = $json['ids_demande'];
        //$demande = $this->input->post('data',true);
        //$demande = json_decode($demande);
        $ligne =2;
        $dateformat = 'dd/mm/yyyy'; 
         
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
            $nature = $this->demandeModel->findnatureById($demande->nature);                     
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $ligne, $demande->id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $ligne, $demande->code);
            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, $demande->nomDemandeur.' '.$demande->prenomDemandeur );
            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $ligne, $demande->nom.' '.$demande->prenom);
            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $ligne, $initialp);
            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $ligne, $demande->noPatient);
            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $ligne, $demande->noCentre);
            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $ligne, $demande->nomPaiement);
            $object->getActiveSheet()->getStyleByColumnAndRow(9, $ligne)->getNumberFormat()->setFormatCode($dateformat);
            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $ligne, $demande->date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $ligne, html_entity_decode(trans($nature->code) ));
            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $ligne,!empty($demande->adressePatient) ? $demande->adressePatient: $demande->adresseTier);
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $ligne, $demande->cout);
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $ligne, html_entity_decode(trans($demande->statut) ));
            $object->getActiveSheet()->getStyleByColumnAndRow(14, $ligne)->getNumberFormat()->setFormatCode($dateformat);
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $ligne, $demande->dateReception);
            $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylecontenu);
                   //$object->setActiveSheetIndex(0)->setCellValue("A".($key+1), $demande['id']);
            $montant = $montant + floatval($demande->cout);
            $ligne ++;
                    
        }
        $object->getActiveSheet()->getStyle("A".$ligne.":N".$ligne)->applyFromArray($stylefooter);                            
        $object->getActiveSheet()->mergeCells("A".$ligne.":N".$ligne);
        //$object->getActiveSheet()->setCellValueByColumnAndRow(3, $ligne, 'Sous Total:');
        $object->setActiveSheetIndex(0)->setCellValue('A'.$ligne, trans('total_amount') .': '.$montant.' '.str_replace("%s",$this->session->userdata('devise') ,trans('in_euros') ));
        $ligne ++; 
            
        //$object->getActiveSheet()->setCellValueByColumnAndRow(0, 1, $id_rec[0]);
               
        
        // $object_writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($object, 'Excel2007');
        $object_writer = new Xlsx($object);
            $object_writer->save(dirname(__FILE__) ."/../../export_demande_mobile/excelTemporaire/".$fileName);
        echo json_encode($fileName);
        //echo json_encode($json);
    }

} 