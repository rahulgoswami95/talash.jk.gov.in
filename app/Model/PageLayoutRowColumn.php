<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class PageLayoutRowColumn extends AppModel {
    public $name = 'PageLayoutRowColumn';   
    public $primaryKey = 'plrc_id';
    public $validate = array();
 
    /*
     * Function to get page layout rows-columns
     */
    public function getLayoutRowColumns($layoutID, $rowID) {
        if (isset($layoutID) && !empty($layoutID) && isset($rowID) && !empty($rowID)) {
            return $this->find("all", array("conditions" => array("plrc_layout_id" => (int)$layoutID, 'plrc_row_id' => (int)$rowID)));
        }
    }
}
?>