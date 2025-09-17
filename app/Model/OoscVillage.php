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
class OoscVillage extends AppModel {
    
    public $name = 'OoscVillage';
    public $primaryKey = 'ov_id';    
    public $belongsTo = array(
        //'OoscPanchayat' => array(
        //    'className'     => 'OoscPanchayat',
        //    'foreignKey'    => 'ov_panchayat_id'
        //),
        //'OoscCluster' => array(
        //    'className'     => 'OoscCluster',
        //    'foreignKey'    => 'ov_cluster_id'
        //),
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'ov_block_id'
        ), 
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'ov_district_id'
        )
    );
    
    /*
     * Function to get all Villages based on Cluster ID
     */
    public function getAll($clusterID = '', $status = '', $module = '', $module_id = '') {
        if (isset($clusterID) && !empty($clusterID)) {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch($module) {
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_village_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'ov_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ov_cluster_id' => $clusterID, 'OR' => array('ov_status' => (int)$status, $subQueryExpression)),'order'=> array('ov_village_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array('ov_status' => (int)$status, 'ov_cluster_id' => $clusterID),'order'=> array('ov_village_name ASC')));
                }
            } else {
                return $this->find('all', array('conditions' => array('ov_cluster_id' => $clusterID),'order'=> array('ov_village_name ASC')));
            }
        } else {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch($module) {
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_village_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'ov_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('OR' => array('ov_status' => (int)$status, $subQueryExpression)),'order'=> array('ov_village_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array('ov_status' => (int)$status),'order'=> array('ov_village_name ASC')));
                }
            } else {
                return $this->find('all',array('order'=> array('ov_village_name ASC')));
            }
        }
    }
    
    /*
     * Function to Get Village By ID
     */
    public function getVillage($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['ov_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['ov_id'] = $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    public function checkRecordExist($village_id, $village_name, $block_id) {
        if(isset($village_name) && !empty($village_name) && isset($block_id) && !empty($block_id)) {
            if(isset($village_id) && !empty($village_id)) {
                return $this->find('count', array('conditions' => array('ov_village_name' => $village_name, 'ov_block_id' => $block_id, 'ov_id !=' => $village_id)));
            }
        }
    }
    
    /*
    * Function to get Villages Count
    */
    public function getCount($conditions) {
        if(isset($conditions) && !empty($conditions)){
            return $this->find('count', array(
                    'conditions' => $conditions
            ));
        } else {
            return $this->find('count');
        }
    }
     /*
     * Function to get Villages list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(),$limit){
        if (isset($limit) && is_numeric($limit) != '') {
            if(isset($filterOptions) && !empty($filterOptions)) {
                   return $this->find("all", array("conditions" => $filterOptions, "order" => array("ov_id desc"), "limit" => $limit));
            } else {
                   return $this->find("all", array("order" => array("ov_id desc"), "limit" => $limit));
            }
        }
    }
    
    /*
     * Function to get villages list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(),$offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ov_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Villages details by Block ID
     */
    public function getVillageByBlock($block_id) {
        if (isset($block_id) && !empty($block_id)) {
            $join = array(
                    'type' => 'INNER',
                    'table' => 'oosc_village_details',
                    'alias' => 'oosc_village_details',
                    'conditions' => array('oosc_village_details.ovd_village_id = OoscVillage.ov_id')
                );
                $fields = array('OoscVillage.ov_id', 'OoscVillage.ov_village_name', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
            
            //Get All Villages by block
            $villages = $this->find("all", array(
                    'conditions' => array(
                        'ov_block_id' => $block_id,
                        'ov_status' => 1
                    ),
                    'joins' => array(
                        $join
                    ),
                    'fields' => $fields
                )
            );
            return $villages;
        }
        
        return '';
    }
    
    /**
     * Function to get Villages details by Panchayat ID
     */
    public function getVillageByPanchayat($panchayat_id) {
        if (isset($panchayat_id) && !empty($panchayat_id)) {
            $join = array(
                    'type' => 'INNER',
                    'table' => 'oosc_village_details',
                    'alias' => 'oosc_village_details',
                    'conditions' => array('oosc_village_details.ovd_village_id = OoscVillage.ov_id')
                );
                $fields = array('OoscVillage.ov_id', 'OoscVillage.ov_village_name', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
            
            //Get All Villages by block
            $villages = $this->find("all", array(
                    'conditions' => array(
                        'ov_panchayat_id' => $panchayat_id,
                        'ov_status' => 1
                    ),
                    'joins' => array(
                        $join
                    ),
                    'fields' => $fields
                )
            );
            return $villages;
        }
        
        return '';
    }
    
    /**
     * Function to get Villages details by Block ID for dropdown
     */
    public function getVillageByBlockDropDown($block_id, $status = '', $extra_condition = array()) {
        if (isset($block_id) && !empty($block_id)) {
            if(isset($status) && $status == '1'){
                //Get All Villages by block
                $villages = $this->find("all", array(
                        'conditions' => array(
                            'ov_block_id' => $block_id,
                            'ov_status' => 1,
                            $extra_condition
                        )
                    )
                );
                return $villages;
            }else{
            //Get All Villages by block
            $villages = $this->find("all", array(
                    'conditions' => array(
                        'ov_block_id' => $block_id,
                        $extra_condition
                    )
                )
            );
            return $villages;
        }
        }
        return '';
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getVillageByPanchayatDropDown
     * PURPOSE: Function to get Villages details by panchayat ID for dropdown. It will help to populate the dropdown value of Villages on changing the panchayat by AJAX.
     * PARAMETERS:
     *  1. cluster - id of the select panchayat
     *  2. status - 0/1 (To fetch the panchayat which are active)
     *  3. extra_condition - to add extra condition in the query
     * RETURN VALUES:
     *   Json value of panchayat
     * CALLED FROM:
     *   1. \Controller\SystemsController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 05-November-2020
     * PM ID: 119819
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getVillageByPanchayatDropDown($panchayat_id, $status = '', $extra_condition = array()) {
        if (isset($panchayat_id) && !empty($panchayat_id)) {
            if(!empty($status) && is_numeric($status)) {
                //Get All Villages by panchayat
                $villages = $this->find("all", array(
                        'conditions' => array(
                            'ov_panchayat_id' => $panchayat_id,
                            'ov_status' => 1,
                            $extra_condition,
                        ),
                        'order'=> array('ov_village_name ASC')
                    )
                );
            } else {
                $villages = $this->find("all", array(
                        'conditions' => array(
                            'ov_panchayat_id' => $panchayat_id,
                            $extra_condition,
                        ),
                        'order'=> array('ov_village_name ASC')
                    )
                );
            }
            return $villages;
        }
        return '';
    }
    /* End:
     * Function Name: getVillageByPanchayatDropDown
     * PM ID: 119819
     */
    
    /**
     * Function to get Village by Name
     */
    public function getVillageByName($districtId, $blockId, $villageName) {
        if (isset($districtId) && !empty($districtId) && isset($blockId) && !empty($blockId) && isset($villageName) && !empty($villageName)) {
            return $this->find("first", array("conditions" => array("ov_district_id" => $districtId, "ov_block_id" => $blockId, "LOWER(ov_village_name)" => strtolower($villageName))));
        }
        return false;
    }
    
    /**
     * Function to get Village Last inserted for selected District
     */
    public function getLastVillageIdByDistrict($districtId) {
        if (isset($districtId) && !empty($districtId)) {
            return $this->find("first", array("conditions" => array("ov_district_id" => $districtId), "order" => array("ov_index DESC")));
        }
        return false;
    }
    
    /**
     * Function to get Village Last inserted for selected District
     */
    public function getVillageDetails($village_id = array()) {
        if (!empty($village_id) && count($village_id) > 0) {
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'fields' => array('OoscVillage.ov_id', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_village_details',
                            'alias' => 'oosc_village_details',
                            'conditions' => array('oosc_village_details.ovd_village_id = ov_id')
                        )
                    ),
                    'conditions' => array(
                        'ov_id' => $village_id,
                    ),
                )
            );
            return $userAreas;
        }
        return false;
    }
    
    /*
     * Function to Get Village By an array of village IDs
     * author: Saurav Choudhary
     * task ID: 127610
     * date: 04-Feb-2022
     */
    public function getVillagesByIds($id = array(), $status ='') {
        //to remove the default joins
        $this->recursive = -1;
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['ov_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['ov_id'] = $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    
}
