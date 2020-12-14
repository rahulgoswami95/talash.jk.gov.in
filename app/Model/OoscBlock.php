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
class OoscBlock extends AppModel {
    
    public $name = 'OoscBlock';
    public $primaryKey = 'ob_id';    
    
    public $validate = array();
    public $belongsTo = array(
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'ob_district_id'
        )
    );
    
    /*
     * Function to get all Blocks based on District ID
     */
    public function getAll($districtID = '', $status = '', $module = '', $module_id = '', $extra_condition = array()) {
        if (isset($districtID) && !empty($districtID)) {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch ($module) {
                        case 'cluster': 
                            App::import('model', 'OoscCluster');
                            $this->OoscCluster = new OoscCluster();
                            $db = $this->OoscCluster->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oc_block_id'),
                                    'table'      => $db->fullTableName($this->OoscCluster),
                                    'alias'      => 'OoscCluster',
                                    'conditions' => array('oc_id' => (int) $module_id)
                                ),
                                $this->OoscCluster
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'panchayat': 
                            App::import('model', 'OoscPanchayat');
                            $this->OoscPanchayat = new OoscPanchayat();
                            $db = $this->OoscPanchayat->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('op_block_id'),
                                    'table'      => $db->fullTableName($this->OoscPanchayat),
                                    'alias'      => 'OoscPanchayat',
                                    'conditions' => array('op_id' => (int) $module_id)
                                ),
                                $this->OoscPanchayat
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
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
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_block_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => (int) $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'disecode': 
                            App::import('model', 'OoscDiseCode');
                            $this->OoscDiseCode = new OoscDiseCode();
                            $db = $this->OoscDiseCode->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('odc_block_id'),
                                    'table'      => $db->fullTableName($this->OoscDiseCode),
                                    'alias'      => 'OoscDiseCode',
                                    'conditions' => array('odc_id' => (int) $module_id)
                                ),
                                $this->OoscDiseCode
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array('ob_status' => (int)$status, 'ob_district_id' => (int) $districtID, $extra_condition),'order'=> array('ob_block_name ASC')));
                }
            } else {
                return $this->find('all', array('conditions' => array('ob_district_id' => (int) $districtID, $extra_condition),'order'=> array('ob_block_name ASC')));
            }
        } else {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    switch ($module) {
                        case 'cluster': 
                            App::import('model', 'OoscCluster');
                            $this->OoscCluster = new OoscCluster();
                            $db = $this->OoscCluster->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oc_block_id'),
                                    'table'      => $db->fullTableName($this->OoscCluster),
                                    'alias'      => 'OoscCluster',
                                    'conditions' => array('oc_id' => (int) $module_id)
                                ),
                                $this->OoscCluster
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array($extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'panchayat': 
                            App::import('model', 'OoscPanchayat');
                            $this->OoscPanchayat = new OoscPanchayat();
                            $db = $this->OoscPanchayat->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('op_block_id'),
                                    'table'      => $db->fullTableName($this->OoscPanchayat),
                                    'alias'      => 'OoscPanchayat',
                                    'conditions' => array('op_id' => (int) $module_id)
                                ),
                                $this->OoscPanchayat
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array($extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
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
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array($extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'habitation': 
                            App::import('model', 'OoscHabitation');
                            $this->OoscHabitation = new OoscHabitation();
                            $db = $this->OoscHabitation->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('oh_block_id'),
                                    'table'      => $db->fullTableName($this->OoscHabitation),
                                    'alias'      => 'OoscHabitation',
                                    'conditions' => array('oh_id' => (int) $module_id)
                                ),
                                $this->OoscHabitation
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array($extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                        
                        case 'disecode': 
                            App::import('model', 'OoscDiseCode');
                            $this->OoscDiseCode = new OoscDiseCode();
                            $db = $this->OoscDiseCode->getDataSource();
                            $subQuery = $db->buildStatement(
                                array(
                                    'fields'     => array('odc_block_id'),
                                    'table'      => $db->fullTableName($this->OoscDiseCode),
                                    'alias'      => 'OoscDiseCode',
                                    'conditions' => array('odc_id' => (int) $module_id)
                                ),
                                $this->OoscDiseCode
                            );
                            $subQuery = 'ob_id IN (' . $subQuery . ') ';
                            $subQueryExpression = $db->expression($subQuery);
                            return $this->find('all', array('conditions' => array($extra_condition, 'OR' => array('ob_status' => (int)$status, $subQueryExpression)),'order'=> array('ob_block_name ASC')));
                            break;
                    }
                } else {
                    return $this->find('all', array('conditions' => array($extra_condition, 'ob_status' => (int)$status),'order'=> array('ob_block_name ASC')));
                }
            } else {
                return $this->find('all',array('order'=> array('ob_block_name ASC')));
            }
        }
    }
    
    public function getBlock($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['ob_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['ob_id'] = (int) $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    /*
    * Function to get States Count
    */
    public function getCount() {        
          return $this->find('count');  
       
    }
    /*
     * Function to get States list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ob_id desc"), "limit" => $limit));
        }
    }
    
    /*
     * Function to get States list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ob_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Block by name
     */
    public function getBlockByName($districtId, $blockName) {
        if (isset($districtId) && !empty($districtId) && isset($blockName) && !empty($blockName)) {
            return $this->find("first", array("conditions" => array("ob_district_id" => $districtId, "LOWER(ob_block_name)" => $blockName)));
        }
        return false;
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getBlockByAssemblyDropDown
     * PURPOSE: This function will return array of all the blocks according to the passed value of assembly id.
     * PARAMETERS:
     *  1. $userId
     * RETURN VALUES:
     *   1. array of villages
     * CALLED FROM:
     *   1. \app\Controller\SurveyController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 19-Nov-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getBlockByAssemblyDropDown($assembly_id, $status = '', $extra_condition = array()) {
        if (isset($assembly_id) && !empty($assembly_id)) {
            
            if(!empty($status) && is_numeric($status)) {
                $clusters = $this->find("all", array(
                        'conditions' => array(
                            'ob_assembly_id' => (int) $assembly_id,
                            'ob_status' => 1,
                            $extra_condition,
                        ),
                        'order'=> array('ob_block_name ASC')
                    )
                );
            } else {
                $clusters = $this->find("all", array(
                        'conditions' => array(
                            'ob_assembly_id' => (int) $assembly_id,
                            'ob_status' => 1,
                            $extra_condition,
                        ),
                        'order'=> array('ob_block_name ASC')
                    )
                );
            }
            return $clusters;
        }
        return '';
    }
    /* End:
     * Function Name: getBlockByAssemblyDropDown
     * PM ID: 119823
     */
    
}
