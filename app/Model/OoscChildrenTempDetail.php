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
class OoscChildrenTempDetail extends AppModel {
    
    public $name = 'OoscChildrenTempDetail';
    public $primaryKey = 'ocd_id';    
    public $belongsTo = array(
        'OoscHouseholdTempDetails' => array(
            'className'     => 'OoscHouseholdTempDetail',
            'foreignKey'    => 'ocd_household_id'
        )        
    );
    
    /**
     * Function to get All children details
     */
    public function getAllChildrenDetails($user_id, $household_id, $added_to_coaching = '', $added_to_school = '', $check_for_enrolment_only_status = 0, $dise_codes = array()) {
        if (isset($user_id) && !empty($user_id) && isset($household_id) && !empty($household_id)) {
            
            $conditions = array();
            //$conditions['ocd_user_id'] = (int) $user_id;
            $conditions['ocd_household_id'] = (int) $household_id;
            if (isset($added_to_coaching) && $added_to_coaching != '') {
                $conditions['ocd_added_to_coaching'] = (int) $added_to_coaching;
            }
            if (isset($added_to_school) && $added_to_school != '') {
                $conditions['ocd_added_to_school'] = (int) $added_to_school;
            }
            
            //BOC: Added by Arihant Jain on 08-Jan-2021 to monitor that child also which is enrolled in this area from outside and to send only that particular child
            if(isset($check_for_enrolment_only_status) && $check_for_enrolment_only_status == '1'){
                $conditions['ocd_dise_code'] = $dise_codes;
            }
            //EOC: Added by Arihant Jain on 08-Jan-2021 to monitor that child also which is enrolled in this area from outside and to send only that particular child
            
            $surveyDetails = $this->find('all', array(
                    'conditions' => $conditions,
                    'order' => array('ocd_id DESC')
                )
            );
            
            return $surveyDetails;
        }
        //BOC: Made changes to fetch the details of the survery without serveyor id. So that we can get the details for the Approve/Disapprove functionality. By Akash Roshan On 10-November-2020 PM ID: 119820
        else if (isset($household_id) && !empty($household_id)) {
            $conditions = array();
            //$conditions['ocd_user_id'] = (int) $user_id;
            $conditions['ocd_household_id'] = (int) $household_id;
            
            //BOC: Added by Arihant Jain on 08-Jan-2021 to monitor that child also which is enrolled in this area from outside and to send only that particular child
            if(isset($check_for_enrolment_only_status) && $check_for_enrolment_only_status == '1'){
                $conditions['ocd_dise_code'] = $dise_codes;
            }
            //EOC: Added by Arihant Jain on 08-Jan-2021 to monitor that child also which is enrolled in this area from outside and to send only that particular child
            
            $surveyDetails = $this->find('all', array(
                    'conditions' => $conditions,
                    'order' => array('ocd_id DESC')
                )
            );
            return $surveyDetails;
        }
        //EOC: Made changes to fetch the details of the survery without serveyor id. So that we can get the details for the Approve/Disapprove functionality. By Akash Roshan On 10-November-2020 PM ID: 119820
        return '';
    }
    
    /**
     * Function to get All children details
     */
    public function getHouseholdIdsByDiseCode($dise_codes = array()) {
        if (isset($dise_codes) && !empty($dise_codes)) {
            $surveyDetails = $this->find('all', array(
                    'fields' => array('ocd_household_id'),
                    'conditions' => array(
                        'ocd_dise_code' => $dise_codes
                    ),
                    'group' => array('ocd_household_id'),
                    'order' => array('ocd_id DESC')
                )
            );
            return $surveyDetails;
        }
        return '';
    }
    
    /**
     * Function to Insert/Update children Details into DB
     * Added the type parameter in the API. It can have value - 1/2/3 (1 - Survey, 2 - Planning, 3 - Monitoring)
     */
    public function updateDetails($survey_id, $user_id, $data, $type) {
        if (isset($survey_id) && !empty($survey_id) && isset($user_id) && !empty($user_id) && isset($data) && is_array($data) && !empty($data) && !empty($type)) {
	    $return_data = array();
            if (isset($data['children'])) {
                $childCounter = 0;
                App::import("model", "OoscChildrenMonitoringTempDetail");
                $this->OoscChildrenMonitoringTempDetail = new OoscChildrenMonitoringTempDetail();
                
                foreach ($data['children'] as $child) {
                    if (isset($child['id']) && !empty($child['id'])) {
                        $updateData = array();
                        //Update Children Details
                        $updateData['OoscChildrenTempDetail'] = array(
                            'ocd_id' => $child['id'],
                            'ocd_user_id' => (int) $user_id,
                            'ocd_household_id' => (int) $survey_id,
                            'ocd_household_code' => $child['household_code'],
                            'ocd_sno' => $child['s_no'],
                            'ocd_child_name' => $child['child_name'],
                            'ocd_father_name' => $child['father_name'],
                            'ocd_mother_name' => $child['mother_name'],
                            'ocd_dob' => date("Y-m-d", strtotime($child['dob'])),
                            'ocd_age' => (int) $child['age'],
                            'ocd_gender' => (int) $child['gender'],
                            'ocd_marital_status' => isset($child['marital_status']) && $child['marital_status'] != NULL && $child['marital_status'] != ''? (int) $child['marital_status']: 36,
                            'ocd_aadhaar_status' => (int) $child['aadhar_status'],
                            'ocd_aadhaar_number' => $child['aadhar_number'],
                            'ocd_dob_verification_source' => (int) $child['dob_source'],
                            'ocd_is_child_disabled' => (int) $child['is_child_disabled'],
                            'ocd_disability_type' => (int) $child['disability_type'],
                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_seeing_status' => (int) $child['seeing_status'],
                            'ocd_hearing_status' => (int) $child['hearing_status'],
                            'ocd_walking_status' => (int) $child['walking_status'],
                            'ocd_fine_motor_status' => (int) $child['fine_motor_status'],
                            'ocd_comm_understanding_status' => (int) $child['comm_understanding_status'],
                            'ocd_comm_understood_status' => (int) $child['comm_understood_status'],
                            'ocd_concentrating_status' => (int) $child['concentrating_status'],
                            'ocd_accepting_change_status' => (int) $child['accepting_change_status'],
                            'ocd_behaviour_status' => (int) $child['behaviour_status'],
                            'ocd_making_friends_status' => (int) $child['making_friends_status'],
                            'ocd_is_child_engaged_work' => (int) $child['is_child_engaged'],
                            'ocd_work_status_last_30_days' => (int) $child['work_status'],
                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_education_status' => (int) $child['education_status'],
                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_enrolled_class' => (int) $child['enrolled_class'],
                            'ocd_enrolled_institute' => (int) $child['enrolled_institute'],
                            'ocd_is_commuting_outside' => (int) $child['is_commuting_outside'],
                            'ocd_mode_of_transport' => (int) $child['mode_of_transport'],
                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_dropout_class' => $child['dropout_class'],
                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_school_distance' => $child['school_distance'],
                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_covid_reason' => $child['covid_reason'],
                            'ocd_enrol_plan' => (int) $child['enroll_plan'],
                            'ocd_planning_status' => 1,
                            'ocd_child_status' => is_array($child['child_status'])?implode(',', $child['child_status']): $child['child_status'],
                            'ocd_first_reason' => (int) $child['reason1'],
                            'ocd_second_reason' => (int) $child['reason2'],
                        );
                        //2 - Planning
                        if($type == 2) {
                            if(isset($child['planning_details'])) {
                                $updateData['OoscChildrenTempDetail']['ocd_enrol_plan'] = (int) $child['planning_details']['enroll_plan'];
                            }
                            if(isset($child['enrolment_details'])) {
                                $updateData['OoscChildrenTempDetail']['ocd_where_enrol'] = (int) $child['planning_details']['where_enrol'];
                                $updateData['OoscChildrenTempDetail']['ocd_enrolment_status'] = (int) $child['planning_details']['admission_status'];
                                $updateData['OoscChildrenTempDetail']['ocd_dise_code'] = (int) $child['planning_details']['school_code'];
                                $updateData['OoscChildrenTempDetail']['ocd_name_of_institute'] = $child['planning_details']['name_of_institute'];
                                $updateData['OoscChildrenTempDetail']['ocd_enrolling_class'] = (int) $child['planning_details']['enrolling_class'];
                                $updateData['OoscChildrenTempDetail']['ocd_admission_date'] = date_format(date_create($child['planning_details']['admission_date']),"Y-m-d H:i:s");
                                $updateData['OoscChildrenTempDetail']['ocd_no_admission_reason'] = (int) $child['planning_details']['no_admission_reason'];
                            }
                        } 
                        //3 - Monitoring
                        else if($type == 3 && isset($child['monitoring_details'])) {
                            $updateData['OoscChildrenTempDetail']['ocd_last_followup_status'] = (int) $child['monitoring_details']['followup_status'];
                            $updateData['OoscChildrenTempDetail']['ocd_child_received_materials'] = (int) $child['monitoring_details']['child_received_materials'];
                            $updateData['OoscChildrenTempDetail']['ocd_learning_progress'] = (int) $child['monitoring_details']['learning_progress'];
                        }
                        if ($this->save($updateData)) {
                            $childCounter++;
                            $return_data[] = array(
                                'child_id' => $child['id'],
                                'sno' => $child['s_no']
                            );
                        }
                    } else {
                        $updateData = array();
                        //Insert Children Details
                        $this->create();
                        $updateData['OoscChildrenTempDetail'] = array(
                            'ocd_user_id' => (int) $user_id,
                            'ocd_household_id' => (int) $survey_id,
                            'ocd_household_code' => $child['household_code'],
                            'ocd_sno' => $child['s_no'],
                            'ocd_child_name' => $child['child_name'],
                            'ocd_father_name' => $child['father_name'],
                            'ocd_mother_name' => $child['mother_name'],
                            'ocd_dob' => date("Y-m-d", strtotime($child['dob'])),
                            'ocd_age' => $child['age'],
                            'ocd_gender' => $child['gender'],
                            'ocd_marital_status' => isset($child['marital_status']) && $child['marital_status'] != NULL && $child['marital_status'] != ''? (int) $child['marital_status']: 36,
                            'ocd_aadhaar_status' => (int) $child['aadhar_status'],
                            'ocd_aadhaar_number' => $child['aadhar_number'],
                            'ocd_dob_verification_source' => (int) $child['dob_source'],
                            'ocd_is_child_disabled' => $child['is_child_disabled'],
                            'ocd_disability_type' => (int) $child['disability_type'],
                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_seeing_status' => (int) $child['seeing_status'],
                            'ocd_hearing_status' => (int) $child['hearing_status'],
                            'ocd_walking_status' => (int) $child['walking_status'],
                            'ocd_fine_motor_status' => (int) $child['fine_motor_status'],
                            'ocd_comm_understanding_status' => (int) $child['comm_understanding_status'],
                            'ocd_comm_understood_status' => (int) $child['comm_understood_status'],
                            'ocd_concentrating_status' => (int) $child['concentrating_status'],
                            'ocd_accepting_change_status' => (int) $child['accepting_change_status'],
                            'ocd_behaviour_status' => (int) $child['behaviour_status'],
                            'ocd_making_friends_status' => (int) $child['making_friends_status'],
                            'ocd_is_child_engaged_work' => $child['is_child_engaged'],
                            'ocd_work_status_last_30_days' => (int) $child['work_status'],
                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_education_status' => $child['education_status'],
                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_enrolled_class' => $child['enrolled_class'],
                            'ocd_enrolled_institute' => $child['enrolled_institute'],
                            'ocd_is_commuting_outside' => (int) $child['is_commuting_outside'],
                            'ocd_mode_of_transport' => (int) $child['mode_of_transport'],
                            'ocd_school_distance' => $child['school_distance'],
                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                            'ocd_dropout_class' => $child['dropout_class'],
                            'ocd_covid_reason' => $child['covid_reason'],
                            'ocd_enrol_plan' => (int) $child['enroll_plan'],
                            'ocd_planning_status' => 1,
                            'ocd_child_status' => is_array($child['child_status'])?implode(',', $child['child_status']): $child['child_status'],
                            'ocd_first_reason' => $child['reason1'],
                            'ocd_second_reason' => $child['reason2'],
                            'ocd_date_added' => date("Y-m-d H:i:s"),
                        );
                        //2 - Planning
                        if($type == 2) {
                            if(isset($child['planning_details'])) {
                                $updateData['OoscChildrenTempDetail']['ocd_enrol_plan'] = (int) $child['planning_details']['enroll_plan'];
                            }
                            if(isset($child['enrolment_details'])) {
                                $updateData['OoscChildrenTempDetail']['ocd_where_enrol'] = (int) $child['planning_details']['where_enrol'];
                                $updateData['OoscChildrenTempDetail']['ocd_enrolment_status'] = (int) $child['planning_details']['admission_status'];
                                $updateData['OoscChildrenTempDetail']['ocd_dise_code'] = (int) $child['planning_details']['school_code'];
                                $updateData['OoscChildrenTempDetail']['ocd_name_of_institute'] = $child['planning_details']['name_of_institute'];
                                $updateData['OoscChildrenTempDetail']['ocd_enrolling_class'] = (int) $child['planning_details']['enrolling_class'];
                                $updateData['OoscChildrenTempDetail']['ocd_admission_date'] = date_format(date_create($child['planning_details']['admission_date']),"Y-m-d H:i:s");
                                $updateData['OoscChildrenTempDetail']['ocd_no_admission_reason'] = (int) $child['planning_details']['no_admission_reason'];
                            }
                        } 
                        //3 - Monitoring
                        else if($type == 3 && isset($child['monitoring_details'])) {
                            $updateData['OoscChildrenTempDetail']['ocd_last_followup_status'] = (int) $child['monitoring_details']['followup_status'];
                            $updateData['OoscChildrenTempDetail']['ocd_child_received_materials'] = (int) $child['monitoring_details']['child_received_materials'];
                            $updateData['OoscChildrenTempDetail']['ocd_learning_progress'] = (int) $child['monitoring_details']['learning_progress'];
                        }
                        
                        
//                        if ($inserted_id = $this->save($updateData)) {
                        if ($this->save($updateData)) {
                            $childCounter++;
                            $return_data[] = array(
                                'child_id' => $child['id'],
                                'sno' => $child['s_no']
                            );
                        }
                    }
                    //BOC: Added code to save the monotiroing details in the table.
                    if($type == 3 && isset($child['monitoring_details'])) {
                        $monitoringData = array();
                        //Update Children Details
                        $monitoringData['OoscChildrenMonitoringTempDetail'] = array(
                            'ocmd_user_id' => (int) $user_id,
                            'ocmd_survey_id' => (int) $survey_id,
                            'ocmd_followup_date' => date_format(date_create($child['monitoring_details']['followup_date']),"Y-m-d H:i:s"),
                            'ocmd_followup_status' => (int) $child['monitoring_details']['followup_status'],
                            'ocmd_learning_progress' => (int) $child['monitoring_details']['learning_progress'],
                        );
                        //BOC: Checking if the entry already exist or not.
                        $ischild_monitoring_exist = $this->OoscChildrenMonitoringTempDetail->isChildMonitoringExist($user_id, $survey_id);
                        if(isset($ischild_monitoring_exist['OoscChildrenMonitoringTempDetail']['ocmd_id']) && !empty($ischild_monitoring_exist['OoscChildrenMonitoringTempDetail']['ocmd_id'])) {
                            $this->OoscChildrenMonitoringTempDetail->id = $ischild_monitoring_exist['OoscChildrenMonitoringTempDetail']['ocmd_id'];
                        } else {
                            $this->OoscChildrenMonitoringTempDetail->create();
                            $monitoringData['OoscChildrenMonitoringTempDetail']['ocmd_date_added'] = date("Y-m-d H:i:s");
                        }
                        //EOC: Checking if the entry already exist or not.
                        $this->OoscChildrenMonitoringTempDetail->save($monitoringData);
                    }
                    //EOC: Added code to save the monotiroing details in the table.
                }
                
                //Verify that all the details have been added/updated into the DB
                if ($childCounter == count($data['children'])) {
                    return $return_data;
                }
            }
            return false;
        }        
        return false;
    }
    
    /**
     * Function to check if S.No. already exist
     */
    public function isChildSnoExist($household_id, $child) {
        if (isset($household_id) && !empty($household_id) && isset($child) && is_array($child)) {
            if (isset($child['id']) && !empty($child['id'])) {
                return $this->find("count", array(
                        'conditions' => array(
                            'ocd_household_id' => (int) $household_id,
                            'ocd_sno' => $child['s_no'],
                            'ocd_id !=' => (int) $child['id']
                        )
                    )
                );
            } else {
                return $this->find("count", array(
                        'conditions' => array(
                            'ocd_household_id' => (int) $household_id,
                            'ocd_sno' => $child['s_no']
                        )
                    )
                );
            }
        }
    }
    
    /**
     * Function to add child to coaching
     */
    public function addToCoaching($survey_id) {
        if (isset($survey_id) && !empty($survey_id)) {
            $this->id = $survey_id;
            $updateData = array();
            $updateData['OoscChildrenTempDetail'] = array(
                'ocd_added_to_coaching' => 1,
                'ocd_date_added_to_coaching' => date("Y-m-d H:i:s")
            );
            if ($this->save($updateData)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to add child to school
     */
    public function addToSchool($survey_id) {
        if (isset($survey_id) && !empty($survey_id)) {
            $this->id = $survey_id;
            $updateData = array();
            $updateData['OoscChildrenTempDetail'] = array(
                'ocd_added_to_school' => 1,
                'ocd_date_added_to_school' => date("Y-m-d H:i:s")
            );
            if ($this->save($updateData)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to get total children surveyed of a region
     */
    public function getChildrenSurveyed($type, $households) {
        if (isset($type) && !empty($type)) {
            switch ($type) {
                case 'count':
                    return $this->find('count', array(
                            'conditions' => array(
                                'ocd_household_id' => $households
                            )
                        )
                    );
                    break;
                case 'list':
                    return $this->find('all', array(
                            'conditions' => array(
                                'ocd_household_id' => $households
                            )
                        )
                    );
                    break;
            }
        }
        return '';
    }
    
    /**
     * Function to get total children not reviewed in last 2 months
     */
    public function getChildrenNotReviewed($type, $households, $childrenReviewed) {
        if (isset($type) && !empty($type)) {
            switch ($type) {
                case 'count':
                    return $this->find('count', array(
                            'conditions' => array(
                                'ocd_household_id' => $households,
                                'ocd_id NOT' => $childrenReviewed
                            )
                        )
                    );
                    break;
                case 'list':
                    return $this->find('all', array(
                            'conditions' => array(
                                'ocd_household_id' => $households,
                                'ocd_id NOT' => $childrenReviewed
                            )
                        )
                    );
                    break;
            }
        }
        return '';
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
//            BOC neeraj.kumar@velsof.com 12-Sep-2019 Added 2 new column for getting district name and block name
            return $this->find("all",
                    array(
                    'joins' => array(
                        array(
                        'table' => 'oosc_districts',
                        'type' => 'inner',
                        'alias' => 'od',
                        'conditions' => array('od.od_id = OoscHouseholdTempDetails.ohd_district_id'),
                        ),
                        array(
                        'table' => 'oosc_blocks',
                        'type' => 'inner',
                        'alias' => 'ob',
                        'conditions' => array('ob.ob_id = OoscHouseholdTempDetails.ohd_block_id'),
                        ),
                        //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
                        array(
                            'table' => 'oosc_villages',
                            'type' => 'inner',
                            'alias' => 'Village',
                            'conditions' => array('Village.ov_id = OoscHouseholdTempDetails.ohd_village_id'),
                        ),
                        array(
                            'table' => 'oosc_habitations',
                            'type' => 'inner',
                            'alias' => 'Habitation',
                            'conditions' => array('Habitation.oh_id = OoscHouseholdTempDetails.ohd_habitation_id'),
                        ),
                        array(
                           'table' => 'oosc_users',
                           'type' => 'inner',
                           'alias' => 'ou',
                           'conditions' => array('ou.ou_id = OoscChildrenTempDetail.ocd_user_id'),                        
                       )
                    ),
                    'fields' => array('od.od_district_name','ob.ob_block_name','ou.ou_user_first_name','ou.ou_user_last_name',
                        'Habitation.oh_habitation_name','Village.ov_village_name','OoscHouseholdTempDetails.*','OoscChildrenTempDetail.*'),
                    //EOC
                    "conditions" => $filterOptions,
                    "order" => array("ocd_id desc"), "limit" => $limit)
                );
        }
    }

    /*
     * Function to get users list for Full Excel Export
     */

    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", 
                        //BOC neeraj.kumar@velsof.com 16-Sep-2019 Added 3 new column for getting district name and block name
                        array(
                            'joins' => array(
                            array(
                            'table' => 'oosc_districts',
                            'type' => 'inner',
                            'alias' => 'od',
                            'conditions' => array('od.od_id = OoscHouseholdTempDetails.ohd_district_id'),
                            ),
                            array(
                            'table' => 'oosc_blocks',
                            'type' => 'inner',
                            'alias' => 'ob',
                            'conditions' => array('ob.ob_id = OoscHouseholdTempDetails.ohd_block_id'),
                            ),
                                //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
                            array(
                                'table' => 'oosc_villages',
                                'type' => 'inner',
                                'alias' => 'Village',
                                'conditions' => array('Village.ov_id = OoscHouseholdTempDetails.ohd_village_id'),
                            ),
                            array(
                                'table' => 'oosc_habitations',
                                'type' => 'inner',
                                'alias' => 'Habitation',
                                'conditions' => array('Habitation.oh_id = OoscHouseholdTempDetails.ohd_habitation_id'),
                            ),
                            array(
                               'table' => 'oosc_users',
                               'type' => 'inner',
                               'alias' => 'ou',
                               'conditions' => array('ou.ou_id = OoscChildrenTempDetail.ocd_user_id'),                        
                           )
                        ),
                        'fields' => array('od.od_district_name','ob.ob_block_name','ou.ou_user_first_name','ou.ou_user_last_name',
                        'Habitation.oh_habitation_name','Village.ov_village_name','OoscHouseholdTempDetails.*','OoscChildrenTempDetail.*'),
                        //EOC
                        "conditions" => $filterOptions, 
                        "order" => array("OoscChildrenTempDetail.ocd_id desc"), 
                        "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get total Families surveyed
     */
    public function totalChildrenSurveyed($type = '', $district = '', $block = '', $agegroup = '', $approvalStatus = '') {
        $conditions = array();
        //Type Condition
        if (isset($type) && !empty($type)) {
            switch ($type) {
                case 'all':
                    //Nothing to do
                    break;
                case 'never_enrolled':
                    $conditions['ocd_education_status'] = '45';
                    break;
                case 'dropped_out':
                    $conditions['ocd_education_status !='] = '45';
                    break;
            }
        }
        
        //Approval Sattus Condition
        if (isset($approvalStatus) && !empty($approvalStatus)) {
            $conditions['OoscHouseholdTempDetail.ohd_approval_status'] = $approvalStatus;
        }
        
        //District Condition
        if (isset($district) && !empty($district)) {
            $conditions['OoscHouseholdTempDetail.ohd_district_id'] = $district;
        }
        
        //Block Condition
        if (isset($block) && !empty($block)) {
            $conditions['OoscHouseholdTempDetail.ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        return $this->find("count", array(
            "conditions" => $conditions,
            'joins' => array(
                    array(
                            'type' => 'INNER',
                            'table' => 'oosc_household_temp_details',
                            'alias' => 'OoscHouseholdTempDetail',
                            'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
            ),
        ));
    }
    
    /**
     * Function to get male/female children by Age Group
     */
    public function getTotalChildrenByAgeGroup($district = '', $block = '') {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get male/female OOSC children by Age Group
     */
    public function getTotalOoscChildrenByAgeGroup($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['OoscHouseholdTempDetail.ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['OoscHouseholdTempDetail.ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get BPL/APL OOSC children by Age Group
     */
    public function getTotalOoscChildrenByEconomicStatus($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as bpl_count, OoscHouseholdTempDetail.ohd_is_in_bpl'),
                'group' => array('OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['bpl_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']] = $age_group[0]['bpl_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as bpl_count, OoscHouseholdTempDetail.ohd_is_in_bpl'),
                'group' => array('OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['bpl_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']] = $age_group[0]['bpl_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as bpl_count, OoscHouseholdTempDetail.ohd_is_in_bpl'),
                'group' => array('OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['bpl_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']] = $age_group[0]['bpl_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Education Status
     */
    public function getTotalOoscChildrenByEducationStatus($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_education_status')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as education_count, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_education_status')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['education_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['education_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_education_status')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as education_count, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_education_status')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['education_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['education_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_education_status')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as education_count, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_education_status')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['education_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['education_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Religion
     */
    public function getTotalOoscChildrenByReligion($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as religion_count, OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['religion_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_religion']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['religion_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as religion_count, OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['religion_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_religion']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['religion_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as religion_count, OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_religion, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['religion_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_religion']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['religion_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Social Group
     */
    public function getTotalOoscChildrenBySocialGroup($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as social_count, OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['social_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['social_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as social_count, OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['social_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['social_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as social_count, OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_social_group, OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['social_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][$age_group['OoscChildrenTempDetail']['ocd_gender']] = $age_group[0]['social_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons
     */
    public function getTotalOoscChildrenByReason($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get Overage children by Class
     */
    public function getTotalOverageChildrenByClass($district = '', $block = '', $filter_data = array()) {
        //BOC #115012 neeraj.kumar@velsof.com 13-Sep-2019 remove previous join because it create aumbiguity
        $this->recursive = -1;
        $childrenData = array();
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['OoscHouseholdTempDetail.ohd_district_id'] = (int)$district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['OoscHouseholdTempDetail.ohd_block_id'] = (int) $block;
        }
        
        //Condition to get children of class 1 to 8
        $conditions['ocd_enrolled_class >='] = '1'; 
        $conditions['ocd_enrolled_class <='] = '8'; 
        
        $sql = $this->find("all", array(
                'conditions' => $conditions, 
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )),
                'fields' => array('ocd_enrolled_class', 'ocd_gender', 'ocd_age')
            )
        );
        
        $overage_class_1_boys = 0; //Variable to hold count of boys who are overaged in Class 1
        $overage_class_1_girls = 0; //Variable to hold count of girls who are overaged in Class 1
        $overage_class_2_boys = 0; //Variable to hold count of boys who are overaged in Class 2
        $overage_class_2_girls = 0; //Variable to hold count of girls who are overaged in Class 2
        $overage_class_3_boys = 0; //Variable to hold count of boys who are overaged in Class 3
        $overage_class_3_girls = 0; //Variable to hold count of girls who are overaged in Class 3
        $overage_class_4_boys = 0; //Variable to hold count of boys who are overaged in Class 4
        $overage_class_4_girls = 0; //Variable to hold count of girls who are overaged in Class 4
        $overage_class_5_boys = 0; //Variable to hold count of boys who are overaged in Class 5
        $overage_class_5_girls = 0; //Variable to hold count of girls who are overaged in Class 5
        $overage_class_6_boys = 0; //Variable to hold count of boys who are overaged in Class 6
        $overage_class_6_girls = 0; //Variable to hold count of girls who are overaged in Class 6
        $overage_class_7_boys = 0; //Variable to hold count of boys who are overaged in Class 7
        $overage_class_7_girls = 0; //Variable to hold count of girls who are overaged in Class 7
        $overage_class_8_boys = 0; //Variable to hold count of boys who are overaged in Class 8
        $overage_class_8_girls = 0; //Variable to hold count of girls who are overaged in Class 8
        
        if ($sql) {
            foreach ($sql as $class_group) {
                switch ($class_group['OoscChildrenTempDetail']['ocd_enrolled_class']) {
                    //To check if child is enrolled in Class 1 and of greater than 7 years
                    case '1':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 7 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_1_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 7 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_1_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 2 and of greater than 8 years
                    case '2':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 8 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_2_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 8 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_2_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 3 and of greater than 9 years
                    case '3':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 9 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_3_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 9 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_3_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 4 and of greater than 10 years
                    case '4':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 10 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_4_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 10 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_4_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 4 and of greater than 11 years
                    case '5':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 11 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_5_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 11 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_5_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 6 and of greater than 12 years
                    case '6':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 12 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_6_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 12 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_6_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 7 and of greater than 13 years
                    case '7':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 13 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_7_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 13 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_7_girls++;
                        }
                        break;
                    //To check if child is enrolled in Class 8 and of greater than 14 years
                    case '8':
                        if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 14 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '1') {
                            $overage_class_8_boys++;
                        } else if ($class_group['OoscChildrenTempDetail']['ocd_age'] > 14 && $class_group['OoscChildrenTempDetail']['ocd_gender'] == '2') {
                            $overage_class_8_girls++;
                        }
                        break;
                }
            }
            
            $childrenData['class_1'][1] = $overage_class_1_boys;  //Overage count of boys of class 1
            $childrenData['class_1'][2] = $overage_class_1_girls; //Overage count of girls of class 1
            $childrenData['class_2'][1] = $overage_class_2_boys;  //Overage count of boys of class 2
            $childrenData['class_2'][2] = $overage_class_2_girls;  //Overage count of girls of class 2
            $childrenData['class_3'][1] = $overage_class_3_boys;  //Overage count of boys of class 3
            $childrenData['class_3'][2] = $overage_class_3_girls;  //Overage count of girls of class 3
            $childrenData['class_4'][1] = $overage_class_4_boys;  //Overage count of boys of class 4
            $childrenData['class_4'][2] = $overage_class_4_girls;  //Overage count of girls of class 4
            $childrenData['class_5'][1] = $overage_class_5_boys;  //Overage count of boys of class 5
            $childrenData['class_5'][2] = $overage_class_5_girls;  //Overage count of girls of class 5
            $childrenData['class_6'][1] = $overage_class_6_boys;  //Overage count of boys of class 6
            $childrenData['class_6'][2] = $overage_class_6_girls;  //Overage count of girls of class 6
            $childrenData['class_7'][1] = $overage_class_7_boys;  //Overage count of boys of class 7
            $childrenData['class_7'][2] = $overage_class_7_girls;  //Overage count of girls of class 7
            $childrenData['class_8'][1] = $overage_class_8_boys;  //Overage count of boys of class 8
            $childrenData['class_8'][2] = $overage_class_8_girls;  //Overage count of girls of class 8
            
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Disabiity Status and Age Group
     */
    public function getTotalOoscChildrenByDisabilityStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as disability_count, ocd_is_child_disabled'),
                'group' => array('ocd_is_child_disabled')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['disability_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_is_child_disabled']] = $age_group[0]['disability_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as disability_count, ocd_is_child_disabled'),
                'group' => array('ocd_is_child_disabled')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['disability_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_is_child_disabled']] = $age_group[0]['disability_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as disability_count, ocd_is_child_disabled'),
                'group' => array('ocd_is_child_disabled')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['disability_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_is_child_disabled']] = $age_group[0]['disability_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Marital Status and Age Group
     */
    public function getTotalOoscChildrenByMaritalStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, ocd_marital_status'),
                'group' => array('ocd_marital_status')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, ocd_marital_status'),
                'group' => array('ocd_marital_status')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, ocd_marital_status'),
                'group' => array('ocd_marital_status')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Work Status and Age Group
     */
    public function getTotalOoscChildrenByWorkStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as work_count, ocd_is_child_engaged_work'),
                'group' => array('ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['work_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']] = $age_group[0]['work_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as work_count, ocd_is_child_engaged_work'),
                'group' => array('ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['work_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']] = $age_group[0]['work_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as work_count, ocd_is_child_engaged_work'),
                'group' => array('ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['work_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']] = $age_group[0]['work_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get Migrated/Not Migration OOSC children by Age Group
     */
    public function getTotalOoscChildrenByMigrationStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as migration_count, OoscHouseholdTempDetail.ohd_who_migrated'),
                'group' => array('OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['migration_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']] = $age_group[0]['migration_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as migration_count, OoscHouseholdTempDetail.ohd_who_migrated'),
                'group' => array('OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['migration_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']] = $age_group[0]['migration_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as migration_count, OoscHouseholdTempDetail.ohd_who_migrated'),
                'group' => array('OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['migration_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']] = $age_group[0]['migration_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get Main Occupation OOSC children by Age Group
     */
    public function getTotalOoscChildrenByOccupation($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as occupation_count, OoscHouseholdTempDetail.ohd_main_occupation'),
                'group' => array('OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['occupation_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']] = $age_group[0]['occupation_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as occupation_count, OoscHouseholdTempDetail.ohd_main_occupation'),
                'group' => array('OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['occupation_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']] = $age_group[0]['occupation_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as occupation_count, OoscHouseholdTempDetail.ohd_main_occupation'),
                'group' => array('OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['occupation_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']] = $age_group[0]['occupation_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Household Gender
     */
    public function getTotalOoscChildrenByHouseholdGender($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, OoscHouseholdTempDetail.ohd_household_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_household_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_household_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, OoscHouseholdTempDetail.ohd_household_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_household_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_household_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, OoscHouseholdTempDetail.ohd_household_gender'),
                'group' => array('OoscHouseholdTempDetail.ohd_household_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['gender_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_household_gender']] = $age_group[0]['gender_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Household Marital Status
     */
    public function getTotalOoscChildrenByHouseholdMarital($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        } else {
            //Out of School Condition
            $conditions['ocd_education_status'] = array(48, 49, 50); //4,5 and 6
        }
                
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, OoscHouseholdTempDetail.ohd_marital_status'),
                'group' => array('OoscHouseholdTempDetail.ohd_marital_status')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_35'][$age_group['OoscHouseholdTempDetail']['ohd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, OoscHouseholdTempDetail.ohd_marital_status'),
                'group' => array('OoscHouseholdTempDetail.ohd_marital_status')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_613'][$age_group['OoscHouseholdTempDetail']['ohd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_count, OoscHouseholdTempDetail.ohd_marital_status'),
                'group' => array('OoscHouseholdTempDetail.ohd_marital_status')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['marital_count'];
                $childrenData['age_group_1418'][$age_group['OoscHouseholdTempDetail']['ohd_marital_status']] = $age_group[0]['marital_count'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Gender
     */
    public function getTotalOoscChildrenByReasonAndGender($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_gender, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_gender')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_gender, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_gender')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_gender, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_gender')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_gender']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Social Group
     */
    public function getTotalOoscChildrenByReasonAndSocialGroup($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_social_group, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_social_group')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_social_group, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_social_group')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_social_group, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_social_group')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_social_group']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Religion
     */
    public function getTotalOoscChildrenByReasonAndReligion($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_religion, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_religion')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_religion, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_religion')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_religion, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_religion')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_religion']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Economic Status
     */
    public function getTotalOoscChildrenByReasonAndEconomicStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_is_in_bpl, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_is_in_bpl, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_is_in_bpl, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_is_in_bpl')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_is_in_bpl']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Main Occupation
     */
    public function getTotalOoscChildrenByReasonAndOccupation($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_main_occupation, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_main_occupation, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_main_occupation, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_main_occupation')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_main_occupation']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Migration Status
     */
    public function getTotalOoscChildrenByReasonAndMigrationStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_who_migrated, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_who_migrated, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, OoscHouseholdTempDetail.ohd_who_migrated, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'OoscHouseholdTempDetail.ohd_who_migrated')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscHouseholdTempDetail']['ohd_who_migrated']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Work Status
     */
    public function getTotalOoscChildrenByReasonAndWorkStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_is_child_engaged_work, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_is_child_engaged_work, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_is_child_engaged_work, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_is_child_engaged_work')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_is_child_engaged_work']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * Function to get OOSC children by Age Group and Reasons and Education Status
     */
    public function getTotalOoscChildrenByReasonAndEducationStatus($district = '', $block = '', $filter_data = array()) {
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for Gender
        if (isset($filter_data['gender']) && !empty($filter_data['gender'])) {
            $conditions['ocd_gender'] = $filter_data['gender'];
        }
        //Condition for disability
        if (isset($filter_data['disability']) && !empty($filter_data['disability'])) {
            $conditions['ocd_is_child_disabled'] = $filter_data['disability'];
        }
        //Condition for economic_status
        if (isset($filter_data['economic_status']) && !empty($filter_data['economic_status'])) {
            $conditions['OoscHouseholdTempDetail.ohd_is_in_bpl'] = $filter_data['economic_status'];
        }
        //Condition for migration_status
        if (isset($filter_data['migration_status']) && !empty($filter_data['migration_status'])) {
            switch ($filter_data['migration_status']) {
                case '1':
                    $conditions['OoscHouseholdTempDetail.ohd_who_migrated'] = array('33', '34', '35');
                    break;
                case '2':
                    $conditions['OoscHouseholdTempDetail.ohd_is_migrated'] = '2';
                    break;
            }
        }
        //Condition for work_status
        if (isset($filter_data['work_status']) && !empty($filter_data['work_status'])) {
            switch ($filter_data['work_status']) {
                case '1':
                    $conditions['ocd_is_child_engaged_work !='] = '44';
                    break;
                case '2':
                    $conditions['ocd_is_child_engaged_work'] = '44';
                    break;
            }
        }
        //Condition for social_group
        if (isset($filter_data['social_group']) && !empty($filter_data['social_group'])) {
            $conditions['OoscHouseholdTempDetail.ohd_social_group'] = $filter_data['social_group'];
        }
        //Condition for religion
        if (isset($filter_data['religion']) && !empty($filter_data['religion'])) {
            $conditions['OoscHouseholdTempDetail.ohd_religion'] = $filter_data['religion'];
        }
        //Condition for marital_status
        if (isset($filter_data['marital_status']) && !empty($filter_data['marital_status'])) {
            $conditions['ocd_marital_status'] = $filter_data['marital_status'];
        }
        //Condition for occupation
        if (isset($filter_data['occupation']) && !empty($filter_data['occupation'])) {
            $conditions['OoscHouseholdTempDetail.ohd_main_occupation'] = $filter_data['occupation'];
        }
        //Condition for education_status
        if (isset($filter_data['education_status']) && !empty($filter_data['education_status'])) {
            $conditions['ocd_education_status'] = $filter_data['education_status'];
        }
        
        //Get children of 3-5 years age group
        $conditions['ocd_age >='] = 3;
        $conditions['ocd_age <='] = 5;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_35 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_education_status')
            )
        );
        
        if ($age_group_35) {
            foreach ($age_group_35 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_35'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_35'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 6-13 years age group
        $conditions['ocd_age >='] = 6;
        $conditions['ocd_age <='] = 13;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_613 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_education_status')
            )
        );
        
        if ($age_group_613) {
            foreach ($age_group_613 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_613'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_613'][0] = $childrenCount;
        }
        
        $childrenCount = 0; //Reset Variable
        //Get children of 14-18 years age group
        $conditions['ocd_age >='] = 14;
        $conditions['ocd_age <='] = 18;
        
        $conditions['ocd_first_reason'] = array('58', '59', '60', '61', '62', '63', '64', '65', '66', '67');
        
        $age_group_1418 = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ocd_first_reason')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as reason_count, ocd_first_reason, ocd_education_status, OoscDropdownContent.odrc_value'),
                'group' => array('ocd_first_reason', 'ocd_education_status')
            )
        );
        
        if ($age_group_1418) {
            foreach ($age_group_1418 as $age_group) {
                $childrenCount += $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][0] = $age_group[0]['reason_count'];
                $childrenData['age_group_1418'][$age_group['OoscChildrenTempDetail']['ocd_first_reason']][$age_group['OoscChildrenTempDetail']['ocd_education_status']][1] = $age_group['OoscDropdownContent']['odrc_value'];
            }
            $childrenData['age_group_1418'][0] = $childrenCount;
        }
        
        return $childrenData;
        
    }
    
    /**
     * BOC #382084 neeraj.kumar@velsof.com
     * @date : 19-Dec-2019 
     * get children detail by id
     */
    public function getChildrenDetail($survey_id = ''){
        if(isset($survey_id) && !empty($survey_id)){
            return $this->find('first', array('conditions' => array('ocd_id' => (int) $survey_id),'order'=> array('ocd_id DESC')));
        }else{
            return array();
        }        
    }
    //Function to add the planning details of the children.
    public function addPlanning($children_survey_id = '', $plan_enrolment_status = '', $planning_user_id = ''){
        $return_result = '';
        if(!empty($children_survey_id) && !empty($planning_user_id) && !empty($plan_enrolment_status)){
            $return_result = $this->updateAll(array(
                        "ocd_planning_user_id" => $planning_user_id,
                        "ocd_planning_status" => 1,
                        "ocd_enrol_plan" => $plan_enrolment_status,
                    ), array(
                        "ocd_id" => $children_survey_id
                    )
                );
        }
        return $return_result;
    }
    //Function to add the enrolment details of the children.
    public function addEnrolment($children_survey_id = '', $enrollment_details = array()){
        $return_result = '';
        if(!empty($children_survey_id) && is_array($enrollment_details) && count($enrollment_details) > 0){
            //Made changes to add all the string in double quotes as it is giving error if no value is passed.
            $return_result = $this->updateAll(array(
                        "ocd_where_enrol" => (int) $enrollment_details['where_enrol'],
                        "ocd_dise_code" => "'".$enrollment_details['enrolment_school_code']."'",
                        "ocd_name_of_institute" => "'".$enrollment_details['enrolment_school_name']."'",
                        "ocd_enrolling_class" => (int) $enrollment_details['enrolment_class'],
                        "ocd_admission_date" => "'".date_format(date_create($enrollment_details['admission_date']),"Y-m-d H:i:s")."'",
                        "ocd_no_admission_reason" => (int) $enrollment_details['no_admission_reason'],
                        "ocd_enrolment_status" => (int) $enrollment_details['enrolment_status'],
                    ), array(
                        "ocd_id" => $children_survey_id
                    )
                );
        }
        return $return_result;
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: addMonitoring
     * Purpose: This function will add the monitoring details in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables
     * CALLED FROM:
     *   \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 24-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function addMonitoring($children_survey_id = '', $monitoring_details = array()){
        $return_result = '';
        if(!empty($children_survey_id) && is_array($monitoring_details) && count($monitoring_details) > 0){
            //BOC: Making entry in the oosc_children_temp_details table.
            $return_result = $this->updateAll(array(
                    "ocd_child_received_materials" => (int)$monitoring_details['monitoring_details']['child_received_materials'],
                    "ocd_learning_progress" => (int)$monitoring_details['monitoring_details']['learning_progress'],
                    "ocd_monitoring_user_id" => (int)$monitoring_details['monitoring_details']['monitoring_user_id'],
                    "ocd_last_followup_status" => (int)$monitoring_details['monitoring_details']['followup_status'],
                    "ocd_last_followup_date" => "'".$monitoring_details['monitoring_details']['followup_date']."'",
                ), array(
                    "ocd_id" => $children_survey_id
                )
            );
            //EOC: Making entry in the oosc_children_temp_details table.
            
            //BOC: Now making entry in the oosc_children_monitoring_temp_details table.
            App::import("model", "OoscChildrenMonitoringTempDetail");
            $this->OoscChildrenMonitoringTempDetail = new OoscChildrenMonitoringTempDetail();
            
            $monitoringHistoryData = array();
            //Inserting Children Details
            $monitoringHistoryData['OoscChildrenMonitoringTempDetail'] = array(
                'ocmd_user_id' => (int)$monitoring_details['monitoring_details']['monitoring_user_id'],
                'ocmd_survey_id' => (int)$children_survey_id,
                'ocmd_child_received_materials' => (int)$monitoring_details['monitoring_details']['child_received_materials'],
                'ocmd_followup_date' => $monitoring_details['monitoring_details']['followup_date'],
                'ocmd_followup_status' => (int)$monitoring_details['monitoring_details']['followup_status'],
                'ocmd_learning_progress' => (int)$monitoring_details['monitoring_details']['learning_progress'],
                'ocmd_date_added' => date("Y-m-d H:i:s"),
                'ocmd_monitoring_form_id' => isset($monitoring_details['monitoring_details']['special_training_primary_key']) && !empty($monitoring_details['monitoring_details']['special_training_primary_key']) ? $monitoring_details['monitoring_details']['special_training_primary_key'] : NULL,
            );
            $this->OoscChildrenMonitoringTempDetail->create();
            $this->OoscChildrenMonitoringTempDetail->save($monitoringHistoryData);
            //EOC: Now making entry in the oosc_children_monitoring_temp_details table.
        }
        return $return_result;
    }
    /* End:
     * Function Name: addMonitoring
     * PM ID: 119823
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: addMainstreaming
     * Purpose: This function will add the monitoring details in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables
     * CALLED FROM:
     *   \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 24-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function addMainstreaming($children_survey_id = '', $mainstreaming_details = array()){
        $return_result = '';
        if(!empty($children_survey_id) && is_array($mainstreaming_details) && count($mainstreaming_details) > 0){
            //Made changes to add all the string in double quotes as it is giving error if no value is passed.
            $return_result = $this->updateAll(array(
                        "ocd_mainstream_udise_code" => isset($mainstreaming_details['mainstream_udise_code']) && !empty($mainstreaming_details['mainstream_udise_code']) ? "'".$mainstreaming_details['mainstream_udise_code']."'" : "''",
                        "ocd_mainstream_institute_name" => isset($mainstreaming_details['mainstream_institute_name']) && !empty($mainstreaming_details['mainstream_institute_name']) ? "'".$mainstreaming_details['mainstream_institute_name']."'" : "''",
                        "ocd_mainstream_date" => isset($mainstreaming_details['mainstream_date']) && !empty($mainstreaming_details['mainstream_date']) ? "'".date_format(date_create($mainstreaming_details['mainstream_date']),"Y-m-d H:i:s")."'" : "'".date("Y-m-d H:i:s")."'",
                        "ocd_mainstream_status" => isset($mainstreaming_details['mainstream_status']) && !empty($mainstreaming_details['mainstream_status']) ? $mainstreaming_details['mainstream_status'] : '1',
                    ), array(
                        "ocd_id" => $children_survey_id
                    )
                );
        }
        return $return_result;
    }
    /* End:
     * Function Name: addMainstreaming
     * PM ID: 119823
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSpecialTrainingChildrenDetails
     * Purpose: This function will add the monitoring details in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables
     * CALLED FROM:
     *   \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 24-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSpecialTrainingChildrenDetails($special_tranining_dise_code = array()){
        $return_result = '';
        if(!empty($children_survey_id) && is_array($mainstreaming_details) && count($mainstreaming_details) > 0){
            //Made changes to add all the string in double quotes as it is giving error if no value is passed.
            $return_result = $this->updateAll(array(
                        "ocd_mainstream_udise_code" => isset($mainstreaming_details['mainstream_udise_code']) && !empty($mainstreaming_details['mainstream_udise_code']) ? "'".$mainstreaming_details['mainstream_udise_code']."'" : "''",
                        "ocd_mainstream_institute_name" => isset($mainstreaming_details['mainstream_institute_name']) && !empty($mainstreaming_details['mainstream_institute_name']) ? "'".$mainstreaming_details['mainstream_institute_name']."'" : "''",
                        "ocd_mainstream_date" => isset($mainstreaming_details['mainstream_date']) && !empty($mainstreaming_details['mainstream_date']) ? "'".date_format(date_create($mainstreaming_details['mainstream_date']),"Y-m-d H:i:s")."'" : "'".date("Y-m-d H:i:s")."'",
                        "ocd_mainstream_status" => isset($mainstreaming_details['mainstream_status']) && !empty($mainstreaming_details['mainstream_status']) ? $mainstreaming_details['mainstream_status'] : '1',
                    ), array(
                        "ocd_id" => $children_survey_id
                    )
                );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getSpecialTrainingChildrenDetails
     * PM ID: 119823
     */
	 
	/**
	 * Function getChildrenStatsByArea() added to get Children Stats by Area/Conditions
	 * Added By: Harsh Agarwal
	 * Date: 31-Dec-2020
	 */
	public function getChildrenStatsByArea($conditions = '') {
		if (isset($conditions) && !empty($conditions)) {
			return $this->find("count", array(
					'conditions' => $conditions,
					'joins' => array(
						array(
							'type' => 'INNER',
							'table' => 'oosc_household_temp_details',
							'alias' => 'OoscHouseholdTempDetail',
							'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
						)
					)
				)
			);
		}
	}
	
	/**
	 * Function getChildrenByFollowupStatus() added to get Children Stats by Area/Conditions
	 * Added By: Harsh Agarwal
	 * Date: 01-Jan-2021
	 */
	public function getChildrenByFollowupStatus($district = '', $block = '', $ageGroup = '') {
		
            $this->recursive = -1;
            $childrenData = array();
            $childrenCount = 0;
            $conditions = array();
            
            //Condition to get only approved
            $conditions['OoscHouseholdTempDetail.ohd_approval_status'] = '2';
        
            //Condition for District
            if (isset($district) && !empty($district)) {
                $conditions['OoscHouseholdTempDetail.ohd_district_id'] = $district;
            }
            //Condition for Block
            if (isset($block) && !empty($block)) {
                $conditions['OoscHouseholdTempDetail.ohd_block_id'] = $block;
            }
                    //Condition for Age Group
            if (isset($ageGroup) && !empty($ageGroup)) {
                            $age = explode("-", $ageGroup);
                            if (!empty($age[0]) && !empty($age[1])) {
                                    $conditions['ocd_age >='] = $age[0];
                                    $conditions['ocd_age <='] = $age[1];
                            }
            }		
            //Only consider followup status where values is not empty
            $conditions['ocd_last_followup_status >'] = 0;

            $childrenResult = $this->find("all", array(
                            'conditions' => $conditions,
                            'joins' => array(
                                    array(
                                            'type' => 'INNER',
                                            'table' => 'oosc_household_temp_details',
                                            'alias' => 'OoscHouseholdTempDetail',
                                            'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                                    )
                            ),
                            'group' => array('ocd_last_followup_status'),
                            'fields' => array('count(ocd_id) as children_count, ocd_last_followup_status'),
                    )
            );
		
            if ($childrenResult) {
                foreach ($childrenResult as $childrenRes) {
                    $childrenCount += $childrenRes[0]['children_count'];
                    $childrenData[$childrenRes['OoscChildrenTempDetail']['ocd_last_followup_status']] = $childrenRes[0]['children_count'];
                }
                $childrenData[0] = $childrenCount;
            }
        
            return $childrenData;
	}
    
    /**
    * Function getOoscByGender added by Arihant Jain on 31-Dec-2020 - To "OOSC By Gender" on oosc dashboard
    */
    public function getOoscByGender($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as gender_count, ocd_gender'),
                'group' => array('OoscChildrenTempDetail.ocd_gender')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['gender_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_gender']] = $ooscRes[0]['gender_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByMaritalStatus added by Arihant Jain on 31-Dec-2020 - To "OOSC By Marital Status" on oosc dashboard
    */
    public function getOoscByMaritalStatus($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as marital_status_count, ocd_marital_status'),
                'group' => array('OoscChildrenTempDetail.ocd_marital_status')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['marital_status_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_marital_status']] = $ooscRes[0]['marital_status_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscBySocialGroup added by Arihant Jain on 31-Dec-2020 - To "OOSC By Social Group" on oosc dashboard
    */
    public function getOoscBySocialGroup($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as social_group_count, OoscHouseholdTempDetail.ohd_social_group'),
                'group' => array('OoscHouseholdTempDetail.ohd_social_group')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['social_group_count'];
                $childrenData[$ooscRes['OoscHouseholdTempDetail']['ohd_social_group']] = $ooscRes[0]['social_group_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByDisability added by Arihant Jain on 31-Dec-2020 - To "OOSC By Disability" on oosc dashboard
    */
    public function getOoscByDisability($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as is_child_disabled_count, ocd_is_child_disabled'),
                'group' => array('OoscChildrenTempDetail.ocd_is_child_disabled')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['is_child_disabled_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_is_child_disabled']] = $ooscRes[0]['is_child_disabled_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByDisabilityType added by Arihant Jain on 31-Dec-2020 - To "OOSC By Disability Type" on oosc dashboard
    */
    public function getOoscByDisabilityType($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as disability_type_count, ocd_disability_type'),
                'group' => array('OoscChildrenTempDetail.ocd_disability_type')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['disability_type_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_disability_type']] = $ooscRes[0]['disability_type_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByReligion added by Arihant Jain on 31-Dec-2020 - To "OOSC By Religion" on oosc dashboard
    */
    public function getOoscByReligion($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as religion_count, OoscHouseholdTempDetail.ohd_religion'),
                'group' => array('OoscHouseholdTempDetail.ohd_religion')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['religion_count'];
                $childrenData[$ooscRes['OoscHouseholdTempDetail']['ohd_religion']] = $ooscRes[0]['religion_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByEducationStatus added by Arihant Jain on 31-Dec-2020 - To "OOSC By Education Status" on oosc dashboard
    */
    public function getOoscByEducationStatus($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as education_status_count, ocd_education_status'),
                'group' => array('OoscChildrenTempDetail.ocd_education_status')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['education_status_count'];
                if($ooscRes['OoscChildrenTempDetail']['ocd_education_status'] == '45'){
                    $childrenData['ne'] = $ooscRes[0]['education_status_count'];
                }else{
                    $childrenData['do'] = $ooscRes[0]['education_status_count'];
                }
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByCovid19 added by Arihant Jain on 31-Dec-2020 - To "OOSC By COVID-19" on oosc dashboard
    */
    public function getOoscByCovid19($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as covid_reason_count, ocd_covid_reason'),
                'group' => array('OoscChildrenTempDetail.ocd_covid_reason')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['covid_reason_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_covid_reason']] = $ooscRes[0]['covid_reason_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getOoscByReasons added by Arihant Jain on 31-Dec-2020 - To "OOSC By Reasons" on oosc dashboard
    */
    public function getOoscByReasons($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as first_reason_count, ocd_first_reason'),
                'group' => array('OoscChildrenTempDetail.ocd_first_reason')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['first_reason_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_first_reason']] = $ooscRes[0]['first_reason_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getPlannedOosc added by Arihant Jain on 01-Jan-2021 - To "Distribution of Planned OOSC" on oosc dashboard
    */
    public function getPlannedOosc($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as enrol_plan_count, ocd_enrol_plan'),
                'group' => array('OoscChildrenTempDetail.ocd_enrol_plan')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['enrol_plan_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_enrol_plan']] = $ooscRes[0]['enrol_plan_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getPlannedUnplannedOoscComparison added by Arihant Jain on 01-Jan-2021 - To "Planned/Unplanned OOSC Comparison" on oosc dashboard
    */
    public function getPlannedUnplannedOoscComparison($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenData[0] = 0;
        $childrenData[1] = 0;
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as planning_status_count, ocd_planning_status'),
                'group' => array('OoscChildrenTempDetail.ocd_planning_status')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                if($ooscRes['OoscChildrenTempDetail']['ocd_planning_status'] == '1'){
                    $childrenData[1] = $childrenData[1] + $ooscRes[0]['planning_status_count'];
                }else{
                    $childrenData[0] = $childrenData[0] + $ooscRes[0]['planning_status_count'];
                }
            }
        }
        
        return $childrenData;
    }
    
    /**
    * Function getEnrolledNotenrolledOoscComparison added by Arihant Jain on 01-Jan-2021 - To "Enrolled/Not Enrolled OOSC Comparison" on oosc dashboard
    */
    public function getEnrolledNotenrolledOoscComparison($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenData[0] = 0;
        $childrenData[1] = 0;
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as enrolment_status_count, ocd_enrolment_status'),
                'group' => array('OoscChildrenTempDetail.ocd_enrolment_status')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                if($ooscRes['OoscChildrenTempDetail']['ocd_enrolment_status'] == '1'){
                    $childrenData[1] = $childrenData[1] + $ooscRes[0]['enrolment_status_count'];
                }else{
                    $childrenData[0] = $childrenData[0] + $ooscRes[0]['enrolment_status_count'];
                }
            }
        }
        
        return $childrenData;
    }
    
    /**
    * Function getEnrolledOosc added by Arihant Jain on 01-Jan-2021 - To "Distribution of Enrolled OOSC" on oosc dashboard
    */
    public function getEnrolledOosc($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as where_enrol_count, ocd_where_enrol'),
                'group' => array('OoscChildrenTempDetail.ocd_where_enrol')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['where_enrol_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_where_enrol']] = $ooscRes[0]['where_enrol_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getEnrolledOoscByClass added by Arihant Jain on 01-Jan-2021 - To "Distribution of Enrolled OOSC by Class" on oosc dashboard
    */
    public function getEnrolledOoscByClass($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as enrolling_class_count, ocd_enrolling_class'),
                'group' => array('OoscChildrenTempDetail.ocd_enrolling_class')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['enrolling_class_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_enrolling_class']] = $ooscRes[0]['enrolling_class_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
    /**
    * Function getNotEnrolledOoscByReasons added by Arihant Jain on 01-Jan-2021 - To "Distribution of Not Enrolled OOSC by Reasons" on oosc dashboard
    */
    public function getNotEnrolledOoscByReasons($district = '', $block = '', $agegroup = '') {
        $this->recursive = -1;
        $childrenData = array();
        $childrenCount = 0;
        $conditions = array();
        
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        //Condition for age
        if(isset($agegroup) && !empty($agegroup)){
            $age_group_array = explode('-', $agegroup);
            $conditions['ocd_age >='] = $age_group_array[0];
            $conditions['ocd_age <='] = $age_group_array[1];
        }
        
        $ooscResult = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_household_temp_details',
                        'alias' => 'OoscHouseholdTempDetail',
                        'conditions' => array('OoscHouseholdTempDetail.ohd_id = ocd_household_id')
                    )
                ),
                'fields' => array('count(OoscChildrenTempDetail.ocd_id) as no_admission_reason_count, ocd_no_admission_reason'),
                'group' => array('OoscChildrenTempDetail.ocd_no_admission_reason')
            )
        );
        
        if ($ooscResult) {
            foreach ($ooscResult as $ooscRes) {
                $childrenCount += $ooscRes[0]['no_admission_reason_count'];
                $childrenData[$ooscRes['OoscChildrenTempDetail']['ocd_no_admission_reason']] = $ooscRes[0]['no_admission_reason_count'];
            }
            $childrenData[0] = $childrenCount;
        }
        
        return $childrenData;
    }
    
}
