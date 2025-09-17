<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class PageLayoutRow extends AppModel {
    public $name = 'PageLayoutRow';   
    public $primaryKey = 'plr_id';
    public $validate = array();
    
    /*
     * Function to get page layout rows
     */
    public function getLayoutRows($layoutID) {
        if (isset($layoutID) && !empty($layoutID)) {
            return $this->find("all", array("conditions" => array("plr_layout_id" => (int)$layoutID)));
        }
    }
}
?>