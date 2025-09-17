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
class OoscUser extends AppModel {
    
    public $name = 'OoscUser';
    public $primaryKey = 'ou_id';    
    
    public $belongsTo = array(
        'OoscUserType' => array(
            'className' => 'OoscUserType',
            'foreignKey' => 'ou_user_type_id'
        ),
        'OoscUserArea' => array(
            'className' => 'OoscUserArea',
            'foreignKey' => false,
            'conditions' => array('OoscUserArea.oua_user_id = ou_id')
        ),
    );
    
    /*
      * Function to Get All User Type
      */
    function getAll() {
        return $this->find('all', array('order' => array('ou_user_first_name ASC')));
    }
	
	/*
     * Function to get Single user details for dropdown
     */
    public function getSingleUser($id) {
        if (isset($id) && !empty($id)) {
            return $this->find('all', array('conditions' => array('ou_id' => (int) $id)));
        }
    }
    
    /*
     * Function to validate login from Mobile App
     */
    public function validateLogin($username, $password) {
        if (isset($username) && !empty($username) && isset($password) && !empty($password)) {
            return $this->find('count', array('conditions' => array('ou_user_name' => $username, 'ou_password' => $password, 'ou_status' => '1')));
        }
    }
    
    /*
     * Function to get user details
     */
    public function getUser($id) {
        if (isset($id) && !empty($id)) {
            return $this->find('first', array('conditions' => array('ou_id' => (int) $id)));
        }
    }
    
    /**
     * Function to get Shiksha Sevak mapped to KRP
     */
    public function getKrpUsers($user_id, $fetch_type = '', $last_fetch_time = '') {
        if (isset($user_id) && !empty($user_id)) {
            switch ($fetch_type) {
                case 'full':
                    return $this->find("all", array("conditions" => array("ou_krp_id" => (int) $user_id, "ou_status" => 1)));
                    break;
                case 'partial':
                    return $this->find("all", array("conditions" => array("ou_krp_id" => (int) $user_id, "ou_status" => 1, "ou_date_updated >=" => $last_fetch_time)));
                    break;
                default:
                    return $this->find("all", array("conditions" => array("ou_krp_id" => (int) $user_id, "ou_status" => 1)));
                    break;
            }
            
        }
        return '';
    }
    
    /**
     * Function to get Shiksha Sevak Count mapped to KRP
     */
    public function getKrpUsersCount($user_id) {
        if (isset($user_id) && !empty($user_id)) {
            return $this->find("count", array("conditions" => array("ou_krp_id" => (int) $user_id, "ou_status" => 1)));
        }
        return '';
    }
    
    /*
     *  Function to get user details by username and which status is enabled 
     */
    public function getUserByUserName($user_name){
        if(isset($user_name) && !empty($user_name)){
            return $this->find('first',array('conditions'=>array('ou_user_name' => $user_name)));
        }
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
     * Function to get users list for Quick Excel Export
     */
    
    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ou_id desc"), "limit" => $limit));
        }
    }
    
    /*
     * Function to get users list for Full Excel Export
     */
    
    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ou_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get User by Name, DoB, Father name and Areas
     */
    public function getUserByNameAndArea($districtId, $blockId, $villageId, $panchayatId, $habitationId, $userName, $dob, $fatherName) {
        if (isset($districtId) && !empty($districtId) && isset($blockId) && !empty($blockId) && isset($villageId) && !empty($villageId) && isset($panchayatId) && !empty($panchayatId) && isset($habitationId) && !empty($habitationId) && isset($userName) && !empty($userName) && isset($dob) && !empty($dob) && isset($fatherName) && !empty($fatherName)) {
            return $this->find("first", array(
                    'conditions' => array(
                        'LOWER(ou_user_first_name)' => strtolower($userName),
                        'LOWER(ou_father_husband_name)' => strtolower($fatherName),
                        'ou_dob' => date("Y-m-d", strtotime($dob))
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_user_areas',
                            'alias' => 'oosc_user_areas',
                            'conditions' => array('oosc_user_areas.oua_user_id = ou_id', 'oosc_user_areas.oua_district_id' => $districtId, 'oosc_user_areas.oua_block_id' => $blockId, 'oosc_user_areas.oua_panchayat_id' => $panchayatId, 'oosc_user_areas.oua_village_id' => $villageId, 'oosc_user_areas.oua_habitation_id' => $habitationId)
                        )
                    )
                )
            );
        }
        return false;
    }
	
	/**
     * BOC: function getUserBySearch
     * Detail: This function to fetch all users on basis of passed parameters
     * This is added by Arihant Jain on 29-August-2020
     */
    public function getUserBySearch($search_term){
        if(isset($search_term) && !empty($search_term)){
        return $this->find('all',array('conditions' => array('OR' => array('ou_user_first_name like "%'.$search_term.'%"', 'ou_user_last_name like "%'.$search_term.'%"'))));
        }
    }
    /**
     * EOC: function getUserBySearch
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: updateDiseCodeSurveyor
     * PURPOSE: This function will update the username by dise code for the surveyor.
     * PARAMETERS:
     *  1. $id - User Id
     *  2. $dise_code - School code.
     * RETURN VALUES:
     *   1. N/A
     * CALLED FROM:
     *   1. \app\Controller\UsersController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 18-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function updateDiseCodeSurveyor($id, $dise_code){
        $return_result = '';
        if(!empty($id) && !empty($dise_code)) {
            $return_result = $this->updateAll(
                array(
                    "ou_user_name" => "'".$dise_code."'",
                ),
                array(
                    "ou_id" => (int) $id,
                    "ou_user_type_id" => 8,
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: updateDiseCodeSurveyor
     * PM ID: 119820
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetailsBySurveyorId
     * PURPOSE: This function will fetch the school name and code by the surveyor user id.
     * RETURN VALUES:
     *   1. N/A
     * CALLED FROM:
     *   1. \app\Controller\UsersController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 18-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
     * Changes done by Arihant Jain on 21-Jan-2021 to handle the multiple users for one school
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetailsBySurveyorId($user_id = '', $not_include_user_type = 0){
        $return_result = array();
        if($not_include_user_type == 1){
            if(!empty($user_id)) {
                $return_result = $this->find('all', array(
                    'fields' => array(
                        'OoscDiseCode.odc_dise_code',
                        'OoscDiseCode.odc_school_name',
                    ),
                    'joins' => array(
                        //array(
                        //    'table' => 'oosc_user_areas',
                        //    'type' => 'inner',
                        //    'alias' => 'OoscUserArea',
                        //    'conditions' => array('OoscUserArea.oua_user_id = OoscUser.ou_id')
                        //),
                        array(
                            'table' => 'oosc_dise_codes',
                            'type' => 'inner',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscUserArea.oua_dise_code_id')
                        )
                    ),
                    'conditions' => array(
                        'OoscUser.ou_id' => $user_id
                    )
                ));
            }
        }else{
        if(!empty($user_id)) {
            $return_result = $this->find('all', array(
                'fields' => array(
                    'OoscDiseCode.odc_dise_code',
                    'OoscDiseCode.odc_school_name',
                ),
                'joins' => array(
                    //array(
                    //    'table' => 'oosc_user_areas',
                    //    'type' => 'inner',
                    //    'alias' => 'OoscUserArea',
                    //    'conditions' => array('OoscUserArea.oua_user_id = OoscUser.ou_id')
                    //),
                    array(
                        'table' => 'oosc_dise_codes',
                        'type' => 'inner',
                        'alias' => 'OoscDiseCode',
                        'conditions' => array('OoscDiseCode.odc_id = OoscUserArea.oua_dise_code_id')
                    )
                ),
                'conditions' => array(
                    'OoscUser.ou_user_type_id' => 8,//for surveyor
                    'OoscUser.ou_id' => $user_id
                )
            ));
            }
        }
        return $return_result;
    }
    /* End:
     * Function Name: getSchoolDetailsBySurveyorId
     * PM ID: 119820
     */
    
    
    /* Start:
     * Function Name: updateHouseholdApproxCount
     * PURPOSE: This function will update household approx count on users table
     * PARAMETERS:
     *  1. $user_id - User Id
     *  2. $household_approx_count - Household approx count which will come from app
     * RETURN VALUES:
     *   1. N/A
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 18-Dec-2020
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function updateHouseholdApproxCount($user_id = '', $household_approx_count = ''){
        //This code has been added to unbind the belongsto relation in query while updating the record/column in the model table only. This is simply removing the unwanted joins here in this update query. Added by Arihant Jain on 07-Dec-2021 (PM iD: 126295)
        $this->unbindModel(array(
                'belongsTo' => array_keys($this->belongsTo),
        ), true);
        //End of Code - added by Arihant Jain on 07-Dec-2021
        $return_result = '';
        if(!empty($user_id) && !empty($household_approx_count)) {
            $return_result = $this->updateAll(
                array(
                    "ou_household_approx_count" => $household_approx_count,
                ),
                array(
                    "ou_id" => (int) $user_id,
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: updateHouseholdApproxCount
     * PM ID:
     */
    
    /*
     *  Function to get user details by reset password token  
     */
    public function getUserByResetPasswordToken($reset_password_token){
        if(isset($reset_password_token) && !empty($reset_password_token)){
            return $this->find('first',array('conditions'=>array('ou_reset_password_token' => $reset_password_token)));
        }
    }
    
    /*
     * Function to validate user old password
     * Arihant Jain on 01-Oct-2021
     * PMS Id: 124804
     */
    public function validateOldPassword($userid, $password) {
        if (isset($userid) && !empty($userid) && isset($password) && !empty($password)) {
            return $this->find('count', array('conditions' => array('ou_id' => $userid, 'ou_password' => $password)));
        }
    }
    
}
