<?php
namespace App\Exceptions;

class RequestException extends \Exception {
    public function __construct($message) {
        parent::__construct("RequestException: " . $message);
    }
}