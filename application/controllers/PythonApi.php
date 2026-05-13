<?php

use App\Traits\Controllers\Request;
use App\Traits\Controllers\Response;
use App\Traits\Utils\LangUtils;

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require dirname(__DIR__, 2) .DIRECTORY_SEPARATOR . 'vendor/autoload.php';
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . "helpers" . DIRECTORY_SEPARATOR . "api_helper.php";

class PythonApi extends CI_Controller {
    use LangUtils;
    use Request;
    use Response;

    public function  __construct()
    {
        parent::__construct();
        $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
    }

    public function multiple() {
        $this->middleware(
            ["POST"], 
            true,
            ["patients"]
        )->init();

        try {
            $pythonApiOcrEndpoint = $_ENV['PYTHON_API_HOST'] . '/ocr';
            $responses = [];
            $attachments = $_FILES['attachments']['tmp_name'];
            foreach ($attachments as $key => $tmp_name) {
                $file_name = $_FILES['attachments']['name'][$key]; 
                $mime_type = $_FILES['attachments']['type'][$key];
                $data = [
                    "lang" => $this->input->post("lang") ?? "fr",
                    "attachment" => new CURLFile(
                        $tmp_name,
                        $mime_type,
                        $file_name
                    )
                ];
                $response = post($pythonApiOcrEndpoint, $data);
                $responses = array_merge_recursive($responses, $response);
            }
            
            echo $this->response()
                ->setStatusCode(200)
                ->setJSON([
                    "success" => true,
                    "result" => json_encode($responses['result'])
                ])->send();
            exit;
        } catch (\Exception $e) {
            echo $this->response()
                ->setStatusCode(500)
                ->setJSON([
                    "success" => false
                ])->send();

            exit;
        }
    }


    public function multiplePublic() {
        $this->middleware(
            ["POST"],
            false
        )->init();

        try {
            $pythonApiOcrEndpoint = $_ENV['PYTHON_API_HOST'] . '/ocr';
            $responses = [];
            $attachments = $_FILES['attachments']['tmp_name'];

            foreach ($attachments as $key => $tmp_name) {
                $file_name = $_FILES['attachments']['name'][$key];
                $mime_type = $_FILES['attachments']['type'][$key];

                $data = [
                    "lang" => $this->input->post("lang") ?? "fr",
                    "attachment" => new CURLFile(
                        $tmp_name,
                        $mime_type,
                        $file_name
                    )
                ];

                $response = post($pythonApiOcrEndpoint, $data);
                $responses = array_merge_recursive($responses, $response);
            }

            echo $this->response()
                ->setStatusCode(200)
                ->setJSON([
                    "success" => true,
                    "result" => json_encode($responses['result'])
                ])->send();
            exit;
        } catch (\Exception $e) {
            echo $this->response()
                ->setStatusCode(500)
                ->setJSON([
                    "success" => false
                ])->send();
            exit;
        }
    }

    
}