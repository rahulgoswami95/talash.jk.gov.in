<?php

class DashboardsController extends AppController {

    // Model uses
    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert','OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail');

    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('updateDashboards', 'getSummaryDashboards', 'getFamilyDashboards', 'getOoscDashboards', 'getChildrenMonitoringDashboards');
    }
    
    /**
     * Function to get Ajax request to updtae the Dashboards
     */
    public function updateDashboards() {
        if (isset($this->request->data['type']) && !empty($this->request->data['type'])) {
            $type = !empty($this->request->data['type']) ? $this->request->data['type'] : '';
            $district = !empty($this->request->data['district']) ? $this->request->data['district'] : '';
            $block = !empty($this->request->data['block']) ? $this->request->data['block'] : '';
            
            switch ($type) {
                case 'total_children':
                case 'number_of_oosc':
                case 'number_of_oosc_religion':
                case 'number_of_oosc_social_group':
                case 'number_of_oosc_economic':
                case 'number_of_oosc_education':
                case 'number_of_oosc_reason':
                case 'number_of_overage_children':
                    $this->getSummaryDashboards($type, $district, $block);
                    break;
                case 'gender_of_household':
                case 'marital_status_of_household':
                case 'social_group_of_household':
                case 'religion_of_household':
                case 'main_occupation_of_household':
                case 'economic_status_of_household':
                case 'where_migration_of_household':
                case 'who_migration_of_household':
                case 'total_family_members':
                    $this->getFamilyDashboards($type, $district, $block);
                    break;
                case 'number_of_oosc_disability':
                case 'number_of_oosc_marital_status':
                case 'number_of_oosc_occupation':
                case 'number_of_oosc_migration':
                case 'number_of_oosc_work':
                case 'number_of_oosc_household_gender':
                case 'number_of_oosc_household_marital':
                case 'number_of_oosc_reason_gender':
                case 'number_of_oosc_reason_social_group':
                case 'number_of_oosc_reason_religion':
                case 'number_of_oosc_reason_economic':
                case 'number_of_oosc_reason_occupation':
                case 'number_of_oosc_reason_migration':
                case 'number_of_oosc_reason_work':
                case 'number_of_oosc_reason_education':
                    $this->getOoscDashboards($type, $district, $block);
                    break;
                //BOC #115947 neeraj.kumar@velsof.com : 5-Feb-2020 , Added Update Dashboard functionality for children monitoring dashboard
                case 'total_children_monitored_social_group':
                case 'total_children_monitored_language':
                case 'total_children_monitored_math':
                case 'total_children_monitored_attendance':
                case 'total_children_monitored_social_group_trend':
                case 'total_children_monitored_language_trend':
                case 'total_children_monitored_math_trend':
                case 'total_children_monitored_attendance_trend':
                case 'total_children_monitored_by_centers':                    
                    $this->getChildrenMonitoringDashboards($type, $district, $block);
                    break;
                //EOC #115947
            }
            
            echo 'success';
            die;
        } else {
            //ini_set('max_execution_time', 3600);
            //ini_set('memory_limit', '512M');
            
            //Lines of Code for Cron Job to update Dashboard Graphs data            
            //Generate Graph data for All
            //Generate Graph data for Summary/Highlights Dashboard
            $this->getSummaryDashboards();

            //Generate Graph data for Families Dashboard
            $this->getFamilyDashboards();

            //Generate Graph data for OOSC Dashboard
            $this->getOoscDashboards();
           
            //Get All the Districts
            $district_details = $this->OoscDistrict->getAll();            
            if (isset($district_details)) {
                foreach ($district_details as $district) {
                    //Generate Graph data for Summary/Highlights Dashboard
                    $this->getSummaryDashboards('', $district['OoscDistrict']['od_id']);
                    //Generate Graph data for Families Dashboard
                    $this->getFamilyDashboards('', $district['OoscDistrict']['od_id']);
                    
                    //Generate Graph data for OOSC Dashboard
                    $this->getOoscDashboards('', $district['OoscDistrict']['od_id']);                    
                }
            }
            
            //Get All the Blocks
            $block_details = $this->OoscBlock->getAll();
            if (isset($block_details)) {
                foreach ($block_details as $block) {
                    //Generate Graph data for Summary/Highlights Dashboard
                    $this->getSummaryDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for Families Dashboard
                    $this->getFamilyDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                    
                    //Generate Graph data for OOSC Dashboard
                    $this->getOoscDashboards('', $block['OoscBlock']['ob_district_id'], $block['OoscBlock']['ob_id']);
                }
            }
        }
        
        die;
    }
    
    /**
     * Function to show Household Dashboard
     */
    public function dashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Households");
        
    }
	
	/**
     * Function to show Out - of School Children Details on Dashboard
     */
    public function ooscDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "ooscDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Out - of School Children");
        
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
        $this->set('pagetitle', "Dashboard - Planning & Enrolment");
        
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
        $this->set('pagetitle', "Dashboard - Monitoring & Follow Up");
        
    }
	
	/**
     * Function to show Villages Dashboard
     */
    public function villagesDashboard() {
        $breadcrumbs = array(
            array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
            array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "villagesDashboard"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Dashboard - Revenue Villages");
        
    }
    
    
}

?>