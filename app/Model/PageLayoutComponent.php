<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class PageLayoutComponent extends AppModel {
    public $name = 'PageLayoutComponent';   
    public $primaryKey = 'plc_id';
    public $validate = array();
    
    /*
     * Function to get page layout columns-components
     */
    public function getLayoutRowColumnComponent($layoutID, $rowID, $columnID) {
        if (isset($layoutID) && !empty($layoutID) && isset($rowID) && !empty($rowID) && isset($columnID) && !empty($columnID)) {
            return $this->find("all", array("conditions" => array("plc_layout_id" => (int)$layoutID, 'plc_row_id' => (int)$rowID, 'plc_column_id' => (int)$columnID)));
        }
    }
}
?>