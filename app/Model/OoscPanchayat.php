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
class OoscPanchayat extends AppModel {
    
    public $name = 'OoscPanchayat';
    public $primaryKey = 'op_id';    
    public $belongsTo = array(
        'OoscCluster' => array(
            'className'     => 'OoscCluster',
            'foreignKey'    => 'op_cluster_id'
        ), 
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'op_block_id'
        ), 
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'op_district_id'
        )
    );
    
    /*
     * Function to get all Panchayats based on Block ID
     */
    public function getAll($blockID = '', $status = '', $module = '', $module_id = '') {
        if (isset($blockID) && !empty($blockID)) {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    //Nothing to do
                } else {
                    return $this->find('all', array('conditions' => array('op_status' => (int)$status, 'op_block_id' => (int) $blockID),'order'=> array('op_panchayat_name ASC')));
                }
            } else {
                return $this->find('all', array('conditions' => array('op_block_id' => (int) $blockID),'order'=> array('op_panchayat_name ASC')));
            }
        } else {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    //Nothing to do
                } else {
                    return $this->find('all', array('conditions' => array('op_status' => (int)$status),'order'=> array('op_panchayat_name ASC')));
                }
            } else {
                return $this->find('all',array('order'=> array('op_panchayat_name ASC')));
            }
        }
    }
    
    /*
     * Function to Get Panchayat By ID
     */
    public function getPanchayat($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['op_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['op_id'] = (int) $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    public function checkRecordExist($panchayat_id, $panchayat_name, $block_id) {
        if(isset($panchayat_name) && !empty($panchayat_name) && isset($block_id) && !empty($block_id)) {
            if(isset($panchayat_id) && !empty($panchayat_id)) {
                return $this->find('count', array('conditions' => array('op_panchayat_name' => $panchayat_name, 'op_block_id' => $block_id, 'op_id !=' => $panchayat_id)));
            }
        }
    }
    
    /*
    * Function to get Panchayats Count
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
     * Function to get panchayats list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(),$limit){
        if (isset($limit) && is_numeric($limit) != '') {
            if(isset($filterOptions) && !empty($filterOptions)) {
                   return $this->find("all", array("conditions" => $filterOptions, "order" => array("op_id desc"), "limit" => $limit));
            } else {
                   return $this->find("all", array("order" => array("op_id desc"), "limit" => $limit));
            }
        }
    }
    
    /*
     * Function to get panchayats list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(),$offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("op_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Panchayat details
     */
    public function getPanchayatDetails($id) {
        if (isset($id) && !empty($id)) {
            return $this->find("all", array(
                    "conditions" => array("op_id" => (int) $id),
                    "joins" => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_panchayat_details',
                            'alias' => 'opd',
                            'conditions' => 'opd.opd_panchayat_id = op_id'
                        )
                    ),
                    'fields' => array('opd.*, OoscPanchayat.*')
                )
            );
        } else {
            return '';
        }
    }
    
    /**
     * Function to get Panchayat by Name
     */
    public function getPanchayatByName($districtId, $blockId, $panchayatName) {
        if (isset($districtId) && !empty($districtId) && isset($blockId) && !empty($blockId) && isset($panchayatName) && !empty($panchayatName)) {
            return $this->find("first", array("conditions" => array("op_district_id" => $districtId, "op_block_id" => $blockId, "LOWER(op_panchayat_name)" => strtolower($panchayatName))));
        }
        return false;
    }
    
    /**
     * Function to get Panchayat Last inserted for selected District
     */
    public function getLastPanchayatIdByDistrict($districtId) {
        if (isset($districtId) && !empty($districtId)) {
            return $this->find("first", array("conditions" => array("op_district_id" => $districtId), "order" => array("op_index DESC")));
        }
        return false;
    }
    
    /**
     * Function to get Villages details by Cluster ID
     */
    public function getPanchayatsByCluster($cluster_id) {
        if (isset($cluster_id) && !empty($cluster_id)) {
            $join = array(
                    'type' => 'INNER',
                    'table' => 'oosc_panchayat_details',
                    'alias' => 'oosc_panchayat_details',
                    'conditions' => array('oosc_panchayat_details.opd_panchayat_id = OoscPanchayat.op_id')
                );
                $fields = array('OoscPanchayat.op_id', 'OoscPanchayat.op_panchayat_name', 'oosc_panchayat_details.opd_panchayat_name as panchayat_name', 'oosc_panchayat_details.opd_language_id as language_id');
            
            //Get All Villages by block
            $panchayats = $this->find("all", array(
                    'conditions' => array(
                        'op_cluster_id' => (int) $cluster_id,
                        'op_status' => 1
                    ),
                    'joins' => array(
                        $join
                    ),
                    'fields' => $fields
                )
            );
            return $panchayats;
        }
        
        return '';
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: get_panchayats_by_cluster
     * PURPOSE: Function to get Panchayats details by Cluster ID for dropdown. It will help to populate the dropdown value of panchayat on changing the cluster by AJAX.
     * PARAMETERS:
     *  1. cluster - id of the select cluster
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
    public function getPanchayatByClusterDropDown($cluster_id, $status = '', $extra_condition = array()) {
        if (isset($cluster_id) && !empty($cluster_id)) {
            if(!empty($status) && is_numeric($status)) {
                $panchayats = $this->find("all", array(
                        'conditions' => array(
                            'op_cluster_id' => (int) $cluster_id,
                            'oc_status' => 1,
                            $extra_condition,
                        ),
                        'order'=> array('op_panchayat_name ASC')
                    )
                );
                return $panchayats;
            } else {
                $panchayats = $this->find('all', array(
                        'conditions' => array(
                            'op_cluster_id' => (int) $cluster_id,
                            $extra_condition,
                        ),
                        'order'=> array('op_panchayat_name ASC')
                    )
                );
            }
            return $panchayats;
        }
        return '';
    }
    /* End:
     * Function Name: getPanchayatByClusterDropDown
     * PM ID: 119819
     */
}
