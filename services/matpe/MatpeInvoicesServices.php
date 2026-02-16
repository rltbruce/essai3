<?php 
namespace App\Services\Matpe;

use PhpOffice\PhpSpreadsheet\Spreadsheet;

class MatpeInvoicesServices extends MatpeServices {
    protected string $XLS_FILE_PATH = "";
    protected bool $multiSheet = true;
    protected string $startColumn = "A";
    protected string $endColumn = "C";
    protected array $result = [];
    private array $INVOICES_COLUMN_INDEX = [
        "num_facture" => 0,
        "montant_reel_recu" => 1,
        "code_etude" => 2
    ];

    public function __construct($matpeController)
    {
        parent::__construct($matpeController);

        // charger les models
        $this->matpeController->load->model('Budget_facture');
        $this->matpeController->load->model('MontantPrestationReelleModel');
        $this->matpeController->load->model('Budget_avance');
        $this->matpeController->load->model('MontantAvanceReelleModel');

        $this->XLS_FILE_PATH = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR 
            . 'documents' . DIRECTORY_SEPARATOR 
            . 'matpe' . DIRECTORY_SEPARATOR 
            . 'facture.xlsx';
    }

    public function update() {
        $sheet = $this->readFile($this->XLS_FILE_PATH);
        if($sheet){
            // on utiliser les transactions sql pour assurer l'integrite des données
            // si une erreur se produit, on annule toutes les modifications
            $this->matpeController->db->trans_start();
            
            try {
                $this->insertDataForEachSheet($sheet);
            } catch (\Exception $e) {
                $this->matpeController->db->trans_rollback();
                return [
                    "success" => false,
                    "message" => "Une erreur est survenue lors de la mise à jour des données : " . $e->getMessage(),
                    "result" => $this->result
                ];
            }

            $this->matpeController->db->trans_complete();

            return [
                "success" => true,
                "message" => "Les données ont été mises à jour avec succès." 
                    . (count($this->result) > 0 ? " Des lignes n'ont pas été insérées (voir 'result')" : ""),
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

    private function insertDataForEachSheet(Spreadsheet $sheet) {
        $dataForEachSheet = $this->readChunk($sheet);
        $worksheets = $sheet->getAllSheets();
        foreach($worksheets as $index => $worksheet){
            $workSheetTitle = $worksheet->getTitle();
            if(str_contains(strtolower($workSheetTitle), "prestation")){
                $this->insertBudget($dataForEachSheet[$index], "prestation", $workSheetTitle);
            }elseif(str_contains(strtolower($workSheetTitle), "avance")){
                $this->insertBudget($dataForEachSheet[$index], "avance", $workSheetTitle);
            }
            
        }
    }

    private function insertBudget(array $workSheetData, string $type, string $workSheetTitle) {
        if($type !== "prestation" && $type !== "avance"){
            throw new \Exception("Le type de budget est invalide");
        }

        foreach($workSheetData as $chunkKey => $chunk){
            foreach($chunk as $line){
                $line = array_filter($line, function($value){
                    return $value !== "" && $value !== null;
                });
                if(count($line) < 3){
                    continue;
                }            
                // supprimer les espaces et les caractères spéciaux sauf le tiret
                $invoiceNumber = preg_replace('/[^A-Za-z0-9-]/', '', $line[$this->INVOICES_COLUMN_INDEX['num_facture']]);
                if($invoiceNumber === "" || $invoiceNumber === null){
                    $rowNumber = array_search($line, $chunk) + 2;
                    $this->result[] = "facture vide dans le sheet " . $workSheetTitle . " ligne " . $rowNumber;
                    continue;
                }

                $budgetModel = $type === "prestation" 
                    ? $this->matpeController->Budget_facture 
                    : $this->matpeController->Budget_avance;
                $prestationId = $budgetModel
                    ->getIdByColumn("full_invoice_ref", $invoiceNumber);
                if(!$prestationId){
                    $rowNumber = array_search($line, $chunk) + 2 + ($chunkKey*$this->chunkSize);
                    $this->result[$workSheetTitle][] = "n° facture " . $invoiceNumber . ", ligne : " . $rowNumber;

                    continue;
                }
                $realReceivedAmountModel = $type === "prestation"
                    ? $this->matpeController->MontantPrestationReelleModel
                    : $this->matpeController->MontantAvanceReelleModel;
                $idBudgetColumn = $type === "prestation"
                    ? "id_budget_prestation"
                    : "id_budget_avance";

                $tableName = $type === "prestation"
                    ? "budget_prestation_reelle_recu"
                    : "budget_avance_reelle_recu";
                // supprimer d'abord si le montant existe deja
                $realReceivedAmountModel->db
                    ->where($idBudgetColumn, $prestationId)
                    ->delete($tableName);

                $realReceivedAmountModel->new([
                    $idBudgetColumn => $prestationId,
                    "justificatif" => "",
                    "montant" => $this->parseAmount($line[$this->INVOICES_COLUMN_INDEX['montant_reel_recu']])
                ]);
            }
        }
    }
}