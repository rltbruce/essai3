<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Une classe de la fiche de Excel export
 * @author PharmaSpecific
 * @version 1.0.0
 *
 */
class Excel_export extends CI_Controller {
    /**
    * Export Excel
    * @author Bruce
    * @version 1.1.3
    */
	function index() {
		$this->load->model('excel_export_model');
		$data["demandes_data"] = $this->excel_export_model->fetch_data();
		$this->load->view('excel_export_view',$data);
	}
	
	/**
    * Export Excel tous les demandes
    * @author Bruce
    * @version 1.1.3
    */
	function tous_les_demandes() {
		$this->load->model('excel_export_model');
		$this->load->library('excel');
		$object = new PHPExcel();
		
		$object->setActiveSheetIndex(0);
		
		$table_columns = array("id","Numero Patient","Nom","Prenom","Date de demande","Nature");
		
		$column = 0 ;
		
		foreach($table_columns as $field) {
			$object->getActiveSheet()->setCellValueByColumnAndRow($column , 1 , $field);																			
			$column++;
		}
		
		$demandes_data = $this->excel_export_model->fetch_data('xxx','zzz');
		
		$excel_row = 2 ;
		
		foreach( $demandes_data as $row ) {
			$object->getActiveSheet()->setCellValueByColumnAndRow(0 , $excel_row , $row->id);
			$object->getActiveSheet()->setCellValueByColumnAndRow(1 , $excel_row , $row->noPatient);
			$object->getActiveSheet()->setCellValueByColumnAndRow(2 , $excel_row , $row->nom);
			$object->getActiveSheet()->setCellValueByColumnAndRow(3 , $excel_row , $row->prenom);
			$object->getActiveSheet()->setCellValueByColumnAndRow(4 , $excel_row , $row->date);
			$object->getActiveSheet()->setCellValueByColumnAndRow(5 , $excel_row , $row->nature);
			$excel_row++ ;
		}
		
		$object_writer = PHPExcel_IOFactory::createWriter($object , 'Excel5');
		
		header('Content-Type: application/vnd.ms-excel');
		$currentDateTime = date('Y-m-d');
		header('Content-Disposition: attachment; filename="Demandes_'.$currentDateTime.'.xls"');
		
		$object_writer->save('php://output');
		
	}
}