<?php
namespace App\Traits\Controllers;
/*
 * @author Mahery
 * @fiche 109
 * */
trait HelpersTrait {
    protected function loadHelpers(array $helpers = []) {
        foreach($helpers as $helper) {
            $this->load->helper($helper);
        }
    }
}