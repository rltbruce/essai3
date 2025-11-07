<?php

/* class LanguageLoader
{
     function initialize()
    {
        $ci = & get_instance();
        $ci->load->helper('language');
        $siteLang = $ci->session->userdata('site_lang');

        if ($siteLang) {
            $ci->lang->load('information', $siteLang);
        }
        else {
            $ci->session->set_userdata('site_lang', 'french');
            $ci->lang->load('information', 'french');
        }
    } */  
     

class LanguageLoader
{
    public function initialize()
    {
        $ci = &get_instance();
        $ci->load->helper('language');
        $siteLang = $ci->session->userdata('site_lang');

        if ($siteLang) {
            $this->loadLanguageFile($siteLang);
        } else {
            $defaultLang = 'french'; // Update default language code
            $ci->session->set_userdata('site_lang', $defaultLang);
            $this->loadLanguageFile($defaultLang);
        }
    }

    private function loadLanguageFile($lang)
    {
        $ci = &get_instance();
        $langFilePath = APPPATH . 'language/' . $lang . '/' . $lang . '.php'; // Update file name here

        if (file_exists($langFilePath)) {
            $langArray = require($langFilePath);

            if (is_array($langArray)) {
                $ci->lang->language = array_merge($ci->lang->language, $langArray);
            } else {
                log_message('error', 'Invalid language file format: ' . $langFilePath);
            }
        } else {
            log_message('error', 'Language file not found: ' . $langFilePath);
        }
    }
} 



    
    

    



