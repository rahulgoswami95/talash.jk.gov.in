<?php
/**
 * Application level My View Helper
 * For CSRF token if form is not created using FormHelper
 * Added by Arihant Jain on 16-Sep-2021 PM ID: 124581
 */

App::uses('FormHelper', 'View/Helper');

class MyFormHelper extends FormHelper {
    
    public function csrfField(){
        return $this->_csrfField();
    }
}