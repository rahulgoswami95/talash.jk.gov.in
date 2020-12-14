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
class OoscCluster extends AppModel {
    
    public $name = 'OoscCluster';
    public $primaryKey = 'oc_id';    
    
    public $validate = array();
    public $belongsTo = array(
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'oc_block_id'
        ), 
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'oc_district_id'
        )
    );
    
    /*
     * Function to get all Clusters based on Block ID
     */
    public function getAll($blockID = '', $status = '', $module = '', $module_id = '') {
        if (isset($blockID) && !empty($blockID)) {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch ($module) {
                        case 'panchayat':
                            App::import('model', 'OoscPanchayat');
                            $this->OoscPanchayat = new OoscPanchayat();
                            $db = $this->OoscPanchayat->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('op_cluster_id'),
                                    'table'      => $db->fullTableName($this->OoscPanchayat),
                                    'alias'      => 'OoscPanchayat',
                                    'conditions' => array('op_id' => (int) $module_id)
                                ),
                                $this->OoscPanchayat
                            );
                            $subQuery = 'oc_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('oc_block_id' => (int) $blockID, 'OR' => array('oc_status' => (int)$status, $subQueryExpression)),'order'=> array('oc_cluster_name ASC')));
                            break;
                        case 'village': 
                            App::import('model', 'OoscVillage');
                            $this->OoscVillage = new OoscVillage();
                            $db = $this->OoscVillage->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('ov_cluster_id'),
                                    'table'      => $db->fullTableName($this->OoscVillage),
                                    'alias'      => 'OoscVillage',
                                    'conditions' => array('ov_id' => (int) $module_id)
                                ),
                                $this->OoscVillage
                            );
                            $subQuery = 'oc_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('oc_block_id' => (int) $blockID, 'OR' => array('oc_status' => (int)$status, $subQueryExpression)),'order'=> array('oc_cluster_name ASC')));
                            break;
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_cluster_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => (int) $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'oc_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('oc_block_id' => (int) $blockID, 'OR' => array('oc_status' => (int)$status, $subQueryExpression)),'order'=> array('oc_cluster_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array('oc_status' => (int)$status, 'oc_block_id' => (int) $blockID),'order'=> array('oc_cluster_name ASC')));
                }
            } else {
                return $this->find('all', array('conditions' => array('oc_block_id' => (int) $blockID),'order'=> array('oc_cluster_name ASC')));
            }
        } else {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch ($module) {
                        case 'village': 
                            App::import('model', 'OoscVillage');
                            $this->OoscVillage = new OoscVillage();
                            $db = $this->OoscVillage->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('ov_block_id'),
                                    'table'      => $db->fullTableName($this->OoscVillage),
                                    'alias'      => 'OoscVillage',
                                    'conditions' => array('ov_id' => (int) $module_id)
                                ),
                                $this->OoscVillage
                            );
                            $subQuery = 'oc_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('OR' => array('oc_status' => (int)$status, $subQueryExpression)),'order'=> array('oc_cluster_name ASC')));
                            break;
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_cluster_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => (int) $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'oc_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('OR' => array('oc_status' => (int)$status, $subQueryExpression)),'order'=> array('oc_cluster_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array('oc_status' => (int)$status),'order'=> array('oc_cluster_name ASC')));
                }
            } else {
                return $this->find('all',array('order'=> array('oc_cluster_name ASC')));
            }
        }
    }
    
    /*
     * Function to Get Cluster By ID
     */
    public function getCluster($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['oc_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['oc_id'] = (int) $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    public function checkRecordExist($cluster_id, $cluster_name, $block_id) {
        if(isset($cluster_name) && !empty($cluster_name) && isset($block_id) && !empty($block_id)) {
            if(isset($cluster_id) && !empty($cluster_id)) {
                return $this->find('count', array('conditions' => array('oc_cluster_name' => $cluster_name, 'oc_block_id' => $block_id, 'oc_id !=' => $cluster_id)));
            }
        }
    }
    
    /*
    * Function to get Clusters Count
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
     * Function to get clusters list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(),$limit){
        if (isset($limit) && is_numeric($limit) != '') {
            if(isset($filterOptions) && !empty($filterOptions)) {
                   return $this->find("all", array("conditions" => $filterOptions, "order" => array("oc_id desc"), "limit" => $limit));
            } else {
                   return $this->find("all", array("order" => array("oc_id desc"), "limit" => $limit));
            }
        }
    }
    
    /*
     * Function to get clusters list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(),$offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("oc_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Villages details by Block ID for dropdown
     */
    public function getClusterByBlockDropDown($block_id, $extra_condition = array()) {
        if (isset($block_id) && !empty($block_id)) {
            //Get All Cluster by block
            $clusters = $this->find("all", array(
                    'conditions' => array(
                        'oc_block_id' => (int) $block_id,
                        'oc_status' => 1,
                        $extra_condition,
                    )
                )
            );
            return $clusters;
        }
        
        return '';
    }
    
}
