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
class OoscChildrenMonitoringTempDetail extends AppModel {
    
    public $name = 'OoscChildrenMonitoringTempDetail';
    public $primaryKey = 'ocmd_id';    
    
    
    /**
     * Function to get Children reviewed in last 2 months
     */
    public function getChildrenReviewedInLastTwoMonths($user_id) {
        if (isset($user_id) && !empty($user_id)) {
            $monitoring_time_frame = Configure::read('MONITORING_TIME_FRAME');
            $last_date = date("Y-m-d H:i:s");
            $start_date = date('Y-m-d H:i:s', strtotime('-'.$monitoring_time_frame.' months'));
            
            return $this->find("all", array(
                    'conditions' => array(
                        'ocmd_user_id' => (int) $user_id,
                        'ocmd_monitoring_date' => array($start_date, $last_date)
                    ),
                    'fields' => array('ocmd_id', 'ocmd_survey_id')
                )
            );
        }
        return '';
    }
    
    /**
     * Function to get Monitored children details by form ID
     */
    public function getMonitoredChildren($form_id) {
        if (isset($form_id) && !empty($form_id)) {
            return $this->find("all", array(
                    "conditions" => array(
                        "ocmd_monitoring_form_id" => $form_id
                    )
                )
            );
        }
        return '';
    }
    
    /**
     * Function to insert Children Monitoring details with Form ID
     */
    public function insertChildrenDetails($user_id, $form_id, $monitoring_data) {
        if (isset($user_id) && !empty($user_id) && isset($form_id) && !empty($form_id) && isset($monitoring_data) && !empty($monitoring_data)) {
            $childCounter = 0;
            foreach ($monitoring_data as $monitoring) {
                $data = array();                                               
                $data['OoscChildrenMonitoringTempDetail'] = array(
                    'ocmd_user_id' => (int) $user_id,
                    'ocmd_monitoring_form_id' => (int) $form_id,
                    'ocmd_survey_id' => (int) $monitoring['survey_id'],
                    'ocmd_social_group' => (int) $monitoring['social_group'],
                    'ocmd_class_id' => (int) $monitoring['class'],
                    'ocmd_attendance' => (int) $monitoring['attendance'],
                    'ocmd_language' => (int) $monitoring['language'],
                    'ocmd_math' => (int) $monitoring['math'],
                    'ocmd_date_added' => date("Y-m-d H:i:s")
                );
                //BOC #382084 neeraj.kumar@velsof.com 19-Dec-2019 added code to get children class and social group by survey id 
                if(isset($monitoring['survey_id']) && !empty($monitoring['survey_id'])){
                    App::import('model', 'OoscChildrenTempDetail');
                    $this->OoscChildrenTempDetail = new OoscChildrenTempDetail();
                    $children_detail = $this->OoscChildrenTempDetail->getChildrenDetail($monitoring['survey_id']);
                    if(isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'])){
                        $data['OoscChildrenMonitoringTempDetail']['ocmd_class_id'] = (int) $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'];
                    }
                    if(isset($children_detail['OoscHouseholdTempDetails']['ohd_social_group']) && !empty($children_detail['OoscHouseholdTempDetails']['ohd_social_group'])){
                        $data['OoscChildrenMonitoringTempDetail']['ocmd_social_group'] = (int) $children_detail['OoscHouseholdTempDetails']['ohd_social_group'];
                    }
                    //BOC neeraj.kumar@velsof.com 4-Feb-2020, Added changes to saved district and block id by survey id
                    if(isset($children_detail['OoscHouseholdTempDetails']['ohd_district_id']) && !empty($children_detail['OoscHouseholdTempDetails']['ohd_district_id'])){                                                
                        $data['OoscChildrenMonitoringTempDetail']['ocmd_district_id'] = (int) $children_detail['OoscHouseholdTempDetails']['ohd_district_id'];
                    }
                    //Block Id
                    if(isset($children_detail['OoscHouseholdTempDetails']['ohd_block_id']) && !empty($children_detail['OoscHouseholdTempDetails']['ohd_block_id'])){                                                
                        $data['OoscChildrenMonitoringTempDetail']['ocmd_block_id'] = (int) $children_detail['OoscHouseholdTempDetails']['ohd_block_id'];
                    }
                }
                //EOC
                $this->create();
                if ($this->save($data)) {
                    $childCounter++;
                }
            }
            
            //Verify that all the details have been added into the DB
            if ($childCounter == count($monitoring_data)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * BOC #115947
     * @author : neeraj.kumar@velsof.com
     * @date : 5-Feb-2020
     * @param : group by statements like by language,maths,attendence
     */
    public function getChildrensCount($group_by = '',$filter_conditions = array()){
        
        $query_result = array();
        if(isset($group_by) && !empty($group_by)){ 
            $conditions = '';
            if(isset($filter_conditions) && !empty($filter_conditions)){                
                if(isset($filter_conditions['ocmd_district_id']) && !empty($filter_conditions['ocmd_district_id'])){
                    $conditions.= ' Where ocmd_district_id = '.$filter_conditions['ocmd_district_id'];
                }
                if(isset($filter_conditions['ocmd_block_id']) && !empty($filter_conditions['ocmd_block_id'])){
                    $conditions.= ' AND ocmd_block_id = '.$filter_conditions['ocmd_block_id'];
                }
            }
            //Hit manual query
            $db = $this->getDataSource();
            $sql_query = "SELECT COUNT(ocmd_id) as total_children, octd.ocd_gender,ocmd_".$group_by."
                            FROM oosc_children_monitoring_temp_details as OoscChildrenMonitoringTempDetail, oosc_children_temp_details as octd
                            WHERE (ocmd_survey_id, ocmd_date_added) IN (
                                       SELECT ocmd_survey_id, MAX(ocmd_date_added) as ocmd_date_added
                                       FROM oosc_children_monitoring_temp_details ".$conditions." 
                                       GROUP BY ocmd_survey_id) AND octd.ocd_id = ocmd_survey_id
                                       GROUP BY ocmd_".$group_by.", octd.ocd_gender
                            ORDER BY ocmd_date_added desc";            
            $query_result = $db->fetchAll($sql_query);
        }                
        return $query_result;        
         
    }
    
    /**
     * BOC #115947
     * @author : neeraj.kumar@velsof.com
     * @date : 5-Feb-2020
     * group by statements like by language,maths,attendence
     */
    public function getChildrensCountByTrends($group_by = '',$filter_conditions = array()){
        if(isset($group_by) && !empty($group_by)){                 
            if(isset($filter_conditions) && !empty($filter_conditions)){
                 $joins = array(
                    array(
                        'table' => 'oosc_children_temp_details',
                        'type' => 'inner',
                        'alias' => 'octd',
                        'conditions' => array('octd.ocd_id = OoscChildrenMonitoringTempDetail.ocmd_survey_id')
                    )
                );
            }else{
                $joins = array(
                    array(
                        'table' => 'oosc_children_temp_details',
                        'type' => 'inner',
                        'alias' => 'octd',
                        'conditions' => array('octd.ocd_id = OoscChildrenMonitoringTempDetail.ocmd_survey_id')
                    )
                );
            }                        
            $fields = array('COUNT(distinct(ocmd_survey_id)) as total_children','ocmd_'.$group_by,'month(ocmd_date_added) as month');
            //added prefix
            $group_by = array('ocmd_'.$group_by,'month(ocmd_date_added)');
            return $this->find("all", array('group'=> $group_by,'conditions' => $filter_conditions, 'joins' => $joins, 'fields' => $fields, 'order' => array('ocmd_id desc')));
        } else{
            return array();
        }
         
    }
    
    /**
     * BOC neeraj.kumar@velsof.com 7-Feb-2020 : KRP Listing , get distinct survey_id count by user_id
     */
    public function krpListingChildrenCount($user_id = '',$conditions = array()){
        if(isset($user_id) && !empty($user_id)){
            $joins = array(
                    array(
                        'table' => 'oosc_children_temp_details',
                        'type' => 'left',
                        'alias' => 'SurveyDetail',
                        'conditions' => array('SurveyDetail.ocd_id = OoscChildrenMonitoringTempDetail.ocmd_survey_id')
                    )
                );
            return $this->find("first", array(
                    "conditions" => array(
                        "ocmd_user_id" => $user_id,$conditions                        
                    ),
                    "joins" => $joins,
                    "fields" => array('COUNT(DISTINCT(ocmd_survey_id)) as total_children','OoscChildrenMonitoringTempDetail.*'),
                )
            );
        }else{
            return array();
        }
    }
    
    /***
     * BOC #115947
     * public function get Distinct Krp based on conditions
     * 
     */
    public function getDistinctKrpByConditions($conditions = array(),$limit = '', $offset = '' ){        
        //Join Array
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'inner',
                    'alias' => 'Users',
                    'conditions' => array('Users.ou_id = OoscChildrenMonitoringTempDetail.ocmd_user_id'),
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'inner',
                    'alias' => 'Districts',
                    'conditions' => array('Districts.od_id = OoscChildrenMonitoringTempDetail.ocmd_district_id'),
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'inner',
                    'alias' => 'Blocks',
                    'conditions' => array('Blocks.ob_id = OoscChildrenMonitoringTempDetail.ocmd_block_id'),
                ),
                array(
                    'table' => 'oosc_children_temp_details',
                    'type' => 'left',
                    'alias' => 'SurveyDetail',
                    'conditions' => array('SurveyDetail.ocd_id = OoscChildrenMonitoringTempDetail.ocmd_survey_id'),
                )
            );
            //Fields
            $fields = array('ocmd_user_id', 'Users.ou_user_first_name',
                'Users.ou_user_last_name', 'Users.ou_user_name', 'Districts.od_district_name', 'Blocks.ob_block_name');
            //Group By
            $group_by = array('ocmd_user_id');
            
            return $this->find("all", array(
                    "conditions" => $conditions,
                    "fields" => $fields,
                    "group" => $group_by,
                    "joins" => $joins,
                    "order" => array('ocmd_id' => 'desc'),
                    "limit" => $limit, "offset" => $offset
                )
            );
    }
    
    /***
     * BOC #115947
     * neeraj.kumar@velsof.com
     * Full export Functionality total Count 
     */
    public function getCount($conditions = array()){
        //Join Array
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'inner',
                    'alias' => 'Users',
                    'conditions' => array('Users.ou_id = OoscChildrenMonitoringTempDetail.ocmd_user_id'),
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'inner',
                    'alias' => 'Districts',
                    'conditions' => array('Districts.od_id = OoscChildrenMonitoringTempDetail.ocmd_district_id'),
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'inner',
                    'alias' => 'Blocks',
                    'conditions' => array('Blocks.ob_id = OoscChildrenMonitoringTempDetail.ocmd_block_id'),
                ),
                array(
                    'table' => 'oosc_children_temp_details',
                    'type' => 'left',
                    'alias' => 'SurveyDetail',
                    'conditions' => array('SurveyDetail.ocd_id = OoscChildrenMonitoringTempDetail.ocmd_survey_id'),
                )
            );
            //Fields
            $fields = array('ocmd_user_id', 'Users.ou_user_first_name',
                'Users.ou_user_last_name', 'Users.ou_user_name', 'Districts.od_district_name', 'Blocks.ob_block_name');
            //Group By
            $group_by = array('ocmd_user_id');
            
            return $this->find("count", array(
                    "conditions" => $conditions,
                    "fields" => $fields,
                    "group" => $group_by,
                    "joins" => $joins,                                        
                )
            );
    }
    
    public function isChildMonitoringExist($user_id, $survey_id) {
        if (isset($user_id) && !empty($user_id) && isset($survey_id) && !empty($survey_id)) {
            return $this->find("first", array(
                    'fields' => array('ocmd_id'),
                    'conditions' => array(
                        'ocmd_user_id	' => (int) $user_id,
                        'ocmd_survey_id' => $survey_id,
                    )
                )
            );
        }
        return false;
    }
}
