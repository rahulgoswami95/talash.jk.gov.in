<?php

class DashboardsController extends AppController {

    // Model uses
    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert','OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscChildByReporterTempDetails', 'OoscDiseCodeToVillage', 'OoscConfigureData');
    
    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    //public $components = array('Security');

	//Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
	public $memcached = '';
	public $memCachedRefreshTime = '';
	
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('updateDashboards', 'getHouseholdDashboards', 'getFamilyDashboards', 'getOoscDashboards', 'getReportedOoscDashboards', 'getChildrenMonitoringDashboards');
		
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
                $this->memcached = new Memcached();
                $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT')); 
                $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
    }
    
    /**
     * Function to get Ajax request to update the Dashboards
     */
    public function updateDashboards() {
		//die; //Die the execution of this function as not required - done by Harsh Agarwal on 09-Sep-2021
        if (isset($this->request->data['type']) && !empty($this->request->data['type'])) {
            $type = !empty($this->request->data['type']) ? $this->request->data['type'] : '';
            $district = !empty($this->request->data['district']) ? $this->request->data['district'] : '';
            $block = !empty($this->request->data['block']) ? $this->request->data['block'] : '';
            $ageGroup = !empty($this->request->data['age_group']) ? $this->request->data['age_group'] : '';
            $agegroup = !empty($this->request->data['agegroup']) ? $this->request->data['agegroup'] : '';
            
            switch ($type) {
                case 'distribution_of_households_by_gender':
                case 'distribution_of_households_by_social_groups':
                case 'distribution_of_households_by_religion':
                case 'distribution_of_households_by_marital_status':
                case 'bpl_nonbpl_families_comparison':
                case 'migrated_nonmigrated_families_comparison':
                case 'distribution_of_households_by_main_occupation':
                    $this->getHouseholdDashboards($type, $district, $block);
                    break;
                case 'oosc_by_gender':
                case 'oosc_by_marital_status':
                case 'oosc_by_social_group':
                case 'oosc_by_disability':
                case 'oosc_by_disability_type':
                case 'oosc_by_religion':
                case 'oosc_by_education_status':
                case 'oosc_by_covid19':
                case 'oosc_by_reasons':
                    $this->getOoscDashboards($type, $district, $block, $agegroup);
                    break;
                case 'reported_oosc_by_gender':
                case 'reported_oosc_by_source_of_information':
                case 'reported_oosc_by_age':
                case 'reported_oosc_by_reporter_type':
                
                    $this->getReportedOoscDashboards($type, $district, $block, $agegroup);
                    break;
                case 'distribution_of_planned_oosc':
                //case 'planned_unplanned_oosc_comparison':
                case 'enrolled_notenrolled_oosc_comparison':
                case 'distribution_of_enrolled_oosc':
                case 'distribution_of_enrolled_oosc_by_class':
                case 'distribution_of_not_enrolled_oosc_by_reasons':
                    $this->getPlanningDashboards($type, $district, $block, $agegroup);
                    break;
                case 'followup_status_of_enrolled_children':                    
                    $this->getChildrenMonitoringDashboards($type, $district, $block, $ageGroup);
                    break;
            }
            
            echo 'success';
            die;
        } else {
            ini_set('max_execution_time', 3600);
            ini_set('memory_limit', '512M');
            
            //BOC: To get the age group from configure
            $age_group_string = Configure::read('AGE_GROUP');
            $age_group_array = explode(',',$age_group_string);
            
            //Lines of Code for Cron Job to update Dashboard Graphs data            
            //Generate Graph data for All
            //Generate Graph data for Summary/Highlights Dashboard
            $this->getHouseholdDashboards();

            //Generate Graph data for OOSC Dashboard
            $this->getOoscDashboards();
            
            //Generate Graph data for Reported OOSC Dashboard
            $this->getReportedOoscDashboards();
            
            //Generate Graph data for planning Dashboard
            $this->getPlanningDashboards();
           
            //Generate Graph data for Monitoring and Follow up Dashboard - added by Harsh Agarwal on 01-Jan-2021
            $this->getChildrenMonitoringDashboards();
			
            //Get All the Districts
            $district_details = $this->OoscDistrict->getAll();            
            if (isset($district_details)) {
                foreach ($district_details as $district) {
                    //Generate Graph data for Summary/Highlights Dashboard
                    $this->getHouseholdDashboards('', $district['OoscDistrict']['od_id']);
                   
                    //Generate Graph data for Monitoring and Follow up Dashboard - added by Harsh Agarwal on 01-Jan-2021
                    $this->getChildrenMonitoringDashboards('', $district['OoscDistrict']['od_id']);

                    //Generate Graph data for OOSC Dashboard
                    $this->getOoscDashboards('', $district['OoscDistrict']['od_id']);
                    
                    //Generate Graph data for Reported OOSC Dashboard
                    $this->getReportedOoscDashboards('', $district['OoscDistrict']['od_id']);
                    
                    //Generate Graph data for planning Dashboard
                    $this->getPlanningDashboards('', $district['OoscDistrict']['od_id']);
                    
                    //Generate Graph data for OOSC Dashboard and planning dashboard for age group in combination of district
                    if(!empty($age_group_array)){
                        foreach($age_group_array as $age_group){
                            $this->getOoscDashboards('', $district['OoscDistrict']['od_id'], '', $age_group);
                            $this->getReportedOoscDashboards('', $district['OoscDistrict']['od_id'], '', $age_group);
                            $this->getPlanningDashboards('', $district['OoscDistrict']['od_id'], '', $age_group);
                        }
                    }
                }
            }
            
            //Get All the Blocks
            $block_details = $this->OoscBlock->getAll();
            if (isset($block_details)) {
                foreach ($block_details as $block) {
                    //Generate Graph data for Summary/Highlights Dashboard
                    $this->getHouseholdDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for Monitoring and Follow up Dashboard - added by Harsh Agarwal on 01-Jan-2021
                    $this->getChildrenMonitoringDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for OOSC Dashboard
                    $this->getOoscDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for Reported OOSC Dashboard
                    $this->getReportedOoscDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for planning Dashboard
                    $this->getPlanningDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for OOSC Dashboard and planning dashboard for age group in combination of block and district
                    if(!empty($age_group_array)){
                        foreach($age_group_array as $age_group){
                            $this->getOoscDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id'], $age_group);
                            $this->getReportedOoscDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id'], $age_group);
                            $this->getPlanningDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id'], $age_group);                            
                        }
                    }
                }
            }
            
            //Generate Graph data for OOSC Dashboard and planning dashboard for age group
            if(!empty($age_group_array)){
                foreach($age_group_array as $age_group){
                    $this->getOoscDashboards('', '', '', $age_group);
                    $this->getReportedOoscDashboards('', '', '', $age_group);
                    $this->getPlanningDashboards('', '', '', $age_group);
                }
            }
        }
        
        die;
    }
    
    /**
     * Function to show Household Dashboard
     */
    public function dashboard() {
		die; //Die the execution of this function as not required - done by Harsh Agarwal on 09-Sep-2021
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Households");
        
        $this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "dashboard")));
        
        //Get All the Districts
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        
        $district = '';
        $block = '';
        $dashboard_search_details['summary'] = array(
            'district' => '',
            'block' => ''
        );
        
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');
        
        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('userAreaDetails', $userAreaDetails);
        
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['summary'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                    'block' => $post_data['block']
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $district = $post_data['district'];
                    $block_details = $this->OoscBlock->getAll($post_data['district']);
                    $this->set('block_details', $block_details);
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $block = $post_data['block'];
                }
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Nothing to do
            }
        }else{
            if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id']
                            );
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id']
                            );
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id']
                            );
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id']
                            );
                    }

                    if (!empty($dashboard_search_details['monitoring']['district'])) {
                            $block_details = $this->OoscBlock->getAll($dashboard_search_details['monitoring']['district']);
                            $this->set('block_details', $block_details);
                    }

                    $district = !empty($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : '';
                    $block = !empty($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : '';
            }
        }
        
        //Get Total Number of Tola Surveyed
        $tola_surveyed = $this->OoscHouseholdTempDetail->totalHabitationSurveyed($district, $block, '', '', '2');
        $this->set('tola_surveyed', $tola_surveyed);
        
        //Get Total Number of Families Surveyed
        $family_surveyed = $this->OoscHouseholdTempDetail->totalFamilySurveyed('all', $district, $block, '2');
        $this->set('family_surveyed', $family_surveyed);
        
        //Get Total Number of BPL Families Surveyed
        $bpl_family_surveyed = $this->OoscHouseholdTempDetail->totalFamilySurveyed('bpl', $district, $block, '2');
        $this->set('bpl_family_surveyed', $bpl_family_surveyed);
        
        //Get Total Number of Migrated Families Surveyed
        $migrated_family_surveyed = $this->OoscHouseholdTempDetail->totalFamilySurveyed('migrated', $district, $block, '2');
        $this->set('migrated_family_surveyed', $migrated_family_surveyed);
        
        //Distribution of Households by Gender
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_gender.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_households_by_gender', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_households_by_gender', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('distribution_of_households_by_gender', $total_children[0][$district.$block]);
        }
        $this->set('distribution_of_households_by_gender_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_gender.txt')));
               
        //Distribution of Households by Social Groups
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_social_groups.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_households_by_social_groups', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_households_by_social_groups', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('distribution_of_households_by_social_groups', $total_children[0][$district.$block]);
        }
        $this->set('distribution_of_households_by_social_groups_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_social_groups.txt')));
        
        //Distribution of Households by Religion
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_religion.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_households_by_religion', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_households_by_religion', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('distribution_of_households_by_religion', $total_children[0][$district.$block]);
        }
        $this->set('distribution_of_households_by_religion_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_religion.txt')));

        //Distribution of Households by Marital Status
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_marital_status.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_households_by_marital_status', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_households_by_marital_status', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('distribution_of_households_by_marital_status', $total_children[0][$district.$block]);
        }
        $this->set('distribution_of_households_by_marital_status_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_marital_status.txt')));
        
        //BPL/Non-BPL Families Comparison
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'bpl_nonbpl_families_comparison.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('bpl_nonbpl_families_comparison', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('bpl_nonbpl_families_comparison', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('bpl_nonbpl_families_comparison', $total_children[0][$district.$block]);
        }
        $this->set('bpl_nonbpl_families_comparison_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'bpl_nonbpl_families_comparison.txt')));
        
        //Migrated/Non-Migrated Families Comparison
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'migrated_nonmigrated_families_comparison.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('migrated_nonmigrated_families_comparison', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('migrated_nonmigrated_families_comparison', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('migrated_nonmigrated_families_comparison', $total_children[0][$district.$block]);
        }
        $this->set('migrated_nonmigrated_families_comparison_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'migrated_nonmigrated_families_comparison.txt')));
        
        //Distribution of Households by Main Occupation
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_main_occupation.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_households_by_main_occupation', '');
        if ($district == '' && $block == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_households_by_main_occupation', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block])) {
            $this->set('distribution_of_households_by_main_occupation', $total_children[0][$district.$block]);
        }
        $this->set('distribution_of_households_by_main_occupation_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_main_occupation.txt')));
        
        $this->set('dashboard_search_details', $dashboard_search_details);
        
    }
    
    /**
     * Function to show Out-of-School Children Details on Dashboard
     */
    public function ooscDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "ooscDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Out-of-School Children");
        
        $this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "ooscDashboard")));
        
        //get and set the age group
        $agegroup_string = Configure::read('AGE_GROUP');
        $agegroup_details = explode(',',$agegroup_string);
        $this->set('agegroup_details', $agegroup_details);
        
        //Get All the Districts
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        
        $district = '';
        $block = '';
        $agegroup = '';
        $dashboard_search_details['summary'] = array(
            'district' => '',
            'block' => '',
            'agegroup'=> ''
        );
        
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('userAreaDetails', $userAreaDetails);
        
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['summary'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                    'block' => $post_data['block'],
                    'agegroup' => $post_data['agegroup']
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $district = $post_data['district'];
                    $block_details = $this->OoscBlock->getAll($post_data['district']);
                    $this->set('block_details', $block_details);
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $block = $post_data['block'];
                }
                
                //Conditions for AgeGroup
                if (isset($post_data['agegroup']) && $post_data['agegroup']) {
                    $agegroup = $post_data['agegroup'];
                }
                
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Nothing to do
            }
        }else{
            if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }

                    if (!empty($dashboard_search_details['monitoring']['district'])) {
                            $block_details = $this->OoscBlock->getAll($dashboard_search_details['monitoring']['district']);
                            $this->set('block_details', $block_details);
                    }

                    $district = !empty($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : '';
                    $block = !empty($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : '';
            }
        }
        
        //Get Total Number of Children Surveyed
        
        //MemCached Implementation 
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
                $memCachedKey = 'oosc_dashboard_' . md5(serialize('all'.$district.$block.$agegroup.'2')); 
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $all_surveyed = $this->memcached->get($memCachedKey);
        } else {
                $all_surveyed = $this->OoscChildrenTempDetail->totalChildrenSurveyed('all', $district, $block, $agegroup, '2');
                if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $all_surveyed, $this->memCachedRefreshTime);
                }
        }
        $this->set('all_surveyed', $all_surveyed);
        
        //Get Total Number of OOSC Children Surveyed
        //MemCached Implementation 
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
                $memCachedKey = 'oosc_dashboard_' . md5(serialize('oosc'.$district.$block.$agegroup.'2')); 
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $oosc_surveyed = $this->memcached->get($memCachedKey);
        } else {
                $oosc_surveyed = $this->OoscChildrenTempDetail->totalChildrenSurveyed('oosc', $district, $block, $agegroup, '2');
                if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $oosc_surveyed, $this->memCachedRefreshTime);
                }
        }
        $this->set('oosc_surveyed', $oosc_surveyed);
        
        //Get Total Number of OOSC Never Enrolled Children Surveyed
        //MemCached Implementation 
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
                $memCachedKey = 'oosc_dashboard_' . md5(serialize('never_enrolled'.$district.$block.$agegroup.'2')); 
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $never_enrolled_surveyed = $this->memcached->get($memCachedKey);
        } else {
                $never_enrolled_surveyed = $this->OoscChildrenTempDetail->totalChildrenSurveyed('never_enrolled', $district, $block, $agegroup, '2');
                if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $never_enrolled_surveyed, $this->memCachedRefreshTime);
                }
        }
        $this->set('never_enrolled_surveyed', $never_enrolled_surveyed);
        
        //Get Total Number of OOSC Dropped Out Children Surveyed
        
        //MemCached Implementation 
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
                $memCachedKey = 'oosc_dashboard_' . md5(serialize('dropped_out'.$district.$block.$agegroup.'2')); 
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $dropped_out_surveyed = $this->memcached->get($memCachedKey);
        } else {
                $dropped_out_surveyed = $this->OoscChildrenTempDetail->totalChildrenSurveyed('dropped_out', $district, $block, $agegroup, '2');
                if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $dropped_out_surveyed, $this->memCachedRefreshTime);
                }
        }
        $this->set('dropped_out_surveyed', $dropped_out_surveyed);
        
        //Get the OOSC Details for table in the page
        //$survey_oosc_details = $this->OoscHouseholdTempDetail->getOoscDetailsByCount($district, $block);
        //$this->set('survey_oosc_details', $survey_oosc_details);
        
        //oosc_by_gender
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_gender.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_gender', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_gender', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_gender', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_gender_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_gender.txt')));
        
        //oosc_by_marital_status
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_marital_status.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_marital_status', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_marital_status', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_marital_status', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_marital_status_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_marital_status.txt')));
        
        //oosc_by_social_group
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_social_group.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_social_group', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_social_group', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_social_group', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_social_group_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_social_group.txt')));
        
        //oosc_by_disability
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_disability', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_disability', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_disability', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_disability_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability.txt')));
        
        //oosc_by_disability_type
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability_type.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_disability_type', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_disability_type', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_disability_type', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_disability_type_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability_type.txt')));
        
        //oosc_by_religion
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_religion.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_religion', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_religion', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_religion', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_religion_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_religion.txt')));
        
        //oosc_by_education_status
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_education_status.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_education_status', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_education_status', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_education_status', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_education_status_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_education_status.txt')));
        
        //oosc_by_covid19
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_covid19.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('oosc_by_covid19', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('oosc_by_covid19', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('oosc_by_covid19', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('oosc_by_covid19_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_covid19.txt')));
        
        //BOC: oosc_by_reasons
//        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_reasons.txt', 'r');
//        $total_children = json_decode(fread($file, 1000000), true);        
//        $this->set('oosc_by_reasons', '');
//        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
//            $this->set('oosc_by_reasons', $total_children[0]['all']);
//        } else if (isset($total_children[0][$district.$block.$agegroup])) {
//            $this->set('oosc_by_reasons', $total_children[0][$district.$block.$agegroup]);
//        }
        //To show max 10
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_reasons.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);
        $this->set('oosc_by_reasons', '');
        $oosc_by_reasons_tmp = array();
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $oosc_by_reasons_tmp = $total_children[0]['all'];
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $oosc_by_reasons_tmp = $total_children[0][$district.$block.$agegroup];
        }
        unset($oosc_by_reasons_tmp[0]);
        unset($oosc_by_reasons_tmp['']);
        arsort($oosc_by_reasons_tmp);
        
        $language_id = 1;
        $cc_reasons = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
        $reasons_array = array();
        foreach($cc_reasons as $cc_reason){
            $reason_name_array = explode("-", trim($cc_reason['OoscDropdownContent']['odrc_value']));
            unset($reason_name_array[0]);
            $reason_name = implode('', $reason_name_array);
            $reason_name_new_array = explode(" ", $reason_name);
            
            if(isset($reason_name_new_array[5])){
                $reason_name_new_array[5] = '\n'.$reason_name_new_array[5];
            }
            if(isset($reason_name_new_array[10])){
                $reason_name_new_array[10] = '\n'.$reason_name_new_array[10];
            }
            
            $reason_name_new = implode(' ', $reason_name_new_array);
            $reasons_array[$cc_reason['OoscDropdownContent']['odrc_id']] = str_replace("'", "", $reason_name_new);
        }
        $oosc_by_reasons = array();
        $oosc_by_reasons_name = array();
        $reason_counter = 0;
        foreach($oosc_by_reasons_tmp as $reason_key => $reason_value){
            if($reason_key != 57){
                $oosc_by_reasons[] = $reason_value;
                $oosc_by_reasons_name[] = $reasons_array[$reason_key];
                $reason_counter = $reason_counter + 1;
                if($reason_counter == 10){
                    break;
                }
            }
        }
        
        $this->set('oosc_by_reasons', $oosc_by_reasons);
        $this->set('oosc_by_reasons_name', $oosc_by_reasons_name);
        //EOC: oosc_by_reasons
        
        $this->set('oosc_by_reasons_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_reasons.txt')));
        
        $this->set('dashboard_search_details', $dashboard_search_details);
    }
    
    /*
     * Function to show Reported Out of School Children Details on Dashboard
     */
    public function reportedOoscDashboard(){
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "reportedOoscDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Reported Out-of-School Children");
        
        $this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "reportedOoscDashboard")));
        
        //get and set the age group
        $agegroup_string = Configure::read('AGE_GROUP');
        $agegroup_details = explode(',',$agegroup_string);
        $this->set('agegroup_details', $agegroup_details);
        
        //Get All the Districts
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        
        $district = '';
        $block = '';
        $agegroup = '';
        $dashboard_search_details['summary'] = array(
            'district' => '',
            'block' => '',
            'agegroup'=> ''
        );
        $conditions_for_stats_cards = array();
        
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('userAreaDetails', $userAreaDetails);
        
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['summary'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                    'block' => $post_data['block'],
                    'agegroup' => $post_data['agegroup']
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $district = $post_data['district'];
                    $block_details = $this->OoscBlock->getAll($post_data['district']);
                    $this->set('block_details', $block_details);
                    $conditions_for_stats_cards['ocbrtd_district_id'] = $post_data['district'];
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $block = $post_data['block'];
                    $conditions_for_stats_cards['ocbrtd_block_id'] = $post_data['block'];
                }
                
                //Conditions for AgeGroup
                if (isset($post_data['agegroup']) && $post_data['agegroup']) {
                    $agegroup = $post_data['agegroup'];
                    //added the query to filter the stat data age-group wise too. By Saurav Choudhary on 24-Jan-2021. 
                    if($post_data['agegroup'] == '0') {
                        //apply no age-group filter
                    } else {
                        $temp_age = explode("-", $post_data['agegroup']);
                        $age_from = $temp_age[0];
                        $age_to = $temp_age[1];
                        $conditions_for_stats_cards['ocbrtd_child_age >='] = $age_from;
                        $conditions_for_stats_cards['ocbrtd_child_age <='] = $age_to;
                }
                }
                
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Nothing to do
            }
        }else{
            if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }

                    if (!empty($dashboard_search_details['monitoring']['district'])) {
                            $block_details = $this->OoscBlock->getAll($dashboard_search_details['monitoring']['district']);
                            $this->set('block_details', $block_details);
                    }

                    $district = !empty($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : '';
                    $block = !empty($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : '';
            }
        }
        
        //query to fetch child population, enrolled, never-enrolled, dropped-out and oosc counts
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
                $memCachedKey = 'reported_oosc_dashboard_' . md5(serialize($conditions_for_stats_cards)); 
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $stat_query = $this->memcached->get($memCachedKey);
        } else {
                $stat_query = $this->OoscChildByReporterTempDetails->getAll($conditions_for_stats_cards);
                if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $stat_query, $this->memCachedRefreshTime);
                }
        }
        if ($stat_query) {
            $this->set('stat_results', $stat_query);
        } else {
            $this->set('stat_results', array());
        }
         
        //reported oosc_by_gender
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_gender.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('reported_oosc_by_gender', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('reported_oosc_by_gender', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('reported_oosc_by_gender', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('reported_oosc_by_gender_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_gender.txt')));
        
        //oosc_by_marital_status
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_source_of_information.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('reported_oosc_by_source_of_information', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('reported_oosc_by_source_of_information', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('reported_oosc_by_source_of_information', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('reported_oosc_by_source_of_information_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_source_of_information.txt')));
        
        //oosc_by_social_group
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_age.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('reported_oosc_by_age', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('reported_oosc_by_age', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('reported_oosc_by_age', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('reported_oosc_by_age_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_age.txt')));
        
        //oosc_by_disability
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_reporter_type.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('reported_oosc_by_reporter_type', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('reported_oosc_by_reporter_type', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('reported_oosc_by_reporter_type', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('reported_oosc_by_reporter_type_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_reporter_type.txt')));
        
        $this->set('dashboard_search_details', $dashboard_search_details);
    }
    
    /**
     * Function to show Planning Dashboard
     */
    public function planningDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "planningDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Planning and Enrolment");
        
        $this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "planningDashboard")));
        
        //get and set the age group
        $agegroup_string = Configure::read('AGE_GROUP');
        $agegroup_details = explode(',',$agegroup_string);
        $this->set('agegroup_details', $agegroup_details);
        
        //Get All the Districts
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        
        $district = '';
        $block = '';
        $agegroup = '';
        $dashboard_search_details['summary'] = array(
            'district' => '',
            'block' => '',
            'agegroup'=> ''
        );
        
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('userAreaDetails', $userAreaDetails);
        
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['summary'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                    'block' => $post_data['block'],
                    'agegroup' => $post_data['agegroup']
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $district = $post_data['district'];
                    $block_details = $this->OoscBlock->getAll($post_data['district']);
                    $this->set('block_details', $block_details);
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $block = $post_data['block'];
                }
                
                //Conditions for AgeGroup
                if (isset($post_data['agegroup']) && $post_data['agegroup']) {
                    $agegroup = $post_data['agegroup'];
                }
                
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Nothing to do
            }
        }else{
            if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                            $dashboard_search_details['monitoring'] = array(
                                    'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                    'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                    'agegroup' => ''
                            );
                    }

                    if (!empty($dashboard_search_details['monitoring']['district'])) {
                            $block_details = $this->OoscBlock->getAll($dashboard_search_details['monitoring']['district']);
                            $this->set('block_details', $block_details);
                    }

                    $district = !empty($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : '';
                    $block = !empty($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : '';
            }
        }
        
        //Distribution of Planned OOSC
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_planned_oosc.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_planned_oosc', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_planned_oosc', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('distribution_of_planned_oosc', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('distribution_of_planned_oosc_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_planned_oosc.txt')));
        
        //Planned/Unplanned OOSC Comparison
        //$file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'planned_unplanned_oosc_comparison.txt', 'r');
        //$total_children = json_decode(fread($file, 1000000), true);        
        //$this->set('planned_unplanned_oosc_comparison', '');
        //if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
        //    $this->set('planned_unplanned_oosc_comparison', $total_children[0]['all']);
        //} else if (isset($total_children[0][$district.$block.$agegroup])) {
        //    $this->set('planned_unplanned_oosc_comparison', $total_children[0][$district.$block.$agegroup]);
        //}
        //$this->set('planned_unplanned_oosc_comparison_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'planned_unplanned_oosc_comparison.txt')));
        
        //Enrolled/Not Enrolled OOSC Comparison
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'enrolled_notenrolled_oosc_comparison.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('enrolled_notenrolled_oosc_comparison', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('enrolled_notenrolled_oosc_comparison', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('enrolled_notenrolled_oosc_comparison', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('enrolled_notenrolled_oosc_comparison_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'enrolled_notenrolled_oosc_comparison.txt')));
        
        //Distribution of Enrolled OOSC
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_enrolled_oosc', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_enrolled_oosc', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('distribution_of_enrolled_oosc', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('distribution_of_enrolled_oosc_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc.txt')));
        
        //Distribution of Enrolled OOSC by Class
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc_by_class.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_enrolled_oosc_by_class', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_enrolled_oosc_by_class', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('distribution_of_enrolled_oosc_by_class', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('distribution_of_enrolled_oosc_by_class_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc_by_class.txt')));
        
        //Distribution of Not Enrolled OOSC by Reasons
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_not_enrolled_oosc_by_reasons.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('distribution_of_not_enrolled_oosc_by_reasons', '');
        if ($district == '' && $block == '' && $agegroup == '' && isset($total_children[0]['all'])) {
            $this->set('distribution_of_not_enrolled_oosc_by_reasons', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$agegroup])) {
            $this->set('distribution_of_not_enrolled_oosc_by_reasons', $total_children[0][$district.$block.$agegroup]);
        }
        $this->set('distribution_of_not_enrolled_oosc_by_reasons_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_not_enrolled_oosc_by_reasons.txt')));
        
        $this->set('dashboard_search_details', $dashboard_search_details);
        
    }
    
    /**
     * Function to show Monitoring Dashboard
     */
    public function monitoringDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "monitoringDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Monitoring and Follow Up");
		
        $this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "monitoringDashboard")));
        
        //Get All the Districts
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
		
        //Get All Age Group
        $age_group_string = Configure::read('AGE_GROUP');
        $age_group_details = explode(',', $age_group_string);
        $this->set('age_group_details', $age_group_details);
        
        $district = '';
        $block = '';
        $ageGroup = '';
        $dashboard_search_details['monitoring'] = array(
            'district' => '',
            'block' => '',
            'age_group' => ''
        );
	
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('userAreaDetails', $userAreaDetails);
        
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
			
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['monitoring'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                    'block' => isset($post_data['block']) ? $post_data['block'] : 0,
					'age_group' => isset($post_data['age_group']) ? $post_data['age_group'] : ''
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $district = $post_data['district'];
                    $block_details = $this->OoscBlock->getAll($post_data['district']);
                    $this->set('block_details', $block_details);
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $block = $post_data['block'];
                }
				
				//Conditions for Age Group
                if (isset($post_data['age_group']) && $post_data['age_group']) {
                    $ageGroup = $post_data['age_group'];
                }
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Nothing to do
            }
        } else {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                        //Adding filter of the district of surveyor and planning officer.
                        if(in_array($user_type_id, array('7', '8'))) {
                                $dashboard_search_details['monitoring'] = array(
                                        'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                        'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                        'age_group' => ''
                                );
                        }
                        //Monitor and Cluster Officer filters
                        else if(in_array($user_type_id, array('5', '6'))) {
                                $dashboard_search_details['monitoring'] = array(
                                        'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                        'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                        'age_group' => ''
                                );
                        }
                        //Block Officer filters
                        else if($user_type_id == '4') {
                                $dashboard_search_details['monitoring'] = array(
                                        'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                        'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                        'age_group' => ''
                                );
                        }
                        //District Officer filters
                        else if($user_type_id == '3') {
                                $dashboard_search_details['monitoring'] = array(
                                        'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
                                        'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
                                        'age_group' => ''
                                );
                        }

                        if (!empty($dashboard_search_details['monitoring']['district'])) {
                                $block_details = $this->OoscBlock->getAll($dashboard_search_details['monitoring']['district']);
                                $this->set('block_details', $block_details);
                        }

                        $district = !empty($dashboard_search_details['monitoring']['district']) ? $dashboard_search_details['monitoring']['district'] : '';
                        $block = !empty($dashboard_search_details['monitoring']['block']) ? $dashboard_search_details['monitoring']['block'] : '';
                }
        }
		
        //Distribution of Households by Main Occupation
        $file = fopen(Configure::read('DASHBOARD_FILE_PATH') . 'followup_status_of_enrolled_children.txt', 'r');
        $total_children = json_decode(fread($file, 1000000), true);        
        $this->set('followup_status_of_enrolled_children', '');
        if ($district == '' && $block == '' && $ageGroup == '' && isset($total_children[0]['all'])) {
            $this->set('followup_status_of_enrolled_children', $total_children[0]['all']);
        } else if (isset($total_children[0][$district.$block.$ageGroup])) {
            $this->set('followup_status_of_enrolled_children', $total_children[0][$district.$block.$ageGroup]);
        }
        $this->set('followup_status_of_enrolled_children_last_updated', date("d-M-Y h:i A", filemtime(Configure::read('DASHBOARD_FILE_PATH') . 'followup_status_of_enrolled_children.txt')));
        
        $this->set('dashboard_search_details', $dashboard_search_details);
        
    }
	
    /**
     * Function to show Villages Dashboard
     */
    public function villagesDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "villagesDashboard"))),
        );
		//Adding export button to the button array
		$buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "dashboards", "action" => "villagesDashboard"))),
           
        );
		
		$this->set('params', 'villagesDashboard');
		$this->set('controller', 'dashboards');
        $this->set('buttons', $buttons);
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Revenue Villages");
		
		$district_details = $this->OoscDistrict->getAll();
		$this->set('district_details', $district_details);
		//get current survey year from configurations table. By Saurav Choudhary on 24-Jan-2022. Task #127324
                $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                if($survey_year_detail != ''){
                    $current_survey_year = $survey_year_detail;
                }else{
                    $current_survey_year = Configure::read('SURVEY_YEAR');
                }
                $survey_year_filter = $current_survey_year;	
		$search = false;
		$dashboard_search_details = array();
		$dashboard_search_details['OoscVillage'] = array(
			'district' => '',
			'block' => '',
			//'cluster' => '',
			//'panchayat' => ''
                        //added new default filter of survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
                        'survey_year' => $current_survey_year,
                        'date_range' => ''
		);
		$area_based_access_condition = array();
		$user_id = $this->Auth->user('ou_id');
		$user_type_id = $this->Auth->user('ou_user_type_id');
		
		//BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
		$userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
		//EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
		$user_mapped_village_array = array();//To get all the villages mapped to school of surveyor user.
		//Showing survey details only related to the surveyor.
		if($user_type_id == 8) {
			//Fetching all mapped villages for the surveyor so that it can use in the village filters.
			$all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
			if(count($all_mapped_villages) > 0) {
				foreach ($all_mapped_villages as $all_mapped_village) {
					$user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
				}
			}
		}
		//Showing all the survey details of villages mapped to the school of Planning officer. As Planning Officer will be mapped to the school and school can be mapped to many village.
		else if($user_type_id == 7) {
			$all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
			if(count($all_mapped_villages) > 0) {
				foreach ($all_mapped_villages as $all_mapped_village) {
					$user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
				}
			}
			$area_based_access_condition[]['ov_id'] = $user_mapped_village_array;
		}
		//Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
		else if($user_type_id == 5 || $user_type_id == 6) {
			if(isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
				$area_based_access_condition[]['ov_cluster_id'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
			}
		}
		//Showing all the survey details of the block for the Block officer.
		else if($user_type_id == 4) {
			if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
				$area_based_access_condition[]['ov_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
			}
		}
		//Showing all the survey details of the district for the District officer.
		else if($user_type_id == 3) {
			if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
				$area_based_access_condition[]['ov_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
			}
		}
		
		$this->set('user_id', $user_id);
		$this->set('user_type_id', $user_type_id);
		$this->set('user_mapped_village_array', $user_mapped_village_array);
		$this->set('userAreaDetails', $userAreaDetails);
        
		//BOC: Setting filter according to the user's area.
		if (!$this->Session->check('dashboard_villages_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
			if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
				//Adding filter of the district of surveyor and planning officer.
				if(in_array($user_type_id, array('7', '8'))) {
					$this->request->data['filter'] = 1;
					$this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
					$this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                                        //commented the cluster and panchayat condition as being no longer associated with the village they were creating incorrect sql. By Saurav Choudhary on 25-Dec-2021.
					//$this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
					//$this->request->data['panchayat'] = $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'];
                                        $this->request->data['survey_year'] = $survey_year_filter;
                                        $this->request->data['date_range'] = '';
				}
				//Monitor and Cluster Officer filters
				else if(in_array($user_type_id, array('5', '6'))) {
					$this->request->data['filter'] = 1;
					$this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
					$this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                                        //commented the cluster and panchayat condition as being no longer associated with the village they were creating incorrect sql. By Saurav Choudhary on 25-Dec-2021.
					//$this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
					//$this->request->data['panchayat'] = '';
                                        $this->request->data['survey_year'] = $survey_year_filter;
                                        $this->request->data['date_range'] = '';
				}
				//Block Officer filters
				else if($user_type_id == '4') {
					$this->request->data['filter'] = 1;
					$this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
					$this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                                        //commented the cluster and panchayat condition as being no longer associated with the village they were creating incorrect sql. By Saurav Choudhary on 25-Dec-2021.
					//$this->request->data['cluster'] = '';
					//$this->request->data['panchayat'] = '';
                                        $this->request->data['survey_year'] = $survey_year_filter;
                                        $this->request->data['date_range'] = '';
				}
				//District Officer filters
				else if($user_type_id == '3') {
					$this->request->data['filter'] = 1;
					$this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
					$this->request->data['block'] = '';
                                        //commented the cluster and panchayat condition as being no longer associated with the village they were creating incorrect sql. By Saurav Choudhary on 25-Dec-2021.
					//$this->request->data['cluster'] = '';
					//$this->request->data['panchayat'] = '';
                                        $this->request->data['survey_year'] = $survey_year_filter;
                                        $this->request->data['date_range'] = '';
				}
			}
		}
		//EOC: Setting filter according to the user's area.
		
		$conditions = array();
		if (isset($this->request->data) && !empty($this->request->data)) {
			$post_data = $this->request->data;
			if (isset($post_data['filter']) && $post_data['filter'] == '1') {
				$dashboard_search_details['OoscVillage'] = array(
					'district' => isset($post_data['district']) ? $post_data['district'] : '',
					'block' => isset($post_data['block']) ? $post_data['block'] : '',
                                    //commented the cluster and panchayat condition as being no longer associated with the village they were creating incorrect sql. By Saurav Choudhary on 25-Dec-2021.
					//'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
					//'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                                        'survey_year' => isset($post_data['survey_year']) ? $post_data['survey_year']: $current_survey_year,
                                        'date_range' => isset($post_data['date_range']) ? $post_data['date_range']: '',
				);
				
				//Conditions for District
				if (isset($post_data['district']) && $post_data['district']) {
					$search = true;
					$conditions['ov_district_id'] = $post_data['district'];
				}
				
				//Conditions for Block
				if (isset($post_data['block']) && $post_data['block']) {
					$search = true;
					$conditions['ov_block_id'] = $post_data['block'];
				}
				
				//Conditions for Cluster
//				if (isset($post_data['cluster']) && $post_data['cluster']) {
//					$search = true;
//					$conditions['ov_cluster_id'] = $post_data['cluster'];
//				}
				
				//Conditions for Panchayat
//				if (isset($post_data['panchayat']) && $post_data['panchayat']) {
//					$search = true;
//					$conditions['ov_panchayat_id'] = $post_data['panchayat'];
//				}
                                //add village id explicitly here to show only the mapped village with the surveyor or planning officer. By Saurav Choudhary on 29-Dec-2021. Bug #126537
                                if(in_array($user_type_id, array('7', '8'))) {
                                        $village_details = $this->OoscDiseCodeToVillage->getVillagesByDiseCodeId($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id']);
                                        if(!empty($village_details) && is_array($village_details)){
                                            foreach($village_details as $village_detail){
                                                $village_ids[] =  $village_detail['OoscDiseCodeToVillage']['odctv_village_id'];
                                            }
                                            $post_data['village'] = $village_ids;
                                        }
                                }
				//added an extra condition for villages which will be used for surveyor or planning officer to show only the village(s) which are tagged with their mapped dise code. By Saurav Choudhary on 29-Dec-2021. Bug #126537
                                //Conditions for village
				if (isset($post_data['village']) && $post_data['village']) {
					$search = true;
					$conditions['ov_id'] = $post_data['village'];
				}
                                //added the code for survey year filter. By Saurav Choudhary on 21-Jan-2022. Task #127326
                                if (isset($post_data['survey_year']) && $post_data['survey_year']) {
					$search = true;
					$survey_year_filter = $post_data['survey_year'];
				}
                                //added the code for date range filter. By Saurav Choudhary on 21-Jan-2022. Task #127326
                                if (isset($post_data['date_range']) && $post_data['date_range']) {
					$search = true;
					$date_range = explode(" to ", $post_data['date_range']);
                                        $range_start_date = date('Y-m-d H:i:s', strtotime($date_range[0]));
                                        $range_end_date = date('Y-m-d H:i:s', strtotime($date_range[1]));
				}
				//Destroy session in case of new search
				if ($this->Session->check('dashboard_villages_list_search_details')) {
					$this->Session->delete('dashboard_villages_list_search_details');
				}
				if ($this->Session->check('dashboard_villages_list_search_details_conditions')) {
					$this->Session->delete('dashboard_villages_list_search_details_conditions');
				}
			} else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
				//Destroy session in case of new search
				if ($this->Session->check('dashboard_villages_list_search_details')) {
					$this->Session->delete('dashboard_villages_list_search_details');
				}
				if ($this->Session->check('dashboard_villages_list_search_details_conditions')) {
					$this->Session->delete('dashboard_villages_list_search_details_conditions');
				}
			}
		}
		
		// If search is true then set session variable
		if ($search) {
			$this->Session->write('dashboard_villages_list_search_details', $dashboard_search_details);
			$conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
			$this->Session->write('dashboard_villages_list_search_details_conditions', $conditions);
		}
		
		if ($this->Session->check('dashboard_villages_list_search_details_conditions')) {
			$this->paginate['conditions'] = $this->Session->read('dashboard_villages_list_search_details_conditions');
		}
		// Paginate in descending order
		$this->paginate['order'] = array('ov_village_name' => 'asc');
		$this->Paginator->settings = $this->paginate;
                
                $memCachedStatus = Configure::read("MEMCACHED_STATUS");
                
		$query = $this->paginate('OoscVillage');
		
		if ($this->Session->check('dashboard_villages_list_search_details')) {
			$this->set('dashboard_search_details', $this->Session->read('dashboard_villages_list_search_details'));
			//Block
			$block_details = $this->OoscBlock->getAll($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['district']);
			$this->set('block_details', $block_details);
			
                        //commented the cluster and panchayat details as no longer in use in villages dashboard. By Saurav Choudhary on 29-Dec-2021. Bug #126537
			//Cluster
                        /*
			if (isset($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['block']) && !empty($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['block'])) {                    
				//Clusters
				$cluster_details = $this->OoscCluster->getClusterByBlockDropDown($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['block']);
				$this->set('cluster_details', $cluster_details);
			}
			
			//Panchayat
			if (isset($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['cluster']) && !empty($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['cluster'])) {
				//Panchayat
				$panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('dashboard_villages_list_search_details')['OoscVillage']['cluster']);
				$this->set('panchayat_details', $panchayat_details);
			}
                         * 
                         */
			
			$this->set('filterOptions', base64_encode(json_encode($this->Session->read('dashboard_villages_list_search_details_conditions'))));
		} else {
			$this->set('filterOptions', base64_encode(json_encode($conditions)));
			$this->set('dashboard_search_details', $dashboard_search_details);
		}
                //passing the minimum survey year from the least available survey year instead of hardcoded value. By Saurav Choudhary on 24-Jan-2022. Task #127324
//                $minimum_survey_year_query = $this->OoscHouseholdTempDetail->getMinimunSurveyYear();
//                if (isset($minimum_survey_year_query[0]['OoscHouseholdTempDetail']['ohd_survey_year']) && !empty($minimum_survey_year_query[0]['OoscHouseholdTempDetail']['ohd_survey_year'])) {
//                    $minimum_survey_year = $minimum_survey_year_query[0]['OoscHouseholdTempDetail']['ohd_survey_year'];
//                } else {
//                    $minimum_survey_year = 2020;
//                }
                //passing the minimum survey year from the configuration. By Saurav Choudhary on 27-Jan-2022. Task #127324
                $minimum_survey_year = Configure::read('INITIAL_SURVEY_YEAR');
                $this->set('minimum_survey_year', $minimum_survey_year);
		
		if ($query) {
                    //added condition to check whether the date_range filter is applicable or not. By Saurav Choudhary on 24-Jan-2022. Task #127325
                    if(isset($range_start_date) && !empty($range_start_date) && isset($range_end_date) && !empty($range_end_date)) {
                        //Run loop to get Habitations and Children statistics for each village - added by Harsh Agarwal on 31-Dec-2020
			foreach ($query as $key => $value) {
                            
				//Get Habitations Count
				/*$villageCondition = array('oh_village_id' => $value['OoscVillage']['ov_id']);
				$habitationsCount = $this->OoscHabitation->getCount($villageCondition);
				if (isset($habitationsCount)) {
					$query[$key]['total_tola_count'] = $habitationsCount;
				}
				
				//Get Habitations Surveyed
				if($user_type_id == 8) { //Surveyor condition
					$habitationsSurveyed = $this->OoscHouseholdTempDetail->totalHabitationSurveyed('', '', $value['OoscVillage']['ov_id'], $user_id);
				} else {
					$habitationsSurveyed = $this->OoscHouseholdTempDetail->totalHabitationSurveyed('', '', $value['OoscVillage']['ov_id']);
				}
				if (isset($habitationsSurveyed)) {
					$query[$key]['total_tola_surveyed'] = $habitationsSurveyed;
				}
				
				$habtationsSurveyPending = 0;
				if (!empty($query[$key]['total_tola_surveyed']) && !empty($query[$key]['total_tola_count']) && $query[$key]['total_tola_count'] >= $query[$key]['total_tola_surveyed']) {
					$habtationsSurveyPending = $query[$key]['total_tola_count'] - $query[$key]['total_tola_surveyed'];
				}
				$query[$key]['total_tola_survey_pending'] = $habtationsSurveyPending;*/
				
				//Get Children Stats
				//Children Identified
                                //added the query column ohd_survey_year in $childrenIdentifiedConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenIdentifiedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenIdentifiedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date);
				}
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenIdentifiedConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenIdentified = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenIdentified = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenIdentifiedConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenIdentified, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_identified'] = $childrenIdentified;
				
				//Children Planned
                                //added the query column ohd_survey_year in $childrenPlannedConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenPlannedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_planning_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenPlannedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_planning_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date);
				}
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenPlannedConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenPlanned = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenPlanned = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenPlannedConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenPlanned, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_planned'] = $childrenPlanned;
				
				//Children Enrolled
                                //added the query column ohd_survey_year in $childrenEnrolledConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenEnrolledConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_enrolment_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenEnrolledConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_enrolment_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date);
				}
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenEnrolledConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenEnrolled = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenEnrolled = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenEnrolledConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenEnrolled, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_enrolled'] = $childrenEnrolled;
				
				//Children Monitored
                                //added the query column ohd_survey_year in $childrenMonitoredConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenMonitoredConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_last_followup_status >' => 0, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenMonitoredConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_last_followup_status >' => 0, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_survey_date >=' => $range_start_date, 'OoscHouseholdTempDetail.ohd_survey_date <=' => $range_end_date);
				}
				
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenMonitoredConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenMonitored = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenMonitored = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenMonitoredConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenMonitored, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_monitored'] = $childrenMonitored;
			}
			$this->set('results', $query);
                    } else {
			//Run loop to get Habitations and Children statistics for each village - added by Harsh Agarwal on 31-Dec-2020
			foreach ($query as $key => $value) {
                            
				//Get Habitations Count
				/*$villageCondition = array('oh_village_id' => $value['OoscVillage']['ov_id']);
				$habitationsCount = $this->OoscHabitation->getCount($villageCondition);
				if (isset($habitationsCount)) {
					$query[$key]['total_tola_count'] = $habitationsCount;
				}
				
				//Get Habitations Surveyed
				if($user_type_id == 8) { //Surveyor condition
					$habitationsSurveyed = $this->OoscHouseholdTempDetail->totalHabitationSurveyed('', '', $value['OoscVillage']['ov_id'], $user_id);
				} else {
					$habitationsSurveyed = $this->OoscHouseholdTempDetail->totalHabitationSurveyed('', '', $value['OoscVillage']['ov_id']);
				}
				if (isset($habitationsSurveyed)) {
					$query[$key]['total_tola_surveyed'] = $habitationsSurveyed;
				}
				
				$habtationsSurveyPending = 0;
				if (!empty($query[$key]['total_tola_surveyed']) && !empty($query[$key]['total_tola_count']) && $query[$key]['total_tola_count'] >= $query[$key]['total_tola_surveyed']) {
					$habtationsSurveyPending = $query[$key]['total_tola_count'] - $query[$key]['total_tola_surveyed'];
				}
				$query[$key]['total_tola_survey_pending'] = $habtationsSurveyPending;*/
				
				//Get Children Stats
				//Children Identified
                                //added the query column ohd_survey_year in $childrenMonitoredConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenIdentifiedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenIdentifiedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter);
				}
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenIdentifiedConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenIdentified = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenIdentified = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenIdentifiedConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenIdentified, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_identified'] = $childrenIdentified;
				
				//Children Planned
                                //added the query column ohd_survey_year in $childrenMonitoredConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenPlannedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_planning_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenPlannedConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_planning_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter);
				}
				
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenPlannedConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenPlanned = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenPlanned = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenPlannedConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenPlanned, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_planned'] = $childrenPlanned;
				
				//Children Enrolled
                                //added the query column ohd_survey_year in $childrenMonitoredConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenEnrolledConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_enrolment_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenEnrolledConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_enrolment_status' => 1, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter);
				}
				
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenEnrolledConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenEnrolled = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenEnrolled = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenEnrolledConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenEnrolled, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_enrolled'] = $childrenEnrolled;
				
				//Children Monitored
                                //added the query column ohd_survey_year in $childrenMonitoredConditions. By Saurav Choudhary on 24-Jan-2022. Task #127324
				if($user_type_id == 8) { //Surveyor condition
					$childrenMonitoredConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_last_followup_status >' => 0, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter, 'OoscHouseholdTempDetail.ohd_user_id' => $user_id);
				} else {
					$childrenMonitoredConditions = array('ocd_education_status' => array('349','350','351','352', '353'), 'OoscHouseholdTempDetail.ohd_approval_status' => '2', 'OoscHouseholdTempDetail.ohd_village_id' => $value['OoscVillage']['ov_id'], 'ocd_last_followup_status >' => 0, 'OoscHouseholdTempDetail.ohd_survey_year' => $survey_year_filter);
				}
				
                                $memCachedKey = '';
                                if ($memCachedStatus == 'ON') {
                                        $memCachedKey = 'village_dashboard_' . md5(serialize($childrenMonitoredConditions)); 
                                }
                                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                                        $childrenMonitored = $this->memcached->get($memCachedKey);
                                } else {
                                        $childrenMonitored = $this->OoscChildrenTempDetail->getChildrenStatsByArea($childrenMonitoredConditions);
                                        if ($memCachedStatus == 'ON') {
                                                $this->memcached->set($memCachedKey, $childrenMonitored, $this->memCachedRefreshTime);
                                        }
                                }
				$query[$key]['total_children_monitored'] = $childrenMonitored;
			}
			$this->set('results', $query);
                    }
		} else {
			//Get No record message
			$this->set('norecord', $this->Message->getMessage("1030", false));
		}
    }
    
    /**
     * Function getHouseholdDashboards added by Arihant Jain on 30-Dec-2020 - To create and save the json in file for charts on household dashboard
     */
    public function getHouseholdDashboards($type = '', $district = '', $block = '') {
        
        //Distribution of Households by Gender
        if (isset($type) && ($type == '' || $type == 'distribution_of_households_by_gender')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByGender($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_gender.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Households by Social Groups
        if (isset($type) && ($type == '' || $type == 'distribution_of_households_by_social_groups')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsBySocialGroups($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_social_groups.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Households by Religion
        if (isset($type) && ($type == '' || $type == 'distribution_of_households_by_religion')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByReligion($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_religion.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Households by Marital Status
        if (isset($type) && ($type == '' || $type == 'distribution_of_households_by_marital_status')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByMaritalStatus($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_marital_status.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //BPL/Non-BPL Families Comparison
        if (isset($type) && ($type == '' || $type == 'bpl_nonbpl_families_comparison')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByBplStatus($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'bpl_nonbpl_families_comparison.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Migrated/Non-Migrated Families Comparison
        if (isset($type) && ($type == '' || $type == 'migrated_nonmigrated_families_comparison')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByMigrationStatus($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'migrated_nonmigrated_families_comparison.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Households by Main Occupation
        if (isset($type) && ($type == '' || $type == 'distribution_of_households_by_main_occupation')) {
            $result = array();
            
            $total_children = $this->OoscHouseholdTempDetail->getHouseholdsByMainOccupation($district, $block);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_households_by_main_occupation.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
    }
    
    /**
     * Function getChildrenMonitoringDashboards() - To prepare the JSON for Monitoring and Followup dashboard
	 * Author: Harsh Agarwal
	 * Date: 01-Jan-2021
     */
    public function getChildrenMonitoringDashboards($type = '', $district = '', $block = '') {
        //Follow Up Status of Enrolled Children
        if (isset($type) && ($type == '' || $type == 'followup_status_of_enrolled_children')) {
			
            //BOC- Prepare data for All, Districts and Blocks without Age Groups
            $result = array();

            $total_children = $this->OoscChildrenTempDetail->getChildrenByFollowupStatus($district, $block);

            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'followup_status_of_enrolled_children.txt';
            if (file_exists($file_path)) {
                    $file = fopen($file_path, 'r');
                    $result = json_decode(fread($file, 1000000), true);
            }

            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '') {
                    $result[0]['all'] = $total_children;
            } else {
                    $result[0][$district.$block] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
            //EOC- Prepare data for All, Districts and Blocks without Age Groups

            //BOC- Prepare data for All, Districts and Blocks with Age Groups
            //Get All Age Group
            $age_group_string = Configure::read('AGE_GROUP');
            $age_group_details = explode(',', $age_group_string);

            if (!empty($age_group_details)) {
                    foreach ($age_group_details as $ageGroup) {
                            $result = array();

                            $total_children = $this->OoscChildrenTempDetail->getChildrenByFollowupStatus($district, $block, $ageGroup);

                            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'followup_status_of_enrolled_children.txt';
                            if (file_exists($file_path)) {
                                    $file = fopen($file_path, 'r');
                                    $result = json_decode(fread($file, 1000000), true);
                            }

                            //Write data into the File
                            $file = fopen($file_path, 'w+');
                            if ($district == '' && $block == '' && $ageGroup == '') {
                                    $result[0]['all'] = $total_children;
                            } else {
                                    $result[0][$district.$block.$ageGroup] = $total_children;
                            }
                            fwrite($file, json_encode($result));
                            fclose($file);
                    }
            }
            //EOC- Prepare data for All, Districts and Blocks with Age Groups
        }
    }
    
    /**
     * Function getOoscDashboards added by Arihant Jain on 31-Dec-2020 - To create and save the json in file for charts on OOSC dashboard
     */
    public function getOoscDashboards($type = '', $district = '', $block = '', $agegroup = '') {
        
        //OOSC By Gender
        if (isset($type) && ($type == '' || $type == 'oosc_by_gender')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByGender($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_gender.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Marital Status
        if (isset($type) && ($type == '' || $type == 'oosc_by_marital_status')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByMaritalStatus($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_marital_status.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Social Group
        if (isset($type) && ($type == '' || $type == 'oosc_by_social_group')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscBySocialGroup($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_social_group.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

        //OOSC By Disability
        if (isset($type) && ($type == '' || $type == 'oosc_by_disability')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByDisability($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Disability Type
        if (isset($type) && ($type == '' || $type == 'oosc_by_disability_type')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByDisabilityType($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_disability_type.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

        //OOSC By Religion
        if (isset($type) && ($type == '' || $type == 'oosc_by_religion')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByReligion($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_religion.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Education Status
        if (isset($type) && ($type == '' || $type == 'oosc_by_education_status')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByEducationStatus($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_education_status.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

        //OOSC By COVID-19
        if (isset($type) && ($type == '' || $type == 'oosc_by_covid19')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByCovid19($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_covid19.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

        //OOSC By Reasons
        if (isset($type) && ($type == '' || $type == 'oosc_by_reasons')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getOoscByReasons($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'oosc_by_reasons.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
    }
    
    /**
     * Function getReportedOoscDashboards added by Saurav Choudhary on 16-Apr-2021 - To create and save the json in file for charts on Reported OOSC dashboard
     */
    public function getReportedOoscDashboards($type = '', $district = '', $block = '', $agegroup = '') {
        
        //OOSC By Gender
        if (isset($type) && ($type == '' || $type == 'reported_oosc_by_gender')) {
            $result = array();
            
            $total_children = $this->OoscChildByReporterTempDetails->getReportedOoscByGender($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_gender.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Marital Status
        if (isset($type) && ($type == '' || $type == 'reported_oosc_by_source_of_information')) {
            $result = array();
            
            $total_children = $this->OoscChildByReporterTempDetails->getReportedOoscBySourceOfInformation($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_source_of_information.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //OOSC By Disability Type
        if (isset($type) && ($type == '' || $type == 'reported_oosc_by_age')) {
            $result = array();
            
            $total_children = $this->OoscChildByReporterTempDetails->getReportedOoscByAge($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_age.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

        //OOSC By Education Status
        if (isset($type) && ($type == '' || $type == 'reported_oosc_by_reporter_type')) {
            $result = array();
            
            $total_children = $this->OoscChildByReporterTempDetails->getReportedOoscByReporterType($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'reported_oosc_by_reporter_type.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }

    }
    
    /**
     * Function getPlanningDashboards added by Arihant Jain on 01-Jan-2021 - To create and save the json in file for charts on Planning and Enrolment dashboard
     */
    public function getPlanningDashboards($type = '', $district = '', $block = '', $agegroup = '') {
        
        //Distribution of Planned OOSC
        if (isset($type) && ($type == '' || $type == 'distribution_of_planned_oosc')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getPlannedOosc($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_planned_oosc.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Planned/Unplanned OOSC Comparison
        /*if (isset($type) && ($type == '' || $type == 'planned_unplanned_oosc_comparison')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getPlannedUnplannedOoscComparison($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'planned_unplanned_oosc_comparison.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }*/
        
        //Enrolled/Not Enrolled OOSC Comparison
        if (isset($type) && ($type == '' || $type == 'enrolled_notenrolled_oosc_comparison')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getEnrolledNotenrolledOoscComparison($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'enrolled_notenrolled_oosc_comparison.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Enrolled OOSC
        if (isset($type) && ($type == '' || $type == 'distribution_of_enrolled_oosc')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getEnrolledOosc($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Enrolled OOSC by Class
        if (isset($type) && ($type == '' || $type == 'distribution_of_enrolled_oosc_by_class')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getEnrolledOoscByClass($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_enrolled_oosc_by_class.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
                
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
        
        //Distribution of Not Enrolled OOSC by Reasons
        if (isset($type) && ($type == '' || $type == 'distribution_of_not_enrolled_oosc_by_reasons')) {
            $result = array();
            
            $total_children = $this->OoscChildrenTempDetail->getNotEnrolledOoscByReasons($district, $block, $agegroup);
            
            $file_path = Configure::read('DASHBOARD_FILE_PATH') . 'distribution_of_not_enrolled_oosc_by_reasons.txt';
            if (file_exists($file_path)) {
                $file = fopen($file_path, 'r');
                $result = json_decode(fread($file, 1000000), true);
            }
            
            //Write data into the File
            $file = fopen($file_path, 'w+');
            if ($district == '' && $block == '' && $agegroup == '') {
                $result[0]['all'] = $total_children;
            } else {
                $result[0][$district.$block.$agegroup] = $total_children;
            }
            fwrite($file, json_encode($result));
            fclose($file);
        }
    }
    
    /**
     * Function to show Dashboard Landing page
     */
    public function home() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "home"))),
            //array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "home"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Home");
        
        //$this->set('url', Router::url(array("controller" => "dashboards", "action" => "updateDashboards")));
        $this->set('redirectUrl', Router::url(array("controller" => "dashboards", "action" => "home")));
    }
	/**
	 *	Function to handle the quick export request for the village/ward Dashboard Author @Pulkit Dhaka on 06-Aug-2021
	 */
	 public function export(){
		 $this->layout = false;
        $export = false;
        
        ini_set("max_execution_time", "-1");
        ini_set("memory_limit", "-1");
        
        if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
            $type = $this->params->pass[0];
            $filter_options = '';
            $quick_report = '';
            if (isset($this->params->pass[1]) && !empty($this->params->pass[1])) {
                if ($this->params->pass[1] != 'noconditions') {
					$filter_options = json_decode(base64_decode($this->params->pass[1]), true);
				}
                if (isset($this->params->pass[2]) && !empty($this->params->pass[2])) {
                    $quick_report = $this->params->pass[2];
                } else {
                    $quick_report = '';
                }
            }
			
            $fileName = "oosc_" . $type . "_" . strtotime(date("d-M-Y H:i:s")) . ".xlsx";
            
            

            if ($quick_report == '1') {
                //Total Records Limit
                $limit = Configure::read('QUICK_EXPORT_ITERATION_LIMIT');
                // create new empty worksheet and set default font
                $this->PhpExcel->createWorksheet();
                if ($type == 'villagesDashboard') {
                    //Get Users List from DB Table
					
                    $query = $this->OoscChildrenTempDetail->getAllforQuickVillageDashbaord($filter_options, $limit);
                    $results = $query;
                    
                    //Get Dropdown Content
                    $dropdownContentList = array(
                        '0' => 'NA',
                        '' => 'NA'
                    );
                    $dropdownContent = $this->OoscDropdownContent->getAll();
                    if (!empty($dropdownContent)) {
                        foreach ($dropdownContent as $dropdownContent) {
                            $dropdownContentList[$dropdownContent['OoscDropdownContent']['odrc_id']] = $dropdownContent['OoscDropdownContent']['odrc_value'];
                        }
                    }

                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Village Name')),
                        array('label' => __('Habitation (Surveyed)')),
                        array('label' => __('Habitation (Survey Pending)')),
                        array('label' => __('OOSC Identified')),
                        array('label' => __('OOSC Planned')),
                        array('label' => __('OOSC Enrolled')),
                        array('label' => __('OOSC Monitored'))
                        
                    );
                    
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : 'NA' ,
                                !empty($result['total_tola_surveyed']) ? $result['total_tola_surveyed']: '0' ,
                                !empty($result['total_tola_survey_pending']) ? $result['total_tola_survey_pending']: '0' ,
                                !empty($result['total_children_identified']) ? $result['total_children_identified']: '0' ,
                                !empty($result['total_children_planned']) ? $result['total_children_planned']: '0' ,
                                !empty($result['total_children_enrolled']) ? $result['total_children_enrolled']: '0' ,
                                !empty($result['total_children_monitored']) ? $result['total_children_monitored']: '0' ,
                            ));
                            $record_counter++; 
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Revenue Villages exported into excel.';
                    }
                } 
            }
            // close table and output
            if ($export && !empty($fileName)) {
                $download_url = FULL_BASE_URL . Configure::read('ROOT_DIR') . 'files/export_excel/' . $fileName;
                if ($quick_report == '1') {
                    $audit_log_message = $audit_log_message . ' <a href="' . $download_url . '">Download Excel</a>';
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], $audit_log_message, NULL, NULL);
                    
                    $this->PhpExcel->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                   
                    $this->PhpExcel->output($fileName);
                }
            }
        }
    }
	/*
     * Function definition to schedule export job
     */

    public function scheduleExport() {
        $this->layout = false;
        $filterOptions = '';
        if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
            $type = $this->params->pass[0];
            if (isset($this->params->pass[1]) && !empty($this->params->pass[1])) {
                $filterOptions = $this->params->pass[1];
                if ($filterOptions == 'noconditions') {
                    $filterOptions = '';
                }
            } else {
                $filterOptions = '';
            }
			$output = parent::scheduleExportJob($type, $filterOptions);
            echo $output;
        }
        die;
    }
    
    /**
     * Function to show Survey Progress Dashboard
     * Date: 27-Jan-2022
     * Author: Saurav Choudhary (saurav.chaudhary@velsof.com)
     * Task ID: #127532
     */
    public function surveyProgressDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "home"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "surveyProgressDashboard"))),
        );

        //Adding export button to the button array
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "dashboards", "action" => "surveyProgressDashboard"))),
        );

        $this->set('params', 'surveyProgressDashboard');
        $this->set('controller', 'dashboards');
        $this->set('buttons', $buttons);
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Survey Progress");

        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        //get current survey year from configurations table. By Saurav Choudhary on 21-Jan-2022. Task #127326
        $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
        if ($survey_year_detail != '') {
            $current_survey_year = $survey_year_detail;
        } else {
            $current_survey_year = Configure::read('SURVEY_YEAR');
        }
        $survey_year_filter = $current_survey_year;
        $search = false;
        $dashboard_search_details = array();
        $dashboard_search_details['OoscHouseholdTempDetail'] = array(
            'district' => '',
            'block' => '',
            //added new default filter of village. By Saurav Choudhary on 04-Feb-2022. Task #127532
            'village' => '',
            //added new default filter of survey year. By Saurav Choudhary on 21-Jan-2022. Task #127326
            'survey_year' => $current_survey_year,
            'date_range' => ''
        );
        $area_based_access_condition = array();
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $user_mapped_village_array = array(); //To get all the villages mapped to school of surveyor user.
        //Showing survey details only related to the surveyor.
        if ($user_type_id == 8) {
            //apply the user id condition to get only those data which are created by the surveyor/planning officer. By Saurav Choudhary on 28-Jan-2022. Task #127532
            $area_based_access_condition[]['ohd_user_id'] = $user_id;
            //Fetching all mapped villages for the surveyor so that it can use in the village filters.
            $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
            if (count($all_mapped_villages) > 0) {
                foreach ($all_mapped_villages as $all_mapped_village) {
                    $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                }
            }
        }
        //Showing all the survey details of villages mapped to the school of Planning officer. As Planning Officer will be mapped to the school and school can be mapped to many village.
        else if ($user_type_id == 7) {
            $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
            if (count($all_mapped_villages) > 0) {
                foreach ($all_mapped_villages as $all_mapped_village) {
                    $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                }
            }
            //Added to fix the issue mentioned in http://pm.veldev.com/issues/124309
            if (isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                $area_based_access_condition[]['ohd_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
            } else {
                $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
            }
        }
        //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
        else if ($user_type_id == 5 || $user_type_id == 6) {
            if (isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
                $area_based_access_condition[]['ohd_cluster_id'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
            }
        }
        //Showing all the survey details of the block for the Block officer.
        else if ($user_type_id == 4) {
            if (isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                $area_based_access_condition[]['ohd_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
            }
        }
        //Showing all the survey details of the district for the District officer.
        else if ($user_type_id == 3) {
            if (isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                $area_based_access_condition[]['ohd_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
            }
        }

        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('user_mapped_village_array', $user_mapped_village_array);
        $this->set('userAreaDetails', $userAreaDetails);

        //BOC: Setting filter according to the user's area.
        if (!$this->Session->check('dashboard_survey_progress_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
            if (isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                //Adding filter of the district of surveyor and planning officer.
                if (in_array($user_type_id, array('7', '8'))) {
                    $this->request->data['filter'] = 1;
                    $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                    $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                    //added new filter of village and dise code. By Saurav Choudhary on 04-Feb-2022. Task #127610
                    $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                    $this->request->data['dise_code'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                    $this->request->data['survey_year'] = $survey_year_filter;
                    $this->request->data['date_range'] = '';
                }
                //Monitor and Cluster Officer filters
                else if (in_array($user_type_id, array('5', '6'))) {
                    $this->request->data['filter'] = 1;
                    $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                    $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                    //added new filter of village and dise code. By Saurav Choudhary on 04-Feb-2022. Task #127610
                    $this->request->data['village'] = '';
                    $this->request->data['dise_code'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                    $this->request->data['survey_year'] = $survey_year_filter;
                    $this->request->data['date_range'] = '';
                }
                //Block Officer filters
                else if ($user_type_id == '4') {
                    $this->request->data['filter'] = 1;
                    $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                    $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                    //added new filter of village and dise code. By Saurav Choudhary on 04-Feb-2022. Task #127610
                    $this->request->data['village'] = '';
                    $this->request->data['dise_code'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                    $this->request->data['survey_year'] = $survey_year_filter;
                    $this->request->data['date_range'] = '';
                }
                //District Officer filters
                else if ($user_type_id == '3') {
                    $this->request->data['filter'] = 1;
                    $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                    $this->request->data['block'] = '';
                    //added new filter of village and dise code. By Saurav Choudhary on 04-Feb-2022. Task #127610
                    $this->request->data['village'] = '';
                    $this->request->data['dise_code'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                    $this->request->data['survey_year'] = $survey_year_filter;
                    $this->request->data['date_range'] = '';
                }
            }
        }
        //EOC: Setting filter according to the user's area.

        $conditions = array();
        //setting the current survey year as the default condition to populate the report when opening first time without any filters. By Saurav Choudhary on 28-Jan-2022. Task #127532
        $conditions['ohd_survey_year'] = $survey_year_filter;
        //set the column name based on which we need to fetch the data and show as the first column on the listing page. By Saurav Choudhary on 27-Jan-2022. Task #127532
        $prime_column_array = array('name' => 'district', 'table_alias' => 'OoscDistrict', 'name_column' => 'od_district_name', 'id_column' => 'od_id');     
        if (isset($this->request->data) && !empty($this->request->data)) {
            $post_data = $this->request->data;
            if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                $dashboard_search_details['OoscHouseholdTempDetail'] = array(
                    'district' => isset($post_data['district']) ? $post_data['district'] : '',
                    'block' => isset($post_data['block']) ? $post_data['block'] : '',
                    //added new filter of village. By Saurav Choudhary on 04-Feb-2022. Task #127610
                    'village' => isset($post_data['village']) ? $post_data['village'] : '',
                    'survey_year' => isset($post_data['survey_year']) ? $post_data['survey_year'] : $current_survey_year,
                    'date_range' => isset($post_data['date_range']) ? $post_data['date_range'] : '',
                );

                //Conditions for District
                if (isset($post_data['district']) && $post_data['district']) {
                    $search = true;
                    $prime_column_array = array('name' => 'block', 'table_alias' => 'OoscBlock', 'name_column' => 'ob_block_name', 'id_column' => 'ob_id', 'district_id' => $post_data['district']);     
                    $conditions['ohd_district_id'] = $post_data['district'];
                }

                //Conditions for Block
                if (isset($post_data['block']) && $post_data['block']) {
                    $search = true;
                    $prime_column_array = array('name' => 'village', 'table_alias' => 'OoscVillage', 'name_column' => 'ov_village_name', 'id_column' => 'ov_id', 'block_id' => $post_data['block']);     
                    $conditions['ohd_block_id'] = $post_data['block'];
                }

                //add village id explicitly here to show only the mapped village with the surveyor or planning officer. By Saurav Choudhary on 10-Jan-2022. Bug #126853
                if (in_array($user_type_id, array('7', '8'))) {
                    $village_details = $this->OoscDiseCodeToVillage->getVillagesByDiseCodeId($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id']);
                    if (!empty($village_details) && is_array($village_details)) {
                        foreach ($village_details as $village_detail) {
                            $village_ids[] = $village_detail['OoscDiseCodeToVillage']['odctv_village_id'];
                        }
                        $post_data['village'] = $village_ids;
                    }
                    //added same conditionas above for dise code
                    $dise_code_details = $this->OoscDiseCode->getDiseCode($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id']);
                    if (!empty($dise_code_details) && is_array($dise_code_details)) {
                        $dise_code_ids[] = $dise_code_details['OoscDiseCode']['odc_id'];
                        $post_data['dise_code'] = $dise_code_ids;
                }
                }
                //added an extra condition for villages which will be used for surveyor or planning officer to show only the village(s) which are tagged with their mapped dise code. By Saurav Choudhary on 10-Jan-2022. Bug #126853
                //Conditions for village
                if (isset($post_data['village']) && $post_data['village']) {
                    $search = true;
                    $conditions['ohd_village_id'] = $post_data['village'];
                }
                //Conditions for dise_code
                if (isset($post_data['dise_code']) && $post_data['dise_code']) {
                    $search = true;
                    $conditions['ohd_dise_code_id'] = $post_data['dise_code'];
                }
                //added the code for survey year filter. By Saurav Choudhary on 21-Jan-2022. Task #127326
                if (isset($post_data['survey_year']) && $post_data['survey_year']) {
                    $search = true;
                    //$survey_year_filter = $post_data['survey_year'];
                    $conditions['ohd_survey_year'] = $post_data['survey_year'];
                }
                //added the code for date range filter. By Saurav Choudhary on 21-Jan-2022. Task #127326
                if (isset($post_data['date_range']) && $post_data['date_range']) {
                    $search = true;
                    $date_range = explode(" to ", $post_data['date_range']);
                    $range_start_date = date('Y-m-d H:i:s', strtotime($date_range[0]));
                    $range_end_date = date('Y-m-d H:i:s', strtotime($date_range[1]));
                    $conditions['AND'] = array('ohd_date_added >=' => date('Y-m-d H:i:s', strtotime($range_start_date)), 'ohd_date_added < ' => date('Y-m-d H:i:s', strtotime($range_end_date)+ (60 * 60 * 24)));
                }
                //Destroy session in case of new search
                if ($this->Session->check('dashboard_survey_progress_list_search_details')) {
                    $this->Session->delete('dashboard_survey_progress_list_search_details');
                }
                if ($this->Session->check('dashboard_survey_progress_list_search_details_conditions')) {
                    $this->Session->delete('dashboard_survey_progress_list_search_details_conditions');
                }
            } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                //Destroy session in case of new search
                if ($this->Session->check('dashboard_survey_progress_list_search_details')) {
                    $this->Session->delete('dashboard_survey_progress_list_search_details');
                }
                if ($this->Session->check('dashboard_survey_progress_list_search_details_conditions')) {
                    $this->Session->delete('dashboard_survey_progress_list_search_details_conditions');
                }
            }
        }

        // If search is true then set session variable
        if ($search) {
            $this->Session->write('dashboard_survey_progress_list_search_details', $dashboard_search_details);
            $conditions[] = $area_based_access_condition; //Merging condition of the area wise access.
            $this->Session->write('dashboard_survey_progress_list_search_details_conditions', $conditions);
        }

        if ($this->Session->check('dashboard_survey_progress_list_search_details_conditions')) {
            $conditions[] = $this->Session->read('dashboard_survey_progress_list_search_details_conditions');
            //setting the prime column based on already set district/block/village if any
            if (isset($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_district_id']) && !empty($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_district_id'])) {
                $prime_column_array = array('name' => 'block', 'table_alias' => 'OoscBlock', 'name_column' => 'ob_block_name', 'id_column' => 'ob_id', 'district_id' => $this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_district_id']);
                if (isset($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_block_id']) && !empty($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_block_id'])) {
                    $prime_column_array = array('name' => 'village', 'table_alias' => 'OoscVillage', 'name_column' => 'ov_village_name', 'id_column' => 'ov_id', 'block_id' => $this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_block_id']);
                    if (isset($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_village_id']) && !empty($this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_village_id'])) {
                        $prime_column_array = array('name' => 'dise_code', 'table_alias' => 'OoscDiceCode', 'name_column' => 'odc_school_name', 'id_column' => 'odc_id', 'village_id' => $this->Session->read('dashboard_survey_progress_list_search_details_conditions')['ohd_village_id']);
                    }
                }
            }
        }
        if($this->Session->check('dashboard_survey_progress_list_search_details_conditions')){
            //MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                    $memCachedKey = 'survey_progress_report_' . md5(serialize($this->Session->read('dashboard_survey_progress_list_search_details_conditions'))); 
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                    $results = $this->memcached->get($memCachedKey);
            } else {
                    $results = $this->OoscHouseholdTempDetail->getSurveyProgressDashboardData($prime_column_array, $this->Session->read('dashboard_survey_progress_list_search_details_conditions'));
                    if ($memCachedStatus == 'ON') {
                            $this->memcached->set($memCachedKey, $results, $this->memCachedRefreshTime);
                    }
            }
            //End MemCached
            //preparing the data to be displayed on the dashboard page
            $data = $this->formatSurveyProgressDashboardData($prime_column_array, $results, $this->Session->read('dashboard_survey_progress_list_search_details_conditions'));
        } elseif($user_type_id == 1 && !$this->Session->check('dashboard_survey_progress_list_search_details_conditions')) {
            
            //MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                    $memCachedKey = 'survey_progress_report_' . md5(serialize($conditions)); 
            }

            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                    $results = $this->memcached->get($memCachedKey);
            } else {
                    $results = $this->OoscHouseholdTempDetail->getSurveyProgressDashboardData($prime_column_array, $conditions);
                    if ($memCachedStatus == 'ON') {
                            $this->memcached->set($memCachedKey, $results, $this->memCachedRefreshTime);
                    }
            }
            //End MemCached
            //preparing the data to be displayed on the dashboard page
            $data = $this->formatSurveyProgressDashboardData($prime_column_array, $results, $conditions);
        }
        
        if ($this->Session->check('dashboard_survey_progress_list_search_details')) {
            $this->set('dashboard_search_details', $this->Session->read('dashboard_survey_progress_list_search_details'));
            //Block
            $block_details = $this->OoscBlock->getAll($this->Session->read('dashboard_survey_progress_list_search_details')['OoscHouseholdTempDetail']['district']);
            $this->set('block_details', $block_details);
            $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('dashboard_survey_progress_list_search_details')['OoscHouseholdTempDetail']['block']);
            $this->set('village_details', $village_details);
            $this->set('filterOptions', base64_encode(json_encode($this->Session->read('dashboard_survey_progress_list_search_details_conditions'))));
        } else {
            $this->set('filterOptions', base64_encode(json_encode($conditions)));
            $this->set('dashboard_search_details', $dashboard_search_details);
        }
        //passing the minimum survey year from the configuration. By Saurav Choudhary on 27-Jan-2022. Task #127326
        $minimum_survey_year = Configure::read('INITIAL_SURVEY_YEAR');
        $this->set('minimum_survey_year', $minimum_survey_year);

        if ($data) {
            $this->set('prime_column', $prime_column_array['name']);
            $this->set('results', $data);
        } else {
            //Get No record message
            $this->set('norecord', $this->Message->getMessage("1030", false));
        }
    }
    
    /**
     * Function to show Survey Progress Dashboard
     * Date: 27-Jan-2022
     * Author: Saurav Choudhary (saurav.chaudhary@velsof.com)
     * Task ID: #127532
     */
    public function formatSurveyProgressDashboardData($prime_column_array = array(), $results, $conditions = array()){

        $data = array();
        if (isset($prime_column_array['name']) && $prime_column_array['name'] == 'district') {
            //get all the available districts
            $all_districts = $this->OoscDistrict->getAll();
            foreach ($all_districts as $district) {
                //set the district name
                $data[$district['OoscDistrict']['od_id']]['name'] = $district['OoscDistrict']['od_district_name'];
                $data[$district['OoscDistrict']['od_id']]['total_survey_done'] = 0;
                $data[$district['OoscDistrict']['od_id']]['total_survey_pending'] = 0;
                $data[$district['OoscDistrict']['od_id']]['total_survey_approved'] = 0;
                $data[$district['OoscDistrict']['od_id']]['total_survey_disapproved'] = 0;
                $data[$district['OoscDistrict']['od_id']]['total_children_surveyed'] = 0;
                $data[$district['OoscDistrict']['od_id']]['total_oosc_surveyed'] = 0;
                foreach ($results as $result) {
                    //setting the stats from the available $results
                    if ($district['OoscDistrict']['od_id'] == $result['OoscHouseholdTempDetail']['ohd_district_id']) {
                        //append to the count of total household signifying total survey
                        $data[$district['OoscDistrict']['od_id']]['total_survey_done'] = $result[0]['total_household'];
                        $data[$district['OoscDistrict']['od_id']]['total_survey_pending'] = $result[0]['pending'];
                        $data[$district['OoscDistrict']['od_id']]['total_survey_approved'] = $result[0]['approved'];
                        $data[$district['OoscDistrict']['od_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                    }
                }
            }
            //get the children details by the district id and approval status
            $children_details = $this->OoscChildrenTempDetail->getChildrenByDistrictBlockVillageAndDiseCode('district', $conditions);
            //append to the count of total children
            foreach ($children_details as $child) {
                //append to the count of total oosc children
                if(in_array($child['OoscChildrenTempDetail']['ocd_education_status'], [ 352, 353])){
                    $data[$child['OoscHouseholdTempDetails']['ohd_district_id']]['total_oosc_surveyed'] += 1;
                } 
                //getting total children count
                $data[$child['OoscHouseholdTempDetails']['ohd_district_id']]['total_children_surveyed'] += 1;
            }
        } elseif (isset($prime_column_array['name']) && $prime_column_array['name'] == 'block') {
            //get all blocks for the selected district
            $all_blocks = $this->OoscBlock->getAll($prime_column_array['district_id']);
            foreach ($all_blocks as $block) {
                //set the block name
                $data[$block['OoscBlock']['ob_id']]['name'] = $block['OoscBlock']['ob_block_name'];
                $data[$block['OoscBlock']['ob_id']]['total_survey_done'] = 0;
                $data[$block['OoscBlock']['ob_id']]['total_survey_pending'] = 0;
                $data[$block['OoscBlock']['ob_id']]['total_survey_approved'] = 0;
                $data[$block['OoscBlock']['ob_id']]['total_survey_disapproved'] = 0;
                $data[$block['OoscBlock']['ob_id']]['total_children_surveyed'] = 0;
                $data[$block['OoscBlock']['ob_id']]['total_oosc_surveyed'] = 0;
                foreach ($results as $result) {
                    //setting the stats from the available $results
                    if ($block['OoscBlock']['ob_id'] == $result['OoscHouseholdTempDetail']['ohd_block_id']) {
                        //append to the count of total household signifying total survey
                        $data[$block['OoscBlock']['ob_id']]['total_survey_done'] = $result[0]['total_household'];
                        $data[$block['OoscBlock']['ob_id']]['total_survey_pending'] = $result[0]['pending'];
                        $data[$block['OoscBlock']['ob_id']]['total_survey_approved'] = $result[0]['approved'];
                        $data[$block['OoscBlock']['ob_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                    }
                }
            }
            //get the children details by the block id and approval status
            $children_details = $this->OoscChildrenTempDetail->getChildrenByDistrictBlockVillageAndDiseCode('block', $conditions);
            //append to the count of total children
            foreach ($children_details as $child) {
                //append to the count of total oosc children
                if(in_array($child['OoscChildrenTempDetail']['ocd_education_status'], [ 352, 353])){
                    $data[$child['OoscHouseholdTempDetails']['ohd_block_id']]['total_oosc_surveyed'] += 1;
                } 
                //getting total children count
                $data[$child['OoscHouseholdTempDetails']['ohd_block_id']]['total_children_surveyed'] += 1;
            }
        } elseif (isset($prime_column_array['name']) && $prime_column_array['name'] == 'village') {
            //condition added to show onlt the mapped village data in case of surveyor and planner user. By Saurav Choudhary on 04-Feb-2022
            if (isset($conditions['ohd_village_id']) && !empty($conditions['ohd_village_id'])) {
                $all_villages = $this->OoscVillage->getVillagesByIds($conditions['ohd_village_id']);
                foreach ($all_villages as $village) {
                    //set the village name
                    $data[$village['ov_id']]['name'] = $village['ov_village_name'];
                    foreach ($results as $result) {
                        //setting the stats from the available $results
                        if ($village['ov_id'] == $result['OoscHouseholdTempDetail']['ohd_village_id']) {
                            //condition for pending survey
                            $data[$village['ov_id']]['total_survey_done'] = $result[0]['total_household'];
                            $data[$village['ov_id']]['total_survey_pending'] = $result[0]['pending'];
                            $data[$village['ov_id']]['total_survey_approved'] = $result[0]['approved'];
                            $data[$village['ov_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                        }
                    }
                }
            } else {
                //get all villages for the selected block
                $all_villages = $this->OoscVillage->getVillageByBlock($prime_column_array['block_id']);
                foreach ($all_villages as $village) {
                    //set the village name
                    $data[$village['OoscVillage']['ov_id']]['name'] = $village['OoscVillage']['ov_village_name'];
                    $data[$village['OoscVillage']['ov_id']]['total_survey_done'] = 0;
                    $data[$village['OoscVillage']['ov_id']]['total_survey_pending'] = 0;
                    $data[$village['OoscVillage']['ov_id']]['total_survey_approved'] = 0;
                    $data[$village['OoscVillage']['ov_id']]['total_survey_disapproved'] = 0;
                    $data[$village['OoscVillage']['ov_id']]['total_children_surveyed'] = 0;
                    $data[$village['OoscVillage']['ov_id']]['total_oosc_surveyed'] = 0;
                    foreach ($results as $result) {
                        //setting the stats from the available $results
                        if ($village['OoscVillage']['ov_id'] == $result['OoscHouseholdTempDetail']['ohd_village_id']) {
                            //condition for pending survey
                            $data[$village['OoscVillage']['ov_id']]['total_survey_done'] = $result[0]['total_household'];
                            $data[$village['OoscVillage']['ov_id']]['total_survey_pending'] = $result[0]['pending'];
                            $data[$village['OoscVillage']['ov_id']]['total_survey_approved'] = $result[0]['approved'];
                            $data[$village['OoscVillage']['ov_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                        }
                    }
                }
            }
            //get the children details by the village id and approval status
            $children_details = $this->OoscChildrenTempDetail->getChildrenByDistrictBlockVillageAndDiseCode('village', $conditions);
            //append to the count of total children
            foreach ($children_details as $child) {
                //append to the count of total oosc children
                if(in_array($child['OoscChildrenTempDetail']['ocd_education_status'], [ 352, 353])){
                    $data[$child['OoscHouseholdTempDetails']['ohd_village_id']]['total_oosc_surveyed'] += 1;
                } 
                //getting total children count
                $data[$child['OoscHouseholdTempDetails']['ohd_village_id']]['total_children_surveyed'] += 1;
            }
        } elseif (isset($prime_column_array['name']) && $prime_column_array['name'] == 'dise_code') {
            //condition added to show onlt the mapped dise_code data in case of surveyor and planner user. By Saurav Choudhary on 04-Feb-2022
            if (isset($conditions['ohd_dise_code_id']) && !empty($conditions['ohd_dise_code_id'])) {
                $all_dise_codes = $this->OoscDiseCode->getDiseCodesByIds($conditions['ohd_dise_code_id']);
                foreach ($all_dise_codes as $dise_code) {
                    //set the dise_code name
                    $data[$dise_code['odc_id']]['name'] = $dise_code['odc_school_name'];
                    $data[$dise_code['odc_id']]['dise_code'] = $dise_code['odc_dise_code'];
                    $data[$dise_code['odc_id']]['total_survey_done'] = 0;
                    $data[$dise_code['odc_id']]['total_survey_pending'] = 0;
                    $data[$dise_code['odc_id']]['total_survey_approved'] = 0;
                    $data[$dise_code['odc_id']]['total_survey_disapproved'] = 0;
                    $data[$dise_code['odc_id']]['total_children_surveyed'] = 0;
                    $data[$dise_code['odc_id']]['total_oosc_surveyed'] = 0;
                    foreach ($results as $result) {
                        //setting the stats from the available $results
                        if ($dise_code['odc_id'] == $result['OoscHouseholdTempDetail']['ohd_dise_code_id']) {
                            //condition for pending survey
                            $data[$dise_code['odc_id']]['total_survey_done'] = $result[0]['total_household'];
                            $data[$dise_code['odc_id']]['total_survey_pending'] = $result[0]['pending'];
                            $data[$dise_code['odc_id']]['total_survey_approved'] = $result[0]['approved'];
                            $data[$dise_code['odc_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                        }
                    }
                }
            } else {
                //get all dise_codes for the selected block
                $all_dise_codes = $this->OoscDiseCode->getSchoolsByVillage($prime_column_array['village_id']);
                foreach ($all_dise_codes as $dise_code) {
                    //set the dise_code name
                    $data[$dise_code['OoscDiseCode']['odc_id']]['name'] = $dise_code['OoscDiseCode']['odc_school_name'];
                    $data[$dise_code['OoscDiseCode']['odc_id']]['dise_code'] = $dise_code['OoscDiseCode']['odc_dise_code'];
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_done'] = 0;
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_pending'] = 0;
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_approved'] = 0;
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_disapproved'] = 0;
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_children_surveyed'] = 0;
                    $data[$dise_code['OoscDiseCode']['odc_id']]['total_oosc_surveyed'] = 0;
                    foreach ($results as $result) {
                        //setting the stats from the available $results
                        if ($dise_code['OoscDiseCode']['odc_id'] == $result['OoscHouseholdTempDetail']['ohd_dise_code_id']) {
                            //condition for pending survey
                            $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_done'] = $result[0]['total_household'];
                            $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_pending'] = $result[0]['pending'];
                            $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_approved'] = $result[0]['approved'];
                            $data[$dise_code['OoscDiseCode']['odc_id']]['total_survey_disapproved'] = $result[0]['disapproved'];
                        }
                        //put the dise code from $result in comparable array
                        $dise_codes_in_survey[$result['OoscHouseholdTempDetail']['ohd_dise_code_id']] = $result['OoscHouseholdTempDetail']['ohd_dise_code_id'];
                    }
                    //put the dise code from $result in comparable array
                    $dise_codes_in_village[] = $dise_code['OoscDiseCode']['odc_id'];
                }
                //check here which dise codes are not in $all_dise_codes but are in $results, and prepare the $data accordingly.
                $unmapped_dise_codes = array_diff($dise_codes_in_survey, $dise_codes_in_village);
                //prepare data for those dise codes which are not mapped with the selected village but are in household details, the survey data is having the dise_code - village combination (maybe due to change of dise code from village)
                if(count($unmapped_dise_codes) > 0) {
                    foreach ($unmapped_dise_codes as $key => $value) {
                        foreach ($results as $result) {
                            //setting the stats from the available $results
                            if ($value == $result['OoscHouseholdTempDetail']['ohd_dise_code_id']) {
                                $data[$value]['name'] = $result['OoscDiceCode']['odc_school_name'];
                                $data[$value]['dise_code'] = $result['OoscDiceCode']['odc_dise_code'];
                                $data[$value]['total_survey_done'] = $result[0]['total_household'];
                                $data[$value]['total_survey_pending'] = $result[0]['pending'];
                                $data[$value]['total_survey_approved'] = $result[0]['approved'];
                                $data[$value]['total_survey_disapproved'] = $result[0]['disapproved'];
                            }
                        }
                    }
                }
            }
            //get the children details by the dise_code id and approval status
            $children_details = $this->OoscChildrenTempDetail->getChildrenByDistrictBlockVillageAndDiseCode('dise_code', $conditions);
            //append to the count of total children
            foreach ($children_details as $child) {
                //append to the count of total oosc children
                if(in_array($child['OoscChildrenTempDetail']['ocd_education_status'], [ 352, 353])){
                    $data[$child['OoscHouseholdTempDetails']['ohd_dise_code_id']]['total_oosc_surveyed'] += 1;
                } 
                //getting total children count
                $data[$child['OoscHouseholdTempDetails']['ohd_dise_code_id']]['total_children_surveyed'] += 1;
            }
        }
        return $data;
    }

}

?>
