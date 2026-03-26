<?php
namespace App\Exceptions;

class PaymentException extends \Exception {
    public function __construct($message, $code = 0) {
        parent::__construct($message, $code);
    }
}
