<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		$this->sendmail();
	}
	
	public function sendmail()
	{
		$this->load->library('email');

        $this->email->initialize(array(
          'protocol' => 'mail',
          'smtp_host' => 'home341439682.1and1-data.host',
          'smtp_user' => 'u60101352-eric',
          'smtp_pass' => 'psrpftp321!',
          'smtp_port' => 22,
          'crlf' => "\r\n",
          'newline' => "\r\n"
        ));

        $this->email->from($this->config->item('copy_email'), 'Test Email');
        $this->email->to($this->config->item('copy_email'));
        $this->email->subject('Email Test');
        $this->email->message('Testing the email class.');
        $this->email->send();

        echo $this->email->print_debugger();
	}
	
	
}