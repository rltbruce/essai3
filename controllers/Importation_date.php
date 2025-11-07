<?php

defined('BASEPATH') OR exit('No direct script access allowed');
//require_once 'Classes/PHPExcel.php';
		//require_once 'Classes/PHPExcel/IOFactory.php';
/**
 * Une classe pour l'Importation_date'  : importation du GESRP, des Etudes
 * Les codes d'importations sont modifier à la specification de la demande
 * ATTENTION : NE PAS LANCER les methodes sans avoir vérifier le traitement à affectuer
 * Seul l'administrateur de la base de données pourra acceder à ces traitements
 * @author PharmaSpecific
 * @Version 1.1.3
 */
class Importation_date extends CI_Controller {
    /**
     *  Construteur de la classe Importation_date
     *  Chargement de tous les models utiliser
     *  @author Elia
     *  @version 1.1.3
     */
    public function __construct() {
        parent::__construct();
        $this->load->model('importation_date_model', 'Importation_dateManager');
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method == "OPTIONS") {
            die();
        }

    }

    /**
     *  Controler des données importer 
     *  @author Elia
     *  @version 1.1.3
     */
	public function controler_donnees_importer() {
		require_once 'Classes/PHPExcel.php';
		require_once 'Classes/PHPExcel/IOFactory.php';
        
		ini_set('upload_max_filesize', '2000000000M');  
		ini_set('post_max_size', '20000000000000M');
		
        ini_set ('memory_limit', '10000000000M');
//$this->load->library('Excel');
		set_time_limit(0);
		$repertoire= 'document/';
		$nomfichier = 'document_importer_finale.xlsx';
		//$nomfichier2 = 'excel2.xlsx';		
		$erreur=false;
		$retour_demande = array();
		//The name of the directory that we need to create.
		$directoryName = dirname(__FILE__) ."/../../excel/".$repertoire;
		//Check if the directory already exists.
		if(!is_dir($directoryName)){
			mkdir($directoryName, 0777,true);
		}	
		$chemin=dirname(__FILE__) ."/../../excel/".$repertoire;
		$lien_vers_mon_document_excel = $chemin . $nomfichier;
		//if(strpos($lien_vers_mon_document_excel,"xlsx") >0) {
			// pour mise à jour après : G4 = id_fiche_paiement <=> déjà importé => à ignorer
			$objet_read_write = PHPExcel_IOFactory::createReader('Excel2007');
           // $objet_read_write->setLoadAllSheets();
            //$objet_read_write->setReadDataOnly(true);
			$excel = $objet_read_write->load($lien_vers_mon_document_excel);			 
			//$sheet = $excel->getSheet(0);
           // $objWorksheet=$excel->setActiveSheetIndex(0);
			// pour lecture début - fin seulement
			$XLSXDocument = new PHPExcel_Reader_Excel2007();
		/*} else {
			$objet_read_write = PHPExcel_IOFactory::createReader('Excel2007');
			$excel = $objet_read_write->load($lien_vers_mon_document_excel);			 
			//$sheet = $excel->getSheet(0);
			$XLSXDocument = new PHPExcel_Reader_Excel5();
		}*/
		$Excel = $XLSXDocument->load($lien_vers_mon_document_excel);
		// get all the row of my file
        $data=array();
        $sheetCount = $excel->getSheetCount();
        $nbr = 0;
        $nbr_a_inserer = 0;
        for ($i=0; $i < $sheetCount; $i++) { 
            //$sheet = $excel->getSheet($i);
           $sheet= $excel->setActiveSheetIndex($i);
           $ligne = 1;
           $rowIterator = $sheet->getRowIterator();
          
            foreach($rowIterator as $row){			
                $ligne = $row->getRowIndex ();
                
                    if($ligne >=1)
                    {
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(true);
                        $rowIndex = $row->getRowIndex ();
                        foreach ($cellIterator as $cell)
                        {
                            if('A' == $cell->getColumn())
                            {
                                $id_demande =$cell->getValue();
                            } 
                            else if('B' == $cell->getColumn())
                            {
                                $date_demande_dem = $cell->getValue();
                                if(isset($date_demande_dem) && $date_demande_dem!="")
                                {
                                    if(PHPExcel_Shared_Date::isDateTime($cell))
                                    {
                                        $date_demande_dem = date($format='Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($date_demande_dem)); 
                                    }
                                } 
                                else 
                                {
                                    $date_demande_dem="";
                                }
                            }	 
                        }
                        
                        // Si donnée incorrect : coleur cellule en rouge
                        if($id_demande=="")
                        {						
                            $sheet->getStyle("A".$ligne)->getFill()->applyFromArray(
                                         array('type'       => PHPExcel_Style_Fill::FILL_SOLID,'rotation'   => 0,
                                             'startcolor' => array('rgb' => 'f2e641'),
                                             'endcolor'   => array('rgb' => 'f2e641')
                                         )
                            );
                            $erreur = true;													
                        }else{
                            $retour_demande = $this->Importation_dateManager->verifierdemandeexiste($id_demande);
                            if (count($retour_demande)==0)
                            {
                                $sheet->setCellValue('D'.$ligne, "demande inexistante");
                                $erreur = true;
                            }
                        } 
    
                        if($date_demande_dem=="")
                        {						
                            $sheet->getStyle("B".$ligne)->getFill()->applyFromArray(
                                         array('type'       => PHPExcel_Style_Fill::FILL_SOLID,'rotation'   => 0,
                                             'startcolor' => array('rgb' => 'f2e641'),
                                             'endcolor'   => array('rgb' => 'f2e641')
                                         )
                            );
                            $erreur = true;													
                        } 					
                        
                        if($erreur==false)
                        {	$data[$i][$ligne]['id']=$id_demande;
                            $data[$i][$ligne]['date']=$date_demande_dem;
                           // $data[$i][$ligne]['date']=$date_demande_dem;
                            //$data[$i][$ligne]['nbr']=$sheetCount;
                            $sheet->setCellValue('C'.$ligne, "Donnée valide");
                            /*$retour_demande = $this->Importation_dateManager->verifierdemandeexiste($id_demande);
                            if (count($retour_demande)>0)
                            {*/
                                $data_insert = array(
                                'date_reelle_paiement' => $date_demande_dem
                                );
                                //$sheet->setCellValue('D'.$ligne, "Demande existe");
                                $dataIupdate = $this->Importation_dateManager->update_demande($id_demande,$data_insert);                		
                                if (!is_null($dataIupdate)) {                                    
                                    $sheet->setCellValue('E'.$ligne, "Donnée inserée");          
                                   // $sheet->setCellValue('G'.$ligne, $dataId);         
                                   // $sheet->setCellValue('H'.$ligne, $date_demande_dem);
                                    $nbr++;
                                }else {
                                    $sheet->setCellValue('E'.$ligne, "Donnée pas inserée");         
                                   // $sheet->setCellValue('G'.$ligne, $id_demande);         
                                   // $sheet->setCellValue('H'.$ligne, $date_demande_dem);
                                }
                                							
                            /*}
                            else
                            {   
                                $sheet->setCellValue('D'.$ligne, "demande inexistante");
                            }*/
                                                                                
                       }
                        else
                        {
                            $sheet->setCellValue('C'.$ligne, "Erreurgeneral");
                        }						
                            
                        $nbr_a_inserer++;   
                    }
                    $ligne = $ligne + 1;
                
            }
        
        }
		
		//echo json_encode($report);	
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
       // header('Content-Type: application/vnd.ms-excel');
      //  $objWriter->save('php://output');
     // $objWriter->save ( getcwd ().'/stats.xlsx');
		$objWriter->save(dirname(__FILE__) ."/../../excel/".$repertoire.$nomfichier);
		unset($excel);
		unset($objWriter);
		//return $erreur; 
       // $erreur=false;  
       // header('Content-Disposition: attachment; filename="'. $nomfichier .'');

        //$objWriter->save('php://output'); 
       // $objWriter->save("test.xlsx");
       $data_nbr=array();  
       $data_nbr['nbr_a_inserer']= $nbr_a_inserer; 
       $data_nbr['nbr_inseré']= $nbr; 
		echo json_encode($data_nbr);
	}


    /**
     *  Chemin pour cherche un fichier joint 
     *  @author Elia
     *  @version 1.1.3
     */
	public function remove_upload_file()
	{	
		$chemin= $_POST['chemin'];
		$directoryName = dirname(__FILE__)."/../../excel/".$chemin;
	  	$delete = unlink($directoryName);
	}
} ?>	
