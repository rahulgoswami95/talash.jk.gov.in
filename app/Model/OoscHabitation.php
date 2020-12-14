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
class OoscHabitation extends AppModel {
    
    public $name = 'OoscHabitation';
    public $primaryKey = 'oh_id';    
    public $belongsTo = array(
        'OoscVillage' => array(
            'className'     => 'OoscVillage',
            'foreignKey'    => 'oh_village_id'
        ),
        'OoscPanchayat' => array(
            'className'     => 'OoscPanchayat',
            'foreignKey'    => 'oh_panchayat_id'
        ),
        'OoscCluster' => array(
            'className'     => 'OoscCluster',
            'foreignKey'    => 'oh_cluster_id'
        ),
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'oh_block_id'
        ), 
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'oh_district_id'
        )
    );
    
    /*
     * Function to get all Habitations based on Village ID
     */
    public function getAll($villageID = '', $status = '', $module = '', $module_id = '') {
        if (isset($villageID) && !empty($villageID)) {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    //Nothing to do
                } else {
                    return $this->find('all', array('conditions' => array('oh_status' => (int)$status, 'oh_village_id' => (int) $villageID),'order'=> array('oh_habitation_name ASC')));
                }
            } else {
                return $this->find('all', array('conditions' => array('oh_village_id' => (int) $villageID),'order'=> array('oh_habitation_name ASC')));
            }
        } else {
            if(isset($status) && is_numeric($status) != '') {
                if (isset($module) && !empty($module)) {
                    //Nothing to do
                } else {
                    return $this->find('all', array('conditions' => array('oh_status' => (int)$status),'order'=> array('oh_habitation_name ASC')));
                }
            } else {
                return $this->find('all',array('order'=> array('oh_habitation_name ASC')));
            }
        }
    }
    
    /*
     * Function to Get Habitation By ID
     */
    public function getHabitation($id, $status ='') {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['oh_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['oh_id'] = (int) $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    public function checkRecordExist($habitation_id, $habitation_name, $village_id) {
        if(isset($habitation_name) && !empty($habitation_name) && isset($village_id) && !empty($village_id)) {
            if(isset($habitation_id) && !empty($habitation_id)) {
                return $this->find('count', array('conditions' => array('oh_habitation_name' => $habitation_name, 'oh_village_id' => $village_id, 'oh_id !=' => $habitation_id)));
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
                   return $this->find("all", array("conditions" => $filterOptions, "order" => array("oh_id desc"), "limit" => $limit));
            } else {
                   return $this->find("all", array("order" => array("oh_id desc"), "limit" => $limit));
            }
        }
    }
    
    /*
     * Function to get villages list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(),$offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("oh_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Habitation details
     */
    public function getHabitationDetails($id) {
        if (isset($id) && !empty($id)) {
            return $this->find("first", array("conditions" => array("oh_id" =>  $id)));//Type casting is changing the value from 20021200801 to 2147483647
        } else {
            return '';
        }
    }
    
    /**
     * Function to get Habitation details by Block ID
     */
    public function getHabitationByBlock($block_id, $language_code) {
        
        //Get Language ID by Language Code
        App::import("model", "OoscLanguage");
        $this->OoscLanguage = new OoscLanguage();

        $language_id = '';
        if (isset($language_code) && !empty($language_code)) {
            $language = $this->OoscLanguage->getLanguageByCode($language_code);
            if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                $language_id = $language['OoscLanguage']['ol_id'];
            }
        }

        //Get Default Language ID in case language code is wrong or not available
        if (empty($language_id)) {
            $language = $this->OoscLanguage->getDefaultLanguage();
            if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                $language_id = $language['OoscLanguage']['ol_id'];
            }
        }

        if (isset($block_id) && !empty($block_id)) {
            if (!empty($language_id)) {
                $join = array(
                    'type' => 'INNER',
                    'table' => 'oosc_habitation_details',
                    'alias' => 'OoscHabitationDetail',
                    'conditions' => array('OoscHabitationDetail.ohd_habitation_id = oh_id', 'OoscHabitationDetail.ohd_language_id' => (int) $language_id)
                );
                $fields = array('OoscHabitation.oh_id', 'OoscHabitationDetail.ohd_habitation_name as habitation_name');
            } else {
                $join = '';
                $fields = array('OoscHabitation.oh_id', 'OoscHabitation.oh_habitation_name as habitation_name');
            }
            //Get All Habitations by block
            $habitations = $this->find("all", array(
                    'conditions' => array(
                        'oh_block_id' => (int) $block_id,
                        'oh_status' => 1
                    ),
                    'joins' => array(
                        $join
                    ),
                    'fields' => $fields
                )
            );
            return $habitations;
        }
        
        return '';
    }
    
    /**
     * Function to get Habitation details by Village ID
     */
    public function getHabitationByVillage($village_id) {
        if (isset($village_id) && !empty($village_id)) {
            $join = array(
                    'type' => 'INNER',
                    'table' => 'oosc_habitation_details',
                    'alias' => 'oosc_habitation_details',
                    'conditions' => array('oosc_habitation_details.ohd_habitation_id = oh_id')
                );
                $fields = array('OoscHabitation.oh_id', 'oosc_habitation_details.ohd_habitation_name as habitation_name', 'oosc_habitation_details.ohd_language_id as language_id');
            
            //Get All Habitations by block
            $habitations = $this->find("all", array(
                    'conditions' => array(
                        'oh_village_id' => (int) $village_id,
                        'oh_status' => 1
                    ),
                    'joins' => array(
                        $join
                    ),
                    'fields' => $fields
                )
            );
            return $habitations;
        }
        
        return '';
    }
    
    /**
     * Function to get Habitation by Name
     */
    public function getHabitationByName($districtId, $blockId, $villageId, $habitationName) {
        if (isset($districtId) && !empty($districtId) && isset($blockId) && !empty($blockId) && isset($villageId) && !empty($villageId) && isset($habitationName) && !empty($habitationName)) {
            return $this->find("first", array("conditions" => array("oh_district_id" => $districtId, "oh_block_id" => $blockId, "oh_village_id" => $villageId, "LOWER(oh_habitation_name)" => strtolower($habitationName))));
        }
        return false;
    }
    
    /**
     * Function to get Habitation Last inserted for selected District
     */
    public function getLastHabitationIdByDistrict($districtId) {
        if (isset($districtId) && !empty($districtId)) {
            return $this->find("first", array("conditions" => array("oh_district_id" => $districtId), "order" => array("oh_index DESC")));
        }
        return false;
    }
}