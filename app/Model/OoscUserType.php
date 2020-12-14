<?php
/**
 * Application model for CakePHP.
 *
 * This file is application-wide model file. You can put all
 * application-wide model-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Model
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Model', 'Model');

/**
 * Application model for Cake.
 *
 * Add your application-wide methods in the class below, your models
 * will inherit them.
 *
 * @package       app.Model
 */
class OoscUserType extends AppModel {
    
    public $name = 'OoscUserType';
    public $primaryKey = 'out_id';    
    
    
    /*
      * Function to Get All User Type
      */
    function getAll() {
        return $this->find('all', array('order' => array('out_id DESC')));
    }
    
    /*
     *  Function to get count of all records
     */
    public function getCount() {
        return $this->find('count');
    }
    /*
     * Function to get company offices list for Quick Excel Export
     */

    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("out_id desc"), "limit" => $limit));
        }
    }

    /*
     * Function to get company offices list for Full Excel Export
     */

    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("out_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
}
