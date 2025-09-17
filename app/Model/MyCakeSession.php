<?php

App::uses('Model', 'Model');

/**
 * Added this model to serve the session from the Database. For this done changes in config/core.php
 * Added by Arihant Jain on 22-Sep-2021
 * PM ID: http://pm.veldev.com/issues/124581
 */
class MyCakeSession extends AppModel {
    public $useTable = 'cake_sessions';
    public $name = 'MyCakeSession';    
    public $primaryKey = 'id';
    
    public $validate = array();
    
//    public function getAllSessionKeysOfUser($userId = '') {
//        if (isset($userId) && $userId != '') {
//            return $this->find("all", array("conditions" => array('data like ' => '%"ou_id";s:%:"'.$userId.'";s:15:"ou_user_type_id"%')));
//        }
//    }
    
}
