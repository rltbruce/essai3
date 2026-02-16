<?php
namespace App\Services\Matpe;

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use ZipStream\Exception\FileNotFoundException;

class MatpeServices {
    protected $matpeController;
    // si le fichier est composé de plusieurs feuilles
    protected bool $multiSheet = false;
    protected string $startColumn = "B";
    protected string $endColumn = "O";
    protected int $chunkSize = 50;

    public function __construct($matpeController) {
        $this->matpeController = $matpeController;
    }

    protected function readFile(string $path): Spreadsheet {
        if(!file_exists($path)){
            throw new FileNotFoundException($path);
        }

        $reader = new Xlsx();
        $reader->setReadDataOnly(true);
        return $reader->load($path);
    }
    
    /**
     * lit le fichier par chunks pour une meilleure performance
     */
    protected function readChunk(Spreadsheet $sheet): array {
        if(!$this->multiSheet){
            $data = $this->readChunkSheet($sheet->getSheet(2));
            return $data;
        }

        $data = [];
        $sheets = $sheet->getAllSheets();
        foreach($sheets as $sheet){
            $data[] = $this->readChunkSheet($sheet);
        }

        return $data;
    }

    private function readChunkSheet(Worksheet $sheet): array {
        $rowCount = $sheet->getHighestRow();
        $data = [];
        for ($startRow = 2; $startRow <= $rowCount; $startRow += $this->chunkSize) {
            $endRow = min($startRow + $this->chunkSize - 1, $rowCount);
            $data[] = $sheet->rangeToArray("{$this->startColumn}{$startRow}:{$this->endColumn}{$endRow}", null, false, false);
        }

        return $data;
    }

    /**
     * Transforme une chaine de caractère representant un montant en float
     * Si jamais un virgule est present, il est remplacé par un point car php
     * utilise le point comme separateur decimal
     */
    protected function parseAmount(string $amount): float {
        $amount = str_replace("€", "", $amount);
        $amount = floatval(str_replace(",", ".", $amount));
        return $amount;
    }
}