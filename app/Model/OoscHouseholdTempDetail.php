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
class OoscHouseholdTempDetail extends AppModel {
    
    public $name = 'OoscHouseholdTempDetail';
    public $primaryKey = 'ohd_id';    
    
    public $belongsTo = array(
        'OoscUser' => array(
            'className'     => 'OoscUser',
            'foreignKey'    => 'ohd_user_id'
        ),
        'OoscHabitation' => array(
            'className'     => 'OoscHabitation',
            'foreignKey'    => 'ohd_habitation_id'
        ),
        'OoscVillage' => array(
            'className'     => 'OoscVillage',
            'foreignKey'    => 'ohd_village_id'
        ),
        //BOC: Made changes to also fetch the panchayat details on the listing page. So that we can show the panchayat on the Household listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
        'OoscPanchayat' => array(
            'className'     => 'OoscPanchayat',
            'foreignKey'    => 'ohd_panchayat_id'
        ),
        //EOC: Made changes to also fetch the panchayat details on the listing page. So that we can show the panchayat on the Household listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
        'OoscCluster' => array(
            'className'     => 'OoscCluster',
            'foreignKey'    => 'ohd_cluster_id'
        ),
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'ohd_block_id'
        ), 
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'ohd_district_id'
        )
    );
    
    /**
     * Function to get survey details
     */
    public function getSurveyDetails($user_id, $habitation_id, $survey_id) {
        if (isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($survey_id) && !empty($survey_id)) {
            $surveyDetails = $this->find('first', array(
                    'conditions' => array(
                        'ohd_id' => (int) $survey_id,
                        'ohd_user_id' => (int) $user_id,
                        'ohd_habitation_id' =>  $habitation_id //Typecasting (int) was changing the value from '20021200801' to 2147483647
                    ),
                )
            );
            return $surveyDetails;
        } else if (isset($user_id) && !empty($user_id) && isset($survey_id) && !empty($survey_id)) {
            $surveyDetails = $this->find('first', array(
                    'conditions' => array(
                        'ohd_id' => (int) $survey_id,
                        //'ohd_user_id' => (int) $user_id
                    ),
                )
            );
            return $surveyDetails;
        } 
        //BOC: Made changes to fetch the details of the survery without serveyor id. So that we can get the details for the Approve/Disapprove functionality. By Akash Roshan On 10-November-2020 PM ID: 119820
        else if(isset($survey_id) && !empty($survey_id)) {
            $surveyDetails = $this->find('first', array(
                    'conditions' => array(
                        'ohd_id' => (int) $survey_id,
                    ),
                )
            );
            return $surveyDetails;
        }
        //EOC: Made changes to fetch the details of the survery without serveyor id. So that we can get the details for the Approve/Disapprove functionality. By Akash Roshan On 10-November-2020 PM ID: 119820
        return '';
    }
    
    /**
     * Function to get survey details by village
     */
    public function getSurveyDetailsByVillage($village_id_array, $survey_id) {
        if (isset($village_id_array) && !empty($village_id_array) && isset($survey_id) && !empty($survey_id)) {
            $surveyDetails = $this->find('first', array(
                    'conditions' => array(
                        'ohd_id' => (int) $survey_id,
                        'ohd_village_id' => $village_id_array
                    ),
                )
            );
            return $surveyDetails;
        }
        return '';
    }
    
    /**
     * Function to get survey details by Cluster
     */
    public function getSurveyDetailsByCluster($cluster_id, $survey_id) {
        if (isset($cluster_id) && !empty($cluster_id) && isset($survey_id) && !empty($survey_id)) {
            $surveyDetails = $this->find('first', array(
                    'conditions' => array(
                        'ohd_id' => (int) $survey_id,
                        'ohd_cluster_id' => (int) $cluster_id
                    ),
                )
            );
            return $surveyDetails;
        }
        return '';
    }
    
    /**
     * Function to get All survey details
     */
    public function getAllSurveyDetails($user_id, $habitation_id, $fetch_type = '', $last_fetch_time = '') {
        if (isset($user_id) && !empty($user_id)) {
            switch ($fetch_type) {
                case 'full':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_user_id' => (int) $user_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                case 'partial':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_user_id' => (int) $user_id,
                                'ohd_date_updated >=' => $last_fetch_time
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                default:
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_user_id' => (int) $user_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
            }
            
            return $surveyDetails;
        }
        
        return '';
    }
    
    /**
     * Function to get All survey details by block
     */
    public function getAllSurveyDetailsByBlock($block_id, $fetch_type = '', $last_fetch_time = '') {
        if (isset($block_id) && !empty($block_id)) {
            switch ($fetch_type) {
                case 'full':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_block_id' => $block_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                case 'partial':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_block_id' => $block_id,
                                'ohd_date_updated >=' => $last_fetch_time
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                default:
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_block_id' => $block_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
            }
            
            return $surveyDetails;
        }
        
        return '';
    }
    /**
     * Function to get All survey details by village
     */
    public function getAllSurveyDetailsByVillage($village_id_array, $fetch_type = '', $last_fetch_time = '') {
        if (isset($village_id_array) && !empty($village_id_array)) {
            switch ($fetch_type) {
                case 'full':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_village_id' => $village_id_array
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                case 'partial':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_village_id' => $village_id_array,
                                'ohd_date_updated >=' => $last_fetch_time
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                default:
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_village_id' => $village_id_array
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
            }
            
            return $surveyDetails;
        }
        
        return '';
    }
    /**
     * Function to get All survey details by cluster
     */
    public function getAllSurveyDetailsByCluster($cluster_id, $fetch_type = '', $last_fetch_time = '') {
        if (isset($cluster_id) && !empty($cluster_id)) {
            switch ($fetch_type) {
                case 'full':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_cluster_id' => $cluster_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                case 'partial':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_cluster_id' => $cluster_id,
                                'ohd_date_updated >=' => $last_fetch_time
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                default:
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_cluster_id' => $cluster_id
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
            }
            
            return $surveyDetails;
        }
        
        return '';
    }
    
    /**
     * Function to Update Survey Details into DB
     */
    public function updateDetails($survey_id, $user_id, $habitation_id, $data) {
        if (isset($survey_id) && !empty($survey_id) && isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($data) && is_array($data) && !empty($data)) {
            
            //Get District, Block, Cluster and Village ID by Habitation ID to store in Household table
            App::import("model", "OoscHabitation");
            $this->OoscHabitation = new OoscHabitation();
            
            $habitationDetails = $this->OoscHabitation->getHabitationDetails($habitation_id);
            
            $this->id = $survey_id;
            $updateData['OoscHouseholdTempDetail'] = array(
                'ohd_user_id' => (int) $user_id,
                'ohd_district_id' => (int) $habitationDetails['OoscHabitation']['oh_district_id'],
                'ohd_block_id' => (int) $habitationDetails['OoscHabitation']['oh_block_id'],
                'ohd_cluster_id' => !empty($habitationDetails['OoscHabitation']['oh_cluster_id']) ? (int) $habitationDetails['OoscHabitation']['oh_cluster_id'] : NULL,
                //BOC: Made changes to also save the panchayat id in the household table. By Akash Roshan On 06-November-2020 PM ID: 119819
                'ohd_panchayat_id' => !empty($habitationDetails['OoscHabitation']['oh_panchayat_id']) ? (int) $habitationDetails['OoscHabitation']['oh_panchayat_id'] : NULL,
                //EOC: Made changes to also save the panchayat id in the household table. By Akash Roshan On 06-November-2020 PM ID: 119819
                'ohd_village_id' => $habitationDetails['OoscHabitation']['oh_village_id'] ? (int) $habitationDetails['OoscHabitation']['oh_village_id'] : NULL,
                'ohd_habitation_id' => $habitation_id,
                'ohd_surveyor_name' => $data['surveyor_name'],
                'ohd_surveyor_designation' => $data['surveyor_designation'],
                'ohd_surveyor_mobile' => $data['surveyor_mobile'],
                'ohd_household_code' => $data['household_code'],
                'ohd_household_head' => $data['household_head'],
                'ohd_household_mobile1' => $data['household_mobile1'],
                'ohd_household_mobile2' => $data['household_mobile2'],
                'ohd_household_gender' => (int) $data['gender'],
                'ohd_marital_status' => (int) $data['marital_status'],
                'ohd_religion' => (int) $data['religion'],
                'ohd_social_group' => (int) $data['social_group'],
                'ohd_main_occupation' => (int) $data['main_occupation'],
                'ohd_is_in_bpl' => (int) $data['is_in_bpl'],
                //Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                'ohd_total_members' => (int) $data['total_members'],
                'ohd_male_members' => (int) $data['total_male'],
                'ohd_female_members' => (int) $data['total_female'],
                'ohd_0_2_yr_members' => (int) $data['0_2_years'],
                'ohd_3_5_yr_members' => (int) $data['3_5_years'],
                'ohd_6_13_yr_members' => (int) $data['6_13_years'],
                'ohd_14_18_yr_members' => (int) $data['14_18_years'],
                //BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                //Total Population
                'ohd_3_5_population_boys' => (int) $data['population_boys_35'],
                'ohd_3_5_population_girls' => (int) $data['population_girls_35'],
                'ohd_6_10_population_boys' => (int) $data['population_boys_610'],
                'ohd_6_10_population_girls' => (int) $data['population_girls_610'],
                'ohd_11_13_population_boys' => (int) $data['population_boys_1113'],
                'ohd_11_13_population_girls' => (int) $data['population_girls_1113'],
                'ohd_14_15_population_boys' => (int) $data['population_boys_1415'],
                'ohd_14_15_population_girls' => (int) $data['population_girls_1415'],
                'ohd_16_17_population_boys' => (int) $data['population_boys_1617'],
                'ohd_16_17_population_girls' => (int) $data['population_girls_1617'],
                //Enrolled in Govt./Aided
                'ohd_3_5_govt_boys' => (int) $data['govt_boys_35'],
                'ohd_3_5_govt_girls' => (int) $data['govt_girls_35'],
                'ohd_6_10_govt_boys' => (int) $data['govt_boys_610'],
                'ohd_6_10_govt_girls' => (int) $data['govt_girls_610'],
                'ohd_11_13_govt_boys' => (int) $data['govt_boys_1113'],
                'ohd_11_13_govt_girls' => (int) $data['govt_girls_1113'],
                'ohd_14_15_govt_boys' => (int) $data['govt_boys_1415'],
                'ohd_14_15_govt_girls' => (int) $data['govt_girls_1415'],
                'ohd_16_17_govt_boys' => (int) $data['govt_boys_1617'],
                'ohd_16_17_govt_girls' => (int) $data['govt_girls_1617'],
                //Enrolled in Affiliated
                'ohd_3_5_affiliated_boys' => (int) $data['pvt_boys_35'],
                'ohd_3_5_affiliated_girls' => (int) $data['pvt_girls_35'],
                'ohd_6_10_affiliated_boys' => (int) $data['pvt_boys_610'],
                'ohd_6_10_affiliated_girls' => (int) $data['pvt_girls_610'],
                'ohd_11_13_affiliated_boys' => (int) $data['pvt_boys_1113'],
                'ohd_11_13_affiliated_girls' => (int) $data['pvt_girls_1113'],
                'ohd_14_15_affiliated_boys' => (int) $data['pvt_boys_1415'],
                'ohd_14_15_affiliated_girls' => (int) $data['pvt_girls_1415'],
                'ohd_16_17_affiliated_boys' => (int) $data['pvt_boys_1617'],
                'ohd_16_17_affiliated_girls' => (int) $data['pvt_girls_1617'],
                //Enrolled in Non-Affiliated
                'ohd_3_5_non_affiliated_boys' => (int) $data['non_boys_35'],
                'ohd_3_5_non_affiliated_girls' => (int) $data['non_girls_35'],
                'ohd_6_10_non_affiliated_boys' => (int) $data['non_boys_610'],
                'ohd_6_10_non_affiliated_girls' => (int) $data['non_girls_610'],
                'ohd_11_13_non_affiliated_boys' => (int) $data['non_boys_1113'],
                'ohd_11_13_non_affiliated_girls' => (int) $data['non_girls_1113'],
                'ohd_14_15_non_affiliated_boys' => (int) $data['non_boys_1415'],
                'ohd_14_15_non_affiliated_girls' => (int) $data['non_girls_1415'],
                'ohd_16_17_non_affiliated_boys' => (int) $data['non_boys_1617'],
                'ohd_16_17_non_affiliated_girls' => (int) $data['non_girls_1617'],
                //Never Enrolled
                'ohd_3_5_never_enrolled_boys' => (int) $data['oosc_boys_35'],
                'ohd_3_5_never_enrolled_girls' => (int) $data['oosc_girls_35'],
                'ohd_6_10_never_enrolled_boys' => (int) $data['oosc_boys_610'],
                'ohd_6_10_never_enrolled_girls' => (int) $data['oosc_girls_610'],
                'ohd_11_13_never_enrolled_boys' => (int) $data['oosc_boys_1113'],
                'ohd_11_13_never_enrolled_girls' => (int) $data['oosc_girls_1113'],
                'ohd_14_15_never_enrolled_boys' => (int) $data['oosc_boys_1415'],
                'ohd_14_15_never_enrolled_girls' => (int) $data['oosc_girls_1415'],
                'ohd_16_17_never_enrolled_boys' => (int) $data['oosc_boys_1617'],
                'ohd_16_17_never_enrolled_girls' => (int) $data['oosc_girls_1617'],
                //Dropped Out
                'ohd_3_5_dropped_out_boys' => (int) $data['drop_boys_35'],
                'ohd_3_5_dropped_out_girls' => (int) $data['drop_girls_35'],
                'ohd_6_10_dropped_out_boys' => (int) $data['drop_boys_610'],
                'ohd_6_10_dropped_out_girls' => (int) $data['drop_girls_610'],
                'ohd_11_13_dropped_out_boys' => (int) $data['drop_boys_1113'],
                'ohd_11_13_dropped_out_girls' => (int) $data['drop_girls_1113'],
                'ohd_14_15_dropped_out_boys' => (int) $data['drop_boys_1415'],
                'ohd_14_15_dropped_out_girls' => (int) $data['drop_girls_1415'],
                'ohd_16_17_dropped_out_boys' => (int) $data['drop_boys_1617'],
                'ohd_16_17_dropped_out_girls' => (int) $data['drop_girls_1617'],
                //EOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                'ohd_is_migrated' => (int) $data['is_migrated'],
                //Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                'ohd_migration_category' => (int) $data['migration_category'],
                'ohd_when_migrated' => $data['when_migrated'],
                'ohd_when_return' => $data['when_return'],
                'ohd_where_migrated' => (int) $data['where_migrated'],
                'ohd_outside_state' => (int) $data['state_where_migrated'],
                'ohd_who_migrated' => (int) $data['who_migrated'],
                'ohd_latitude' => $data['latitude'],
                'ohd_approval_status' => $data['approval_status'],
                'ohd_longitude' => $data['longitude']
            );
            if ($this->save($updateData)) {
                return true;
            }
            return false;
        }        
        return false;
    }
    
    /**
     * Function to Insert Survey Details into DB
     */
    public function insertDetails($user_id, $habitation_id, $data, $survey_year) {
        if (isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($data) && is_array($data) && !empty($data) && isset($survey_year) && !empty($survey_year)) {
            
            //Get District, Block, Cluster and Village ID by Habitation ID to store in Household table
            App::import("model", "OoscHabitation");
            $this->OoscHabitation = new OoscHabitation();
            
            $habitationDetails = $this->OoscHabitation->getHabitationDetails($habitation_id);
            //Made changes to prepare the array if found the entry for the habiation id.
            if (count($habitationDetails) > 0) {
                $this->create();
                $insertData['OoscHouseholdTempDetail'] = array(
                    'ohd_user_id' => (int) $user_id,
                    'ohd_district_id' => (int) $habitationDetails['OoscHabitation']['oh_district_id'],
                    'ohd_block_id' => (int) $habitationDetails['OoscHabitation']['oh_block_id'],
                    'ohd_cluster_id' => !empty($habitationDetails['OoscHabitation']['oh_cluster_id']) ? (int) $habitationDetails['OoscHabitation']['oh_cluster_id'] : NULL,
                    //BOC: Made changes to also save the panchayat id in the household table. By Akash Roshan On 06-November-2020 PM ID: 119819
                    'ohd_panchayat_id' => !empty($habitationDetails['OoscHabitation']['oh_panchayat_id']) ? (int) $habitationDetails['OoscHabitation']['oh_panchayat_id'] : NULL,
                    //EOC: Made changes to also save the panchayat id in the household table. By Akash Roshan On 06-November-2020 PM ID: 119819
                    'ohd_village_id' => !empty($habitationDetails['OoscHabitation']['oh_village_id']) ? (int) $habitationDetails['OoscHabitation']['oh_village_id'] : NULL,
                    'ohd_habitation_id' => $habitation_id,
                    'ohd_surveyor_name' => $data['surveyor_name'],
                    'ohd_surveyor_designation' => $data['surveyor_designation'],
                    'ohd_surveyor_mobile' => $data['surveyor_mobile'],
                    'ohd_household_code' => $data['household_code'],
                    'ohd_household_head' => $data['household_head'],
                    'ohd_household_mobile1' => $data['household_mobile1'],
                    'ohd_household_mobile2' => $data['household_mobile2'],
                    'ohd_household_gender' => (int) $data['gender'],
                    'ohd_marital_status' => (int) $data['marital_status'],
                    'ohd_religion' => (int) $data['religion'],
                    'ohd_social_group' => (int) $data['social_group'],
                    'ohd_main_occupation' => (int) $data['main_occupation'],
                    'ohd_is_in_bpl' => (int) $data['is_in_bpl'],
                    //Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                    'ohd_total_members' => (int) $data['total_members'],
                    'ohd_male_members' => (int) $data['total_male'],
                    'ohd_female_members' => (int) $data['total_female'],
                    'ohd_0_2_yr_members' => (int) $data['0_2_years'],
                    'ohd_3_5_yr_members' => (int) $data['3_5_years'],
                    'ohd_6_13_yr_members' => (int) $data['6_13_years'],
                    'ohd_14_18_yr_members' => (int) $data['14_18_years'],
                    //BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                    //Total Population
                    'ohd_3_5_population_boys' => (int) $data['population_boys_35'],
                    'ohd_3_5_population_girls' => (int) $data['population_girls_35'],
                    'ohd_6_10_population_boys' => (int) $data['population_boys_610'],
                    'ohd_6_10_population_girls' => (int) $data['population_girls_610'],
                    'ohd_11_13_population_boys' => (int) $data['population_boys_1113'],
                    'ohd_11_13_population_girls' => (int) $data['population_girls_1113'],
                    'ohd_14_15_population_boys' => (int) $data['population_boys_1415'],
                    'ohd_14_15_population_girls' => (int) $data['population_girls_1415'],
                    'ohd_16_17_population_boys' => (int) $data['population_boys_1617'],
                    'ohd_16_17_population_girls' => (int) $data['population_girls_1617'],
                    //Enrolled in Govt./Aided
                    'ohd_3_5_govt_boys' => (int) $data['govt_boys_35'],
                    'ohd_3_5_govt_girls' => (int) $data['govt_girls_35'],
                    'ohd_6_10_govt_boys' => (int) $data['govt_boys_610'],
                    'ohd_6_10_govt_girls' => (int) $data['govt_girls_610'],
                    'ohd_11_13_govt_boys' => (int) $data['govt_boys_1113'],
                    'ohd_11_13_govt_girls' => (int) $data['govt_girls_1113'],
                    'ohd_14_15_govt_boys' => (int) $data['govt_boys_1415'],
                    'ohd_14_15_govt_girls' => (int) $data['govt_girls_1415'],
                    'ohd_16_17_govt_boys' => (int) $data['govt_boys_1617'],
                    'ohd_16_17_govt_girls' => (int) $data['govt_girls_1617'],
                    //Enrolled in Affiliated
                    'ohd_3_5_affiliated_boys' => (int) $data['pvt_boys_35'],
                    'ohd_3_5_affiliated_girls' => (int) $data['pvt_girls_35'],
                    'ohd_6_10_affiliated_boys' => (int) $data['pvt_boys_610'],
                    'ohd_6_10_affiliated_girls' => (int) $data['pvt_girls_610'],
                    'ohd_11_13_affiliated_boys' => (int) $data['pvt_boys_1113'],
                    'ohd_11_13_affiliated_girls' => (int) $data['pvt_girls_1113'],
                    'ohd_14_15_affiliated_boys' => (int) $data['pvt_boys_1415'],
                    'ohd_14_15_affiliated_girls' => (int) $data['pvt_girls_1415'],
                    'ohd_16_17_affiliated_boys' => (int) $data['pvt_boys_1617'],
                    'ohd_16_17_affiliated_girls' => (int) $data['pvt_girls_1617'],
                    //Enrolled in Non-Affiliated
                    'ohd_3_5_non_affiliated_boys' => (int) $data['non_boys_35'],
                    'ohd_3_5_non_affiliated_girls' => (int) $data['non_girls_35'],
                    'ohd_6_10_non_affiliated_boys' => (int) $data['non_boys_610'],
                    'ohd_6_10_non_affiliated_girls' => (int) $data['non_girls_610'],
                    'ohd_11_13_non_affiliated_boys' => (int) $data['non_boys_1113'],
                    'ohd_11_13_non_affiliated_girls' => (int) $data['non_girls_1113'],
                    'ohd_14_15_non_affiliated_boys' => (int) $data['non_boys_1415'],
                    'ohd_14_15_non_affiliated_girls' => (int) $data['non_girls_1415'],
                    'ohd_16_17_non_affiliated_boys' => (int) $data['non_boys_1617'],
                    'ohd_16_17_non_affiliated_girls' => (int) $data['non_girls_1617'],
                    //Never Enrolled
                    'ohd_3_5_never_enrolled_boys' => (int) $data['oosc_boys_35'],
                    'ohd_3_5_never_enrolled_girls' => (int) $data['oosc_girls_35'],
                    'ohd_6_10_never_enrolled_boys' => (int) $data['oosc_boys_610'],
                    'ohd_6_10_never_enrolled_girls' => (int) $data['oosc_girls_610'],
                    'ohd_11_13_never_enrolled_boys' => (int) $data['oosc_boys_1113'],
                    'ohd_11_13_never_enrolled_girls' => (int) $data['oosc_girls_1113'],
                    'ohd_14_15_never_enrolled_boys' => (int) $data['oosc_boys_1415'],
                    'ohd_14_15_never_enrolled_girls' => (int) $data['oosc_girls_1415'],
                    'ohd_16_17_never_enrolled_boys' => (int) $data['oosc_boys_1617'],
                    'ohd_16_17_never_enrolled_girls' => (int) $data['oosc_girls_1617'],
                    //Dropped Out
                    'ohd_3_5_dropped_out_boys' => (int) $data['drop_boys_35'],
                    'ohd_3_5_dropped_out_girls' => (int) $data['drop_girls_35'],
                    'ohd_6_10_dropped_out_boys' => (int) $data['drop_boys_610'],
                    'ohd_6_10_dropped_out_girls' => (int) $data['drop_girls_610'],
                    'ohd_11_13_dropped_out_boys' => (int) $data['drop_boys_1113'],
                    'ohd_11_13_dropped_out_girls' => (int) $data['drop_girls_1113'],
                    'ohd_14_15_dropped_out_boys' => (int) $data['drop_boys_1415'],
                    'ohd_14_15_dropped_out_girls' => (int) $data['drop_girls_1415'],
                    'ohd_16_17_dropped_out_boys' => (int) $data['drop_boys_1617'],
                    'ohd_16_17_dropped_out_girls' => (int) $data['drop_girls_1617'],
                    //EOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                    'ohd_is_migrated' => (int) $data['is_migrated'],
                    //Code commented by Harsh Agarwal as not needed in OOSC Jharkhand - on 23-Nov-2020
                    'ohd_migration_category' => (int) $data['migration_category'],
                    'ohd_when_migrated' => $data['when_migrated'],
                    'ohd_when_return' => $data['when_return'],
                    'ohd_where_migrated' => (int) $data['where_migrated'],
                    'ohd_outside_state' => (int) $data['state_where_migrated'],
                    'ohd_who_migrated' => (int) $data['who_migrated'],
                    'ohd_survey_date' => date("Y-m-d H:i:s"),
                    'ohd_survey_year' => $survey_year,
                    'ohd_latitude' => $data['latitude'],
                    'ohd_approval_status' => $data['approval_status'],
                    'ohd_longitude' => $data['longitude'],
                    'ohd_date_added' => date("Y-m-d H:i:s")
                );
                if ($this->save($insertData)) {
                    return $this->getLastInsertID();
                }
            }
            return false;
        }        
        return false;
    }
    
    /**
     * Function to get Households by Habitations
     */
    public function getHouseholdByHabitation($habitations) {
        if (isset($habitations) && !empty($habitations)) {
            return $this->find("all", array(
                    'conditions' => array(
                        'ohd_habitation_id' => $habitations,
                        'ohd_survey_year' => Configure::read('SURVEY_YEAR')
                    ),
                    'fields' => array('ohd_id')
                )
            );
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
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ohd_id desc"), "limit" => $limit));
        }
    }

    /*
     * Function to get users list for Full Excel Export
     */

    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ohd_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to check if household exists or not with habitation ID
     */
    public function checkHouseholdExistByHabitation($habitation_id, $household_code, $survey_id = '') {
        if (isset($habitation_id) && !empty($habitation_id) && isset($household_code) && !empty($household_code) ) {
            if (isset($survey_id) && !empty($survey_id)) {
                return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_household_code" => $household_code, "ohd_id !=" => $survey_id)));
            } else {
                return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_household_code" => $household_code)));
            }
        }
        return false;
    }
    
    /**
     * Function to get total count of children for a household
     */
    public function getTotalChildren($survey_id) {
        if (isset($survey_id) && !empty($survey_id)) {
            return $this->find("first", array(
                    'conditions' => array("ohd_id" => $survey_id),
                    //BOC: updated the query for the OOSC JH as these fields are updated. By Akash On 25-Nov-2020
                    //'fields' => array('(SUM(`ohd_3_5_yr_members`)+SUM(`ohd_6_13_yr_members`)+SUM(`ohd_14_18_yr_members`)) as total'),
                    'fields' => array('(SUM(`ohd_3_5_population_boys`)
                            +SUM(`ohd_3_5_population_girls`)
                            +SUM(`ohd_6_10_population_boys`)
                            +SUM(`ohd_6_10_population_girls`)
                            +SUM(`ohd_11_13_population_boys`)
                            +SUM(`ohd_11_13_population_girls`)
                            +SUM(`ohd_14_15_population_boys`)
                            +SUM(`ohd_14_15_population_girls`)
                            +SUM(`ohd_16_17_population_boys`)
                            +SUM(`ohd_16_17_population_girls`)
                        ) as total')
                    //EOC: updated the query for the OOSC JH as these fields are updated. By Akash On 25-Nov-2020
                )
            );
        }
    }
    
    /**
     * Function to get total Tolas surveyed
     */
    public function totalHabitationSurveyed($district = '', $block = '', $village = '', $surveyor = '', $approvedStatus = '') { //Additional parameter "$village" added by Harsh Agarwal on 31-Dec-2020 to get data by Village ID and Surveyor    
        if (isset($district) && !empty($district) && isset($block) && !empty($block)) {
            if(isset($approvedStatus) && !empty($approvedStatus)){
                return $this->find("count", array("conditions" => array("ohd_approval_status" => $approvedStatus, "ohd_district_id" => $district, "ohd_block_id" => $block), "group" => array("ohd_habitation_id")));
            }else{
                return $this->find("count", array("conditions" => array("ohd_district_id" => $district, "ohd_block_id" => $block), "group" => array("ohd_habitation_id")));
            }
        } else if (isset($district) && !empty($district)) {
            if(isset($approvedStatus) && !empty($approvedStatus)){
                return $this->find("count", array("conditions" => array("ohd_approval_status" => $approvedStatus, "ohd_district_id" => $district), "group" => array("ohd_habitation_id")));
            }else{
                return $this->find("count", array("conditions" => array("ohd_district_id" => $district), "group" => array("ohd_habitation_id")));
            }
        }  else if (isset($village) && !empty($village)) { //Condition for Village added by Harsh Agarwal on 31-Dec-2020 to get data by Village and Surveyor
            if (isset($surveyor) && !empty($surveyor)) {
                    return $this->find("count", array("conditions" => array("ohd_village_id" => $village, 'ohd_user_id' => $surveyor), "group" => array("ohd_habitation_id")));
            } else {
                    return $this->find("count", array("conditions" => array("ohd_village_id" => $village), "group" => array("ohd_habitation_id")));
            }
        } else {
            if(isset($approvedStatus) && !empty($approvedStatus)){
                return $this->find("count", array("conditions" => array("ohd_approval_status" => $approvedStatus), "group" => array("ohd_habitation_id")));
            }else{
                return $this->find("count", array("group" => array("ohd_habitation_id")));
            }
        }
    }
    
    /**
     * Function to get total Families surveyed
     */
    public function totalFamilySurveyed($type = '', $district = '', $block = '', $approvalStatus = '') {
        $conditions = array();
        //Type Condition
        if (isset($type) && !empty($type)) {
            switch ($type) {
                case 'all':
                    //Nothing to do
                    break;
                case 'bpl':
                    $conditions['ohd_is_in_bpl'] = '2';
                    break;
                case 'migrated':
                    $conditions['ohd_is_migrated'] = '2';
                    break;
            }
        }
        
        //Approval Status
        if (isset($approvalStatus) && !empty($approvalStatus)) {
            $conditions['ohd_approval_status'] = $approvalStatus;
        }
        
        //District Condition
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Block Condition
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
            
        return $this->find("count", array("conditions" => $conditions));
        
    }
    
    /**
     * Function to get Total Household by Gender
     */
    public function getTotalHouseholdByGender($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as gender_count, ohd_household_gender'),
                'group' => array('ohd_household_gender')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['gender_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_household_gender']] = $household_detail[0]['gender_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Marital Status
     */
    public function getTotalHouseholdByMaritalStatus($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_marital_status')
                    )
                ),
                'fields' => array('count(ohd_id) as marital_count, ohd_marital_status, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_marital_status')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['marital_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_marital_status']][0] = $household_detail[0]['marital_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_marital_status']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Social Group
     */
    public function getTotalHouseholdBySocialGroup($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_social_group')
                    )
                ),
                'fields' => array('count(ohd_id) as group_count, ohd_social_group, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_social_group')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['group_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_social_group']][0] = $household_detail[0]['group_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_social_group']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Religion
     */
    public function getTotalHouseholdByReligion($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_religion')
                    )
                ),
                'fields' => array('count(ohd_id) as religion_count, ohd_religion, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_religion')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['religion_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_religion']][0] = $household_detail[0]['religion_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_religion']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Main Occupation
     */
    public function getTotalHouseholdByMainOccupation($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_main_occupation')
                    )
                ),
                'fields' => array('count(ohd_id) as occupation_count, ohd_main_occupation, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_main_occupation')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['occupation_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_main_occupation']][0] = $household_detail[0]['occupation_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_main_occupation']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Economic Status
     */
    public function getTotalHouseholdByEconomicStatus($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as status_count, ohd_is_in_bpl'),
                'group' => array('ohd_is_in_bpl')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['status_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl']] = $household_detail[0]['status_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Where Migrated
     */
    public function getTotalHouseholdByWhereMigrated($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_where_migrated')
                    )
                ),
                'fields' => array('count(ohd_id) as migration_count, ohd_where_migrated, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_where_migrated')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['migration_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_where_migrated']][0] = $household_detail[0]['migration_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_where_migrated']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
     * Function to get Total Household by Who Migrated
     */
    public function getTotalHouseholdByWhoMigrated($district = '', $block = '') {
        $householdData = array();
        $householdCount = 0;
        $conditions = array();
        
        //Condition for District
        if (isset($district) && !empty($district)) {
            $conditions['ohd_district_id'] = $district;
        }
        //Condition for Block
        if (isset($block) && !empty($block)) {
            $conditions['ohd_block_id'] = $block;
        }
        
        $household_details = $this->find("all", array(
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dropdown_contents',
                        'alias' => 'OoscDropdownContent',
                        'conditions' => array('OoscDropdownContent.odrc_id = ohd_who_migrated')
                    )
                ),
                'fields' => array('count(ohd_id) as migration_count, ohd_who_migrated, OoscDropdownContent.odrc_value'),
                'group' => array('ohd_who_migrated')
            )
        );
        
        if ($household_details) {
            foreach ($household_details as $household_detail) {
                $householdCount += $household_detail[0]['migration_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_who_migrated']][0] = $household_detail[0]['migration_count'];
                $householdData[$household_detail['OoscHouseholdTempDetail']['ohd_who_migrated']][1] = $household_detail['OoscDropdownContent']['odrc_value'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: dataApproval
     * PURPOSE: This function will approve/disapprove the survey data.
     * PARAMETERS:
     *  1. surveyId - Id of the User for which we want to fetch the notification
     *  2. is_approve - 2- Approval, 3 - Disapproval
     *  3. disapprove_reason
     * RETURN VALUES:
     *   1. success/error
     * CALLED FROM:
     *   1. \app\Controller\SurveyController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 10-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function dataApproval($survey_id, $is_approve = 2/* 2 for approve*/, $disapprove_reason = '') {
        $return_result = '';
        if(!empty($survey_id)) {
            $return_result = $this->updateAll(
                array(
                    "ohd_approval_status" => (int) $is_approve,
                    "ohd_disapproval_reason" => '"'.$disapprove_reason.'"',//Added variable inside the quotes because CakePhp was treating as new column.
                ),
                array(
                    "ohd_id" => (int) $survey_id
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: dataApproval
     * PM ID: 119820
     */
    
    /**
    * Function getHouseholdsByGender added by Arihant Jain on 30-Dec-2020 - To "Distribution of Households by Gender" on household dashboard
    */
    public function getHouseholdsByGender($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as gender_count, ohd_household_gender'),
                'group' => array('ohd_household_gender')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['gender_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_household_gender']] = $householdRes[0]['gender_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsBySocialGroups added by Arihant Jain on 30-Dec-2020 - To "Distribution of Households by Social Groups" on household dashboard
    */
    public function getHouseholdsBySocialGroups($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as social_group_count, ohd_social_group'),
                'group' => array('ohd_social_group')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['social_group_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_social_group']] = $householdRes[0]['social_group_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsByReligion added by Arihant Jain on 30-Dec-2020 - To "Distribution of Households by Religion" on household dashboard
    */
    public function getHouseholdsByReligion($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as religion_count, ohd_religion'),
                'group' => array('ohd_religion')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['religion_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_religion']] = $householdRes[0]['religion_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsByMaritalStatus added by Arihant Jain on 30-Dec-2020 - To "Distribution of Households by Marital Status" on household dashboard
    */
    public function getHouseholdsByMaritalStatus($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as marital_status_count, ohd_marital_status'),
                'group' => array('ohd_marital_status')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['marital_status_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_marital_status']] = $householdRes[0]['marital_status_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsByBplStatus added by Arihant Jain on 30-Dec-2020 - To "BPL/Non-BPL Families Comparison" on household dashboard
    */
    public function getHouseholdsByBplStatus($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as is_bpl_count, ohd_is_in_bpl'),
                'group' => array('ohd_is_in_bpl')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['is_bpl_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_is_in_bpl']] = $householdRes[0]['is_bpl_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsByMigrationStatus added by Arihant Jain on 30-Dec-2020 - To "Migrated/Non-Migrated Families Comparison" on household dashboard
    */
    public function getHouseholdsByMigrationStatus($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as is_migrated_count, ohd_is_migrated'),
                'group' => array('ohd_is_migrated')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['is_migrated_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_is_migrated']] = $householdRes[0]['is_migrated_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getHouseholdsByMainOccupation added by Arihant Jain on 30-Dec-2020 - To "Distribution of Households by Main Occupation" on household dashboard
    */
    public function getHouseholdsByMainOccupation($district = '', $block = '') {
        $this->recursive = -1;
        $householdData = array();
        $householdCount = 0;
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
        
        $householdResult = $this->find("all", array(
                'conditions' => $conditions,
                'fields' => array('count(ohd_id) as main_occupation_count, ohd_main_occupation'),
                'group' => array('ohd_main_occupation')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['main_occupation_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_main_occupation']] = $householdRes[0]['main_occupation_count'];
            }
            $householdData[0] = $householdCount;
        }
        
        return $householdData;
    }
    
    /**
    * Function getOoscDetailsByCount added by Arihant Jain on 01-Jan-2021 - To OOSC Children Details on Oosc dashboard
    */
    public function getOoscDetailsByCount($district = '', $block = '') {
        $this->recursive = -1;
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
        
        $householdResult = $this->find("first", array(
                'conditions' => $conditions,
                'fields' => array('sum(ohd_3_5_population_boys) as count_ohd_3_5_population_boys,
                                    sum(ohd_3_5_population_girls) as count_ohd_3_5_population_girls,
                                    sum(ohd_6_10_population_boys) as count_ohd_6_10_population_boys,
                                    sum(ohd_6_10_population_girls) as count_ohd_6_10_population_girls,
                                    sum(ohd_11_13_population_boys) as count_ohd_11_13_population_boys,
                                    sum(ohd_11_13_population_girls) as count_ohd_11_13_population_girls,
                                    sum(ohd_14_15_population_boys) as count_ohd_14_15_population_boys,
                                    sum(ohd_14_15_population_girls) as count_ohd_14_15_population_girls,
                                    sum(ohd_16_17_population_boys) as count_ohd_16_17_population_boys,
                                    sum(ohd_16_17_population_girls) as count_ohd_16_17_population_girls,
                                    sum(ohd_3_5_govt_boys) as count_ohd_3_5_govt_boys,
                                    sum(ohd_3_5_govt_girls) as count_ohd_3_5_govt_girls,
                                    sum(ohd_6_10_govt_boys) as count_ohd_6_10_govt_boys,
                                    sum(ohd_6_10_govt_girls) as count_ohd_6_10_govt_girls,
                                    sum(ohd_11_13_govt_boys) as count_ohd_11_13_govt_boys,
                                    sum(ohd_11_13_govt_girls) as count_ohd_11_13_govt_girls,
                                    sum(ohd_14_15_govt_boys) as count_ohd_14_15_govt_boys,
                                    sum(ohd_14_15_govt_girls) as count_ohd_14_15_govt_girls,
                                    sum(ohd_16_17_govt_boys) as count_ohd_16_17_govt_boys,
                                    sum(ohd_16_17_govt_girls) as count_ohd_16_17_govt_girls,
                                    sum(ohd_3_5_affiliated_boys) as count_ohd_3_5_affiliated_boys,
                                    sum(ohd_3_5_affiliated_girls) as count_ohd_3_5_affiliated_girls,
                                    sum(ohd_6_10_affiliated_boys) as count_ohd_6_10_affiliated_boys,
                                    sum(ohd_6_10_affiliated_girls) as count_ohd_6_10_affiliated_girls,
                                    sum(ohd_11_13_affiliated_boys) as count_ohd_11_13_affiliated_boys,
                                    sum(ohd_11_13_affiliated_girls) as count_ohd_11_13_affiliated_girls,
                                    sum(ohd_14_15_affiliated_boys) as count_ohd_14_15_affiliated_boys,
                                    sum(ohd_14_15_affiliated_girls) as count_ohd_14_15_affiliated_girls,
                                    sum(ohd_16_17_affiliated_boys) as count_ohd_16_17_affiliated_boys,
                                    sum(ohd_16_17_affiliated_girls) as count_ohd_16_17_affiliated_girls,
                                    sum(ohd_3_5_non_affiliated_boys) as count_ohd_3_5_non_affiliated_boys,
                                    sum(ohd_3_5_non_affiliated_girls) as count_ohd_3_5_non_affiliated_girls,
                                    sum(ohd_6_10_non_affiliated_boys) as count_ohd_6_10_non_affiliated_boys,
                                    sum(ohd_6_10_non_affiliated_girls) as count_ohd_6_10_non_affiliated_girls,
                                    sum(ohd_11_13_non_affiliated_boys) as count_ohd_11_13_non_affiliated_boys,
                                    sum(ohd_11_13_non_affiliated_girls) as count_ohd_11_13_non_affiliated_girls,
                                    sum(ohd_14_15_non_affiliated_boys) as count_ohd_14_15_non_affiliated_boys,
                                    sum(ohd_14_15_non_affiliated_girls) as count_ohd_14_15_non_affiliated_girls,
                                    sum(ohd_16_17_non_affiliated_boys) as count_ohd_16_17_non_affiliated_boys,
                                    sum(ohd_16_17_non_affiliated_girls) as count_ohd_16_17_non_affiliated_girls,
                                    sum(ohd_3_5_never_enrolled_boys) as count_ohd_3_5_never_enrolled_boys,
                                    sum(ohd_3_5_never_enrolled_girls) as count_ohd_3_5_never_enrolled_girls,
                                    sum(ohd_6_10_never_enrolled_boys) as count_ohd_6_10_never_enrolled_boys,
                                    sum(ohd_6_10_never_enrolled_girls) as count_ohd_6_10_never_enrolled_girls,
                                    sum(ohd_11_13_never_enrolled_boys) as count_ohd_11_13_never_enrolled_boys,
                                    sum(ohd_11_13_never_enrolled_girls) as count_ohd_11_13_never_enrolled_girls,
                                    sum(ohd_14_15_never_enrolled_boys) as count_ohd_14_15_never_enrolled_boys,
                                    sum(ohd_14_15_never_enrolled_girls) as count_ohd_14_15_never_enrolled_girls,
                                    sum(ohd_16_17_never_enrolled_boys) as count_ohd_16_17_never_enrolled_boys,
                                    sum(ohd_16_17_never_enrolled_girls) as count_ohd_16_17_never_enrolled_girls,
                                    sum(ohd_3_5_dropped_out_boys) as count_ohd_3_5_dropped_out_boys,
                                    sum(ohd_3_5_dropped_out_girls) as count_ohd_3_5_dropped_out_girls,
                                    sum(ohd_6_10_dropped_out_boys) as count_ohd_6_10_dropped_out_boys,
                                    sum(ohd_6_10_dropped_out_girls) as count_ohd_6_10_dropped_out_girls,
                                    sum(ohd_11_13_dropped_out_boys) as count_ohd_11_13_dropped_out_boys,
                                    sum(ohd_11_13_dropped_out_girls) as count_ohd_11_13_dropped_out_girls,
                                    sum(ohd_14_15_dropped_out_boys) as count_ohd_14_15_dropped_out_boys,
                                    sum(ohd_14_15_dropped_out_girls) as count_ohd_14_15_dropped_out_girls,
                                    sum(ohd_16_17_dropped_out_boys) as count_ohd_16_17_dropped_out_boys,
                                    sum(ohd_16_17_dropped_out_girls) as count_ohd_16_17_dropped_out_girls'
                )
            )
        );
        
        return $householdResult;
    }
    
    /**
     * Function to get All survey details by cluster
     */
    public function getHouseholdsByIdsForSurvey($household_ids = array(), $fetch_type = '', $last_fetch_time = '') {
        if (isset($household_ids) && !empty($household_ids)) {
            
            switch ($fetch_type) {
                case 'full':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_id' => $household_ids
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                case 'partial':
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_id' => $household_ids,
                                'ohd_date_updated >=' => $last_fetch_time
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
                default:
                    $surveyDetails = $this->find('all', array(
                            'conditions' => array(
                                'ohd_id' => $household_ids
                            ),
                            'order' => array('ohd_id DESC')
                        )
                    );
                    break;
            }
            
            return $surveyDetails;
        }
        
        return '';
    }
    
}
