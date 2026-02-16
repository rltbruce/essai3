<?php
namespace App\Traits\Controllers;

trait Response {
    private array $responseData = [];
    private string $redirectUrl = "";

    private function response(): self {
        return $this;
    }

    private function setStatusCode($code): self {
        $this->responseData["code"] = $code;
        return $this;
    }

    private function setJSON($data): self {
        $this->responseData["json"] = $data;
        return $this;
    }

    private function redirect($url): self {
        $this->redirectUrl = $url;
        return $this;
    }

    private function send(): string {
        if(isset($this->responseData["code"])) {
            http_response_code($this->responseData["code"]);
        }
        if($this->redirectUrl !== "") {
            header("Location: " . $this->redirectUrl);
            exit;
        }
        if(isset($this->responseData["json"])) {
            return json_encode($this->responseData["json"]);
        }
        return "";
    }
}
