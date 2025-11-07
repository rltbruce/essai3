<?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class MY_Email_Pharmaspecific
    {
		private $config = array(
			'protocol' => 'mail',
			'smtp_host' => 'home341439682.1and1-data.host',
			'smtp_user' => 'u60101352-eric',
			'smtp_pass' => 'FTPprs2010$',
			'smtp_port' => 22,
			'crlf' => "\r\n",
			'newline' => "\r\n"
		);
		
        public function mail_new_demande($email, $firstname_recipient, $name_payment, $demandeData)
        {	
            $message = "Bonjour,";
			$message .= "<br /><br />";
			$message .= "Nous avons bien reçu votre demande de remboursement au nom de " . $name_payment . ".";
			$message .= "<br /><br />";
			$message .= "Nous allons la traiter dans les meilleurs délais.";
			$message .= "<br /><br />";
			$message .= "Ci-dessous vous trouverez les détails de votre demande :";
			$message .= "<br /><br />";
			
			$i = 1;
			
			foreach($demandeData as $key => $row)
			{
				/*$exploded_date = explode("-", $row["date"]);
				$the_date = $exploded_date[2] . "/" . $exploded_date[1] . "/" . $exploded_date[0];*/
				
				$message .= "Demande N° " . $i . "<br />";
				$message .= "<strong>Nature:</strong> " . $row["nature"] . "<br />";
				$message .= "<strong>Date de la visite:</strong> " . $row["date"] . "<br />";
				$message .= "<strong>Montant:</strong> " . $row["cout"] . " €<br /><br />";
				
				$i++;
			}
			
			$message .= "Pour tout renseignement, veuillez-vous rendre sur le lien suivant :";
			$message .= "<br /><br />";
			$message .= "<a href='https://pharmaspecific.com/reclamation-remboursement-de-frais' target='_blank'>https://pharmaspecific.com/reclamation-remboursement-de-frais</a>";
			$message .= "<br /><br />";
			$message .= "<a style='text-decoration:none; color:black;'>Pharmaspecific</a><br />";
			$message .= "<a style='text-decoration:none; color:black;'>Service de remboursement des frais patients</a><br />";
			$message .= "<a style='text-decoration:none; color:black;'>Parc Descartes Nobel, 23 rue Nobel</a>";
			$message .= "<br />";
			$message .= "<a style='text-decoration:none; color:black;'>77420 Champs-sur-Marne</a>";
			
			$this->email->initialize($this->config);
			
			$this->email->set_header("MIME-Version: 1.0" . "\r\n");
			$this->email->set_header("Content-type:text/html;charset=UTF-8" . "\r\n");
			$this->email->set_header("From: Pharmaspecific <contact@pharmaspecific.fr>" . "\r\n");
			//$this->email->set_header("bcc: ovanhemel@pharmaspecific.fr" . "\r\n");
			$this->email->set_header("bcc: erandrianirina@pharmaspecific.fr" . "\r\n");
			
			$this->email->from('contact@pharmaspecific.fr', 'Pharmaspecific');
			
			$this->email->to($email);
			
			$this->email->subject("Votre demande de remboursement");
			
			$this->email->message($message);
			
			//$this->email->send();
        }
    }