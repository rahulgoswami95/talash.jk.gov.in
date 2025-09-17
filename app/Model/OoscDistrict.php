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
class OoscDistrict extends AppModel {
    
    public $name = 'OoscDistrict';
    public $primaryKey = 'od_id';    
    
    
    /*
     * Function to get all Entries
     */
    public function getAll($status = '') {
        if (isset($status) && is_numeric($status) != '') {
            return $this->find('all', array('conditions' => array('od_status' => (int)$status), 'order' => array('od_district_name ASC')));
        } else {
            return $this->find('all', array('order' => array('od_district_name ASC')));
        }
    }
    
    /*
     * Function to get District list for Dropdown
     */
    public function getDistrictList($status = '', $module = '', $module_id = '') {
        if (isset($status) && is_numeric($status) != '') {
            if (isset($module) && !empty($module)) {
                switch ($module) {
                    case 'block': 
                        App::import('model', 'OoscBlock');
                        $this->OoscBlock = new OoscBlock();
                        $db = $this->OoscBlock->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('ob_district_id'),
                                'table'      => $db->fullTableName($this->OoscBlock),
                                'alias'      => 'OoscBlock',
                                'conditions' => array('ob_id' => $module_id)
                            ),
                            $this->OoscBlock
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'assembly':
                        App::import('model', 'OoscAssembly');
                        $this->OoscAssembly = new OoscAssembly();
                        $db = $this->OoscAssembly->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('oa_district_id'),
                                'table'      => $db->fullTableName($this->OoscAssembly),
                                'alias'      => 'OoscAssembly',
                                'conditions' => array('oa_id' => $module_id)
                            ),
                            $this->OoscAssembly
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'cdblock':
                        App::import('model', 'OoscCdblock');
                        $this->OoscCdblock = new OoscCdblock();
                        $db = $this->OoscCdblock->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('ocb_district_id'),
                                'table'      => $db->fullTableName($this->OoscCdblock),
                                'alias'      => 'OoscCdblock',
                                'conditions' => array('ocb_id' => $module_id)
                            ),
                            $this->OoscCdblock
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'cluster': 
                        App::import('model', 'OoscCluster');
                        $this->OoscCluster = new OoscCluster();
                        $db = $this->OoscCluster->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('oc_district_id'),
                                'table'      => $db->fullTableName($this->OoscCluster),
                                'alias'      => 'OoscCluster',
                                'conditions' => array('oc_id' => $module_id)
                            ),
                            $this->OoscCluster
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'panchayat': 
                        App::import('model', 'OoscPanchayat');
                        $this->OoscPanchayat = new OoscPanchayat();
                        $db = $this->OoscPanchayat->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('op_district_id'),
                                'table'      => $db->fullTableName($this->OoscPanchayat),
                                'alias'      => 'OoscPanchayat',
                                'conditions' => array('op_id' => $module_id)
                            ),
                            $this->OoscPanchayat
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'village': 
                        App::import('model', 'OoscVillage');
                        $this->OoscVillage = new OoscVillage();
                        $db = $this->OoscVillage->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('ov_district_id'),
                                'table'      => $db->fullTableName($this->OoscVillage),
                                'alias'      => 'OoscVillage',
                                'conditions' => array('ov_id' => (int) $module_id)
                            ),
                            $this->OoscVillage
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'habitation': 
                        App::import('model', 'OoscHabitation');
                        $this->OoscHabitation = new OoscHabitation();
                        $db = $this->OoscHabitation->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('oh_district_id'),
                                'table'      => $db->fullTableName($this->OoscHabitation),
                                'alias'      => 'OoscHabitation',
                                'conditions' => array('oh_id' => $module_id)
                            ),
                            $this->OoscHabitation
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                    
                    case 'disecode': 
                        App::import('model', 'OoscDiseCode');
                        $this->OoscDiseCode = new OoscDiseCode();
                        $db = $this->OoscDiseCode->getDataSource();
                        $subQuery = $db->buildStatement(
                            array(
                                'fields'     => array('odc_district_id'),
                                'table'      => $db->fullTableName($this->OoscDiseCode),
                                'alias'      => 'OoscDiseCode',
                                'conditions' => array('odc_id' => $module_id)
                            ),
                            $this->OoscDiseCode
                        );
                        $subQuery = 'od_id IN (' . $subQuery . ') ';
                        $subQueryExpression = $db->expression($subQuery);
                        return $this->find('all', array('conditions' => array('OR' => array('od_status' => (int)$status, $subQueryExpression)), 'order' => array('od_district_name ASC')));
                        break;
                }
            } else {
                return $this->find('all', array('conditions' => array('od_status' => (int)$status), 'order' => array('od_district_name ASC')));
            }
        } else {
            return $this->find('all', array('order' => array('od_district_name ASC')));
        }
    }
    
    /*
     * Function to get district details
     */
    public function getDistrict($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['od_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['od_id'] = $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    /*
     * Function to get district details
     */
    public function getDistrictById($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['od_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['od_id'] = $id;
        }
        return $this->find('all', array('conditions' => $conditions));
    }
    
    /*
     *  Function to get count of all records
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
     * Function to get districts list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("od_date_updated desc"), "limit" => $limit));
        }
    }
    
    /*
     * Function to get districts  list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("od_date_updated desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get district by name
     */
    public function getDistrictByName($districtName) {
        if (isset($districtName) && !empty($districtName)) {
            return $this->find("first", array("conditions" => array("LOWER(od_district_name)" => strtolower($districtName))));
        }
        return false;
    }
}
