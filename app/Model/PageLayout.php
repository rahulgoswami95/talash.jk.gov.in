<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class PageLayout extends AppModel {
    public $name = 'PageLayout';   
    public $primaryKey = 'pl_id';
    public $validate = array();
    
    /*
     * Function to get layout details
     */
    public function getPageLayout($id) {
        if (isset($id) && !empty($id)) {
            return $this->find("first", array("conditions" => array("pl_id" => (int)$id)));
        }
    }
    
    /*
     * Function to get page layouts based on Level
     */
    public function getPageLayoutOfLevel($levelID) {
        if (isset($levelID) && !empty($levelID)) {
            return $this->find("all", array("conditions" => array("pl_level" => (int)$levelID, "pl_status" => '1')));
        }
    }
}
?>