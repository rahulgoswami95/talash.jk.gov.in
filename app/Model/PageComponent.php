<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class PageComponent extends AppModel {
    public $name = 'PageComponent';   
    public $primaryKey = 'pc_id';
    public $validate = array();
    
	
	/*
     * Function to get all component details
     */
    public function getAllComponents() {
            return $this->find("all", array("conditions" => array("pc_status" => 1)));
    }
	
    /*
     * Function to get component details
     */
    public function getComponentById($id) {
        if (isset($id) && !empty($id)) {
            return $this->find("first", array("conditions" => array("pc_id" => (int)$id)));
        }
    }
}
?>