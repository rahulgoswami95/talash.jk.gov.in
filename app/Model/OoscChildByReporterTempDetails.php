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
class OoscChildByReporterTempDetails extends AppModel {
    
    public $name = 'OoscChildByReporterTempDetails';
    public $primaryKey = 'ocbrtd_id';    
    
    /*
     * @use Function to check if child exists or not by using combination of parameters 
     * @param type
     * @param survey_year
     * @param child_name
     * @param f_name
     * @param gender
     * @param age
     * @param district_id
     * @param block_id
     * @param village_id
     * 
     */
    public function getChildByParamsFromReporter($type = 'count', $survey_year = '', $child_name = '', $f_name = '', $gender = '', $age = '', $district_id = '', $block_id = '', $village_id = '') {
        if(!empty($type) && !empty($survey_year) && !empty($child_name) && !empty($district_id) && !empty($block_id) && !empty($village_id)){
            //set the fixed params in $condition array
            $conditions = array(
                'ocbrtd_survey_year' => $survey_year,
                'ocbrtd_district_id' => $district_id,
                'ocbrtd_block_id' => $block_id,
                'ocbrtd_village_id' => $village_id,
                'ocbrtd_child_name LIKE' => '%'.$child_name.'%',
            );
            //set optional params in $condition array
            if(!empty($f_name)){
                $conditions['ocbrtd_father_name LIKE'] = '%'.$f_name.'%';
            }
            if(!empty($gender)){
                $conditions['ocbrtd_child_gender'] = $gender;
            }
            if(!empty($age)){
                $conditions['ocbrtd_child_age'] = $age;
            }
            //if type is count
            if ($type == 'count') {
                return $this->find('count', array(
                            'conditions' => $conditions,
                                )
                );
            } else {
                return $this->find('all', array(
                            'conditions' => $conditions,
                                )
                );
            }
        }
    }
    
    /*
     * @use Function to check if child exists or not by using combination of parameters 
     * @param type
     * @param id
     * @param reporter_mobile
     */
    public function getChildByIdAndReporterMobileFromReporter($type = 'all', $id = "", $reporter_mobile = ""){
        //set the fixed params in $condition array
            $conditions = array(
                'ocbrtd_id' => $id,
                'ocbrtd_reporter_phone_number' => $reporter_mobile,
            );
        //if type is count
            if ($type == 'count') {
                return $this->find('count', array(
                            'conditions' => $conditions,
                                )
                );
            } elseif($type == 'first') {
                return $this->find('first', array(
                            'conditions' => $conditions,
                                )
                );
            } else {
                return $this->find('all', array(
                            'conditions' => $conditions,
                                )
                );
            }
    }
    
    /*
     * @use Function to check if child exists or not by using primary key
     * @param type
     * @param id
     */
    public function getChildByIdFromReporter($id = "") {
        //set the fixed params in $condition array
        $conditions = array(
            'ocbrtd_id' => $id,
        );
        return $this->find('first', array(
                    'joins' => array(
                        //added joins for current address
                        array(
                            'table' => 'oosc_districts',
                            'type' => 'left',
                            'alias' => 'od',
                            'conditions' => array('od.od_id = OoscChildByReporterTempDetails.ocbrtd_district_id'),
                        ),
                        array(
                            'table' => 'oosc_blocks',
                            'type' => 'left',
                            'alias' => 'ob',
                            'conditions' => array('ob.ob_id = OoscChildByReporterTempDetails.ocbrtd_block_id'),
                        ),
                        array(
                            'table' => 'oosc_villages',
                            'type' => 'left',
                            'alias' => 'Village',
                            'conditions' => array('Village.ov_id = OoscChildByReporterTempDetails.ocbrtd_village_id'),
                        ),
                        //added joins for permanent address
                        array(
                            'table' => 'oosc_districts',
                            'type' => 'left',
                            'alias' => 'od_permanent',
                            'conditions' => array('od_permanent.od_id = OoscChildByReporterTempDetails.ocbrtd_district_id_permanent'),
                        ),
                        array(
                            'table' => 'oosc_blocks',
                            'type' => 'left',
                            'alias' => 'ob_permanent',
                            'conditions' => array('ob_permanent.ob_id = OoscChildByReporterTempDetails.ocbrtd_block_id_permanent'),
                    ),
                        array(
                            'table' => 'oosc_villages',
                            'type' => 'left',
                            'alias' => 'Village_permanent',
                            'conditions' => array('Village_permanent.ov_id = OoscChildByReporterTempDetails.ocbrtd_village_id_permanent'),
                        ),
                    ),
                    'fields' => array('OoscChildByReporterTempDetails.*', 'od.od_district_name', 'ob.ob_block_name', 'Village.ov_village_name',
                        'od_permanent.od_district_name', 'ob_permanent.ob_block_name', 'Village_permanent.ov_village_name'),
                    'conditions' => $conditions,
                        )
        );
    }

    /*
     * @use Function to update status of child from modal popup on reported child listing page
     * @param child_id
     * @param child_status
     * @param child_reg_id
     */
    public function updateDetails($child_id = '', $child_status = '', $child_reg_id = '') {
        $return_result = '';
        if(!empty($child_id) && !empty($child_status)){
            //setting the constant parameter $child_status in update array
            $details = array(
                "ocbrtd_child_status" => $child_status,
            );
            //setting registration ID in update array only when status = 1 or 2 or 3 i.e. Child Identified
            if(in_array($child_status, [ 1, 2, 3])){
                $details['ocbrtd_child_registration_id'] = $child_reg_id;
            }
            $return_result = $this->updateAll($details,
                    array(
                        "ocbrtd_id" => $child_id
                    )
                );
        }
        return $return_result;
    }
    
    /*
     * @use Function to get users list for Quick Excel Export
     * @param $filterOptions -> the filter options which were selected on listing page when 'export' button wwas clicked
     * @param $limit -> upper limit of records to be fetched
     * Added by Saurav Choudhary (saurav.chaudhary@velsof.com)
     * Added on 09-Apr-2021
     */

    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all",
                    array(
                    'joins' => array(
                            //added joins for current address
                        array(
                        'table' => 'oosc_districts',
                                'type' => 'left',
                        'alias' => 'od',
                        'conditions' => array('od.od_id = OoscChildByReporterTempDetails.ocbrtd_district_id'),
                        ),
                        array(
                        'table' => 'oosc_blocks',
                                'type' => 'left',
                        'alias' => 'ob',
                        'conditions' => array('ob.ob_id = OoscChildByReporterTempDetails.ocbrtd_block_id'),
                        ),
                        array(
                            'table' => 'oosc_villages',
                                'type' => 'left',
                            'alias' => 'Village',
                            'conditions' => array('Village.ov_id = OoscChildByReporterTempDetails.ocbrtd_village_id'),
                        ),
                            //added joins for permanent address
                            array(
                                'table' => 'oosc_districts',
                                'type' => 'left',
                                'alias' => 'od_permanent',
                                'conditions' => array('od_permanent.od_id = OoscChildByReporterTempDetails.ocbrtd_district_id_permanent'),
                            ),
                            array(
                                'table' => 'oosc_blocks',
                                'type' => 'left',
                                'alias' => 'ob_permanent',
                                'conditions' => array('ob_permanent.ob_id = OoscChildByReporterTempDetails.ocbrtd_block_id_permanent'),
                            ),
                            array(
                                'table' => 'oosc_villages',
                                'type' => 'left',
                                'alias' => 'Village_permanent',
                                'conditions' => array('Village_permanent.ov_id = OoscChildByReporterTempDetails.ocbrtd_village_id_permanent'),
                            ),
                    ),
                    'fields' => array(
                        'OoscChildByReporterTempDetails.*', 'od.od_district_name', 'ob.ob_block_name', 'Village.ov_village_name',
                            'od_permanent.od_district_name', 'ob_permanent.ob_block_name', 'Village_permanent.ov_village_name'),
                    //EOC
                    "conditions" => $filterOptions,
                    //    "conditions" => array(),
                    "order" => array("ocbrtd_id desc"),
                        "limit" => $limit,
                        )
                );
        }
    }
    
    /*
     * @use Function to get reported children list 
     * @param $filterOptions -> the filter options which were selected on listing page when 'export' button wwas clicked
     * Added by Saurav Choudhary (saurav.chaudhary@velsof.com)
     * Added on 16-Apr-2021
     */

    public function getAll($filterOptions = array()) {
        if (isset($filterOptions) && is_array($filterOptions)) {
            return $this->find("all", array(
                        'joins' => array(
                            array(
                                'table' => 'oosc_children_temp_details',
                                'type' => 'left',
                                'alias' => 'OoscChildrenTempDetails',
                                'conditions' => array('OoscChildrenTempDetails.ocd_id = OoscChildByReporterTempDetails.ocbrtd_child_registration_id'),
                            )
                        ),
                        "fields" => array(
                            'OoscChildByReporterTempDetails.*', 'OoscChildrenTempDetails.ocd_enrolment_status', 'OoscChildrenTempDetails.ocd_education_status', 'OoscChildrenTempDetails.ocd_gender'),
                        "conditions" => $filterOptions,
                            )
            );
        }
    }
    
   /**
    * Function getReportedOoscByGender added by Saurav Choudhary on 16-Apr-2021 - To "Reported OOSC By Gender" on reported oosc dashboard
    */
    public function getReportedOoscByGender($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ocbrtd_status'] = '1';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ocbrtd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ocbrtd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocbrtd_child_age >='] = $age_group_array[0];
            $conditions['ocbrtd_child_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(OoscChildByReporterTempDetails.ocbrtd_id) as gender_count, ocbrtd_child_gender'),
                'group' => array('OoscChildByReporterTempDetails.ocbrtd_child_gender')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['gender_count'];
                $childrenData[$ooscRes['OoscChildByReporterTempDetails']['ocbrtd_child_gender']] = $ooscRes[0]['gender_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        return $childrenData;
    }
    
    /**
    * Function getReportedOoscBySourceOfInformation added by Saurav Choudhary on 16-Apr-2021 - To "Reported OOSC By Source of Information" on reported oosc dashboard
    */
    public function getReportedOoscBySourceOfInformation($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ocbrtd_status'] = '1';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ocbrtd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ocbrtd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocbrtd_child_age >='] = $age_group_array[0];
            $conditions['ocbrtd_child_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(OoscChildByReporterTempDetails.ocbrtd_id) as source_of_information_count, ocbrtd_source_of_info'),
                'group' => array('OoscChildByReporterTempDetails.ocbrtd_source_of_info')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['source_of_information_count'];
                $childrenData[$ooscRes['OoscChildByReporterTempDetails']['ocbrtd_source_of_info']] = $ooscRes[0]['source_of_information_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        return $childrenData;
    }

    /**
    * Function getReportedOoscByAge added by Saurav Choudhary on 16-Apr-2021 - To "Reported OOSC By Age" on reported oosc dashboard
    */
    public function getReportedOoscByAge($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ocbrtd_status'] = '1';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ocbrtd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ocbrtd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocbrtd_child_age >='] = $age_group_array[0];
            $conditions['ocbrtd_child_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(OoscChildByReporterTempDetails.ocbrtd_id) as age_count, ocbrtd_child_age'),
                'group' => array('OoscChildByReporterTempDetails.ocbrtd_child_age')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['age_count'];
                $childrenData[$ooscRes['OoscChildByReporterTempDetails']['ocbrtd_child_age']] = $ooscRes[0]['age_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        return $childrenData;
    }
    
    /**
    * Function getReportedOoscByReporterType added by Saurav Choudhary on 16-Apr-2021 - To "Reported OOSC By Reporter Type" on reported oosc dashboard
    */
    public function getReportedOoscByReporterType($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ocbrtd_status'] = '1';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ocbrtd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ocbrtd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocbrtd_child_age >='] = $age_group_array[0];
            $conditions['ocbrtd_child_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(OoscChildByReporterTempDetails.ocbrtd_id) as reporter_type_count, ocbrtd_reporter_type'),
                'group' => array('OoscChildByReporterTempDetails.ocbrtd_reporter_type')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['reporter_type_count'];
                $childrenData[$ooscRes['OoscChildByReporterTempDetails']['ocbrtd_reporter_type']] = $ooscRes[0]['reporter_type_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        return $childrenData;
    }
}
