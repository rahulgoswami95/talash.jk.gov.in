<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 *
 * @author Harsh Agarwal
 */
class OoscNotification extends AppModel {
    public $name = 'OoscNotification';
    public $primaryKey = 'on_id';
    public $validate = array();
    
    /*
     * Function to get notification details
     */
    public function getNotification($code) {
        return $this->find("first", array("conditions" => array("on_notification_code" => (int)$code)));
    }
}
?>