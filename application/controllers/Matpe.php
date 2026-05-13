<?php

use App\Services\Matpe\MatpeInvoicesServices;
use App\Services\Matpe\MatpeStudiesServices;
use App\Services\MatpeServices;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require dirname(__DIR__, 2) .DIRECTORY_SEPARATOR . 'vendor/autoload.php';

class Matpe extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
        // definir le charset
        $this->output->set_content_type('application/json', 'utf-8');
    }

    /**
     * Permet de mettre à jour les données de MATPE
     * en allant seulement dans l'url /matpe/update.
     * On ne fait pas de requête POST car le fichier Excel existe déjà dans le dossier documents.
     * Ce controller est protégé par un mot de passe qui devra être passé en paramètre.
     */
    public function updateStudies()
    {
        $this->middlewares();

        $updateResult = (new MatpeStudiesServices($this))->update();
        header('Content-Type: application/json');
        echo json_encode($updateResult);
    }

    /**
     * Vérifie que la requête soit une requête GET et que le mot de passe soit correct.
     * Est executé avant chaque controller.
     */
    private function middlewares(): void {
        $method = strtolower($_SERVER['REQUEST_METHOD']);
        if($method !== "get")
        {
            throw new Exception("Method not allowed", 405);
        }

        // vérifier le mot de passe sinon renvoyer une erreur 401
        $password = $this->input->get('password');
        if($password !== $_ENV['MATPE_PASSWORD'])
        {
            throw new Exception("Unauthorized", 401);
        }
    }

    public function updatePerformanceInvoices()
    {
        $this->middlewares();

        $updateResult = (new MatpeInvoicesServices($this))->update();
        header('Content-Type: application/json');
        echo json_encode($updateResult);
    }
}