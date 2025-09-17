<?php

class ReportsController extends AppController {
	
    // Model uses
	public $uses = array('OoscDistrict','OoscReports','OoscConfigureData', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert','OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscChildByReporterTempDetails');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    //public $components = array('Security');

	public $sub_indicators = [0=>'OoscDiseCode.odc_rural_urban_status',1=>'OoscHouseholdTempDetail.ohd_social_group',2=>'OoscHouseholdTempDetail.ohd_religion',3=>'OoscHouseholdTempDetail.ohd_main_occupation',4=>'OoscHouseholdTempDetail.ohd_is_in_bpl',5=>'OoscHouseholdTempDetail.ohd_household_gender',6=>'OoscHouseholdTempDetail.ohd_migration_category'];
    //array used in the number/percent of children report section.
	public $distributionByType = [2=>'ocd_disability_type',9=>'ocd_child_status',10=>'ocd_education_status',11=>'ocd_dropout_class',14=>'ocd_enrol_plan',15=>'ocd_where_enrol'];
	public $distributionByArray =[10=>'ocd_education_status',11=>'ocd_dropout_class',12=>'ocd_covid_status',13=>'ocd_first_reason',14=>'ocd_enrol_plan',15=>'ocd_where_enrol'];
	
	public $indicator_used =0;
	public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('');
    }
	
	//comment missing
	public function householdIndicatorListing(){
		 // Access permission
        $access_permission = false;
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "householdIndicatorListing"))),
            array("title" => "Household Indicators", "url" => Router::url(array("controller" => "reports", "action" => "householdIndicatorListing"))),
        );
		if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
		if ($this->Session->check('indicator_list_search_details_conditions')) {
			$this->Session->delete('indicator_list_search_details_conditions');
		}
		// Check permission to change api version
        if (parent::checkPermission('view_report')) {
            $access_permission = true;
        }
        
        // Set pagetitle in variable
        $this->set('pagetitle', "Household Indicators");
        
      
		
		
		// $householdIndicators = array('Number of families','Number of families members (Total, Male and Female)','# children aged  3-5+   Years ','# children aged  6-13+ Years ',
		// '# children aged  14-17+   years ','Distribution of families by months in which they migrated from the native place ','Distribution of families by months in which they will return to the native place',
		// 'Distribution of families by migration place','Distribution of families by state/UT where where they migrated','Distribution of families by who migragted from the family'
		// );
		$householdIndicators = array('Number of families','Children aged 3-5 years','Children aged 6-13 years',
		'Children aged 14-17+ years','Distribution of families by months in which they migrated from the native place ','Distribution of families by months in which they will return to the native place',
		'Distribution of families by migration place','Distribution of families by state or UT where they migrated','Distribution of families by who migragted from the family'
		);
		
		
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        
        if ($access_permission) {
            
             $this->set('householdIndicators', $householdIndicators);  
			
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
		 
		
    }
	
	public function summary(){
		
		 // Access permission
        $access_permission = false;
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "summary"))),
            array("title" => "Summary Indicators", "url" => Router::url(array("controller" => "reports", "action" => "summary"))),
        );
		// Check permission to change api version
        if (parent::checkPermission('view_report')) {
            $access_permission = true;
        }
        if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
		if ($this->Session->check('indicator_list_search_details_conditions')) {
			$this->Session->delete('indicator_list_search_details_conditions');
		}
        // Set pagetitle in variable
        $this->set('pagetitle', "Summary Indicators");
        
      
		
		
		$summaryIndicators['(A)3-5 years'] = array(' Population','Children enrolled in Anganwari centre','Children enrolled in pre-primary classes'
		);
		
		$summaryIndicators['(B)6-17 years'] = array(' Population','Currently Enrolled in school and attending  regularly','Currently Enrolled in school and not attending  regularly','Out-of-school , who are never enrolled','Out-of-school , who are dropout or enrolled but not attending school','Out-of-school  , both never enrolled and dropout');
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        
        if ($access_permission) {
            
             $this->set('summaryIndicators', $summaryIndicators);  
		} else {
            // No access permission
            parent::showNoAccess();
        }
	}
	
	public function number_percent_of_child(){
		
		 // Access permission
        $access_permission = false;
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "number_percent_of_child"))),
            array("title" => "Number/Percent of Children Indicators", "url" => Router::url(array("controller" => "reports", "action" => "number_percent_of_child"))),
        );
		// Check permission to change api version
        if (parent::checkPermission('view_report')) {
            $access_permission = true;
        }
        if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
		if ($this->Session->check('indicator_list_search_details_conditions')) {
			$this->Session->delete('indicator_list_search_details_conditions');
		}
        // Set pagetitle in variable
        $this->set('pagetitle', "Number/Percent of Children Indicators");
        
            //<!--corrected the spelling of 'aadhaar' form 'aadhar'. By Saurav Choudhary on 08-Jan-2022. Bug #127042-->
		$childrenCount = array('Number of OoSC- CWSN','Share of CWSN in total OoSC','Number of OoSC- CWSN by type of disability',
		'Number of OoSC (10+)- Married','Share of married children in total OoSC','Aadhaar is available and shown ','Aadhaar is available but not ready to show ','Registered for Aadhaar but card is not available ',
		'Not registered for Aadhaar ','Number of OoSC by child status','Children by education status','Distribution of children by class of dropout ','Children dropout or not attending school due to impact of COVID-19','Distribution of children by reasons',
		'Distribution of OOSC by planning','Distribution of OOSC by admission status', 'Number of OoSC'
		);
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        
        if ($access_permission) {
            
             $this->set('childrenCount', $childrenCount);   
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
	}
	
	public function householdIndicator(){
		
		 // Access permission
        $access_permission = false;
		
		$buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "reports", "action" => "householdIndicator"))),
        );
		
		
        // Set buttons in variable
        $this->set('buttons', $buttons);
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "householdIndicatorListing"))),
            array("title" => "Household Indicators", "url" => Router::url(array("controller" => "reports", "action" => "householdIndicatorListing"))),
        );
		if(isset($this->params->query) && count($this->params->query)>0){
			$this->request->data = $this->params->query['data'];
		}
		
        // Set pagetitle in variable
        $this->set('pagetitle', "Household Reports");
        // Check permission to change api version
         // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'reports') && isset($this->params['action']) && ($this->params['action'] == 'householdIndicator')) {
            // Check permission to view household list
            if (parent::checkPermission('view_report')) {//needs to change permissions for reports
                $access_permission = true;
            }
        }
		
		//fetching diistrict, block, village and schools so that we can access them using id's
		$blocks = array();
		$villages = array();
		$schools = array();
		
		//preparing an array for the header and sub headers for the table for the indicator and sub-indicator.
		$header_and_subheader = $this->prepareHeader();
		$this->set('header_and_subheader',$header_and_subheader);
		
		
		$householdIndicators = 0;
		$main_indicator='';
		$language_id =1;
		$sub_indicators=array();
		
		$sub_indicators = array('Location (Rural/Urban)','Social group','Religion',
					'Occupation','BPL/APL','Gender of the head of the household',
					'Migration'
		);
		
		if(isset($this->params->pass) && count($this->params->pass)>0){
			$main_indicator = $this->params->pass[0];
			$householdIndicators = $this->params->pass[1];
			if(in_array($householdIndicators,[4,5])){
				$sub_indicators = array(0=>'Location (Rural/Urban)',1=>'Social group');
			}elseif(in_array($householdIndicators,[8])){
				$sub_indicators = array(0=>'Location (Rural/Urban)',1=>'Social group',6=>'Migration');
			}
		}
		
		//to print row of months.
		$months = array(); 
		
		$types = array();
		
		
		
		//checking for the sub_indicator converting into array so that flow of code does not affected.
		if(isset($this->params->query) && count($this->params->query)>0){
			$this->request->data = $this->params->query['data'];
			if(in_array($householdIndicators,[4,5])){
				$this->request->data['sub_indicator'] = array(0=>$this->request->data['sub_indicator']);
				$months =['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sept','Oct','Nov','Dec'];
				
			}elseif(in_array($householdIndicators,[6])){
				$types =  $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'where_they_migrated');
				$temp_array = array();
					foreach($types as $values){
						$temp_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
					}
				$types = $temp_array;
				$months = $types;
				$this->request->data['sub_indicator'] = array(0=>$this->request->data['sub_indicator']);
			}elseif($householdIndicators == 8){
				$types =  $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'who_migrated');
				$temp_array = array();
					foreach($types as $values){
						$temp_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
					}
				$types = $temp_array;
				$months = $types;
				$this->request->data['sub_indicator'] = array(0=>$this->request->data['sub_indicator']);
			}elseif($householdIndicators==7){
				$types =  $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'state');
				$temp_array = array();
					foreach($types as $values){
						$temp_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
					}
				$types = $temp_array;
				$months = $types;
				$this->request->data['sub_indicator'] = array(0=>$this->request->data['sub_indicator']);
			}
		}
		
		
		
		//setting global variable so that we get to know whether percentage needs to displayed in reports or not.
		$this->indicator_used = $householdIndicators;
		$params =$householdIndicators.'-'.$main_indicator; 
		$this->set('params',$params);
		
		// Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('main_indicator', $main_indicator);
        $this->set('householdIndicators', $householdIndicators);
        $this->set('sub_indicators', $sub_indicators);
        $this->set('months', $months);
		
		
        
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'reports');
            
            $district_details = $this->OoscDistrict->getAll();
			$temporary_array = array();
			foreach($district_details as $key => $value){
				$temporary_array[$value['OoscDistrict']['od_id']] = $value['OoscDistrict']['od_district_name'];
			}
			
            $this->set('district_details', $district_details);
            $district_details = $temporary_array;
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
            
            $search = false;
            $indicator_search_details = array();
            $indicator_search_details['indicator_search_details'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                //BOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                'village' => '',
                'dise_code'=> '',//new index to store schools from filter.
                'indicator'=>'',//new index to store indicator from filter.
                'sub-indicator'=>'',//new index to store sub-indicator from filter.
                //EOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                'survey_year' => '',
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
                $area_based_access_condition[]['ohd_user_id'] = $user_id;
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
                //Added to fix the issue mentioned in http://pm.veldev.com/issues/124309
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['ohd_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }else{
                    $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
                }
            }
            //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
            else if($user_type_id == 5 || $user_type_id == 6) {//ask sir for this.
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
                    $area_based_access_condition[]['ohd_cluster_id'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                }
            }
            //Showing all the survey details of the block for the Block officer.
            else if($user_type_id == 4) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $area_based_access_condition[]['ohd_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                }
            }
            //Showing all the survey details of the district for the District officer.
            else if($user_type_id == 3) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $area_based_access_condition[]['ohd_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                }
            }
            
            $this->set('user_id', $user_id);
            $this->set('user_type_id', $user_type_id);
            $this->set('userAreaDetails', $userAreaDetails);
            
            //parameter used to tell data need to be displayed which kind of location.
			$location_type = '';
            //BOC: Setting filter according to the user's area.
            if (!$this->Session->check('indicator_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        //BOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                        $this->request->data['school'] = $userAreaDetails[0]['OoscUserArea']['oua_school_id'];
                        $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                        //EOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                       
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['school'] = '';
                       $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //District Officer filters
				else if($user_type_id == '3' ) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                }
            }
            //EOC: Setting filter according to the user's area.
            $conditions = array();
            $results = array();
			$location_array= array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
				
				if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $indicator_search_details['indicator_search_details'] = array(
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'school' => isset($post_data['school']) ? $post_data['school'] : '',
                        'indicator' => isset($post_data['indicator']) ? $post_data['indicator'] : '',
                        'sub_indicator' => isset($post_data['sub_indicator']) ? $post_data['sub_indicator'] : '',
                        'date_range' => isset($post_data['date_range']) ? $post_data['date_range'] : '',
                        //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                        'survey_year' => isset($post_data['survey_year']) ? $post_data['survey_year'] : '',
                    );
                    //setting indicator and sub-indicator is set than setting them condiction variable so that it can goes into export jobs
					$area_based_access_condition[]['indicator'] = isset($post_data['indicator']) ? $post_data['indicator'] : '';
					$area_based_access_condition[]['sub_indicator'] = isset($post_data['sub_indicator']) ? $post_data['sub_indicator'] : '';
					$area_based_access_condition[]['ohd_dise_code_id'] = isset($post_data['school']) ? $post_data['school'] : '';
					
				if(isset($post_data['indicator']) && $post_data['indicator']==0){ 	
                    //Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
						
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						$location_array = $temporary_array;
						$location_type = 'Schools';
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->fetchHouseholdLocationWise('school',$post_data['school'],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->householsdDataByIndicator('dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->fetchHouseholdLocationWise('schools_by_village',$post_data['village'],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->householsdDataByIndicator('village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->fetchHouseholdLocationWise('village',$post_data['block'],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->householsdDataByIndicator('block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->fetchHouseholdLocationWise('block',$post_data['district'],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->householsdDataByIndicator('district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->fetchHouseholdLocationWise('district','',$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->householsdDataByIndicator('district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
								$results[$post_indicator] = $this->viewFormat('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
					}
				}elseif(isset($post_data['indicator']) && $post_data['indicator']==1){ 
					
					//Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
					
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						$location_array = $temporary_array;
						$location_type = 'Schools';
					
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('3_5_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('3_5_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
					
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('3_5_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('3_5_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								// print_r($results);die;
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('3_5_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('3_5_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('3_5_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('3_5_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('3_5_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('3_5_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
					}
				}elseif(isset($post_data['indicator']) && $post_data['indicator']==2){ 
					
					//Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
					
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						$location_array = $temporary_array;
						$location_type = 'Schools';
					
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('6_13_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('6_13_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('6_13_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('6_13_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								// print_r($results);die;
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('6_13_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('6_13_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('6_13_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('6_13_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('6_13_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('6_13_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
								$results[$post_indicator] = $this->viewFormat('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
					}
				}elseif(isset($post_data['indicator']) && $post_data['indicator']==3){ 
					
					//Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
					
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						$location_array = $temporary_array;
						$location_type = 'Schools';
					
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('14_18_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('14_18_yr_members','dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('14_18_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
					
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('14_18_yr_members','village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								$results[$post_indicator] = $this->viewFormat('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('14_18_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('14_18_yr_members','block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('14_18_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('14_18_yr_members','district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewFormat('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroupLocation('14_18_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewFormat('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->childrenCountAgeGroup('14_18_yr_members','district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
								$results[$post_indicator] = $this->viewFormat('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
					}
				}elseif(isset($post_data['indicator']) && in_array($post_data['indicator'],[4,5,6,7,8])){ 
				
					//Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
					
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						$location_array = $temporary_array;
						
						$location_type = 'Schools';
					
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
								//calling functionn that return data in required view format.
									$results[$post_indicator] = $this->householdMigrationView('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
									$results[$post_indicator] = $this->householdMigrationView('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}
						}
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->householdMigrationView('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
									$results[$post_indicator] = $this->householdMigrationView('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
								//calling functionn that return data in required view format.
									$results[$post_indicator] = $this->householdMigrationView('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
						
								if(in_array($post_data['indicator'],[4,5])){
									$results[$post_indicator] = $this->householdMigrationView('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                    
						$search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
								//calling functionn that return data in required view format.
									$results[$post_indicator] = $this->householdMigrationView('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
									$results[$post_indicator] = $this->householdMigrationView('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
				
                                                                if(in_array($post_data['indicator'],[4,5])){
								//calling functionn that return data in required view format.
									$results[$post_indicator] = $this->householdMigrationView('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->countMigrationFamilies($main_indicator,'district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								if(in_array($post_data['indicator'],[4,5])){
									$results[$post_indicator] = $this->householdMigrationView('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								}else{
									$results[$post_indicator] = $this->viewMigrationHousehold('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$types);
								}
							}
						}
					}
				}
				
				$count_for_headerspan = 0;
				 //if Multiple selection is there and we have to prepare data in that format.for one location we have all others values. 
				$output=array();
				if(isset($results) && count($results)>1){
					foreach($results as $key_result => $value){
						$count_for_headerspan += count($header_and_subheader['sub_headers'][$key_result]) +1;
						foreach($value as $key => $val){
							if(array_key_exists($key,$output)){
								foreach($val['count'] as $key_count => $count_index_value){
									$output[$key]['count'][$key_count.'_'.$key.'_'.$key_result] =  $count_index_value; 
								}
								}else{
									$output[$key] =  $val; 
								}
							}
						}
						$results = $output;
					}elseif(isset($results[$post_data['sub_indicator'][0]])){
						$results = $results[$post_data['sub_indicator'][0]] ;
						$count_for_headerspan = count($header_and_subheader['sub_headers'][$post_data['sub_indicator'][0]]) +1;
						
					}
					$this->set('count_for_headerspan',$count_for_headerspan);
					//EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
					//if nothing is selected then show a message to the end-user..
					$message ='Please select the indicators to generate the Report.';
					$this->set('message',$message);
					$this->set('main_indicator',$main_indicator);
					
                }
            }else{
				//if nothing is selected then show a message to the end-user..
				$message ='Please select the indicators to generate the Report.';
				$this->set('message',$message);
			}
			
            $this->set('location_type',$location_type);
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('indicator_list_search_details', $indicator_search_details);
                $conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
                $this->Session->write('indicator_list_search_details_conditions', $conditions);
            }
            
            $this->set('location_array',$location_array);
			
            if ($this->Session->check('indicator_list_search_details')) {
                
                $this->set('indicator_search_details', $this->Session->read('indicator_list_search_details'));
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('indicator_list_search_details')['indicator_search_details']['district']);
                $this->set('block_details', $block_details);
                
                //BOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                
                
                //Village
                if (isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['block']) && !empty($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'])) {
                    $extra_condition = array();
                    if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
					$school_details = array();
					
					if(isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['village']) && ($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'] != '')){
						
						$school_details = $this->OoscDiseCode->getSchoolsByVillageDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['village'],'',$extra_condition);
					}
					
                    //Village
                    //$village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat'], '',$extra_condition);
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'], '', $extra_condition);
					
				   $this->set('village_details', $village_details);
                    $this->set('school_details', $school_details);
                }
                
                //EOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('indicator_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('indicator_search_details', $indicator_search_details);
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
            
            if (count($results)>0) {
				$this->set('exportOptions',base64_encode(json_encode($results)));
                $this->set('results', $results);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
            
            //EOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
        } else {
            // No access permission
            parent::showNoAccess();
        }
	}
	

   //function to handle the view of the summary indicators to populate them on the basis of location Author @PUlkit DHaka on 05-July-2021.
   public function summaryIndicator(){
		
	 // Access permission
        $access_permission = false;
		
		$buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "reports", "action" => "summaryIndicator"))),
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "summary"))),
            array("title" => "Summary Indicators", "url" => Router::url(array("controller" => "reports", "action" => "summary"))),
        );
		if(isset($this->params->query) && count($this->params->query)>0){
			$this->request->data = $this->params->query['data'];
		}
		
        // Set pagetitle in variable
        $this->set('pagetitle', "Summary Reports");
        // Check permission to change api version
         // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'reports') && isset($this->params['action']) && ($this->params['action'] == 'summaryIndicator')) {
            // Check permission to view household list
            if (parent::checkPermission('view_report')) {//needs to change permissions for reports
                $access_permission = true;
            }
        }
		
		//fetching diistrict, block, village and schools so that we can access them using id's
		$blocks = array();
		$villages = array();
		$schools = array();
		
		//preparing an array for the header and sub headers for the table for the indicator and sub-indicator.
		$header_and_subheader = $this->prepareHeader();
		$this->set('header_and_subheader',$header_and_subheader);
		
		
		$householdIndicators = 0;
		$main_indicator='';
		$sub_indicators=array();
		
		if(isset($this->params->pass) && count($this->params->pass)>0){
			$main_indicator = $this->params->pass[0];
			$ageGroup = $this->params->pass[1];
			$householdIndicators = $this->params->pass[2];
		}	
		
		$sub_indicators = array('Location (Rural/Urban)','Social group','Religion',
					'Occupation','BPL/APL','Gender of the head of the household',
					'Migration'
		);
		
		
		// Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('main_indicator', $main_indicator);
        $this->set('householdIndicators', $householdIndicators);
        $this->set('ageGroup', $ageGroup);
        $this->set('sub_indicators', $sub_indicators);
        
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'reports');
            $this->set('params', 'Household Indicators');
            
            $district_details = $this->OoscDistrict->getAll();
			$temporary_array = array();
			foreach($district_details as $key => $value){
				$temporary_array[$value['OoscDistrict']['od_id']] = $value['OoscDistrict']['od_district_name'];
			}
			
            $this->set('district_details', $district_details);
            $district_details = $temporary_array;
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
            
            $search = false;
            $indicator_search_details = array();
            $indicator_search_details['indicator_search_details'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                //BOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                'village' => '',
               'dise_code'=> '',//new index to store schools from filter.
			   'indicator'=>'',//new index to store indicator from filter.
			   'sub-indicator'=>'',//new index to store sub-indicator from filter.
                //EOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                'survey_year' => '',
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
                $area_based_access_condition[]['ohd_user_id'] = $user_id;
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
                //Added to fix the issue mentioned in http://pm.veldev.com/issues/124309
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['ohd_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }else{
                    $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
                }
            }
            //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
            else if($user_type_id == 5 || $user_type_id == 6) {//ask sir for this.
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
                    $area_based_access_condition[]['ohd_cluster_id'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                }
            }
            //Showing all the survey details of the block for the Block officer.
            else if($user_type_id == 4) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $area_based_access_condition[]['ohd_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                }
            }
            //Showing all the survey details of the district for the District officer.
            else if($user_type_id == 3) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $area_based_access_condition[]['ohd_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                }
            }
            
            $this->set('user_id', $user_id);
            $this->set('user_type_id', $user_type_id);
            $this->set('userAreaDetails', $userAreaDetails);
            
            //parameter used to tell data need to be displayed which kind of location.
			$location_type = '';
            //BOC: Setting filter according to the user's area.
            if (!$this->Session->check('indicator_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        //BOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                        $this->request->data['school'] = $userAreaDetails[0]['OoscUserArea']['oua_school_id'];
                        $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                        //EOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                       
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['school'] = '';
                       $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //District Officer filters
				else if($user_type_id == '3' ) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                }
            }
            //EOC: Setting filter according to the user's area.
            $conditions = array();
            $results = array();
			$location_array= array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
				
				if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $indicator_search_details['indicator_search_details'] = array(
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'school' => isset($post_data['school']) ? $post_data['school'] : '',
                        'indicator'=>isset($post_data['indicator']) ? $post_data['indicator'] : '',
                        'sub_indicator'=>isset($post_data['sub_indicator']) ? $post_data['sub_indicator'] : '',
                        'date_range' => isset($post_data['date_range']) ? $post_data['date_range'] : '',
                        //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                        'survey_year' => isset($post_data['survey_year']) ? $post_data['survey_year'] : '',
                    );
				
				  //Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
						
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						
						$location_array = $temporary_array;
						$location_type = 'Schools';
						
						foreach($post_data['sub_indicator'] as $post_indicator){
							
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
			
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewSummary('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'dise_code',$post_data['school'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
				
								$results[$post_indicator] = $this->viewSummary('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewSummary('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'village',$post_data['village'],'ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								// print_r($results);die;
								$results[$post_indicator] = $this->viewSummary('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewSummary('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'block',$post_data['block'],'ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewSummary('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
                                                            //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewSummary('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'district',$post_data['district'],'ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
								
								$results[$post_indicator] = $this->viewSummary('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						foreach($post_data['sub_indicator'] as $post_indicator){	
							if(isset($post_indicator) && $post_indicator ==0){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
				
								//calling functionn that return data in required view format.
								$results[$post_indicator] = $this->viewSummary('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
								
							}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
								//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
								$results[$post_indicator] = $this->OoscHouseholdTempDetail->summaryChildCountAgeGroup($main_indicator,$ageGroup,'district',$post_data['district'],'ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
								$results[$post_indicator] = $this->viewSummary('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
							}
						}
					}
				
				$count_for_headerspan = 0;
				//if Multiple selection is there and we have to prepare data in that format.for one location we have all others values. 
				$output=array();
				if(isset($results) && count($results)>1){
					foreach($results as $key_result => $value){
						$count_for_headerspan += (count($header_and_subheader['sub_headers'][$key_result])*8)+2;
						foreach($value as $key => $val){
							
							if(array_key_exists($key,$output)){
									foreach($val['count'] as $key_count => $count_index_value){
										if($key == 'total'){
											$output[$key]['count'][$key_count.'_row_wise_'.$key_result] =  $count_index_value; 
										}else{
											$output[$key]['count'][$key_count.'_'.$key.'_'.$key_result] =  $count_index_value; 
										}
									}
								}else{
									$output[$key] =  $val; 
								}
							}
						}
						$results = $output;
					}elseif(isset($results[$post_data['sub_indicator'][0]])){
						$results = $results[$post_data['sub_indicator'][0]];
						$count_for_headerspan = (count($header_and_subheader['sub_headers'][$post_data['sub_indicator'][0]])*8) +2;
					}
					$this->set('count_for_headerspan',$count_for_headerspan);
					//EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
					//if nothing is selected then show a message to the end-user..
					$message ='Please select the indicators to generate the Report.';
					$this->set('message',$message);
					$this->set('main_indicator',$main_indicator);
					
                }
            }else{
				//if nothing is selected then show a message to the end-user..
				$message ='Please select the indicators to generate the Report.';
				$this->set('message',$message);
			}
			
            $this->set('location_type',$location_type);
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('indicator_list_search_details', $indicator_search_details);
                $conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
                $this->Session->write('indicator_list_search_details_conditions', $conditions);
            }
            
            $this->set('location_array',$location_array);
			
            if ($this->Session->check('indicator_list_search_details')) {
                
                $this->set('indicator_search_details', $this->Session->read('indicator_list_search_details'));
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('indicator_list_search_details')['indicator_search_details']['district']);
                $this->set('block_details', $block_details);
                
                //BOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                
                
                //Village
                if (isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['block']) && !empty($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'])) {
                    $extra_condition = array();
                    if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
					$school_details = array();
					
					if(isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['village']) && ($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'] != '')){
						
						$school_details = $this->OoscDiseCode->getSchoolsByVillageDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['village'],'',$extra_condition);
					}
					
                    //Village
                    //$village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat'], '',$extra_condition);
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'], '', $extra_condition);
					
				   $this->set('village_details', $village_details);
                    $this->set('school_details', $school_details);
                }
                
                //EOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('indicator_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('indicator_search_details', $indicator_search_details);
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
            
            if (count($results)>0) {
                $this->set('results', $results);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
            
            //EOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
        } else {
            // No access permission
            parent::showNoAccess();
        }
   }
   
   
	
	//function to fetch reports for the Number/Percent of Children Indicators reports Author @Pulkit Dhaka on 06-07-2021.
	public function numberPercentChildrenIndicator(){
		// Access permission
        $access_permission = false;
		
		
		$buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "reports", "action" => "numberPercentChildrenIndicator"))),
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Reports", "url" => Router::url(array("controller" => "reports", "action" => "number_percent_of_child"))),
            array("title" => "Number/Percent of Children Indicators", "url" => Router::url(array("controller" => "reports", "action" => "number_percent_of_child"))),
        );
		
		
        // Set pagetitle in variable
        $this->set('pagetitle', "Number/Percent of Children Reports");
        // Check permission to change api version
         // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'reports') && isset($this->params['action']) && ($this->params['action'] == 'numberPercentChildrenIndicator')) {
            // Check permission to view household list
            if (parent::checkPermission('view_report')) {//needs to change permissions for reports
                $access_permission = true;
            }
        }
		
		//fetching diistrict, block, village and schools so that we can access them using id's
		$blocks = array();
		$villages = array();
		$schools = array();
		
		//preparing an array for the header and sub headers for the table for the indicator and sub-indicator.
		$header_and_subheader = $this->prepareHeader();
		$this->set('header_and_subheader',$header_and_subheader);
		$language_id =1;
		
		$householdIndicators = 0;
		$main_indicator='';
		$sub_indicators= array(0=>'Location (Rural/Urban)',1=>'Social group',4=>'BPL/APL',6=>'Migration');
		$types = array();
		$ageGroup = array('5'=>'3-5+ years','10'=>'6-10+ years','13'=>'11-13+ years','15'=>'14-15+ years','17'=>'16-17+ years');
		
		
		
		if(isset($this->params->pass) && count($this->params->pass)>0){
			$main_indicator = $this->params->pass[0];
			$householdIndicators = $this->params->pass[1];
			if(in_array($householdIndicators,[2,9,10,13,11,12,9,14,15,])){
				if($householdIndicators == 2){
					$sub_indicators = array('Location (Rural/Urban)','Social group');
					$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'disability_type');
				}elseif($householdIndicators == 10){
					$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'education_status');
					 $sub_indicator_array = array();
					foreach($types as $values){
						
							$sub_indicator_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
						
					}
					$types = $sub_indicator_array;
				}elseif($householdIndicators == 11){
					$types =  $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'class');
					 $sub_indicator_array = array();
					foreach($types as $values){
						
							$sub_indicator_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
						
					}
					$types = $sub_indicator_array;
				}elseif($householdIndicators == 14){
					$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'planningInformation', 'enrol_plan');
					foreach($types as $values){
						
							$sub_indicator_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
						
					}
					$types = $sub_indicator_array;
				}elseif($householdIndicators == 15){
					$types =  $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'enrolmentInformation', 'where_enrol');
					foreach($types as $values){
						
							$sub_indicator_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
					}
					$types = $sub_indicator_array;
				}elseif($householdIndicators == 9){
					$sub_indicators = array(0=>'Location (Rural/Urban)',1=>'Social group',4=>'BPL/APL');
					$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'child_status');
				}elseif($householdIndicators == 13){
					 $types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
					 $sub_indicator_array = array();
					foreach($types as $values){
						if($values['OoscDropdownContent']['odrc_id'] !=57){
							$sub_indicator_array[$values['OoscDropdownContent']['odrc_id']] = $values['OoscDropdownValue']['odv_value'];
						}
					}
					$types = $sub_indicator_array;
				}elseif($householdIndicators == 12){
					 $types = array(356=>'No',355=>'Yes');
				}
				
			}else if($householdIndicators == 3){
				$sub_indicators = array('Location (Rural/Urban)','Social group');
				$ageGroup = array('10'=>'6-10+ years','13'=>'11-13+ years','15'=>'14-15+ years','17'=>'16-17+ years');
			}elseif($householdIndicators == 0){
				$sub_indicators = array('Location (Rural/Urban)','Social group');
				
			}elseif($householdIndicators == 1){
				$sub_indicators = array('Location (Rural/Urban)','Social group');
				
			}elseif($householdIndicators == 4){
				$sub_indicators = array('Location (Rural/Urban)','Social group');
				$ageGroup = array('10'=>'6-10+ years','13'=>'11-13+ years','15'=>'14-15+ years','17'=>'16-17+ years');
			}elseif($householdIndicators == 16){
				$sub_indicators = array('Location (Rural/Urban)','Social group',6=>'Migration');
				$ageGroup = array('10'=>'6-10+ years','13'=>'11-13+ years','15'=>'14-15+ years','17'=>'16-17+ years');
			}
			
		}	
		
		if(isset($this->params->query) && count($this->params->query)>0){
			$this->request->data = $this->params->query['data'];
			if(in_array($householdIndicators,[2,9])){
				$this->request->data['sub_indicator'] = array(0=>$this->request->data['sub_indicator']);
			}
		}
		$this->indicator_used = $householdIndicators;
		
		// Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('main_indicator', $main_indicator);
        $this->set('householdIndicators', $householdIndicators);
        $this->set('ageGroup', $ageGroup);
        $this->set('types', $types);
        
        $this->set('sub_indicators', $sub_indicators);
        
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'reports');
            $this->set('params', 'Household Indicators');
            
            $district_details = $this->OoscDistrict->getAll();
			$temporary_array = array();
			foreach($district_details as $key => $value){
				$temporary_array[$value['OoscDistrict']['od_id']] = $value['OoscDistrict']['od_district_name'];
			}
			
            $this->set('district_details', $district_details);
            $district_details = $temporary_array;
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
            
            $search = false;
            $indicator_search_details = array();
            $indicator_search_details['indicator_search_details'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                //BOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                'village' => '',
               'dise_code'=> '',//new index to store schools from filter.
			   'indicator'=>'',//new index to store indicator from filter.
			   'sub-indicator'=>'',//new index to store sub-indicator from filter.
			   'age_group'=>'',//new index to store age group of childrens to populate data.
                //EOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                'survey_year' => '',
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
                $area_based_access_condition[]['ohd_user_id'] = $user_id;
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
                //Added to fix the issue mentioned in http://pm.veldev.com/issues/124309
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['ohd_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }else{
                    $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
                }
            }
            //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
            else if($user_type_id == 5 || $user_type_id == 6) {//ask sir for this.
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
                    $area_based_access_condition[]['ohd_cluster_id'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                }
            }
            //Showing all the survey details of the block for the Block officer.
            else if($user_type_id == 4) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $area_based_access_condition[]['ohd_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                }
            }
            //Showing all the survey details of the district for the District officer.
            else if($user_type_id == 3) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $area_based_access_condition[]['ohd_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                }
            }
            
            $this->set('user_id', $user_id);
            $this->set('user_type_id', $user_type_id);
            $this->set('userAreaDetails', $userAreaDetails);
            
            //parameter used to tell data need to be displayed which kind of location.
			$location_type = '';
            //BOC: Setting filter according to the user's area.
            if (!$this->Session->check('indicator_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        //BOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                        $this->request->data['school'] = $userAreaDetails[0]['OoscUserArea']['oua_school_id'];
                        $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                        //EOC : Enabled village filter for surveyor and planning officer. By Saurav Choudhary (saurav.chaudhary@velsof.com)
                       
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['school'] = '';
                       $this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                    //District Officer filters
				else if($user_type_id == '3' ) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['village'] = '';
						$this->request->data['school'] = '';
						$this->request->data['indicator'] = '';
                        $this->request->data['sub_indicator'] = '';
                    }
                }
            }
            //EOC: Setting filter according to the user's area.
            $conditions = array();
            $results = array();
			$location_array= array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
				
				if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $indicator_search_details['indicator_search_details'] = array(
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'school' => isset($post_data['school']) ? $post_data['school'] : '',
                        'indicator' => isset($post_data['indicator']) ? $post_data['indicator'] : '',
                        'sub_indicator' => isset($post_data['sub_indicator']) ? $post_data['sub_indicator'] : '',
                        'age_group' => isset($post_data['age_group']) ? $post_data['age_group'] : '',
                        'date_range' => isset($post_data['date_range']) ? $post_data['date_range'] : '',
                        //added new filter 'survey_year'. By Saurav Choudhary on 24-Jan-2022. Task #127324
                        'survey_year' => isset($post_data['survey_year']) ? $post_data['survey_year'] : '',
                    );

                    //Conditions for school
                    if (isset($post_data['school']) && $post_data['school']) {
                        $search = true;
						
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$temporary_array =array();
						foreach($schools as $key => $value){
							if($post_data['school'] == $value['OoscDiseCode']['odc_id']){
								$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
							}
						}
						
						$location_array = $temporary_array;
						$location_type = 'Schools';
						if(in_array($post_data['indicator'],[10,11,12,13,14,15])){
                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
							$results = $this->OoscChildrenTempDetail->childCounts($main_indicator,'','dise_code',$post_data['school'],'OoscHouseholdTempDetail.ohd_dise_code_id','',$post_data['date_range'], $post_data['survey_year']);
							$results = $this->viewNumPercentformat('dise_code',$this->distributionByArray[$post_data['indicator']],$location_array,$types,$results);
							
						}else{
							foreach($post_data['sub_indicator'] as $post_indicator){
								
								if(isset($post_indicator) && $post_indicator ==0){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'dise_code',$post_data['school'],'OoscHouseholdTempDetail.ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									//calling functionn that return data in required view format.
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);
									}else{
										$results[$post_indicator] = $this->viewNumPercent('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
								}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'dise_code',$post_data['school'],'OoscHouseholdTempDetail.ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);
									}else{
										$results[$post_indicator] = $this->viewNumPercent('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
								}
							}
						}	
						
					}elseif (isset($post_data['village']) && $post_data['village']) {//Conditions for Village
                        
						$search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
						//dise_code
						$schools = $this->OoscDiseCode->getSchoolsByVillageDropDown($post_data['village']);
						$location_type = 'Schools';
						$temporary_array =array();
						foreach($schools as $key => $value){
							$temporary_array[$value['OoscDiseCode']['odc_id']] = $value['OoscDiseCode']['odc_school_name'];
						}
						$location_array = $temporary_array;
						if(in_array($post_data['indicator'],[10,11,12,13,14,15])){
                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
							$results = $this->OoscChildrenTempDetail->childCounts($main_indicator,'','village',$post_data['village'],'OoscHouseholdTempDetail.ohd_dise_code_id','',$post_data['date_range'], $post_data['survey_year']);
							$results = $this->viewNumPercentformat('dise_code',$this->distributionByArray[$post_data['indicator']],$location_array,$types,$results);
							
						}else{
							foreach($post_data['sub_indicator'] as $post_indicator){	
								if(isset($post_indicator) && $post_indicator ==0){
                                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'village',$post_data['village'],'OoscHouseholdTempDetail.ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									//calling functionn that return data in required view format.
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('dise_code','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
								}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'village',$post_data['village'],'OoscHouseholdTempDetail.ohd_dise_code_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('dise_code',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
									
								}
							}
						}	
						
                    }elseif (isset($post_data['block']) && $post_data['block']) {//Conditions for Block
					
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
						$location_type = 'Villages';
						//village
						$villages = $this->OoscVillage->getVillageByBlock($post_data['block']);
						$temporary_array =array();
						foreach($villages as $key => $value){
							$temporary_array[$value['OoscVillage']['ov_id']] = $value['OoscVillage']['ov_village_name'];
						}
						$location_array = $temporary_array;
						if(in_array($post_data['indicator'],[10,11,12,13,14,15])){
                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
							$results = $this->OoscChildrenTempDetail->childCounts($main_indicator,'','block',$post_data['block'],'OoscHouseholdTempDetail.ohd_village_id','',$post_data['date_range'], $post_data['survey_year']);
							$results = $this->viewNumPercentformat('village',$this->distributionByArray[$post_data['indicator']],$location_array,$types,$results);
							
						}else{
							foreach($post_data['sub_indicator'] as $post_indicator){	
								if(isset($post_indicator) && $post_indicator ==0){
                                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'block',$post_data['block'],'OoscHouseholdTempDetail.ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('village','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
									//calling functionn that return data in required view format.
									
									
								}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'block',$post_data['block'],'OoscHouseholdTempDetail.ohd_village_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('village',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
									
								}
							}
						}		
                    }elseif (isset($post_data['district']) && $post_data['district'] !=0) {//Conditions for block
					
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
						$location_type = 'Blocks';
						//block
							$blocks = $this->OoscBlock->getAll($post_data['district']);
							$temporary_array =array();
							foreach($blocks as $key => $value){
								$temporary_array[$value['OoscBlock']['ob_id']] = $value['OoscBlock']['ob_block_name'];
							}
						$location_array = $temporary_array;
						if(in_array($post_data['indicator'],[10,11,12,13,14,15])){
                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
							$results = $this->OoscChildrenTempDetail->childCounts($main_indicator,'','district',$post_data['district'],'OoscHouseholdTempDetail.ohd_block_id','',$post_data['date_range'], $post_data['survey_year']);
							$results = $this->viewNumPercentformat('block',$this->distributionByArray[$post_data['indicator']],$location_array,$types,$results);
							
						}else{
							foreach($post_data['sub_indicator'] as $post_indicator){	
								if(isset($post_indicator) && $post_indicator ==0){
                                                                    //added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'district',$post_data['district'],'OoscHouseholdTempDetail.ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									//calling functionn that return data in required view format.
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('block','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
								}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'district',$post_data['district'],'OoscHouseholdTempDetail.ohd_block_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);	
									}else{
										$results[$post_indicator] = $this->viewNumPercent('block',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
									
								}
							}
						}
						
                    }else{
						
						$search = true;
                        $location_array = $district_details;
						$location_type = 'Districts';
						//district..
						
						if(in_array($post_data['indicator'],[10,11,12,13,14,15])){
							//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
							$results = $this->OoscChildrenTempDetail->childCounts($main_indicator,'','district',$post_data['district'],'OoscHouseholdTempDetail.ohd_district_id','',$post_data['date_range'], $post_data['survey_year']);
							$results = $this->viewNumPercentformat('district',$this->distributionByArray[$post_data['indicator']],$location_array,$types,$results);
							
						}else{
						
							foreach($post_data['sub_indicator'] as $post_indicator){	
								if(isset($post_indicator) && $post_indicator ==0){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'district',$post_data['district'],'OoscHouseholdTempDetail.ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
				
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);
									}else{
										
										$results[$post_indicator] = $this->viewNumPercent('district','Location_wise',$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}
								
								}elseif(isset($post_indicator) && in_array($post_indicator,array(1,2,3,4,5,6))){
									//added new parameter $survey_year to fetch the reports based on survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
									$results[$post_indicator] = $this->OoscChildrenTempDetail->childCounts($main_indicator,$post_data['age_group'],'district',$post_data['district'],'OoscHouseholdTempDetail.ohd_district_id',$this->sub_indicators[$post_indicator],$post_data['date_range'], $post_data['survey_year']);
									
									if(in_array($post_data['indicator'],[2,9])){
										$results[$post_indicator] = $this->viewNumPercentType('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator,$post_data['indicator']);
									}else{
										$results[$post_indicator] = $this->viewNumPercent('district',$this->sub_indicators[$post_indicator],$location_array,$results,$header_and_subheader['sub_headers'][$post_indicator],$post_indicator);
									}	
									
								}
							}
						}
					}
					
					$count_for_headerspan = 0;
					
				//if Multiple selection is there and we have to prepare data in that format.for one location we have all others values. 
				$output=array();
				if(isset($post_data['sub_indicator']) && count($post_data['sub_indicator'])>0){
					if(isset($results) && count($results)>1){
						foreach($results as $key_result => $value){
							if(in_array($householdIndicators,[5,6,7,8])){
								$count_for_headerspan += (count($header_and_subheader['sub_headers'][$key_result])*8)+2;
							}else{
								$count_for_headerspan += (count($header_and_subheader['sub_headers'][$key_result])*4)+1;
							}
							foreach($value as $key => $val){
								if(array_key_exists($key,$output)){
										foreach($val['count'] as $key_count => $count_index_value){
											if($key == 'total'){
												$output[$key]['count'][$key_count.'_row_wise_'.$key_result] =  $count_index_value; 
											}else{
												$output[$key]['count'][$key_count.'_'.$key.'_'.$key_result] =  $count_index_value; 
											}
										}
									}else{
										$output[$key] =  $val; 
									}
								}
							}
							$results = $output;
						}elseif(isset($results[$post_data['sub_indicator'][0]])){
							if(in_array($householdIndicators,[2,9])){
								$count_for_headerspan = (count($header_and_subheader['sub_headers'][$post_data['sub_indicator'][0]])*((count($types)*3)+1));
							}elseif(in_array($householdIndicators,[5,6,7,8])){
								$count_for_headerspan = (count($header_and_subheader['sub_headers'][$post_data['sub_indicator'][0]])*8)+2;
							}else{
								$count_for_headerspan = (count($header_and_subheader['sub_headers'][$post_data['sub_indicator'][0]])*4)+1;
							}
							$results = $results[$post_data['sub_indicator'][0]];
						}
					}
					
				$this->set('count_for_headerspan',$count_for_headerspan);
					//EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('indicator_list_search_details')) {
                        $this->Session->delete('indicator_list_search_details');
                    }
                    if ($this->Session->check('indicator_list_search_details_conditions')) {
                        $this->Session->delete('indicator_list_search_details_conditions');
                    }
					//if nothing is selected then show a message to the end-user..
					$message ='Please select the indicators to generate the Report.';
					$this->set('message',$message);
					$this->set('main_indicator',$main_indicator);
					
                }
            }else{
				//if nothing is selected then show a message to the end-user..
				$message ='Please select the indicators to generate the Report.';
				$this->set('message',$message);
			}
			
            $this->set('location_type',$location_type);
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('indicator_list_search_details', $indicator_search_details);
                $conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
                $this->Session->write('indicator_list_search_details_conditions', $conditions);
            }
            
            $this->set('location_array',$location_array);
			
            if ($this->Session->check('indicator_list_search_details')) {
                
                $this->set('indicator_search_details', $this->Session->read('indicator_list_search_details'));
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('indicator_list_search_details')['indicator_search_details']['district']);
                $this->set('block_details', $block_details);
                
                //BOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                
                
                //Village
                if (isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['block']) && !empty($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'])) {
                    $extra_condition = array();
                    if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
					$school_details = array();
					
					if(isset($this->Session->read('indicator_list_search_details')['indicator_search_details']['village']) && ($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'] != '')){
						
						$school_details = $this->OoscDiseCode->getSchoolsByVillageDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['village'],'',$extra_condition);
					}
					
                    //Village
                    //$village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat'], '',$extra_condition);
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('indicator_list_search_details')['indicator_search_details']['block'], '', $extra_condition);
					
				   $this->set('village_details', $village_details);
                    $this->set('school_details', $school_details);
                }
                
                //EOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('indicator_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('indicator_search_details', $indicator_search_details);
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
             	
            if (count($results)>0) {
                $this->set('results', $results);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
            
            //EOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
        } else {
            // No access permission
            parent::showNoAccess();
        }
	}
	
	//function to prepare header at view page Author @PUlkit Dhaka on 05-July-2021
   public function prepareHeader(){
	   
	   $output = array();
	   $output['sub_headers'][0] = [1=>'Rural',2=>'Urban'];
	   $output['sub_headers'][1] = [15=>'General',16=>'SC',17=>'ST',18=>'OBC',19=>'Do not know',330=>'Other'];
	   $output['sub_headers'][2] = [6=>'Hindu',7=>'Islam',8=>'Christian',9=>'Sikh',10=>'Jain',11=>'Buddhism',12=>'Zoroastrianism',13=>'Others',14=>'Do not know'];
	   $output['sub_headers'][3] = [20=>'Cultivator',21=>'Animal Husbandry/Fishery',22=>'Agriculture Wage Labour',23=>'Non-Agriculture Wage Labour',24=>'Self-Employed',25=>'Regular Wage/Salary',26=>'Others'];
	   $output['sub_headers'][4] = [1=>'APL',2=>'BPL'];
	   $output['sub_headers'][5] = [1=>'Male',2=>'Female',3=>'Transgender'];
	   $output['sub_headers'][6] = [120=>'Out-Migration',121=>'In-Migration'];
		
	return $output;	
   }
   
   //function to create documents in the required format so that it can be displayed. Author @Pulkit Dhaka on 30-06-2021
	public function viewFormat($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator){
		
		$output= array();
		$total_for_percentage = array();
		$percentage_flag = false;
		if(isset($this->indicator_used) && $this->indicator_used == 0){
			$percentage_flag = true;
		}
		
		
		if(isset($location_array) && count($location_array)>0){
				
			if($indicator == 'Location_wise'){
				
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']] = $value[0]['count'];
					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
				
			}else{
				$indicator = explode('.',$indicator);
				foreach($result[$post_indicator] as $value){
					
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]]	 = $value[0]['count'];
					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
			}
		
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						//if key is not presenting then setting zero zero corresponding.
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							$output[$key_loc]['count'][$key_indicator] = 0; 
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator] = $total_row[$key_indicator] + $output[$key_loc]['count'][$key_indicator];
						}else{
							$total_row[$key_indicator] = $output[$key_loc]['count'][$key_indicator];
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator];
						if($percentage_flag){
							if(isset($total_for_percentage[$key_loc]) && !empty($total_for_percentage[$key_loc])){
								$output[$key_loc]['count'][$key_indicator] = $output[$key_loc]['count'][$key_indicator]. '('. number_format(($output[$key_loc]['count'][$key_indicator]*100)/$total_for_percentage[$key_loc]) .'%)';
							}
						}
					}
					$total_of_total += $total_of_indicator;
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.'(100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$output[$key_loc]['count'][$key_indicator] = 0; 
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator] = $total_row[$key_indicator] + $output[$key_loc]['count'][$key_indicator];
						}else{
							$total_row[$key_indicator] = $output[$key_loc]['count'][$key_indicator];
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator];
						if($percentage_flag){
							$output[$key_loc]['count'][$key_indicator] = $output[$key_loc]['count'][$key_indicator] .'(0%)';
						}
					}
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.'(100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
				}
			}
			if($percentage_flag){
				foreach($total_row as $key => $value){
					if(isset($total_of_total) && !empty($total_of_total)){
						$total_row[$key] = $value .' ('. number_format(($value*100)/$total_of_total) .'%)';
					}else{
						$total_row[$key] = $value .' (0%)';
					}
				}
			}
			if($percentage_flag){
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total.'(100%)';
			}else{
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total;
			}
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
			
			return $output;
		}
	}
	//function to create documents in the required format so that it can be displayed. Author @Pulkit Dhaka on 30-06-2021
	public function viewSummary($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator){
			
		$output= array();
		$total_for_percentage = array();

		$gender = [1=>'boys',2=>'girls',3=>'transgender'];
		
		if(isset($location_array) && count($location_array)>0){
		if(isset($result[$post_indicator][0]['OoscHouseholdTempDetail'])){			
			if($indicator == 'Location_wise'){
				
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$gender[$value['OoscChildrenTempDetail']['ocd_gender']]] = $value[0]['count'];
					
					//calcalating total so that it can be used for calculating percentages
					if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
					}else{
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
					}
				}
				
			}else{
				$indicator = explode('.',$indicator);
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$gender[$value['OoscChildrenTempDetail']['ocd_gender']]]	 = $value[0]['count'];
					
					//calcalating total so that it can be used for calculating percentages
					if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
					}else{
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
					}
				}
			}
		}
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders =0;
						//if key is not presenting then setting zero zero corresponding.
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							$output[$key_loc]['count'][$key_indicator] = ['boys'=>0,'girls'=>0,'transgender'=>0]; 
						}else{
							if(!array_key_exists('boys',$output[$key_loc]['count'][$key_indicator])){
								$output[$key_loc]['count'][$key_indicator]['boys'] = 0;
							}
							if(!array_key_exists('girls',$output[$key_loc]['count'][$key_indicator])){
								$output[$key_loc]['count'][$key_indicator]['girls'] = 0;
							}
							if(!array_key_exists('transgender',$output[$key_loc]['count'][$key_indicator])){
								$output[$key_loc]['count'][$key_indicator]['transgender'] = 0;
							}
						}
						$total_of_subheaders = $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						ksort($output[$key_loc]['count'][$key_indicator]);
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator]['boys'] = $total_row[$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $total_row[$key_indicator]['girls'] + $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $total_row[$key_indicator]['transgender'] + $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $total_row[$key_indicator]['total'] + $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						}else{
							$total_row[$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['boys'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['girls'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['transgender'];
						
						if(isset($total_for_percentage[$key_loc]) && !empty($total_for_percentage[$key_loc])){
							if(!empty($total_of_subheaders)){
								$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .' ('. number_format(($output[$key_loc]['count'][$key_indicator]['boys'] *100)/$total_of_subheaders) .'%)';
								$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .' ('. number_format(($output[$key_loc]['count'][$key_indicator]['girls'] *100)/$total_of_subheaders) .'%)';
								$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .' ('. number_format(($output[$key_loc]['count'][$key_indicator]['transgender'] *100)/$total_of_subheaders) .'%)';
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders .' ('. number_format(($total_of_subheaders *100)/$total_for_percentage[$key_loc]) .'%)';
							}else{
								$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .' (0%)';
								$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .' (0%)';
								$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .' (0%)';
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders .' (0%)';
							}
						}
					}
					$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator .' (100%)'; 
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator =0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders=0;
						$output[$key_loc]['count'][$key_indicator] = ['boys'=>0,'girls'=>0,'transgender'=>0,'total'=>0]; 
						$total_of_subheaders = $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator]['boys'] = $total_row[$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $total_row[$key_indicator]['girls'] + $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $total_row[$key_indicator]['transgender'] + $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $total_row[$key_indicator]['total'] + $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						}else{
							$total_row[$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] =   $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls']+ $output[$key_loc]['count'][$key_indicator]['transgender'];
						
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['boys'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['girls'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['transgender'];
						
						$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .' (0%)';
						$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .' (0%)';
						$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .' (0%)';
						$output[$key_loc]['count'][$key_indicator]['total'] = $output[$key_loc]['count'][$key_indicator]['total'] .' (0%)';
					}
					$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator .'(100%)'; 
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
				}
			}
			
			foreach($total_row as $key => $value){
				if(isset($total_of_total) && !empty($total_of_total) && !empty($value['total'])){
					
					$total_row[$key]['boys'] = $value['boys'] .' ('. number_format(($value['boys']*100)/$value['total']) .'%)';
					$total_row[$key]['girls'] = $value['girls'] .' ('. number_format(($value['girls']*100)/$value['total']) .'%)';
					$total_row[$key]['transgender'] = $value['transgender'] .' ('. number_format(($value['transgender']*100)/$value['total']) .'%)';
					$total_row[$key]['total'] = $value['total'] .' ('. number_format(($value['total']*100)/$total_of_total) .'%)';
					
				}else{
					$total_row[$key]['boys'] = $value['boys'] .'(0%)';
					$total_row[$key]['girls'] = $value['girls'] .'(0%)';
					$total_row[$key]['transgender'] = $value['transgender'] .'(0%)';
					$total_row[$key]['total'] = $value['total'].'(0%)';
				}
			}
			
			$total_row[900 .'_total']['total'] = $total_of_total.' (100%)';
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
			
			return $output;
		}
	}
	//function to create the view for the number/percent of children Reports Author @Pulkit Dhaka on 07-06-2021
	public function viewNumPercent($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator){
		$indicator = explode('.',$indicator);
		$output= array();
		$total_for_percentage = array();
		$percentage_flag = false;
		if(in_array($this->indicator_used,[5,6,7,8])){
			$percentage_flag = true;
		}
		
		if(isset($location_array) && count($location_array)>0){
		if(isset($result[$post_indicator][0]['OoscHouseholdTempDetail']) || isset($result[$post_indicator][1]['OoscHouseholdTempDetail']) || isset($result[$post_indicator][2]['OoscHouseholdTempDetail']) ){			
			if($indicator[0] == 'Location_wise'){
				
				foreach($result[$post_indicator] as $value){
					
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if($value['OoscChildrenTempDetail']['ocd_gender'] == 1){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']]['boys'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 2){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']]['girls'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 3){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']]['transgender'] = $value[0]['count'];
					}
					
					//calcalating total so that it can be used for calculating percentages
					if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'] ;
					}else{
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
					}
					
				}
				
			}else{
				
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if($value['OoscChildrenTempDetail']['ocd_gender'] == 1){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]]['boys'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 2){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]]['girls'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 3){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]]['transgender'] = $value[0]['count'];
					}
					
					//calcalating total so that it can be used for calculating percentages
					if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'] ;
					}else{
						$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
					}
					
				}
			}
		}
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
				
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator =0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						//if key is not presenting then setting zero zero corresponding.
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							$output[$key_loc]['count'][$key_indicator] = ['boys'=>0,'girls'=>0,'transgender'=>0,'total'=>0];
							
						}
						
						if(!isset($output[$key_loc]['count'][$key_indicator]['boys'])){
							$output[$key_loc]['count'][$key_indicator]['boys'] = 0;
							ksort($output[$key_loc]['count'][$key_indicator]);
						}
						
						if(!isset($output[$key_loc]['count'][$key_indicator]['girls'])){
							$output[$key_loc]['count'][$key_indicator]['girls'] = 0;
							ksort($output[$key_loc]['count'][$key_indicator]);
						}
						if(!isset($output[$key_loc]['count'][$key_indicator]['transgender'])){
							$output[$key_loc]['count'][$key_indicator]['transgender'] = 0;
							ksort($output[$key_loc]['count'][$key_indicator]);
						}
						$total_of_subheaders = $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls'] +$output[$key_loc]['count'][$key_indicator]['transgender']; ;
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator]['boys'] = $total_row[$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $total_row[$key_indicator]['girls'] + $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $total_row[$key_indicator]['transgender'] + $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $total_row[$key_indicator]['total']+$total_of_subheaders;
						}else{
							$total_row[$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] ;
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['boys'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['girls'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['transgender'];
						if($percentage_flag){
							if(isset($total_for_percentage[$key_loc]) && !empty($total_for_percentage[$key_loc])){
								$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .'('. number_format(($output[$key_loc]['count'][$key_indicator]['boys'] *100)/$total_for_percentage[$key_loc]) .'%)';
								$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .'('. number_format(($output[$key_loc]['count'][$key_indicator]['girls'] *100)/$total_for_percentage[$key_loc]) .'%)';
								$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .'('. number_format(($output[$key_loc]['count'][$key_indicator]['transgender'] *100)/$total_for_percentage[$key_loc]) .'%)';
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders .'('.number_format(($total_of_subheaders *100)/$total_for_percentage[$key_loc]) .'%)';
							}else{
								$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .'(0.00%)';
								$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .'(0.00%)';
								$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .'(0.00%)';
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders .'(100.00%)';
							}
						}else{
							$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders;
						}
					}
					if($percentage_flag){
						$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator.'(100%)';
					}else{
						$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator;
					}		
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator =0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$output[$key_loc]['count'][$key_indicator] = ['boys'=>0,'girls'=>0,'transgender'=>0,'total'=>0]; 
						//creating an row of total so that it can be shown as the last row.
						$total_of_subheaders = $output[$key_loc]['count'][$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['girls'];
						
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator]['boys'] = $total_row[$key_indicator]['boys'] + $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $total_row[$key_indicator]['girls'] + $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $total_row[$key_indicator]['transgender'] + $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $total_row[$key_indicator]['total']+ $total_of_subheaders;
						}else{
							$total_row[$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'];
							$total_row[$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'];
							$total_row[$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'];
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['boys'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['girls'];
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator]['transgender'];
						if($percentage_flag){
							$output[$key_loc]['count'][$key_indicator]['boys'] = $output[$key_loc]['count'][$key_indicator]['boys'] .'(0.00%)';
							$output[$key_loc]['count'][$key_indicator]['girls'] = $output[$key_loc]['count'][$key_indicator]['girls'] .'(0.00%)';
							$output[$key_loc]['count'][$key_indicator]['transgender'] = $output[$key_loc]['count'][$key_indicator]['transgender'] .'(0.00%)';
							$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders.'(0.00%)';
						}else{
							$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders;
						}
					}
					if($percentage_flag){
						$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator.'(100%)';
					}else{
						$output[$key_loc]['count'][900 .'_total']['total'] = $total_of_indicator;
					}
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
				}
			}
			
			if($percentage_flag){
				foreach($total_row as $key => $value){
					if(isset($value['total']) && !empty($value['total'])){
						$total_row[$key]['boys'] = $value['boys'] .'('. number_format(($value['boys']*100)/$value['total']) .'%)';
						$total_row[$key]['girls'] = $value['girls'] .'('. number_format(($value['girls']*100)/$value['total']) .'%)';
						$total_row[$key]['transgender'] = $value['transgender'] .'('. number_format(($value['girls']*100)/$value['total']) .'%)';
						$total_row[$key]['total'] = $value['total'] .'('. number_format(($value['total']*100)/$total_of_total) .'%)';
					}else{
						$total_row[$key]['boys'] = $value['boys'] .'(0.00%)';
						$total_row[$key]['girls'] = $value['girls'] .'(0.00%)';
						$total_row[$key]['transgender'] = $value['transgender'] .'(0.00%)';
						$total_row[$key]['total'] = $value['total'] .'(0.00%)';
					}
				}
			}
			
			if($percentage_flag){
				$total_row[900 .'_total']['total'] = $total_of_total.'(100%)';
			}else{
				$total_row[900 .'_total']['total'] = $total_of_total;
			}
			
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
				
			return $output;
		}
	}
	//funtion to prepare view of others type of report that not works with other reports. Author @PUlkit DHaka on 07-07-2021
	public function viewNumPercentType($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator,$type){
		$indicator = explode('.',$indicator);
		$output= array();
		//language used to fetch data.
		$language_id =1;
		$types = array();
		if($type == 2){
			$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'disability_type');
		}elseif($type == 9){
			$types = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'child_status');
		}
       
		if(isset($location_array) && count($location_array)>0){
		if(isset($result[$post_indicator][0]['OoscHouseholdTempDetail']) || $type == 9){	
		
			if($indicator[0] == 'Location_wise'){
				
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if($value['OoscChildrenTempDetail']['ocd_gender'] == 1){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['boys'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 2){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['girls'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 3){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['transgender'] = $value[0]['count'];
					}
				}
				
			}else{
				
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if($value['OoscChildrenTempDetail']['ocd_gender'] == 1){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['boys'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 2){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['girls'] = $value[0]['count'];
					}elseif($value['OoscChildrenTempDetail']['ocd_gender'] == 3){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$value['OoscChildrenTempDetail'][$this->distributionByType[$type]]]['transgender'] = $value[0]['count'];
					}
				}
			}
		}
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_indicator = 0;	
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						
						$total_of_subheaders =0;
						
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							foreach($types as $key_type => $value_type){
								$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] =0;
								$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] =0;
								$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] =0;
							}
						}else{
							foreach($types as $key_type => $value_type){
								if(!array_key_exists($value_type['OoscDropdownContent']['odrc_id'],$output[$key_loc]['count'][$key_indicator])){
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] =0;
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] =0;
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] =0;
								}
								if(!isset($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'])){
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] = 0;
								
									ksort($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]);
									
								}
								if(!isset($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'])){
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] = 0;
									ksort($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]);
								}
								if(!isset($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'])){
									$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] = 0;
									ksort($output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]);
								}
								$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls']; 
								$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys']; 
								$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender']; 
							}
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($types as $key_type => $value_type){
								if(array_key_exists($value_type['OoscDropdownContent']['odrc_id'],$total_row[$key_indicator])){
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
								}else{
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] = $output[$key_loc]['count'][$value_type['OoscDropdownContent']['odrc_id']][$key_indicator]['boys'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] = $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] = $output[$key_loc]['transgender'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
								}
							}
							
						}else{
							foreach($types as $key_type => $value_type){
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'];
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
							}
						}
						if(isset($total_row[$key_indicator][900 .'_total']) && array_key_exists('900_total',$total_row[$key_indicator])){
							$total_row[$key_indicator][900 .'_total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator][900 .'_total'] = $total_of_subheaders;
						}
						$output[$key_loc]['count'][$key_indicator][900 .'_total'] = $total_of_subheaders;
						ksort($output[$key_loc]['count'][$key_indicator]);
						
					}
					
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders =0;
						foreach($types as $key_type => $value_type){
							$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys']=0;
							$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls']=0;
							$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender']=0;
							
							$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls']; 
							$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys']; 
						}
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($types as $key_type => $value_type){
								if(array_key_exists($value_type['OoscDropdownContent']['odrc_id'],$total_row[$key_indicator])){
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] = $total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] + $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
								}else{
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] = $output[$key_loc]['count'][$value_type['OoscDropdownContent']['odrc_id']][$key_indicator]['boys'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] = $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
									$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] = $output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
								}
							}
							
						}else{
							foreach($types as $key_type => $value_type){
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['boys'];
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['girls'];
								$total_row[$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'] =$output[$key_loc]['count'][$key_indicator][$value_type['OoscDropdownContent']['odrc_id']]['transgender'];
							}
						}
						if(isset($total_row[$key_indicator][900 .'_total']) && array_key_exists('900_total',$total_row[$key_indicator])){
							$total_row[$key_indicator][900 .'_total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator][900 .'_total'] = $total_of_subheaders;
						}
						$output[$key_loc]['count'][$key_indicator][900 .'_total'] = $total_of_subheaders; 
						ksort($output[$key_loc]['count'][$key_indicator]);
					}
					
				}
			}
			
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
			
			return $output;
		}
	}
//function to create the format of the report where we donot require any kind of indicator. Author Pulkit Dhaka on 09-07-2021
	public function viewNumPercentformat($loc,$indicator,$location_array,$types,$result){
		
		$output= array();
		if(isset($location_array) && count($location_array)>0){
				
			if($indicator == 'Location_wise'){
				
				foreach($result as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if(isset($output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']]) && $output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']] !=0){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']] += $value[0]['count'];
					}else{
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']] = $value[0]['count'];
					}
				}
				
			}else{
				
				foreach($result as $value){
					
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					if(isset($output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count']) && array_key_exists($value['OoscChildrenTempDetail'][$indicator],$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'])){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscChildrenTempDetail'][$indicator]] += $value[0]['count'];
					}else{
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscChildrenTempDetail'][$indicator]] = $value[0]['count'];
					}
				}
			}
	
			$sub_indicator_array = $types;
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						//if key is not presenting then setting zero zero corresponding.
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							$output[$key_loc]['count'][$key_indicator] = 0; 
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator] = $total_row[$key_indicator] + $output[$key_loc]['count'][$key_indicator];
						}else{
							$total_row[$key_indicator] = $output[$key_loc]['count'][$key_indicator];
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator];
					}
			
					$total_of_total += $total_of_indicator;
					$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					if(isset($output[$key_loc]['count'][57])){
						unset($output[$key_loc]['count'][57]);
					}
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$output[$key_loc]['count'][$key_indicator] = 0; 
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							$total_row[$key_indicator] = $total_row[$key_indicator] + $output[$key_loc]['count'][$key_indicator];
						}else{
							$total_row[$key_indicator] = $output[$key_loc]['count'][$key_indicator];
						}
						$total_of_indicator += $output[$key_loc]['count'][$key_indicator];
						
					}
					$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					$total_of_total += $total_of_indicator;
					if(isset($output[$key_loc]['count'][57])){
						unset($output[$key_loc]['count'][57]);
					}
					ksort($output[$key_loc]['count']);
				}
			}
			$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total;
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
				
			return $output;
		}
	}

	//function to prepare the view of the migration data in the required format. Author @PUlkit Dhaka on 21-07-2021
	
	public function householdMigrationView($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator){
		$output= array();
		$total_for_percentage = array();
		$percentage_flag = true;
		
		$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sept','Oct','Nov','Dec']; 
		
		
	if(isset($location_array) && count($location_array)>0){
		if(isset($result[$post_indicator])	&& count($result[$post_indicator])>0){	
			if($indicator == 'Location_wise'){
				 //to initialize the some keys on first iteration only.
				$location_travesed =array();
				foreach($result[$post_indicator] as $value){
					if(!in_array($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$location_travesed)){
						foreach($sub_indicator_array as $key => $value_indicator){
							$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$key] = array();
						}
						$location_travesed[] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					}
					
					$month = explode('-',$value['OoscHouseholdTempDetail']['ohd_when']);
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					
					if(array_key_exists($month[0],$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']])){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$month[0]] += $value[0]['count'];
					}else{
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$month[0]] = $value[0]['count'];
					}
					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
				
			}else{
				$indicator = explode('.',$indicator);
				$location_travesed =array();
				foreach($result[$post_indicator] as $value){
					
					if(!in_array($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$location_travesed)){
						foreach($sub_indicator_array as $key => $value_indicator){
							$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$key] = array();
						}
						$location_travesed[] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					}
					$month = explode('-',$value['OoscHouseholdTempDetail']['ohd_when']);
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					
					if(array_key_exists($month[0],$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]])){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$month[0]]	 += $value[0]['count'];
					}else{
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$month[0]]	 = $value[0]['count'];
					}
					
					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
			}
		}
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders=0;
						//if key is not presenting then setting zero zero corresponding.
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							foreach($months as $month){
								$output[$key_loc]['count'][$key_indicator][$month] = 0; 
							}
							
						}else{
							foreach($months as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									//no need to add any index 
									$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$month];
								}else{
									$output[$key_loc]['count'][$key_indicator][$month] = 0; 
									$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$month];
								}
							}
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($months as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									$total_row[$key_indicator][$month] = $total_row[$key_indicator][$month] + $output[$key_loc]['count'][$key_indicator][$month];
									
								}else{
									$total_row[$key_indicator][$month] =0;
								}
							}
						}else{
							foreach($months as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									$total_row[$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month];
								}else{
									$total_row[$key_indicator][$month] =0;
								}
							}
						}
						
						if(array_key_exists('total',$total_row[$key_indicator])){
							$total_row[$key_indicator]['total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}
						
						foreach($months as $month){
							if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
								$total_of_indicator += $output[$key_loc]['count'][$key_indicator][$month];
							}else{
								$total_of_indicator += 0;
							}
						}
						if($percentage_flag){
							if(isset($total_for_percentage[$key_loc]) && !empty($total_for_percentage[$key_loc])){
								foreach($months as $month){
									if(!empty($total_of_subheaders)){
										$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month]. '('. number_format(($output[$key_loc]['count'][$key_indicator][$month]*100)/$total_of_subheaders) .'%)';
									}else{
										$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month]. '(0%)';
									}
								}
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders. ' ('. number_format(($total_of_subheaders*100)/$total_for_percentage[$key_loc]) .'%)';
							}
						}
					}
					
					$total_of_total += $total_of_indicator;
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.'(100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					
					
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders=0;
						foreach($months as $month){
							$output[$key_loc]['count'][$key_indicator][$month] = 0; 
							$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$month];
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($months as $month){
								$total_row[$key_indicator][$month] = $total_row[$key_indicator][$month] + $output[$key_loc]['count'][$key_indicator][$month];
							}
						}else{
							foreach($months as $month){
								$total_row[$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month];
							}
							
						}
						if(array_key_exists('total',$total_row[$key_indicator])){
							$total_row[$key_indicator]['total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}
						foreach($months as $month){
							$total_of_indicator += $output[$key_loc]['count'][$key_indicator][$month];
						}
							
						
						if($percentage_flag){
							foreach($months as $month){
								$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month] .'(0%)';
							}
							$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders. '(0%)';
						}
					}
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.' (100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
				}
			}
			
			if($percentage_flag){
				foreach($total_row as $key => $value){
					if(isset($value['total']) && !empty($value['total'])){
						foreach($months as $month){
							$total_row[$key][$month] = $value[$month] .' ('. number_format(($value[$month]*100)/$value['total']) .'%)';
						}
					}else{
						foreach($months as $month){
							if(!empty($value['total'])){
								$total_row[$key][$month] = $value[$month] .' ('. number_format(($value[$month]*100)/$value['total']) .'%)';
							}else{
								$total_row[$key][$month] = $value[$month] .' (0%)';
							}
						}
					}
					$total_row[$key]['total'] = $total_row[$key]['total'] .'('.number_format(($total_row[$key]['total']*100)/$total_of_total) .'%)';
				}
			}
			if($percentage_flag){
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total.' (100%)';
			}else{
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total;
			}
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
			
			return $output;
	
		}
	}
	//function to create the view for the indicators of migrations- Distribution of families by migration place Author @Pulkit Dhaka on 22-07-2021
	public function viewMigrationHousehold($loc,$indicator,$location_array,$result,$sub_indicator_array,$post_indicator,$types){
		$output= array();
		$total_for_percentage = array();
		$percentage_flag = true;
		$key ='';
		if(in_array('1-Within District',$types)){
			$key='ohd_where_migrated';
		}elseif(in_array('1-Only Adult Males',$types)){
			$key='ohd_who_migrated';
		}else{
			$key='ohd_outside_state';
		}
		
		if(isset($location_array) && count($location_array)>0){
		if(isset($result[$post_indicator])	&& count($result[$post_indicator])>0){	
			if($indicator == 'Location_wise'){
				$location_travesed=array();
				foreach($result[$post_indicator] as $value){
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					
					if(!in_array($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$location_travesed)){
						foreach($sub_indicator_array as $key_indicator => $value_indicator){
							$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$key_indicator] = array();
						}
						$location_travesed[] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					}
					
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					
					if(array_key_exists($types[$value['OoscHouseholdTempDetail'][$key]],$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']])){
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$types[$value['OoscHouseholdTempDetail'][$key]]] += $value[0]['count'];
					}else{
						$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscDiseCode']['odc_rural_urban_status']][$types[$value['OoscHouseholdTempDetail'][$key]]] = $value[0]['count'];
					}

					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
				
			}else{
				$indicator = explode('.',$indicator);
				foreach($result[$post_indicator] as $value){
					
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']][$loc] = $value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'];
					$output[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']]['count'][$value['OoscHouseholdTempDetail'][$indicator[1]]][$types[$value['OoscHouseholdTempDetail'][$key]]] = $value[0]['count'];
					if($percentage_flag){
						if(array_key_exists($value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id'],$total_for_percentage)){
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] +=  $value[0]['count'];
						}else{
							$total_for_percentage[$value['OoscHouseholdTempDetail']['ohd_'.$loc.'_id']] =  $value[0]['count'];
						}
					}
				}
			}
		}
		
		
			//logic to prepare an array which contains all the values for location if data is availabe or not.
			$total_row = array();
			$total_of_total = 0;
			foreach($location_array as $key_loc => $value_loc){
				if(array_key_exists($key_loc,$output)){
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						//if key is not presenting then setting zero zero corresponding.
						$total_of_subheaders=0;
						if(!array_key_exists($key_indicator,$output[$key_loc]['count'])){
							foreach($types as $month){
								$output[$key_loc]['count'][$key_indicator][$month] = 0; 
							}
							
						}else{
							foreach($types as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									//no need to add any index 
									$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$month];
								}else{
									$output[$key_loc]['count'][$key_indicator][$month] = 0; 
									$total_of_subheaders += $output[$key_loc]['count'][$key_indicator][$month];
								}
							}
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($types as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									$total_row[$key_indicator][$month] = $total_row[$key_indicator][$month] + $output[$key_loc]['count'][$key_indicator][$month];
								}else{
									$total_row[$key_indicator][$month] =0;
								}
							}
						}else{
							foreach($types as $month){
								if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
									$total_row[$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month];
								}else{
									$total_row[$key_indicator][$month] =0;
								}
							}
						}
						if(array_key_exists('total',$total_row[$key_indicator])){
							$total_row[$key_indicator]['total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}
						
						foreach($types as $month){
							if(array_key_exists($month,$output[$key_loc]['count'][$key_indicator])){
								$total_of_indicator += $output[$key_loc]['count'][$key_indicator][$month];
							}else{
								$total_of_indicator += 0;
							}
						}
						if($percentage_flag){
							if(isset($total_for_percentage[$key_loc]) && !empty($total_for_percentage[$key_loc])){
								foreach($types as $month){
									if(!empty($total_of_subheaders)){
										$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month]. '('. number_format(($output[$key_loc]['count'][$key_indicator][$month]*100)/$total_of_subheaders) .'%)';
									}else{
										$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month]. '(0%)';
									}
								}
								$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders. ' ('. number_format(($total_of_subheaders*100)/$total_for_percentage[$key_loc]) .'%)';
							}
						}
						
					}
					$total_of_total += $total_of_indicator;
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.'(100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					ksort($output[$key_loc]['count']);
					
				}else{
					$output[$key_loc]['name'] = $value_loc;
					$total_of_indicator=0;
					foreach($sub_indicator_array as $key_indicator => $value_indicator){
						$total_of_subheaders=0;
						foreach($types as $month){
							$output[$key_loc]['count'][$key_indicator][$month] = 0; 
							$total_of_subheaders =$output[$key_loc]['count'][$key_indicator][$month];
						}
						
						//creating an row of total so that it can be shown as the last row.
						if(array_key_exists($key_indicator,$total_row)){
							foreach($types as $month){
								$total_row[$key_indicator][$month] = $total_row[$key_indicator][$month] + $output[$key_loc]['count'][$key_indicator][$month];
							}
						}else{
							foreach($types as $month){
								$total_row[$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month];
							}
							
						}
						foreach($types as $month){
							$total_of_indicator += $output[$key_loc]['count'][$key_indicator][$month];
						}
						
						if(array_key_exists('total',$total_row[$key_indicator])){
							$total_row[$key_indicator]['total'] += $total_of_subheaders;
						}else{
							$total_row[$key_indicator]['total'] = $total_of_subheaders;
						}	
						
						if($percentage_flag){
							foreach($types as $month){
								$output[$key_loc]['count'][$key_indicator][$month] = $output[$key_loc]['count'][$key_indicator][$month] .' (0.00%)';
							}
							$output[$key_loc]['count'][$key_indicator]['total'] = $total_of_subheaders. '(0%)';
						}
					}
					if($percentage_flag){
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator.' (100%)'; 
					}else{
						$output[$key_loc]['count'][900 .count($sub_indicator_array)+1 .'_total'] = $total_of_indicator; 
					}
					
					$total_of_total += $total_of_indicator;
					ksort($output[$key_loc]['count']);
				}
			}
			
			if($percentage_flag){
				foreach($total_row as $key => $value){
					if(isset($value['total']) && !empty($value['total'])){
						foreach($types as $month){
							$total_row[$key][$month] = $value[$month] .' ('. number_format(($value[$month]*100)/$value['total']) .'%)';
						}
					}else{
						foreach($types as $month){
							if(!empty($value['total'])){
								$total_row[$key][$month] = $value[$month] .' ('. number_format(($value[$month]*100)/$value['total']) .'%)';
							}else{
								$total_row[$key][$month] = $value[$month] .' (0%)';
							}
						}
					}
					if(!empty($total_of_total)){
						$total_row[$key]['total'] = $total_row[$key]['total'] .'('.number_format(($total_row[$key]['total']*100)/$total_of_total) .'%)';
					}else{
						$total_row[$key]['total'] = $total_row[$key]['total'] .'(0.00%)';
					}
				}
			}
			
			if($percentage_flag){
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total.' (100%)';
			}else{
				$total_row[900 .count($sub_indicator_array)+1 .'_total'] = $total_of_total;
			}
			$output['total']['count'] = $total_row;
			$output['total']['name'] = 'Total';
				
			return $output;
		}
	}
}
 ?>
