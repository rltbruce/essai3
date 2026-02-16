<?php 
namespace App\Services\Matpe;

use PhpOffice\PhpSpreadsheet\Shared\Date;

class MatpeStudiesServices extends MatpeServices {

    protected string $XLS_FILE_PATH = "";
    protected string $RESULT_FILE_PATH = "";
    private array $STUDIES_COLUMN_INDEX = [
        "groupe" => 0,
        "code" => 1,
        "etude" => 2,
        "montant_contrat" => 4,
        "date_contrat" => 5,
        "po" => 6,
        "date_po" => 7,
        "billcode" => 8,
        "date_billcode" => 9,
        "montant_amendement" => 10,
        "date_amendement" => 11,
        "objet_prestation" => 12,
        "objet_avance" => 13
    ];
    protected array $result = [];

    public function __construct($matpeController) {
        parent::__construct($matpeController);
        // charger les models
        $this->matpeController->load->model('GroupeEtudeModel');
        $this->matpeController->load->model('etude');
        $this->matpeController->load->model('AmendementModel');
        $this->matpeController->load->model('ObjetPrestationModel');
        $this->matpeController->load->model('ObjetAvanceModel');

        $this->XLS_FILE_PATH = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR 
            . 'documents' . DIRECTORY_SEPARATOR 
            . 'matpe' . DIRECTORY_SEPARATOR 
            . 'etudes extraction.xlsx';

        $this->RESULT_FILE_PATH = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR 
            . 'documents' . DIRECTORY_SEPARATOR 
            . 'matpe' . DIRECTORY_SEPARATOR 
            . 'etudes_result.xlsx';
    }

    public function update() {
        $sheet = $this->readFile($this->XLS_FILE_PATH);
        if($sheet){            
            $data = $this->readChunk($sheet);
            foreach($data as $chunkKey => $chunk){
                $this->insertDataForeachLine($chunk, $chunkKey);
            }
            
            // close excel file if it's open
            $sheet->disconnectWorksheets();
            unset($sheet);
            
            // Add status column to Excel file for failed rows
            $this->addStatusColumnToExcel();
            
            return [
                "success" => true,
                "message" => "Les données ont été mises à jour avec succès." 
                    . (count($this->result) > 0 ? " Un fichier a été créé pour voir les lignes qui ont echoué marqué avec 'echec' : " 
                    . $this->RESULT_FILE_PATH : ""),
                "result" => $this->result
            ];
        }else {
            return [
                "success" => false,
                "message" => "Le fichier est vide",
                "result" => $this->result
            ];
        }
    }

    private function insertDataForeachLine(array $chunk, int $chunkKey) {
        foreach($chunk as $line){
            $this->matpeController->db->trans_start();

            try {
                $group = preg_replace('/[^A-Za-z0-9-]/', '', $line[$this->STUDIES_COLUMN_INDEX['groupe']]);
                $code = preg_replace('/[^A-Za-z0-9-]/', '', $line[$this->STUDIES_COLUMN_INDEX['code']]);
                $groupId = $this->insertGroup(
                    $group,
                    $code
                );
                
                if(!$groupId) {
                    throw new \Exception("Le groupe : '" . $line[$this->STUDIES_COLUMN_INDEX['groupe']] . "' n'a pas été ajouté");
                }
                $studyId = $this->updateStudy(
                    $line,
                    $groupId
                );
                if(!$studyId) {
                    throw new \Exception("L'étude : '" . $line[$this->STUDIES_COLUMN_INDEX['code']] . "' n'existe pas");
                }

                $this->insertAmendment($line, $studyId);
                $this->insertPerformanceObject($line, $studyId);
                $this->insertAdvanceObject($line, $groupId);

            } catch (\Exception $e) {
                $this->matpeController->db->trans_rollback();
                $rowNumber = array_search($line, $chunk) + 2 + ($chunkKey*$this->chunkSize);
                $this->result[] = [
                    "type" => $e->getMessage(),
                    "ligne" => $rowNumber
                ];
            }
            
            $this->matpeController->db->trans_complete();
        }
    }

    private function insertGroup(?string $group, string $code) {
        
        $groupId = $this->matpeController->GroupeEtudeModel
            ->addGroupe([
                "nom_groupe" => ($group === null || $group === "") ? $code : $group
            ]);
        return $groupId;
    }

    private function updateStudy(array $line, int $groupId): ?int {
        $dateContrat = $line[$this->STUDIES_COLUMN_INDEX['date_contrat']];
        $datePO = $line[$this->STUDIES_COLUMN_INDEX['date_po']];
        $dateBillCode = $line[$this->STUDIES_COLUMN_INDEX['date_billcode']];
        $code = preg_replace('/[^A-Za-z0-9-]/', '', $line[$this->STUDIES_COLUMN_INDEX['code']]);
        
        return $this->matpeController->etude
            ->updateByColumnThenReturnId(
                "code", 
                $code, 
                [
                    "id_groupe_etude" => $groupId,
                    "taskOrder" => $line[$this->STUDIES_COLUMN_INDEX['montant_contrat']],
                    "dateTaskOrder" => ($dateContrat === null || $dateContrat === "") ? null : (is_string($dateContrat) ? $dateContrat : Date::excelToDateTimeObject($dateContrat)->format("Y-m-d")),
                    "purchaseOrder" => $line[$this->STUDIES_COLUMN_INDEX['po']],
                    "datePurchaseOrder" => ($datePO === null || $datePO === "") ? null : (is_string($datePO) ? $datePO : Date::excelToDateTimeObject($datePO)->format("Y-m-d")),
                    "billCode" => $line[$this->STUDIES_COLUMN_INDEX['billcode']],
                    "dateBillCode" => ($dateBillCode === null || $dateBillCode === "") ? null : (is_string($dateBillCode) ? $dateBillCode : Date::excelToDateTimeObject($dateBillCode)->format("Y-m-d"))
                ]
            );
        
    }

    private function insertAmendment(array $line, int $studyId) {
        if($line[$this->STUDIES_COLUMN_INDEX['montant_amendement']] === ""){
            return;
        }
        
        $amendmentAmounts = array_map(function($amount){
            return $amount === "" ? null : $this->parseAmount($amount);
        }, explode(";", $line[$this->STUDIES_COLUMN_INDEX['montant_amendement']]));
        
        $dateStrings = explode(";", $line[$this->STUDIES_COLUMN_INDEX['date_amendement']]);
        
        $isSingleDate = count($dateStrings) === 1;
        $amendmentDates = array_map(function($date) use ($isSingleDate) {
            $date = trim($date);
            if($date === "" || $date === null){
                return null;
            }
            
            if(preg_match("/[a-zA-Z]/", $date)){
                return null;
            }
                        
            return ($isSingleDate && !preg_match("/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/", $date)) 
                ? Date::excelToDateTimeObject($date)->format("Y-m-d") 
                : \DateTime::createFromFormat('d/m/Y', $date)->format("Y-m-d");
        }, $dateStrings);
        
        foreach($amendmentAmounts as $index => $amount){
            $this->matpeController->AmendementModel->addAmendement([
                "id_etude" => $studyId,
                "montant" => $amount,
                "date" => isset($amendmentDates[$index]) ? $amendmentDates[$index] : null,
                "justificatif" => null
            ]);
        }
    }

    private function insertPerformanceObject(array $line, int $studyId) {
        $this->insertObject($line, $studyId, "objet_prestation");
    }

    private function insertObject(array $line, int $studyOrGroupId, string $columnIndex) {
        if($line[$this->STUDIES_COLUMN_INDEX[$columnIndex]] === "" || $line[$this->STUDIES_COLUMN_INDEX[$columnIndex]] === null){
            return;
        }

        $performanceObjects = array_map(function($object){
            return $object === "" ? null : trim($object);
        }, explode(";", $line[$this->STUDIES_COLUMN_INDEX[$columnIndex]]));
        
        foreach($performanceObjects as $object){
            if($columnIndex === "objet_prestation"){
                $this->matpeController->ObjetPrestationModel->addObjetPrestation([
                    "id_etude" => $studyOrGroupId,
                    "objet" => $object
                ]);
            }else{
                $this->matpeController->ObjetAvanceModel->addObjetAvance([
                    "id_groupe_etude" => $studyOrGroupId,
                    "objet" => $object
                ]);
            }
        }
    }

    private function insertAdvanceObject(array $line, int $groupId) {
        $this->insertObject($line, $groupId, "objet_avance");
    }

    /**
     * Ajouter le status 'echec' aux lignes qui ont echoué
     */
    private function addStatusColumnToExcel(): void {
        if (empty($this->result)) {
            return;
        }

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($this->XLS_FILE_PATH);
            $worksheet = $spreadsheet->getSheet(2);
            
            $highestColumn = $worksheet->getHighestColumn();
            $statusColumn = ++$highestColumn;
            // ajouter le titre de la colonne
            $worksheet->setCellValue($statusColumn . '1', 'Status');
            
            // recuperer les lignes qui ont echoues
            $failedLines = [];
            foreach ($this->result as $error) {
                if (isset($error['ligne'])) {
                    $failedLines[] = (int)$error['ligne'];
                }
            }
            
            // marquer les lignes qui ont echoues avec 'echec'
            $highestRow = $worksheet->getHighestRow();
            for ($row = 2; $row <= $highestRow; $row++) {
                if (in_array($row, $failedLines, true)) {
                    $worksheet->setCellValue($statusColumn . $row, 'echec');
                } else {
                    $worksheet->setCellValue($statusColumn . $row, '');
                }
            }
            
            $worksheet->getColumnDimension($statusColumn)->setAutoSize(true);
            
            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
            
            $writer->save($this->RESULT_FILE_PATH);
            
        } catch (\Exception $e) {
            // Logger l'erreur sans faire echouer le process
            error_log('Echec de la mise à jour du fichier Excel: ' . $e->getMessage());
        }
    }
}