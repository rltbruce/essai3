<?php
namespace App\Services;

use Dotenv\Dotenv;

class EmailService {
    private array $config = [
        'protocol' => 'smtp',
        'smtp_host' => '',
        'smtp_port' => '',
        'smtp_user' => '',
        'smtp_pass' => '',
        'mailtype' => 'text',
        'charset' => 'utf-8',
        'wordwrap' => 'TRUE',
        'wrapchars' => 100,
        'send_multipart' => 'TRUE',
        'header' => 'Content-type:text/html'
    ];

    private $controller;

    public function __construct($controller)
    {
        $this->controller = $controller;
        $this->controller->load->library('email');

        Dotenv::createImmutable(dirname(__DIR__, 2))->load();

        $this->config['smtp_host'] = $_ENV['EMAIL_HOST'];
        $this->config['smtp_port'] = $_ENV['EMAIL_PORT'];
        $this->config['smtp_user'] = $_ENV['EMAIL_USERNAME'];
        $this->config['smtp_pass'] = $_ENV['EMAIL_PASSWORD'];
    }

    /**
     * @param {array<string>} $to ["email" => string, "name" => string]
     */
    public function send(array $to, string $message, $subject, $cc) {
        $this->controller->email->initialize($this->config);
        $this->controller->email->set_newline("\r\n");

        $this->controller->email->from($this->controller->config->item('from_email'), 'Administrateur pharmaspecific');
        $this->controller->email->cc($cc);
        $this->controller->email->to($to["email"], $to["name"] ?? "");
        $this->controller->email->subject($subject);
        $this->controller->email->message($message);
        return $this->controller->email->send();
    }

    /**
     * @param {array<string>} $to ["email" => string, "name" => string]
     */
    public function sendReviewAskingEmail(array $to, string $demand_id) {
        $message = sprintf(trans("review_asking_email"), $to["name"], $demand_id, $_ENV['GOOGLE_REVIEW_LINK']);
        return $this->send($to, 
            $message,
            trans("review_asking_subject"), 
            'formulairepatient2@pharmaspecific.fr'
        );
    }
}
