<?php

class MonitoringController extends AppController {

    // Models uses
    public $uses = array('OoscChildrenMonitoringFormTempDetail', 'OoscWomenMonitoringFormTempDetail', 'OoscDistrict', 'OoscBlock','OoscChildrenTempDetail','OoscWomenTempDetail','OoscDropdownContent','OoscPanchayat','OoscVillage','OoscHabitation');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    public $components = array('Security');
    
    public function beforeFilter() {
        parent::beforeFilter();
    }

    public function childrenMonitoring() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "monitoring", "action" => "childrenMonitoring")))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Monitoring", "url" => Router::url(array("controller" => "monitoring", "action" => "childrenMonitoring"))),
            array("title" => "Children Monitoring", "url" => Router::url(array("controller" => "monitoring", "action" => "childrenMonitoring")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Children Monitoring");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'monitoring') && isset($this->params['action']) && ($this->params['action'] == 'childrenMonitoring')) {
            // Check permission to view children list
            if (parent::checkPermission('children_monitoring')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'monitoring');
            $this->set('params', 'childrenMonitoring');

//            //Get Dropdown Content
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
            $this->set('dropdownContentList', $dropdownContentList);
            //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola                                
            //As of now, all block are listed because we can't capture district in monitoring form table 
            //If user filter only by district then nothing changed
            //Get All the Districts
            $district_details = $this->OoscDistrict->getAll();  
            $this->set('district_details',$district_details);
            //EOC
            $search = false;
            $children_monitoring_search_details = array();
            $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',             
                'panchayat' => '',
                'village' => '',
                'habitation' => '',
                'pray_status' => '',
                'play_status' => '',
                'tlm_status' => '',
                //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 : added date range filter and disabilty filter
                'datestart' => '',
                'dateend' => '',
                'disability_option' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;                      
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail'] = array(
                        'search_term' => $post_data['search_term'],
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',                        
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'habitation' => isset($post_data['habitation']) ? $post_data['habitation']: '',
                        'pray_status' => isset($post_data['pray_status']) ? $post_data['pray_status']: '',
                        'play_status' => isset($post_data['play_status']) ? $post_data['play_status']: '',
                        'tlm_status' => isset($post_data['tlm_status']) ? $post_data['tlm_status']: '',
                        //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 : added date range filter and disabilty filter
                        'datestart' => isset($post_data['date_rangestart']) ? $post_data['date_rangestart']: '',
                        'dateend' => isset($post_data['date_rangeend']) ? $post_data['date_rangeend']: '',
                        'disability_option' => isset($post_data['disability_option']) ? $post_data['disability_option']: '',
                    );

                    //Conditions for Search Term
                    if ($post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ocmfd_form_id LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_krp_user_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_block_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_school_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_school_dise_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_panchayat_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_habitation_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_coaching_center LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocmfd_school_dise_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                            //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , added search by children name
                            'SurveyDetail.ocd_child_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            
                        );
                    }                    
                    //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola                    
                    //Condition for district
                    if (isset($post_data['district']) && !empty($post_data['district'])) {
                        $search = true;                        
                        $conditions['MonitoringFormData.ocmd_district_id'] = $post_data['district'];
                    }
                    //Conditions for Block
                    if (isset($post_data['block']) && !empty($post_data['block'])) {
                        $search = true;                                               
                        $conditions['MonitoringFormData.ocmd_block_id'] = $post_data['block'];
                    }
                     //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && !empty($post_data['panchayat'])) {
                        $search = true;
                        //Get panchayat name from panchayat id
                        $panchayat_detail = $this->OoscPanchayat->getPanchayat($post_data['panchayat']);                        
                        if(isset($panchayat_detail['OoscPanchayat']['op_panchayat_name']) && !empty($panchayat_detail['OoscPanchayat']['op_panchayat_name'])){
                            $conditions['ocmfd_panchayat_name LIKE'] = '%'.$panchayat_detail['OoscPanchayat']['op_panchayat_name'].'%';
                        }                        
                    }
                    
                    //Conditions for Tola
                    if (isset($post_data['habitation']) && !empty($post_data['habitation'])) {
                        $search = true;
                        //Get habitation name from habitation id
                        $habitation_detail = $this->OoscHabitation->getHabitation($post_data['habitation']);                        
                        if(isset($habitation_detail['OoscHabitation']['oh_habitation_name']) && !empty($habitation_detail['OoscHabitation']['oh_habitation_name'])){
                            $conditions['ocmfd_habitation_name LIKE'] = '%'.$habitation_detail['OoscHabitation']['oh_habitation_name'].'%';
                        }                                                  
                    }
                    //Conditions for Pray Activity
                    if(isset($post_data['pray_status']) && !empty($post_data['pray_status'])){
                        $search = true;
                        $conditions['ocmfd_pray_practice'] = $post_data['pray_status'];
                    }
                    //Conditions for play Activity
                    if(isset($post_data['play_status']) && !empty($post_data['play_status'])){
                        $search = true;
                        $conditions['ocmfd_play_activity'] = $post_data['play_status'];
                    }
                    //Conditions for TLM Activity
                    if(isset($post_data['tlm_status']) && !empty($post_data['tlm_status'])){
                        $search = true;
                        $conditions['ocmfd_tlm_availability'] = $post_data['tlm_status'];
                    }                    
                    //Monitoring date range
                    if (isset($post_data['date_rangestart_submit']) && !empty($post_data['date_rangestart_submit']) && isset($post_data['date_rangeend_submit']) && !empty($post_data['date_rangeend_submit'])) {
                        $strtotimeStartdate = strtotime($post_data['date_rangestart_submit']);
                        $strtotimeEnddate = strtotime($post_data['date_rangeend_submit']);
                        if ($strtotimeStartdate <= $strtotimeEnddate) {
                            $search = true;
                            $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['datestart'] = $post_data['date_rangestart_submit'];
                            $children_monitoring_search_details['OoscChildrenMonitoringFormTempDetail']['dateend'] = $post_data['date_rangeend_submit'];
                            $conditions['AND'] = array('ocmfd_monitoring_date >=' => date('Y-m-d H:i:s', strtotime($post_data['date_rangestart_submit'])), 'ocmfd_monitoring_date < ' => date('Y-m-d H:i:s', strtotime($post_data['date_rangeend_submit'])+ (60 * 60 * 24)));
                        } else {
                            parent::_flash($this->Message->getMessage("1091", false), 'error');
                        }
                    }
                     //BOC #115947 neeraj.kumar@velsof.com : 19-Feb-2020 : Added disability filter
                    if (isset($post_data['disability_option']) && !empty($post_data['disability_option'])) {
                        $search = true;
                        $conditions['SurveyDetail.ocd_is_child_disabled'] = $post_data['disability_option'];
                    }
                    
                    //EOC neeraj.kumar@velsof.com 28-Nov-2019 

                    //Destroy session in case of new search
                    if ($this->Session->check('children_monitoring_list_search_details')) {
                        $this->Session->delete('children_monitoring_list_search_details');
                    }
                    if ($this->Session->check('children_monitoring_list_search_details_conditions')) {
                        $this->Session->delete('children_monitoring_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('children_monitoring_list_search_details')) {
                        $this->Session->delete('children_monitoring_list_search_details');
                    }
                    if ($this->Session->check('children_monitoring_list_search_details_conditions')) {
                        $this->Session->delete('children_monitoring_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('children_monitoring_list_search_details', $children_monitoring_search_details);
                $this->Session->write('children_monitoring_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('children_monitoring_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('children_monitoring_list_search_details_conditions');
            }
            //BOC neeraj.kumar@velsof.com 3-Oct Added multiple listing entries.
            $joins = array(
                array(
                    'table' => 'oosc_children_monitoring_temp_details',
                    'type' => 'inner',
                    'alias' => 'MonitoringFormData',
                    'conditions' => array('MonitoringFormData.ocmd_monitoring_form_id = OoscChildrenMonitoringFormTempDetail.ocmfd_id'),
                ),
                array(
                    'table' => 'oosc_children_temp_details',
                    'type' => 'inner',
                    'alias' => 'SurveyDetail',
                    'conditions' => array('SurveyDetail.ocd_id = MonitoringFormData.ocmd_survey_id'),
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'inner',
                    'alias' => 'District',
                    'conditions' => array('District.od_id = MonitoringFormData.ocmd_district_id'),
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'inner',
                    'alias' => 'Block',
                    'conditions' => array('Block.ob_id = MonitoringFormData.ocmd_block_id'),
                ),
            );
            // Paginate in descending order
            $this->paginate['order'] = array('ocmfd_id' => 'desc');
            $this->paginate['joins'] = $joins;
            $this->paginate['fields'] = array('OoscChildrenMonitoringFormTempDetail.*','OoscUser.*',
                                            'MonitoringFormData.*','SurveyDetail.ocd_child_name',
                                            'SurveyDetail.ocd_is_child_disabled',
                                            'District.od_district_name','Block.ob_block_name');
            $this->Paginator->settings = $this->paginate;

            $query = $this->paginate('OoscChildrenMonitoringFormTempDetail');
            
            if ($this->Session->check('children_monitoring_list_search_details')) {               
                $this->set('children_monitoring_search_details', $this->Session->read('children_monitoring_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('children_monitoring_list_search_details_conditions'))));
                //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola 
                //Blocks
                if (isset($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['district']) && !empty($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['district'])) {                    
                    $block_details = $this->OoscBlock->getAll($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['district']);                    
                    $this->set('block_details', $block_details);
                }
                //Panchayats
                if (isset($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['block']) && !empty($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['block'])) {
                    $panchayat_details = $this->OoscPanchayat->getAll($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['block']);
                    $this->set('panchayat_details', $panchayat_details);
                    //Village
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['block']);
                    $this->set('village_details', $village_details);
                }
               
                //Habitations
                if (isset($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['village']) && !empty($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['village'])) {
                    $habitation_details = $this->OoscHabitation->getAll($this->Session->read('children_monitoring_list_search_details')['OoscChildrenMonitoringFormTempDetail']['village']);
                    $this->set('habitation_details', $habitation_details);
                }  
                //EOC
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('children_monitoring_search_details', $children_monitoring_search_details);
            }

            if ($query) {
                $this->set('results', $query);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    public function womenMonitoring() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "monitoring", "action" => "womenMonitoring")))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Monitoring", "url" => Router::url(array("controller" => "monitoring", "action" => "womenMonitoring"))),
            array("title" => "Women Monitoring", "url" => Router::url(array("controller" => "monitoring", "action" => "womenMonitoring")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Women Monitoring");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'monitoring') && isset($this->params['action']) && ($this->params['action'] == 'womenMonitoring')) {
            // Check permission to view children list
            if (parent::checkPermission('women_monitoring')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'monitoring');
            $this->set('params', 'womenMonitoring');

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
            $this->set('dropdownContentList', $dropdownContentList);
            //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola                    
            
           //Get All the Districts
            $district_details = $this->OoscDistrict->getAll();  
            $this->set('district_details',$district_details);
            //EOC
            $search = false;
            $women_monitoring_search_details = array();
            $women_monitoring_search_details['OoscWomenMonitoringFormTempDetail'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',             
                'panchayat' => '',
                'village' => '',
                'habitation' => '',
                'song_status' => '',
                'monthly_status' => '',
                'tlm_status' => '',
                //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020, filter by date range
                'datestart' => '',
                'dateend' => '',
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $women_monitoring_search_details['OoscWomenMonitoringFormTempDetail'] = array(
                        'search_term' => $post_data['search_term'],                        
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',                        
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'habitation' => isset($post_data['habitation']) ? $post_data['habitation']: '',
                        'song_status' => isset($post_data['song_status']) ? $post_data['song_status']: '',
                        'monthly_status' => isset($post_data['monthly_status']) ? $post_data['monthly_status']: '',
                        'tlm_status' => isset($post_data['tlm_status']) ? $post_data['tlm_status']: '',
                        //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020, filter by date range
                        'datestart' => isset($post_data['date_rangestart']) ? $post_data['date_rangestart']: '',
                        'dateend' => isset($post_data['date_rangeend']) ? $post_data['date_rangeend']: '',
                    );

                    //Conditions for Search Term
                    if ($post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'owmfd_form_id LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_krp_user_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_block_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_panchayat_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_habitation_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_coaching_center LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'owmfd_monitoring_date LIKE' => '%' . trim($post_data['search_term']) . '%',
                            //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , added search by children name
                            'SurveyDetail.owd_women_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                        );
                    }
                    
                    //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola                    
                    //Enable search when we select only same district
                    //Condition for district
                    if (isset($post_data['district']) && !empty($post_data['district'])) {
                        $search = true;                        
                        $conditions['MonitoringFormData.owmd_district_id'] = $post_data['district'];
                    }
                    //Conditions for Block
                    if (isset($post_data['block']) && !empty($post_data['block'])) {
                        $search = true;                                               
                        $conditions['MonitoringFormData.owmd_block_id'] = $post_data['block'];
                    }                    
                     //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && !empty($post_data['panchayat'])) {
                        $search = true;
                        //Get panchayat name from panchayat id
                        $panchayat_detail = $this->OoscPanchayat->getPanchayat($post_data['panchayat']);                        
                        if(isset($panchayat_detail['OoscPanchayat']['op_panchayat_name']) && !empty($panchayat_detail['OoscPanchayat']['op_panchayat_name'])){
                            $conditions['owmfd_panchayat_name LIKE'] = '%'.$panchayat_detail['OoscPanchayat']['op_panchayat_name'].'%';
                        }                        
                    }
                    //Conditions for Tola
                    if (isset($post_data['habitation']) && !empty($post_data['habitation'])) {
                        $search = true;
                        //Get habitation name from habitation id
                        $habitation_detail = $this->OoscHabitation->getHabitation($post_data['habitation']);                        
                        if(isset($habitation_detail['OoscHabitation']['oh_habitation_name']) && !empty($habitation_detail['OoscHabitation']['oh_habitation_name'])){
                            $conditions['owmfd_habitation_name LIKE'] = '%'.$habitation_detail['OoscHabitation']['oh_habitation_name'].'%';
                        }                                                  
                    }
                    //Conditions for Pray Activity
                    if(isset($post_data['song_status']) && !empty($post_data['song_status'])){
                        $search = true;
                        $conditions['owmfd_song_practice'] = $post_data['song_status'];
                    }
                    //Conditions for play Activity
                    if(isset($post_data['monthly_status']) && !empty($post_data['monthly_status'])){
                        $search = true;
                        $conditions['owmfd_monthly_activity'] = $post_data['monthly_status'];
                    }
                    //Conditions for TLM Activity
                    if(isset($post_data['tlm_status']) && !empty($post_data['tlm_status'])){
                        $search = true;
                        $conditions['owmfd_tlm_availability'] = $post_data['tlm_status'];
                    }       
                    
                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020, filter by date range
                    if (isset($post_data['date_rangestart_submit']) && !empty($post_data['date_rangestart_submit']) && isset($post_data['date_rangeend_submit']) && !empty($post_data['date_rangeend_submit'])) {
                        $strtotimeStartdate = strtotime($post_data['date_rangestart_submit']);
                        $strtotimeEnddate = strtotime($post_data['date_rangeend_submit']);                        
                        if ($strtotimeStartdate <= $strtotimeEnddate) {
                            $search = true;
                            $women_monitoring_search_details['OoscWomenMonitoringFormTempDetail']['datestart'] = $post_data['date_rangestart_submit'];
                            $women_monitoring_search_details['OoscWomenMonitoringFormTempDetail']['dateend'] = $post_data['date_rangeend_submit'];
                            $conditions['AND'] = array('owmfd_monitoring_date >=' => date('Y-m-d H:i:s', strtotime($post_data['date_rangestart_submit'])), 'owmfd_monitoring_date < ' => date('Y-m-d H:i:s', strtotime($post_data['date_rangeend_submit'])+ (60 * 60 * 24)));
                        } else {
                            parent::_flash($this->Message->getMessage("1091", false), 'error');
                        }
                    }
                    
                    //EOC neeraj.kumar@velsof.com 28-Nov-2019 

                    //Destroy session in case of new search
                    if ($this->Session->check('women_monitoring_list_search_details')) {
                        $this->Session->delete('women_monitoring_list_search_details');
                    }
                    if ($this->Session->check('women_monitoring_list_search_details_conditions')) {
                        $this->Session->delete('women_monitoring_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('women_monitoring_list_search_details')) {
                        $this->Session->delete('women_monitoring_list_search_details');
                    }
                    if ($this->Session->check('women_monitoring_list_search_details_conditions')) {
                        $this->Session->delete('women_monitoring_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('women_monitoring_list_search_details', $women_monitoring_search_details);
                $this->Session->write('women_monitoring_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('women_monitoring_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('women_monitoring_list_search_details_conditions');
            }               
            //BOC neeraj.kumar@velsof.com 3-Oct Added multiple listing entries.
            $joins = array(
                array(
                    'table' => 'oosc_women_monitoring_temp_details',
                    'type' => 'left',
                    'alias' => 'MonitoringFormData',
                    'conditions' => array('MonitoringFormData.owmd_monitoring_form_id = OoscWomenMonitoringFormTempDetail.owmfd_id'),
                ),
                array(
                    'table' => 'oosc_women_temp_details',
                    'type' => 'left',
                    'alias' => 'SurveyDetail',
                    'conditions' => array('SurveyDetail.owd_id = MonitoringFormData.owmd_survey_id'),
                )
                ,
                array(
                    'table' => 'oosc_districts',
                    'type' => 'inner',
                    'alias' => 'District',
                    'conditions' => array('District.od_id = MonitoringFormData.owmd_district_id'),
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'inner',
                    'alias' => 'Block',
                    'conditions' => array('Block.ob_id = MonitoringFormData.owmd_block_id'),
                ),
            );
            // Paginate in descending order
            $this->paginate['order'] = array('ocmfd_id' => 'desc');
            $this->paginate['joins'] = $joins;
            $this->paginate['fields'] = array('OoscWomenMonitoringFormTempDetail.*',
                                            'MonitoringFormData.*','SurveyDetail.owd_women_name',
                                            'District.od_district_name','Block.ob_block_name');
            $this->Paginator->settings = $this->paginate;            
            $query = $this->paginate('OoscWomenMonitoringFormTempDetail');
            
            if ($this->Session->check('women_monitoring_list_search_details')) {
                 
                $this->set('women_monitoring_search_details', $this->Session->read('women_monitoring_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('women_monitoring_list_search_details_conditions'))));
                //BOC neeraj.kumar@velsof.com 28-Nov-2019 added search functionality by block panchayat tola                 
                //Blocks
                if (isset($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['district']) && !empty($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['district'])) {                    
                    $block_details = $this->OoscBlock->getAll($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['district']);                    
                    $this->set('block_details', $block_details);
                }
                //Panchayats
                if (isset($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['block']) && !empty($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['block'])) {
                    $panchayat_details = $this->OoscPanchayat->getAll($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['block']);
                    $this->set('panchayat_details', $panchayat_details);
                    //Village
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['block']);
                    $this->set('village_details', $village_details);
                }
               
                //Habitations
                if (isset($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['village']) && !empty($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['village'])) {
                    $habitation_details = $this->OoscHabitation->getAll($this->Session->read('women_monitoring_list_search_details')['OoscWomenMonitoringFormTempDetail']['village']);
                    $this->set('habitation_details', $habitation_details);
                }  
                //EOC
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('women_monitoring_search_details', $women_monitoring_search_details);
            }

            if ($query) {
                $this->set('results', $query);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }        
    }

    public function export() {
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

            if (file_exists(Configure::read('EXPORT_EXCEL_PATH') . $fileName)) {
                unlink(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
            }

            if ($quick_report == '1') {
                //Total Records Limit
                $limit = Configure::read('QUICK_EXPORT_ITERATION_LIMIT');
                // create new empty worksheet and set default font
                $this->PhpExcel->createWorksheet();
                if ($type == 'childrenMonitoring') {
                    //Get Users List from DB Table
                    $query = $this->OoscChildrenMonitoringFormTempDetail->getAllforQuickExport($filter_options, $limit);
                    $results = $query;

                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Form Id')),
                        array('label' => __('User Name')),
                        //BOC neeraj.kumar@velsof.com : 24-Feb-2020
                        array('label' => __('District Name')),
                        array('label' => __('Block Name')),
                        array('label' => __('School Name')),
                        array('label' => __('School Udise Code')),
                        array('label' => __('Panchayat Name')),
                        array('label' => __('Habitation Name')),
                        array('label' => __('Coaching Center')),
                        array('label' => __('Monitoring Date')),
                        array('label' => __('Prayer Practice')),
                        array('label' => __('Play Activity')),
                        array('label' => __('TLM Availability')),
                        array('label' => __('Latitude')),
                        array('label' => __('Longitude')),                        
                        array('label' => __('Child Name')),
//                        array('label' => __('Social Group')), 
                        array('label' => __('Class')), 
                        array('label' => __('Attendance')), 
                        array('label' => __('Language')), 
                        array('label' => __('Math')),
                        //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column
                        array('label' => __('Is Child Disabled?')),
                        array('label' => __('Added On'))
                    );
                    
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

                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                //$result['OoscUser']['ou_user_first_name'] . ' ' . $result['OoscUser']['ou_user_last_name'] . ' (' . $result['OoscUser']['ou_user_name'] . ')',
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_form_id'],
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_krp_user_name'],
                                //BOC neeraj.kumar@velsof.com : Added District and block
                                isset($result['District']['od_district_name']) ? $result['District']['od_district_name'] : 'NA',
                                isset($result['Block']['ob_block_name']) ? $result['Block']['ob_block_name'] : 'NA',
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_school_name'],
                                "'" . $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_school_dise_code'],
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_panchayat_name'],
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_habitation_name'],
                                $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_coaching_center'],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_monitoring_date'])) . '##DateFormat',
                                ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_pray_practice'] == '1') ? 'Yes' : 'No',
                                ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_play_activity'] == '1') ? 'Yes' : 'No',
                                ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_tlm_availability'] == '1') ? 'Yes' : 'No',
                                "'" . $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_latitude'],
                                "'" . $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_longitude'],
                                
                                isset($result['SurveyDetail']['ocd_child_name']) && !empty($result['SurveyDetail']['ocd_child_name']) ? $result['SurveyDetail']['ocd_child_name'] : 'NULL',
//                                isset($result['MonitoringFormData']['ocmd_social_group']) && !empty($result['MonitoringFormData']['ocmd_social_group']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']] : 'NULL',
                                isset($result['MonitoringFormData']['ocmd_class_id']) && !empty($result['MonitoringFormData']['ocmd_class_id']) ? $result['MonitoringFormData']['ocmd_class_id'] : 'NULL',
                                isset($result['MonitoringFormData']['ocmd_attendance']) && !empty($result['MonitoringFormData']['ocmd_attendance']) ? $result['MonitoringFormData']['ocmd_attendance'] == '1' ? 'Present': 'Absent' : 'NULL',
                                (isset($result['MonitoringFormData']['ocmd_attendance']) && $result['MonitoringFormData']['ocmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['ocmd_language']) && !empty($result['MonitoringFormData']['ocmd_language']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_language']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_language']] : 'NULL'),
                                (isset($result['MonitoringFormData']['ocmd_attendance']) && $result['MonitoringFormData']['ocmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['ocmd_math']) && !empty($result['MonitoringFormData']['ocmd_math']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_math']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_math']] : 'NULL'),
                                //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column
                                isset($result['SurveyDetail']['ocd_is_child_disabled']) ? ($result['SurveyDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No' : 'NA',
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_date_added'])) . '##DateFormat'
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Children Monitoring List exported into excel.';
                    }
                } else if ($type == 'womenMonitoring') {
                    //Get Users List from DB Table

                    $query = $this->OoscWomenMonitoringFormTempDetail->getAllforQuickExport($filter_options, $limit);
                    $results = $query;

                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
//                        array('label' => __('Shiksha Sevak / KRP name')),
                        array('label' => __('Form Id')),
                        array('label' => __('KRP Name')),
                        //BOC neeraj.kumar@velsof.com : 24-Feb-2020
                        array('label' => __('District Name')),
                        array('label' => __('Block Name')),
                        array('label' => __('Panchayat Name')),
                        array('label' => __('Habitation Name')),
                        array('label' => __('Coaching Center')),
                        array('label' => __('Monitoring Date')),
                        array('label' => __('Song Practice')),
                        array('label' => __('Monthly Activity')),
                        array('label' => __('TLM Availability')),
                        array('label' => __('Latitude')),
                        array('label' => __('Longitude')),
                        
                        array('label' => __('Women Name')),
//                        array('label' => __('Social Group')),                         
                        array('label' => __('Attendance')), 
                        array('label' => __('Language')), 
                        array('label' => __('Math')),
                        
                        array('label' => __('Added On')),
                    );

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
					
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
//                                $result['OoscUser']['ou_user_first_name'] . ' ' . $result['OoscUser']['ou_user_last_name'] . ' (' . $result['OoscUser']['ou_user_name'] . ')',
                                $result['OoscWomenMonitoringFormTempDetail']['owmfd_form_id'],
                                $result['OoscWomenMonitoringFormTempDetail']['owmfd_krp_user_name'],
                                //BOC neeraj.kumar@velsof.com : Added District and block
                                isset($result['District']['od_district_name']) ? $result['District']['od_district_name'] : 'NA',
                                isset($result['Block']['ob_block_name']) ? $result['Block']['ob_block_name'] : 'NA',
                                $result['OoscWomenMonitoringFormTempDetail']['owmfd_panchayat_name'],
                                $result['OoscWomenMonitoringFormTempDetail']['owmfd_habitation_name'],
                                $result['OoscWomenMonitoringFormTempDetail']['owmfd_coaching_center'],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscWomenMonitoringFormTempDetail']['owmfd_monitoring_date'])) . '##DateFormat',
                                ($result['OoscWomenMonitoringFormTempDetail']['owmfd_song_practice'] == '1') ? 'Yes' : 'No',
                                ($result['OoscWomenMonitoringFormTempDetail']['owmfd_monthly_activity'] == '1') ? 'Yes' : 'No',
                                ($result['OoscWomenMonitoringFormTempDetail']['owmfd_tlm_availability'] == '1') ? 'Yes' : 'No',
                                "'" . $result['OoscWomenMonitoringFormTempDetail']['owmfd_latitude'],
                                "'" . $result['OoscWomenMonitoringFormTempDetail']['owmfd_longitude'],
                                
                                isset($result['SurveyDetail']['owd_women_name']) && !empty($result['SurveyDetail']['owd_women_name']) ? $result['SurveyDetail']['owd_women_name'] : 'NULL',
//                                isset($result['MonitoringFormData']['owmd_social_group']) && !empty($result['MonitoringFormData']['owmd_social_group']) && isset($dropdownContentList[$result['MonitoringFormData']['owmd_social_group']]) ? $dropdownContentList[$result['MonitoringFormData']['owmd_social_group']] : 'NULL',
                                isset($result['MonitoringFormData']['owmd_attendance']) && !empty($result['MonitoringFormData']['owmd_attendance']) ? $result['MonitoringFormData']['owmd_attendance'] == '1' ? 'Present': 'Absent' : 'NULL',
                                (isset($result['MonitoringFormData']['owmd_attendance']) && $result['MonitoringFormData']['owmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['owmd_language']) && !empty($result['MonitoringFormData']['owmd_language']) && isset($dropdownContentList[$result['MonitoringFormData']['owmd_language']]) ? $dropdownContentList[$result['MonitoringFormData']['owmd_language']] : 'NULL'),
                                (isset($result['MonitoringFormData']['owmd_attendance']) && $result['MonitoringFormData']['owmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['owmd_math']) && !empty($result['MonitoringFormData']['owmd_math']) && isset($dropdownContentList[$result['MonitoringFormData']['owmd_math']]) ? $dropdownContentList[$result['MonitoringFormData']['owmd_math']] : 'NULL'),
                                
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscWomenMonitoringFormTempDetail']['owmfd_date_added'])) . '##DateFormat'
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Women Monitoring List exported into excel.';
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

}
