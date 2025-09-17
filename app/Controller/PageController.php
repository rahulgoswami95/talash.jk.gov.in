<?php

class PageController extends AppController {

    // Model uses
    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert','OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail', 'PageLayout', 'PageComponent', 'PageLayoutRow', 'PageLayoutRowColumn', 'PageLayoutComponent', 'OoscConfigureData');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    //public $components = array('Security');
    
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
	public $memcached = '';
	public $memCachedRefreshTime = '';
        
    public function beforeFilter() {
        parent::beforeFilter();
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
                $this->memcached = new Memcached();
                $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT')); 
                $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
    }
    
	/**
     * Function to show Dashboard and its components
	 * Author - Harsh Agarwal
	 * Date - 06-Apr-2021
     */
    public function mainDashboard($id) {	

		if (!empty($id)) {
			//Get Page Layout details
			$pageDetails = $this->PageLayout->getPageLayout($id);
			$this->set("pageId", $id);
			$this->set("pageDetails", $pageDetails);

			if (!empty($pageDetails)) {
				
				$breadcrumbs = array(
					array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
					array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "mainDashboard", $id))),
				);
				$this->set('breadcrumbs', $breadcrumbs);
				$this->set('pagetitle', $pageDetails['PageLayout']['pl_layout_name']);
				
				//Get logged in User details
				$user_id = $this->Auth->user('ou_id');
				$user_type_id = $this->Auth->user('ou_user_type_id');
				$userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
				
				$this->set('user_id', $user_id);
				$this->set('user_type_id', $user_type_id);
				$this->set('userAreaDetails', $userAreaDetails);
				
				//Get All the Districts
				$district_details = $this->OoscDistrict->getAll();
				$this->set('district_details', $district_details);
                                //get current survey year from configurations table. By Saurav Choudhary on 24-Jan-2022. Task #127324
                                $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                                if($survey_year_detail != ''){
                                    $current_survey_year = $survey_year_detail;
                                }else{
                                    $current_survey_year = Configure::read('SURVEY_YEAR');
                                }
				
				$district = !empty($this->params['named']['district']) ? $this->params['named']['district'] : 0;
				$block = !empty($this->params['named']['block']) ? $this->params['named']['block'] : 0;
				$economic = !empty($this->params['named']['economic']) ? $this->params['named']['economic'] : 0;
                                $socialgroup = !empty($this->params['named']['socialgroup']) ? $this->params['named']['socialgroup'] : 0;
                                $religion = !empty($this->params['named']['religion']) ? $this->params['named']['religion'] : 0;
                                $migration = !empty($this->params['named']['migration']) ? $this->params['named']['migration'] : 0;
                                //set the current survey year as the default filter value for survey year. By Saurav Choudhary on 24-Jan-2022. Task #127324
				//$survey_year = !empty($this->params['named']['survey_year']) ? $this->params['named']['survey_year'] : 0;
                                $survey_year = !empty($this->params['named']['survey_year']) ? $this->params['named']['survey_year'] : $current_survey_year;
				$age_group = !empty($this->params['named']['age_group']) ? $this->params['named']['age_group'] : 0;
                                $date_range = !empty($this->params['named']['date_range']) ? $this->params['named']['date_range'] : '';
                                
				$filters = array(
					'district' => $district,
					'block' => $block,
					'economic' => $economic,
                                        'socialgroup' => $socialgroup,
                                        'religion' => $religion,
                                        'migration' => $migration,                                    
					'survey_year' => $survey_year,
					'age_group' => $age_group,
                                        'date_range' => $date_range,
				);
				
				//if (empty($district)) {
					if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
						if(in_array($user_type_id, array('7', '8'))) { //For Surveyor and Planning Officer
							$filters = array(
								'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
								'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
								'economic' => $economic,
                                                                'socialgroup' => $socialgroup,
                                                                'religion' => $religion,
                                                                'migration' => $migration,
								'survey_year' => $survey_year,
								'age_group' => $age_group,
                                                                'date_range' => $date_range,
							);
						} else if(in_array($user_type_id, array('5', '6'))) { //For Monitoring and Cluster Officer
							$filters = array(
								'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
								'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
								'economic' => $economic,
                                                                'socialgroup' => $socialgroup,
                                                                'religion' => $religion,
                                                                'migration' => $migration,
								'survey_year' => $survey_year,
								'age_group' => $age_group,
                                                                'date_range' => $date_range,
							);
						} else if($user_type_id == '4') { //For Block Officer
							$filters = array(
								'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
								'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
								'economic' => $economic,
                                                                'socialgroup' => $socialgroup,
                                                                'religion' => $religion,
                                                                'migration' => $migration,
								'survey_year' => $survey_year,
								'age_group' => $age_group,
                                                                'date_range' => $date_range,
							);
						} else if($user_type_id == '3') { //For District Officer
							$filters = array(
								'district' => $userAreaDetails[0]['OoscUserArea']['oua_district_id'],
								'block' => $userAreaDetails[0]['OoscUserArea']['oua_block_id'],
								'economic' => $economic,
                                                                'socialgroup' => $socialgroup,
                                                                'religion' => $religion,
                                                                'migration' => $migration,
								'survey_year' => $survey_year,
								'age_group' => $age_group,
                                                                'date_range' => $date_range,
							);
						}
					}
				//}
				$this->set('filters', $filters);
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

				//Conditions for District
                if (isset($filters['district']) && !empty($filters['district'])) {
                    $block_details = $this->OoscBlock->getAll($filters['district']);
                    $this->set('block_details', $block_details);
                }
				
				//Prepare page URL with filters
				$pageFilters = 'district:'.$district.'/block:'.$block.'/economic:'.$economic.'/socialgroup:'.$socialgroup.'/religion:'.$religion.'/migration:'.$migration.'/survey_year:'.$survey_year.'/age_group:'.$age_group.'/date_range:'.$date_range;
				$this->set('pageFilters', $pageFilters);
				
				$layoutId = $id; //Set Layout ID in a variable
				if (isset($layoutId) && !empty($layoutId)) {
					//Initialize array variable to keep row-colum mapping and row height
					$rowList = array();
					$rowHeight = array();
					//Initialize array variable to keep column-component mapping
					$columnList = array();
					
					//Get Layout Rows-Columns-Components mapping
					if (isset($pageDetails['PageLayout']['pl_id']) && !empty($pageDetails['PageLayout']['pl_id'])) {
						//Get Layout rows details
						$rows = $this->PageLayoutRow->getLayoutRows($pageDetails['PageLayout']['pl_id']);

						if (isset($rows) && !empty($rows)) {
							//Iterate Layout rows to prepare array of row, column and component mapping
							foreach ($rows as $row) {
								if (isset($row['PageLayoutRow']['plr_id']) && !empty($row['PageLayoutRow']['plr_id'])) {
									//Get Columns mapped to row
									$columns = $this->PageLayoutRowColumn->getLayoutRowColumns($pageDetails['PageLayout']['pl_id'], $row['PageLayoutRow']['plr_id']);
									if (isset($columns) && !empty($columns)) {
										//Iterate columns to prepare row-column mapping array
										foreach ($columns as $column) {
											//Set Row to column mapping in an array
											$rowList[$row['PageLayoutRow']['plr_row_id']][] = $column['PageLayoutRowColumn']['plrc_column_id'];
											$rowHeight[$row['PageLayoutRow']['plr_row_id']] = $row['PageLayoutRow']['plr_height'];
											//Get Column-Component mapping
											$components = $this->PageLayoutComponent->getLayoutRowColumnComponent($pageDetails['PageLayout']['pl_id'], $row['PageLayoutRow']['plr_id'], $column['PageLayoutRowColumn']['plrc_id']);
											if (isset($components) && !empty($components)) {
												//Iterate components to prepare column-component mapping array
												foreach ($components as $component) {
													//Get Component Name
													$componentDetails = $this->PageComponent->getComponentById($component['PageLayoutComponent']['plc_component_id']);
													$columnList[$column['PageLayoutRowColumn']['plrc_column_id']][] = array(
														'key' => $component['PageLayoutComponent']['plc_component_id'],
														'name' => $componentDetails['PageComponent']['pc_component_title'],
														'type' => $componentDetails['PageComponent']['pc_type'],
														'group' => $componentDetails['PageComponent']['pc_component_for'],
														'settings' => $componentDetails['PageComponent']['pc_settings']
													);
												}
											}
										}
									}
								}
							}
						}
					}
					//Assign variable to view variable
					$this->set('rowList', $rowList);
					$this->set('rowHeight', $rowHeight);
					$this->set('columnList', $columnList);
				}
				
				//BOC Dashboard Code to plot graphs of components - added by Harsh Agarwal on 06-Apr-2021
				$componentHTML = array();
				//Get Page Components and details
				if (!empty($columnList)) {
					foreach ($columnList as $components) {
						foreach ($components as $component) {							
							if (!empty($component['type'])) {
								Switch($component['type']) {
									case 1: //For charts type component
										if (isset($component['group']) && $component['group'] == '1') { //For Household components
											$componentHTML[$component['key']] = $this->householdComponent($component, $filters);
										} else if (isset($component['group']) && $component['group'] == '2') { //For Children components
											$componentHTML[$component['key']] = $this->childrenComponent($component, $filters);
										}
										break;
									case 2: //For Stats type component
										$componentHTML[$component['key']] = $this->statsComponent($component, $filters);
										break;
								}
							}
						}
					}
				}
				$this->set('componentHTML', $componentHTML);
			}
		} else {
            // No access permission
            parent::showNoAccess();
        }
    }
	
	/**
	 * Function statsComponent() to get the component HTML on the basis of component configuration details
	 * Added by Harsh Agarwal on 14-Apr-2021
	 */
	public function statsComponent($componentDetails, $filters = array()) {
		if (!empty($componentDetails)) {
			if (isset($componentDetails['settings']) && !empty($componentDetails['settings'])) {
				$statsDetails = json_decode($componentDetails['settings'], true);
				if (!empty($statsDetails['stats_type'])) {
					$statsComponent = array();
					//Stats Icon
					$statsComponent['icon'] = !empty($statsDetails['stats_icon']) ? $statsDetails['stats_icon'] : '';
					//Stats Icon
					$statsComponent['color'] = !empty($statsDetails['stats_color']) ? $statsDetails['stats_color'] : '';
					
					//List of Gender labels (Need to use it separately as we do not get Male/Female labels from Dropdown content table)
					$genderLabelList = Configure::read('GENDER_LABEL');
					//List of Migration labels (Need to use it separately as we do not get Migration labels from Dropdown content table)
					$migrationLabelList = Configure::read('MIGRATION_LABEL');
					//List of Disablity labels (Need to use it separately as we do not get Disability labels from Dropdown content table)
					$disabilityLabelList = Configure::read('DISABILITY_LABEL');
					//List of Enrolment labels (Need to use it separately as we do not get Enrolment labels from Dropdown content table)
					$enrolmentLabelList = Configure::read('ENROLMENT_LABEL');
					//List of Economic labels (Need to use it separately as we do not get Economic labels from Dropdown content table)
					$economicLabelList = Configure::read('ECONOMIC_LABEL');
					
					//Filters conditions
					$filterConditions = array();
					$ageConditions = array();
					//District Filter
					if (isset($filters['district']) && !empty($filters['district'])) {
						$filterConditions['ohd_district_id'] = $filters['district'];
					}
					//Block Filter
					if (isset($filters['block']) && !empty($filters['block'])) {
						$filterConditions['ohd_block_id'] = $filters['block'];
					}
					//Economic Filter
					if (isset($filters['economic']) && !empty($filters['economic'])) {
						$filterConditions['ohd_is_in_bpl'] = $filters['economic'];
					}
                                        //Social Group Filter
					if (isset($filters['socialgroup']) && !empty($filters['socialgroup'])) {
						$filterConditions['ohd_social_group'] = $filters['socialgroup'];
					}
                                        //Religion Filter
					if (isset($filters['religion']) && !empty($filters['religion'])) {
						$filterConditions['ohd_religion'] = $filters['religion'];
					}
                                        //Migration Filter
					if (isset($filters['migration']) && !empty($filters['migration'])) {
						$filterConditions['ohd_migration_category'] = $filters['migration'];
					}
					//Survey Year Filter
					if (isset($filters['survey_year']) && !empty($filters['survey_year'])) {
						$filterConditions['ohd_survey_year'] = $filters['survey_year'];
					}
					//Age Group Filter
					if (isset($filters['age_group']) && !empty($filters['age_group'])) {
						$age_group_filter = explode("-", $filters['age_group']);
						$ageConditions['ocd_age >='] = $age_group_filter[0];
						$ageConditions['ocd_age <='] = $age_group_filter[1];
					}
                                        
                                        //Date Range Filter (PM ID: 125467)
					if (isset($filters['date_range']) && !empty($filters['date_range'])) {
						$date_range_filter = explode(" to ", $filters['date_range']);                                                
						$filterConditions['ohd_survey_date >='] = trim($date_range_filter[0]);
						$filterConditions['ohd_survey_date <='] = trim($date_range_filter[1]);
					}
                                        
					//Default condition to use only approved data
					$defaultCondition['ohd_approval_status'] = 2;
                                        //default condition to count only OoSC children (dropped-out and never-enrolled)
                                        $OoscCondition['ocd_education_status IN'] = array('352', '353');
					
					//Final Conditions to place in SQL query
					$householdConditons = array_merge($defaultCondition, $filterConditions);
					$childrenConditons = array_merge($defaultCondition, $filterConditions, $ageConditions, $OoscCondition);
					
					switch($statsDetails['stats_type']) {
						case 'distribution_of_households_by_gender':
						
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_households_by_gender_' . md5(serialize($householdConditons)); 
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
								$this->OoscHouseholdTempDetail->recursive = -1;
							$getStats = $this->OoscHouseholdTempDetail->find("all", array(
								'fields' => array('count(ohd_id) as total', 'ohd_household_gender'),
								'conditions' => $householdConditons,
								'group' => array('ohd_household_gender')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
							
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									$statsComponent[$genderLabelList[$getStat['OoscHouseholdTempDetail']['ohd_household_gender']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($genderLabelList)) {
								foreach ($genderLabelList as $genderLabelList) {
									if (!isset($statsComponent[$genderLabelList])) {
										$statsComponent[$genderLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
						case 'distribution_of_households_by_migration_status':
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_households_by_migration_status_' . md5(serialize($householdConditons)); 
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
								$this->OoscHouseholdTempDetail->recursive = -1;
							$getStats = $this->OoscHouseholdTempDetail->find("all", array(
								'fields' => array('count(ohd_id) as total', 'ohd_migration_category'),
								'conditions' => $householdConditons,
								'group' => array('ohd_migration_category')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
                                                    
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									$statsComponent[$migrationLabelList[$getStat['OoscHouseholdTempDetail']['ohd_migration_category']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($migrationLabelList)) {
								foreach ($migrationLabelList as $migrationLabelList) {
									if (!isset($statsComponent[$migrationLabelList])) {
										$statsComponent[$migrationLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
						case 'distribution_of_households_by_economic_status':
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_households_by_economic_status_' . md5(serialize($householdConditons));
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
								$this->OoscHouseholdTempDetail->recursive = -1;
							$getStats = $this->OoscHouseholdTempDetail->find("all", array(
								'fields' => array('count(ohd_id) as total', 'ohd_is_in_bpl'),
								'conditions' => $householdConditons,
								'group' => array('ohd_is_in_bpl')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
							
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									$statsComponent[$economicLabelList[$getStat['OoscHouseholdTempDetail']['ohd_is_in_bpl']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($economicLabelList)) {
								foreach ($economicLabelList as $economicLabelList) {
									if (!isset($statsComponent[$economicLabelList])) {
										$statsComponent[$economicLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
						case 'distribution_of_oosc_by_gender':
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_oosc_by_gender_' . md5(serialize($childrenConditons));
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
							$getStats = $this->OoscChildrenTempDetail->find("all", array(
								'fields' => array('count(ocd_id) as total', 'ocd_gender'),
								'join' => array(
									array(
										'table' => 'oosc_household_temp_details',
										'type' => 'inner',
										'alias' => 'ohd',
										'conditions' => array('ohd.ohd_id = OoscChildrenTempDetails.ocd_household_id'),
									),
								),
								'conditions' => $childrenConditons,
								'group' => array('ocd_gender')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
							
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									$statsComponent[$genderLabelList[$getStat['OoscChildrenTempDetail']['ocd_gender']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($genderLabelList)) {
								foreach ($genderLabelList as $genderLabelList) {
									if (!isset($statsComponent[$genderLabelList])) {
										$statsComponent[$genderLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
						case 'distribution_of_oosc_normal_disabled':
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_oosc_normal_disabled_' . md5(serialize($childrenConditons));
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
							$getStats = $this->OoscChildrenTempDetail->find("all", array(
								'fields' => array('count(ocd_id) as total', 'ocd_is_child_disabled'),
								'join' => array(
									array(
										'table' => 'oosc_household_temp_details',
										'type' => 'inner',
										'alias' => 'ohd',
										'conditions' => array('ohd.ohd_id = OoscChildrenTempDetails.ocd_household_id'),
									),
								),
								'conditions' => $childrenConditons,
								'group' => array('ocd_is_child_disabled')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
							
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									$statsComponent[$disabilityLabelList[$getStat['OoscChildrenTempDetail']['ocd_is_child_disabled']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($disabilityLabelList)) {
								foreach ($disabilityLabelList as $disabilityLabelList) {
									if (!isset($statsComponent[$disabilityLabelList])) {
										$statsComponent[$disabilityLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
						case 'distribution_of_children_enrolled_not_enrolled':
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = 'distribution_of_children_enrolled_not_enrolled_' . md5(serialize($childrenConditons));
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getStats = $this->memcached->get($memCachedKey);
							} else {
							$getStats = $this->OoscChildrenTempDetail->find("all", array(
								'fields' => array('count(ocd_id) as total', 'ocd_enrolment_status'),
								'join' => array(
									array(
										'table' => 'oosc_household_temp_details',
										'type' => 'inner',
										'alias' => 'ohd',
										'conditions' => array('ohd.ohd_id = OoscChildrenTempDetails.ocd_household_id'),
									),
								),
								'conditions' => $childrenConditons,
								'group' => array('ocd_enrolment_status')
							));
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getStats, $this->memCachedRefreshTime);
								}
							}
							//End MemCached
							
							//Iterate DB results to prepare the statistics data
							if (!empty($getStats)) {
								foreach ($getStats as $getStat) {
									//Condition added to check null value as Not Enrolled does not have any value in database except NULL
									if (is_null($getStat['OoscChildrenTempDetail']['ocd_enrolment_status'])) {
										$getStat['OoscChildrenTempDetail']['ocd_enrolment_status'] = 2;
									}
									$statsComponent[$enrolmentLabelList[$getStat['OoscChildrenTempDetail']['ocd_enrolment_status']]] = $getStat[0]['total'];
								}
							}
							
							//Set all the placeholders
							if (!empty($enrolmentLabelList)) {
								foreach ($enrolmentLabelList as $enrolmentLabelList) {
									if (!isset($statsComponent[$enrolmentLabelList])) {
										$statsComponent[$enrolmentLabelList] = 0;
									}
								}
							}
							
							ksort($statsComponent); //Sort array by keys
							return $statsComponent;
							break;
					}
				}
			}
		}
	}
	
	/**
	 * Function labelsList() to get the labels by language ID
	 * Added by Harsh Agarwal on 19-Apr-2021
	 */
	protected function labelsList($languageId) {
		//Get the labels from database
		$labels = $this->OoscDropdownContent->getDropdownValuesByLanguage($languageId);
		$labelList = array(
			'total' => 'Total'
		);
		if (!empty($labels)) {
			foreach ($labels as $label) {
				$labelList[$label['OoscDropdownValue']['odv_field_id']] = $label['OoscDropdownValue']['odv_value'];
			}
		}
		
		return $labelList;
	}
	
	/**
	 * Function householdComponent() to get the component HTML on the basis of component configuration details
	 * Added by Harsh Agarwal on 14-Apr-2021
	 */
	public function householdComponent($componentDetails, $filters = array()) {
		if (!empty($componentDetails)) {
			
			//Prepare a list of X-Axis and Y-Axis Labels with available options
			$labelList = $this->labelsList(1); // 1 is language ID - by default getting english language values only
			
			//List of Gender labels (Need to use it separately as we do not get Male/Female labels from Dropdown content table)
			$genderLabelList = Configure::read('GENDER_LABEL');
                        
                        //List of Economic labels (Need to use it separately as we do not get BPL/APL labels from Dropdown content table) (Arihant Jain - 16-August-2021)
			$economicLabelList = Configure::read('ECONOMIC_LABEL');
                        
                        //List of migtration labels (Need to use it separately as we do not get Mograted/Non-Migrated labels from Dropdown content table) (Arihant Jain - 16-August-2021)
			$migrationLabelList = Configure::read('MIGRATION_LABEL');
			
			//Component Settings
			$componentSettings = json_decode($componentDetails['settings'], true);
			$componentHTML = '';
			if (isset($componentDetails['type'])) {
				Switch ($componentDetails['type']) {
					case 1: //For Charts
						//Set columns to populate data on graph
						$xAxisColumn = $componentSettings['x_axis_column'];  //This is the column for which labels will be placed on X-Axis
						$bifurcationColumn = $componentSettings['y_axis_column'];  //This is the column to bifurcate the data placed on X-Axis
						$operationType = $componentSettings['operation_type'];
						
						//Get data from database for Household Data (Dashboard Component)
						if (!empty($operationType) && !empty($xAxisColumn)) {
							Switch ($operationType) {
								case 'count':
									$functionQuery = 'count(ohd_id) as total';
									break;
								case 'sum':
									$functionQuery = 'sum(ohd_id) as total';
									break;
								case 'avg':
									$functionQuery = 'avg(ohd_id) as total';
									break;
							}
							
							//Filters conditions
							$filterConditions = array();
							//District Filter
							if (isset($filters['district']) && !empty($filters['district'])) {
								$filterConditions['ohd_district_id'] = $filters['district'];
							}
							//Block Filter
							if (isset($filters['block']) && !empty($filters['block'])) {
								$filterConditions['ohd_block_id'] = $filters['block'];
							}
							//Economic Filter
							if (isset($filters['economic']) && !empty($filters['economic'])) {
								$filterConditions['ohd_is_in_bpl'] = $filters['economic'];
							}
                                                        //Social Group Filter
                                                        if (isset($filters['socialgroup']) && !empty($filters['socialgroup'])) {
                                                                $filterConditions['ohd_social_group'] = $filters['socialgroup'];
                                                        }
                                                        //Religion Filter
                                                        if (isset($filters['religion']) && !empty($filters['religion'])) {
                                                                $filterConditions['ohd_religion'] = $filters['religion'];
                                                        }
                                                        //Migration Filter
                                                        if (isset($filters['migration']) && !empty($filters['migration'])) {
                                                                $filterConditions['ohd_migration_category'] = $filters['migration'];
                                                        }
							//Survey Year Filter
							if (isset($filters['survey_year']) && !empty($filters['survey_year'])) {
								$filterConditions['ohd_survey_year'] = $filters['survey_year'];
							}
                                                        
                                                        //Date Range Filter (PM ID: 125467)
                                                        if (isset($filters['date_range']) && !empty($filters['date_range'])) {
                                                                $date_range_filter = explode(" to ", $filters['date_range']);
                                                                $filterConditions['ohd_survey_date >='] = trim($date_range_filter[0]);
                                                                $filterConditions['ohd_survey_date <='] = trim($date_range_filter[1]);
                                                        }
                                                        
							//Default condition to use only approved data
							$defaultCondition['ohd_approval_status'] = 2;
                                        
							//Final Conditions to place in SQL query
							$householdConditons = array_merge($defaultCondition, $filterConditions);
							
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = $componentDetails['key'] . '_' . md5(serialize($householdConditons));
							}
							
							if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
								$getHouseholds = $this->memcached->get($memCachedKey);
							} else {
							//Dynamic query to fetch aggregate functiosn results from the DB table
							if (!empty($bifurcationColumn)) {
								$getHouseholds = $this->OoscHouseholdTempDetail->find("all", array(
									'fields' => array($functionQuery . ', ' . $xAxisColumn . ', '.$bifurcationColumn),
									'conditions' => $householdConditons,
									'group' => array($xAxisColumn, $bifurcationColumn)
								));
							} else {
								$getHouseholds = $this->OoscHouseholdTempDetail->find("all", array(
									'fields' => array($functionQuery . ', ' . $xAxisColumn),
									'conditions' => $householdConditons,
									'group' => array($xAxisColumn)
								));
							}
								if ($memCachedStatus == 'ON') {
									$this->memcached->set($memCachedKey, $getHouseholds, $this->memCachedRefreshTime);
								}
							}

							//Define variables to hold values
							$xAxisValues = array();   //XAxis List
							$legendValues = array(); //Graph Legend Data Values
							$graphData = array();  //Graph Values
							//$graphDataSeries2 = array();  //Graph Values for second series in case of Donut Chart
							$legendData = array(); //Legend Data
							//$legendDataSeries2 = array(); //Legend Data for second series in case of Donut Chart
							$xAxisValuesString = '';   //X-Axis pointers String
							$legendValuesString = '';   //Legend Values String
							
							//Iterate DB results to prepare the X-Axis pointers and Legend values
							if (!empty($getHouseholds)) {
								foreach ($getHouseholds as $getHousehold) {
									//Set X-Axis Values
									if ($xAxisColumn == 'ohd_household_gender') {
										if (!in_array($genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]];
										}
									}
                                                                        //For Economic Level (Arihant Jain - 16-August-2021)
                                                                        else if ($xAxisColumn == 'ohd_is_in_bpl') {
										if (!in_array($economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]];
										}
									}
                                                                        else {
										if (!in_array($labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]];
										}
									}
									
									//Set Legend Values
									if (!empty($bifurcationColumn)) {
										if ($bifurcationColumn == 'ohd_household_gender') {
											if (!in_array($genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]];
											}
										}
                                                                                //For Economic Level (Arihant Jain - 16-August-2021)
                                                                                else if ($bifurcationColumn == 'ohd_is_in_bpl') {
											if (!in_array($economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]];
											}
										}
                                                                                else {
											if (!in_array($labelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $labelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]];
											}
										}
									} else {
										if (!in_array($labelList['total'], $legendValues)) {
											$legendValues[] = $labelList['total'];
										}
									}
									
									//Prepare data corresponding to X-Axis Pointer and Legend
									if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'pictorialBar') {
										if (!empty($bifurcationColumn)) {
											if ($bifurcationColumn == 'ohd_household_gender') {
												$graphData[$genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]]][$labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]]] = $getHousehold[0]['total'];
											}
                                                                                        //For Economic Level (Arihant Jain - 16-August-2021)
                                                                                        else if ($bifurcationColumn == 'ohd_is_in_bpl') {
												$graphData[$economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]]][$labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]]] = $getHousehold[0]['total'];
											}
                                                                                        else {
												$graphData[$labelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]]][$labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]]] = $getHousehold[0]['total'];
											}
										} else {
											$graphData[$labelList['total']][$labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]]] = $getHousehold[0]['total'];
										}
									} else if ($componentSettings['graph_type'] == 'pie') {
										if (!empty($bifurcationColumn)) {
											/*if ($bifurcationColumn == 'ohd_household_gender') {
												$graphDataSeries2[] = array(
													'name' => $genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]],
													'value' => $getHousehold[0]['total']
												);
											} else {
												$graphDataSeries2[] = array(
													'name' => $labelList[$getHousehold['OoscHouseholdTempDetail'][$bifurcationColumn]],
													'value' => $getHousehold[0]['total']
												);
											}*/
										} else {
											if ($xAxisColumn == 'ohd_household_gender') {
												$graphData[] = array(
													'name' => $genderLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]],
													'value' => $getHousehold[0]['total']
												);
											}
                                                                                        //For Economic Level (Arihant Jain - 16-August-2021)
                                                                                        else if ($xAxisColumn == 'ohd_is_in_bpl') {
												$graphData[] = array(
													'name' => $economicLabelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]],
													'value' => $getHousehold[0]['total']
												);
											}
                                                                                        else {
												$graphData[] = array(
													'name' => $labelList[$getHousehold['OoscHouseholdTempDetail'][$xAxisColumn]],
													'value' => $getHousehold[0]['total']
												);
											}
										}
									}
								}
								
								//Prepare graph data
								if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'pictorialBar') {
									if (!empty($legendValues) && !empty($xAxisValues)) {
										foreach ($legendValues as $legendValue) {
											foreach ($xAxisValues as $xAxisValue) {
												if (!isset($graphData[$legendValue][$xAxisValue])) {
													$graphData[$legendValue][$xAxisValue] = '0';
												}
											}
										}
									}
								} else if ($componentSettings['graph_type'] == 'pie') {
									if (!empty($xAxisValues)) {
										foreach ($xAxisValues as $xAxisValue) {
											if (!empty($graphData)) {
												foreach ($graphData as $graph) {
													if (!isset($graph['name']) && $graph['name'] != $xAxisValue) {
														$graphData[] = array(
															'name' => $xAxisValue,
															'value' => 0
														);
													}
												}
											}
										}
									}
									
									//For second series
									/*if (!empty($legendValues)) {
										foreach ($legendValues as $legendValue) {
											if (!empty($graphDataSeries2)) {
												foreach ($graphDataSeries2 as $graph) {
													if (!isset($graph['name']) && $graph['name'] != $legendValue) {
														$graphDataSeries2[] = array(
															'name' => $legendValue,
															'value' => 0
														);
													}
												}
											}
										}
									}*/
								}
								
								//Prepare X-Axis pointers and legends values string for Graph JSON
								$xAxisValuesString = implode("', '", $xAxisValues);
								$legendValuesString = implode("', '", $legendValues);
								
								//Set up Graph Series to place in Graph JSON
								if (!empty($legendValues)) {
									foreach ($legendValues as $legendValue) {
										if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column') {
											ksort($graphData[$legendValue]);
											$legendData[] = array(
												'name' => $legendValue,
												'data' => array_values($graphData[$legendValue]),
												'type' => ($componentSettings['graph_type'] == 'column') ? 'bar' : $componentSettings['graph_type'],
												'showBackground' => true,
												'backgroundStyle' => array('color' => 'rgba(180, 180, 180, 0.2)'),
												//'itemStyle' => array('normal' => array('color' => $componentSettings['color']))
											);
										} else if ($componentSettings['graph_type'] == 'pictorialBar') {
											ksort($graphData[$legendValue]);
											
											$graphValue = array_values($graphData[$legendValue]);
											$graphValueData = array();
											foreach ($graphValue as $graphValue) {
												if ($legendValue == 'Male') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m421.18 384.96-81.728-20.437-6.955-27.819c21.867-21.653 36.843-51.392 41.28-81.899 12.117-3.413 21.504-13.803 23.125-26.837l5.333-42.667c1.131-9.003-1.643-18.112-7.616-24.939-3.499-4.011-7.915-7.04-12.8-8.896l1.963-40.171 7.979-8c12.011-12.779 21.973-34.688 1.152-66.475-16-24.425-43.178-36.82-80.81-36.82-14.848 0-49.024 0-80.853 21.376-90.881 1.899-103.25 44.117-103.25 85.291 0 9.579 2.325 31.147 3.861 44.16-5.483 1.728-10.453 4.928-14.336 9.344-6.08 6.891-8.896 16.043-7.765 25.152l5.333 42.667c1.749 13.909 12.309 24.853 25.664 27.456 4.416 29.333 18.624 58.112 39.232 79.403l-7.424 29.717-81.728 20.437c-53.504 13.333-90.837 61.162-90.837 116.33 0 5.888 4.779 10.667 10.667 10.667h490.67c5.888 0 10.667-4.821 10.667-10.709-1e-3 -55.126-37.334-102.96-90.817-116.33z'
													);
												} else if ($legendValue == 'Female') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m421.18 384.96-81.728-20.437-4.715-18.88c56.384-9.493 85.397-26.389 86.677-27.136 3.029-1.771 4.907-4.992 5.163-8.491 0.235-3.499-1.323-6.933-4.075-9.131-0.383-0.298-38.506-31.786-38.506-140.88 0-92.011-21.525-138.67-64-138.67h-6.293c-15.318-14.805-26.816-21.333-57.707-21.333-40.085 0-128 40.299-128 160 0 109.1-38.123 140.59-38.4 140.8-2.837 2.133-4.437 5.525-4.267 9.067 0.192 3.563 2.112 6.763 5.163 8.597 1.28 0.768 30.016 17.749 86.741 27.221l-4.715 18.837-81.727 20.438c-53.462 13.376-90.795 61.205-90.795 116.37 0 5.888 4.779 10.667 10.667 10.667h490.67c5.888 0 10.667-4.821 10.667-10.709-1e-3 -55.126-37.334-102.96-90.817-116.33z'
													);
												} else if ($legendValue == 'Transgender') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m489.675 8.318-100.514-8.318-2.475 29.898 55.594 4.6-93.497 93.496c-26.165-21.328-58.594-32.926-92.809-32.926s-66.645 11.598-92.81 32.926l-28.137-28.137 26.479-26.479-21.213-21.213-26.479 26.479-44.567-44.567 50.5-4.179-2.474-29.898-95.42 7.896-7.896 95.42 29.897 2.474 4.179-50.5 44.568 44.568-26.479 26.479 21.213 21.213 26.479-26.479 28.108 28.108c-21.482 26.216-33.164 58.763-33.164 93.106 0 39.323 15.313 76.292 43.119 104.098 24.239 24.239 55.442 38.981 89.098 42.365v52.724h-41.18v30h41.18v40.477h30v-40.477h41.18v-30h-41.18v-52.724c33.655-3.384 64.858-18.126 89.098-42.365 53.864-53.865 57.178-139.429 9.948-197.198l93.473-93.473 4.6 55.594 29.898-2.474zm-150.816 316.851c-22.14 22.139-51.575 34.332-82.885 34.332s-60.746-12.193-82.885-34.332c-45.703-45.703-45.703-120.066 0-165.769 22.139-22.139 51.575-34.332 82.885-34.332 31.309 0 60.745 12.193 82.885 34.332 45.701 45.703 45.701 120.067 0 165.769z'
													);
												}
											}
											
											$legendData[] = array(
												'name' => $legendValue,
												'type' => $componentSettings['graph_type'],
												'barGap' => '20%',
												'label' => array(
													'normal' => array(
														'show' => false, 
														'position' => 'right', 
														'offset' => array(30, 0), 
														'textStyle' => array(
															'fontSize' => 12
														)
													)
												),
												'symbolRepeat' => true,
												'symbolSize' => array('100%', '100%'),
												'barCategoryGap' => '10%',
												'data' => $graphValueData
											);
										} else if ($componentSettings['graph_type'] == 'pie') {
											$legendData[] = array(
												'name' => $legendValue,
												'type' => $componentSettings['graph_type'],
												'radius' => '70%',
												'center' => array('50%', '57.5%'),
												'itemStyle' => array(
													'label' => array('formatter' => '{b}: ' + '{c} ' + '({d}%)'), 
													'labelLine' => array('show' => 'true'),
												),
												'data' => $graphData
											);
											
											//For donut chart
											/*(if (!empty($bifurcationColumn)) {
												$legendDataSeries2[] = array(
													'name' => $legendValue,
													'type' => $componentSettings['graph_type'],
													'radius' => '70%',
													'center' => array('50%', '57.5%'),
													'itemStyle' => array(
														'label' => array('position' => 'inner', 'formatter' => '{b}: ' + '{c} ' + '({d}%)'), 
														'labelLine' => array('show' => 'true'),
													),
													'data' => $graphDataSeries2
												);
											}*/
										}
									}
								}
							}
							//Prepare JSON for Graph with settings
							
							if ($componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'line') {
                                                            //added new parameters minInterval: 1, scale: false to neglect the decimals in axis and starting the scale from 0 respectively. By Saurav Choudhary on 29-Dec-2021. Ticket #126535 and #126537
								$componentHTML = "tooltip: {trigger: 'axis',axisPointer: { type: 'shadow' }},grid: {x: 50,x2: 40,y: 35,y2: 125}, legend: {data: ['".$legendValuesString."']},xAxis: [{type: 'category',axisLabel: {rotate: 45, width: 150, overflow: 'truncate'},data: ['".$xAxisValuesString."'],axisTick: {alignWithLabel: true}}],yAxis: [{minInterval: 1, type: 'value', scale: false}],series: ".json_encode($legendData).", toolbox: {show: true,orient: 'vertical',x:'right',y: 'center',itemGap: 15,showTitle: false,feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataZoom: {show: true,title: {dataZoom: 'Data zoom',dataZoomReset: 'Reset zoom'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {line: 'Switch to line chart',bar: 'Switch to bar chart',},type: ['line', 'bar']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}}";
							} else if ($componentSettings['graph_type'] == 'bar') {
                                                            //added new parameters minInterval: 1, scale: false to neglect the decimals in axis and starting the scale from 0 respectively. By Saurav Choudhary on 29-Dec-2021. Ticket #126535 and #126537
								$componentHTML = "tooltip: {trigger: 'axis',axisPointer: { type: 'shadow' }},grid: {x: 195,x2: 90,y: 35,y2: 55}, legend: {data: ['".$legendValuesString."']},yAxis: [{type: 'category',axisLabel: {rotate: 0, width: 190, overflow: 'truncate'},data: ['".$xAxisValuesString."'],axisTick: {alignWithLabel: true}}],xAxis: [{minInterval: 1, type: 'value', scale: false}],series: ".json_encode($legendData).", toolbox: {show: true,orient: 'vertical',x:'right',y: 'center',itemGap: 15,showTitle: false,feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataZoom: {show: true,title: {dataZoom: 'Data zoom',dataZoomReset: 'Reset zoom'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {line: 'Switch to line chart',bar: 'Switch to bar chart',},type: ['line', 'bar']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}}";
							} else if ($componentSettings['graph_type'] == 'pictorialBar') {
								$componentHTML = "title: {text: ''},legend: {data: ['".$legendValuesString."']},tooltip: {trigger: 'axis',axisPointer: {type: 'shadow'}},	grid: {x: 195,x2: 90,y: 35,y2: 55},yAxis: {data: ['".$xAxisValuesString."'],inverse: true,axisLine: {show: false},axisTick: {show: false},axisLabel: {rotate: 0, width: 190, overflow: 'truncate'},axisPointer: {label: {show: true,margin: 0}}},xAxis: {splitLine: {show: false},axisLabel: {show: false},axisTick: {show: false},axisLine: {show: false}},series:".json_encode($legendData);
							} else if ($componentSettings['graph_type'] == 'pie') {
								$componentHTML = "tooltip: {trigger: 'item',formatter: '{a} <br/>{b}: {c} <br/>({d}%)'},legend: {orient: 'horizontal',x: 'left',data: ['".$xAxisValuesString."']},toolbox: {show: true,orient: 'vertical',feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {pie: 'Switch to pies',funnel: 'Switch to funnel',},type: ['pie', 'funnel'],option: {funnel: {x: '25%',y: '20%',width: '50%',height: '70%',funnelAlign: 'left',max: 1548}}},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}},calculable: true,series: ".json_encode($legendData);
								//$componentHTML = "tooltip: {trigger: 'item',formatter: '{a} <br/>{b}: {c} ({d}%)'},legend: {orient: 'vertical',x: 'left',data: ['".$xAxisValuesString."']},toolbox: {show: true,orient: 'vertical',feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {pie: 'Switch to pies',funnel: 'Switch to funnel',},type: ['pie', 'funnel']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}},calculable: false,series: [".json_encode($legendData). json_encode($legendDataSeries2).",{name: 'Main Occupation',type: 'pie',radius: ['60%', '85%'],x: '55%',y: '7.5%',width: '35%',height: '85%',funnelAlign: 'left',max: 1048,data: [{value: 535, name: 'Cultivator'},{value: 310, name: 'Animal Husbandry/Fishery'},{value: 234, name: 'Agriculture Wage Labour'},{value: 135, name: 'Non-Agriculture Wage Labour'},{value: 948, name: 'Self-Employed'},{value: 251, name: 'Regular Wage/Salary'}]}]";
							}
							
							return $componentHTML;
						}
						
						//EOC Dashboard Code to plot graphs of components - added by Harsh Agarwal on 06-Apr-2021
						
						break;
					case 2: //For Statistics
					
						break;
				}
			}
		}
	}
	
	/**
	 * Function childrenComponent() to get the component HTML on the basis of component configuration details
	 * Added by Harsh Agarwal on 19-Apr-2021
	 */
	public function childrenComponent($componentDetails, $filters = array()) {
		if (!empty($componentDetails)) {
			
			//Prepare a list of X-Axis and Y-Axis Labels with available options
			$labelList = $this->labelsList(1); // 1 is language ID - by default getting english language values only
			
			//List of Gender labels (Need to use it separately as we do not get Male/Female labels from Dropdown content table)
			$genderLabelList = Configure::read('GENDER_LABEL');
			
			//List of Age Group labels (Need to use it separately as we do not get Age Group labels from Dropdown content table)
			$ageLabelList = Configure::read('AGE_GROUP_LABEL');
			
			//Component Settings
			$componentSettings = json_decode($componentDetails['settings'], true);
			$componentHTML = '';
			if (isset($componentDetails['type'])) {
				Switch ($componentDetails['type']) {
					case 1: //For Charts
						//Set columns to populate data on graph
						$xAxisColumn = $componentSettings['x_axis_column'];  //This is the column for which labels will be placed on X-Axis
						$bifurcationColumn = $componentSettings['y_axis_column'];  //This is the column to bifurcate the data placed on X-Axis
						$operationType = $componentSettings['operation_type'];
						
						//Get data from database for Household Data (Dashboard Component)
						if (!empty($operationType) && !empty($xAxisColumn)) {
							Switch ($operationType) {
								case 'count':
									$functionQuery = 'count(distinct ocd_id) as total';
									break;
								case 'sum':
									$functionQuery = 'sum(distinct ocd_id) as total';
									break;
								case 'avg':
									$functionQuery = 'avg(distinct ocd_id) as total';
									break;
							}
							
							//Filters conditions
							$filterConditions = array();
							//District Filter
							if (isset($filters['district']) && !empty($filters['district'])) {
								$filterConditions['OoscHouseholdTempDetails.ohd_district_id'] = $filters['district'];
							}
							//Block Filter
							if (isset($filters['block']) && !empty($filters['block'])) {
								$filterConditions['OoscHouseholdTempDetails.ohd_block_id'] = $filters['block'];
							}
							//Economic Filter
							if (isset($filters['economic']) && !empty($filters['economic'])) {
								$filterConditions['OoscHouseholdTempDetails.ohd_is_in_bpl'] = $filters['economic'];
							}
                                                        //Social Group Filter
                                                        if (isset($filters['socialgroup']) && !empty($filters['socialgroup'])) {
                                                                $filterConditions['OoscHouseholdTempDetails.ohd_social_group'] = $filters['socialgroup'];
                                                        }
                                                        //Religion Filter
                                                        if (isset($filters['religion']) && !empty($filters['religion'])) {
                                                                $filterConditions['OoscHouseholdTempDetails.ohd_religion'] = $filters['religion'];
                                                        }
                                                        //Migration Filter
                                                        if (isset($filters['migration']) && !empty($filters['migration'])) {
                                                                $filterConditions['OoscHouseholdTempDetails.ohd_migration_category'] = $filters['migration'];
                                                        }
							//Survey Year Filter
							if (isset($filters['survey_year']) && !empty($filters['survey_year'])) {
								$filterConditions['OoscHouseholdTempDetails.ohd_survey_year'] = $filters['survey_year'];
							}
							//Age Group Filter
							if (isset($filters['age_group']) && !empty($filters['age_group'])) {
								$age_group_filter = explode("-", $filters['age_group']);
								$filterConditions['ocd_age >='] = $age_group_filter[0];
								$filterConditions['ocd_age <='] = $age_group_filter[1];
							}
                                                        
                                                        //Date Range Filter (PM ID: 125467)
                                                        if (isset($filters['date_range']) && !empty($filters['date_range'])) {
                                                                $date_range_filter = explode(" to ", $filters['date_range']);
                                                                //added the alias OoscHouseholdTempDetails to use the household table column ohd_survey_date in the query otherwise it throws error "Column 'ohd_survey_date' in where clause is ambiguous". By Saurav Choudhary 
                                                                $filterConditions['OoscHouseholdTempDetails.ohd_survey_date >='] = trim($date_range_filter[0]);
                                                                $filterConditions['OoscHouseholdTempDetails.ohd_survey_date <='] = trim($date_range_filter[1]);
                                                        }
                                                        
							//Default condition to use only approved data
							$defaultCondition['OoscHouseholdTempDetails.ohd_approval_status'] = 2;
							//default condition to count only OoSC children (dropped-out and never-enrolled)
                                                        $defaultCondition['ocd_education_status IN'] = array('352', '353');
							//get the number from follow up and grade component column and remove numbers from the column name
							if (strpos($xAxisColumn, 'ocmd_followup_status') !== false || strpos($xAxisColumn, 'ocmd_learning_progress') !== false) {
								//Get the number from Follow up and Grade component column
								$followUpNumber = str_replace(array('ocmd_followup_status', 'ocmd_learning_progress'), '', $xAxisColumn);
								//Remove Numbers from the coumn name in case of Follow up and Grade component
								$xAxisColumn = str_replace(array(1,2,3,4), '', $xAxisColumn);
							}
							//Column conditions to ignore value 0 of columns
							$columnConditions[$xAxisColumn . ' !='] = 0;
							if (!empty($bifurcationColumn)) {
								$columnConditions[$bifurcationColumn . ' !='] = 0;
							}
                                                        //added extra check to not use the label '00- Select Reason' for value 57 when $xAxisColumn or $bifurcationColumn is 'ocd_first_reason' or 'ocd_second_reason'. By Saurav Choudhary on 29-Dec-2021. Bug #126537
                                                        if(in_array($xAxisColumn, ['ocd_first_reason', 'ocd_second_reason'])){
                                                            $columnConditions[$xAxisColumn . ' !='] = 57;
                                                        }
                                                        if(in_array($bifurcationColumn, ['ocd_first_reason', 'ocd_second_reason'])){
                                                            if (!empty($bifurcationColumn)) {
                                                                    $columnConditions[$bifurcationColumn . ' !='] = 57;
                                                            }
                                                        }
							//Final Conditions to place in SQL query
							$childrenConditons = array_merge($defaultCondition, $filterConditions, $columnConditions);
                                                        
							//MemCached Implementation - Added by Harsh Agarwal on 09-Sep-2021
							$memCachedStatus = Configure::read("MEMCACHED_STATUS");
							$memCachedKey = '';
							if ($memCachedStatus == 'ON') {
								$memCachedKey = $componentDetails['key'] . '_' . md5(serialize($childrenConditons));
							}
							
							//Dynamic query to fetch aggregate functiosn results from the DB table
							if ($xAxisColumn == 'ocmd_followup_status' || $xAxisColumn == 'ocmd_learning_progress') {
								if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
									$getChildren = $this->memcached->get($memCachedKey);
								} else {
									
								//Follow up status and Grade related graphs query
								if (!empty($bifurcationColumn)) {
									$getChildren = $this->OoscChildrenTempDetail->find("all", array(
										'fields' => array($functionQuery . ', ocmd.ocmd_survey_id, COUNT(ocmd.ocmd_survey_id), '.$bifurcationColumn),
										'joins' => array(
											array(
												'table' => 'oosc_children_monitoring_temp_details',
												'type' => 'inner',
												'alias' => 'ocmd',
												'conditions' => array('ocmd.ocmd_survey_id = ocd_id'),
											),
											array(
												'table' => 'oosc_household_temp_details',
												'type' => 'inner',
												'alias' => 'ohd',
												'conditions' => array('ohd.ohd_id = ocd_household_id'),
											),
										),
										'conditions' => $childrenConditons,
										'group' => array('ocmd.ocmd_survey_id having COUNT(ocmd.ocmd_survey_id) = '.$followUpNumber)
									));
								} else {
									$getChildren = $this->OoscChildrenTempDetail->find("all", array(
										'fields' => array($functionQuery . ', ocmd.ocmd_survey_id, COUNT(ocmd.ocmd_survey_id)', ),
										'joins' => array(
											array(
												'table' => 'oosc_children_monitoring_temp_details',
												'type' => 'inner',
												'alias' => 'ocmd',
												'conditions' => array('ocmd.ocmd_survey_id = ocd_id'),
											),
											array(
												'table' => 'oosc_household_temp_details',
												'type' => 'inner',
												'alias' => 'ohd',
												'conditions' => array('ohd.ohd_id = ocd_household_id'),
											),
										),
										'conditions' => $childrenConditons,
										'group' => array('ocmd.ocmd_survey_id having COUNT(ocmd.ocmd_survey_id) = '.$followUpNumber)
									));
								}
									if ($memCachedStatus == 'ON') {
										$this->memcached->set($memCachedKey, $getChildren, $this->memCachedRefreshTime);
									}
								}
                                                                
								//Update Get Children Array with details of Monitoring i.e. Follow up Status and Grade
								if (!empty($getChildren)) {
									$xAxisColumnTotal = array();
									foreach ($getChildren as $key => $children) {
										if (!empty($children['ocmd']['ocmd_survey_id'])) {
											//Get the last follow up status from monitoring table
											$getMonitoringDetails = $this->OoscChildrenMonitoringTempDetail->find("first", array(
												'fields' => array($xAxisColumn),
												'conditions' => array('ocmd_survey_id' => $children['ocmd']['ocmd_survey_id']),
												'order' => array('ocmd_followup_date DESC')
											));
											
											if (!empty($getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn])) {
												if (!empty($bifurcationColumn)) {
                                                                                                    if (isset($xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]])) {
                                                                                                        if (isset($xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]][$children['OoscChildrenTempDetail'][$bifurcationColumn]])) {
                                                                                                                $xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]][$children['OoscChildrenTempDetail'][$bifurcationColumn]] += 1;
                                                                                                            }
                                                                                                        } else {
                                                                                                            $xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]][$children['OoscChildrenTempDetail'][$bifurcationColumn]] = 1;
                                                                                                        }

                                                                                                        $getChildren[$key]['OoscChildrenTempDetail'] = array(
														'ocmd_survey_id' => $children['ocmd']['ocmd_survey_id'],
														$xAxisColumn => $getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn],
														$bifurcationColumn => $children['OoscChildrenTempDetail'][$bifurcationColumn]
													);
												} else {
													if (isset($xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]])) {
														$xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]] += 1; 
													} else {
														$xAxisColumnTotal[$getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]] = 1; 
													}
													
													$getChildren[$key]['OoscChildrenTempDetail'] = array(
														'ocmd_survey_id' => $children['ocmd']['ocmd_survey_id'],
														$xAxisColumn => $getMonitoringDetails['OoscChildrenMonitoringTempDetail'][$xAxisColumn]
													);
												}
											}
										}
									}
									
									//Re iterate loop to set total by xAxisColumn
									foreach ($getChildren as $key => $children) {
										if (!empty($bifurcationColumn)) {
                                                                                    if(isset($getChildren[$key]['OoscChildrenTempDetail'][$xAxisColumn]) && isset($getChildren[$key]['OoscChildrenTempDetail'][$bifurcationColumn])){
											$getChildren[$key][0]['total'] = $xAxisColumnTotal[$getChildren[$key]['OoscChildrenTempDetail'][$xAxisColumn]][$getChildren[$key]['OoscChildrenTempDetail'][$bifurcationColumn]];
                                                                                    }
										} else {
											$getChildren[$key][0]['total'] = $xAxisColumnTotal[$getChildren[$key]['OoscChildrenTempDetail'][$xAxisColumn]];
										}
									}
								}
							} else {
								if (!empty($bifurcationColumn)) {
									$getChildren = $this->OoscChildrenTempDetail->find("all", array(
										'fields' => array($functionQuery . ', ' . $xAxisColumn . ', '.$bifurcationColumn),
										'join' => array(
											array(
												'table' => 'oosc_household_temp_details',
												'type' => 'inner',
												'alias' => 'ohd',
												'conditions' => array('ohd.ohd_id = OoscChildrenTempDetails.ocd_household_id'),
											),
										),
										'conditions' => $childrenConditons,
										'group' => array($xAxisColumn, $bifurcationColumn)
									));
								} else {
									$getChildren = $this->OoscChildrenTempDetail->find("all", array(
										'fields' => array($functionQuery . ', ' . $xAxisColumn),
										'join' => array(
											array(
												'table' => 'oosc_household_temp_details',
												'type' => 'inner',
												'alias' => 'ohd',
												'conditions' => array('ohd.ohd_id = OoscChildrenTempDetails.ocd_household_id'),
											),
										),
										'conditions' => $childrenConditons,
										'group' => array($xAxisColumn)
									));
								}
							}
							
							//Define variables to hold values
							$xAxisValues = array();   //XAxis List
							$legendValues = array(); //Graph Legend Data Values
							$graphData = array();  //Graph Values
							//$graphDataSeries2 = array();  //Graph Values for second series in case of Donut Chart
							$legendData = array(); //Legend Data
							//$legendDataSeries2 = array(); //Legend Data for second series in case of Donut Chart
							$xAxisValuesString = '';   //X-Axis pointers String
							$legendValuesString = '';   //Legend Values String
							
							//Iterate DB results to prepare the X-Axis pointers and Legend values
							if (!empty($getChildren)) {
								foreach ($getChildren as $getChildren) {
									//Set X-Axis Values
                                                                        if (isset($getChildren['OoscChildrenTempDetail'][$xAxisColumn])) {
									if ($xAxisColumn == 'ocd_gender') {
										if (!in_array($genderLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $genderLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]];
										}
									} else if ($xAxisColumn == 'ocd_age') {
										if (!in_array($ageLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $ageLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]];
										}
									} else {
										if (!in_array($labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]], $xAxisValues)) {
											$xAxisValues[] = $labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]];
										}
									}
                                                                        }
									
									//Set Legend Values
									if (!empty($bifurcationColumn)) {
										if ($bifurcationColumn == 'ocd_gender') {
											if (!in_array($genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]];
											}
										} else if ($bifurcationColumn == 'ocd_age') {
											if (!in_array($ageLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $ageLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]];
											}
										} else {
											if (!in_array($labelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]], $legendValues)) {
												$legendValues[] = $labelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]];
											}
										}
									} else {
										if (!in_array($labelList['total'], $legendValues)) {
											$legendValues[] = $labelList['total'];
										}
									}
									
									//Prepare data corresponding to X-Axis Pointer and Legend
									if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'pictorialBar') {
										if (!empty($bifurcationColumn)) {
											if ($bifurcationColumn == 'ocd_gender') {
												if ($xAxisColumn == 'ocd_age') {
                                                                                                    if(isset($graphData[$genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$ageLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]])){
													$graphData[$genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$ageLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] += $getChildren[0]['total'];
                                                                                                    } else {
                                                                                                        $graphData[$genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$ageLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
                                                                                                    }
												} else {
                                                                                                    if(isset($getChildren['OoscChildrenTempDetail'][$bifurcationColumn]) && isset($getChildren['OoscChildrenTempDetail'][$xAxisColumn])){
													$graphData[$genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
												}
												}
											} else if ($bifurcationColumn == 'ocd_age') {
												if ($xAxisColumn == 'ocd_gender') {
													$graphData[$ageLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$genderLabelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
												} else {
													$graphData[$ageLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
												}
											} else {
												$graphData[$labelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]]][$labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
											}
										} else {
											$graphData[$labelList['total']][$labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]]] = $getChildren[0]['total'];
										}
									} else if ($componentSettings['graph_type'] == 'pie') {
										if (!empty($bifurcationColumn)) {
											/*if ($bifurcationColumn == 'oc_gender') {
												$graphDataSeries2[] = array(
													'name' => $genderLabelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]],
													'value' => $getChildren[0]['total']
												);
											} else {
												$graphDataSeries2[] = array(
													'name' => $labelList[$getChildren['OoscChildrenTempDetail'][$bifurcationColumn]],
													'value' => $getChildren[0]['total']
												);
											}*/
										} else {
											$graphData[] = array(
												'name' => $labelList[$getChildren['OoscChildrenTempDetail'][$xAxisColumn]],
												'value' => $getChildren[0]['total']
											);
										}
									}
								}
								
								//Prepare graph data
								if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'pictorialBar') {
									if (!empty($legendValues) && !empty($xAxisValues)) {
										foreach ($legendValues as $legendValue) {
											foreach ($xAxisValues as $xAxisValue) {
												if (!isset($graphData[$legendValue][$xAxisValue])) {
													$graphData[$legendValue][$xAxisValue] = '0';
												}
											}
										}
									}
								} else if ($componentSettings['graph_type'] == 'pie') {
									if (!empty($xAxisValues)) {
										foreach ($xAxisValues as $xAxisValue) {
											if (!empty($graphData)) {
												foreach ($graphData as $graph) {
													if (!isset($graph['name']) && $graph['name'] != $xAxisValue) {
														$graphData[] = array(
															'name' => $xAxisValue,
															'value' => 0
														);
													}
												}
											}
										}
									}
									
									//For second series
									/*if (!empty($legendValues)) {
										foreach ($legendValues as $legendValue) {
											if (!empty($graphDataSeries2)) {
												foreach ($graphDataSeries2 as $graph) {
													if (!isset($graph['name']) && $graph['name'] != $legendValue) {
														$graphDataSeries2[] = array(
															'name' => $legendValue,
															'value' => 0
														);
													}
												}
											}
										}
									}*/
								}
								
								//Prepare X-Axis pointers and legends values string for Graph JSON
								sort($xAxisValues);
								$xAxisValuesString = implode('", "', $xAxisValues);
								$legendValuesString = implode('", "', $legendValues);
								
								//Set up Graph Series to place in Graph JSON
								if (!empty($legendValues)) {
									foreach ($legendValues as $legendValue) {
										if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column') {
											ksort($graphData[$legendValue]);
											$legendData[] = array(
												'name' => $legendValue,
												'data' => array_values($graphData[$legendValue]),
												'type' => ($componentSettings['graph_type'] == 'column') ? 'bar' : $componentSettings['graph_type'],
												'showBackground' => true,
												'backgroundStyle' => array('color' => 'rgba(180, 180, 180, 0.2)'),
												//'itemStyle' => array('normal' => array('color' => $componentSettings['color']))
											);
										} else if ($componentSettings['graph_type'] == 'pictorialBar') {
											ksort($graphData[$legendValue]);
											
											$graphValue = array_values($graphData[$legendValue]);
											$graphValueData = array();
											foreach ($graphValue as $graphValue) {
												if ($legendValue == 'Male') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m421.18 384.96-81.728-20.437-6.955-27.819c21.867-21.653 36.843-51.392 41.28-81.899 12.117-3.413 21.504-13.803 23.125-26.837l5.333-42.667c1.131-9.003-1.643-18.112-7.616-24.939-3.499-4.011-7.915-7.04-12.8-8.896l1.963-40.171 7.979-8c12.011-12.779 21.973-34.688 1.152-66.475-16-24.425-43.178-36.82-80.81-36.82-14.848 0-49.024 0-80.853 21.376-90.881 1.899-103.25 44.117-103.25 85.291 0 9.579 2.325 31.147 3.861 44.16-5.483 1.728-10.453 4.928-14.336 9.344-6.08 6.891-8.896 16.043-7.765 25.152l5.333 42.667c1.749 13.909 12.309 24.853 25.664 27.456 4.416 29.333 18.624 58.112 39.232 79.403l-7.424 29.717-81.728 20.437c-53.504 13.333-90.837 61.162-90.837 116.33 0 5.888 4.779 10.667 10.667 10.667h490.67c5.888 0 10.667-4.821 10.667-10.709-1e-3 -55.126-37.334-102.96-90.817-116.33z'
													);
												} else if ($legendValue == 'Female') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m421.18 384.96-81.728-20.437-4.715-18.88c56.384-9.493 85.397-26.389 86.677-27.136 3.029-1.771 4.907-4.992 5.163-8.491 0.235-3.499-1.323-6.933-4.075-9.131-0.383-0.298-38.506-31.786-38.506-140.88 0-92.011-21.525-138.67-64-138.67h-6.293c-15.318-14.805-26.816-21.333-57.707-21.333-40.085 0-128 40.299-128 160 0 109.1-38.123 140.59-38.4 140.8-2.837 2.133-4.437 5.525-4.267 9.067 0.192 3.563 2.112 6.763 5.163 8.597 1.28 0.768 30.016 17.749 86.741 27.221l-4.715 18.837-81.727 20.438c-53.462 13.376-90.795 61.205-90.795 116.37 0 5.888 4.779 10.667 10.667 10.667h490.67c5.888 0 10.667-4.821 10.667-10.709-1e-3 -55.126-37.334-102.96-90.817-116.33z'
													);
												} else if ($legendValue == 'Transgender') {
													$graphValueData[] = array(
														'value' => $graphValue,
														'symbol' => 'path://m489.675 8.318-100.514-8.318-2.475 29.898 55.594 4.6-93.497 93.496c-26.165-21.328-58.594-32.926-92.809-32.926s-66.645 11.598-92.81 32.926l-28.137-28.137 26.479-26.479-21.213-21.213-26.479 26.479-44.567-44.567 50.5-4.179-2.474-29.898-95.42 7.896-7.896 95.42 29.897 2.474 4.179-50.5 44.568 44.568-26.479 26.479 21.213 21.213 26.479-26.479 28.108 28.108c-21.482 26.216-33.164 58.763-33.164 93.106 0 39.323 15.313 76.292 43.119 104.098 24.239 24.239 55.442 38.981 89.098 42.365v52.724h-41.18v30h41.18v40.477h30v-40.477h41.18v-30h-41.18v-52.724c33.655-3.384 64.858-18.126 89.098-42.365 53.864-53.865 57.178-139.429 9.948-197.198l93.473-93.473 4.6 55.594 29.898-2.474zm-150.816 316.851c-22.14 22.139-51.575 34.332-82.885 34.332s-60.746-12.193-82.885-34.332c-45.703-45.703-45.703-120.066 0-165.769 22.139-22.139 51.575-34.332 82.885-34.332 31.309 0 60.745 12.193 82.885 34.332 45.701 45.703 45.701 120.067 0 165.769z'
													);
												}
											}
											
											$legendData[] = array(
												'name' => $legendValue,
												'type' => $componentSettings['graph_type'],
												'barGap' => '20%',
												'label' => array(
													'normal' => array(
														'show' => false, 
														'position' => 'right', 
														'offset' => array(30, 0), 
														'textStyle' => array(
															'fontSize' => 12
														)
													)
												),
												'symbolRepeat' => true,
												'symbolSize' => array('100%', '100%'),
												'barCategoryGap' => '10%',
												'data' => $graphValueData
											);
										} else if ($componentSettings['graph_type'] == 'pie') {
											$legendData[] = array(
												'name' => $legendValue,
												'type' => $componentSettings['graph_type'],
												'radius' => '70%',
												'center' => array('50%', '57.5%'),
												'itemStyle' => array(
													'label' => array('formatter' => '{b}: ' + '{c} ' + '({d}%)'), 
													'labelLine' => array('show' => 'true'),
												),
												'data' => array($graphData)
											);
											
											//For donut chart
											/*(if (!empty($bifurcationColumn)) {
												$legendDataSeries2[] = array(
													'name' => $legendValue,
													'type' => $componentSettings['graph_type'],
													'radius' => '70%',
													'center' => array('50%', '57.5%'),
													'itemStyle' => array(
														'label' => array('position' => 'inner', 'formatter' => '{b}: ' + '{c} ' + '({d}%)'), 
														'labelLine' => array('show' => 'true'),
													),
													'data' => $graphDataSeries2
												);
											}*/
										}
									}
								}
							}
                                                        
                                                        //BOC Added by Arihant Jain on 16-August-2021 to show the total data with $bifurcationColumn
                                                        //This is being added here on request of Ganesh Sir as discussed with Ranjan and mentioned in point 9 on MoM sub: MoM: OOSC Application Dashboard and Reports Demo: 30-July-2021
                                                        if(isset($bifurcationColumn) && !empty($bifurcationColumn)){
                                                            $totalGraphData = array();
                                                            if(isset($legendValues) && !empty($legendValues)){
                                                                foreach($legendValues as $legendValue){
                                                                    if(isset($xAxisValues) && !empty($xAxisValues)){
                                                                        foreach($xAxisValues as $xAxisValue){
                                                                            if(isset($graphData[$legendValue][$xAxisValue])){
                                                                                if(array_key_exists($xAxisValue, $totalGraphData)){
                                                                                    $totalGraphData[$xAxisValue] = $totalGraphData[$xAxisValue] + $graphData[$legendValue][$xAxisValue];
                                                                                }else{
                                                                                    $totalGraphData[$xAxisValue] = $graphData[$legendValue][$xAxisValue];
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                            
                                                            if(!empty($totalGraphData)){
                                                                $legendValues[] = 'Total';
                                                                sort($xAxisValues);
								$xAxisValuesString = implode('", "', $xAxisValues);
								$legendValuesString = implode('", "', $legendValues);
                                                                $graphData['Total'] = $totalGraphData;
                                                                
                                                                $totalLegendData = array();
                                                                if ($componentSettings['graph_type'] == 'bar' || $componentSettings['graph_type'] == 'line' || $componentSettings['graph_type'] == 'column') {
                                                                        ksort($totalGraphData);
                                                                        $totalLegendData = array(
                                                                                'name' => 'Total',
                                                                                'data' => array_values($totalGraphData),
                                                                                'type' => ($componentSettings['graph_type'] == 'column') ? 'bar' : $componentSettings['graph_type'],
                                                                                'showBackground' => true,
                                                                                'backgroundStyle' => array('color' => 'rgba(180, 180, 180, 0.2)'),
                                                                                //'itemStyle' => array('normal' => array('color' => $componentSettings['color']))
                                                                        );
                                                                } else if ($componentSettings['graph_type'] == 'pictorialBar') {
                                                                        ksort($totalGraphData);

                                                                        $graphValue = array_values($totalGraphData);
                                                                        $graphValueData = array();
                                                                        foreach ($graphValue as $graphValue) {
                                                                                $graphValueData[] = array(
                                                                                        'value' => $graphValue,
                                                                                        'symbol' => 'total'
                                                                                );
                                                                        }
                                                                        
                                                                        $totalLegendData = array(
                                                                                'name' => 'Total',
                                                                                'type' => $componentSettings['graph_type'],
                                                                                'barGap' => '20%',
                                                                                'label' => array(
                                                                                        'normal' => array(
                                                                                                'show' => false, 
                                                                                                'position' => 'right', 
                                                                                                'offset' => array(30, 0), 
                                                                                                'textStyle' => array(
                                                                                                        'fontSize' => 12
                                                                                                )
                                                                                        )
                                                                                ),
                                                                                'symbolRepeat' => true,
                                                                                'symbolSize' => array('100%', '100%'),
                                                                                'barCategoryGap' => '10%',
                                                                                'data' => $graphValueData
                                                                        );
                                                                } else if ($componentSettings['graph_type'] == 'pie') {
                                                                        $totalLegendData = array(
                                                                                'name' => 'Total',
                                                                                'type' => $componentSettings['graph_type'],
                                                                                'radius' => '70%',
                                                                                'center' => array('50%', '57.5%'),
                                                                                'itemStyle' => array(
                                                                                        'label' => array('formatter' => '{b}: ' + '{c} ' + '({d}%)'), 
                                                                                        'labelLine' => array('show' => 'true'),
                                                                                ),
                                                                                'data' => array($totalGraphData)
                                                                        );
                                                                }
                                                                $legendData[] = $totalLegendData;
                                                            }
                                                        }
                                                        
                                                        //EOC Added by Arihant Jain on 16-August-2021 to show the total data with $bifurcationColumn
                                                        
                                                        //echo "xAxisValues<pre>";print_r($xAxisValues);echo "</pre>";
							//echo "legendValues<pre>";print_r($legendValues);echo "</pre>";
							//echo "graphData<pre>";print_r($graphData);echo "</pre>";
							//echo "legendData<pre>";print_r($legendData);echo "</pre>";
							//die;
                                                        
							//Prepare JSON for Graph with settings
							if ($componentSettings['graph_type'] == 'column' || $componentSettings['graph_type'] == 'line') {
                                                            //added new parameters minInterval: 1, scale: false to neglect the decimals in axis and starting the scale from 0 respectively. By Saurav Choudhary on 29-Dec-2021. Ticket #126535 and #126537
								$componentHTML = "tooltip: {trigger: 'axis',axisPointer: { type: 'shadow' }},grid: {x: 50,x2: 40,y: 35,y2: 125}, legend: {data: ["."\"".$legendValuesString."\""."]},xAxis: [{type: 'category',axisLabel: {rotate: 45, width: 150, overflow: 'truncate'},data: ["."\"".$xAxisValuesString."\""."],axisTick: {alignWithLabel: true}}],yAxis: [{minInterval: 1, type: 'value', scale: false}],series: ".json_encode($legendData).", toolbox: {show: true,orient: 'vertical',x:'right',y: 'center',itemGap: 15,showTitle: false,feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataZoom: {show: true,title: {dataZoom: 'Data zoom',dataZoomReset: 'Reset zoom'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {line: 'Switch to line chart',bar: 'Switch to bar chart',},type: ['line', 'bar']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}}";
							} else if ($componentSettings['graph_type'] == 'bar') {
                                                            //added new parameters minInterval: 1, scale: false to neglect the decimals in axis and starting the scale from 0 respectively. By Saurav Choudhary on 29-Dec-2021. Ticket #126535 and #126537
								$componentHTML = "tooltip: {trigger: 'axis',axisPointer: { type: 'shadow' }},grid: {x: 195,x2: 90,y: 35,y2: 55}, legend: {data: ["."\"".$legendValuesString."\""."]},yAxis: [{type: 'category',axisLabel: {rotate: 0, width: 190, overflow: 'truncate'},data: ["."\"".$xAxisValuesString."\""."],axisTick: {alignWithLabel: true}}],xAxis: [{minInterval: 1, type: 'value', scale: false}],series: ".json_encode($legendData).", toolbox: {show: true,orient: 'vertical',x:'right',y: 'center',itemGap: 15,showTitle: false,feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataZoom: {show: true,title: {dataZoom: 'Data zoom',dataZoomReset: 'Reset zoom'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {line: 'Switch to line chart',bar: 'Switch to bar chart',},type: ['line', 'bar']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}}";
							} else if ($componentSettings['graph_type'] == 'pictorialBar') {
                                                            //added new parameters minInterval: 1 to neglect the decimals in axis . By Saurav Choudhary on 29-Dec-2021. Ticket #126537
								$componentHTML = "title: {text: ''},legend: {data: ["."\"".$legendValuesString."\""."]},tooltip: {trigger: 'axis',axisPointer: {type: 'shadow'}},	grid: {x: 195,x2: 90,y: 35,y2: 55},yAxis: {minInterval: 1, data: ["."\"".$xAxisValuesString."\""."],inverse: true,axisLine: {show: false},axisTick: {show: false},axisLabel: {rotate: 0, width: 190, overflow: 'truncate'},axisPointer: {label: {show: true,margin: 0}}},xAxis: {splitLine: {show: false},axisLabel: {show: false},axisTick: {show: false},axisLine: {show: false}},series:".json_encode($legendData);
							} else if ($componentSettings['graph_type'] == 'pie') {
								$componentHTML = "tooltip: {trigger: 'item',formatter: '{a} <br/>{b}: {c} <br/>({d}%)'},legend: {orient: 'horizontal',x: 'left',data: ["."\"".$xAxisValuesString."\""."]},toolbox: {show: true,orient: 'vertical',feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {pie: 'Switch to pies',funnel: 'Switch to funnel',},type: ['pie', 'funnel'],option: {funnel: {x: '25%',y: '20%',width: '50%',height: '70%',funnelAlign: 'left',max: 1548}}},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}},calculable: true,series: ".json_encode($legendData);
								//$componentHTML = "tooltip: {trigger: 'item',formatter: '{a} <br/>{b}: {c} ({d}%)'},legend: {orient: 'vertical',x: 'left',data: ['".$xAxisValuesString."']},toolbox: {show: true,orient: 'vertical',feature: {mark: {show: true,title: {mark: 'Markline switch',markUndo: 'Undo markline',markClear: 'Clear markline'}},dataView: {show: true,readOnly: false,title: 'View data',lang: ['View chart data', 'Close', 'Update']},magicType: {show: true,title: {pie: 'Switch to pies',funnel: 'Switch to funnel',},type: ['pie', 'funnel']},restore: {show: true,title: 'Restore'},saveAsImage: {show: true,title: 'Same as image',lang: ['Save']}}},calculable: false,series: [".json_encode($legendData). json_encode($legendDataSeries2).",{name: 'Main Occupation',type: 'pie',radius: ['60%', '85%'],x: '55%',y: '7.5%',width: '35%',height: '85%',funnelAlign: 'left',max: 1048,data: [{value: 535, name: 'Cultivator'},{value: 310, name: 'Animal Husbandry/Fishery'},{value: 234, name: 'Agriculture Wage Labour'},{value: 135, name: 'Non-Agriculture Wage Labour'},{value: 948, name: 'Self-Employed'},{value: 251, name: 'Regular Wage/Salary'}]}]";
							}
							return $componentHTML;
						}
						
						//EOC Dashboard Code to plot graphs of components - added by Harsh Agarwal on 06-Apr-2021
						
						break;
					case 2: //For Statistics
					
						break;
				}
			}
		}
	}
	
	/**
	 * Function showComponentPreview() to show the component preview
	 * Added by Harsh Agarwal on 15-Apr-2021
	 */
	public function showComponentPreview() {
		
		if ($this->request->data) {
			$component_type = isset($this->request->data['type']) ? $this->request->data['type'] : '';
			$component_group = isset($this->request->data['group']) ? $this->request->data['group'] : '';; 
			$chart_type = isset($this->request->data['chart_type']) ?  $this->request->data['chart_type']: '';
			$xaxis = isset($this->request->data['xaxis']) ?  $this->request->data['xaxis']: '';
			$yaxis = isset($this->request->data['yaxis']) ?  $this->request->data['yaxis']: '';
			$operation_type = isset($this->request->data['operation_type']) ?  $this->request->data['operation_type']: '';
			$color = isset($this->request->data['color']) ?  $this->request->data['color']: '';
			
			if ($component_type == '1') { //For Chart Type
				if (!empty($chart_type) && !empty($xaxis)) {
					$componentDetails = array(
						'type' => $component_type,
						'settings' => json_encode(
							array(
								'graph_type' => $chart_type,
								'x_axis_column' => $xaxis,
								'y_axis_column' => !empty($yaxis) ? $yaxis : '',
								'operation_type' => !empty($operation_type) ? $operation_type : 'count',
								'color' => !empty($color) ? $color : Configure::read('PAGE_COMPONENT_DEFAULT_COLOR')
							)
						)
					);
					
					Switch($component_group) {
						case '1':
							//Call household component function to generate respective chart/stats
							echo $this->householdComponent($componentDetails);
							die;
							
							break;
						case '2':
							//Call children component function to generate respective chart/stats
							echo $this->childrenComponent($componentDetails);
							die;
							break;
					}
				}
			}
		}
		echo 'No Preview';
		die;		
	}
	
	/**
	 * Function fullPreview() to show the component preview in full screen
	 * Added by Harsh Agarwal on 19-Apr-2021
	 */
	public function fullPreview($id = '') {
		
		$breadcrumbs = array(
			array("title" => "Home", "url" => Router::url(array("controller" => "dashboards", "action" => "dashboard"))),
			array("title" => "Dashboard", "url" => Router::url(array("controller" => "dashboards", "action" => "mainDashboard", $id))),
		);
		$this->set('breadcrumbs', $breadcrumbs);
		$this->set('pagetitle', 'Preview');
		
		$noAccess = false;
		//Get Component ID and check if ID is set
		if (isset($id) && !empty($id)) {
			
			$district = !empty($this->params['named']['district']) ? $this->params['named']['district'] : 0;
			$block = !empty($this->params['named']['block']) ? $this->params['named']['block'] : 0;
			$economic = !empty($this->params['named']['economic']) ? $this->params['named']['economic'] : 0;
			$survey_year = !empty($this->params['named']['survey_year']) ? $this->params['named']['survey_year'] : 0;
			$age_group = !empty($this->params['named']['age_group']) ? $this->params['named']['age_group'] : 0;
                        $date_range = !empty($this->params['named']['date_range']) ? $this->params['named']['date_range'] : 0;
                        
			$filters = array(
				'district' => $district,
				'block' => $block,
				'economic' => $economic,
				'survey_year' => $survey_year,
				'age_group' => $age_group,
                                'date_range' => $date_range,
			);
			
			//Get Component details based on the ID
			$component = $this->PageComponent->getComponentById($id);
			$componentDetails = array(
				'key' => $component['PageComponent']['pc_id'],
				'name' => $component['PageComponent']['pc_component_title'],
				'type' => $component['PageComponent']['pc_type'],
				'group' => $component['PageComponent']['pc_component_for'],
				'settings' => $component['PageComponent']['pc_settings']
			);
			$this->set('componentDetails', $componentDetails);
			
			if (!empty($componentDetails['type'])) {
				Switch($componentDetails['type']) {
					case 1: //For charts type component
						if (isset($componentDetails['group']) && $componentDetails['group'] == '1') { //For Household components
							$componentHTML = $this->householdComponent($componentDetails, $filters);
						} else if (isset($componentDetails['group']) && $componentDetails['group'] == '2') { //For Children components
							$componentHTML = $this->childrenComponent($componentDetails, $filters);
						}
						break;
					case 2: //For Stats type component
						$noAccess = true;
						break;
				}
			}
			
			if ($noAccess) {
				// No access permission
				parent::showNoAccess();
			} else {
				$this->set('componentHTML', $componentHTML);
			}
		} else {
            // No access permission
            parent::showNoAccess();
        }
	}
	
}

?>
