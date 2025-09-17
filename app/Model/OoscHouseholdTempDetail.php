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
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
    public $memcached = '';
    public $memCachedRefreshTime = '';
    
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
    public function getSurveyDetails($user_id, $habitation_id, $survey_id, $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($survey_id) && !empty($survey_id)) {
                $surveyDetails = $this->find('first', array(
                        'conditions' => array(
                            'ohd_id' => (int) $survey_id,
                            'ohd_user_id' => (int) $user_id,
                            'ohd_habitation_id' =>  $habitation_id, //Typecasting (int) was changing the value from '20021200801' to 2147483647
                            'ohd_survey_year' => $current_survey_year
                        ),
                    )
                );
                return $surveyDetails;
            } else if (isset($user_id) && !empty($user_id) && isset($survey_id) && !empty($survey_id)) {
                $surveyDetails = $this->find('first', array(
                        'conditions' => array(
                            'ohd_id' => (int) $survey_id,
                            'ohd_survey_year' => $current_survey_year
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
                            'ohd_survey_year' => $current_survey_year
                        ),
                    )
                );
                return $surveyDetails;
            }
            //EOC: Made changes to fetch the details of the survery without serveyor id. So that we can get the details for the Approve/Disapprove functionality. By Akash Roshan On 10-November-2020 PM ID: 119820
        }else{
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
        }
        return '';
    }
    
    /**
     * Function to get survey details by village
     */
    public function getSurveyDetailsByVillage($village_id_array, $survey_id, $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($village_id_array) && !empty($village_id_array) && isset($survey_id) && !empty($survey_id)) {
                $surveyDetails = $this->find('first', array(
                        'conditions' => array(
                            'ohd_id' => (int) $survey_id,
                            'ohd_village_id' => $village_id_array,
                            'ohd_survey_year' => $current_survey_year
                        ),
                    )
                );
                return $surveyDetails;
            }
        }else{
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
                        'ohd_cluster_id' => $cluster_id
                    ),
                )
            );
            return $surveyDetails;
        }
        return '';
    }
    
    /**
     * Function to get survey details by Block
     */
    public function getSurveyDetailsByBlock($block_id, $survey_id, $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($block_id) && !empty($block_id) && isset($survey_id) && !empty($survey_id)) {
                $surveyDetails = $this->find('first', array(
                        'conditions' => array(
                            'ohd_id' => (int) $survey_id,
                            'ohd_block_id' => $block_id,
                            'ohd_survey_year' => $current_survey_year
                        ),
                    )
                );
                return $surveyDetails;
            }
        }else{
            if (isset($block_id) && !empty($block_id) && isset($survey_id) && !empty($survey_id)) {
                $surveyDetails = $this->find('first', array(
                        'conditions' => array(
                            'ohd_id' => (int) $survey_id,
                            'ohd_block_id' => $block_id
                        ),
                    )
                );
                return $surveyDetails;
            }
        }
        return '';
    }
    
    /**
     * Function to get All survey details
     */
    public function getAllSurveyDetails($user_id, $habitation_id, $fetch_type = '', $last_fetch_time = '', $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($user_id) && !empty($user_id)) {
                switch ($fetch_type) {
                    case 'full':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_user_id' => (int) $user_id,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    case 'partial':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_user_id' => (int) $user_id,
                                    'ohd_date_updated >=' => $last_fetch_time,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    default:
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_user_id' => (int) $user_id,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                }

                return $surveyDetails;
            }
        }else{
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
        }
        return '';
    }
    
    /**
     * Function to get All survey details by block
     */
    public function getAllSurveyDetailsByBlock($block_id, $fetch_type = '', $last_fetch_time = '', $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($block_id) && !empty($block_id)) {
                switch ($fetch_type) {
                    case 'full':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_block_id' => $block_id,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    case 'partial':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_block_id' => $block_id,
                                    'ohd_date_updated >=' => $last_fetch_time,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    default:
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_block_id' => $block_id,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                }

                return $surveyDetails;
            }
        }else{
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
        }
        return '';
    }
    /**
     * Function to get All survey details by village
     */
    public function getAllSurveyDetailsByVillage($village_id_array, $fetch_type = '', $last_fetch_time = '', $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($village_id_array) && !empty($village_id_array)) {
                switch ($fetch_type) {
                    case 'full':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_village_id' => $village_id_array,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    case 'partial':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_village_id' => $village_id_array,
                                    'ohd_date_updated >=' => $last_fetch_time,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    default:
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_village_id' => $village_id_array,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                }

                return $surveyDetails;
            }
        }else{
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
    public function updateDetails($survey_id, $user_id, $habitation_id, $data, $udise_code) {
        if (isset($survey_id) && !empty($survey_id) && isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($data) && is_array($data) && !empty($data) && isset($udise_code) && !empty($udise_code)) {
            
            //Get District, Block, Cluster and Village ID by Habitation ID to store in Household table
            App::import("model", "OoscHabitation");
            $this->OoscHabitation = new OoscHabitation();
            $habitationDetails = $this->OoscHabitation->getHabitationDetails($habitation_id);
            
            App::import("model", "OoscDiseCode");
            $this->OoscDiseCode = new OoscDiseCode();
            $disecodeDetails = $this->OoscDiseCode->getSchoolDetailsByDiseCode($udise_code);
            
            $this->id = $survey_id;
            $updateData['OoscHouseholdTempDetail'] = array(
                'ohd_user_id' => (int) $user_id,
                'ohd_district_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_district_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_district_id'] : NULL,
                'ohd_block_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_block_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_block_id'] : NULL,
                'ohd_cluster_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_cluster_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_cluster_id'] : NULL,
                'ohd_panchayat_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_panchayat_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_panchayat_id'] : NULL,
                'ohd_village_id' => $habitationDetails['OoscHabitation']['oh_village_id'] ? $habitationDetails['OoscHabitation']['oh_village_id'] : NULL,
                'ohd_habitation_id' => $habitation_id,
                'ohd_dise_code_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_id'] : 0,
                //'ohd_surveyor_name' => $data['surveyor_name'],
                //'ohd_surveyor_designation' => $data['surveyor_designation'],
                //'ohd_surveyor_mobile' => $data['surveyor_mobile'],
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
                'ohd_transgender_members' => (int) $data['total_transgender'],
                //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                'ohd_3_5_yr_members' => (int) $data['3_5_years'],
                'ohd_6_10_yr_members' => (int) $data['6_10_years'],
                'ohd_11_13_yr_members' => (int) $data['11_13_years'],
                'ohd_14_15_yr_members' => (int) $data['14_15_years'],
                'ohd_16_17_yr_members' => (int) $data['16_17_years'],
                'ohd_18_plus_yr_members' => (int) $data['18_plus_years'],
                //BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                //Total Population
                /*'ohd_3_5_population_boys' => (int) $data['population_boys_35'],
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
                'ohd_16_17_dropped_out_girls' => (int) $data['drop_girls_1617'],*/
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
    public function insertDetails($user_id, $habitation_id, $data, $survey_year, $udise_code) {
        if (isset($user_id) && !empty($user_id) && isset($habitation_id) && !empty($habitation_id) && isset($data) && is_array($data) && !empty($data) && isset($survey_year) && !empty($survey_year) && isset($udise_code) && !empty($udise_code)) {
            
            //Get District, Block, Cluster and Village ID by Habitation ID to store in Household table
            App::import("model", "OoscHabitation");
            $this->OoscHabitation = new OoscHabitation();
            $habitationDetails = $this->OoscHabitation->getHabitationDetails($habitation_id);
            
            App::import("model", "OoscDiseCode");
            $this->OoscDiseCode = new OoscDiseCode();
            $disecodeDetails = $this->OoscDiseCode->getSchoolDetailsByDiseCode($udise_code);
            
            //Made changes to prepare the array if found the entry for the habiation id.
            if (count($habitationDetails) > 0) {
                $this->create();
                $insertData['OoscHouseholdTempDetail'] = array(
                    'ohd_user_id' => (int) $user_id,
                    'ohd_district_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_district_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_district_id'] : NULL,
                    'ohd_block_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_block_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_block_id'] : NULL,
                    'ohd_cluster_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_cluster_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_cluster_id'] : NULL,
                    'ohd_panchayat_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_panchayat_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_panchayat_id'] : NULL,
                    'ohd_village_id' => !empty($habitationDetails['OoscHabitation']['oh_village_id']) ? $habitationDetails['OoscHabitation']['oh_village_id'] : NULL,
                    'ohd_habitation_id' => $habitation_id,
                    'ohd_dise_code_id' => !empty($disecodeDetails[0]['OoscDiseCode']['odc_id']) ? $disecodeDetails[0]['OoscDiseCode']['odc_id'] : 0,
                    //'ohd_surveyor_name' => $data['surveyor_name'],
                    //'ohd_surveyor_designation' => $data['surveyor_designation'],
                    //'ohd_surveyor_mobile' => $data['surveyor_mobile'],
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
                    'ohd_transgender_members' => (int) $data['total_transgender'],
                    //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                    'ohd_3_5_yr_members' => (int) $data['3_5_years'],
                    'ohd_6_10_yr_members' => (int) $data['6_10_years'],
                    'ohd_11_13_yr_members' => (int) $data['11_13_years'],
                    'ohd_14_15_yr_members' => (int) $data['14_15_years'],
                    'ohd_16_17_yr_members' => (int) $data['16_17_years'],
                    'ohd_18_plus_yr_members' => (int) $data['18_plus_years'],
                    //BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                    //Total Population
                    /*'ohd_3_5_population_boys' => (int) $data['population_boys_35'],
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
                    'ohd_16_17_dropped_out_girls' => (int) $data['drop_girls_1617'],*/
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
    public function checkHouseholdExistByHabitation($habitation_id, $household_code, $survey_id = '', $current_survey_year = '') {
        if (isset($habitation_id) && !empty($habitation_id) && isset($household_code) && !empty($household_code) ) {
            
            if(isset($current_survey_year) && !empty($current_survey_year)){
                if (isset($survey_id) && !empty($survey_id)) {
                    return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_survey_year" => $current_survey_year, "ohd_household_code" => $household_code, "ohd_id !=" => $survey_id)));
                } else {
                    return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_survey_year" => $current_survey_year, "ohd_household_code" => $household_code)));
                }
            }else{
                if (isset($survey_id) && !empty($survey_id)) {
                    return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_household_code" => $household_code, "ohd_id !=" => $survey_id)));
                } else {
                    return $this->find("count", array("conditions" => array("ohd_habitation_id" => $habitation_id, "ohd_household_code" => $household_code)));
                }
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
                    $conditions['ohd_migration_category'] = array('120','121');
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
                'fields' => array('count(ohd_id) as migration_category_count, ohd_migration_category'),
                'group' => array('ohd_migration_category')
            )
        );
        
        if ($householdResult) {
            foreach ($householdResult as $householdRes) {
                $householdCount += $householdRes[0]['migration_category_count'];
                $householdData[$householdRes['OoscHouseholdTempDetail']['ohd_migration_category']] = $householdRes[0]['migration_category_count'];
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
    public function getHouseholdsByIdsForSurvey($household_ids = array(), $fetch_type = '', $last_fetch_time = '', $current_survey_year = '') {
        
        if(isset($current_survey_year) && !empty($current_survey_year) && $current_survey_year != ''){
            if (isset($household_ids) && !empty($household_ids)) {

                switch ($fetch_type) {
                    case 'full':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_id' => $household_ids,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    case 'partial':
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_id' => $household_ids,
                                    'ohd_date_updated >=' => $last_fetch_time,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                    default:
                        $surveyDetails = $this->find('all', array(
                                'conditions' => array(
                                    'ohd_id' => $household_ids,
                                    'ohd_survey_year' => $current_survey_year
                                ),
                                'order' => array('ohd_id DESC')
                            )
                        );
                        break;
                }

                return $surveyDetails;
            }
        }else{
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
        }
        return '';
    }
    
    /*
     * Function to get child population, enrolled, never-enrolled, dropped-out and oosc counts for displaying on household listing stats
     */
    public function getChildStats($conditions = array()) {
        return $this->find('all', array(
                    'conditions' => $conditions,
                    'fields' => array(' ohd_3_5_population_boys', '
                    ohd_3_5_population_girls', '
                    ohd_6_10_population_boys', '
                    ohd_6_10_population_girls', '
                    ohd_11_13_population_boys', '
                    ohd_11_13_population_girls', '
                    ohd_14_15_population_boys', '
                    ohd_14_15_population_girls', '
                    ohd_16_17_population_boys', '
                    ohd_16_17_population_girls', '
                    ohd_3_5_govt_boys', '
                    ohd_3_5_govt_girls', '
                    ohd_6_10_govt_boys', '
                    ohd_6_10_govt_girls', '
                    ohd_11_13_govt_boys', '
                    ohd_11_13_govt_girls', '
                    ohd_14_15_govt_boys', '
                    ohd_14_15_govt_girls', '
                    ohd_16_17_govt_boys', '
                    ohd_16_17_govt_girls', '
                    ohd_3_5_affiliated_boys', '
                    ohd_3_5_affiliated_girls', '
                    ohd_6_10_affiliated_boys', '
                    ohd_6_10_affiliated_girls', '
                    ohd_11_13_affiliated_boys', '
                    ohd_11_13_affiliated_girls', '
                    ohd_14_15_affiliated_boys', '
                    ohd_14_15_affiliated_girls', '
                    ohd_16_17_affiliated_boys', '
                    ohd_16_17_affiliated_girls', '
                    ohd_3_5_non_affiliated_boys', '
                    ohd_3_5_non_affiliated_girls', '
                    ohd_6_10_non_affiliated_boys', '
                    ohd_6_10_non_affiliated_girls', '
                    ohd_11_13_non_affiliated_boys', '
                    ohd_11_13_non_affiliated_girls', '
                    ohd_14_15_non_affiliated_boys', '
                    ohd_14_15_non_affiliated_girls', '
                    ohd_16_17_non_affiliated_boys', '
                    ohd_16_17_non_affiliated_girls', '
                    ohd_3_5_never_enrolled_boys', '
                    ohd_3_5_never_enrolled_girls', '
                    ohd_6_10_never_enrolled_boys', '
                    ohd_6_10_never_enrolled_girls', '
                    ohd_11_13_never_enrolled_boys', '
                    ohd_11_13_never_enrolled_girls', '
                    ohd_14_15_never_enrolled_boys', '
                    ohd_14_15_never_enrolled_girls', '
                    ohd_16_17_never_enrolled_boys', '
                    ohd_16_17_never_enrolled_girls', '
                    ohd_3_5_dropped_out_boys', '
                    ohd_3_5_dropped_out_girls', '
                    ohd_6_10_dropped_out_boys', '
                    ohd_6_10_dropped_out_girls', '
                    ohd_11_13_dropped_out_boys', '
                    ohd_11_13_dropped_out_girls', '
                    ohd_14_15_dropped_out_boys', '
                    ohd_14_15_dropped_out_girls', '
                    ohd_16_17_dropped_out_boys', '
                    ohd_16_17_dropped_out_girls', 'ohd_approval_status'),
                        )
        );
    }

    /*
     * Function to get child population, enrolled, never-enrolled, dropped-out and oosc counts for displaying on household listing stats
     */
    public function getSurveyStats($conditions = array()) {
        //This code has been added to unbind the belongsto relation in query while updating the record/column in the model table only. This is simply removing the unwanted joins here in this update query. Added by Arihantb Jain on 07-Dec-2021 (PM iD: 126295)
        $this->recursive = -1;
        //End of Code - added by Arihant Jain on 07-Dec-2021
        
        //SQL Query optimized by Arihant Jain on 07-Dec-2021 to fetch the total survey count grouped by approval status (PM ID: 126295)
        return $this->find('all', array(
                    'conditions' => $conditions,
                    'fields' => array('count(ohd_id) as total_survey, ohd_approval_status'),
					'group' => array('ohd_approval_status'),
				)
        );
        //End - SQL Query optimization by Arihant Jain on 07-Dec-2021

        //Old SQL Query Implementation
        /*return $this->find('all', array(
            'conditions' => $conditions,
            'fields' => array('ohd_approval_status'),
                )
        );*/
    }
    //Function to fetch household data location wise here we used join of two tables due to that have seperate function. Author @PUlkit Dhaka on 1-July-2021
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
    public function fetchHouseholdLocationWise($grouby = '',$id,$date_range, $survey_year){
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $conditions = array(); //condition array.
        //date range filter 
        if (isset($date_range) && !empty($date_range)) {
            $dates = explode('to', $date_range);
            $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
            $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
        }
        if (isset($survey_year) && !empty($survey_year)) {
            $conditions['ohd_survey_year'] = $survey_year;
        }
        $conditions['OoscHouseholdTempDetail.ohd_approval_status'] = 2;
        $households_by_location = array();
        if (isset($grouby) && $grouby == 'school' && isset($id)) {
            $conditions['OoscHouseholdTempDetail.ohd_dise_code_id'] = $id;

            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'fetchHouseholdLocationWise_' . md5(serialize($grouby . $id . $date_range . $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $households_by_location = $this->memcached->get($memCachedKey);
            } else {
                $households_by_location = $this->find('all', array(
                    'fields' => array('ohd_dise_code_id,count(ohd_id) as count,odc_rural_urban_status'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                        ),
                    ),
                    'conditions' => $conditions,
                    'group' => array('OoscDiseCode.odc_rural_urban_status')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $households_by_location, $this->memCachedRefreshTime);
                }
            }
        } elseif (isset($grouby) && $grouby == 'schools_by_village' && isset($id)) {
            $conditions['OoscHouseholdTempDetail.ohd_village_id'] = $id;

            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'fetchHouseholdLocationWise_' . md5(serialize($grouby . $id . $date_range . $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $households_by_location = $this->memcached->get($memCachedKey);
            } else {
                $households_by_location = $this->find('all', array(
                    'fields' => array('ohd_dise_code_id,count(ohd_id) as count,odc_rural_urban_status'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                        ),
                    ),
                    'conditions' => $conditions,
                    'group' => array('OoscDiseCode.odc_rural_urban_status,OoscHouseholdTempDetail.ohd_dise_code_id')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $households_by_location, $this->memCachedRefreshTime);
                }
            }
        } elseif (isset($grouby) && $grouby == 'village' && $id != '') {
            $conditions['OoscHouseholdTempDetail.ohd_block_id'] = $id;
            
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'fetchHouseholdLocationWise_' . md5(serialize($grouby . $id . $date_range . $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $households_by_location = $this->memcached->get($memCachedKey);
            } else {
                $households_by_location = $this->find('all', array(
                    'fields' => array('ohd_village_id, count(ohd_id) as count,odc_rural_urban_status'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                        ),
                    ),
                    'conditions' => $conditions,
                    'group' => array('OoscDiseCode.odc_rural_urban_status,OoscHouseholdTempDetail.ohd_village_id')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $households_by_location, $this->memCachedRefreshTime);
                }
            }
        } elseif (isset($grouby) && $grouby == 'block' && $id != '') {
            $conditions['OoscHouseholdTempDetail.ohd_district_id'] = $id;
            
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'fetchHouseholdLocationWise_' . md5(serialize($grouby . $id . $date_range . $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $households_by_location = $this->memcached->get($memCachedKey);
            } else {
                $households_by_location = $this->find('all', array(
                    'fields' => array('ohd_block_id, count(ohd_id) as count,odc_rural_urban_status'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                        ),
                    ),
                    'conditions' => $conditions,
                    'group' => array('OoscDiseCode.odc_rural_urban_status,OoscHouseholdTempDetail.ohd_block_id')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $households_by_location, $this->memCachedRefreshTime);
                }
            }
        } elseif (isset($grouby) && $grouby == 'district' && isset($id)) {
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'fetchHouseholdLocationWise_' . md5(serialize($grouby . $id . $date_range . $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $households_by_location = $this->memcached->get($memCachedKey);
            } else {
                $households_by_location = $this->find('all', array(
                    'fields' => array('ohd_district_id, count(ohd_id) as count,odc_rural_urban_status'),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id', 'OoscHouseholdTempDetail.ohd_approval_status' => 2)
                        ),
                    ),
                    'conditions' => $conditions,
                    'group' => array('OoscDiseCode.odc_rural_urban_status,OoscHouseholdTempDetail.ohd_district_id')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $households_by_location, $this->memCachedRefreshTime);
                }
            }
        }
        return $households_by_location;
    }

    //function to fetch sub-indicators other than locationRural/urban Author @Pulkit Dhaka on 29-06-2021
    //takes four parameter first location level that is district, block, village,school etc. second id of location - secondly first group and second group by.
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
    public function householsdDataByIndicator($location,$whereby,$groupby_1,$groupby_2,$date_range, $survey_year){
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        if (isset($whereby) && isset($groupby_1) && isset($groupby_2) && isset($location)) {
            $conditions = array();
            if (isset($date_range) && !empty($date_range)) {
                $dates = explode('to', $date_range);
                $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
                $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
            }
            if (isset($survey_year) && !empty($survey_year)) {
                $conditions['ohd_survey_year'] = $survey_year;
            }
            //Condition to get only approved
            $conditions['ohd_approval_status'] = '2';
            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            //condition for not having no migration families when migration indicator is selected.
            if ($groupby_2 == 'OoscHouseholdTempDetail.ohd_migration_category') {
                $conditions['OoscHouseholdTempDetail.ohd_migration_category !='] = 122;
            }
            
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'householsdDataByIndicator_' . md5(serialize($location.$whereby.$groupby_1.$groupby_2.$date_range. $survey_year));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $return = $this->memcached->get($memCachedKey);
            } else {
                $return = $this->find('all', array(
                    'fields' => array($groupby_1 . ',count(ohd_id) as count,' . $groupby_2),
                    'conditions' => $conditions,
                    'group' => array($groupby_1, $groupby_2),
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
                }
            }
            return $return;
        }
    }

    //function to fetch the children count from household table on the basis of age group AUthor @Pulkit Dhaka on 03-07-2021
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
    public function childrenCountAgeGroup($age_group, $location, $whereby, $groupby_1, $groupby_2, $date_range, $survey_year) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        $conditions = array();
        $conditions['ohd_approval_status'] = '2';
        if (isset($date_range) && !empty($date_range)) {
            $dates = explode('to', $date_range);
            $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
            $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
        }
        if (isset($survey_year) && !empty($survey_year)) {
            $conditions['ohd_survey_year'] = $survey_year;
        }
        $fields = array();
        //condition for not having no migration families when migration indicator is selected.
        if ($groupby_2 == 'OoscHouseholdTempDetail.ohd_migration_category') {
            $conditions['OoscHouseholdTempDetail.ohd_migration_category !='] = 122;
        }
        if (isset($age_group) && $age_group == '3_5_yr_members') {
            //Condition to get only approved
            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {
                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group . ') as count,' . $groupby_2);
        } else if (isset($age_group) && $age_group == '6_13_yr_members') {
            $age_group_1 = '6_10_yr_members';
            $age_group_2 = '11_13_yr_members';
            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group_1 . '+ ohd_' . $age_group_2 . ') as count,' . $groupby_2);
        } else if (isset($age_group) && $age_group == '14_18_yr_members') {
            $age_group_1 = '14_15_yr_members';
            $age_group_2 = '16_17_yr_members';
            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {
                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group_1 . '+ ohd_' . $age_group_2 . ') as count,' . $groupby_2);
        }

        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
            $memCachedKey = 'childrenCountAgeGroup_' . md5(serialize($age_group . $location . $whereby . $groupby_1 . $groupby_2 . $date_range . $survey_year));
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
            $return = $this->memcached->get($memCachedKey);
        } else {
            $return = $this->find('all', array(
                'fields' => $fields,
                'conditions' => $conditions,
                'group' => array($groupby_1, $groupby_2),
                    )
            );
            if ($memCachedStatus == 'ON') {
                $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
            }
        }
        return $return;
    }

    //function to fetch rural/urban wise count of childrens on the using age group AUthor @Pulkit Dhaka on @PUlkit Dhaka on 03-07-2021.
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127325
    public function childrenCountAgeGroupLocation($age_group, $location, $whereby, $groupby_1, $groupby_2, $date_range, $survey_year) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        $conditions = array();
        $fields = array();
        $conditions['ohd_approval_status'] = '2';
        if (isset($date_range) && !empty($date_range)) {
            $dates = explode('to', $date_range);
            $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
            $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
        }
        if (isset($survey_year) && !empty($survey_year)) {
            $conditions['ohd_survey_year'] = $survey_year;
        }

        if (isset($age_group) && $age_group == '3_5_yr_members') {

            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group . ') as count,' . $groupby_2);
        } else if (isset($age_group) && $age_group == '6_13_yr_members') {
            $age_group_1 = '6_10_yr_members';
            $age_group_2 = '11_13_yr_members';

            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group_1 . '+ ohd_' . $age_group_2 . ') as count,' . $groupby_2);
        } else if (isset($age_group) && $age_group == '14_18_yr_members') {
            $age_group_1 = '14_15_yr_members';
            $age_group_2 = '16_17_yr_members';

            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            $fields = array($groupby_1 . ',sum(ohd_' . $age_group_1 . '+ ohd_' . $age_group_2 . ') as count,' . $groupby_2);
        }

        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
            $memCachedKey = 'childrenCountAgeGroupLocation_' . md5(serialize($age_group. $location. $whereby. $groupby_1. $groupby_2. $date_range. $survey_year));
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
            $return = $this->memcached->get($memCachedKey);
        } else {
            $return = $this->find('all', array(
                'fields' => $fields,
                'conditions' => $conditions,
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dise_codes',
                        'alias' => 'OoscDiseCode',
                        'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                    ),
                ),
                'group' => array($groupby_1, $groupby_2),
                    )
            );
            if ($memCachedStatus == 'ON') {
                $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
            }
        }
        return $return;
    }

    //function to fetch the other reports for the summary indicator other than location Rural/ urban Author @Pulkit DHaka on 05-07-2021
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
    public function summaryChildCountAgeGroup($indicator, $age_group, $location, $whereby, $groupby_1, $groupby_2, $date_range, $survey_year) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        $conditions = array();
        $fields = array();
        if (isset($date_range) && !empty($date_range)) {
            $dates = explode('to', $date_range);
            $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
            $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
        }
        if (isset($survey_year) && !empty($survey_year)) {
            $conditions['ohd_survey_year'] = $survey_year;
        }
        //Condition to get only approved
        $conditions['ohd_approval_status'] = '2';
        //condition for not having no migration families when migration indicator is selected.
        if ($groupby_2 == 'OoscHouseholdTempDetail.ohd_migration_category') {
            $conditions['OoscHouseholdTempDetail.ohd_migration_category !='] = 122;
        }

        if (isset($age_group) && $age_group == '(A)3-5 years') {
            $age_group = '3_5_population';
            $conditions['ocd_age >='] = 3;
            $conditions['ocd_age <='] = 5;
            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {

                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            if (strpos($indicator, 'Population')) {

                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } elseif (strpos($indicator, 'enrolled in pre-primary')) {

                $conditions['ocd_education_status'] = 347;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } else {
                $conditions['ocd_education_status'] = 346;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            }
        } else if (isset($age_group) && $age_group == '(B)6-17 years') {

            $conditions['ocd_age >='] = 6;
            $conditions['ocd_age <='] = 18;

            if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {
                $conditions['ohd_' . $location . '_id'] = $whereby;
            }
            if (strpos($indicator, 'Population')) {
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } elseif (strpos($indicator, 'Enrolled in school and attending  regularly')) {
                //corrected the ocd_education_status key as earlier key 347 was used here resulting in incorrect report data. By Saurav Choudhary on 28-Feb-2022. Bug #127578
                $conditions['ocd_education_status'] = 348;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } elseif (strpos($indicator, 'who are never enrolled')) {

                $conditions['ocd_education_status'] = 353;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } elseif (strpos($indicator, 'who are dropout')) {

                $conditions['ocd_education_status'] = 352;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } elseif (strpos($indicator, 'both never enrolled and dropout')) {

                $conditions['ocd_education_status'] = array(352, 353);
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            } else {
                $conditions['ocd_education_status'] = 350;
                $fields = array($groupby_1 . ',count(ocd_id) as count,ocd_gender,' . $groupby_2);
            }
        }

        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
            $memCachedKey = 'summaryChildCountAgeGroup_' . md5(serialize($indicator. $age_group. $location. $whereby. $groupby_1. $groupby_2. $date_range. $survey_year));
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
            $return = $this->memcached->get($memCachedKey);
        } else {
            $return = $this->find('all', array(
                'fields' => $fields,
                'conditions' => $conditions,
                'group' => array($groupby_1, $groupby_2, 'ocd_gender'),
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_children_temp_details',
                        'alias' => 'OoscChildrenTempDetail',
                        'conditions' => array('OoscChildrenTempDetail.ocd_household_id = OoscHouseholdTempDetail.ohd_id'),
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dise_codes',
                        'alias' => 'OoscDiseCode',
                        'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                    ),
                ),
                    )
            );
            if ($memCachedStatus == 'ON') {
                $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
            }
        }
        return $return;
    }

    //function to fetch the migration related reports Author @PUlkit Dhaka on 21-07-2021.
    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
    public function countMigrationFamilies($indicator, $location, $whereby, $groupby_1, $groupby_2, $date_range, $survey_year) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        $conditions = array();
        //adding condition for the approved data
        $conditions['ohd_approval_status'] = 2;
        if (isset($date_range) && !empty($date_range)) {
            $dates = explode('to', $date_range);
            $conditions['ohd_date_added >='] = trim($dates[0]) . ' 00:00:00';
            $conditions['ohd_date_added <='] = trim($dates[1]) . ' 23:59:00';
        }
        $fields = array();
        if (isset($survey_year) && !empty($survey_year)) {
            $conditions['ohd_survey_year'] = $survey_year;
        }
        //condition to not pass the upper location equals to any value when location is district because it is not needed.
        if (isset($groupby_1) && $groupby_1 != 'ohd_district_id') {
            $conditions['ohd_' . $location . '_id'] = $whereby;
        }
        $groupby_3 = '';
        if (strpos($indicator, 'families by months in which they migrated from the native place')) {
            //according to the requirement prepared the fields array.
            $fields = array($groupby_1 . ',count(ohd_id) as count,ohd_when_migrated as ohd_when,' . $groupby_2);
            // condition added to have only migrated the family.
            $conditions['ohd_migration_category In'] = array(120, 121);
            $groupby_3 = 'ohd_when_migrated';
            // getting values from DB.
        } elseif (strpos($indicator, 'families by months in which they will return to the native place')) {
            $fields = array($groupby_1 . ',count(ohd_id) as count,ohd_when_return as ohd_when,' . $groupby_2);
            $conditions['ohd_migration_category In'] = array(120, 121);
            $groupby_3 = 'ohd_when_return';
        } elseif (strpos($indicator, 'families by migration place')) {
            $fields = array($groupby_1 . ',count(ohd_id) as count,ohd_where_migrated,' . $groupby_2);
            $conditions['ohd_migration_category In'] = array(120, 121);
            $conditions['ohd_migration_category !='] = 0;
            $conditions[] = ['ohd_migration_category IS NOT NULL'];
            $groupby_3 = 'ohd_where_migrated';
        } elseif (strpos($indicator, 'families by who migragted from the family')) {
            $fields = array($groupby_1 . ',count(ohd_id) as count,ohd_who_migrated,' . $groupby_2);
            $conditions['ohd_migration_category In'] = array(120, 121);
            $conditions['ohd_who_migrated !='] = 0;
            $groupby_3 = 'ohd_who_migrated';
        } elseif (strpos($indicator, 'families by state or UT where they migrated')) {
            $fields = array($groupby_1 . ',count(ohd_id) as count,ohd_outside_state,' . $groupby_2);
            $conditions['ohd_migration_category In'] = array(120, 121);
            $conditions['ohd_outside_state !='] = 0;
            $conditions['ohd_where_migrated'] = 29;
            $groupby_3 = 'ohd_outside_state';
        }

        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
            $memCachedKey = 'countMigrationFamilies_' . md5(serialize($indicator. $location. $whereby. $groupby_1. $groupby_2. $date_range. $survey_year));
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
            $return = $this->memcached->get($memCachedKey);
        } else {
            $return = $this->find('all', array(
                'fields' => $fields,
                'conditions' => $conditions,
                'group' => array($groupby_1, $groupby_2, $groupby_3),
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dise_codes',
                        'alias' => 'OoscDiseCode',
                        'conditions' => array('OoscDiseCode.odc_id = OoscHouseholdTempDetail.ohd_dise_code_id')
                    ),
                ),
                    )
            );
            if ($memCachedStatus == 'ON') {
                $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
            }
        }
        return $return;
    }

    /**
     * Function to get the data to show on Survey Progress Dashboard
     * Author: Saurav Choudhary
     * Date: 27-Jan-2022
     * Task ID: 127532
     */
    public function getSurveyProgressDashboardData($grouby = array(), $conditions = array()) {
        //code to remove default joins
        $this->recursive = -1;
        //set the fields conditionally
        if($grouby['name'] == "dise_code") {
            $fields = array('OoscHouseholdTempDetail.ohd_' . $grouby['name'] . '_id, count(OoscHouseholdTempDetail.ohd_id) as total_household, SUM( OoscHouseholdTempDetail.ohd_3_5_yr_members + OoscHouseholdTempDetail.ohd_6_10_yr_members + OoscHouseholdTempDetail.ohd_11_13_yr_members + OoscHouseholdTempDetail.ohd_14_15_yr_members + OoscHouseholdTempDetail.ohd_16_17_yr_members + OoscHouseholdTempDetail.ohd_18_plus_yr_members) as total_children, SUM(
                                CASE WHEN ohd_approval_status = 1 THEN 1 ELSE 0
                            END
                        ) AS "pending",
                        SUM(
                            CASE WHEN ohd_approval_status = 2 THEN 1 ELSE 0
                        END
                        ) AS "approved",
                        SUM(
                            CASE WHEN ohd_approval_status = 3 THEN 1 ELSE 0
                        END
                        ) AS "disapproved" , OoscDiceCode.odc_dise_code, ' . $grouby['table_alias'] . '.' . $grouby['name_column']);
        } else {
            $fields = array('OoscHouseholdTempDetail.ohd_' . $grouby['name'] . '_id, count(OoscHouseholdTempDetail.ohd_id) as total_household, SUM( OoscHouseholdTempDetail.ohd_3_5_yr_members + OoscHouseholdTempDetail.ohd_6_10_yr_members + OoscHouseholdTempDetail.ohd_11_13_yr_members + OoscHouseholdTempDetail.ohd_14_15_yr_members + OoscHouseholdTempDetail.ohd_16_17_yr_members + OoscHouseholdTempDetail.ohd_18_plus_yr_members) as total_children, SUM(
                                CASE WHEN ohd_approval_status = 1 THEN 1 ELSE 0
                            END
                        ) AS "pending",
                        SUM(
                            CASE WHEN ohd_approval_status = 2 THEN 1 ELSE 0
                        END
                        ) AS "approved",
                        SUM(
                            CASE WHEN ohd_approval_status = 3 THEN 1 ELSE 0
                        END
                        ) AS "disapproved" , ' . $grouby['table_alias'] . '.' . $grouby['name_column']);
        }
        //define the joins exclusively
        $joins = array(
                    array(
                        'type' => 'LEFT',
                        'table' => 'oosc_' . $grouby['name'] . 's',
                        'alias' => $grouby['table_alias'],
                        'conditions' => array('OoscHouseholdTempDetail.ohd_' . $grouby['name'] . '_id = ' . $grouby['table_alias'] . '.' . $grouby['id_column'])
                    )
                );
        
        $households_by_location = $this->find('all', array(
            'fields' => $fields,
            'conditions' => $conditions,
            'joins' => $joins,
            'group' => array('OoscHouseholdTempDetail.ohd_' . $grouby['name'] . '_id')
                )
        );
        return $households_by_location;
    }

}
