<?php
class SurveyController extends AppController {

    // Models uses

    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscHouseholdTempDetail', 'OoscDropdownContent', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert', 'OoscTrainingCenterMonitoringDetail', 'OoscConfigureData', 'OoscAssembly');
    
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('householdList', 'childrenList');
    }
    
        /**
	 * Purpose - Function to add Children Information
	 * Author - Harsh Agarwal
	 * Date - 12-Oct-2020
	 */
	public function addChildrenInformation() {
            // Access permission
            $access_permission = false;
            $buttons = array(
                array('type' => 'list', 'title' => 'List All Households', 'url' => Router::url(array("controller" => 'survey', 'action' => 'householdList'))),
                array('type' => 'list', 'title' => 'Children Details', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList'))),
            );
            $this->set('buttons', $buttons);
            $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
            //BOC: Checking if this page is open after the add household page or opened in the edit mode.
            if(isset($this->params->pass[0]) && isset($this->params->pass[1])) {
                //Fetching household details first so that we can check the data are verified or not.
                $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails($this->Auth->user('ou_id'), '', $this->params->pass[1]);
                $this->set("survey_details", $survey_details);
                
                if($this->params->pass[0] == 'add') {
                    // Set pagetitle in variable
                    $this->set('pagetitle', "Add Children Information");
                    // Breadcumbs
                    $breadcrumbs = array(
                        array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                        array("title" => "Children Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
                        array("title" => "Add Children Information", "url" => Router::url(array("controller" => "survey", "action" => "addChildrenInformation", $this->params->pass[0], $this->params->pass[1]))),
                    );
                    // Set breadcumbs in variable
                    $this->set('breadcrumbs', $breadcrumbs);
                    if (parent::checkPermission('add_children_information')) {
                        $access_permission = true;
                        $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
                    }
                }
                else if($this->params->pass[0] == 'edit') {
                    // Set pagetitle in variable
                    $this->set('pagetitle', "Edit Children Information");
                    // Breadcumbs
                    $breadcrumbs = array(
                        array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                        array("title" => "Children Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
                        array("title" => "Edit Children Information", "url" => Router::url(array("controller" => "survey", "action" => "addChildrenInformation", $this->params->pass[0], $this->params->pass[1]))),
                    );
                    // Set breadcumbs in variable
                    $this->set('breadcrumbs', $breadcrumbs);
                    //need to add condition if data is approved or not
                    
                    //Need to check if data is approved or not then we can decide the permission. By Akash On 28-Nov-2020
                    $approved_status = false;
                    //status: 2 for approved.
                    if($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') {
                        $approved_status = true;
                    }
                    if (parent::checkPermission('edit_after_approval') && $approved_status == true) {
                        $access_permission = true;
                        $new_approval_status = '2';//for approval status: "Approval", this variable used in saving the survey data in database.
                    } else if (parent::checkPermission('edit_children_information') && $approved_status == false) {
                        $access_permission = true;
                        $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
                    }
                } else if($this->params->pass[0] == 'show') {
                    // Set pagetitle in variable
                    $this->set('pagetitle', "Show Children Information");
                    // Breadcumbs
                    $breadcrumbs = array(
                        array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                        array("title" => "Children Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
                        array("title" => "Show Children Information", "url" => Router::url(array("controller" => "survey", "action" => "addChildrenInformation", $this->params->pass[0], $this->params->pass[1]))),
                    );
                    // Set breadcumbs in variable
                    $this->set('breadcrumbs', $breadcrumbs);
                    if (parent::checkPermission('show_children_information')) {
                        $access_permission = true;
                        $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
                        $is_show_children_page = true;
                        $this->set('is_show_children_page', $is_show_children_page);
                    }
                    
                    //BOC: Added by Arihant Jain on 06-Jan-2021 to show only one child if requested from enrolment page and monitoring page
                    if(isset($this->params->pass[2]) && $this->params->pass[2] != '' && $this->params->pass[2] > 0){
                        $this->set('show_only_for_this_child', $this->params->pass[2]);
                    }
                    //EOC: Added by Arihant Jain on 06-Jan-2021 to show only one child if requested from enrolment page and monitoring page
                }
            }
            $this->set('new_approval_status', $new_approval_status);
            //EOC: Checking if this page is open after the add household page or opened in the edit mode.
            // Check permission to add/edit child
            if ($access_permission) {
                $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($this->Auth->user('ou_id'), $this->params->pass[1]);

                //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                if(isset($children_details) && !empty($children_details)){
                    foreach($children_details as $childrenKey => $children_data){                        
                        $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                    }
                }
                //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                
                //BOC: Made changes to check whether user have permission to open the add/edit children for the survey id. By Akash Roshan On 18-November-2020 PM ID: 119820
                
                $user_id = $this->Auth->user('ou_id');
                $user_type_id = $this->Auth->user('ou_user_type_id');

                //Fetching user area details by user id, so that we can show the listing according to the area of user.
                $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
                $user_mapped_village_array = array();//To get all the villages mapped to school of surveyor user.
                //Fetching all mapped villages for the surveyor so that it can use in the village filters.
                $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                if(count($all_mapped_villages) > 0) {
                    foreach ($all_mapped_villages as $all_mapped_village) {
                        $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                    }
                }
                
                
                //To check user has edit access or not.
                $isAccessInEdit = false;
                
                if(in_array($user_type_id, array('7', '8')) && in_array($survey_details['OoscHouseholdTempDetail']['ohd_village_id'], $user_mapped_village_array) && $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) {
                    //BOC: Allowing the survey data in the edit mode if survey has beed same surveyor which is logged in.
                    if($user_type_id == '8') {
                        if($survey_details['OoscHouseholdTempDetail']['ohd_user_id'] == $user_id) {
                            $isAccessInEdit =  true;
                        }
                    }
                    //EOC: Allowing the survey data in the edit mode if survey has beed same surveyor which is logged in.
                    else {
                        $isAccessInEdit =  true;
                    }
                } else if (in_array($user_type_id, array('5', '6')) && $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) {
                    $isAccessInEdit =  true;
                } else if ($user_type_id == '4' && $userAreaDetails[0]['OoscUserArea']['oua_block_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_block_id']) {
                    $isAccessInEdit =  true;
                } else if ($user_type_id == '3' && $userAreaDetails[0]['OoscUserArea']['oua_district_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_district_id']) {
                    $isAccessInEdit =  true;
                } else if(in_array($user_type_id, array('1', '2'))) {
                    $isAccessInEdit =  true;
                }
                //EOC: Made changes to check whether user have permission to open the add/edit children for the survey id. By Akash Roshan On 18-November-2020 PM ID: 119820
                
                if(count($survey_details) > 0 && $isAccessInEdit) {
                    //BOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
                    //Fetch the dise code and school name by the user id.
                    $school_details = $this->OoscUser->getSchoolDetailsBySurveyorId($survey_details['OoscHouseholdTempDetail']['ohd_user_id']);
                    $school_name = $school_code = '';
                    if(count($school_details) > 0) {
                        $school_code = $school_details[0]['OoscDiseCode']['odc_dise_code'];
                    }
                    $this->set('school_code', $school_code);
                    //EOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
                    
                    //Fetching total children in a household
                    //Code uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Nov-2020
                    $total_childrens = $survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'];
                    //Code commented by Arihant Jain as not needed in OOSC Gujarat - on 22-Dec-2020
                    //$total_childrens = $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'];
                    $this->set("total_childrens", $total_childrens);
                    $this->set("children_details", $children_details);
                    //EOC - Total OOSC Count changes added by Harsh Agarwal on 23-Nov-2020
                    $language_id = 1; //Set for the english language.
                    //Children Marital Status Values
                    $cc_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'marital_status');
                    $this->set("cc_marital_status", $cc_marital_status);
                    //Children Engaged To Work Values
                    $cc_engaged_work = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'is_child_engaged_in_work');
                    $this->set("cc_engaged_work", $cc_engaged_work);
                    //Children Education Status Values
                    $cc_education_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'education_status');
                    $this->set("cc_education_status", $cc_education_status);
                    //Children Educational Institute Values
                    $cc_education_institute = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'type_of_educational_institution');
                    $this->set("cc_education_institute", $cc_education_institute);
                    //Children Reason Values
                    $cc_reason = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
                    $this->set("cc_reason", $cc_reason);
                    //Aadhar Status
                    $cc_aadhar_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'aadhar_status');
                    $this->set("cc_aadhar_status", $cc_aadhar_status);
                    //Aadhar Verification Source
                    $cc_dob_verification_source = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'dob_verification_source');
                    $this->set("cc_dob_verification_source", $cc_dob_verification_source);
                    //Transport Mode
                    $cc_transport_mode = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'transport_mode');
                    $this->set("cc_transport_mode", $cc_transport_mode);
                    //Disability Type
                    $cc_disability_type = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'disability_type');
                    $this->set("cc_disability_type", $cc_disability_type);
                    //Difficulty
                    $cc_difficulty = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'difficulty');
                    $this->set("cc_difficulty", $cc_difficulty);
                    //Class
                    $cc_class = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'class');
                    $this->set("cc_class", $cc_class);
                    //Child Status
                    $cc_child_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'child_status');
                    $this->set("cc_child_status", $cc_child_status);
                    
                    $cc_covid_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'covid_status');
                    $this->set("cc_covid_status", $cc_covid_status);
                    
                    //Enroll Planning
                    $pi_enrol_plan = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'planningInformation', 'enrol_plan');
                    $this->set("pi_enrol_plan", $pi_enrol_plan);
                    
                    //BOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
                    if ($this->Session->check('save_survery_details')) {
                        $this->_flash($this->Session->read('save_survery_details'), "success");
                        $this->Session->delete('save_survery_details');
                    }
                    //EOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
                }
                //Showing error message and redirecting on the household listing if not found access or not found household details.
                else {
                    $this->_flash($this->Message->getMessage("1087", false), "danger");
                    // Redirect to list page
                    $this->redirect("householdList");
                }
            } else {
                // No access permission
                parent::showNoAccess();
            }
        }

        /**
	 * Purpose - Function to add Planning Information
	 * Author - Harsh Agarwal
	 * Date - 19-Oct-2020
	 */
    public function addPlanningInformation() {
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
        );
        $this->set('buttons', $buttons);

        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
            array("title" => "Children  Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
        );
        // Access permission
        $access_permission = false;
        if (parent::checkPermission('add_planning_information')) {
            $access_permission = true;
        }
        if ($access_permission) {
            $language_id = 1; //Set for the english language.
            $children_detail = $this->OoscChildrenTempDetail->getChildrenDetail($this->params->pass[0]); //passing child survey id.
            
            //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
            if(isset($children_detail) && !empty($children_detail)){
                $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']);

            }
            //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
            
            $this->set("children_detail", $children_detail);
            $user_id = $this->Auth->user('ou_id');
            $this->set("user_id", $user_id);
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $this->set("user_type_id", $user_type_id);

            // Set breadcumbs in variable
            $this->set('breadcrumbs', $breadcrumbs);
            // Set pagetitle in variable
            $this->set('pagetitle', "Add Planning Information");
            //Enroll Planning
            $pi_enrol_plan = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'planningInformation', 'enrol_plan');
            $this->set("pi_enrol_plan", $pi_enrol_plan);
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

            if (isset($this->request->data) && !empty($this->request->data) && isset($this->request->data['plan_enrolment_status']) && !empty($this->request->data['plan_enrolment_status'])) {
                //Calling function to update the status.
                $this->OoscChildrenTempDetail->addPlanning($this->params->pass[0], $this->request->data['plan_enrolment_status'], $user_id);
    //                $this->_flash($this->Message->getMessage("1087", false), "success");
                $this->_flash("Planning added successfully.", "success");
                // Redirect to list page
                $this->redirect("childrenList");
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    /**
	 * Purpose - Function to add/update Enrolment Status Information
	 * Author - Harsh Agarwal
	 * Date - 19-Nov-2020
	 */
	public function addEnrolmentInformation() {
            $buttons = array(
                array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
            );
            $this->set('buttons', $buttons);

            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
                array("title" => "Children  Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
            );
            // Set breadcumbs in variable
            $this->set('breadcrumbs', $breadcrumbs);
            // Set pagetitle in variable
            $this->set('pagetitle', "Add/Update Enrolment Information");
            
            // Access permission
            $access_permission = false;
            if (parent::checkPermission('add_enrolment_information')) {
                $access_permission = true;
            }
            if ($access_permission) {
            
                $language_id = 1; //Set for the english language.
                $children_detail = $this->OoscChildrenTempDetail->getChildrenDetail($this->params->pass[0]); //passing child survey id.
                
                //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                if(isset($children_detail) && !empty($children_detail)){
                    $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                        
                }
                //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                
                $this->set("children_detail", $children_detail);
                $user_id = $this->Auth->user('ou_id');
                $this->set("user_id", $user_id);
                $user_type_id = $this->Auth->user('ou_user_type_id');
                $this->set("user_type_id", $user_type_id);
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

                //Enroll Planning
                $ei_where_enrol = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'enrolmentInformation', 'where_enrol');
                $this->set("ei_where_enrol", $ei_where_enrol);
                $ei_enrol_class = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'enrolmentInformation', 'enrol_class');
                $this->set("ei_enrol_class", $ei_enrol_class);
                $ei_no_admission_reason = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'enrolmentInformation', 'no_admission_reason');
                $this->set("ei_no_admission_reason", $ei_no_admission_reason);

                if (isset($this->request->data) && !empty($this->request->data)) {
                    // Get District ID for Selected Block : Get Block Details Here
                    $enrollment_details = array();
                    $enrollment_details = array(
                        'where_enrol' => isset($this->request->data['where_enrol']) && !empty($this->request->data['where_enrol']) ? (int) $this->request->data['where_enrol'] : "",
                        'enrolment_school_code' => isset($this->request->data['enrolment_school_code']) && !empty($this->request->data['enrolment_school_code']) ? (string) $this->request->data['enrolment_school_code'] : "",
                        'enrolment_school_name' => isset($this->request->data['enrolment_school_name']) && !empty($this->request->data['enrolment_school_name']) ? (string) $this->request->data['enrolment_school_name'] : "",
                        'enrolment_class' => isset($this->request->data['enrolment_class']) && !empty($this->request->data['enrolment_class']) ? (int) $this->request->data['enrolment_class'] : "",
                        'admission_date' => isset($this->request->data['admission_date']) && !empty($this->request->data['admission_date']) ? (string) $this->request->data['admission_date'] : "",
                        'no_admission_reason' => isset($this->request->data['no_admission_reason']) && !empty($this->request->data['no_admission_reason']) ? (int) $this->request->data['no_admission_reason'] : "",
                        'enrolment_status' => 1,
                    );
                    //Calling function to update the status.
                    $this->OoscChildrenTempDetail->addEnrolment($this->params->pass[0], $enrollment_details);
        //                $this->_flash($this->Message->getMessage("1087", false), "success");
                    $this->_flash("Enrolment details added successfully.", "success");
                    // Redirect to list page
                    $this->redirect("childrenList");
                }
            } else {
                // No access permission
                parent::showNoAccess();
            }
        }

    /**
     * Purpose - Function to add Monitoring Information
     * Author - Harsh Agarwal
     * Date - 19-Nov-2020
     */
    public function addMonitoringInformation() {

        $buttons = array(
            array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
        );
        $this->set('buttons', $buttons);

        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
            array("title" => "Children  Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Add Monitoring Information");
        
        // Access permission
        $access_permission = false;
        if (parent::checkPermission('add_monitoring_information') && isset($this->params->pass[0])) {
            $access_permission = true;
        }
        if (parent::checkPermission('add_home_based_monitoring_information') && isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[1] == 'HomeBased') {
            $access_permission = true;
        }
        if ($access_permission) {
            $language_id = 1; //Set for the english language.
            $children_detail = $this->OoscChildrenTempDetail->getChildrenDetail($this->params->pass[0]); //passing child survey id.
            
            //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
            if(isset($children_detail) && !empty($children_detail)){
                $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']);

            }
            //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
            
            $this->set("children_detail", $children_detail);
            $user_id = $this->Auth->user('ou_id');
            $this->set("user_id", $user_id);
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $this->set("user_type_id", $user_type_id);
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

            //Enroll Planning
            $mi_followup_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'monitoringInformation', 'followup_status');
            $this->set("mi_followup_status", $mi_followup_status);
            $mi_learning_progress_grade = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'monitoringInformation', 'learning_progress_grade');
            $this->set("mi_learning_progress_grade", $mi_learning_progress_grade);

            if (isset($this->request->data) && !empty($this->request->data)) {
                $monitoring_details = array();
                $monitoring_details['monitoring_details'] = array(
                    'child_received_materials' => isset($this->request->data['received_learning_material']) && !empty($this->request->data['received_learning_material']) ? $this->request->data['received_learning_material'] : "",
                    'learning_progress' => isset($this->request->data['learning_progress']) && !empty($this->request->data['learning_progress']) ? (int)$this->request->data['learning_progress'] : "",
                    'monitoring_user_id' => $user_id,
                    'followup_status' => isset($this->request->data['followup_status']) && !empty($this->request->data['followup_status']) ? (int)$this->request->data['followup_status'] : "",
                    'followup_date' => date("Y-m-d H:i:s"),
                );
                $this->OoscChildrenTempDetail->addMonitoring($this->params->pass[0], $monitoring_details);

    //                $this->_flash($this->Message->getMessage("1087", false), "success");
                $this->_flash("Monitoring details added successfully.", "success");
                // Redirect to list page
                $this->redirect("childrenList");
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
        
    }

    /**
     * Purpose - Function to add/update Final Mainstreaming Information
     * Author - Harsh Agarwal
     * Date - 19-Nov-2020
     */
    public function addFinalMainstreamInformation() {

        $buttons = array(
            array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
        );
        $this->set('buttons', $buttons);

        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
            array("title" => "Children  Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Add/Update Final Mainstreaming Information");
        
        // Access permission
        $access_permission = false;
        if (parent::checkPermission('add_final_mainstreaming_information')) {
            $access_permission = true;
        }
        if ($access_permission) {

            $language_id = 1; //Set for the english language.
            $children_detail = $this->OoscChildrenTempDetail->getChildrenDetail($this->params->pass[0]); //passing child survey id.
            
            //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
            if(isset($children_detail) && !empty($children_detail)){
                $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']);

            }
            //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                
            $this->set("children_detail", $children_detail);
            $user_id = $this->Auth->user('ou_id');
            $this->set("user_id", $user_id);
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $this->set("user_type_id", $user_type_id);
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
            if (isset($this->request->data) && !empty($this->request->data)) {
                $mainstreaming_details = array(
                    'mainstream_udise_code' => isset($this->request->data['enrolment_school_code']) && !empty($this->request->data['enrolment_school_code']) ? $this->request->data['enrolment_school_code'] : "",
                    'mainstream_institute_name' => isset($this->request->data['enrolment_school_name']) && !empty($this->request->data['enrolment_school_name']) ? $this->request->data['enrolment_school_name'] : "",
                );
                $this->OoscChildrenTempDetail->addMainstreaming($this->params->pass[0], $mainstreaming_details);
                $this->_flash("Mainstreaming details added successfully.", "success");
                // Redirect to list page
                $this->redirect("childrenList");
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    /**
     * Purpose - Function to add/update Special Training Center Information
     * Author - Harsh Agarwal
     * Date - 19-Nov-2020
     */
    public function addSpecialTrainingCenterInformation() {

        $buttons = array(
            array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
        );
        $this->set('buttons', $buttons);

        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "specialTrainingCenterList"))),
            array("title" => "Special Training Center Details", "url" => Router::url(array("controller" => "survey", "action" => "specialTrainingCenterList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Add/Update Special Training Center Information");

        // Access permission
        $access_permission = false;
        //special_training_center
        if (parent::checkPermission('add_special_training_center_information')) {
            $access_permission = true;
        }
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');
        if ($access_permission) {
            //edit case
            $final_special_monitoring_detail_array = array();
            if(isset($this->params->pass[0])) {
                //BOC: Saving details in the database
                if(isset($this->request->data) && !empty($this->request->data)) {
                    //Preparing array of children details.
                    $children_sub_array = array();
                    foreach($this->request->data['child_survey_id_selected'] as $key => $child_survey_id)  {
                        $children_sub_array[] = array(
                            'survey_id' => $this->request->data['survey_id'],
                            'child_survey_id' => $child_survey_id,
                            'followup_status' => $this->request->data['followup_status'][$key],
                            'learning_progress' => $this->request->data['learning_progress'][$key],
                        );
                    }
                    
                    //Generating the form_id in the format of web/mob-20021202901-SURVEY_YEAR-Y_m_d_h_i_s
                    $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                    if($survey_year_detail != ''){
                        $s_year = $survey_year_detail;
                    }else{
                        $s_year = Configure::read('SURVEY_YEAR');
                    }
                    $form_id = 'web-' . $this->request->data['school_code'] . '-' . $s_year . '-' . date("Y_m_d_H_i_s");
                    
                    //Preparing array to save the data by the postMonitoringDetails API.
                    $postMonitoringDetailsArray = array(
                        'form_id' => $form_id,
                        'center_start_date' => $this->request->data['start_date_center'],
                        'teacher_support' => $this->request->data['center_support'],
                        'training_status' => $this->request->data['teacher_training_status'],
                        'training_duration' => $this->request->data['training_duration'],
                        'additional_support_required' => $this->request->data['additional_support'],
                        'teaching_modules_availability' => $this->request->data['teaching_modules_availability'],
                        'monitoring_date' => date("Y-m-d H:i:s"),
                        'children' => $children_sub_array,
                    );
                    
                    $request = array(
                        'user_id' => $user_id,
                        'school_code' => $this->request->data['school_code'],
                        'language_code' => 'en',
                        'form_data' => json_encode($postMonitoringDetailsArray),
                    );
                    
                    //Send request to postChildrenSurvey API to save household and children details
                    $ch = curl_init();
                    $data = http_build_query($request);
                    curl_setopt($ch, CURLOPT_URL, FULL_BASE_URL . Configure::read('ROOT_DIR') . 'api/postMonitoringDetails');
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("app_version: 1.0"));//Sending the App version from header.
                    $response = curl_exec ($ch);
                    curl_close ($ch);

                    $response_array = json_decode($response,true);
                    //Showing success or error message.
                    if($response_array['response']['status'] == 'success') {
                        $this->_flash($response_array['response']['message'], "success");
                        $this->redirect("specialTrainingCenterList");//redirecting it on the listing page.
                    } else {
                        $this->_flash($response_array['response']['message'], "danger");
                    }
                    $presistant_children_sub_array = array();
                    foreach($this->request->data['child_survey_id'] as $key => $child_survey_id)  {
                        $presistant_children_sub_array[] = array(
                            'child_survey_id_selected' => isset($this->request->data['child_survey_id_selected'][$key]) ? $this->request->data['child_survey_id_selected'][$key] : '',
                            'child_survey_id' => $child_survey_id,
                            'survey_id' => $this->request->data['survey_id'][$key],
                            'child_name' => $this->request->data['child_name'][$key],
                            'child_sno' => $this->request->data['child_sno'][$key],
                            'last_followup_status' => $this->request->data['followup_status'][$key],
                            'learning_progress' => $this->request->data['learning_progress'][$key],
                        );
                    }
                    $final_special_monitoring_detail_array['special_training_center_monitoring_id'] = $this->request->data['special_training_center_monitoring_id'];
                    $final_special_monitoring_detail_array['form_id'] = $this->request->data['form_id'];
                    $final_special_monitoring_detail_array['school_name'] = $this->request->data['school_name'];
                    $final_special_monitoring_detail_array['school_code'] = $this->request->data['school_code'];
                    $final_special_monitoring_detail_array['center_start_date'] = $this->request->data['start_date_center'];
                    $final_special_monitoring_detail_array['teacher_support'] = $this->request->data['center_support'];
                    $final_special_monitoring_detail_array['training_status'] = $this->request->data['teacher_training_status'];
                    $final_special_monitoring_detail_array['training_duration'] = $this->request->data['training_duration'];
                    $final_special_monitoring_detail_array['additional_support_required'] = $this->request->data['additional_support'];
                    $final_special_monitoring_detail_array['teaching_modules_availability'] = $this->request->data['teaching_modules_availability'];
                    $final_special_monitoring_detail_array['children'] = $presistant_children_sub_array;
                }
                //EOC: Saving details in the database
                else {
                    //Fetching the latest primary key of oosc_training_center_monitoring_details table for the passed dise-code.
                    $latest_training_id_details = $this->OoscTrainingCenterMonitoringDetail->getLatestTrainingDetailByDiseCode($this->params->pass[0]);
                    //Fetching the latest monitoring details of training center.
                    if(count($latest_training_id_details) > 0) {
                        $extra_condition = array('OoscTrainingCenterMonitoringDetail.otcmd_id' => $latest_training_id_details['OoscTrainingCenterMonitoringDetail']['otcmd_id']);
                        //Now fetching the monitoring details
                        $training_center_results = $this->OoscTrainingCenterMonitoringDetail->getSpecialTrainingDetails(array($this->params->pass[0]), $extra_condition);
                    }
                    //fetching the details if the monitoring was not dnone till yet.
                    else {
                        $training_center_results = $this->OoscTrainingCenterMonitoringDetail->getSpecialTrainingDetails(array($this->params->pass[0]));
                    }
                    //now fetching all the monitoring details of special schools.
                    if(count($training_center_results) > 0) {
                        //fetching last time monitoring details.
                        $last_special_training_monitoring_id = $training_center_results[0]['OoscTrainingCenterMonitoringDetail']['otcmd_id'];
                        foreach($training_center_results as $key => $training_center_result) {
                            if($last_special_training_monitoring_id == $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id']) {
                                $final_special_monitoring_detail_array['special_training_center_monitoring_id'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id'];
                                $final_special_monitoring_detail_array['form_id'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_form_id'];
                                $final_special_monitoring_detail_array['school_name'] = $training_center_result['OoscDiseCode']['odc_school_name'];
                                $final_special_monitoring_detail_array['school_code'] = $training_center_result['OoscDiseCode']['odc_dise_code'];
                                $final_special_monitoring_detail_array['center_start_date'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_center_start_date'];
                                $final_special_monitoring_detail_array['teacher_support'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teacher_support'];
                                $final_special_monitoring_detail_array['training_status'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_status'];
                                $final_special_monitoring_detail_array['training_duration'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_duration'];
                                $final_special_monitoring_detail_array['additional_support_required'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_support_required'];
                                $final_special_monitoring_detail_array['teaching_modules_availability'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teaching_modules_availability'];
                                $final_special_monitoring_detail_array['monitoring_date'] = $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_monitoring_date'];
                                if(isset($training_center_result['OoscChildrenTempDetail']['ocd_id']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_id'])) {
                                    $final_special_monitoring_detail_array['children'][] = array(
                                        'child_survey_id' => $training_center_result['OoscChildrenTempDetail']['ocd_id'],
                                        'survey_id' => $training_center_result['OoscChildrenTempDetail']['ocd_household_id'],
                                        'child_name' => $training_center_result['OoscChildrenTempDetail']['ocd_child_name'],
                                        'child_sno' => $training_center_result['OoscChildrenTempDetail']['ocd_sno'],
                                        'last_followup_date' => $training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date'],
                                        'last_followup_status' => $training_center_result['OoscChildrenTempDetail']['ocd_last_followup_status'],
                                        'learning_progress' => $training_center_result['OoscChildrenTempDetail']['ocd_learning_progress'],
                                    );
                                } else {
                                    $this->set('norecord', $this->Message->getMessage("1136", false));
                                }
                            }
                        }
                    }
                }
            }
            $this->set('final_special_monitoring_detail_array', $final_special_monitoring_detail_array);
            $language_id = 1;
            
            
            //Support of Teacher/Resource Person
            $si_center_support = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'specialTrainingCenterInformation', 'center_support');
            $this->set("si_center_support", $si_center_support);
            
            //Duration of Training
            $si_training_duration = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'specialTrainingCenterInformation', 'training_duration');
            $this->set("si_training_duration", $si_training_duration);
            
            //Follow Up Status
            $si_followup_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'specialTrainingCenterInformation', 'followup_status');
            $this->set("si_followup_status", $si_followup_status);
            
            //Learning Progress (Grade)
            $si_learning_progress_grade = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'specialTrainingCenterInformation', 'learning_progress_grade');
            $this->set("si_learning_progress_grade", $si_learning_progress_grade);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    /**
     * Function to list Household Information
     */
    public function householdList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'survey', 'action' => 'addHousehold')))//Made changes to use the new function.
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
            array("title" => "Household Details", "url" => Router::url(array("controller" => "survey", "action" => "householdList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Household Details");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'survey') && isset($this->params['action']) && ($this->params['action'] == 'householdList')) {
            // Check permission to view household list
            if (parent::checkPermission('list_household')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'survey');
            $this->set('params', 'households');
            
            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);
            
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
            $household_search_details = array();
            $household_search_details['OoscHouseholdTempDetail'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                //BOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                'cluster' => '',
                'panchayat' => '',
                'village' => '',
                'habitation' => '',
                //EOC: Initializing the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                'approval_status' => '',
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
                $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
            }
            //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
            else if($user_type_id == 5 || $user_type_id == 6) {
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
            $this->set('user_mapped_village_array', $user_mapped_village_array);
            $this->set('userAreaDetails', $userAreaDetails);
            
            
            //BOC: Setting filter according to the user's area.
            if (!$this->Session->check('household_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                        $this->request->data['panchayat'] = $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';            
                        $this->request->data['approval_status'] = '';
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = '';
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['cluster'] = '';
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                }
            }
            
            //EOC: Setting filter according to the user's area.
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $household_search_details['OoscHouseholdTempDetail'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        //BOC: Added the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'habitation' => isset($post_data['habitation']) ? $post_data['habitation'] : '',
                        //EOC: Added the parameter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                        'approval_status' => isset($post_data['approval_status']) ? $post_data['approval_status'] : '',
                    );
                    
                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ohd_household_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ohd_household_head LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ohd_survey_year LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ohd_surveyor_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                        );
                    }
                    
                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
                    }
                    
                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
                    }
                    
                    //BOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['ohd_cluster_id'] = $post_data['cluster'];
                    }
                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && $post_data['panchayat']) {
                        $search = true;
                        $conditions['ohd_panchayat_id'] = $post_data['panchayat'];
                    }
                    //Conditions for Village
                    if (isset($post_data['village']) && $post_data['village']) {
                        $search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
                    }
                    //Conditions for Tola/Habitation 
                    if (isset($post_data['habitation']) && $post_data['habitation']) {
                        $search = true;
                        $conditions['ohd_habitation_id'] = $post_data['habitation'];
                    }
                    //EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                    
                    //Conditions for Approval Status
                    if (isset($post_data['approval_status']) && $post_data['approval_status']) {
                        $search = true;
                        $conditions['ohd_approval_status'] = $post_data['approval_status'];
                    }
                    
                    //Destroy session in case of new search
                    if ($this->Session->check('household_list_search_details')) {
                        $this->Session->delete('household_list_search_details');
                    }
                    if ($this->Session->check('household_list_search_details_conditions')) {
                        $this->Session->delete('household_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('household_list_search_details')) {
                        $this->Session->delete('household_list_search_details');
                    }
                    if ($this->Session->check('household_list_search_details_conditions')) {
                        $this->Session->delete('household_list_search_details_conditions');
                    }
                }
            }
            
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('household_list_search_details', $household_search_details);
                $conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
                $this->Session->write('household_list_search_details_conditions', $conditions);
            }
            
            if ($this->Session->check('household_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('household_list_search_details_conditions');
            }
            // Paginate in descending order
            $this->paginate['order'] = array('ohd_survey_date' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscHouseholdTempDetail');
            //debug($query); die;
            if ($this->Session->check('household_list_search_details')) {
                $this->set('household_search_details', $this->Session->read('household_list_search_details'));
                $block_details = $this->OoscBlock->getAll($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['district']);
                $this->set('block_details', $block_details);
                
                //BOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                //Cluster
                if (isset($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['block']) && !empty($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['block'])) {                    
                    //Clusters
                    $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['block']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayat
                if (isset($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['cluster']) && !empty($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['cluster'])) {
                    //Panchayat
                    $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['cluster']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //Village
                if (isset($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat']) && !empty($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat'])) {
                    $extra_condition = array();
                    if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
                    
                    //Village
                    $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['panchayat'], '',$extra_condition);
                    $this->set('village_details', $village_details);
                }
                //Habitations
                if (isset($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['village']) && !empty($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['village'])) {
                    $habitation_details = $this->OoscHabitation->getAll($this->Session->read('household_list_search_details')['OoscHouseholdTempDetail']['village']);
                    $this->set('habitation_details', $habitation_details);
                } 
                //EOC: Setting values of all remaining area filter. By Akash Roshan On 11-November-2020 PM ID: 119819
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('household_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('household_search_details', $household_search_details);
            }
            
            if ($query) {
                $this->set('results', $query);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
            //BOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
            if ($this->Session->check('save_survery_details')) {
                $this->_flash($this->Session->read('save_survery_details'), "success");
                $this->Session->delete('save_survery_details');
            }
            //EOC: Made changes to show the success message after saving the survey details in the database. By Akash Roshan On 07-November-2020 PM ID: 119819
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    /**
     * Function to list Children Information
     */
    public function childrenList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "childrenList"))),
            array("title" => "Children Details", "url" => Router::url(array("controller" => "survey", "action" => "childrenList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Children Details");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'survey') && isset($this->params['action']) && ($this->params['action'] == 'childrenList')) {
            // Check permission to view children list
            if (parent::checkPermission('list_children')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'survey');
            $this->set('params', 'children');
            
            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);
            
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
            $children_search_details = array();
            $children_search_details['OoscChildrenTempDetail'] = array(
                'search_term' => '',
                //BOC #115947 neeraj.kumar@velsof.com 11-Sep-2019 Added district and block filter.
                'district' => '',
                'block' => '',
                //BOC: Initializing the parameter of cluster and panchayat filter. By Akash Roshan On 05-November-2020 PM ID: 119819
                'cluster' => '',
                'panchayat' => '',
                //EOC: Initializing the parameter of cluster and panchayat filter. By Akash Roshan On 05-November-2020 PM ID: 119819
                'village' => '',
                'habitation' => '',
                //EOC
                //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 : added date range filter and disabilty filter
                'datestart' => '',
                'dateend' => '',                
                'disability_option' => '',
                'approval_status' => '',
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
                $area_based_access_condition[]['ohd_village_id'] = $user_mapped_village_array;
            }
            //Showing all the survey details in the cluster of Monitoring/Cluster officer. As Monitor/Cluster Officer will be mapped upto cluster.
            else if($user_type_id == 5 || $user_type_id == 6) {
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
            $this->set('user_mapped_village_array', $user_mapped_village_array);
            $this->set('userAreaDetails', $userAreaDetails);
            
            //BOC: Setting filter according to the user's area.
            if (!$this->Session->check('children_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if (isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if (in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                        $this->request->data['panchayat'] = $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['disability_option'] = '';
                        $this->request->data['date_rangestart'] = '';
                        $this->request->data['date_rangeend'] = '';
                        $this->request->data['date_rangestart_submit'] = '';
                        $this->request->data['date_rangeend_submit'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                    //Monitor and Cluster Officer filters
                    else if (in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['disability_option'] = '';
                        $this->request->data['date_rangestart'] = '';
                        $this->request->data['date_rangeend'] = '';
                        $this->request->data['date_rangestart_submit'] = '';
                        $this->request->data['date_rangeend_submit'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                    //Block Officer filters
                    else if ($user_type_id == '4') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = '';
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['disability_option'] = '';
                        $this->request->data['date_rangestart'] = '';
                        $this->request->data['date_rangeend'] = '';
                        $this->request->data['date_rangestart_submit'] = '';
                        $this->request->data['date_rangeend_submit'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                    //District Officer filters
                    else if ($user_type_id == '3') {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['cluster'] = '';
                        $this->request->data['panchayat'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['habitation'] = '';
                        $this->request->data['disability_option'] = '';
                        $this->request->data['date_rangestart'] = '';
                        $this->request->data['date_rangeend'] = '';
                        $this->request->data['date_rangestart_submit'] = '';
                        $this->request->data['date_rangeend_submit'] = '';
                        $this->request->data['approval_status'] = '';
                    }
                }
            }
            //EOC: Setting filter according to the user's area.
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;                
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $children_search_details['OoscChildrenTempDetail'] = array(
                        'search_term' => isset($post_data['search_term'])? $post_data['search_term'] : '',
                        //BOC neeraj.kumar@velsof.com 11-Sep-2019 Added district and block filter.
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        //Added the parameter of cluster and panchayat filter. By Akash Roshan On 05-November-2020 PM ID: 119819
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'habitation' => isset($post_data['habitation']) ? $post_data['habitation'] : '',
                        //EOC
                        //BOC neeraj.kumar@velsof.com 19-Feb-2020 , added disabilty filter
                        'disability_option' => isset($post_data['disability_option']) ? $post_data['disability_option'] : '',
                        'datestart' => isset($post_data['date_rangestart']) ? $post_data['date_rangestart']: '',
                        'dateend' => isset($post_data['date_rangeend']) ? $post_data['date_rangeend']: '',
                        'approval_status' => isset($post_data['approval_status']) ? $post_data['approval_status']: '',
                    );
                    
                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ocd_household_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocd_sno LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocd_child_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocd_father_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocd_mother_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ohd_surveyor_name LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }
                    
                    //BOC neeraj.kumar@velsof.com 11-Sep-2019 Added district and block filter.
                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['ohd_district_id'] = $post_data['district'];
                    }
                    
                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['ohd_block_id'] = $post_data['block'];
                    }
                    //BOC: Made changes to apply the filter of cluster and panchayat on the listing query. By Akash Roshan On 05-November-2020 PM ID: 119819
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['ohd_cluster_id'] = $post_data['cluster'];
                    }
                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && $post_data['panchayat']) {
                        $search = true;
                        $conditions['ohd_panchayat_id'] = $post_data['panchayat'];
                    }
                    //EOC: Made changes to apply the filter of cluster and panchayat on the listing query. By Akash Roshan On 05-November-2020 PM ID: 119819
                    
                    //Conditions for Village
                    if (isset($post_data['village']) && $post_data['village']) {
                        $search = true;
                        $conditions['ohd_village_id'] = $post_data['village'];
                    }
                    //Conditions for Tola/Habitation 
                    if (isset($post_data['habitation']) && $post_data['habitation']) {
                        $search = true;
                        $conditions['ohd_habitation_id'] = $post_data['habitation'];
                    }
                    //EOC
                    //BOC #115947 neeraj.kumar@velsof.com : 19-Feb-2020 : Added disability filter
                    if (isset($post_data['disability_option']) && !empty($post_data['disability_option'])) {
                        $search = true;
                        $conditions['ocd_is_child_disabled'] = $post_data['disability_option'];
                    }
                    
                    if (isset($post_data['approval_status']) && !empty($post_data['approval_status'])) {
                        $search = true;
                        $conditions['ohd_approval_status'] = $post_data['approval_status'];
                    }
                    
                     //Filtered by date range
                    if (isset($post_data['date_rangestart_submit']) && !empty($post_data['date_rangestart_submit']) && isset($post_data['date_rangeend_submit']) && !empty($post_data['date_rangeend_submit'])) {
                        $strtotimeStartdate = strtotime($post_data['date_rangestart_submit']);
                        $strtotimeEnddate = strtotime($post_data['date_rangeend_submit']);
                        if ($strtotimeStartdate <= $strtotimeEnddate) {
                            $search = true;
                            $children_search_details['OoscChildrenTempDetail']['datestart'] = $post_data['date_rangestart_submit'];
                            $children_search_details['OoscChildrenTempDetail']['dateend'] =  $post_data['date_rangeend_submit'];
                            $conditions['AND'] = array('ocd_date_added >=' => date('Y-m-d H:i:s', strtotime($post_data['date_rangestart_submit'])), 'ocd_date_added < ' => date('Y-m-d H:i:s', strtotime($post_data['date_rangeend_submit'])+ (60 * 60 * 24)));
                        } else {
                            parent::_flash($this->Message->getMessage("1091", false), 'error');
                        }
                    }                    
                    //EOC #115947
                    
                    //Destroy session in case of new search
                    if ($this->Session->check('children_list_search_details')) {
                        $this->Session->delete('children_list_search_details');
                    }
                    if ($this->Session->check('children_list_search_details_conditions')) {
                        $this->Session->delete('children_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('children_list_search_details')) {
                        $this->Session->delete('children_list_search_details');
                    }
                    if ($this->Session->check('children_list_search_details_conditions')) {
                        $this->Session->delete('children_list_search_details_conditions');
                    }
                }
            }
            
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('children_list_search_details', $children_search_details);                
                $conditions[] = $area_based_access_condition;//Merging condition of the area wise access.
                $this->Session->write('children_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('children_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('children_list_search_details_conditions');
            }
            //BOC neeraj.kumar@velsof.com 11-Sep-2019 Added district and block column in children listing page. 
            $joins = array(
                    array(
                        'table' => 'oosc_districts',
                        'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                        'alias' => 'od',
                        'conditions' => array('od.od_id = OoscHouseholdTempDetails.ohd_district_id'),                        
                    ),
                 array(
                        'table' => 'oosc_blocks',
                        'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                        'alias' => 'ob',
                        'conditions' => array('ob.ob_id = OoscHouseholdTempDetails.ohd_block_id'),                        
                    ),
                //BOC: Made changes to also fetch the cluster and panchayat details to show on the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
                array(
                    'table' => 'oosc_clusters',
                    'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                    'alias' => 'OoscCluster',
                    'conditions' => array('OoscCluster.oc_id = OoscHouseholdTempDetails.ohd_cluster_id'),
                ),
                array(
                    'table' => 'oosc_panchayats',
                    'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                    'alias' => 'OoscPanchayat',
                    'conditions' => array('OoscPanchayat.op_id = OoscHouseholdTempDetails.ohd_panchayat_id'),
                ),
                //EOC: Made changes to also fetch the cluster and panchayat details to show on the children listing page. By Akash Roshan On 05-November-2020 PM ID: 119819
                //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
                array(
                    'table' => 'oosc_villages',
                    'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                    'alias' => 'Village',
                    'conditions' => array('Village.ov_id = OoscHouseholdTempDetails.ohd_village_id'),
                ),
                array(
                    'table' => 'oosc_habitations',
                    'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                    'alias' => 'Habitation',
                    'conditions' => array('Habitation.oh_id = OoscHouseholdTempDetails.ohd_habitation_id'),
                ),
                array(
                       'table' => 'oosc_users',
                       'type' => 'left',//Made changes to use the left join so that all the children will list on the listing page even if not found any data in the joined tables. By Akash Roshan On 05-November-2020 PM ID: 119819
                       'alias' => 'ou',
                       'conditions' => array('ou.ou_id = OoscChildrenTempDetail.ocd_user_id'),                        
                   )
                );
            
            // Paginate in descending order
            $this->paginate['order'] = array('ocd_date_added' => 'desc');
            $this->paginate['joins'] = $joins;
            //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
            //BOC: Made changes to fetch the cluster and panchayat name to list on the children listing page. And also ID of each area hieararchy as we have to show along with the name like: PALAMU (2002). By Akash Roshan On 05-November-2020 PM ID: 119819
            $this->paginate['fields'] = array(
                                            'od.od_id',
                                            'od.od_district_name',
                                            'ob.ob_id',
                                            'ob.ob_block_name',
                                            'OoscCluster.oc_id',
                                            'OoscCluster.oc_cluster_name',
                                            'OoscPanchayat.op_id',
                                            'OoscPanchayat.op_panchayat_name',
                                            'ou.ou_user_first_name',
                                            'ou.ou_user_last_name',
                                            'ou.ou_user_name',
                                            'Habitation.oh_id',
                                            'Habitation.oh_habitation_name',
                                            'Village.ov_id',
                                            'Village.ov_village_name',
                                            'OoscChildrenTempDetail.*',
                                            'OoscHouseholdTempDetails.*'
                                        );
            //EOC: Made changes to fetch the cluster and panchayat name to list on the children listing page. And also ID of each area hieararchy as we have to show along with the name like: PALAMU (2002). By Akash Roshan On 05-November-2020 PM ID: 119819
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscChildrenTempDetail');
            if ($this->Session->check('children_list_search_details')) {
                $this->set('children_search_details', $this->Session->read('children_list_search_details'));
                //BOC neeraj.kumar@velsof.com 11-Sep-2019 Added district and block filter.
                $block_details = $this->OoscBlock->getAll($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['district']);
                $this->set('block_details', $block_details);
                //EOC
                //BOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                //Cluster
                if (isset($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['block']) && !empty($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['block'])) {                    
                    //Clusters
                    $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['block']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayat
                if (isset($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['cluster']) && !empty($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['cluster'])) {
                    //Panchayat
                    $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['cluster']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //EOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                //Village
                //BOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819
                if (isset($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['panchayat']) && !empty($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['panchayat'])) {                    
                    $extra_condition = array();
                    if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
                    
                    //Village
                    $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['panchayat'], '',$extra_condition);
                    $this->set('village_details', $village_details);
                }
                //EOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819
               
                //Habitations
                if (isset($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['village']) && !empty($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['village'])) {
                    $habitation_details = $this->OoscHabitation->getAll($this->Session->read('children_list_search_details')['OoscChildrenTempDetail']['village']);
                    $this->set('habitation_details', $habitation_details);
                }  
                //EOC
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('children_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('children_search_details', $children_search_details);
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
    
    // Function to add Household and Children details
    public function addHousehold() {
        // Access permission
        $access_permission = false;
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Households', 'url' => Router::url(array("controller" => 'survey', 'action' => 'householdList')))
        );
        $this->set('buttons', $buttons);
        
        $area_based_access_condition = array();
        $user_id = $this->Auth->user('ou_id');
        $user_type_id = $this->Auth->user('ou_user_type_id');

        //BOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
        //EOC: Fetching user area details by user id, so that we can show the listing according to the area of user.
        $user_mapped_village_array = array();//To get all the villages mapped to school of surveyor user.
        $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
        //Showing survey details only related to the surveyor.
        if($user_type_id == 8 || $user_type_id == 7) {
            //Fetching all mapped villages for the surveyor so that it can use in the village filters.
            $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
            if(count($all_mapped_villages) > 0) {
                foreach ($all_mapped_villages as $all_mapped_village) {
                    $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                }
            }
        }
        //Showing all the survey details of villages mapped to the school of Planning officer. As Planning Officer will be mapped to the school and school can be mapped to many village.
        $this->set('user_id', $user_id);
        $this->set('user_type_id', $user_type_id);
        $this->set('user_mapped_village_array', $user_mapped_village_array);
        $this->set('userAreaDetails', $userAreaDetails);
        
        // To check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                array("title" => "Household Information", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                array("title" => "Edit Household", "url" => Router::url(array("controller" => "survey", "action" => "addHousehold", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Household");
            // Edit variable set true to implement updating functionality
            $edit = true;
            
            //Need to check if data is approved or not then we can decide the permission. By Akash On 28-Nov-2020
            $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails($this->Auth->user('ou_id'), '', $this->params->pass[1]);
            $approved_status = false;
            //status: 2 for approved.
            if($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') {
                $approved_status = true;
            }
            if (parent::checkPermission('edit_after_approval') && $approved_status == true) {
                $access_permission = true;
                $new_approval_status = '2';//for approval status: "Approval", this variable used in saving the survey data in database.
            } else if (parent::checkPermission('edit_household') && $approved_status == false) {
                $access_permission = true;
                $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
            }
            // Check pemission to edit household
            if ($access_permission) {
                $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($this->Auth->user('ou_id'), $this->params->pass[1]);
                
                //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                if(isset($children_details) && !empty($children_details)){
                        foreach($children_details as $childrenKey => $children_data){
                                $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                        }
                }
                //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                
                //BOC: Made changes to check whether user have permission to open the add/edit children for the survey id. By Akash Roshan On 18-November-2020 PM ID: 119820
                //To check user has edit access or not.
                $isAccessInEdit = false;
                
                if(in_array($user_type_id, array('7', '8')) && in_array($survey_details['OoscHouseholdTempDetail']['ohd_village_id'], $user_mapped_village_array) && $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) {
                    //BOC: Allowing the survey data in the edit mode if survey has beed same surveyor which is logged in.
                    if($user_type_id == '8') {
                        if($survey_details['OoscHouseholdTempDetail']['ohd_user_id'] == $user_id) {
                            $isAccessInEdit =  true;
                        }
                    }
                    //EOC: Allowing the survey data in the edit mode if survey has beed same surveyor which is logged in.
                    else {
                        $isAccessInEdit =  true;
                    }
                } else if (in_array($user_type_id, array('5', '6')) && $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) {
                    $isAccessInEdit =  true;
                } else if ($user_type_id == '4' && $userAreaDetails[0]['OoscUserArea']['oua_block_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_block_id']) {
                    $isAccessInEdit =  true;
                } else if ($user_type_id == '3' && $userAreaDetails[0]['OoscUserArea']['oua_district_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_district_id']) {
                    $isAccessInEdit =  true;
                } else if(in_array($user_type_id, array('1', '2'))) {
                    $isAccessInEdit =  true;
                }
                //EOC: Made changes to check whether user have permission to open the add/edit children for the survey id. By Akash Roshan On 18-November-2020 PM ID: 119820
                if (isset($survey_details) && !empty($survey_details) && $isAccessInEdit) {
                    $this->set("survey_details", $survey_details);
                    $this->set("children_details", $children_details);
                    
                    // Get All Blocks From DB Table
                    $block_details = $this->OoscBlock->getAll($survey_details['OoscHouseholdTempDetail']['ohd_district_id']);
                    $this->set('block_details', $block_details);
                    
                    //BOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                    //Cluster
                    if (isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_block_id'])) {
                        //Clusters
                        $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($survey_details['OoscHouseholdTempDetail']['ohd_block_id']);
                        $this->set('cluster_details', $cluster_details);
                    }
                    //Panchayat
                    if (isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id'])) {
                        //Panchayat
                        $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']);
                        $this->set('panchayat_details', $panchayat_details);
                    }
                    //EOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                    //Village
                    //BOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819
                    // Get All Villages From DB Table
                    $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']);
                    $this->set('village_details', $village_details);
                    //EOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819
                    
                    // Get All Tolas From DB Table
                    $habitation_details = $this->OoscHabitation->getAll($survey_details['OoscHouseholdTempDetail']['ohd_village_id']);
                    $this->set('habitation_details', $habitation_details);
                    
                    //BOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
                    //Fetch the dise code and school name by the user id.
                    $school_details = $this->OoscUser->getSchoolDetailsBySurveyorId($survey_details['OoscHouseholdTempDetail']['ohd_user_id']);
                    $school_name = $school_code = '';
                    if(count($school_details) > 0) {
                        $school_name = $school_details[0]['OoscDiseCode']['odc_school_name'];
                        $school_code = $school_details[0]['OoscDiseCode']['odc_dise_code'];
                    }
                    $this->set('school_name', $school_name);
                    $this->set('school_code', $school_code);
                    //EOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
                } else {
                    $this->_flash($this->Message->getMessage("1087", false), "danger");
                    // Redirect to list page
                    $this->redirect("householdList");
                }
            }            
        } else {
            // Breadcumbs 
            $breadcrumbs = array(
                array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                array("title" => "Household Information", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
                array("title" => "Add Household", "url" => Router::url(array("controller" => "survey", "action" => "addHousehold"))),
            );
            // Set pagetitle
            $this->set('pagetitle', "Add Household");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Household
            if (parent::checkPermission('add_household')) {
                $access_permission = true;
            }
            
            
            //BOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
            //Fetch the dise code and school name by the user id.
            
            $school_name = $school_code = '';
            //Surveyor and planner will be mapped to school, so fetching the school name and school code so that it can be filled by default.
            if(in_array($user_type_id, array('7', '8'))) {
                //Fecthing mapped dise code id.
                $dice_code_id = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                
                //Fetching the school details by the $dice_code_id.
                $school_details = $this->OoscDiseCode->getDiseCode($dice_code_id);
                if(count($school_details) > 0) {
                    $school_name = $school_details['OoscDiseCode']['odc_school_name'];
                    $school_code = $school_details['OoscDiseCode']['odc_dise_code'];
                }
            }
            $this->set('school_name', $school_name);
            $this->set('school_code', $school_code);
            //EOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
            
            //In the add survey case, it wil be always go with "pending" status in the database.
            $new_approval_status = '1';//for approval status: "Pending", this variable used in saving the survey data in database.
        }
        $this->set('new_approval_status', $new_approval_status);
        
        $this->set('edit', $edit);
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        
        if ($access_permission) {
            
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                $dise_code = $this->request->data['school_code'];//Reading school code and need to fetch the sureveyr user id by this. By Akash On 26-Nov-2020
                //BOC: Fecthing the surveyor user id.
                $surveyor_user_id = '';
                $user_details = $this->OoscUser->getUserByUserName($dise_code);
                if(count($user_details) > 0) {
                    $surveyor_user_id = $user_details['OoscUser']['ou_id'];
                }
                //EOC: Fecthing the surveyor user id.
                
                //BOC: Added by Arihant Jain on 11-Dec-2020 to save the surveyor detail on the database
                $surveyor_name = isset($this->request->data['surveyor_name']) ? $this->request->data['surveyor_name'] : '';
                $surveyor_designation = isset($this->request->data['surveyor_designation']) ? $this->request->data['surveyor_designation'] : 0;
                $surveyor_mobile = isset($this->request->data['surveyor_mobile']) ? $this->request->data['surveyor_mobile'] : '';
                //EOC: Added by Arihant Jain on 11-Dec-2020 to save the surveyor detail on the database
                
                $current_index = isset($this->request->data['current_index']) ? $this->request->data['current_index'] : '';
                $approval_status = $this->request->data['approval_status'];
                $habitation_id = $this->request->data['habitation'];
                $household_code = $this->request->data['main_household_code_'.$current_index];
                $household_head = $this->request->data['household_head_'.$current_index];
                $household_mobile1 = $this->request->data['household_mobile1_'.$current_index];
                $household_mobile2 = $this->request->data['household_mobile2_'.$current_index];
                $gender = $this->request->data['gender_'.$current_index];
                $marital_status = $this->request->data['marital_status_'.$current_index];
                $religion = $this->request->data['religion_'.$current_index];
                $social_group = $this->request->data['social_group_'.$current_index];
                $main_occupation = $this->request->data['main_occupation_'.$current_index];
                $is_in_bpl = $this->request->data['is_in_bpl_'.$current_index];
                
                $total_male = isset($this->request->data['total_male_'.$current_index]) ? $this->request->data['total_male_'.$current_index] : 0;
                $total_female = isset($this->request->data['total_female_'.$current_index]) ? $this->request->data['total_female_'.$current_index] : 0;
                $total_members = isset($this->request->data['total_members_'.$current_index]) ? $this->request->data['total_members_'.$current_index] : 0;
                $zt_years = isset($this->request->data['0_2_years_'.$current_index]) ? $this->request->data['0_2_years_'.$current_index] : 0;//Also fetching the 0_2_years_1 value to save in the database. By Akash Roshan On 06-November-2020 PM ID: 119819
                $tf_years = isset($this->request->data['3_5_years_'.$current_index]) ? $this->request->data['3_5_years_'.$current_index] : 0;
                $st_years = isset($this->request->data['6_13_years_'.$current_index]) ? $this->request->data['6_13_years_'.$current_index] : 0;
                $fe_years = isset($this->request->data['14_18_years_'.$current_index]) ? $this->request->data['14_18_years_'.$current_index] : 0;
                
                //BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                //Age Group 3-5+
                $population_boys_35 = isset($this->request->data['population_boys_35_'.$current_index]) ? $this->request->data['population_boys_35_'.$current_index] : 0;
                $population_girls_35 = isset($this->request->data['population_girls_35_'.$current_index]) ? $this->request->data['population_girls_35_'.$current_index] : 0;
                $govt_boys_35 = isset($this->request->data['govt_boys_35_'.$current_index]) ? $this->request->data['govt_boys_35_'.$current_index]: 0;
                $govt_girls_35 = isset($this->request->data['govt_girls_35_'.$current_index]) ? $this->request->data['govt_girls_35_'.$current_index] : 0;
                $pvt_boys_35 = isset($this->request->data['pvt_boys_35_'.$current_index]) ? $this->request->data['pvt_boys_35_'.$current_index] : 0;
                $pvt_girls_35 = isset($this->request->data['pvt_girls_35_'.$current_index]) ? $this->request->data['pvt_girls_35_'.$current_index] : 0;
                $non_boys_35 = isset($this->request->data['non_boys_35_'.$current_index]) ? $this->request->data['non_boys_35_'.$current_index] : 0;
                $non_girls_35 = isset($this->request->data['non_girls_35_'.$current_index]) ? $this->request->data['non_girls_35_'.$current_index] : 0;
                $oosc_boys_35 = isset($this->request->data['oosc_boys_35_'.$current_index]) ? $this->request->data['oosc_boys_35_'.$current_index] : 0;
                $oosc_girls_35 = isset($this->request->data['oosc_girls_35_'.$current_index]) ? $this->request->data['oosc_girls_35_'.$current_index] : 0;
                $drop_boys_35 = isset($this->request->data['drop_boys_35_'.$current_index]) ? $this->request->data['drop_boys_35_'.$current_index] : 0;
                $drop_girls_35 = isset($this->request->data['drop_girls_35_'.$current_index]) ? $this->request->data['drop_girls_35_'.$current_index] : 0;
                //Age Group 6-10+
                $population_boys_610 = isset($this->request->data['population_boys_610_'.$current_index]) ? $this->request->data['population_boys_610_'.$current_index] : 0;
                $population_girls_610 = isset($this->request->data['population_girls_610_'.$current_index]) ? $this->request->data['population_girls_610_'.$current_index] : 0;
                $govt_boys_610 = isset($this->request->data['govt_boys_610_'.$current_index]) ? $this->request->data['govt_boys_610_'.$current_index] : 0;
                $govt_girls_610 = isset($this->request->data['govt_girls_610_'.$current_index]) ? $this->request->data['govt_girls_610_'.$current_index] : 0;
                $pvt_boys_610 = isset($this->request->data['pvt_boys_610_'.$current_index]) ? $this->request->data['pvt_boys_610_'.$current_index] : 0;
                $pvt_girls_610 = isset($this->request->data['pvt_girls_610_'.$current_index]) ? $this->request->data['pvt_girls_610_'.$current_index] : 0;
                $non_boys_610 = isset($this->request->data['non_boys_610_'.$current_index]) ? $this->request->data['non_boys_610_'.$current_index] : 0;
                $non_girls_610 = isset($this->request->data['non_girls_610_'.$current_index]) ? $this->request->data['non_girls_610_'.$current_index] : 0;
                $oosc_boys_610 = isset($this->request->data['oosc_boys_610_'.$current_index]) ? $this->request->data['oosc_boys_610_'.$current_index] : 0;
                $oosc_girls_610 = isset($this->request->data['oosc_girls_610_'.$current_index]) ? $this->request->data['oosc_girls_610_'.$current_index] : 0;
                $drop_boys_610 = isset($this->request->data['drop_boys_610_'.$current_index]) ? $this->request->data['drop_boys_610_'.$current_index] : 0;
                $drop_girls_610 = isset($this->request->data['drop_girls_610_'.$current_index]) ? $this->request->data['drop_girls_610_'.$current_index] : 0;
                //Age Group 11-13+
                $population_boys_1113 = isset($this->request->data['population_boys_1113_'.$current_index]) ? $this->request->data['population_boys_1113_'.$current_index] : 0;
                $population_girls_1113 = isset($this->request->data['population_girls_1113_'.$current_index]) ? $this->request->data['population_girls_1113_'.$current_index] : 0;
                $govt_boys_1113 = isset($this->request->data['govt_boys_1113_'.$current_index]) ? $this->request->data['govt_boys_1113_'.$current_index] : 0;
                $govt_girls_1113 = isset($this->request->data['govt_girls_1113_'.$current_index]) ? $this->request->data['govt_girls_1113_'.$current_index] : 0;
                $pvt_boys_1113 = isset($this->request->data['pvt_boys_1113_'.$current_index]) ? $this->request->data['pvt_boys_1113_'.$current_index] : 0;
                $pvt_girls_1113 = isset($this->request->data['pvt_girls_1113_'.$current_index]) ? $this->request->data['pvt_girls_1113_'.$current_index] : 0;
                $non_boys_1113 = isset($this->request->data['non_boys_1113_'.$current_index]) ? $this->request->data['non_boys_1113_'.$current_index] : 0;
                $non_girls_1113 = isset($this->request->data['non_girls_1113_'.$current_index]) ? $this->request->data['non_girls_1113_'.$current_index] : 0;
                $oosc_boys_1113 = isset($this->request->data['oosc_boys_1113_'.$current_index]) ? $this->request->data['oosc_boys_1113_'.$current_index] : 0;
                $oosc_girls_1113 = isset($this->request->data['oosc_girls_1113_'.$current_index]) ? $this->request->data['oosc_girls_1113_'.$current_index] : 0;
                $drop_boys_1113 = isset($this->request->data['drop_boys_1113_'.$current_index]) ? $this->request->data['drop_boys_1113_'.$current_index] : 0;
                $drop_girls_1113 = isset($this->request->data['drop_girls_1113_'.$current_index]) ? $this->request->data['drop_girls_1113_'.$current_index] : 0;
                //Age Group 14-15+
                $population_boys_1415 = isset($this->request->data['population_boys_1415_'.$current_index]) ? $this->request->data['population_boys_1415_'.$current_index] : 0;
                $population_girls_1415 = isset($this->request->data['population_girls_1415_'.$current_index]) ? $this->request->data['population_girls_1415_'.$current_index] : 0;
                $govt_boys_1415 = isset($this->request->data['govt_boys_1415_'.$current_index]) ? $this->request->data['govt_boys_1415_'.$current_index] : 0;
                $govt_girls_1415 = isset($this->request->data['govt_girls_1415_'.$current_index]) ? $this->request->data['govt_girls_1415_'.$current_index] : 0;
                $pvt_boys_1415 = isset($this->request->data['pvt_boys_1415_'.$current_index]) ? $this->request->data['pvt_boys_1415_'.$current_index] : 0;
                $pvt_girls_1415 = isset($this->request->data['pvt_girls_1415_'.$current_index]) ? $this->request->data['pvt_girls_1415_'.$current_index] : 0;
                $non_boys_1415 = isset($this->request->data['non_boys_1415_'.$current_index]) ? $this->request->data['non_boys_1415_'.$current_index] : 0;
                $non_girls_1415 = isset($this->request->data['non_girls_1415_'.$current_index]) ? $this->request->data['non_girls_1415_'.$current_index] : 0;
                $oosc_boys_1415 = isset($this->request->data['oosc_boys_1415_'.$current_index]) ? $this->request->data['oosc_boys_1415_'.$current_index] : 0;
                $oosc_girls_1415 = isset($this->request->data['oosc_girls_1415_'.$current_index]) ? $this->request->data['oosc_girls_1415_'.$current_index] : 0;
                $drop_boys_1415 = isset($this->request->data['drop_boys_1415_'.$current_index]) ? $this->request->data['drop_boys_1415_'.$current_index] : 0;
                $drop_girls_1415 = isset($this->request->data['drop_girls_1415_'.$current_index]) ? $this->request->data['drop_girls_1415_'.$current_index] : 0;
                //Age Group 16-17+
                $population_boys_1617 = isset($this->request->data['population_boys_1617_'.$current_index]) ? $this->request->data['population_boys_1617_'.$current_index] : 0;
                $population_girls_1617 = isset($this->request->data['population_girls_1617_'.$current_index]) ? $this->request->data['population_girls_1617_'.$current_index] : 0;
                $govt_boys_1617 = isset($this->request->data['govt_boys_1617_'.$current_index]) ? $this->request->data['govt_boys_1617_'.$current_index] : 0;
                $govt_girls_1617 = isset($this->request->data['govt_girls_1617_'.$current_index]) ? $this->request->data['govt_girls_1617_'.$current_index] : 0;
                $pvt_boys_1617 = isset($this->request->data['pvt_boys_1617_'.$current_index]) ? $this->request->data['pvt_boys_1617_'.$current_index] : 0;
                $pvt_girls_1617 = isset($this->request->data['pvt_girls_1617_'.$current_index]) ? $this->request->data['pvt_girls_1617_'.$current_index] : 0;
                $non_boys_1617 = isset($this->request->data['non_boys_1617_'.$current_index]) ? $this->request->data['non_boys_1617_'.$current_index] : 0;
                $non_girls_1617 = isset($this->request->data['non_girls_1617_'.$current_index]) ? $this->request->data['non_girls_1617_'.$current_index] : 0;
                $oosc_boys_1617 = isset($this->request->data['oosc_boys_1617_'.$current_index]) ? $this->request->data['oosc_boys_1617_'.$current_index] : 0;
                $oosc_girls_1617 = isset($this->request->data['oosc_girls_1617_'.$current_index]) ? $this->request->data['oosc_girls_1617_'.$current_index] : 0;
                $drop_boys_1617 = isset($this->request->data['drop_boys_1617_'.$current_index]) ? $this->request->data['drop_boys_1617_'.$current_index] : 0;
                $drop_girls_1617 = isset($this->request->data['drop_girls_1617_'.$current_index]) ? $this->request->data['drop_girls_1617_'.$current_index] : 0;
                //EOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
                
                //BOC: Fetching the details of the Migration. By Akash Roshan On 06-November-2020 PM ID: 119819
                $is_migrated = isset($this->request->data['is_migrated_'.$current_index]) ? $this->request->data['is_migrated_'.$current_index] : 0;
                $seasonal_migration = $this->request->data['seasonal_migration_'.$current_index];
                $when_migrated = isset($this->request->data['when_migrated_'.$current_index]) ? $this->request->data['when_migrated_'.$current_index] : '';
                $when_return = isset($this->request->data['when_return_'.$current_index]) ? $this->request->data['when_return_'.$current_index] : '';
                $where_migrated = isset($this->request->data['where_migrated_'.$current_index]) ? $this->request->data['where_migrated_'.$current_index] : 0;
                $state = isset($this->request->data['state_'.$current_index]) ? $this->request->data['state_'.$current_index] : 0;
                $who_migrated = isset($this->request->data['who_migrated_'.$current_index]) ? $this->request->data['who_migrated_'.$current_index] : 0;
                //EOC: Fetching the details of the Migration. By Akash Roshan On 06-November-2020 PM ID: 119819
                
                $children_request = array();
                $total_children = $zt_years + $tf_years + $st_years + $fe_years; //Total Children, added the 0_2_years_1 children in the total
                //Code commented by Arihant Jain as not needed in OOSC Gujarat - on 22-Dec-2020
                //$total_children = $oosc_boys_35 + $oosc_girls_35 + $oosc_boys_610 + $oosc_girls_610 + $oosc_boys_1113 + $oosc_girls_1113 + $oosc_boys_1415 + $oosc_girls_1415 + $oosc_boys_1617 + $oosc_girls_1617 + $drop_boys_35 + $drop_girls_35 + $drop_boys_610 + $drop_girls_610 + $drop_boys_1113 + $drop_girls_1113 + $drop_boys_1415 + $drop_girls_1415 + $drop_boys_1617 + $drop_girls_1617;
                if (isset($total_children) && $total_children > 0) {
                    //Starting indexing from 2 as index 1 was conflict for the some fields in the household and childrens like marital_status_1.
                    for ($i = (0+2); $i < ($total_children+2); $i++) {
                        if (isset($this->request->data['child_survey_id_'.$i])) {
                            $enrolled_class = '';
                            if (isset($this->request->data['enrolled_class_'.$i]) && !empty($this->request->data['enrolled_class_'.$i])) {
                                $enrolled_class = $this->request->data['enrolled_class_'.$i];
                            } 
                            else if (isset($this->request->data['enrolled_class1_'.$i]) && !empty($this->request->data['enrolled_class1_'.$i])) {
                                $enrolled_class = $this->request->data['enrolled_class1_'.$i];
                            }
                            $children_request[] = array(
                                'id' => isset($this->request->data['id_'.$i]) ? $this->request->data['id_'.$i] : '',
                                'household_code' => isset($this->request->data['household_code_'.$i]) ? $this->request->data['household_code_'.$i] : '',
                                'child_name' => isset($this->request->data['child_name_'.$i]) ? $this->request->data['child_name_'.$i] : '',
                                's_no' => isset($this->request->data['s_no_'.$i]) ? $this->request->data['s_no_'.$i] : '',
                                'father_name' => isset($this->request->data['father_name_'.$i]) ? $this->request->data['father_name_'.$i] : '',
                                'mother_name' => isset($this->request->data['mother_name_'.$i]) ? $this->request->data['mother_name_'.$i] : '',
                                'aadhar_status' => isset($this->request->data['aadhar_status_'.$i]) ? $this->request->data['aadhar_status_'.$i] : '',
                                'aadhar_number' => isset($this->request->data['aadhar_number_'.$i]) ? $this->request->data['aadhar_number_'.$i] : '',
                                'dob' => isset($this->request->data['dob_'.$i]) ? $this->request->data['dob_'.$i] : '',
                                'dob_source' => isset($this->request->data['dob_verification_source_'.$i]) ? $this->request->data['dob_verification_source_'.$i] : '',
                                'age' => isset($this->request->data['age_'.$i]) ? $this->request->data['age_'.$i] : '',
                                'gender' => isset($this->request->data['child_gender_'.$i]) ? $this->request->data['child_gender_'.$i] : '',
                                'marital_status' => isset($this->request->data['marital_status_'.$i]) && $this->request->data['marital_status_'.$i] != NULL && $this->request->data['marital_status_'.$i] != '' ? $this->request->data['marital_status_'.$i] : '36',
                                'is_child_disabled' => isset($this->request->data['is_child_disabled_'.$i]) ? $this->request->data['is_child_disabled_'.$i] : '',
                                'disability_type' => isset($this->request->data['disability_type_'.$i]) ? $this->request->data['disability_type_'.$i] : '',
                                'seeing_status' => isset($this->request->data['seeing_'.$i]) ? $this->request->data['seeing_'.$i] : '',
                                'hearing_status' => isset($this->request->data['hearing_'.$i]) ? $this->request->data['hearing_'.$i] : '',
                                'walking_status' => isset($this->request->data['walking_'.$i]) ? $this->request->data['walking_'.$i] : '',
                                'fine_motor_status' => isset($this->request->data['fine_motor_'.$i]) ? $this->request->data['fine_motor_'.$i] : '',
                                'comm_understanding_status' => isset($this->request->data['communication_understanding_'.$i]) ? $this->request->data['communication_understanding_'.$i] : '',
                                'comm_understood_status' => isset($this->request->data['communication_being_understood_'.$i]) ? $this->request->data['communication_being_understood_'.$i] : '',
                                'concentrating_status' => isset($this->request->data['concentrating_'.$i]) ? $this->request->data['concentrating_'.$i] : '',
                                'accepting_change_status' => isset($this->request->data['accepting_change_'.$i]) ? $this->request->data['accepting_change_'.$i] : '',
                                'behaviour_status' => isset($this->request->data['controlling_behaviour_'.$i]) ? $this->request->data['controlling_behaviour_'.$i] : '',
                                'making_friends_status' => isset($this->request->data['making_friends_'.$i]) ? $this->request->data['making_friends_'.$i] : '',
                                'is_child_engaged' => isset($this->request->data['is_engaged_dropdown_'.$i]) ? $this->request->data['is_engaged_dropdown_'.$i] : '',
                                'work_status' => isset($this->request->data['work_status_'.$i]) ? $this->request->data['work_status_'.$i] : '',
                                'education_status' => isset($this->request->data['education_status_'.$i]) ? $this->request->data['education_status_'.$i] : '',
                                'enrolled_class' => $enrolled_class,
                                'enrolled_institute' => isset($this->request->data['enrolled_institute_'.$i]) ? $this->request->data['enrolled_institute_'.$i] : '',
                                'is_commuting_outside' => isset($this->request->data['is_commuting_outside_'.$i]) ? $this->request->data['is_commuting_outside_'.$i] : '',
                                'mode_of_transport' => isset($this->request->data['transport_mode_'.$i]) ? $this->request->data['transport_mode_'.$i] : '',
                                'school_distance' => isset($this->request->data['school_distance_'.$i]) ? $this->request->data['school_distance_'.$i] : '',
                                'dropout_class' => isset($this->request->data['dropout_class_'.$i]) ? $this->request->data['dropout_class_'.$i] : '',
                                'covid_reason' => isset($this->request->data['is_child_dropout_covid_reason_'.$i]) ? $this->request->data['is_child_dropout_covid_reason_'.$i] : '',
                                'enroll_plan' => isset($this->request->data['plan_enrolment_status_'.$i]) ? $this->request->data['plan_enrolment_status_'.$i] : '',
                                'child_status' => isset($this->request->data['child_status_'.$i]) ? $this->request->data['child_status_'.$i] : array(),
                                'reason1' => isset($this->request->data['reason1_'.$i]) ? $this->request->data['reason1_'.$i] : '',
                                'reason2' => isset($this->request->data['reason2_'.$i]) ? $this->request->data['reason2_'.$i] : '',
                            );
                        }
                    }
                }
                
                //Get Survey ID
                $survey_id = '';
                if (isset($this->request->data['survey_id']) && !empty($this->request->data['survey_id'])) {
                    $survey_id = $this->request->data['survey_id'];
                } else if (isset($this->request->data['child_survey_id']) && !empty($this->request->data['child_survey_id'])) {
                    $survey_id = $this->request->data['child_survey_id'];
                } else if (isset($this->request->data['child_survey_id_0']) && !empty($this->request->data['child_survey_id_0'])) {
                    $survey_id = $this->request->data['child_survey_id_0'];
                }
                
                $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                if($survey_year_detail != ''){
                    $s_year = $survey_year_detail;
                }else{
                    $s_year = Configure::read('SURVEY_YEAR');
                }
                
                $request = array(
                    'habitation_id' => $habitation_id,
                    'survey_id' => $survey_id,
                    'language_code' => 'hi',
                    'survey' => json_encode(array(
                        'surveyor_name' => $surveyor_name,
                        'surveyor_designation' => $surveyor_designation,
                        'surveyor_mobile' => $surveyor_mobile,
                        'household_code' => $household_code,
                        'household_head' => $household_head,
                        'household_mobile1' => $household_mobile1,
                        'household_mobile2' => $household_mobile2,
                        'gender' => $gender,
                        'marital_status' => $marital_status,
                        'religion' => $religion,
                        'social_group' => $social_group,
                        'main_occupation' => $main_occupation,
                        'is_in_bpl' => $is_in_bpl,
                        'total_members' => $total_members,
                        'total_male' => $total_male,
                        'total_female' => $total_female,
                        '0_2_years' => $zt_years,
                        '3_5_years' => $tf_years,
                        '6_13_years' => $st_years,
                        '14_18_years' => $fe_years,
						//BOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
						//Age Group 3-5+
						'population_boys_35' => $population_boys_35,
						'population_girls_35' => $population_girls_35,
						'govt_boys_35' => $govt_boys_35,
						'govt_girls_35' => $govt_girls_35,
						'pvt_boys_35' => $pvt_boys_35,
						'pvt_girls_35' => $pvt_girls_35,
						'non_boys_35' => $non_boys_35,
						'non_girls_35' => $non_girls_35,
						'oosc_boys_35' => $oosc_boys_35,
						'oosc_girls_35' => $oosc_girls_35,
						'drop_boys_35' => $drop_boys_35,
						'drop_girls_35' => $drop_girls_35,
						//Age Group 6-10+
						'population_boys_610' => $population_boys_610,
						'population_girls_610' => $population_girls_610,
						'govt_boys_610' => $govt_boys_610,
						'govt_girls_610' => $govt_girls_610,
						'pvt_boys_610' => $pvt_boys_610,
						'pvt_girls_610' => $pvt_girls_610,
						'non_boys_610' => $non_boys_610,
						'non_girls_610' => $non_girls_610,
						'oosc_boys_610' => $oosc_boys_610,
						'oosc_girls_610' => $oosc_girls_610,
						'drop_boys_610' => $drop_boys_610,
						'drop_girls_610' => $drop_girls_610,
						//Age Group 11-13+
						'population_boys_1113' => $population_boys_1113,
						'population_girls_1113' => $population_girls_1113,
						'govt_boys_1113' => $govt_boys_1113,
						'govt_girls_1113' => $govt_girls_1113,
						'pvt_boys_1113' => $pvt_boys_1113,
						'pvt_girls_1113' => $pvt_girls_1113,
						'non_boys_1113' => $non_boys_1113,
						'non_girls_1113' => $non_girls_1113,
						'oosc_boys_1113' => $oosc_boys_1113,
						'oosc_girls_1113' => $oosc_girls_1113,
						'drop_boys_1113' => $drop_boys_1113,
						'drop_girls_1113' => $drop_girls_1113,
						//Age Group 14-15+
						'population_boys_1415' => $population_boys_1415,
						'population_girls_1415' => $population_girls_1415,
						'govt_boys_1415' => $govt_boys_1415,
						'govt_girls_1415' => $govt_girls_1415,
						'pvt_boys_1415' => $pvt_boys_1415,
						'pvt_girls_1415' => $pvt_girls_1415,
						'non_boys_1415' => $non_boys_1415,
						'non_girls_1415' => $non_girls_1415,
						'oosc_boys_1415' => $oosc_boys_1415,
						'oosc_girls_1415' => $oosc_girls_1415,
						'drop_boys_1415' => $drop_boys_1415,
						'drop_girls_1415' => $drop_girls_1415,
						//Age Group 16-17+
						'population_boys_1617' => $population_boys_1617,
						'population_girls_1617' => $population_girls_1617,
						'govt_boys_1617' => $govt_boys_1617,
						'govt_girls_1617' => $govt_girls_1617,
						'pvt_boys_1617' => $pvt_boys_1617,
						'pvt_girls_1617' => $pvt_girls_1617,
						'non_boys_1617' => $non_boys_1617,
						'non_girls_1617' => $non_girls_1617,
						'oosc_boys_1617' => $oosc_boys_1617,
						'oosc_girls_1617' => $oosc_girls_1617,
						'drop_boys_1617' => $drop_boys_1617,
						'drop_girls_1617' => $drop_girls_1617,
						//EOC-Columns added to capture OOSC Count by Population, Enrolment and Other Status - added by Harsh Agarwal on 23-Nov-2020
						'is_migrated' => $is_migrated,
						/*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                        'migration_category' => $seasonal_migration,
                        'when_migrated' => $when_migrated,
                        'when_return' => $when_return,
                        'where_migrated' => $where_migrated,
                        'state_where_migrated' => $state,
                        'who_migrated' => $who_migrated,
                        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                        'latitude' => '',
                        'longitude' => '',
                        'approval_status' => $approval_status,
                        'children' => $children_request                        
                    )),
                    'user_id' => $surveyor_user_id,
                    'year' => $s_year,
                    'type' => '1',//for survey.
                );
				
                //Send request to postChildrenSurvey API to save household and children details
                $ch = curl_init();
                $data = http_build_query($request);
                curl_setopt($ch, CURLOPT_URL, FULL_BASE_URL . Configure::read('ROOT_DIR') . 'api/postSurveyDetails');
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("app_version: 1.0"));//Sending the App version from header.
                $response = curl_exec ($ch);
                curl_close ($ch);
                
                $response_array = json_decode($response,true);
                if($response_array['response']['status'] == 'success') {
                    $this->Session->write('save_survery_details', $response_array['response']['message']);
                }
                echo $response;
                die;
            }
            if(in_array($user_type_id, array('3', '4', '5', '6', '7', '8')) && isset($userAreaDetails[0]['OoscUserArea']['oua_district_id']) && !isset($survey_details)) {
                $district_details = $this->OoscDistrict->getDistrictById($userAreaDetails[0]['OoscUserArea']['oua_district_id']);
                if(in_array($user_type_id, array('4', '5', '6', '7', '8')) && isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    // Get All Blocks From DB Table
                    $extra_condition = array('ob_id' => $userAreaDetails[0]['OoscUserArea']['oua_block_id']);
                    $block_details = $this->OoscBlock->getAll($userAreaDetails[0]['OoscUserArea']['oua_district_id'], '', '', '', $extra_condition);
                    $this->set('block_details', $block_details);
                    //Cluster
                    if(in_array($user_type_id, array('5', '6', '7', '8')) && isset($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'])) {
                        $extra_condition = array('oc_id' => $userAreaDetails[0]['OoscUserArea']['oua_cluster_id']);
                        $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($userAreaDetails[0]['OoscUserArea']['oua_block_id'], $extra_condition);
                        $this->set('cluster_details', $cluster_details);
                        //Panchayat
                        if(in_array($user_type_id, array('7', '8')) && isset($userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'])) {
                            $extra_condition = array('op_id' => $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id']);
                            $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($userAreaDetails[0]['OoscUserArea']['oua_cluster_id'], '', $extra_condition);
                            $this->set('panchayat_details', $panchayat_details);
                            
                            //Village
                            $extra_condition = array();
                            if(isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                                $extra_condition = array('ov_id' => $user_mapped_village_array);
                            }
                            $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'], '',$extra_condition);
                            $this->set('village_details', $village_details);
                        }
                        //Showing the panchayat based on the cluster so that cluster level and monitoring officer can select the panchayat.
                        else {
                            $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($userAreaDetails[0]['OoscUserArea']['oua_cluster_id']);
                            $this->set('panchayat_details', $panchayat_details);
                        }
                    }
                    //Showing the cluster based on the block so that block level officer can select the cluster.
                    else {
                        $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($userAreaDetails[0]['OoscUserArea']['oua_block_id']);
                        $this->set('cluster_details', $cluster_details);
                    }
                    
                }
                // Get All Blocks From DB
                else {
                    //Showing the block based on the district so that district level officer can select the block.
                    $block_details = $this->OoscBlock->getAll($userAreaDetails[0]['OoscUserArea']['oua_district_id']);
                    $this->set('block_details', $block_details);
                }
            }
            // Get All District From DB
            else {
                $district_details = $this->OoscDistrict->getAll();
            }
            

            $this->set('district_details', $district_details);
            
            $language_id = 1; //Set for the english language.
            //Household Marital Status Values
            $hh_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'marital_status');
            $this->set("hh_marital_status", $hh_marital_status);
            //Household Religion Values
            $hh_religion = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'religion');
            $this->set("hh_religion", $hh_religion);
            //Household Social Group Values
            $hh_social_group = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'social_group');
            $this->set("hh_social_group", $hh_social_group);
            //Household Main Occupation Values
            $hh_main_occupation = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'main_occupation');
            $this->set("hh_main_occupation", $hh_main_occupation);
            
            //BOC: Made changes to fetch the "Migration Category" and "State Migration" from database, so that we can show it on the "Add/Edit Household" page. By Akash Roshan On 06-November-2020 PM ID: 119819
            //Migration Category
            $hh_migration_categories = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'migration_category');
            $this->set("hh_migration_categories", $hh_migration_categories);
            
            //State Migration
            $hh_states = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'state');
            $this->set("hh_states", $hh_states);
            //EOC: Made changes to fetch the "Migration Category" and "State Family Migrated" from database, so that we can show it on the "Add/Edit Household" page. By Akash Roshan On 06-November-2020 PM ID: 119819
            
            //Household Where Migrated Values
            $hh_where_migrated = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'where_they_migrated');
            $this->set("hh_where_migrated", $hh_where_migrated);
            //Household Who Migrated Values
            $hh_who_migrated = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'who_migrated');
            $this->set("hh_who_migrated", $hh_who_migrated);
            
            //BOC: Added by Arihant Jain on 11-December-2020 to get all options of surveyor designation
            $hh_surveyor_designation = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'surveyor_designation');
            $this->set("hh_surveyor_designation", $hh_surveyor_designation);
            //EOC: Added by Arihant Jain on 11-December-2020 to get all options of surveyor designation
            
            //Children Marital Status Values
            $cc_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'marital_status');
            $this->set("cc_marital_status", $cc_marital_status);
            //Children Engaged To Work Values
            $cc_engaged_work = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'is_child_engaged_in_work');
            $this->set("cc_engaged_work", $cc_engaged_work);
            //Children Education Status Values
            $cc_education_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'education_status');
            $this->set("cc_education_status", $cc_education_status);
            //Children Educational Institute Values
            $cc_education_institute = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'type_of_educational_institution');
            $this->set("cc_education_institute", $cc_education_institute);
            //Children Reason Values
            $cc_reason = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
            $this->set("cc_reason", $cc_reason);
            
        } else {
            // No access permission
            parent::showNoAccess();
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
    /*
     * Function to export to excel for quick export 
     */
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
                if ($type == 'households') {
                    //Get Users List from DB Table
                    $query = $this->OoscHouseholdTempDetail->getAllforQuickExport($filter_options, $limit);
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
                        array('label' => __('Household Code')),
                        array('label' => __('Household Head')),
                        array('label' => __('District')),
                        array('label' => __('Block')),
                        array('label' => __('Cluster')),
                        array('label' => __('Village')),
                        array('label' => __('Tola')),
                        array('label' => __('Shiksha Sevak/KRP')),
                        array('label' => __('Household Gender')),
                        array('label' => __('Marital Status')),
                        array('label' => __('Religion')),
                        array('label' => __('Social Group')),
                        array('label' => __('Main Occupation')),
                        array('label' => __('Is in BPL?')),
                        array('label' => __('Total Members')),
                        array('label' => __('Male Members')),
                        array('label' => __('Female Members')),
                        array('label' => __('3-5 Years Members')),
                        array('label' => __('6-13 Years Members')),
                        array('label' => __('14-18 Years Members')),
                        array('label' => __('Is Migrated?')),
                        array('label' => __('Where Migrated')),
                        array('label' => __('Who Migrated')),
                        array('label' => __('Survey Date')),
                        array('label' => __('Survey Year')),
                        array('label' => __('Latitude/Longitude')),
                        array('label' => __('Added On'))
                    );
                    
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                $result['OoscHouseholdTempDetail']['ohd_household_code'],
                                $result['OoscHouseholdTempDetail']['ohd_household_head'],
                                $result['OoscDistrict']['od_district_name'] . ' ('.$result['OoscDistrict']['od_id'].')',
                                $result['OoscBlock']['ob_block_name']. ' ('.$result['OoscBlock']['ob_id'].')',
                                !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name']. ' ('.$result['OoscCluster']['oc_id'].')': 'NA',
                                !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] . ' ('.$result['OoscVillage']['ov_id'].')' : 'NA',
                                !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] . ' ('.$result['OoscHabitation']['oh_id'].')' : 'NA',
                                $result['OoscUser']['ou_user_first_name'] . ' ' . $result['OoscUser']['ou_user_last_name'] . ' (' . $result['OoscUser']['ou_user_name'] . ')',
                                (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '1') ? 'Male' : (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '2') ? 'Female' : 'Other')),
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_marital_status']],
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_religion']],
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_social_group']],
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_main_occupation']],
                                ($result['OoscHouseholdTempDetail']['ohd_is_in_bpl'] == '1') ? 'Yes' : 'No',
                                $result['OoscHouseholdTempDetail']['ohd_total_members'],
                                $result['OoscHouseholdTempDetail']['ohd_male_members'],
                                $result['OoscHouseholdTempDetail']['ohd_female_members'],
                                $result['OoscHouseholdTempDetail']['ohd_3_5_yr_members'],
                                $result['OoscHouseholdTempDetail']['ohd_6_13_yr_members'],
                                $result['OoscHouseholdTempDetail']['ohd_14_18_yr_members'],
                                //BOC neeraj.kumar@velsof.com 13-Sep-2019 added code for correcting is_migrated column
                                ($result['OoscHouseholdTempDetail']['ohd_is_migrated'] == '1') ? 'Yes' : 'No',
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_where_migrated']],
                                $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_who_migrated']],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscHouseholdTempDetail']['ohd_survey_date'])) . '##DateFormat',
                                $result['OoscHouseholdTempDetail']['ohd_survey_year'],
                                $result['OoscHouseholdTempDetail']['ohd_latitude'] . ' / ' . $result['OoscHouseholdTempDetail']['ohd_longitude'],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscHouseholdTempDetail']['ohd_date_added'])) . '##DateFormat'
                            ));
                            $record_counter++; 
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Household List exported into excel.';
                    }
                } else if ($type == 'children') {
                    //Get Users List from DB Table
                    $query = $this->OoscChildrenTempDetail->getAllforQuickExport($filter_options, $limit);                     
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
                        array('label' => __('Household Code')),
                        //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added household information corresponding children
                        array('label' => __('Household Head')),
                        //BOC neeraj.kumar@velsof.com 12-Sep-2019 Added 2 new column for getting district name and block name
                        array('label' => __('District Name')),
                        array('label' => __('Block Name')),
                        //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
                        array('label' => __('Village')),
                        array('label' => __('Tola')), 
                        //EOC
                        array('label' => __('Shiksha Sevak / KRP name')),
                        //EOC
                        array('label' => __('Household Gender')),
                        array('label' => __('Marital Status')),
                        array('label' => __('Religion')),
                        array('label' => __('Social Group')),
                        array('label' => __('Main Occupation')),                        
                        array('label' => __('Is in BPL?')),
                        array('label' => __('Total Members')),
                        array('label' => __('Male Members')),
                        array('label' => __('Female Members')),
                        array('label' => __('3-5 Years Members')),
                        array('label' => __('6-13 Years Members')),
                        array('label' => __('14-18 Years Members')),
                        array('label' => __('Is Migrated?')),
                        array('label' => __('Where Migrated')),
                        array('label' => __('Who Migrated')),
                        array('label' => __('Survey Date')),
                        array('label' => __('Survey Year')),
                        array('label' => __('Latitude/Longitude')),
                        //EOC #115947
                        
                        array('label' => __('Child S.No.')),                        
                        array('label' => __('Child Name')),
                        array('label' => __('Father Name')),
                        array('label' => __('Mother Name')),
                        array('label' => __('DOB')),
                        array('label' => __('Age')),
                        array('label' => __('Gender')),
                        array('label' => __('Marital Status')),
                        array('label' => __('Is Child Disabled?')),
                        array('label' => __('Is Child Engaged Work?')),
                        array('label' => __('Education Status')),
                        array('label' => __('Enrolled Class')),
                        array('label' => __('Enrolled Institute')),
                        array('label' => __('First Reason')),
                        array('label' => __('Second Reason')),
                        array('label' => __('Added to Coaching')),
                        array('label' => __('Date Added to Coaching')),
                        array('label' => __('Added On'))
                    );
                    
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                $result['OoscChildrenTempDetail']['ocd_household_code'],
                                //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added household information corresponding children
                                $result['OoscHouseholdTempDetails']['ohd_household_head'],
                                //BOC neeraj.kumar@velsof.com 12-Sep-2019 Added 2 new column for getting district name and block name
                                $result['od']['od_district_name'],
                                $result['ob']['ob_block_name'],
                                //BOC neeraj.kumar@velsof.com 18-Dec-2019 Changes added new field village , tola field in listing page
                                $result['Village']['ov_village_name'],
                                $result['Habitation']['oh_habitation_name'],
                                $result['ou']['ou_user_first_name']." ".$result['ou']['ou_user_last_name'],
                                //EOC
                                ($result['OoscHouseholdTempDetails']['ohd_household_gender'] == '1') ? 'Male' : 'Female',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_marital_status']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_marital_status']] : 'NA',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_religion']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_religion']] : 'NA',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_social_group']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_social_group']] : 'NA',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_main_occupation']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_main_occupation']] : 'NA',
                                ($result['OoscHouseholdTempDetails']['ohd_is_in_bpl'] == '1') ? 'Yes' : 'No',
                                $result['OoscHouseholdTempDetails']['ohd_total_members'],
                                $result['OoscHouseholdTempDetails']['ohd_male_members'],
                                $result['OoscHouseholdTempDetails']['ohd_female_members'],
                                $result['OoscHouseholdTempDetails']['ohd_3_5_yr_members'],
                                $result['OoscHouseholdTempDetails']['ohd_6_13_yr_members'],
                                $result['OoscHouseholdTempDetails']['ohd_14_18_yr_members'],
                                //BOC neeraj.kumar@velsof.com 13-Sep-2019 added code for correcting is_migrated column
                                ($result['OoscHouseholdTempDetails']['ohd_is_migrated'] == '1') ? 'Yes' : 'No',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_where_migrated']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_where_migrated']] : 'NA',
                                isset($dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_who_migrated']]) ? $dropdownContentList[$result['OoscHouseholdTempDetails']['ohd_who_migrated']] : 'NA',
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscHouseholdTempDetails']['ohd_survey_date'])) . '##DateFormat',
                                $result['OoscHouseholdTempDetails']['ohd_survey_year'],
                                $result['OoscHouseholdTempDetails']['ohd_latitude'] . ' / ' . $result['OoscHouseholdTempDetails']['ohd_longitude'],
                                
                                //EOC #115947
                                $result['OoscChildrenTempDetail']['ocd_sno'],                                
                                $result['OoscChildrenTempDetail']['ocd_child_name'],
                                $result['OoscChildrenTempDetail']['ocd_father_name'],
                                $result['OoscChildrenTempDetail']['ocd_mother_name'],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscChildrenTempDetail']['ocd_dob'])) . '##DateFormat',
                                $result['OoscChildrenTempDetail']['ocd_age'] . ' Years',
                                ($result['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : 'Female',
                                $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_marital_status']],
                                ($result['OoscChildrenTempDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No',
                                ($result['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] != '44') ? 'Yes' : 'No',
                                $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_education_status']],
                                !empty($result['OoscChildrenTempDetail']['ocd_enrolled_class']) ? $result['OoscChildrenTempDetail']['ocd_enrolled_class'] : 'NA',
                                $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_institute']],
                                $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_first_reason']],
                                $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_second_reason']],
                                ($result['OoscChildrenTempDetail']['ocd_added_to_coaching'] == '1') ? 'Yes' : 'No',
                                !empty($result['OoscChildrenTempDetail']['ocd_date_added_to_coaching']) && $result['OoscChildrenTempDetail']['ocd_date_added_to_coaching'] != '0000-00-00 00:00:00' ? PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscChildrenTempDetail']['ocd_date_added_to_coaching'])) . '##DateFormat' : 'NA',
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($result['OoscChildrenTempDetail']['ocd_date_added'])) . '##DateFormat'
                            ));
                            $record_counter++; 
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Children List exported into excel.';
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
    
    /**
     * Function to import Excel for Data Entry
     */
    public function importExcel() {
        
        // Export to excel and add new buttons
        $buttons = array();
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "survey", "action" => "importExcel"))),
            array("title" => "Upload Data", "url" => Router::url(array("controller" => "survey", "action" => "importExcel")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Upload Data");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'survey') && isset($this->params['action']) && ($this->params['action'] == 'importExcel')) {
            // Check permission to view household list
            if (parent::checkPermission('import_excel')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'survey');
            $this->set('params', 'importexcel');
        
            //Variables contain error messages
            $file_upload_error = '';

            //Handle Post Request
            if (isset($this->request->data['submit']) && $this->request->data['submit'] == 'Upload') {

                $validated = true;

                $allowed = array(
                    "xls" => array("application/vnd.ms-excel"),
                    "xlsx" => array(
                        "application/vnd.ms-excel",
                        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                        "application/wps-office.xlsx"
                    )
                );
                //$maxSize = '10485760';
                $filename = $_FILES["file"]["name"];
                $filetype = $_FILES["file"]["type"];
                $filesize = $_FILES["file"]["size"];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                if (isset($allowed[$ext]) && in_array($filetype, $allowed[$ext])) {
                    //if ($filesize <= $maxSize) {
                    if (move_uploaded_file($_FILES["file"]["tmp_name"], WWW_ROOT . "files/" . 'data_entry.' . $ext)) {
                        $uploaded_file_path = WWW_ROOT . "files/" . 'data_entry.' . $ext;
                        
                        //Read the file and validate the data
                        require_once APP . 'Vendor/PHPExcel/IOFactory.php';
                        ini_set("memory_limit", "-1");
                        $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
                        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                        $objPHPExcel = $objReader->load($uploaded_file_path);
                        $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
                        $totalCount = count($sheetData);
                        $error = false;
                        $wrongHeaderErrorMsg = '';
                        if (!empty($sheetData) && count($sheetData) > 1) {
                            //First validate headers
                            if (isset($sheetData[1]['A']) && $sheetData[1]['A'] == 'Employee_Name' &&
                                isset($sheetData[1]['B']) && $sheetData[1]['B'] == 'DOB' &&
                                isset($sheetData[1]['C']) && $sheetData[1]['C'] == 'Mobile' &&
                                isset($sheetData[1]['D']) && $sheetData[1]['D'] == 'Gender' &&
                                isset($sheetData[1]['E']) && $sheetData[1]['E'] == 'Father_Husband' &&
                                isset($sheetData[1]['F']) && $sheetData[1]['F'] == 'Caste' &&
                                isset($sheetData[1]['G']) && $sheetData[1]['G'] == 'Villgae/Ward No' &&
                                isset($sheetData[1]['H']) && $sheetData[1]['H'] == 'Panchayat' &&
                                isset($sheetData[1]['I']) && $sheetData[1]['I'] == 'District' &&
                                isset($sheetData[1]['J']) && $sheetData[1]['J'] == 'Block' &&
                                isset($sheetData[1]['K']) && $sheetData[1]['K'] == 'Post' &&
                                isset($sheetData[1]['L']) && $sheetData[1]['L'] == 'Women_Sakshata_Kendra' &&
                                isset($sheetData[1]['M']) && $sheetData[1]['M'] == 'Child_Center' &&
                                isset($sheetData[1]['N']) && $sheetData[1]['N'] == 'Address' &&
                                isset($sheetData[1]['O']) && $sheetData[1]['O'] == 'Tola'
                            ) {
                                //Check if all Districts and Blocks exists in the database and no cell is empty for User Name, Village, Panchayat, District, Block, Women Saksharta Kendra, Children Coaching Center and Tola
                                $emptyDistrictCell = false; //Boolean for Empty District
                                $emptyBlockCell = false; //Boolean for Empty Block
                                $emptyPanchayatCell = false; //Boolean for Empty Panchayat
                                $emptyVillageCell = false; //Boolean for Empty Village
                                $emptyHabitationCell = false; //Boolean for Empty Habitation
                                $emptyWomenCenterCell = false; //Boolean for Empty Women Saksharta Kendra
                                $emptyChildrenCenterCell = false; //Boolean for Empty Children Coaching Center
                                $emptyUserNameCell = false; //Boolean for Empty User Name
                                $emptyDOBCell = false; //Boolean for Empty User DOB
                                $emptyFatherNameCell = false; //Boolean for Empty Father/Husband Name
                                $districtNotExist = array();
                                $blockNotExist = array();
                                $districtErrorMsg = '';
                                $blockErrorMsg = '';
                                $emptyCellErrorMsg = array();
                                $totalVillage = 0; //Village Count variable to be inserted
                                $totalPanchayat = 0; //Panchayat Count variable to be inserted
                                $totalHabitation = 0; //Habitation Count variable to be inserted
                                $totalCoaching = 0; //Children Coaching Center Count variable to be inserted
                                $totalKendra = 0; //Women Saksharta Kendra Count variable to be inserted
                                $totalUser = 0; //Users Count variable to be inserted
                                for ($i = 2; $i <= $totalCount; $i++) {
                                    //Check if cell value is empty or blank
                                    //User name
                                    if (empty(trim($sheetData[$i]['A']))) {
                                        $emptyUserNameCell = true;
                                    }
                                    //User DOB
                                    if (empty(trim($sheetData[$i]['B']))) {
                                        $emptyDOBCell = true;
                                    }
                                    //Father name
                                    if (empty(trim($sheetData[$i]['E']))) {
                                        $emptyFatherNameCell = true;
                                    }
                                    //Village
                                    if (empty(trim($sheetData[$i]['G']))) {
                                        $emptyVillageCell = true;
                                    }
                                    //Panchayat
                                    if (empty(trim($sheetData[$i]['H']))) {
                                        $emptyPanchayatCell = true;
                                    }
                                    //District
                                    if (empty(trim($sheetData[$i]['I']))) {
                                        $emptyDistrictCell = true;
                                    }
                                    //Block
                                    if (empty(trim($sheetData[$i]['J']))) {
                                        $emptyBlockCell = true;
                                    }
                                    //Women Saksharta Kendra
                                    if (empty(trim($sheetData[$i]['L']))) {
                                        $emptyWomenCenterCell = true;
                                    }
                                    //Children Coaching Center
                                    if (empty(trim($sheetData[$i]['M']))) {
                                        $emptyChildrenCenterCell = true;
                                    }
                                    //Habitation/Tola
                                    if (empty(trim($sheetData[$i]['O']))) {
                                        $emptyHabitationCell = true;
                                    }
                                    
                                    if (!empty($sheetData[$i]['I']) && !empty($sheetData[$i]['J'])) {
                                        $district = '';
                                        $block = '';
                                        //Check if district is available
                                        $district = $this->OoscDistrict->getDistrictByName($sheetData[$i]['I']);
                                        if (isset($district) && !empty($district)) {
                                            //Check if Block is available
                                            $block = $this->OoscBlock->getBlockByName($district['OoscDistrict']['od_id'], $sheetData[$i]['J']);
                                            if (isset($block) && !empty($block)) {
                                                //Nothing to do
                                            } else {
                                                $blockNotExist[] = $sheetData[$i]['J'];
                                            }
                                        } else {
                                            $districtNotExist[] = $sheetData[$i]['I'];
                                        }
                                    }
                                }
                                //Ends
                                
                                //Check District Non Existence and Throw Error
                                if (isset($districtNotExist) && count($districtNotExist) > 0) {
                                    //Throw District does not exist error
                                    $error = true;
                                    $districtErrorMsg = 'Following districts do not exist -<br>';
                                }                                
                                $this->set('districtErrorMsg', $districtErrorMsg);
                                $this->set('districtNotExist', array_unique($districtNotExist));
                                
                                //Check Block Non Existence and Throw Error
                                if (isset($blockNotExist) && count($blockNotExist) > 0) {
                                    //Throw Block does not exist error
                                    $error = true;
                                    $blockErrorMsg = 'Following blocks do not exist -<br>';
                                }
                                $this->set('blockErrorMsg', $blockErrorMsg);
                                $this->set('blockNotExist', array_unique($blockNotExist));
                                
                                //Empty Cell Errors
                                //Throw Error if User Name empty
                                if ($emptyUserNameCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in User Name column!';
                                }
                                //Throw Error if User DOB empty
                                if ($emptyDOBCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in DOB column!';
                                }
                                //Throw Error if Father Name empty
                                if ($emptyFatherNameCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Father Name column!';
                                }
                                //Throw Error if Village empty
                                if ($emptyVillageCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Village column!';
                                }
                                //Throw Error if Panchayat empty
                                if ($emptyPanchayatCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Panchayat column!';
                                }
                                //Throw Error if District empty
                                if ($emptyDistrictCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in District column!';
                                }
                                //Throw Error if Block empty
                                if ($emptyBlockCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Block column!';
                                }
                                //Throw Error if Women Saksharta Kendra empty
                                if ($emptyWomenCenterCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Women Saksharta Kendra column!';
                                }
                                //Throw Error if Children Coaching Center empty
                                if ($emptyChildrenCenterCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Children Coaching Center column!';
                                }
                                //Throw Error if Habitation empty
                                if ($emptyHabitationCell) {
                                    $error = true;
                                    $emptyCellErrorMsg[] = 'One or more cell are empty in Tola column!';
                                }
                                $this->set("emptyCellErrorMsg", $emptyCellErrorMsg);
                                
                                /**************************************************************
                                 * Start Execution of sheet data to insert in database
                                 **************************************************************/
                                
                                //Start insert/update records if no error
                                if (!$error) {
                                    //Get All Languages
                                    $languages = $this->OoscLanguage->getAll();
                                    
                                    for ($i = 2; $i <= $totalCount; $i++) {
                                        $villageID = '';
                                        $panchayatID = '';
                                        $habitationID = '';
                                        $coachingCenterID = '';
                                        $userID = '';
                                        $district = $this->OoscDistrict->getDistrictByName($sheetData[$i]['I']);
                                        if (isset($district) && !empty($district)) {
                                            $block = $this->OoscBlock->getBlockByName($district['OoscDistrict']['od_id'], $sheetData[$i]['J']);
                                            if (isset($block) && !empty($block)) {
                                                /************************************************
                                                 * Start Execution to insert Village in database
                                                 ************************************************/
                                                //Check if Village Exist or Not
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id'])) {
                                                    $village = $this->OoscVillage->getVillageByName($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $sheetData[$i]['G']);
                                                    if (isset($village) && !empty($village)) {
                                                        $villageID = $village['OoscVillage']['ov_id'];
                                                    } else {
                                                        //Get Last inserted ID for selected District to create New ID of Village
                                                        $lastVillage = $this->OoscVillage->getLastVillageIdByDistrict($district['OoscDistrict']['od_id']);
                                                        if (isset($lastVillage) && !empty($lastVillage)) {
                                                            $lastVillageID = (int) substr($lastVillage['OoscVillage']['ov_id'], -4);
                                                            $villageID = $lastVillageID + 1;
                                                            switch(strlen($villageID)) {
                                                                case 1:
                                                                    $villageID = '000' . $villageID;
                                                                    break;
                                                                case 2:
                                                                    $villageID = '00' . $villageID;
                                                                    break;
                                                                case 3:
                                                                    $villageID = '0' . $villageID;
                                                                    break;
                                                            }
                                                            $villageID = $block['OoscBlock']['ob_id'] . $villageID;
                                                        } else {
                                                            //This is going to be first village in selected district and block
                                                            $villageID = $block['OoscBlock']['ob_id'] . '0001';
                                                        }
                                                        //Insert Village Details into database
                                                        $village_details = array();
                                                        $village_details['OoscVillage'] = array(
                                                            'ov_district_id' => $district['OoscDistrict']['od_id'],
                                                            'ov_block_id' => $block['OoscBlock']['ob_id'],
                                                            'ov_cluster_id' => NULL,
                                                            'ov_id' => $villageID,
                                                            'ov_village_name' => ucwords($sheetData[$i]['G']),
                                                            'ov_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        
                                                        $this->OoscVillage->create();
                                                        if ($this->OoscVillage->save($village_details)) {
                                                            $totalVillage = $totalVillage + 1; //Increment village insert count
                                                            //Insert and Update details in Language Table
                                                            if (isset($languages)) {
                                                                foreach ($languages as $language) {
                                                                    $languageDataExist = $this->OoscVillageDetail->checkRecordExists($villageID, $language['OoscLanguage']['ol_id']);
                                                                    $village_lang_details = array();
                                                                    $village_lang_details['OoscVillageDetail'] = array(
                                                                        'ovd_village_id' => $villageID,
                                                                        'ovd_language_id' => $language['OoscLanguage']['ol_id'],
                                                                        'ovd_village_name' => ucwords($sheetData[$i]['G'])
                                                                    );

                                                                    if ($languageDataExist) {
                                                                        //Update Details in language table
                                                                        $this->OoscVillageDetail->id = (int) $languageDataExist;
                                                                    } else {
                                                                        //Insert Details in language table
                                                                        $this->OoscVillageDetail->create();
                                                                    }
                                                                    $this->OoscVillageDetail->save($village_lang_details);
                                                                }
                                                            }
                                                            //Ends
                                                        } else {
                                                            $villageID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Village Insertion
                                                
                                                /************************************************
                                                 * Start Execution to insert Panchayat in database
                                                 ************************************************/
                                                //Check if Panchayat Exist or Not
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id'])) {
                                                    $panchayat = $this->OoscPanchayat->getPanchayatByName($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $sheetData[$i]['H']);
                                                    if (isset($panchayat) && !empty($panchayat)) {
                                                        $panchayatID = $panchayat['OoscPanchayat']['op_id'];
                                                    } else {
                                                        //Get Last inserted ID for selected District to create New ID of Panchayat
                                                        $lastPanchayat = $this->OoscPanchayat->getLastPanchayatIdByDistrict($district['OoscDistrict']['od_id']);
                                                        if (isset($lastPanchayat) && !empty($lastPanchayat)) {
                                                            $lastPanchayatID = (int) substr($lastPanchayat['OoscPanchayat']['op_id'], -3);
                                                            $panchayatID = $lastPanchayatID + 1;
                                                            switch(strlen($panchayatID)) {
                                                                case 1:
                                                                    $panchayatID = '00' . $panchayatID;
                                                                    break;
                                                                case 2:
                                                                    $panchayatID = '0' . $panchayatID;
                                                                    break;
                                                            }
                                                            $panchayatID = $block['OoscBlock']['ob_id'] . $panchayatID;
                                                        } else {
                                                            //This is going to be first panchayat in selected district and block
                                                            $panchayatID = $block['OoscBlock']['ob_id'] . '001';
                                                        }
                                                        //Insert Panchayat Details into database
                                                        $panchayat_details = array();
                                                        $panchayat_details['OoscPanchayat'] = array(
                                                            'op_district_id' => $district['OoscDistrict']['od_id'],
                                                            'op_block_id' => $block['OoscBlock']['ob_id'],
                                                            'op_id' => $panchayatID,
                                                            'op_panchayat_name' => ucwords($sheetData[$i]['H']),
                                                            'op_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        $this->OoscPanchayat->create();
                                                        if ($this->OoscPanchayat->save($panchayat_details)) {
                                                            $totalPanchayat = $totalPanchayat + 1; //Increment panchayat insert count
                                                            //Insert and Update details in Language Table
                                                            if (isset($languages)) {
                                                                foreach ($languages as $language) {
                                                                    $languageDataExist = $this->OoscPanchayatDetail->checkRecordExists($panchayatID, $language['OoscLanguage']['ol_id']);
                                                                    $panchayat_lang_details = array();
                                                                    $panchayat_lang_details['OoscPanchayatDetail'] = array(
                                                                        'opd_panchayat_id' => $panchayatID,
                                                                        'opd_language_id' => $language['OoscLanguage']['ol_id'],
                                                                        'opd_panchayat_name' => ucwords($sheetData[$i]['H'])
                                                                    );

                                                                    if ($languageDataExist) {
                                                                        //Update Details in language table
                                                                        $this->OoscPanchayatDetail->id = (int) $languageDataExist;
                                                                    } else {
                                                                        //Insert Details in language table
                                                                        $this->OoscPanchayatDetail->create();
                                                                    }
                                                                    $this->OoscPanchayatDetail->save($panchayat_lang_details);
                                                                }
                                                            }
                                                            //Ends
                                                        } else {
                                                            $panchayatID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Panchayat Insertion
                                                
                                                /************************************************
                                                 * Start Execution to insert Tola in database
                                                 ************************************************/
                                                //Check if Tola Exist or Not
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id']) && !empty($villageID)) {
                                                    $habitation = $this->OoscHabitation->getHabitationByName($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $villageID, $sheetData[$i]['O']);
                                                    if (isset($habitation) && !empty($habitation)) {
                                                        $habitationID = $habitation['OoscHabitation']['oh_id'];
                                                    } else {
                                                        //Get Last inserted ID for selected District to create New ID of Habitation
                                                        $lastHabitation = $this->OoscHabitation->getLastHabitationIdByDistrict($district['OoscDistrict']['od_id']);
                                                        if (isset($lastHabitation) && !empty($lastHabitation)) {
                                                            $lastHabitationID = (int) substr($lastHabitation['OoscHabitation']['oh_id'], -5);
                                                            $habitationID = $lastHabitationID + 1;
                                                            switch(strlen($habitationID)) {
                                                                case 1:
                                                                    $habitationID = '0000' . $habitationID;
                                                                    break;
                                                                case 2:
                                                                    $habitationID = '000' . $habitationID;
                                                                    break;
                                                                case 3:
                                                                    $habitationID = '00' . $habitationID;
                                                                    break;
                                                                case 4:
                                                                    $habitationID = '0' . $habitationID;
                                                                    break;
                                                            }
                                                            $habitationID = $block['OoscBlock']['ob_id'] . $habitationID;
                                                        } else {
                                                            //This is going to be first panchayat in selected district and block
                                                            $habitationID = $block['OoscBlock']['ob_id'] . '00001';
                                                        }
                                                        //Insert Habitation Details into database
                                                        $habitation_details = array();
                                                        $habitation_details['OoscHabitation'] = array(
                                                            'oh_district_id' => $district['OoscDistrict']['od_id'],
                                                            'oh_block_id' => $block['OoscBlock']['ob_id'],
                                                            'oh_cluster_id' => NULL,
                                                            'oh_village_id' => $villageID,
                                                            'oh_id' => $habitationID,
                                                            'oh_habitation_name' => ucwords($sheetData[$i]['O']),
                                                            'oh_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        $this->OoscHabitation->create();
                                                        if ($this->OoscHabitation->save($habitation_details)) {
                                                            $totalHabitation = $totalHabitation + 1; //Increment habitation insert count
                                                            //Insert and Update details in Language Table
                                                            if (isset($languages)) {
                                                                foreach ($languages as $language) {
                                                                    $languageDataExist = $this->OoscHabitationDetail->checkRecordExists($habitationID, $language['OoscLanguage']['ol_id']);
                                                                    $habitation_lang_details = array();
                                                                    $habitation_lang_details['OoscHabitationDetail'] = array(
                                                                        'ohd_habitation_id' => $habitationID,
                                                                        'ohd_language_id' => $language['OoscLanguage']['ol_id'],
                                                                        'ohd_habitation_name' => ucwords($sheetData[$i]['O'])
                                                                    );

                                                                    if ($languageDataExist) {
                                                                        //Update Details in language table
                                                                        $this->OoscHabitationDetail->id = (int) $languageDataExist;
                                                                    } else {
                                                                        //Insert Details in language table
                                                                        $this->OoscHabitationDetail->create();
                                                                    }
                                                                    $this->OoscHabitationDetail->save($habitation_lang_details);
                                                                }
                                                            }
                                                            //Ends
                                                        } else {
                                                            $habitationID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Habitation Insertion
                                                
                                                /*****************************************************************
                                                 * Start Execution to insert Children Coaching Center in database
                                                 *****************************************************************/
                                                //Check if Children Coaching Center Exist or Not
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id']) && !empty($villageID) && !empty($panchayatID) && !empty($habitationID)) {
                                                    $coachingCenter = $this->OoscChildrenCoachingCenter->getCoachingCenterByName($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $villageID, $panchayatID, $habitationID, $sheetData[$i]['M']);
                                                    if (isset($coachingCenter) && !empty($coachingCenter)) {
                                                        $coachingCenterID = $coachingCenter['OoscChildrenCoachingCenter']['occc_id'];
                                                    } else {
                                                        //Get Last inserted ID for selected District, Block, Village, Panchayat and Tola to create New ID of Children Coaching Center
                                                        $lastCoachingCenter = $this->OoscChildrenCoachingCenter->getLastCoachingCenterIdByArea($district['OoscDistrict']['od_id']);
                                                        if (isset($lastCoachingCenter) && !empty($lastCoachingCenter)) {
                                                            $lastCoachingCenterID = (int) substr($lastCoachingCenter['OoscChildrenCoachingCenter']['occc_id'], 10);
                                                            $coachingCenterID = $lastCoachingCenterID + 1;
                                                            switch(strlen($coachingCenterID)) {
                                                                case 1:
                                                                    $coachingCenterID = '0' . $coachingCenterID;
                                                                    break;
                                                            }
                                                            $coachingCenterID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . substr($panchayatID, -2) . substr($villageID, -2) . substr($habitationID, -2) . $coachingCenterID;
                                                        } else {
                                                            //This is going to be first coaching center in selected Areas (District, Block, Panchayat, Village and Tola)
                                                            $coachingCenterID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . substr($panchayatID, -2) . substr($villageID, -2) . substr($habitationID, -2) . '01';
                                                        }
                                                        //Insert Coaching Center Details into database
                                                        $coaching_center_details = array();
                                                        $coaching_center_details['OoscChildrenCoachingCenter'] = array(
                                                            'occc_district_id' => $district['OoscDistrict']['od_id'],
                                                            'occc_block_id' => $block['OoscBlock']['ob_id'],
                                                            'occc_cluster_id' => NULL,
                                                            'occc_panchayat_id' => $panchayatID,
                                                            'occc_village_id' => $villageID,
                                                            'occc_habitation_id' => $habitationID,
                                                            'occc_id' => $coachingCenterID,
                                                            'occc_center_name' => ucwords($sheetData[$i]['M']),
                                                            'occc_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        $this->OoscChildrenCoachingCenter->create();
                                                        if ($this->OoscChildrenCoachingCenter->save($coaching_center_details)) {
                                                            $totalCoaching = $totalCoaching + 1; //Increment children coaching center insert count
                                                            //Insert and Update details in Language Table
                                                            if (isset($languages)) {
                                                                foreach ($languages as $language) {
                                                                    $languageDataExist = $this->OoscChildrenCoachingCenterDetail->checkRecordExists($coachingCenterID, $language['OoscLanguage']['ol_id']);
                                                                    $coaching_center_lang_details = array();
                                                                    $coaching_center_lang_details['OoscChildrenCoachingCenterDetail'] = array(
                                                                        'occcd_center_id' => $coachingCenterID,
                                                                        'occcd_language_id' => $language['OoscLanguage']['ol_id'],
                                                                        'occcd_center_name' => ucwords($sheetData[$i]['M'])
                                                                    );

                                                                    if ($languageDataExist) {
                                                                        //Update Details in language table
                                                                        $this->OoscChildrenCoachingCenterDetail->id = (int) $languageDataExist;
                                                                    } else {
                                                                        //Insert Details in language table
                                                                        $this->OoscChildrenCoachingCenterDetail->create();
                                                                    }
                                                                    $this->OoscChildrenCoachingCenterDetail->save($coaching_center_lang_details);
                                                                }
                                                            }
                                                            //Ends
                                                        } else {
                                                            $coachingCenterID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Coaching Center Insertion
                                                
                                                /*****************************************************************
                                                 * Start Execution to insert Women Coaching Center in database
                                                 *****************************************************************/
                                                //Check if Women Coaching Center Exist or Not
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id']) && !empty($villageID) && !empty($panchayatID) && !empty($habitationID)) {
                                                    $coachingCenter = $this->OoscWomenCoachingCenter->getCoachingCenterByName($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $villageID, $panchayatID, $habitationID, $sheetData[$i]['L']);
                                                    if (isset($coachingCenter) && !empty($coachingCenter)) {
                                                        $coachingCenterID = $coachingCenter['OoscWomenCoachingCenter']['owcc_id'];
                                                    } else {
                                                        //Get Last inserted ID for selected District, Block, Village, Panchayat and Tola to create New ID of Women Coaching Center
                                                        $lastCoachingCenter = $this->OoscWomenCoachingCenter->getLastCoachingCenterIdByArea($district['OoscDistrict']['od_id']);
                                                        if (isset($lastCoachingCenter) && !empty($lastCoachingCenter)) {
                                                            $lastCoachingCenterID = (int) substr($lastCoachingCenter['OoscWomenCoachingCenter']['owcc_id'], 10);
                                                            $coachingCenterID = $lastCoachingCenterID + 1;
                                                            switch(strlen($coachingCenterID)) {
                                                                case 1:
                                                                    $coachingCenterID = '0' . $coachingCenterID;
                                                                    break;
                                                            }
                                                            $coachingCenterID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . substr($panchayatID, -2) . substr($villageID, -2) . substr($habitationID, -2) . $coachingCenterID;
                                                        } else {
                                                            //This is going to be first coaching center in selected Areas (District, Block, Panchayat, Village and Tola)
                                                            $coachingCenterID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . substr($panchayatID, -2) . substr($villageID, -2) . substr($habitationID, -2) . '01';
                                                        }
                                                        //Insert Coaching Center Details into database
                                                        $coaching_center_details = array();
                                                        $coaching_center_details['OoscWomenCoachingCenter'] = array(
                                                            'owcc_district_id' => $district['OoscDistrict']['od_id'],
                                                            'owcc_block_id' => $block['OoscBlock']['ob_id'],
                                                            'owcc_cluster_id' => NULL,
                                                            'owcc_panchayat_id' => $panchayatID,
                                                            'owcc_village_id' => $villageID,
                                                            'owcc_habitation_id' => $habitationID,
                                                            'owcc_id' => $coachingCenterID,
                                                            'owcc_center_name' => ucwords($sheetData[$i]['L']),
                                                            'owcc_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        $this->OoscWomenCoachingCenter->create();
                                                        if ($this->OoscWomenCoachingCenter->save($coaching_center_details)) {
                                                            $totalKendra = $totalKendra + 1; //Increment women coaching center insert count
                                                            //Insert and Update details in Language Table
                                                            if (isset($languages)) {
                                                                foreach ($languages as $language) {
                                                                    $languageDataExist = $this->OoscWomenCoachingCenterDetail->checkRecordExists($coachingCenterID, $language['OoscLanguage']['ol_id']);
                                                                    $coaching_center_lang_details = array();
                                                                    $coaching_center_lang_details['OoscWomenCoachingCenterDetail'] = array(
                                                                        'owccd_center_id' => $coachingCenterID,
                                                                        'owccd_language_id' => $language['OoscLanguage']['ol_id'],
                                                                        'owccd_center_name' => ucwords($sheetData[$i]['L'])
                                                                    );

                                                                    if ($languageDataExist) {
                                                                        //Update Details in language table
                                                                        $this->OoscWomenCoachingCenterDetail->id = (int) $languageDataExist;
                                                                    } else {
                                                                        //Insert Details in language table
                                                                        $this->OoscWomenCoachingCenterDetail->create();
                                                                    }
                                                                    $this->OoscWomenCoachingCenterDetail->save($coaching_center_lang_details);
                                                                }
                                                            }
                                                            //Ends
                                                        } else {
                                                            $coachingCenterID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Coaching Center Insertion
                                                
                                                /*****************************************************************
                                                 * Start Execution to insert Users in database
                                                 *****************************************************************/
                                                if (!empty($district['OoscDistrict']['od_id']) && !empty($block['OoscBlock']['ob_id']) && !empty($villageID) && !empty($panchayatID) && !empty($habitationID)) {
                                                    //Check if Users Exist or Not
                                                    $user = $this->OoscUser->getUserByNameAndArea($district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], $villageID, $panchayatID, $habitationID, $sheetData[$i]['A'], $sheetData[$i]['B'], $sheetData[$i]['E']);
                                                    if (isset($user) && !empty($user)) {
                                                        //Nothing to Do
                                                    } else {
                                                        //Get Last inserted ID for selected District to create New ID of User
                                                        $lastUser = $this->OoscUserArea->getLastUserIdByDistrict($district['OoscDistrict']['od_id']);
                                                        if (isset($lastUser) && !empty($lastUser)) {
                                                            //Get User details
                                                            $user = $this->OoscUser->getUser($lastUser['OoscUserArea']['oua_user_id']);
                                                            $userID = (int) substr($user['OoscUser']['ou_user_name'], 4);
                                                            $userID = $userID + 1;
                                                            switch(strlen($userID)) {
                                                                case 1:
                                                                    $userID = '00' . $userID;
                                                                    break;
                                                                case 2:
                                                                    $userID = '0' . $userID;
                                                                    break;
                                                            }
                                                            $userID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . $userID;
                                                        } else {
                                                            //This is going to be first user in selected District
                                                            $userID = substr($district['OoscDistrict']['od_id'], -2) . substr($block['OoscBlock']['ob_id'], -2) . '001';
                                                        }
                                                        //Insert User Details into database
                                                        $user_details = array();
                                                        $user_details['OoscUser'] = array(
                                                            'ou_user_type_id' => '3', //3 for Shiksha Sevak
                                                            'ou_user_first_name' => ucwords($sheetData[$i]['A']),
                                                            'ou_user_last_name' => '',
                                                            'ou_user_name' => $userID,
                                                            'ou_user_unique_code' => $userID,
                                                            'ou_email_id' => NULL,
                                                            'ou_password' => Security::hash('Oosc@123', 'blowfish', false), //Default Password - Oosc@123
                                                            'ou_user_contact_no' => $sheetData[$i]['C'],
                                                            'ou_user_religion' => NULL,
                                                            'ou_dob' => date("Y-m-d", strtotime($sheetData[$i]['C'])),
                                                            'ou_gender' => $sheetData[$i]['D'],
                                                            'ou_father_husband_name' => $sheetData[$i]['E'],
                                                            'ou_caste' => $sheetData[$i]['F'],
                                                            'ou_post' => $sheetData[$i]['K'],
                                                            'ou_date_added' => date("Y-m-d H:i:s")
                                                        );
                                                        $this->OoscUser->create();
                                                        if ($this->OoscUser->save($user_details)) {
                                                            $totalUser = $totalUser + 1; //Increment user insert count
                                                            // Get last insered id 
                                                            $user_id = $this->OoscUser->id;
                                                            $this->OoscUserArea->insertUserAreaDetails($user_id, $district['OoscDistrict']['od_id'], $block['OoscBlock']['ob_id'], '', $panchayatID, $villageID, $habitationID);
                                                        } else {
                                                            $userID = '';
                                                        }
                                                    }
                                                }
                                                //Ends Users Insertion
                                            }
                                        }
                                        //sleep(1); //To avoid duplicate records or overwriting of record IDs
                                    }
                                }
                                $this->set("success", true);
                                $this->set("totalVillage", $totalVillage);
                                $this->set("totalPanchayat", $totalPanchayat);
                                $this->set("totalHabitation", $totalHabitation);
                                $this->set("totalCoaching", $totalCoaching);
                                $this->set("totalKendra", $totalKendra);
                                $this->set("totalUser", $totalUser);
                                //Ends
                            } else {
                                //Throw error of wrong headers in Excel
                                $error = true;
                                $wrongHeaderErrorMsg = 'Uploaded sheet contains wrong headers!';
                            }
                            $this->set("wrongHeaderErrorMsg", $wrongHeaderErrorMsg);
                        }
                        $this->set("error", $error);
                        
                        if ($error) {
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Excel has invalid data.', NULL, NULL);
                            //parent::_flash($error_msg, 'danger');
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Excel imported successfully.', NULL, NULL);
                            //parent::_flash('success message here', 'success');
                        }
                        
                        unlink($uploaded_file_path); //Delete the uploaded file
                    }
                } else {
                    $file_upload_error = $this->Message->getMessage("1090", false);
                    $validated = false;
                }
            }
            $this->set('file_upload_error', $file_upload_error);
        } else {
            parent::showNoAccess();
        }
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: dataApproval
     * PURPOSE: This function will list the details of household and provide functionality to approve/dissapprove the details. It will also add notification for the same in surveyor.
     * PARAMETERS:
     *  1. user_id - Id of the User for which we want to fetch the notification
     *  2. mark_type - if need to mark all notifications as read OR not if need to mark any particular
     *  3. notification_id - Id of oosc_notification_alerts table
     * RETURN VALUES:
     *   1. Array of result
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 09-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function dataApproval() {
        // Access permission
        $access_permission = false;
        // Check permission to add Household
        if (parent::checkPermission('data_approval')) {
            $access_permission = true;
        }
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
            array("title" => "Household Details", "url" => Router::url(array("controller" => "survey", "action" => "householdList"))),
            array("title" => "Data Approval", "url" => Router::url(array("controller" => "survey", "action" => "dataApproval"))),
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Data Approval");
        
        if ($access_permission) {
            $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails('', '', $this->params->pass[0]);
            $this->set("survey_details", $survey_details);

            if(count($survey_details) > 0) {
                //Fetching total children in a household
                //BOC - Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020
                $total_childrens = $survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'];
                //BOC - Code Commented by Arihant Jain as not needed in OOSC Gujarat - on 23-Dec-2020
                //$total_childrens = $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'];
                $this->set("total_childrens", $total_childrens);
                $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails('', $this->params->pass[0]);
                
                //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                if(isset($children_details) && !empty($children_details)){
                        foreach($children_details as $childrenKey => $children_data){
                                $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                        }
                }
                //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                
                $this->set("children_details", $children_details);
				//EOC - Total OOSC Count changes added by Harsh Agarwal on 23-Nov-2020
				
                $language_id = 1;
                //Children Marital Status Values
                $cc_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'marital_status');
                $this->set("cc_marital_status", $cc_marital_status);
                //Children Engaged To Work Values
                $cc_engaged_work = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'is_child_engaged_in_work');
                $this->set("cc_engaged_work", $cc_engaged_work);
                //Children Education Status Values
                $cc_education_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'education_status');
                $this->set("cc_education_status", $cc_education_status);
                //Children Educational Institute Values
                $cc_education_institute = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'type_of_educational_institution');
                $this->set("cc_education_institute", $cc_education_institute);
                //Children Reason Values
                $cc_reason = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
                $this->set("cc_reason", $cc_reason);
                //Aadhar Status
                $cc_aadhar_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'aadhar_status');
                $this->set("cc_aadhar_status", $cc_aadhar_status);
                //Aadhar Verification Source
                $cc_dob_verification_source = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'dob_verification_source');
                $this->set("cc_dob_verification_source", $cc_dob_verification_source);
                //Transport Mode
                $cc_transport_mode = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'transport_mode');
                $this->set("cc_transport_mode", $cc_transport_mode);
                //Disability Type
                $cc_disability_type = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'disability_type');
                $this->set("cc_disability_type", $cc_disability_type);
                //Difficulty
                $cc_difficulty = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'difficulty');
                $this->set("cc_difficulty", $cc_difficulty);
                //Class
                $cc_class = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'class');
                $this->set("cc_class", $cc_class);
                //Child Status
                $cc_child_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'child_status');
                $this->set("cc_child_status", $cc_child_status);
                
                $cc_covid_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'covid_status');
                $this->set("cc_covid_status", $cc_covid_status);
                
                //Enroll Planning
                $pi_enrol_plan = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'planningInformation', 'enrol_plan');
                $this->set("pi_enrol_plan", $pi_enrol_plan);
                
                //Disapproval Reasons
                $cc_disapproval_reasons = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'formDisapprovalReason', 'disapproval_reason');
                $this->set("cc_disapproval_reasons", $cc_disapproval_reasons);
                
                //BOC: Added by Arihant Jain on 28-December-2020 to get all options of surveyor designation
                $hh_surveyor_designation = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'surveyor_designation');
                $this->set("hh_surveyor_designation", $hh_surveyor_designation);
                //EOC: Added by Arihant Jain on 28-December-2020 to get all options of surveyor designation
                
                $district_details = $this->OoscDistrict->getAll();
                $this->set('district_details', $district_details);

                $language_id = 1; //Set for the english language.
                //Household Marital Status Values
                $hh_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'marital_status');
                $this->set("hh_marital_status", $hh_marital_status);
                //Household Religion Values
                $hh_religion = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'religion');
                $this->set("hh_religion", $hh_religion);
                //Household Social Group Values
                $hh_social_group = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'social_group');
                $this->set("hh_social_group", $hh_social_group);
                //Household Main Occupation Values
                $hh_main_occupation = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'main_occupation');
                $this->set("hh_main_occupation", $hh_main_occupation);

                //BOC: Made changes to fetch the "Migration Category" and "State Migration" from database, so that we can show it on the "Add/Edit Household" page. By Akash Roshan On 06-November-2020 PM ID: 119819
                //Migration Category
                $hh_migration_categories = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'migration_category');
                $this->set("hh_migration_categories", $hh_migration_categories);

                //State Migration
                $hh_states = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'state');
                $this->set("hh_states", $hh_states);
                //EOC: Made changes to fetch the "Migration Category" and "State Family Migrated" from database, so that we can show it on the "Add/Edit Household" page. By Akash Roshan On 06-November-2020 PM ID: 119819

                //Household Where Migrated Values
                $hh_where_migrated = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'where_they_migrated');
                $this->set("hh_where_migrated", $hh_where_migrated);
                //Household Who Migrated Values
                $hh_who_migrated = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'householdInformation', 'who_migrated');
                $this->set("hh_who_migrated", $hh_who_migrated);

                //Children Marital Status Values
                $cc_marital_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'marital_status');
                $this->set("cc_marital_status", $cc_marital_status);
                //Children Engaged To Work Values
                $cc_engaged_work = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'is_child_engaged_in_work');
                $this->set("cc_engaged_work", $cc_engaged_work);
                //Children Education Status Values
                $cc_education_status = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'education_status');
                $this->set("cc_education_status", $cc_education_status);
                //Children Educational Institute Values
                $cc_education_institute = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'type_of_educational_institution');
                $this->set("cc_education_institute", $cc_education_institute);
                //Children Reason Values
                $cc_reason = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'reason_for_not_being_in_school');
                $this->set("cc_reason", $cc_reason);


                // Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($survey_details['OoscHouseholdTempDetail']['ohd_district_id']);
                $this->set('block_details', $block_details);

                //BOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                //Cluster
                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_block_id'])) {
                    //Clusters
                    $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($survey_details['OoscHouseholdTempDetail']['ohd_block_id']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayat
                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id'])) {
                    //Panchayat
                    $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //EOC: Setting values of cluster and Panchayat in the filter dropdown. By Akash Roshan On 05-November-2020 PM ID: 119819
                //Village
                //BOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819
                // Get All Villages From DB Table
                $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']);
                $this->set('village_details', $village_details);
                //EOC: Made changes to fetch the village dropdown details if panchayat is selected. By Akash Roshan On 05-November-2020 PM ID: 119819

                // Get All Tolas From DB Table
                $habitation_details = $this->OoscHabitation->getAll($survey_details['OoscHouseholdTempDetail']['ohd_village_id']);
                $this->set('habitation_details', $habitation_details);
                
                //BOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
                //Fetch the dise code and school name by the user id.
                $school_details = $this->OoscUser->getSchoolDetailsBySurveyorId($survey_details['OoscHouseholdTempDetail']['ohd_user_id']);
                $school_name = $school_code = '';
                if(count($school_details) > 0) {
                    $school_name = $school_details[0]['OoscDiseCode']['odc_school_name'];
                    $school_code = $school_details[0]['OoscDiseCode']['odc_dise_code'];
                }
                $this->set('school_name', $school_name);
                $this->set('school_code', $school_code);
                //EOC: To fetch the dise code and school name by the surveyor user Id. By Akash On 26-Nov-2020
            } else {
                //set error message.
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    /* End:
     * Function Name: dataApproval
     * PM ID: 119820
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: approvalAndSendNotification
     * PURPOSE: This function will approve/disapprove the survey data and send notification to the surveyor.
     * PARAMETERS:
     *  1. surveyId - Id of the User for which we want to fetch the notification
     *  2. is_approve - 2- Approval, 3 - Disapproval
     *  3. disapprove_reason
     * RETURN VALUES:
     *   1. success/error
     * CALLED FROM:
     *   1. \app\View\Survey\data_approval.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 10-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function approvalAndSendNotification() {
        // Check permission to add Household
        if (parent::checkPermission('data_approval')) {
            $access_permission = true;
        }
        if (isset($this->request->data) && !empty($this->request->data) && isset($this->request->data['surveyId']) && !empty($this->request->data['surveyId'])) {
            $surveyId = isset($this->request->data['surveyId']) ? $this->request->data['surveyId'] : '';
            $is_approve = isset($this->request->data['is_approve']) ? $this->request->data['is_approve'] : 2;//2 for approved
            $disapprove_reason = isset($this->request->data['disapprove_reason']) ? $this->request->data['disapprove_reason'] : '';
            
            //Fetching the survery details to get the surveyor user id so that we can save the notification .
            $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails('', '', $surveyId);
            if(count($survey_details) > 0) {
                $household_code = $survey_details['OoscHouseholdTempDetail']['ohd_household_code'];
                
                //BOC: To mark the survey details as approved. 
                if($is_approve == 2) {
                    //To mark "approved" the survey details and store the notification for the surveyor.
                    $notification = $this->OoscNotification->getNotification('1002');
                    if(count($notification) > 0) {
                        $notification_message = sprintf($notification['OoscNotification']['on_notification_content'], $household_code, $disapprove_reason);//Fetching notification
                        $is_important = $notification['OoscNotification']['on_is_important'];//Fetching if notification is important.
                        
                        //It will mark the survey as Disapproved.
                        $this->OoscHouseholdTempDetail->dataApproval($surveyId, $is_approve, '');//It will mark the survey as approved.
                        
                        //Saving the notification alert message for the surveyor.
                        $this->OoscNotificationAlert->saveNotificationAlert($is_important, array($survey_details['OoscHouseholdTempDetail']['ohd_user_id']), '', $notification_message);
                        
                        //Showing success message
                        $this->_flash($notification_message, "success");
                        die('success');
                    } else {
                        die('error');
                    }
                }
                //EOC: To mark the survey details as approved.
                else if ($is_approve == 3 && $disapprove_reason != '') {
                    //To mark "disapproved" the survey details and store the notification for the surveyor.
                    $notification = $this->OoscNotification->getNotification('1003');
                    if(count($notification) > 0) {
                        $notification_message = sprintf($notification['OoscNotification']['on_notification_content'], $household_code, $disapprove_reason);//Fetching notification
                        $is_important = $notification['OoscNotification']['on_is_important'];//Fetching if notification is important.
                        
                        //It will mark the survey as Disapproved.
                        $this->OoscHouseholdTempDetail->dataApproval($surveyId, $is_approve, $disapprove_reason);
                        
                        //Saving the notification alert message for the surveyor.
                        $this->OoscNotificationAlert->saveNotificationAlert($is_important, array($survey_details['OoscHouseholdTempDetail']['ohd_user_id']), '', $notification_message);
                        
                        //Showing success message
                        $this->_flash($notification_message, "success");
                        die('success');
                    } else {
                        die('error');
                    }
                } else {
                    die('error');
                }
            }
        }
    }
    /* End:
     * Function Name: approvalAndSendNotification
     * PM ID: 119820
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetailsByDiseCodeAndUserType
     * Purpose: This function will fetch the school details by dise code and used to populate the school name by AJAX in the enrolment form.
     * Description:
     *  1. Need to fetch the school name if any surveyor present for the dise code.
     *  2. We will fetch the school name with the extra condition of user type.
     *  3. We will return error messages for the reason school name were not returning.
     * RETURN VALUES:
     *   School Name.
     * CALLED FROM:
     *  1. \app\View\Survey\add_household.ctp
     *  2. \View\Survey\add_enrolment_information.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 26-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetailsByDiseCodeAndUserType() {
        $return_result = array();
        $return_result['success']['message'] = $return_result['error']['message'] = '';
        $return_result['success']['school_name'] = '';
        
        if (isset($this->request->data['diseCode']) && !empty($this->request->data['diseCode']) && isset($this->request->data['user_id']) && !empty($this->request->data['user_id']) && isset($this->request->data['user_type_id']) && !empty($this->request->data['user_type_id']) && isset($this->request->data['selected_village_id']) && !empty($this->request->data['selected_village_id'])) {
            //First checking if any surveyor is present for the requested dise code.
            $is_school_surveyor = $this->OoscUser->getUserByUserName($this->request->data['diseCode']);
            if(count($is_school_surveyor) > 0 && $is_school_surveyor['OoscUser']['ou_user_type_id'] == '8') {
                //Validated that there are some surveyor user for the passed school code.
                
                //Now, fetching the area details of passed user id, so that we will return school name if it is in the area of passed user id.
                $userDetails = $this->OoscUser->getUser($this->request->data['user_id']);
                if(count($userDetails) > 0 && isset($userDetails['OoscUserArea'])) {
                    $extra_condition = array();
                
                    //for the surveyor and planner user, fetching the mapped dise code id.
                    if(in_array($this->request->data['user_type_id'], array('7', '8'))) {
                        //Fetching the condition of school details.
                        $extra_condition = array('OoscDiseCode.odc_id' => $userDetails['OoscUserArea']['oua_dise_code_id']);

                    }
                    //Monitoring and Cluster both officer will be mapped to cluster, so fetching school name if passsed dise code is in the cluster.
                    else if(in_array($this->request->data['user_type_id'], array('5', '6'))) {
                        $extra_condition = array('OoscDiseCode.odc_cluster_id' => $userDetails['OoscUserArea']['oua_cluster_id']);
                    }
                    //For the block users, fetching school name if dise code is in the block.
                    else if($this->request->data['user_type_id'] == '4') {
                        $extra_condition = array('OoscDiseCode.odc_block_id' => $userDetails['OoscUserArea']['oua_block_id']);
                    }
                    //For the district users, fetching school name if dise code is in the district.
                    else if($this->request->data['user_type_id'] == '3') {
                        $extra_condition = array('OoscDiseCode.odc_district_id' => $userDetails['OoscUserArea']['oua_district_id']);
                    }
                    //adding condition of selected village so that school name will be fetched if it is in the village.
                    $extra_condition[] = array('OoscDiseCodeToVillage.odctv_village_id' => $this->request->data['selected_village_id']);
                    //Fetching the school details by the passed dise code and user based condition.
                    $school_details = $this->OoscDiseCode->getSchoolDetailsByDiseCode($this->request->data['diseCode'], $extra_condition);
                    if(count($school_details) > 0) {
                        $return_result['success']['message'] = 'success';
                        $return_result['success']['school_name'] = $school_details[0]['OoscDiseCode']['odc_school_name'];
                    } else {
                        $return_result['error']['message'] = 'Invalid School Code!';
                    }
                } else {
                    $return_result['error']['message'] = 'User Details not found!';
                }
            } else {
                $return_result['error']['message'] = 'No Surveyor User Found for the School Code!';
            }
        } else if (isset($this->request->data['diseCode']) && !empty($this->request->data['special_training_center']) && $this->request->data['special_training_center'] == '1') {
            $extra_condition = array('OoscDiseCode.odc_school_special_training_center !=' => 241);//except 241 other values are for the special training.
            $school_details = $this->OoscDiseCode->getSchoolDetailsByDiseCode($this->request->data['diseCode'], $extra_condition);
            if(count($school_details) > 0) {
                $return_result['success']['message'] = 'success';
                $return_result['success']['school_name'] = $school_details[0]['OoscDiseCode']['odc_school_name'];
            } else {
                $return_result['error']['message'] = 'Invalid School Code!';
            }
        } else if (isset($this->request->data['diseCode']) && !empty($this->request->data['diseCode'])) {
            $school_details = $this->OoscDiseCode->getSchoolDetailsByDiseCode($this->request->data['diseCode']);
            if(count($school_details) > 0) {
                $return_result['success']['message'] = 'success';
                $return_result['success']['school_name'] = $school_details[0]['OoscDiseCode']['odc_school_name'];
            } else {
                $return_result['error']['message'] = 'Invalid School Code!';
            }
        } else {
            $return_result['error']['message'] = 'Details not found.';
        }
        echo json_encode($return_result);
        die;
    }
    /* End:
     * Function Name: getSchoolDetailsByDiseCodeAndUserType
     * PM ID: 119823
     */
     ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetailsByDiseCode
     * Purpose: This function will fetch the school details by dise code and used to populate the school name by AJAX in the enrolment form.
     * RETURN VALUES:
     *   Array of school details.
     * CALLED FROM:
     *   \View\Survey\add_enrolment_information.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 24-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetailsByDiseCode() {
        $school_name = '';
        if (isset($this->request->data['diseCode']) && !empty($this->request->data['diseCode'])) {
            $school_details = $this->OoscDiseCode->getSchoolDetailsByDiseCode($this->request->data['diseCode']);
            if(count($school_details) > 0) {
                $school_name = $school_details[0]['OoscDiseCode']['odc_school_name'];
            }
        }
        echo $school_name;
        die;
    }
    /* End:
     * Function Name: getSchoolDetailsByDiseCode
     * PM ID: 119823
     */
    
    // Function to show Dise Code list
    public function specialTrainingCenterList() {
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Children', 'url' => Router::url(array("controller" => 'survey', 'action' => 'childrenList')))
        );
        $this->set('buttons', $buttons);

        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Survey", "url" => Router::url(array("controller" => "survey", "action" => "specialTrainingCenterList"))),
            array("title" => "Special Training Center Details", "url" => Router::url(array("controller" => "survey", "action" => "specialTrainingCenterList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Special Training Center List");
        
        //Access permission variable
        $access_permission = false;
        if (parent::checkPermission('special_training_center_list')) {
            $access_permission = true;
        }
        if ($access_permission) {
            //BOC: Get Dropdown Content for the "Is School a Special Training Center". By Akash Roshan On 19-November-2020 PM ID: 119823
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
            //EOC: Get Dropdown Content for the "Is School a Special Training Center". By Akash Roshan On 19-November-2020 PM ID: 119823
            
            $conditions = array();

            // set controller and params
            $this->set('controller', 'survey');
            $this->set('params', 'specialTrainingCenterList');

            $show_district_filter = true;
            $search = false;
            $disecode_search_details = array();
            $disecode_search_details['OoscDiseCode'] = array(
                'search_term' => '',
                'district' => '',
                'assembly' => '',
                'block' => '',
                'cluster' => '',
                'panchayat' => '',
                'village' => '',
                'status' => ''
            );

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            $this->set('show_district_filter', $show_district_filter);

            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $disecode_search_details['OoscDiseCode'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                        //BOC: Added the parameter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                        'assembly' => isset($post_data['assembly']) ? $post_data['assembly'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : 0,
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : 0,
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : 0,
                        'village' => isset($post_data['village']) ? $post_data['village'] : 0,
                        //EOC: Added the parameter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'odc_dise_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'odc_school_name LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['odc_district_id'] = $post_data['district'];
                    }
                    //BOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                    //Conditions for Assembly
                    if (isset($post_data['assembly']) && $post_data['assembly']) {
                        $search = true;
                        $conditions['odc_assembly_id'] = $post_data['assembly'];
                    }

                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['odc_block_id'] = $post_data['block'];
                    }

                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['odc_cluster_id'] = $post_data['cluster'];
                    }

                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && $post_data['panchayat']) {
                        $search = true;
                        $conditions['odc_panchayat_id'] = $post_data['panchayat'];
                    }

                    //Conditions for Village
                    if (isset($post_data['village']) && $post_data['village']) {
                        $search = true;
                        //$conditions['OoscDiseCodeToVillage.odctv_village_id'] = $post_data['village'];//use it if page become slow due to FIND_IN_SET()
                        $conditions[] = array('FIND_IN_SET('.$post_data['village'].', `odc_village_id`) > 0');//Added this condtion so that all the mapped villages will show on the listing page while applying filters.
                    }
                    //EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['odc_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('disecode_list_search_details')) {
                        $this->Session->delete('disecode_list_search_details');
                    }
                    if ($this->Session->check('disecode_list_search_details_conditions')) {
                        $this->Session->delete('disecode_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('disecode_list_search_details')) {
                        $this->Session->delete('disecode_list_search_details');
                    }
                    if ($this->Session->check('disecode_list_search_details_conditions')) {
                        $this->Session->delete('disecode_list_search_details_conditions');
                    }
                }
            }

            // Conditions for District ID
            if (isset($district_id) && !empty($district_id)) {
                $conditions['odc_district_id'] = $district_id;
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('disecode_list_search_details', $disecode_search_details);
                $this->Session->write('disecode_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('disecode_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('disecode_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }
            
            //BOC: Preparing condition so that school details will show according to the user type.
            //Get User details
            $user_id = $this->Auth->user('ou_id');
            $user_type_id = $this->Auth->user('ou_user_type_id');
            
            //Now, fetching the area details of passed user id, so that we will return school name if it is in the area of passed user id.
            $extra_area_based_condition = array();
            $userDetails = $this->OoscUser->getUser($user_id);
            if(count($userDetails) > 0 && isset($userDetails['OoscUserArea'])) {
                
                //for the surveyor and planner user, fetching the mapped dise code id.
                if(in_array($user_type_id, array('7', '8'))) {
                    //Fetching the condition of school details.
                    $extra_area_based_condition = array('OoscDiseCode.odc_id' => $userDetails['OoscUserArea']['oua_dise_code_id']);

                }
                //Monitoring and Cluster both officer will be mapped to cluster, so fetching school name if passsed dise code is in the cluster.
                else if(in_array($user_type_id, array('5', '6'))) {
                    $extra_area_based_condition = array('OoscDiseCode.odc_cluster_id' => $userDetails['OoscUserArea']['oua_cluster_id']);
                }
                //For the block users, fetching school name if dise code is in the block.
                else if($user_type_id == '4') {
                    $extra_area_based_condition = array('OoscDiseCode.odc_block_id' => $userDetails['OoscUserArea']['oua_block_id']);
                }
                //For the district users, fetching school name if dise code is in the district.
                else if($user_type_id == '3') {
                    $extra_area_based_condition = array('OoscDiseCode.odc_district_id' => $userDetails['OoscUserArea']['oua_district_id']);
                }
            }
            //EOC: Preparing condition so that school details will show according to the user type.
            
            // Paginate in descending order
            $this->paginate['order'] = array('odc_id' => 'desc');
            //Added condition and group by to fetch the group of unique villages mapped to school. By Akash
            $this->paginate['conditions'][] = array('ovd_language_id = 1',  'opd_language_id = 1',  'ocd_language_id = 1',  'obd_language_id = 1',  'oad_language_id  = 1',  'odd_language_id  = 1');
            //Adding condition to fetch only special tranining centers.
            $this->paginate['conditions'][] = array('OoscDiseCode.odc_school_special_training_center !=' => 241);//except 241 other values are for the special training.
            
            //BOC: Adding the area based condition based on logged in user, so that it will list only those schools which are in the area of user.
            if(count($extra_area_based_condition) > 0) {
                $this->paginate['conditions'][] = $extra_area_based_condition;
            }
            //EOC: Adding the area based condition based on logged in user, so that it will list only those schools which are in the area of user.
            
            $this->paginate['group'] = array('odc_id, ovd_language_id, opd_language_id, ocd_language_id, obd_language_id, oad_language_id, odd_language_id');
            $this->paginate['fields'] = array('OoscDiseCode.*','OoscDiseCodeToVillage.*', 'group_concat(OoscVillage.ov_village_name) as all_villages', 'OoscVillage.*', 'OoscPanchayat.*', 'OoscCluster.*', 'OoscBlock.*', 'OoscAssembly.*', 'OoscDistrict.*');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscDiseCode');
            
            
            
            if ($this->Session->check('disecode_list_search_details')) {
                $this->set('disecode_search_details', $this->Session->read('disecode_list_search_details'));

                //Fetching the area filter details from the database.
                //Assembly
                $assembly_details = $this->OoscAssembly->getAll($this->Session->read('disecode_list_search_details')['OoscDiseCode']['district']);
                $this->set('assembly_details', $assembly_details);

                //Block
                $block_details = $this->OoscBlock->getBlockByAssemblyDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['assembly']);
                $this->set('block_details', $block_details);

                //Cluster
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block'])) {
                    //Clusters
                    $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayat
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['cluster']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['cluster'])) {
                    //Panchayat
                    $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['cluster']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //Village
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['panchayat']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['panchayat'])) {
                    $extra_condition = array();
                    if (isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }

                    //Village
                    $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['panchayat'], '', $extra_condition);
                    $this->set('village_details', $village_details);
                }
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('disecode_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('disecode_search_details', $disecode_search_details);
            }

            if (isset($query) && !empty($query)) {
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
    
//    public function getEnrolmentOptions(){
//        
//        $request = $this->request->data;
//        $age = isset($request['age'])? $request['age'] : '';
//        
//        $response = array(
//            'enrolmentOptions' => ''
//        );
//        
//        $enrolmentDropdownHtml = '<option value="">Select Enrolment Status</option>';
//        $language_id = 1; //Set for the english language.
//        $pi_enrol_plan = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'planningInformation', 'enrol_plan');
//        if (isset($pi_enrol_plan) && !empty($pi_enrol_plan)) {
//            foreach ($pi_enrol_plan as $enrol_plan) {
//                if(isset($age) && $age >= 3 && $age <= 5 ){
//                    if($enrol_plan['OoscDropdownContent']['odrc_id'] == '253'){
//                        $enrolmentDropdownHtml .= '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }else if(isset($age) && $age >= 6 && $age <= 10 ){
//                    if($enrol_plan['OoscDropdownContent']['odrc_id'] != '255' && $enrol_plan['OoscDropdownContent']['odrc_id'] != '256'){
//                        $enrolmentDropdownHtml .= '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }else if(isset($age) && $age >= 11){
//                    if($enrol_plan['OoscDropdownContent']['odrc_id'] != '257'){
//                        $enrolmentDropdownHtml .= '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }else{
//                    $enrolmentDropdownHtml .= '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
//                }
//            }
//        }
//        
//        $response['enrolmentOptions'] = $enrolmentDropdownHtml;
//        echo json_encode($response);
//        die;
//    }
    
//    public function getEnrolmentClasses(){
//        
//        $request = $this->request->data;
//        $enrolment_status = isset($request['enrolment_status'])? $request['enrolment_status'] : '';
//        
//        $response = array(
//            'enrolmentClasses' => ''
//        );
//        
//        $enrolmentClassDropdownHtml = '<option value="">Select Class</option>';
//        $language_id = 1; //Set for the english language.
//        $ei_enrol_class = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'enrolmentInformation', 'enrol_class');
//        if (isset($ei_enrol_class) && !empty($ei_enrol_class)) {
//            foreach ($ei_enrol_class as $enrol_class) {
//                //5-Enrolment in Samarth Residential school
//                if(isset($enrolment_status) && $enrolment_status == '271'){
//                    //allow 1st to 8th
//                    if(in_array($enrol_class['OoscDropdownContent']['odrc_id'], array('283','284','285','286','287','288','289','290'))){
//                        $enrolmentClassDropdownHtml .= '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }
//                //3-Enrolment in KGBV and 4-Enrolment in JBAB
//                else if(isset($enrolment_status) && ($enrolment_status == '269' || $enrolment_status == '270')){
//                    //allow 6th to 12th
//                    if(in_array($enrol_class['OoscDropdownContent']['odrc_id'], array('288','289','290','291','292','293', '339'))){
//                        $enrolmentClassDropdownHtml .= '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }
//                //1-Enrolment in Anganwari/ Shishu Sadan
//                else if(isset($enrolment_status) && $enrolment_status == '267'){
//                    //allow only Pre Nursery
//                    if($enrol_class['OoscDropdownContent']['odrc_id'] == '282'){
//                        $enrolmentClassDropdownHtml .= '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
//                    }
//                }
//                else{
//                    $enrolmentClassDropdownHtml .= '<option value="' . $enrol_class['OoscDropdownContent']['odrc_id'] . '">' . $enrol_class['OoscDropdownValue']['odv_value'] . '</option>';
//                }
//            }
//        }
//        
//        $response['enrolmentClasses'] = $enrolmentClassDropdownHtml;
//        echo json_encode($response);
//        die;
//    }
    
    public function getSourceDobOptions(){
        
        $request = $this->request->data;
        $selected_adhar_option = isset($request['selected_adhar_option'])? $request['selected_adhar_option'] : '';
        
        $response = array(
            'sourceDobOptions' => ''
        );
        
        $sourceDobDropdownHtml = '<option value="">Select</option>';
        $language_id = 1; //Set for the english language.
        $cc_dob_verification_source = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'childInformation', 'dob_verification_source');
        if (isset($cc_dob_verification_source) && !empty($cc_dob_verification_source)) {
            foreach ($cc_dob_verification_source as $dob_verification_source) {
                if ($selected_adhar_option == '160' || $selected_adhar_option == '161' || $selected_adhar_option == '162') {
                    if($dob_verification_source['OoscDropdownContent']['odrc_id'] != '163'){
                        $sourceDobDropdownHtml .= '<option value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                    }
                }else{
                    $sourceDobDropdownHtml .= '<option value="'.$dob_verification_source['OoscDropdownContent']['odrc_id'].'">'.$dob_verification_source['OoscDropdownValue']['odv_value'].'</option>';
                }
            }
        }
        
        $response['sourceDobOptions'] = $sourceDobDropdownHtml;
        echo json_encode($response);
        die;
    }    
    
}
?>
