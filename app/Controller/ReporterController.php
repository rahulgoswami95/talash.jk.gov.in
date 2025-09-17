<?php

class ReporterController extends AppController {
    
    // Models uses
    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscDiseCode', 'OoscHouseholdTempDetail', 'OoscDropdownContent', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert', 'OoscTrainingCenterMonitoringDetail', 'OoscConfigureData', 'OoscAssembly', 'OoscDiseCodeToVillage', 'OoscChildByReporterTempDetails', 'OoscMessage');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    public $components = array('Security');
    
    //specify the functions which can be executed without login
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('chooseOptions', 'reportChild', 'trackChild', 'trackChildResponse', 'checkChild');
        
        //functions which are preverted from the CSRF token check (Added by Arihant Jain on 18-Sep-2021 PM ID: 124581)
        //added the functions 'reportChild' and 'trackChild' to bypass csrf check. By Saurav Choudhary on 19-Jan-2022. Task #127064
        $this->Security->unlockedActions = array('chooseOptions', 'checkChild', 'trackChildResponse', 'reportChild', 'trackChild');
    }

    /*
     * Function to render the index page, to choose b/w report a child and track a child
     */

    public function chooseOptions() {
        $this->layout = "reporter_layout";
    }

    /*
     * Function to check if the child already exists in our system or not
     */

    public function checkChild() {
        
        $response = '';
        // To check request data
        if (isset($this->request->data) && !empty($this->request->data)) {
            
            $current_survey_year = $this->OoscConfigureData->getValueByKey('survey_year');
            $child_name = !empty($this->request->data['childName']) ? trim($this->request->data['childName']) : '';
            $father_name = !empty($this->request->data['household_father_name']) ? trim($this->request->data['household_father_name']) : '';
            $gender = !empty($this->request->data['childgender']) ? trim($this->request->data['childgender']) : '';
            $age = !empty($this->request->data['childAge']) ? trim($this->request->data['childAge']) : '';
            $district_id = !empty($this->request->data['district_id']) ? trim($this->request->data['district_id']) : '';
            $block_id = !empty($this->request->data['block']) ? trim($this->request->data['block']) : '';
            $village_id = !empty($this->request->data['village']) ? trim($this->request->data['village']) : '';
            //get child details from children_temp_details table if exists
            $child_from_children_temp_details_table = $this->OoscChildrenTempDetail->getChildByParams('count', $current_survey_year, $child_name, $father_name, $gender, $age, $district_id, $block_id, $village_id);
            //get child details from child_by_reporter table if exists
            $child_from_reporter_temp_details_table = $this->OoscChildByReporterTempDetails->getChildByParamsFromReporter('count', $current_survey_year, $child_name, $father_name, $gender, $age, $district_id, $block_id, $village_id);
            //if the child details match in child_by_reporter or children_temp_details table, mark response as 'duplicate'
            if (($child_from_children_temp_details_table != '' && is_numeric($child_from_children_temp_details_table) && $child_from_children_temp_details_table > 0) || ($child_from_reporter_temp_details_table != '' && is_numeric($child_from_reporter_temp_details_table) && $child_from_reporter_temp_details_table > 0)) {
                $response = 'duplicate';
            }
            //else mark response as 'unique'
            else {
                $response = 'unique';
            }
        }
        echo $response;
        die;
    }

    /*
     * Function to render the report child page, and save child details in DB
     */

    public function reportChild() {
        $result = array();
        $this->layout = "reporter_layout";
        //setting all districts in 'district_details' variable
        $district_details = $this->OoscDistrict->getAll();
        $this->set('district_details', $district_details);
        //fetching tooltip message for field 'Where the child is currently'
        $child_current_location_tooltip = $this->OoscMessage->getMessage("2001", false);
        $this->set('child_current_location_tooltip', $child_current_location_tooltip);
        //fetching tooltip message for field 'Current working status of the child'
        $child_current_status_tooltip = $this->OoscMessage->getMessage("2002", false);
        $this->set('child_current_status_tooltip', $child_current_status_tooltip);
        //set the success message for reportmodal
        $child_reported_success_message = $this->OoscMessage->getMessage("2004", false);
        $this->set('child_reported_success_message', $child_reported_success_message);
        $current_survey_year = $this->OoscConfigureData->getValueByKey('survey_year');
        // To check request data
        if (isset($this->request->data['reporterName']) && !empty($this->request->data['reporterName'])) {
            //setting permanent address based on selection of 'Same as Current Address' checkbox
            //if permanent address is same as current address
            if(isset($this->request->data['same_as_correspondence']) && !empty($this->request->data['same_as_correspondence']) && $this->request->data['same_as_correspondence'] == 1){
                $district_id_permanent = trim($this->request->data['district_id']);
                $block_id_permanent = trim($this->request->data['block']);
                $village_id_permanent = trim($this->request->data['village']);
                $address_permanent = trim($this->request->data['address_lane1']);
            } else {
                $district_id_permanent = isset($this->request->data['district_permanent']) && !empty($this->request->data['district_permanent']) ? trim($this->request->data['district_permanent']) : '';
                $block_id_permanent = isset($this->request->data['block_permanent']) && !empty($this->request->data['block_permanent']) ? trim($this->request->data['block_permanent']) : '';
                $village_id_permanent = isset($this->request->data['village_permanent']) && !empty($this->request->data['village_permanent']) ? trim($this->request->data['village_permanent']) : '';
                $address_permanent = isset($this->request->data['address_lane1_permanent']) && !empty($this->request->data['address_lane1_permanent']) ? trim($this->request->data['address_lane1_permanent']) : '';
            }
            //prepare data for saving
            $reported_child = array(
                'ocbrtd_reporter_name' => !empty($this->request->data['reporterName']) ? trim($this->request->data['reporterName']) : '',
                'ocbrtd_reporter_phone_number' => !empty($this->request->data['reporterNumber']) ? trim($this->request->data['reporterNumber']) : '',
                'ocbrtd_reporter_email' => !empty($this->request->data['reporteremail']) ? trim($this->request->data['reporteremail']) : '',
                'ocbrtd_district_id' => !empty($this->request->data['district_id']) ? trim($this->request->data['district_id']) : '',
                'ocbrtd_block_id' => !empty($this->request->data['block']) ? trim($this->request->data['block']) : '',
                'ocbrtd_village_id' => !empty($this->request->data['village']) ? trim($this->request->data['village']) : '',
                'ocbrtd_child_name' => !empty($this->request->data['childName']) ? trim($this->request->data['childName']) : '',
                'ocbrtd_father_name' => !empty($this->request->data['household_father_name']) ? trim($this->request->data['household_father_name']) : '',
                'ocbrtd_mother_name' => !empty($this->request->data['household_mother_name']) ? trim($this->request->data['household_mother_name']) : '',
                'ocbrtd_child_gender' => !empty($this->request->data['childgender']) ? trim($this->request->data['childgender']) : '',
                'ocbrtd_child_age' => !empty($this->request->data['childAge']) ? trim($this->request->data['childAge']) : '',
                'ocbrtd_child_phone_number' => !empty($this->request->data['household_mobile']) ? trim($this->request->data['household_mobile']) : '',
                'ocbrtd_child_address' => !empty($this->request->data['address_lane1']) ? trim($this->request->data['address_lane1']) : '',
                'ocbrtd_reporter_type' => !empty($this->request->data['reporter_type']) ? trim($this->request->data['reporter_type']) : '',
                'ocbrtd_reporter_address' => !empty($this->request->data['reporter_address']) ? trim($this->request->data['reporter_address']) : '',
                'ocbrtd_reporter_organization_name' => !empty($this->request->data['reporter_organization_name']) ? trim($this->request->data['reporter_organization_name']) : '',
                'ocbrtd_reporter_organization_address' => !empty($this->request->data['reporter_organization_address']) ? trim($this->request->data['reporter_organization_address']) : '',
                'ocbrtd_where_child_is_currently' => !empty($this->request->data['child_current_location']) ? trim($this->request->data['child_current_location']) : '',
                'ocbrtd_current_status_of_child' => !empty($this->request->data['child_current_status']) ? trim($this->request->data['child_current_status']) : '',
                'ocbrtd_phone_owner' => !empty($this->request->data['phone_owner']) ? trim($this->request->data['phone_owner']) : '',
                'ocbrtd_source_of_info' => !empty($this->request->data['source_of_info']) ? trim($this->request->data['source_of_info']) : '',
                'ocbrtd_survey_year' => $current_survey_year,
                'ocbrtd_status' => !empty($this->request->data['approval_status']) ? trim($this->request->data['approval_status']) : '',
                'ocbrtd_date_added' => date("Y-m-d H:i:s"),
                'ocbrtd_child_belongs_to_other_state' => isset($this->request->data['child_belongs_to_other_state']) && !empty($this->request->data['child_belongs_to_other_state']) ? trim($this->request->data['child_belongs_to_other_state']) : '',
                'ocbrtd_same_as_correspondence' => isset($this->request->data['same_as_correspondence']) && !empty($this->request->data['same_as_correspondence']) ? trim($this->request->data['same_as_correspondence']) : '',
                'ocbrtd_district_id_permanent' => $district_id_permanent,
                'ocbrtd_block_id_permanent' => $block_id_permanent,
                'ocbrtd_village_id_permanent' => $village_id_permanent,
                'ocbrtd_child_address_permanent' => $address_permanent,
            );
            if ($this->OoscChildByReporterTempDetails->save($reported_child)) {
                //get the newly created child entry id
                $reportId = $this->OoscChildByReporterTempDetails->id;
                //create pdf for newly created child
                parent::createChildPdf($reportId, 'acknowledgement', array(), array());
                $result = array(
                    'status' => 'success',
                    'reportId' => $reportId,
                    'reporterNumber' => trim($this->request->data['reporterNumber']),
                    'childName' => trim($this->request->data['childName']),
                );
                //send email to reporter along with pdf of the details saved
                if(!empty($this->request->data['reporteremail'])){
                    //get the generated pdf link here in attachments
                    $attachments = array(Configure::read('REPORTED_CHILD_PDF_PATH').$reportId.'_reported_child.pdf');
                    //$data = 'Hi '.trim($this->request->data['reporterName']).', <br>Please find attached the acknowledgement for your recent reporting of Out-of-School Child namely "'.trim($this->request->data['childName']).'"';
                    $data = array('name' => trim($this->request->data['reporterName']),
                        'report_id' => $reportId,
                        'reporter_mobile' => trim($this->request->data['reporterNumber']),
                        'success_message' => $child_reported_success_message,
                    );
                    $subject = 'Out-of-School Child Acknowledgement';
                    $to = trim($this->request->data['reporteremail']);
                    $cc = '';
                    if (isset($cc) && !empty($cc)) {
                        $cc = explode(",", $cc);
                    }
                    $template = 'reporter_pdf';
                    parent::sendMail($to, $cc, $subject, $data, $template, 'smtp', 'html', $attachments);
                }
                //Audit Log Entry
                parent::AuditLog(00, 'public_user', 'public_user', 'OOSC captured from public interface', json_encode($this->request->data['reporterNumber']), NULL, NULL);
            } else {
                $result = array(
                    'status' => 'failure',
                );
                //Audit Log Entry
                parent::AuditLog(00, 'public_user', 'public_user', 'OOSC couldn\'t be captured from public interface', json_encode($this->request->data['reporterNumber']), NULL, NULL);
            }
            echo json_encode($result);
            die;
        }
    }

    /*
     * Function to render the track child page, where reporter can enter report ID along with their phone number to track the child status
     */

    public function trackChild() {
        $response = array();
        $this->layout = "reporter_layout";
        // To check request data
        if (isset($this->request->data) && !empty($this->request->data)) {
            $report_to_be_tracked = !empty($this->request->data['reportID']) ? trim($this->request->data['reportID']) : '';
            $reporter_phone_number_to_be_tracked = !empty($this->request->data['reporterNumber']) ? trim($this->request->data['reporterNumber']) : '';
            //get tracked child data
            $tracked_child_data = $this->OoscChildByReporterTempDetails->getChildByIdAndReporterMobileFromReporter('count', $report_to_be_tracked, $reporter_phone_number_to_be_tracked);
            if (!empty($tracked_child_data) && $tracked_child_data > 0) {
                $response = array(
                    'status' => 'found',
                    'reportID' => $report_to_be_tracked,
                    'reporterNumber' => $reporter_phone_number_to_be_tracked,
                );
            } else {
                $response = array(
                    'status' => 'not_found',
                );
            }
            echo json_encode($response);
            die;
        }
    }

    /*
     * Function to render the page with tracked child data
     */
 
    public function trackChildResponse() {
        $this->layout = "reporter_layout";
        // To check request data
        if(isset($_POST['reportID']) && !empty($_POST['reportID']) && isset($_POST['reporterNumber']) && !empty($_POST['reporterNumber'])){
            $report_to_be_tracked = !empty($this->request->data['reportID']) ? trim($this->request->data['reportID']) : '';
            $reporter_phone_number_to_be_tracked = !empty($this->request->data['reporterNumber']) ? trim($this->request->data['reporterNumber']) : '';
            //get report data
            $tracked_child_data = $this->OoscChildByReporterTempDetails->getChildByIdAndReporterMobileFromReporter('first', $report_to_be_tracked, $reporter_phone_number_to_be_tracked);
            if (!empty($tracked_child_data) && count($tracked_child_data) > 0) {
                
                //set child gender
                if ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1) {
                    $child_gender = 'Male';
                } elseif ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2) {
                    $child_gender = 'Female';
                } else {
                    $child_gender = 'Transgender';
                }
                //get district data by ID
                $district_data = $this->OoscDistrict->getDistrict($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_district_id'], 1);
                $district_name =  $district_data['OoscDistrict']['od_district_name'];
                //get block data by ID
                $block_data = $this->OoscBlock->getBlock($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_block_id'], 1);
                $block_name =  $block_data['OoscBlock']['ob_block_name'];
                //get village data by ID
                $village_data = $this->OoscVillage->getVillage($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_village_id'], 1);
                $village_name =  $village_data['OoscVillage']['ov_village_name'];
                
                if(isset($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_district_id_permanent']) && !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_district_id_permanent'])){
                    //get permanent district data by ID
                    $district_data_permanent = $this->OoscDistrict->getDistrict($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_district_id_permanent'], 1);
                    $district_name_permanent =  $district_data_permanent['OoscDistrict']['od_district_name'];
                } else {
                    $district_name_permanent = 'NA';
                }
                if(isset($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_block_id_permanent']) && !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_block_id_permanent'])){
                    //get permanent block data by ID
                    $block_data_permanent = $this->OoscBlock->getBlock($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_block_id_permanent'], 1);
                    $block_name_permanent =  $block_data_permanent['OoscBlock']['ob_block_name'];
                } else {
                    $block_name_permanent = 'NA';
                }
                if(isset($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_village_id_permanent']) && !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_village_id_permanent'])){
                    //get permanent village data by ID
                    $village_data_permanent = $this->OoscVillage->getVillage($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_village_id_permanent'], 1);
                    $village_name_permanent =  $village_data_permanent['OoscVillage']['ov_village_name'];
                } else {
                    $village_name_permanent = 'NA';
                }
                
                //setting all child data in an array
                $child_data_to_display = array(
                'child_id' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_id']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_id'] : '',
                'child_status' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_status']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_status'] : 0,
                'registration_id' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id'] : 'NA',
                'child_reported_date' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_date_added']) ? date('d-M-Y', strtotime($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_date_added'])) : 'NA',
                'name_of_child' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_name']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_name'] : 'NA',
                'father_name' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_father_name']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_father_name'] : 'NA',
                'mother_name' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_mother_name']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_mother_name'] : 'NA',
                'phone_number' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number'] : 'NA',
                'child_gender' => $child_gender,
                'age_of_child' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_age']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_age'].' years' : 'NA',
                'district' => $district_name,
                'block' => $block_name,
                'village' => $village_name,
                'address_of_child' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_address']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_address'] : 'NA',
                'reporter_address' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_address']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_address'] : 'NA' ,
                'reporter_organization_name' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_name']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_name'] : 'NA' ,
                'reporter_organization_address' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_address']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_address'] : 'NA' ,
                'where_child_is_currently' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_where_child_is_currently']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_where_child_is_currently'] : 'NA' ,
                'current_status_of_child' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_current_status_of_child']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_current_status_of_child'] : 'NA' ,
                'source_of_info' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_source_of_info']) ? ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_source_of_info'] == 1 ? 'By Child' : ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_source_of_info'] == 2 ? 'By Survey' : 'NA')) : 'NA' ,
                'reporter_type' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_type']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_type'] : 'NA' ,
                'phone_owner' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_phone_owner']) ? ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 1 ? '(Child)' : ($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 2 ? '(Parent)' : 'NA')) : 'NA' ,
                'reporter_name' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_name']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_name'] : 'NA',
                'reporter_phone_number' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_phone_number']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_phone_number'] : 'NA',
                'reporter_email' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_email']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_reporter_email'] : 'NA',
                'child_belongs_to_other_state' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state'] : 'NA',
                'same_as_correspondence' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_same_as_correspondence']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_same_as_correspondence'] : 'NA',
                'district_permanent' => $district_name_permanent,
                'block_permanent' => $block_name_permanent,
                'village_permanent' => $village_name_permanent,
                'child_address_permanent' => !empty($tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent']) ? $tracked_child_data['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent'] : 'NA',
                );
                $this->set('child_data_to_display', $child_data_to_display);
            }
        } else {
            //flash error message
            $this->_flash($this->OoscMessage->getMessage("1087", false), "danger");
            // Redirect to track child page
            $this->redirect("trackChild");
        }
    }
    
}
?>
