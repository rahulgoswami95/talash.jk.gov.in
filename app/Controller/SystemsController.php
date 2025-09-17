<?php

class SystemsController extends AppController {

    // Models uses
    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscImportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert', 'OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscAssembly', 'OoscAssemblyDetail', 'OoscDiseCodeToVillage', 'OoscConfigureData', 'OoscHabitationsTaggedToDisecode', 'OoscCdblock', 'OoscCdblockDetail');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    public $components = array('Security');
    
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('export', 'importJob', 'getBlocks', 'getVillagesByBlock');

        //functions which are preverted from the CSRF token check (Added by Arihant Jain on 18-Sep-2021 PM ID: 124581)
        $this->Security->unlockedActions = array('districtList', 'importJob', 'importDistrict', 'importAssembly', 'importBlock', 'importCluster', 'importPanchayat', 'importVillage', 'importHabitation', 'importSchool', 'importMasters', 'blockList', 'assemblyList', 'clusterList', 'panchayatList', 'villageList', 'habitationList', 'diseCodeList', 'getBlocks', 'getBlocksByAssembly', 'getClusters', 'getPanchayats', 'getVillages', 'getVillagesByBlock', 'getHabitations', 'getTaggedHabitations', 'getSchoolsByVillage', 'languageList', 'generateVillageId', 'generateHabitationId', 'status', 'notifications', 'updateNotificationStatus', 'scheduleExport', 'export', 'getAssembliesByDistrictThroughDisecodes', 'getClustersByBlockThroughDisecodes', 'getPanchayatsByBlockThroughDisecodes', 'disecodeLog', 'cdblockList', 'zoneList');
    }
    
    // Function for district listing
    public function districtList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importDistrictPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addDistrict')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
            array("title" => "Districts", "url" => Router::url(array("controller" => "systems", "action" => "districtList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Districts");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'districtList')) {
            // Check permission to view district
            if (parent::checkPermission('list_district')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'districts');

            $search = false;
            $district_search_details = array();
            $district_search_details['OoscDistrict'] = array(
                'search_term' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $district_search_details['OoscDistrict'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'od_district_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'od_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['od_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('district_list_search_details')) {
                        $this->Session->delete('district_list_search_details');
                    }
                    if ($this->Session->check('district_list_search_details_conditions')) {
                        $this->Session->delete('district_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('district_list_search_details')) {
                        $this->Session->delete('district_list_search_details');
                    }
                    if ($this->Session->check('district_list_search_details_conditions')) {
                        $this->Session->delete('district_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('district_list_search_details', $district_search_details);
                $this->Session->write('district_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('district_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('district_list_search_details_conditions');
            }

            // Paginate in descending order
            $this->paginate['order'] = array('od_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscDistrict');

            if ($this->Session->check('district_list_search_details')) {
                $this->set('district_search_details', $this->Session->read('district_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('district_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('district_search_details', $district_search_details);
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

    /**
     * 
     * @use the function will be called from cron job for importing process
     * @author Amit Kumar Maurya
     * @date 25-Jan-2021
     */
    public function importJob(){
        // log
        parent::logCronJob('importJob is started.', 'importJob'.date('Y-m-d').".txt");
//        echo 'sdsds';die;
        $importJob = '';
        try {
            // check for any in progress jobs
            $importJob = $this->OoscImportJob->find('first', array(
                'conditions' => array('oij_status =' => 2)
            ));
            if (empty($importJob)) {
                $importJob = $this->OoscImportJob->find('first', array(
                    'conditions' => array('oij_status =' => 1),
                    'order' => array('oij_date_added ASC'),
                ));
                if (!empty($importJob)) {
                    // log
                    parent::logCronJob('importJob is running for: '. json_encode($importJob['OoscImportJob']), 'importJob'.date('Y-m-d').".txt");
                    
                    // call the function here
                    $type = $importJob['OoscImportJob']['oij_import_entity'];
                    
//                    call the related function based on the import entity.
                    switch ($type){
                        case 'district':
                            $this->importDistrict($importJob['OoscImportJob']);
                            break;
                        case 'assembly':
                            $this->importAssembly($importJob['OoscImportJob']);
                            break;
                        case 'cdblock':
                            $this->importCdblock($importJob['OoscImportJob']);
                            break;
                        case 'block':
                            $this->importBlock($importJob['OoscImportJob']);
                            break;
                        case 'cluster':
                            $this->importCluster($importJob['OoscImportJob']);
                            break;
                        case 'panchayat':
                            $this->importPanchayat($importJob['OoscImportJob']);
                            break;
                        case 'village':
                            $this->importVillage($importJob['OoscImportJob']);
                            break;
                        case 'habitation':
                            $this->importHabitation($importJob['OoscImportJob']);
                            break;
                        case 'school':
                            $this->importSchool($importJob['OoscImportJob']);
                            break;
                        default :
                            
                    }
                    // log
                    parent::logCronJob('importJob is completed for: '. json_encode($importJob['OoscImportJob']), 'importJob'.date('Y-m-d').".txt");
                }
            } else {
                
                // check the job is in progress since how much time
                // if it is in progress since last 15mins then mark the same completed and send the notification to the admin
//                print_r($importJob);die;
//                echo time()."<br>";
//                echo strtotime($importJob['OoscImportJob']['oij_date_updated'])."<br>";
                $minutes = (time() - strtotime($importJob['OoscImportJob']['oij_date_updated'])) / 60;
                if($minutes > 15){
                    // update job status to Completed
                    $this->OoscImportJob->id = $importJob['OoscImportJob']['oij_id'];
                    $this->OoscImportJob->save(array(
                        'oij_status' => 3,
                        'oij_date_updated' => date("Y-m-d H:i:s")
                    ));
                    
                    // send email
                    $attachments = array();
                    $data = "Hi There,<br> Some exception found in import job. Details are:<br>"
                            ."Job Details: ". json_encode($importJob['OoscImportJob']);
                    $subject = '[Alert] Exception found in import job!';
                    $to = Configure::read("send_mail_to");
//                    $to = 'amit.maurya@velsof.com';
                    $cc = Configure::read("send_mail_cc");
//                    $cc = "";
                    if (isset($cc) && !empty($cc)) {
                        $cc = explode(",", $cc);
                    }
                    // uncomment the following line to sent the emails too
//                    $r = parent::sendMail($to, $cc, $subject, $data, 'default', 'smtp', 'html', $attachments);
//                    print_r($r);
                    //Send Notification
                    $this->sendNotification('1007', 'User', $importJob['OoscImportJob']['oij_user_id'], 'default', '', $importJob['OoscImportJob']['oij_import_entity']);
                }
                
//                print_r($minutes);die;
            }
            // log
            parent::logCronJob('importJob is stopped ', 'importJob'.date('Y-m-d').".txt");
            echo 'Success';
        } catch (Exception $ex) {
            echo $ex->getMessage();
            if($importJob){
                // update job status to Completed
                $this->OoscImportJob->id = $importJob['OoscImportJob']['oij_id'];
                $this->OoscImportJob->save(array(
                    'oij_status' => 3,
                    'oij_date_updated' => date("Y-m-d H:i:s")
                ));
                // send email
                $attachments = array();
                $data = "Hi There,<br> Some exception found in import job. Details are:<br>"
                        ."Job Details: ". json_encode($importJob['OoscImportJob'])
                        ."Exception Message: ".$ex->getMessage();
                $subject = '[Alert] Exception found in import job!';
                $to = Configure::read("send_mail_to");
//                $to = 'amit.maurya@velsof.com';
                $cc = Configure::read("send_mail_cc");
//                $cc = "";
                if (isset($cc) && !empty($cc)) {
                    $cc = explode(",", $cc);
                }
                // uncomment the following line to sent the emails too
//                parent::sendMail($to, $cc, $subject, $data, 'default', 'smtp', 'html', $attachments);
                //Send Notification
                $this->sendNotification('1008', 'User', $importJob['OoscImportJob']['oij_user_id'], 'default', '', $importJob['OoscImportJob']['oij_import_entity']);
            }
        }
        die;
    }
    
    /**
     * @use used to import the district data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importDistrict($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'district_code' 
                    && $header['B'] == 'district_name_english' 
                    && $header['C'] == 'district_name_hindi' 
                    && $header['D'] == 'status'
            ) {

                $errorFileName = 'validated_disctricts';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    // validation of district code
                    $cellPosition = "A" . $index;
                    // check the length of distict code
                    if (strlen(trim($row['A'])) != 0) {
                        //                    print_r(strlen(trim($row['A'])) . "<br>");
                        if (strlen(trim($row['A'])) > 4) { // code can not be greater than 4
                            $errorMessages[] = "District Code cannot be greater than 4 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric(trim($row['A']))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "District Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);

                    // validation of district name in english
                    $cellPosition = "B" . $index;
                    if (strlen(trim($row['B'])) == 0) {
                        $errorMessages[] = "District Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    // validation of district name in hindi
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "District Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    // validation of district status
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "District Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['D'])) || !(trim($row['D']) == 0 || trim($row['D']) == 1)) {
                        $errorMessages[] = "District Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Keep errors in excel
                    $cellPosition = "E" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $district_details['OoscDistrict'] = array(
                            'od_id' => htmlentities(trim($row['A'])),
                            'od_district_name' => ucwords(htmlentities(trim($row['B']))),
                            'od_status' => trim(str_replace(',', '', $row['D'])),
                            'od_date_added' => date("Y-m-d H:i:s"),
                        );
                        $district_details_tmp = $this->OoscDistrict->getDistrict(trim($row['A']));
                        if ($district_details_tmp) {
                            $this->OoscDistrict->id = $district_details_tmp['OoscDistrict']['od_id'];
                            unset($district_details['OoscDistrict']['od_date_added']);
                        } else {
                            $this->OoscDistrict->create();
                        }
                        if ($this->OoscDistrict->save($district_details)) {
                            //Insert and Update details in Dsitrict Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $district_lang_details['OoscDistrictDetail'] = array(
                                            'odd_district_id' => htmlentities(trim($row['A'])),
                                            'odd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'odd_district_name' => htmlentities(trim($row['B'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $district_lang_details['OoscDistrictDetail'] = array(
                                            'odd_district_id' => htmlentities(trim($row['A'])),
                                            'odd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'odd_district_name' => htmlentities(trim($row['C'])),
                                        );
                                    }
                                    $languageDataExist = $this->OoscDistrictDetail->checkRecordExists(trim($row['A']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in District Detail table
                                        $this->OoscDistrictDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in District Detail table
                                        $this->OoscDistrictDetail->create();
                                    }
                                    $this->OoscDistrictDetail->save($district_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'District');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/district_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the assembly data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importAssembly($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'assembly_code'
                    && $header['B'] == 'assembly_name_english'
                    && $header['C'] == 'assembly_name_hindi'
                    && $header['D'] == 'status'
            ) {

                $errorFileName = 'validated_assemblies';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );
                
                $errorCounter = 0;
                
                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validation of assembly code
                    $cellPosition = "A" . $index;
                    // check the length of assembly code
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen((trim($row['A']))) > 7) {
                            $errorMessages[] = "Assembly Code cannot be greater than 7 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['A'])))){
                                $errorMessages[] = "Assembly Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Assembly Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of assembly name in English
                    $cellPosition = "B" . $index;
                    if (strlen(trim($row['B'])) == 0) {
                        $errorMessages[] = "Assembly Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of assembly name in Hindi
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "Assembly Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of assembly status
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Assembly Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['D'])) || !(trim($row['D']) == 0 || trim($row['D']) == 1)) {
                        $errorMessages[] = "Assembly Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Keep errors in excel
                    $cellPosition = "E" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $assembly_details['OoscAssembly'] = array(
                            'oa_id' => htmlentities(trim($row['A'])),
                            'oa_assembly_name' => ucwords(htmlentities(trim($row['B']))),
                            'oa_status' => trim(str_replace(',', '', $row['D'])),
                            'oa_date_added' => date("Y-m-d H:i:s")
                        );
                        
                        $assembly_details_tmp = $this->OoscAssembly->getAssembly(trim($row['A']));
                        if ($assembly_details_tmp) {
                            $this->OoscAssembly->id = $assembly_details_tmp['OoscAssembly']['oa_id'];
                            unset($assembly_details['OoscAssembly']['oa_date_added']);
                        } else {
                            $this->OoscAssembly->create();
                        }
                        
                        if ($this->OoscAssembly->save($assembly_details)) {
                            //Insert and Update details in Assembly Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $assembly_lang_details['OoscAssemblyDetail'] = array(
                                            'oad_assembly_id' => htmlentities(trim($row['A'])),
                                            'oad_language_id' => $language['OoscLanguage']['ol_id'],
                                            'oad_assembly_name' => htmlentities(trim($row['B'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $assembly_lang_details['OoscAssemblyDetail'] = array(
                                            'oad_assembly_id' => htmlentities(trim($row['A'])),
                                            'oad_language_id' => $language['OoscLanguage']['ol_id'],
                                            'oad_assembly_name' => htmlentities(trim($row['C'])),
                                        );
                                    }
                                    
                                    $languageDataExist = $this->OoscAssemblyDetail->checkRecordExists(trim($row['A']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Assembly Detail table
                                        $this->OoscAssemblyDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Assembly Detail table
                                        $this->OoscAssemblyDetail->create();
                                    }
                                    $this->OoscAssemblyDetail->save($assembly_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Assembly');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/assembly_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the assembly data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importCdblock($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'cdblock_code'
                    && $header['B'] == 'cdblock_name_english'
                    && $header['C'] == 'cdblock_name_hindi'
                    && $header['D'] == 'status'
            ) {

                $errorFileName = 'validated_cdblocks';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );
                
                $errorCounter = 0;
                
                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validation of cdblock code
                    $cellPosition = "A" . $index;
                    // check the length of cdblock code
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen((trim($row['A']))) > 6) {
                            $errorMessages[] = "Cdblock Code cannot be greater than 6 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['A'])))){
                                $errorMessages[] = "Cdblock Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Cdblock Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cdblock name in English
                    $cellPosition = "B" . $index;
                    if (strlen(trim($row['B'])) == 0) {
                        $errorMessages[] = "Cdblock Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cdblock name in Hindi
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "Cdblock Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cdblock status
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Cdblock Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['D'])) || !(trim($row['D']) == 0 || trim($row['D']) == 1)) {
                        $errorMessages[] = "Cdblock Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Keep errors in excel
                    $cellPosition = "E" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $cdblock_details['OoscCdblock'] = array(
                            'ocb_id' => trim($row['A']),
                            'ocb_cdblock_name' => ucwords(trim($row['B'])),
                            'ocb_status' => trim(str_replace(',', '', $row['D'])),
                            'ocb_date_added' => date("Y-m-d H:i:s")
                        );
                        
                        $cdblock_details_tmp = $this->OoscCdblock->getCdblock(trim($row['A']));
                        if ($cdblock_details_tmp) {
                            $this->OoscCdblock->id = $cdblock_details_tmp['OoscCdblock']['ocb_id'];
                            unset($cdblock_details['OoscCdblock']['ocb_date_added']);
                        } else {
                            $this->OoscCdblock->create();
                        }
                        
                        if ($this->OoscCdblock->save($cdblock_details)) {
                            //Insert and Update details in Cdblock Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $cdblock_lang_details['OoscCdblockDetail'] = array(
                                            'ocbd_cdblock_id' => trim($row['A']),
                                            'ocbd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ocbd_cdblock_name' => trim($row['B']),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $cdblock_lang_details['OoscCdblockDetail'] = array(
                                            'ocbd_cdblock_id' => trim($row['A']),
                                            'ocbd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ocbd_cdblock_name' => trim($row['C']),
                                        );
                                    }
                                    
                                    $languageDataExist = $this->OoscCdblockDetail->checkRecordExists(trim($row['A']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Cdblock Detail table
                                        $this->OoscCdblockDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Cdblock Detail table
                                        $this->OoscCdblockDetail->create();
                                    }
                                    $this->OoscCdblockDetail->save($cdblock_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Cdblock');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/cdblock_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the block data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importBlock($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'district_code'
                    && $header['B'] == 'block_code'
                    && $header['C'] == 'block_name_english'
                    && $header['D'] == 'block_name_hindi'
                    && $header['E'] == 'status'
            ) {

                $errorFileName = 'validated_blocks';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', $header['E']);
                $activeSheet->setCellValue('F1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //validate the district code
                    $cellPosition = "A" . $index;
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen(trim($row['A'])) > 4) { // code can not be greater than 4
                            $errorMessages[] = "District Code cannot be greater than 4 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric(trim($row['A']))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "District Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get district details from DB table for particular district id.
                        $district_details = $this->OoscDistrict->getDistrict(trim($row['A']));
                        if (!$district_details) {
                            $errorMessages[] = "District Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    // validation of block code
                    $cellPosition = "B" . $index;
                    // check the length of block code
                    if (strlen(trim($row['B'])) != 0) {
                        if (strlen((trim($row['B']))) > 6) { // code can not be greater than 4
                            $errorMessages[] = "Block Code cannot be greater than 6 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['B'])))){
                                $errorMessages[] = "Block Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Block Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    // validation of block name in english
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "Block Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    // validation of block name in hindi
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Block Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);

                    // validation of block status
                    $cellPosition = "E" . $index;
                    if (strlen(trim($row['E'])) == 0) {
                        $errorMessages[] = "Block Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['E'])) || !(trim($row['E']) == 0 || trim($row['E']) == 1)) {
                        $errorMessages[] = "Block Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['E']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Keep errors in excel
                    $cellPosition = "F" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $block_details['OoscBlock'] = array(
                            'ob_id' => htmlentities(trim($row['B'])),
                            'ob_block_name' => ucwords(htmlentities(trim($row['C']))),
                            'ob_district_id' => htmlentities(trim($row['A'])),
                            'ob_status' => trim(str_replace(',', '', $row['E'])),
                            'ob_date_added' => date("Y-m-d H:i:s")
                        );
                        
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $block_details_tmp = $this->OoscBlock->getBlock(trim($row['B']));
                        if ($block_details_tmp) {
                            $this->OoscBlock->id = $block_details_tmp['OoscAssembly']['ob_id'];
                            unset($block_details['OoscBlock']['ob_date_added']);
                        } else {
                            $this->OoscBlock->create();
                        }
                        
                        $this->OoscBlock->create();
                        if ($this->OoscBlock->save($block_details)) {
                            //Insert and Update details in Block Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $block_lang_details['OoscBlockDetail'] = array(
                                            'obd_block_id' => htmlentities(trim($row['B'])),
                                            'obd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'obd_block_name' => htmlentities(trim($row['C'])),
                                        );
                                    }
                                    
                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $block_lang_details['OoscBlockDetail'] = array(
                                            'obd_block_id' => htmlentities(trim($row['B'])),
                                            'obd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'obd_block_name' => htmlentities(trim($row['D'])),
                                        );
                                    }
                                    $languageDataExist = $this->OoscBlockDetail->checkRecordExists(trim($row['B']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Block Details table
                                        $this->OoscBlockDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Block Details table
                                        $this->OoscBlockDetail->create();
                                    }
                                    $this->OoscBlockDetail->save($block_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Block');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/block_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            print_r($ex->getMessage());
        }
    }

    /**
     * @use used to import the cluster data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importCluster($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'cluster_code'
                    && $header['B'] == 'cluster_name_english'
                    && $header['C'] == 'cluster_name_hindi'
                    && $header['D'] == 'status'
            ) {

                $errorFileName = 'validated_clusters';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validation of cluster code
                    $cellPosition = "A" . $index;
                    // check the length of cluster code
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen((trim($row['A']))) > 10) { // code can not be greater than 10
                            $errorMessages[] = "Cluster Code cannot be greater than 10 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['A'])))){
                                $errorMessages[] = "Cluster Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Cluster Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cluster name in english
                    $cellPosition = "B" . $index;
                    if (strlen(trim($row['B'])) == 0) {
                        $errorMessages[] = "Cluster Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cluster name in hindi
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "Cluster Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of cluster status
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Cluster Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['D'])) || !(trim($row['D']) == 0 || trim($row['D']) == 1)) {
                        $errorMessages[] = "Cluster Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Keep errors in excel
                    $cellPosition = "E" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $cluster_details['OoscCluster'] = array(
                            'oc_id' => htmlentities(trim($row['A'])),
                            'oc_cluster_name' => ucwords(htmlentities(trim($row['B']))),
                            'oc_status' => trim(str_replace(',', '', $row['D'])),
                            'oc_date_added' => date("Y-m-d H:i:s")
                        );
                        
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $cluster_details_tmp = $this->OoscCluster->getCluster(trim($row['A']));
                        if ($cluster_details_tmp) {
                            $this->OoscCluster->id = $cluster_details_tmp['OoscCluster']['oc_id'];
                            unset($cluster_details['OoscCluster']['oc_date_added']);
                        } else {
                            $this->OoscCluster->create();
                        }
                        
                        
                        if ($this->OoscCluster->save($cluster_details)) {
                            //Insert and Update details in Cluster Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $cluster_lang_details['OoscClusterDetail'] = array(
                                            'ocd_cluster_id' => htmlentities(trim($row['A'])),
                                            'ocd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ocd_cluster_name' => htmlentities(trim($row['B'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $cluster_lang_details['OoscClusterDetail'] = array(
                                            'ocd_cluster_id' => htmlentities(trim($row['A'])),
                                            'ocd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ocd_cluster_name' => htmlentities(trim($row['C'])),
                                        );
                                    }

                                    $languageDataExist = $this->OoscClusterDetail->checkRecordExists(trim($row['A']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Cluster Details table
                                        $this->OoscClusterDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Cluster Details table
                                        $this->OoscClusterDetail->create();
                                    }
                                    $this->OoscClusterDetail->save($cluster_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Cluster');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/cluster_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the panchayat data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importPanchayat($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'panchayat_code'
                    && $header['B'] == 'panchayat_name_english'
                    && $header['C'] == 'panchayat_name_hindi'
                    && $header['D'] == 'status'
            ) {

                $errorFileName = 'validated_panchayats';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validation of panchayat code
                    $cellPosition = "A" . $index;
                    // check the length of panchayat code
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen((trim($row['A']))) > 9) { // code can not be greater than 9
                            $errorMessages[] = "Panchayat Code cannot be greater than 9 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['A'])))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Panchayat Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of panchayat name in English
                    $cellPosition = "B" . $index;
                    if (strlen(trim($row['B'])) == 0) {
                        $errorMessages[] = "Panchayat Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of panchayat name in Hindi
                    $cellPosition = "C" . $index;
                    if (strlen(trim($row['C'])) == 0) {
                        $errorMessages[] = "Panchayat Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of panchayat status
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Panchayat Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['D'])) || !(trim($row['D']) == 0 || trim($row['D']) == 1)) {
                        $errorMessages[] = "Panchayat Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Keep errors in excel
                    $cellPosition = "E" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }
                
                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $panchayat_details['OoscPanchayat'] = array(
                            'op_id' => htmlentities(trim($row['A'])),
                            'op_panchayat_name' => ucwords(htmlentities(trim($row['B']))),
                            'op_status' => trim(str_replace(',', '', $row['D'])),
                            'op_date_added' => date("Y-m-d H:i:s")
                        );
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $panchayat_details_tmp = $this->OoscPanchayat->getPanchayat(trim($row['A']));
                        if ($panchayat_details_tmp) {
                            $this->OoscPanchayat->id = $panchayat_details_tmp['OoscPanchayat']['op_id'];
                            unset($panchayat_details['OoscPanchayat']['op_date_added']);
                        } else {
                            $this->OoscPanchayat->create();
                        }
                        
                        if ($this->OoscPanchayat->save($panchayat_details)) {
                            //Insert and Update details in Panchayat Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $panchayat_lang_details['OoscPanchayatDetail'] = array(
                                            'opd_panchayat_id' => htmlentities(trim($row['A'])),
                                            'opd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'opd_panchayat_name' => htmlentities(trim($row['B'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $panchayat_lang_details['OoscPanchayatDetail'] = array(
                                            'opd_panchayat_id' => htmlentities(trim($row['A'])),
                                            'opd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'opd_panchayat_name' => htmlentities(trim($row['C'])),
                                        );
                                    }

                                    $languageDataExist = $this->OoscPanchayatDetail->checkRecordExists(trim($row['A']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Panchayat Details table
                                        $this->OoscPanchayatDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Panchayat Details table
                                        $this->OoscPanchayatDetail->create();
                                    }
                                    $this->OoscPanchayatDetail->save($panchayat_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Panchayat');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/panchayat_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the village data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importVillage($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'district_code'
                    && $header['B'] == 'block_code'
                    && $header['C'] == 'village_code'
                    && $header['D'] == 'village_name_english'
                    && $header['E'] == 'village_name_hindi'
                    && $header['F'] == 'status'
            ) {

                $errorFileName = 'validated_villages';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', $header['E']);
                $activeSheet->setCellValue('F1', $header['F']);
                $activeSheet->setCellValue('G1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validate the disctrict code
                    $cellPosition = "A" . $index;
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen(trim($row['A'])) > 4) { // code can not be greater than 4
                            $errorMessages[] = "District Code cannot be greater than 4 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric(trim($row['A']))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "District Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get district details from DB table for particular district id.
                        $district_details = $this->OoscDistrict->getDistrict(trim($row['A']));
                        if (!$district_details) {
                            $errorMessages[] = "District Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of block code
                    $cellPosition = "B" . $index;
                    // check the length of block code
                    if (strlen(trim($row['B'])) != 0) {
                        if (strlen((trim($row['B']))) > 6) { // code can not be greater than 6
                            $errorMessages[] = "Block Code cannot be greater than 6 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['B'])))){
                                $errorMessages[] = "Block Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Block Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get Block details from DB table for particular village id
                        $village_details = $this->OoscBlock->find('first', array(
                            'conditions' => array('ob_district_id =' => trim($row['A']), 'ob_id =' => trim($row['B'])),
                        ));
                        if (!$village_details) {
                            $errorMessages[] = "Block Code not mapped with the mentioend District Code. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of village code
                    $cellPosition = "C" . $index;
                    // check the length of village code
                    if (strlen(trim($row['C'])) != 0) {
                        if (strlen((trim($row['C']))) > 9) { // code can not be greater than 9
                            $errorMessages[] = "Village Code cannot be greater than 9 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['C'])))){
                                $errorMessages[] = "Village Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Village Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of village name in English
                    $cellPosition = "D" . $index;
                    if (strlen(trim($row['D'])) == 0) {
                        $errorMessages[] = "Village Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of village name in Hindi
                    $cellPosition = "E" . $index;
                    if (strlen(trim($row['E'])) == 0) {
                        $errorMessages[] = "Village Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['E']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of village status
                    $cellPosition = "F" . $index;
                    if (strlen(trim($row['F'])) == 0) {
                        $errorMessages[] = "Village Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['F'])) || !(trim($row['F']) == 0 || trim($row['F']) == 1)) {
                        $errorMessages[] = "Village Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['F']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Keep errors in excel
                    $cellPosition = "G" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $village_details['OoscVillage'] = array(
                            'ov_district_id' => htmlentities(trim($row['A'])),
                            'ov_block_id' => htmlentities(trim($row['B'])),
                            'ov_id' => htmlentities(trim($row['C'])),
                            'ov_village_name' => ucwords(htmlentities(trim($row['D']))),
                            'ov_status' => trim(str_replace(',', '', $row['F'])),
                            'ov_date_added' => date("Y-m-d H:i:s")
                        );
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $village_details_tmp = $this->OoscVillage->getVillage(trim($row['C']));
                        if ($village_details_tmp) {
                            $this->OoscVillage->id = $village_details_tmp['OoscVillage']['ov_id'];
                            unset($village_details['OoscVillage']['ov_date_added']);
                        } else {
                            $this->OoscVillage->create();
                        }
                        
                        if ($this->OoscVillage->save($village_details)) {
                            //Insert and Update details in Village Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $village_lang_details['OoscVillageDetail'] = array(
                                            'ovd_village_id' => htmlentities(trim($row['C'])),
                                            'ovd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ovd_village_name' => htmlentities(trim($row['D'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $village_lang_details['OoscVillageDetail'] = array(
                                            'ovd_village_id' => htmlentities(trim($row['C'])),
                                            'ovd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ovd_village_name' => htmlentities(trim($row['E'])),
                                        );
                                    }

                                    $languageDataExist = $this->OoscVillageDetail->checkRecordExists(trim($row['C']), $language['OoscLanguage']['ol_id']);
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
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Village');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/village_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            echo $ex->getMessage();
        }
    }
    
    /**
     * @use used to import the habitation data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importHabitation($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location
            
            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'district_code'
                    && $header['B'] == 'block_code'
                    && $header['C'] == 'village_code'
                    && $header['D'] == 'habitation_code'
                    && $header['E'] == 'habitation_name_english'
                    && $header['F'] == 'habitation_name_hindi'
                    && $header['G'] == 'status'
            ) {

                $errorFileName = 'validated_habitations';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', $header['E']);
                $activeSheet->setCellValue('F1', $header['F']);
                $activeSheet->setCellValue('G1', $header['G']);
                $activeSheet->setCellValue('H1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validate the disctrict code
                    $cellPosition = "A" . $index;
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen(trim($row['A'])) > 4) { // code can not be greater than 4
                            $errorMessages[] = "District Code cannot be greater than 4 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric(trim($row['A']))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "District Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get district details from DB table for particular district id.
                        $district_details = $this->OoscDistrict->getDistrict(trim($row['A']));
                        if (!$district_details) {
                            $errorMessages[] = "District Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    
                    //Validation of block code
                    $cellPosition = "B" . $index;
                    // check the length of block code
                    if (strlen(trim($row['B'])) != 0) {
                        if (strlen((trim($row['B']))) > 6) { // code can not be greater than 6
                            $errorMessages[] = "Block Code cannot be greater than 6 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['B'])))){
                                $errorMessages[] = "Block Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Block Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get Block details from DB table for particular habitation id
                        $habitation_details = $this->OoscBlock->find('first', array(
                            'conditions' => array('ob_district_id =' => trim($row['A']), 'ob_id =' => trim($row['B'])),
                        ));
                        if (!$habitation_details) {
                            $errorMessages[] = "Block Code not mapped with the mentioend District Code. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of village code
                    $cellPosition = "C" . $index;
                    // check the length of village code
                    if (strlen(trim($row['C'])) != 0) {
                        if (strlen((trim($row['C']))) > 9) { // code can not be greater than 9
                            $errorMessages[] = "Village Code cannot be greater than 9 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['C'])))){
                                $errorMessages[] = "Village Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Village Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // check for the unique district code
                        // Get Block details from DB table for particular habitation id
                        $habitation_details = $this->OoscVillage->find('first', array(
                            'conditions' => array('ov_district_id =' => trim($row['A']), 'ov_block_id =' => trim($row['B']), 'ov_id' => trim($row['C'])),
                        ));
                        if (!$habitation_details) {
                            $errorMessages[] = "Village Code not mapped with the mentioend District, Block, Cluster & Panchayat Code. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of habitation code
                    $cellPosition = "D" . $index;
                    // check the length of habitation code
                    if (strlen(trim($row['D'])) != 0) {
                        if (strlen((trim($row['D']))) > 15) { // code can not be greater than 15
                            $errorMessages[] = "Habitation Code cannot be greater than 15 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['D'])))){
                                $errorMessages[] = "Habitation Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Habitation Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);

                    
                    //Validation of habitation name in English
                    $cellPosition = "E" . $index;
                    if (strlen(trim($row['E'])) == 0) {
                        $errorMessages[] = "Habitation Name In English cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['E']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of habitation name in Hindi
                    $cellPosition = "F" . $index;
                    if (strlen(trim($row['F'])) == 0) {
                        $errorMessages[] = "Habitation Name In Hindi cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['F']), PHPExcel_Cell_DataType::TYPE_STRING);

                    //Validation of habitation status
                    $cellPosition = "G" . $index;
                    if (strlen(trim($row['G'])) == 0) {
                        $errorMessages[] = "Habitation Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['G'])) || !(trim($row['G']) == 0 || trim($row['G']) == 1)) {
                        $errorMessages[] = "Habitation Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['G']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Keep errors in excel
                    $cellPosition = "H" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        //Get All Languages
                        //
                        //As of now we are only working on only 2 languages
                        //to work the same dynamicly uncomment the following line and comment the hardcoded data.
                        //But make sure to customize the changes in sample template and in the code according to the sample template.
                        //                    $languages = $this->OoscLanguage->getAll();
                        $languages = [
                            0 => [
                                'OoscLanguage' => [
                                    'ol_id' => 1,
                                    'ol_language_name' => 'English',
                                    'ol_language_short_code' => 'en',
                                    'ol_is_default' => 1,
                                    'ol_status' => 1,
                                ]
                            ],
                            1 => [
                                'OoscLanguage' => [
                                    'ol_id' => 2,
                                    'ol_language_name' => 'हिंदी',
                                    'ol_language_short_code' => 'hi',
                                    'ol_is_default' => 0,
                                    'ol_status' => 1,
                                ]
                            ]
                        ];
                        $habitation_details['OoscHabitation'] = array(
                            'oh_district_id' => htmlentities(trim($row['A'])),
                            'oh_block_id' => htmlentities(trim($row['B'])),
                            'oh_village_id' => htmlentities(trim($row['C'])),
                            'oh_id' => htmlentities(trim($row['D'])),
                            'oh_habitation_name' => ucwords(htmlentities(trim($row['E']))),
                            'oh_status' => trim(str_replace(',', '', $row['G'])),
                            'oh_date_added' => date("Y-m-d H:i:s")
                        );
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $habitation_details_tmp = $this->OoscHabitation->getHabitation(trim($row['D']));
                        if ($habitation_details_tmp) {
                            $this->OoscHabitation->id = $habitation_details_tmp['OoscHabitation']['oh_id'];
                            unset($habitation_details['OoscHabitation']['oh_date_added']);
                        } else {
                            $this->OoscHabitation->create();
                        }
                        
                        $this->OoscHabitation->create();
                        if ($this->OoscHabitation->save($habitation_details)) {
                            //Insert and Update details in Habitation Table
                            if (isset($languages)) {
                                foreach ($languages as $language) {
                                    if ($language['OoscLanguage']['ol_id'] == 1) { // for English
                                        $habitation_lang_details['OoscHabitationDetail'] = array(
                                            'ohd_habitation_id' => htmlentities(trim($row['D'])),
                                            'ohd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ohd_habitation_name' => htmlentities(trim($row['E'])),
                                        );
                                    }

                                    if ($language['OoscLanguage']['ol_id'] == 2) { // for Hindi
                                        $habitation_lang_details['OoscHabitationDetail'] = array(
                                            'ohd_habitation_id' => htmlentities(trim($row['D'])),
                                            'ohd_language_id' => $language['OoscLanguage']['ol_id'],
                                            'ohd_habitation_name' => htmlentities(trim($row['F'])),
                                        );
                                    }
                                    $languageDataExist = $this->OoscHabitationDetail->checkRecordExists(trim($row['D']), $language['OoscLanguage']['ol_id']);
                                    if ($languageDataExist) {
                                        //Update Details in Habitation Details Table
                                        $this->OoscHabitationDetail->id = (int) $languageDataExist;
                                    } else {
                                        //Insert Details in Habitation Details Table
                                        $this->OoscHabitationDetail->create();
                                    }
                                    $this->OoscHabitationDetail->save($habitation_lang_details);
                                }
                            }
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'Habitation');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/habitation_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            print_r($ex->getMessage());
        }
    }
    
    /**
     * @use used to import the school data
     * @author Amit Kumar Maurya
     * @param type $importJob
     */
    private function importSchool($importJob){
        try{
            // update job status to In Progress
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 2,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
            // start the import process
            //Include the PHPExcel library
            require_once APP . 'Vendor/PHPExcel/IOFactory.php';   //Make sure you have this library in your folder at defined location

            $filename = $importJob['oij_file_name'];
            $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $filename;
            //Define Filename and set the path in a variable
            //	$fileName = 'test.xlsx';
            //	$uploaded_file_path = $fileName;  //Set the path of your file here
            //	$uploaded_file_path = '/var/www/html/oosc-prototype/app/webroot/files/export_excel/district_data1611236563.xlsx';  //Set the path of your file here
            //Code to read the excel file with PHPExcel
            ini_set("memory_limit", "-1");
            $inputFileType = PHPExcel_IOFactory::identify($uploaded_file_path);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($uploaded_file_path);
            $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
            // verify the headers to check the uploaded template is in correct format or not
            $header = $sheetData[1];
            // remove header data
            unset($sheetData[1]);
            if ($header['A'] == 'district_code'
                    && $header['B'] == 'assembly_code'
                    && $header['C'] == 'block_code'
                    && $header['D'] == 'cluster_code'
                    && $header['E'] == 'panchayat_code'
                    && $header['F'] == 'comma_separated_multiple_village_code'
                    && $header['G'] == 'school_code'
                    && $header['H'] == 'school_name'
                    && $header['I'] == 'rural_urban_status'
                    && $header['J'] == 'is_school a_special_training_center'
                    && $header['K'] == 'status'
            ) {

                $errorFileName = 'validated_schools';
                // create a new spreadsheet to store the 
                $objPHPExcel = new PHPExcel(); // Create new PHPExcel object
                // Create Header
                $activeSheet = $objPHPExcel->setActiveSheetIndex(0);
                $activeSheet->setCellValue('A1', $header['A']);
                $activeSheet->setCellValue('B1', $header['B']);
                $activeSheet->setCellValue('C1', $header['C']);
                $activeSheet->setCellValue('D1', $header['D']);
                $activeSheet->setCellValue('E1', $header['E']);
                $activeSheet->setCellValue('F1', $header['F']);
                $activeSheet->setCellValue('G1', $header['G']);
                $activeSheet->setCellValue('H1', $header['H']);
                $activeSheet->setCellValue('I1', $header['I']);
                $activeSheet->setCellValue('J1', $header['J']);
                $activeSheet->setCellValue('K1', $header['K']);
                $activeSheet->setCellValue('L1', 'error_messages');

                // error style
                $errorStyle = array(
                    'fill' => array(
                        'type' => PHPExcel_Style_Fill::FILL_SOLID,
                        'color' => array('rgb' => 'FF0000')
                    )
                );

                $errorCounter = 0;

                // validate the data
                foreach ($sheetData as $index => $row) {
                    $errorMessages = [];
                    
                    //Validate the disctrict code
                    $cellPosition = "A" . $index;
                    if (strlen(trim($row['A'])) != 0) {
                        if (strlen(trim($row['A'])) > 4) { // code can not be greater than 4
                            $errorMessages[] = "District Code cannot be greater than 4 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric(trim($row['A']))){
                                $errorMessages[] = "District Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "District Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // Get district details from DB table for particular district id.
                        $district_details = $this->OoscDistrict->getDistrict(trim($row['A']));
                        if (!$district_details) {
                            $errorMessages[] = "District Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['A']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of assembly code
                    $cellPosition = "B" . $index;
                    // check the length of assembly code
                    if (strlen(trim($row['B'])) != 0) {
                        if (strlen((trim($row['B']))) > 7) { // code can not be greater than 7
                            $errorMessages[] = "Assembly Code cannot be greater than 7 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['B'])))){
                                $errorMessages[] = "Assembly Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        //No erro because Assembly can be blank
                    }
                    if (empty($errorMessages) && (strlen(trim($row['B'])) != 0)) {
                        // Get Assembly details from DB table for particular assembly id
                        $assembly_details = $this->OoscAssembly->getAssembly(trim($row['B']));
                        if (!$assembly_details) {
                            $errorMessages[] = "Assembly Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['B']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of block code
                    $cellPosition = "C" . $index;
                    // check the length of block code
                    if (strlen(trim($row['C'])) != 0) {
                        if (strlen((trim($row['C']))) > 6) { // code can not be greater than 6
                            $errorMessages[] = "Block Code cannot be greater than 6 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['C'])))){
                                $errorMessages[] = "Block Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "Block Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // Get Block details from DB table for particular school id
                        $school_details = $this->OoscBlock->find('first', array(
                            'conditions' => array('ob_district_id =' => trim($row['A']), 'ob_id =' => trim($row['C'])),
                        ));
                        if (!$school_details) {
                            $errorMessages[] = "Either Block Code does not exist in the system or not mapped with the mentioned District Code. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['C']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of cluster code
                    $cellPosition = "D" . $index;
                    // check the length of cluster code
                    if (strlen(trim($row['D'])) != 0) {
                        if (strlen((trim($row['D']))) > 10) { // code can not be greater than 10
                            $errorMessages[] = "Cluster Code cannot be greater than 10 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['D'])))){
                                $errorMessages[] = "Cluster Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        //No erro because Cluster can be blank
                    }
                    if (empty($errorMessages) && (strlen(trim($row['D'])) != 0)) {
                        // Get Cluster details from DB table for particular school id
                        $school_details = $this->OoscCluster->find('first', array(
                            'conditions' => array('oc_id' => trim($row['D'])),
                        ));
                        if (!$school_details) {
                            $errorMessages[] = "Cluster Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['D']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of panchayat code
                    $cellPosition = "E" . $index;
                    // check the length of Panchayatpanchayat code
                    if (strlen(trim($row['E'])) != 0) {
                        if (strlen((trim($row['E']))) > 9) { // code can not be greater than 9
                            $errorMessages[] = "Panchayat Code cannot be greater than 9 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['E'])))){
                                $errorMessages[] = "Panchayat Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        //No erro because Panchayat can be blank
                    }
                    if (empty($errorMessages) && (strlen(trim($row['E'])) != 0)) {
                        // Get Panchayat details from DB table for particular school id
                        $school_details = $this->OoscPanchayat->find('first', array(
                            'conditions' => array('op_id' => trim($row['E'])),
                        ));
                        if (!$school_details) {
                            $errorMessages[] = "Panchayat Code does not exist in the system. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['E']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of village code
                    $cellPosition = "F" . $index;
                    // check the length of village code
                    if (strlen(trim($row['F'])) != 0) {
                        // explode the comma seperated values
                        $village_codes = explode(',', trim($row['F']));
                        foreach ($village_codes as $village_code){
                            if (strlen($village_code) > 9) { // code can not be greater than 9
                                $errorMessages[] = "Village Code(" . $village_code . ") cannot be greater than 9 digits. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            } else {
                                if(!is_numeric($village_code)){
                                    $errorMessages[] = "Village Code(" . $village_code . ") can only be numbers. - " . $cellPosition;
                                    $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                                }
                            }
                        }
                    } else {
                        $errorMessages[] = "Village Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    if (empty($errorMessages)) {
                        // explode the comma seperated values
                        $village_codes = explode(',', trim($row['F']));
                        foreach ($village_codes as $village_code){
                            // Get Village details from DB table for particular school id
                            $school_details = $this->OoscVillage->find('first', array(
                                'conditions' => array('ov_district_id =' => trim($row['A']), 'ov_block_id =' => trim($row['C']), 'ov_id' => $village_code),
                            ));
                            if (!$school_details) {
                                $errorMessages[] = "Either Village Code (" . $village_code . ") does not eixst or not mapped with the mentioend District, Block Code. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['F']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of school code
                    $cellPosition = "G" . $index;
                    // check the length of school code
                    if (strlen(trim($row['G'])) != 0) {
                        if (strlen((trim($row['G']))) != 11) { // code must be having 11 digits
                            $errorMessages[] = "School Code must be having 11 digits. - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        } else {
                            if(!is_numeric((trim($row['G'])))){
                                $errorMessages[] = "School Code can only be numbers. - " . $cellPosition;
                                $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                            }
                        }
                    } else {
                        $errorMessages[] = "School Code cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['G']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of school name
                    $cellPosition = "H" . $index;
                    if (strlen(trim($row['H'])) == 0) {
                        $errorMessages[] = "School Name cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['H']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Validation of rural/urban status
                    $cellPosition = "I" . $index;
                    if (strlen(trim($row['I'])) == 0) {
                        $errorMessages[] = "Rural/Urban Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!(trim($row['I']) == 1 || trim($row['I']) == 2)) {
                        $errorMessages[] = "Rural/Urban Status can only be 1 or 2. 1 for Rural and 2 for Urban. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['I']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //is_school a_special_training_center validation
                    $cellPosition = "J" . $index;
                    if (strlen(trim($row['J'])) == 0) {
                        $errorMessages[] = "is_school a_special_training_center cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else {
                        if(!in_array(trim($row['J']), array(1,2,3))){
                            $errorMessages[] = "is_school a_special_training_center can contain only 1,2 Or 3. 1 for No, 2 for Yes, Residential Special Training Center, 3 for Yes, Non-Residential Special Training Center  - " . $cellPosition;
                            $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                        }
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['J']), PHPExcel_Cell_DataType::TYPE_STRING);

                    $cellPosition = "K" . $index;
                    // validation of district status
                    if (strlen(trim($row['K'])) == 0) {
                        $errorMessages[] = "School Status cannot be empty. - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    } else if (!is_numeric(trim($row['K'])) || !(trim($row['K']) == 0 || trim($row['K']) == 1)) {
                        $errorMessages[] = "School Status can only be 0 (for disable) or 1 (for enable). - " . $cellPosition;
                        $activeSheet->getStyle($cellPosition)->applyFromArray($errorStyle);
                    }
                    $activeSheet->setCellValueExplicit($cellPosition, trim($row['K']), PHPExcel_Cell_DataType::TYPE_STRING);
                    
                    //Keep errors in excel
                    $cellPosition = "L" . $index;
                    if (!empty($errorMessages)) {
                        $activeSheet->setCellValue($cellPosition, implode("\n", $errorMessages));
                        $activeSheet->getRowDimension($index)->setRowHeight(-1);
                        $activeSheet->getStyle($cellPosition)->getAlignment()->setWrapText(true);
                        $errorCounter += count($errorMessages);
                    }
                }

                if ($errorCounter > 0) {
                    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $errorFileName . '.xlsx';
                    $objWriter->save($uploaded_file_path);
                    $downloadLink = Configure::read('SITE_URL') . "files/export_excel" . DS . $errorFileName . '.xlsx';
                    //Send Notification
                    $this->sendNotification('1005', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                    //$this->_flash('Error found in uploaded sheet. <a>Download</a>', "danger");
                } else {
                    // if no error found insert into DB
                    foreach ($sheetData as $index => $row) {
                        
                        if(trim($row['J']) == '1'){
                            $school_special_training_center_status = 241;
                        }else if(trim($row['J']) == '2'){
                            $school_special_training_center_status = 242;
                        }else if(trim($row['J']) == '3'){
                            $school_special_training_center_status = 243;
                        }
                        
                        $disecode_details['OoscDiseCode'] = array(
                            'odc_district_id' => htmlentities(trim($row['A'])),
                            'odc_assembly_id' => htmlentities(trim($row['B'])),
                            'odc_block_id' => htmlentities(trim($row['C'])),
                            'odc_cluster_id' => htmlentities(trim($row['D'])),
                            'odc_panchayat_id' => htmlentities(trim($row['E'])),
                            'odc_village_id' => htmlentities(trim(trim($row['F']), ',')),
                            'odc_dise_code' => htmlentities(trim($row['G'])),
                            'odc_school_name' => htmlentities(ucwords(trim($row['H']))),
                            'odc_rural_urban_status' => trim($row['I']),
                            'odc_school_special_training_center' => $school_special_training_center_status,
                            'odc_status' => trim(str_replace(',', '', $row['K'])),
                            'odc_date_added' => date("Y-m-d H:i:s")
                        );
                        // check for the data is already exist in the system or not
                        // if already exist then edit the same.
                        $create_update_status = 0;
                        $disecode_details_tmp = $this->OoscDiseCode->getDiseCode(trim($row['G']));
                        if ($disecode_details_tmp) {
                            $this->OoscDiseCode->id = $disecode_details_tmp['OoscDiseCode']['odc_id'];
                            unset($disecode_details['OoscDiseCode']['odc_date_added']);
                            $create_update_status = 1;
                        } else {
                            $this->OoscDiseCode->create();
                        }
                        
                        if ($this->OoscDiseCode->save($disecode_details)) {
                            $dice_code_id = $this->OoscDiseCode->id;
                            
                            //BOC: To update the area details in user Area Mapping table for Surveyor and Planning officer so that User will also be moved in case of school moved.
                            //Added by Arihant Jain on 11-March-2021
                            if ($create_update_status) {
                                
                                $district_id_for_user_area = isset($row['A']) && $row['A'] != '' ? $row['A'] : NULL;
                                $block_id_for_user_area = isset($row['C']) && $row['C'] != '' ? $row['C'] : NULL;
                                $cluster_id_for_user_area = isset($row['D']) && $row['D'] != '' ? $row['D'] : NULL;
                                $panchayat_id_for_user_area = isset($row['E']) && $row['E'] != '' ? $row['E'] : NULL;
                                
                                $this->OoscUserArea->updateAll(
                                    array('oua_district_id' => htmlentities(trim($district_id_for_user_area)), 'oua_block_id' => htmlentities(trim($block_id_for_user_area)), 'oua_cluster_id' => htmlentities(trim($cluster_id_for_user_area)), 'oua_panchayat_id' => htmlentities(trim($panchayat_id_for_user_area))), array('oua_dise_code_id' => (int) $dice_code_id)
                                );
                            }
                            //EOC: To update the area details in user Area Mapping table for Surveyor and Planning officer so that User will also be moved in case of school moved.
                            
                            //First deleting the entry of dise code in the table and then making entry for all selected village.
                            $this->OoscDiseCodeToVillage->deleteAll(array('OoscDiseCodeToVillage.odctv_dise_code_id' => trim($row['G'])));
                            $OoscDiseCode['village'] = explode(',', trim($row['F']));
                            //To make entry in the oosc_dise_code_to_villages table.
                            $diceCodeToVillageArray = array();
                            foreach($OoscDiseCode['village'] as $key => $village_id) {
                                if($village_id != '' && $village_id > 0) {
                                    $diceCodeToVillageArray[$key]['OoscDiseCodeToVillage'] = array(
                                        'odctv_dise_code_id' => $dice_code_id,
                                        'odctv_village_id' => htmlentities($village_id),
                                        'odctv_status' => 1,
                                        'odctv_date_added' => date("Y-m-d H:i:s")
                                    );
                                }
                            }
                            $this->OoscDiseCodeToVillage->saveall($diceCodeToVillageArray);
                        }
                    }
                    //Send Notification
                    $this->sendNotification('1004', 'User', $importJob['oij_user_id'], 'default', '', 'School');
                    //$this->_flash('District Data Imported Successfully.', "success");
                }
            } else {
                $downloadLink = Configure::read('SITE_URL') . "files/sample_xlsx/school_data.xlsx";
                //Send Notification
                $this->sendNotification('1006', 'User', $importJob['oij_user_id'], 'default', $downloadLink, $downloadLink);
                //$this->_flash('Uploaded sheet format is wrong.', "danger");
            }
            // update job status to Completed
            $this->OoscImportJob->id = $importJob['oij_id'];
            $this->OoscImportJob->save(array(
                'oij_status' => 3,
                'oij_date_updated' => date("Y-m-d H:i:s")
            ));
        } catch (Exception $ex) {
            print_r($ex->getMessage());
        }
    }
    
    /**
     * @use to import the masters from xlsx file
     * @author Amit Kumar Maurya
     */
    public function importMasters() {
        $params = $this->data;
//        print_r($_FILES);die;
        if(isset($_FILES['importFile']['tmp_name'])){
            if($_FILES['importFile']['size'] > 5242880){ // 5242880 Bytes == 5 MB
                $this->_flash('File size cannot be greater than ' . Configure::read('MAXIMUM_IMPORT_FILE_SIZE') . ' MB. <u><a style="color:white;" href="javascript://" data-toggle="modal" data-target="#import' . ucfirst($params['type']) . 'Popup">TRY AGAIN</a></u>', "danger");
            }else{
                require_once APP . 'Vendor/PHPExcel/IOFactory.php';
                ini_set("memory_limit", "-1");
                $objPHPExcel = PHPExcel_IOFactory::load($_FILES['importFile']['tmp_name']);
                $a = $objPHPExcel->getActiveSheet();
                $highestRow = $a->getHighestRow(); //  $highestRow will have the number of maximum row i.e. total number of rows filled in excel
                $maximum_rows = Configure::read('MAXIMUM_IMPORT_FILE_ROWS') + 1; // +1 for header
                if($highestRow > $maximum_rows){
                    $this->_flash('Uploaded sheet is having more than 10000 entries or delete empty <b>ROWS</b> from the sheet <a href="javascript://" data-toggle="modal" data-target="#import' . ucfirst($params['type']) . 'Popup">TRY AGAIN</a>', "danger");
                }else{
                    $fileName = $params['type'].'_data'. time() . '.xlsx';
                    $uploaded_file_path = WWW_ROOT . DS . 'files/export_excel' . DS . $fileName;
                    move_uploaded_file(
                            $_FILES['importFile']['tmp_name'],
                            $uploaded_file_path
                        );
                    $importData = array(
                        'oij_user_id' => (int) $this->Auth->user('ou_id'),
                        'oij_import_entity' => $params['type'],
                        'oij_file_name' => $fileName,
                        'oij_date_added' => date("Y-m-d H:i:s"),
                        'oij_status' => 1,
                    );
                    $this->OoscImportJob->create();
                    $this->OoscImportJob->save($importData);
                    $this->_flash('Sheet is added into the import process.', "success");
                }
            }
        }
        if($params['type'] == 'school'){
            $params['type'] = 'diseCode';
        }
        if($params['type'] == 'block'){
            $params['type'] = 'zone';
        }
        $this->redirect($params['type']."List");
    }
    
    // Function to add district
    public function addDistrict() {
        // Access permission
        $access_permission = false;
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Districts', 'url' => Router::url(array("controller" => 'systems', 'action' => 'districtList')))
        );
        $this->set('buttons', $buttons);
        // District name exists error variable
        $district_name_error = '';

        // To check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
                array("title" => "Districts", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
                array("title" => "Edit District", "url" => Router::url(array("controller" => "systems", "action" => "addDistrict", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit District");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check pemission to edit district
            if (parent::checkPermission('edit_district')) {
                $access_permission = true;
            }
            // Get district details from DB table for particular district id.
            $district_details = $this->OoscDistrict->getDistrict($this->params->pass[1]);

            //Set District name of all languages in variables to show up in the edit form
            $districtLanguageDetails = $this->OoscDistrictDetail->getDistrictDetails($this->params->pass[1]);
            if (isset($districtLanguageDetails)) {
                foreach ($districtLanguageDetails as $districtLanguageDetail) {
                    //Set array index for value persistent in the form
                    $district_details['OoscDistrict']['od_district_name_' . $districtLanguageDetail['OoscDistrictDetail']['odd_language_id']] = $districtLanguageDetail['OoscDistrictDetail']['odd_district_name'];
                }
            }
        } else {
            // Breadcumbs 
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
                array("title" => "Districts", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
                array("title" => "Add District", "url" => Router::url(array("controller" => "systems", "action" => "addDistrict"))),
            );
            // Set pagetitle
            $this->set('pagetitle', "Add District");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add district
            if (parent::checkPermission('add_district')) {
                $access_permission = true;
            }
            // District details 
            $district_details = array();
            $district_details['OoscDistrict'] = array(
                'od_id' => '',
                'od_district_name' => ''
            );
        }

        $this->set('edit', $edit);
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);

            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data in variable from request
                $district_number = $this->request->data['OoscDistrict']['district_number'];
                $district_name = $this->request->data['OoscDistrict']['district_name_' . $languages[0]['OoscLanguage']['ol_id']];
                // District details
                $district_details = array();
                $district_details['OoscDistrict'] = array(
                    'od_id' => htmlentities($district_number),
                    'od_district_name' => ucwords(htmlentities($district_name)),
                    'od_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscDistrict->find('count', array('conditions' => array('OR' => array('od_id' => $district_number, 'od_district_name' => $district_name), 'od_id !=' => $this->params->pass[1])));
                } else {
                    // Record count to check re-entry of district name 
                    $record_count = $this->OoscDistrict->find('count', array('conditions' => array('OR' => array('od_id' => $district_number, 'od_district_name' => $district_name))));
                }

                if ($record_count > 0) {
                    // Get district name error from DB table
                    $district_name_error = $this->Message->getMessage("1031", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update district 
                        $this->OoscDistrict->id = $this->params->pass[1];
                        unset($district_details['OoscDistrict']['od_date_added']);
                    } else {
                        // To add district
                        $this->OoscDistrict->create();
                    }

                    if ($this->OoscDistrict->save($district_details)) {

                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $district_name = $this->request->data['OoscDistrict']['district_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscDistrictDetail->checkRecordExists($district_number, $language['OoscLanguage']['ol_id']);
                                $district_lang_details = array();
                                $district_lang_details['OoscDistrictDetail'] = array(
                                    'odd_district_id' => htmlentities($district_number),
                                    'odd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'odd_district_name' => ucwords(htmlentities($district_name))
                                );

                                //Set array index for value persistent in the form
                                $district_details['OoscDistrict']['od_district_name_' . $language['OoscLanguage']['ol_id']] = $district_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscDistrictDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscDistrictDetail->create();
                                }
                                $this->OoscDistrictDetail->save($district_lang_details);
                            }
                        }
                        //Ends

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New District added.', json_encode($district_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1032", false), "success");
                            // Redirect to district list page
                            $this->redirect("districtList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'District updated.', json_encode($district_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1033", false), "success");
                            // Redirect to district list page
                            $this->redirect("districtList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'District Couldn\'t be added.', json_encode($district_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1034", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'District Couldn\'t be updated.', json_encode($district_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1035", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $district_name = $this->request->data['OoscDistrict']['district_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $district_details['OoscDistrict']['od_district_name_' . $language['OoscLanguage']['ol_id']] = $district_name;
                        }
                    }
                }
            }

            // Set district details in variable
            $this->set('district_details', $district_details);
            // Set district name error in variable
            $this->set('district_name_error', $district_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to show zones list
    public function zoneList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importBlockPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addZone')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
            array("title" => "Zones", "url" => Router::url(array("controller" => "systems", "action" => "zoneList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Zones");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'zoneList')) {
            // Check permission to view state
            if (parent::checkPermission('list_zone')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'zones');

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            //Search Listing
            $search = false;
            $zone_search_details = array();
            $zone_search_details['OoscZone'] = array(
                'search_term' => '',
                'district' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $zone_search_details['OoscZone'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ob_block_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ob_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['ob_district_id'] = $post_data['district'];
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['ob_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('zone_list_search_details')) {
                        $this->Session->delete('zone_list_search_details');
                    }
                    if ($this->Session->check('zone_list_search_details_conditions')) {
                        $this->Session->delete('zone_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('zone_list_search_details')) {
                        $this->Session->delete('zone_list_search_details');
                    }
                    if ($this->Session->check('zone_list_search_details_conditions')) {
                        $this->Session->delete('zone_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('zone_list_search_details', $zone_search_details);
                $this->Session->write('zone_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('zone_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('zone_list_search_details_conditions');
            }

            // Paginate in descending order
            $this->paginate['order'] = array('ob_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscBlock');

            if ($this->Session->check('zone_list_search_details')) {
                $this->set('zone_search_details', $this->Session->read('zone_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('zone_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('zone_search_details', $zone_search_details);
            }

            if (!empty($query) && count($query) > 0) {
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

    // Add Zone
    public function addZone() {
        // Access permission variable
        $access_permission = false;
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Zones', 'url' => Router::url(array("controller" => 'systems', 'action' => 'zoneList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        // Zone Name exists error variable
        $zone_name_error = '';

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'block', $this->params->pass[1]);
            $this->set('district_details', $district_details);

            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
                array("title" => "Zones", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
                array("title" => "Edit Zone", "url" => Router::url(array("controller" => "systems", "action" => "addZone", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Zone");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit state.
            if (parent::checkPermission('edit_zone')) {
                $access_permission = true;
            }
            // Get Zone details from DB table for particular zone id
            $zone_details = $this->OoscBlock->getBlock($this->params->pass[1]);

            //Set Zone name of all languages in variables to show up in the edit form
            $zoneLanguageDetails = $this->OoscBlockDetail->getBlockDetails($this->params->pass[1]);
            if (isset($zoneLanguageDetails)) {
                foreach ($zoneLanguageDetails as $zoneLanguageDetail) {
                    //Set array index for value persistent in the form
                    $zone_details['OoscBlock']['ob_block_name_' . $zoneLanguageDetail['OoscBlockDetail']['obd_language_id']] = $zoneLanguageDetail['OoscBlockDetail']['obd_block_name'];
                }
            }
        } else {
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
                array("title" => "Zones", "url" => Router::url(array("controller" => "systems", "action" => "zoneList"))),
                array("title" => "Add Zone", "url" => Router::url(array("controller" => "systems", "action" => "addZone"))),
            );
            // Set breadcumbs
            $this->set('pagetitle', "Add Zone");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Zone
            if (parent::checkPermission('add_zone')) {
                $access_permission = true;
            }
            // Zone details 
            $zone_details = array();
            $zone_details['OoscBlock'] = array(
                'ob_id' => '',
                'ob_block_name' => '',
                'ob_district_id' => '',
                'ob_date_added' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data into variable from request
                $zone_number = $this->request->data['OoscBlock']['zone_number'];
                $zone_name = $this->request->data['OoscBlock']['zone_name_' . $languages[0]['OoscLanguage']['ol_id']];
                $district_id = $this->request->data['OoscBlock']['district_id'];
                // Zone details
                $zone_details = array();
                $zone_details['OoscBlock'] = array(
                    'ob_id' => htmlentities($zone_number),
                    'ob_block_name' => ucwords(htmlentities($zone_name)),
                    'ob_district_id' => htmlentities($district_id),
                    'ob_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Zone name for other Zone id
                    $record_count = $this->OoscBlock->find('count', array('conditions' => array('ob_block_name' => $zone_name, 'ob_district_id' => $district_id, 'ob_id !=' => $zone_number)));
                }else{
                    $record_count = $this->OoscBlock->find('count', array('conditions' => array('ob_id' => $zone_number)));
                }
                
                if ($record_count > 0) {
                    // Get zone name exist error from DB table
                    $zone_name_error = $this->Message->getMessage("1038", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update zone
                        $this->OoscBlock->id = $this->params->pass[1];
                        unset($zone_details['OoscBlock']['ob_date_added']);
                    } else {
                        // To add zone
                        $this->OoscBlock->create();
                    }
                    if ($this->OoscBlock->save($zone_details)) {
                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $zone_name = $this->request->data['OoscBlock']['zone_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscBlockDetail->checkRecordExists($zone_number, $language['OoscLanguage']['ol_id']);
                                $zone_lang_details = array();
                                $zone_lang_details['OoscBlockDetail'] = array(
                                    'obd_block_id' => htmlentities($zone_number),
                                    'obd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'obd_block_name' => ucwords(htmlentities($zone_name))
                                );

                                //Set array index for value persistent in the form
                                $zone_details['OoscBlock']['ob_block_name_' . $language['OoscLanguage']['ol_id']] = $zone_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscBlockDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscBlockDetail->create();
                                }
                                $this->OoscBlockDetail->save($zone_lang_details);
                            }
                        }
                        //Ends

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Zone added.', json_encode($zone_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1039", false), "success");
                            // Redirect to zone list page
                            $this->redirect("zoneList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Zone updated.', json_encode($zone_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1040", false), "success");
                            // Redirect to state list page
                            $this->redirect("zoneList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Zone Couldn\'t be added.', json_encode($zone_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1041", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Zone Couldn\'t be updated.', json_encode($zone_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1042", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $zone_name = $this->request->data['OoscBlock']['zone_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $zone_details['OoscBlock']['ob_block_name_' . $language['OoscLanguage']['ol_id']] = $zone_name;
                        }
                    }
                }
            }
            // Set zone details in variable
            $this->set('zone_details', $zone_details);
            // Set zone name error in variable
            $this->set('zone_name_error', $zone_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    //Function to show assemblies list
    public function assemblyList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importAssemblyPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addAssembly')))
        );
        // Set buttons in variable
        // Breadcumbs
        $this->set('buttons', $buttons);
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
            array("title" => "Assemblies", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Assemblies");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'assemblyList')) {
            // Check permission to view assembly
            if (parent::checkPermission('list_assembly')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'assemblies');

            //Search Listing
            $search = false;
            $assembly_search_details = array();
            $assembly_search_details['OoscAssembly'] = array(
                'search_term' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $assembly_search_details['OoscAssembly'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'oa_assembly_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'oa_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['oa_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('assembly_list_search_details')) {
                        $this->Session->delete('assembly_list_search_details');
                    }
                    if ($this->Session->check('assembly_list_search_details_conditions')) {
                        $this->Session->delete('assembly_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('assembly_list_search_details')) {
                        $this->Session->delete('assembly_list_search_details');
                    }
                    if ($this->Session->check('assembly_list_search_details_conditions')) {
                        $this->Session->delete('assembly_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('assembly_list_search_details', $assembly_search_details);
                $this->Session->write('assembly_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('assembly_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('assembly_list_search_details_conditions');
            }

            // Paginate in descending order
            $this->paginate['order'] = array('oa_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscAssembly');

            if ($this->Session->check('assembly_list_search_details')) {
                $this->set('assembly_search_details', $this->Session->read('assembly_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('assembly_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('assembly_search_details', $assembly_search_details);
            }

            if (!empty($query) && count($query) > 0) {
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
    
    //Add Assembly
    public function addAssembly() {
        // Access permission variable
        $access_permission = false;
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Assemblies', 'url' => Router::url(array("controller" => 'systems', 'action' => 'assemblyList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        // Block Name exists error variable
        $assembly_name_error = '';

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
                array("title" => "Assemblies", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
                array("title" => "Edit Assembly", "url" => Router::url(array("controller" => "systems", "action" => "addAssembly", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Assembly");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit state.
            if (parent::checkPermission('edit_assembly')) {
                $access_permission = true;
            }
            // Get Assembly details from DB table for particular assembly id
            $assembly_details = $this->OoscAssembly->getAssembly($this->params->pass[1]);
            
            //Set Assembly name of all languages in variables to show up in the edit form
            $assemblyLanguageDetails = $this->OoscAssemblyDetail->getAssemblyDetails($this->params->pass[1]);
            
            if (isset($assemblyLanguageDetails)) {
                foreach ($assemblyLanguageDetails as $assemblyLanguageDetail) {
                    //Set array index for value persistent in the form
                    $assembly_details['OoscAssembly']['oa_assembly_name_' . $assemblyLanguageDetail['OoscAssemblyDetail']['oad_language_id']] = $assemblyLanguageDetail['OoscAssemblyDetail']['oad_assembly_name'];
                }
            }
        } else {
            
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
                array("title" => "Assemblies", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
                array("title" => "Add Assembly", "url" => Router::url(array("controller" => "systems", "action" => "addAssembly"))),
            );
            // Set breadcumbs
            $this->set('pagetitle', "Add Assembly");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Assembly
            if (parent::checkPermission('add_assembly')) {
                $access_permission = true;
            }
            // Assembly details 
            $assembly_details = array();
            $assembly_details['OoscAssembly'] = array(
                'oa_id' => '',
                'oa_assembly_name' => '',
                'oa_date_added' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data into variable from request
                $assembly_number = $this->request->data['OoscAssembly']['assembly_number'];
                $assembly_name = $this->request->data['OoscAssembly']['assembly_name_' . $languages[0]['OoscLanguage']['ol_id']];
                // Block details
                $assembly_details = array();
                $assembly_details['OoscAssembly'] = array(
                    'oa_id' => htmlentities($assembly_number),
                    'oa_assembly_name' => ucwords(htmlentities($assembly_name)),
                    'oa_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Block name for other Block id
                    $record_count = $this->OoscAssembly->find('count', array('conditions' => array('oa_assembly_name' => $assembly_name, 'oa_id !=' => $assembly_number)));
                }else{
                    $record_count = $this->OoscAssembly->find('count', array('conditions' => array('OR' => array('oa_assembly_name' => $assembly_name, 'oa_id' => $assembly_number))));
                }
                
                if ($record_count > 0) {
                    // Get block name exist error from DB table
                    $assembly_name_error = $this->Message->getMessage("1139", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update assembly
                        $this->OoscAssembly->id = $this->params->pass[1];
                        unset($assembly_details['OoscAssembly']['oa_date_added']);
                    } else {
                        // To add assembly
                        $this->OoscAssembly->create();
                    }
                    if ($this->OoscAssembly->save($assembly_details)) {
                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $assembly_name = $this->request->data['OoscAssembly']['assembly_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscAssemblyDetail->checkRecordExists($assembly_number, $language['OoscLanguage']['ol_id']);
                                $assembly_lang_details = array();
                                $assembly_lang_details['OoscAssemblyDetail'] = array(
                                    'oad_assembly_id' => htmlentities($assembly_number),
                                    'oad_language_id' => $language['OoscLanguage']['ol_id'],
                                    'oad_assembly_name' => ucwords(htmlentities($assembly_name))
                                );

                                //Set array index for value persistent in the form
                                $assembly_details['OoscAssembly']['oa_assembly_name_' . $language['OoscLanguage']['ol_id']] = $assembly_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscAssemblyDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscAssemblyDetail->create();
                                }
                                $this->OoscAssemblyDetail->save($assembly_lang_details);
                            }
                        }
                        //Ends
                        
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Assembly added.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1140", false), "success");
                            // Redirect to assembly list page
                            $this->redirect("assemblyList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly updated.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1141", false), "success");
                            // Redirect to assembly list page
                            $this->redirect("assemblyList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly Couldn\'t be added.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1142", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly Couldn\'t be updated.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1143", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $assembly_name = $this->request->data['OoscAssembly']['assembly_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $assembly_details['OoscAssembly']['oa_assembly_name_' . $language['OoscLanguage']['ol_id']] = $assembly_name;
                        }
                    }
                }
            }
            // Set assembly details in variable
            $this->set('assembly_details', $assembly_details);
            // Set assembly name error in variable
            $this->set('assembly_name_error', $assembly_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    // Function to show cdblocks list
    public function cdblockList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importCdblockPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addCdblock')))
        );
        // Set buttons in variable
        // Breadcumbs
        $this->set('buttons', $buttons);
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
            array("title" => "CDBlocks", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "CDBlocks");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'cdblockList')) {
            // Check permission to view assembly
            if (parent::checkPermission('list_cdblock')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'cdblocks');

            //Search Listing
            $search = false;
            $cdblock_search_details = array();
            $cdblock_search_details['OoscCdblock'] = array(
                'search_term' => '',
                'district' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $cdblock_search_details['OoscCdblock'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ocb_cdblock_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ocb_id LIKE' => '%' . trim($post_data['search_term']) . '%',
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['ocb_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('cdblock_list_search_details')) {
                        $this->Session->delete('cdblock_list_search_details');
                    }
                    if ($this->Session->check('cdblock_list_search_details_conditions')) {
                        $this->Session->delete('cdblock_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('cdblock_list_search_details')) {
                        $this->Session->delete('cdblock_list_search_details');
                    }
                    if ($this->Session->check('cdblock_list_search_details_conditions')) {
                        $this->Session->delete('cdblock_list_search_details_conditions');
                    }
                }
            }
            
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('cdblock_list_search_details', $cdblock_search_details);
                $this->Session->write('cdblock_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('cdblock_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('cdblock_list_search_details_conditions');
            }
            
            //Paginate in descending order
            $this->paginate['order'] = array('ocb_date_updated' => 'desc');            
            $this->Paginator->settings = $this->paginate;            
            $query = $this->paginate('OoscCdblock');
            
            if ($this->Session->check('cdblock_list_search_details')) {
                $this->set('cdblock_search_details', $this->Session->read('cdblock_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('cdblock_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('cdblock_search_details', $cdblock_search_details);
            }

            if (!empty($query) && count($query) > 0) {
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
    
    // Add CDBlock
    public function addCdblock() {
        // Access permission variable
        $access_permission = false;
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All CDBlocks', 'url' => Router::url(array("controller" => 'systems', 'action' => 'cdblockList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        // CDBlock Name exists error variable
        $cdblock_name_error = '';

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {

            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
                array("title" => "CDBlocks", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
                array("title" => "Edit CDBlock", "url" => Router::url(array("controller" => "systems", "action" => "addCdblock", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit CDBlock");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit state.
            if (parent::checkPermission('edit_cdblock')) {
                $access_permission = true;
            }
            // Get CDBlock details from DB table for particular assembly id
            $cdblock_details = $this->OoscCdblock->getCdblock($this->params->pass[1]);
            
            //Set Cdblock name of all languages in variables to show up in the edit form
            $cdblockLanguageDetails = $this->OoscCdblockDetail->getCdblockDetails($this->params->pass[1]);
            
            if (isset($cdblockLanguageDetails)) {
                foreach ($cdblockLanguageDetails as $cdblockLanguageDetail) {
                    //Set array index for value persistent in the form
                    $cdblock_details['OoscCdblock']['ocb_cdblock_name_' . $cdblockLanguageDetail['OoscCdblockDetail']['ocbd_language_id']] = $cdblockLanguageDetail['OoscCdblockDetail']['ocbd_cdblock_name'];
                }
            }
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
                array("title" => "CDBlocks", "url" => Router::url(array("controller" => "systems", "action" => "cdblockList"))),
                array("title" => "Add CDBlock", "url" => Router::url(array("controller" => "systems", "action" => "addCdblock"))),
            );
            // Set breadcumbs
            $this->set('pagetitle', "Add CDBlock");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Assembly
            if (parent::checkPermission('add_cdblock')) {
                $access_permission = true;
            }
            // CDBlock details 
            $cdblock_details = array();
            $cdblock_details['OoscCdblock'] = array(
                'ocb_id' => '',
                'ocb_cdblock_name' => '',
                'ocb_date_added' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // To check request data
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data into variable from request
                $cdblock_number = $this->request->data['OoscCdblock']['cdblock_number'];
                $cdblock_name = $this->request->data['OoscCdblock']['cdblock_name_' . $languages[0]['OoscLanguage']['ol_id']];
                // CDBlock details
                $cdblock_details = array();
                $cdblock_details['OoscCdblock'] = array(
                    'ocb_id' => $cdblock_number,
                    'ocb_cdblock_name' => ucwords($cdblock_name),
                    'ocb_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of CDBlock name for other CDBlock id
                    $record_count = $this->OoscCdblock->find('count', array('conditions' => array('ocb_cdblock_name' => $cdblock_name, 'ocb_id !=' => $cdblock_number)));
                }else{
                    $record_count = $this->OoscCdblock->find('count', array('conditions' => array('ocb_id' => $cdblock_number)));
                }
                
                if ($record_count > 0) {
                    // Get CDBlock name exist error from DB table
                    $cdblock_name_error = $this->Message->getMessage("1144", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update cdblock
                        $this->OoscCdblock->id = $this->params->pass[1];
                        unset($cdblock_details['OoscCdblock']['ocb_date_added']);
                    } else {
                        // To add cdblock
                        $this->OoscCdblock->create();
                    }
                    if ($this->OoscCdblock->save($cdblock_details)) {
                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $cdblock_name = $this->request->data['OoscCdblock']['cdblock_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscCdblockDetail->checkRecordExists($cdblock_number, $language['OoscLanguage']['ol_id']);
                                $cdblock_lang_details = array();
                                $cdblock_lang_details['OoscCdblockDetail'] = array(
                                    'ocbd_cdblock_id' => $cdblock_number,
                                    'ocbd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ocbd_cdblock_name' => ucwords($cdblock_name)
                                );

                                //Set array index for value persistent in the form
                                $cdblock_details['OoscCdblock']['ocb_cdblock_name_' . $language['OoscLanguage']['ol_id']] = $cdblock_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscCdblockDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscCdblockDetail->create();
                                }
                                $this->OoscCdblockDetail->save($cdblock_lang_details);
                            }
                        }
                        //Ends
                        
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New CDBlock added.', json_encode($cdblock_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1145", false), "success");
                            // Redirect to cdblock list page
                            $this->redirect("cdblockList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'CDBlock updated.', json_encode($cdblock_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1146", false), "success");
                            // Redirect to cdblock list page
                            $this->redirect("cdblockList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'CDBlock Couldn\'t be added.', json_encode($cdblock_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1147", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'CDBlock Couldn\'t be updated.', json_encode($cdblock_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1148", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $cdblock_name = $this->request->data['OoscCdblock']['cdblock_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $cdblock_details['OoscCdblock']['ocb_cdblock_name_' . $language['OoscLanguage']['ol_id']] = $cdblock_name;
                        }
                    }
                }
            }
            // Set cdblock details in variable
            $this->set('cdblock_details', $cdblock_details);
            // Set cdblock name error in variable
            $this->set('cdblock_name_error', $cdblock_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to show Clusters list
    public function clusterList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importClusterPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addCluster')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
            array("title" => "Clusters", "url" => Router::url(array("controller" => "systems", "action" => "clusterList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Clusters");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'clusterList')) {
            // Check permission to view state
            if (parent::checkPermission('list_cluster')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $conditions = array();

            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'clusters');

            $search = false;
            $cluster_search_details = array();
            $cluster_search_details['OoscCluster'] = array(
                'search_term' => '',
                'status' => ''
            );

            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $cluster_search_details['OoscCluster'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'oc_cluster_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'oc_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['oc_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('cluster_list_search_details')) {
                        $this->Session->delete('cluster_list_search_details');
                    }
                    if ($this->Session->check('cluster_list_search_details_conditions')) {
                        $this->Session->delete('cluster_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('cluster_list_search_details')) {
                        $this->Session->delete('cluster_list_search_details');
                    }
                    if ($this->Session->check('cluster_list_search_details_conditions')) {
                        $this->Session->delete('cluster_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('cluster_list_search_details', $cluster_search_details);
                $this->Session->write('cluster_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('cluster_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('cluster_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }

            // Paginate in descending order
            $this->paginate['order'] = array('oc_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscCluster');

            if ($this->Session->check('cluster_list_search_details')) {
                $this->set('cluster_search_details', $this->Session->read('cluster_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('cluster_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('cluster_search_details', $cluster_search_details);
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

    // Add Cluster
    public function addCluster() {
        // Access permission variable
        $access_permission = false;
        // Logged User To chekc Logged in user is super admin or not 
        $logged_user = $this->Auth->user();
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Clusters', 'url' => Router::url(array("controller" => 'systems', 'action' => 'clusterList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
                array("title" => "Clusters", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
                array("title" => "Edit Cluster", "url" => Router::url(array("controller" => "systems", "action" => "addCluster", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Cluster");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit cluster.
            if (parent::checkPermission('edit_cluster')) {
                $access_permission = true;
            }

            // Get Cluster details from DB table for particular Cluster ID
            $cluster_details = $this->OoscCluster->getCluster($this->params->pass[1]);
            
            //Set Cluster name of all languages in variables to show up in the edit form
            $clusterLanguageDetails = $this->OoscClusterDetail->getClusterDetails($this->params->pass[1]);
            if (isset($clusterLanguageDetails)) {
                foreach ($clusterLanguageDetails as $clusterLanguageDetail) {
                    //Set array index for value persistent in the form
                    $cluster_details['OoscCluster']['oc_cluster_name_' . $clusterLanguageDetail['OoscClusterDetail']['ocd_language_id']] = $clusterLanguageDetail['OoscClusterDetail']['ocd_cluster_name'];
                }
            }
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
                array("title" => "Clusters", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
                array("title" => "Add Cluster", "url" => Router::url(array("controller" => "systems", "action" => "addCluster"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Cluster");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Cluster
            if (parent::checkPermission('add_cluster')) {
                $access_permission = true;
            }

            // Cluster details 
            $cluster_details = array();
            $cluster_details['OoscCluster'] = array(
                'oc_cluster_name' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // Cluster Name exists error variable
            $cluster_name_error = '';

            // If Logged in User is Super Admin 
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                extract($this->request->data);
                
                $cluster_details = array();
                $cluster_details['OoscCluster'] = array(
                    'oc_id' => htmlentities($OoscCluster['cluster_number']),
                    'oc_cluster_name' => ucwords(htmlentities($OoscCluster['cluster_name_' . $languages[0]['OoscLanguage']['ol_id']])),
                    'oc_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Cluster name for other Cluster id
                    $record_count = $this->OoscCluster->find('count', array('conditions' => array('oc_cluster_name' => $OoscCluster['cluster_name_' . $languages[0]['OoscLanguage']['ol_id']], 'oc_id !=' => $OoscCluster['cluster_number'])));
                }else{
                    $record_count = $this->OoscCluster->find('count', array('conditions' => array('oc_id' => $OoscCluster['cluster_number'])));
                }
                
                if ($record_count > 0) {
                    // Get Cluster Name exist error from DB table
                    $cluster_name_error = $this->Message->getMessage("1048", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To Update Cluster
                        $this->OoscCluster->id = (int) $this->params->pass[1];
                        unset($cluster_details['OoscCluster']['oc_date_added']);
                    } else {
                        // To Add City
                        $this->OoscCluster->create();
                    }
                    if ($this->OoscCluster->save($cluster_details)) {

                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $cluster_name = $this->request->data['OoscCluster']['cluster_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscClusterDetail->checkRecordExists($OoscCluster['cluster_number'], $language['OoscLanguage']['ol_id']);
                                $cluster_lang_details = array();
                                $cluster_lang_details['OoscClusterDetail'] = array(
                                    'ocd_cluster_id' => htmlentities($OoscCluster['cluster_number']),
                                    'ocd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ocd_cluster_name' => ucwords(htmlentities($cluster_name))
                                );

                                //Set array index for value persistent in the form
                                $cluster_details['OoscCluster']['oc_cluster_name_' . $language['OoscLanguage']['ol_id']] = $cluster_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscClusterDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscClusterDetail->create();
                                }
                                $this->OoscClusterDetail->save($cluster_lang_details);
                            }
                        }
                        //Ends

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Cluster added.', json_encode($cluster_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1049", false), "success");
                            // Redirect to cluster list page
                            $this->redirect("clusterList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Cluster updated.', json_encode($cluster_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1050", false), "success");
                            // Redirect to cluster list page
                            $this->redirect("clusterList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Cluster Couldn\'t be added.', json_encode($cluster_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1051", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Cluster Couldn\'t be updated.', json_encode($cluster_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1052", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $cluster_name = $this->request->data['OoscCluster']['cluster_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $cluster_details['OoscCluster']['oc_cluster_name_' . $language['OoscLanguage']['ol_id']] = $cluster_name;
                        }
                    }
                }
            }
            // Set Cluster Details in variable
            $this->set('cluster_details', $cluster_details);
            // Set state name error in variable
            $this->set('cluster_name_error', $cluster_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to show Panchayat list
    public function panchayatList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importPanchayatPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addPanchayat')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
            array("title" => "Panchayats/Municipals", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Panchayats/Municipals");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'panchayatList')) {
            // Check permission to view state
            if (parent::checkPermission('list_panchayat')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $conditions = array();

            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'panchayats');

            
            $search = false;
            $panchayat_search_details = array();
            $panchayat_search_details['OoscPanchayat'] = array(
                'search_term' => '',
                'status' => ''
            );

            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $panchayat_search_details['OoscPanchayat'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'op_panchayat_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'op_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }
                    
                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['op_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('panchayat_list_search_details')) {
                        $this->Session->delete('panchayat_list_search_details');
                    }
                    if ($this->Session->check('panchayat_list_search_details_conditions')) {
                        $this->Session->delete('panchayat_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('panchayat_list_search_details')) {
                        $this->Session->delete('panchayat_list_search_details');
                    }
                    if ($this->Session->check('panchayat_list_search_details_conditions')) {
                        $this->Session->delete('panchayat_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('panchayat_list_search_details', $panchayat_search_details);
                $this->Session->write('panchayat_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('panchayat_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('panchayat_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }

            // Paginate in descending order
            $this->paginate['order'] = array('op_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscPanchayat');
            
            if ($this->Session->check('panchayat_list_search_details')) {
                $this->set('panchayat_search_details', $this->Session->read('panchayat_list_search_details'));
                
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('panchayat_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('panchayat_search_details', $panchayat_search_details);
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

    // Add Panchayat
    public function addPanchayat() {
        // Access permission variable
        $access_permission = false;
        // Logged User To chekc Logged in user is super admin or not 
        $logged_user = $this->Auth->user();
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Panchayats/Municipals', 'url' => Router::url(array("controller" => 'systems', 'action' => 'panchayatList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Panchayats", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Edit Panchayat/Municipal", "url" => Router::url(array("controller" => "systems", "action" => "addPanchayat", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Panchayat/Municipal");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit panchayat.
            if (parent::checkPermission('edit_panchayat')) {
                $access_permission = true;
            }

            //Get Panchayat details from DB table for particular Panchayat ID
            $panchayat_details = $this->OoscPanchayat->getPanchayat($this->params->pass[1]);
            
            //Set Panchayat name of all languages in variables to show up in the edit form
            $panchayatLanguageDetails = $this->OoscPanchayatDetail->getPanchayatDetails($this->params->pass[1]);
            if (isset($panchayatLanguageDetails)) {
                foreach ($panchayatLanguageDetails as $panchayatLanguageDetail) {
                    //Set array index for value persistent in the form
                    $panchayat_details['OoscPanchayat']['op_panchayat_name_' . $panchayatLanguageDetail['OoscPanchayatDetail']['opd_language_id']] = $panchayatLanguageDetail['OoscPanchayatDetail']['opd_panchayat_name'];
                }
            }
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Panchayats", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Add Panchayat/Municipal", "url" => Router::url(array("controller" => "systems", "action" => "addPanchayat"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Panchayat/Municipal");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Panchayat
            if (parent::checkPermission('add_panchayat')) {
                $access_permission = true;
            }

            // Panchayat details 
            $panchayat_details = array();
            $panchayat_details['OoscPanchayat'] = array(
                'op_panchayat_name' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // Panchayat Name exists error variable
            $panchayat_name_error = '';

            // If Logged in User is Super Admin 
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                extract($this->request->data);
                
                $panchayat_details = array();
                $panchayat_details['OoscPanchayat'] = array(
                    'op_id' => htmlentities($OoscPanchayat['panchayat_number']),
                    'op_panchayat_name' => ucwords(htmlentities($OoscPanchayat['panchayat_name_' . $languages[0]['OoscLanguage']['ol_id']])),
                    'op_date_added' => date("Y-m-d H:i:s")
                );

                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of panchayat name
                    $record_count = $this->OoscPanchayat->find('count', array('conditions' => array('op_panchayat_name' => $OoscPanchayat['panchayat_name_' . $languages[0]['OoscLanguage']['ol_id']], 'op_id !=' => $OoscPanchayat['panchayat_number'])));
                } else {
                    $record_count = $this->OoscPanchayat->find('count', array('conditions' => array('op_id' => $OoscPanchayat['panchayat_number'])));
                }

                if ($record_count > 0) {
                    // Get Panchayat Name exist error from DB table
                    $panchayat_name_error = $this->Message->getMessage("1053", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To Update Panchayat
                        $this->OoscPanchayat->id = (int) $this->params->pass[1];
                        unset($panchayat_details['OoscPanchayat']['op_date_added']);
                    } else {
                        // To Add Panchayat
                        $this->OoscPanchayat->create();
                    }
                    if ($this->OoscPanchayat->save($panchayat_details)) {

                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $panchayat_name = $this->request->data['OoscPanchayat']['panchayat_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscPanchayatDetail->checkRecordExists($OoscPanchayat['panchayat_number'], $language['OoscLanguage']['ol_id']);
                                $panchayat_lang_details = array();
                                $panchayat_lang_details['OoscPanchayatDetail'] = array(
                                    'opd_panchayat_id' => htmlentities($OoscPanchayat['panchayat_number']),
                                    'opd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'opd_panchayat_name' => ucwords(htmlentities($panchayat_name))
                                );

                                //Set array index for value persistent in the form
                                $panchayat_details['OoscPanchayat']['op_panchayat_name_' . $language['OoscLanguage']['ol_id']] = $panchayat_name;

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

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Panchayat added.', json_encode($panchayat_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1054", false), "success");
                            // Redirect to panchayat list page
                            $this->redirect("panchayatList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Panchayat updated.', json_encode($panchayat_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1055", false), "success");
                            // Redirect to panchayat list page
                            $this->redirect("panchayatList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Panchayat Couldn\'t be added.', json_encode($panchayat_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1056", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Panchayat Couldn\'t be updated.', json_encode($panchayat_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1057", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $panchayat_name = $this->request->data['OoscPanchayat']['panchayat_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $panchayat_details['OoscPanchayat']['op_panchayat_name_' . $language['OoscLanguage']['ol_id']] = $panchayat_name;
                        }
                    }
                }
            }

            // Set Panchayat Details in variable
            $this->set('panchayat_details', $panchayat_details);
            // Set panchayat name error in variable
            $this->set('panchayat_name_error', $panchayat_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to show Village list
    public function villageList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importVillagePopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addVillage')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
            array("title" => "Villages/Wards", "url" => Router::url(array("controller" => "systems", "action" => "villageList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Villages/Wards");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'villageList')) {
            // Check permission to view villages
            if (parent::checkPermission('list_village')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $conditions = array();

            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'villages');

            $show_district_filter = true;
            $search = false;
            $village_search_details = array();
            $village_search_details['OoscVillage'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                'status' => ''
            );

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            $this->set('show_district_filter', $show_district_filter);
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $village_search_details['OoscVillage'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ov_village_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ov_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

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
                    
                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['ov_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('village_list_search_details')) {
                        $this->Session->delete('village_list_search_details');
                    }
                    if ($this->Session->check('village_list_search_details_conditions')) {
                        $this->Session->delete('village_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('village_list_search_details')) {
                        $this->Session->delete('village_list_search_details');
                    }
                    if ($this->Session->check('village_list_search_details_conditions')) {
                        $this->Session->delete('village_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('village_list_search_details', $village_search_details);
                $this->Session->write('village_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('village_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('village_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }

            // Paginate in descending order
            $this->paginate['order'] = array('ov_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscVillage');

            if ($this->Session->check('village_list_search_details')) {
                $this->set('village_search_details', $this->Session->read('village_list_search_details'));
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('village_list_search_details')['OoscVillage']['district']);
                $this->set('block_details', $block_details);
                
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('village_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('village_search_details', $village_search_details);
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

    // Add Village
    public function addVillage() {
        // Access permission variable
        $access_permission = false;

        $logged_user = $this->Auth->user();
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Villages/Wards', 'url' => Router::url(array("controller" => 'systems', 'action' => 'villageList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
                array("title" => "Villages", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
                array("title" => "Edit Village", "url" => Router::url(array("controller" => "systems", "action" => "addVillage", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Village/Ward");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit village.
            if (parent::checkPermission('edit_village')) {
                $access_permission = true;
            }

            //Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'village', $this->params->pass[1]);
            $this->set('district_details', $district_details);

            //Get Village details from DB table for particular Village ID
            $village_details = $this->OoscVillage->getVillage($this->params->pass[1]);
            
            //Get All Blocks From DB Table
            $block_details = $this->OoscBlock->getAll($village_details['OoscVillage']['ov_district_id'], 1, 'village', $this->params->pass[1]);
            $this->set('block_details', $block_details);

            //Set Village name of all languages in variables to show up in the edit form
            $villageLanguageDetails = $this->OoscVillageDetail->getVillageDetails($this->params->pass[1]);
            if (isset($villageLanguageDetails)) {
                foreach ($villageLanguageDetails as $villageLanguageDetail) {
                    //Set array index for value persistent in the form
                    $village_details['OoscVillage']['ov_village_name_' . $villageLanguageDetail['OoscVillageDetail']['ovd_language_id']] = $villageLanguageDetail['OoscVillageDetail']['ovd_village_name'];
                }
            }
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
                array("title" => "Villages", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
                array("title" => "Add Village", "url" => Router::url(array("controller" => "systems", "action" => "addVillage"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Village/Ward");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Village
            if (parent::checkPermission('add_village')) {
                $access_permission = true;
            }

            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);

            // Village details
            $village_details = array();
            $village_details['OoscVillage'] = array(
                'ov_block_id' => '',
                'ov_village_name' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // Village Name exists error variable
            $village_name_error = '';

            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                extract($this->request->data);
                //Get District ID for Selected Block : Get Block Details Here
                $block = $this->OoscBlock->getBlock($OoscVillage['block']);
                $district_id = $block['OoscBlock']['ob_district_id'];

                $village_details = array();
                $village_details['OoscVillage'] = array(
                    'ov_district_id' => htmlentities($district_id),
                    'ov_block_id' => htmlentities($OoscVillage['block']),
                    'ov_id' => htmlentities($OoscVillage['village_number']),
                    'ov_village_name' => ucwords(htmlentities($OoscVillage['village_name_' . $languages[0]['OoscLanguage']['ol_id']])),
                    'ov_date_added' => date("Y-m-d H:i:s")
                );
                
                //Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($district_id, 1, 'village');
                $this->set('block_details', $block_details);

                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscVillage->find('count', array('conditions' => array('ov_village_name' => $OoscVillage['village_name_' . $languages[0]['OoscLanguage']['ol_id']], 'ov_block_id' => $OoscVillage['block'], 'ov_id !=' => $OoscVillage['village_number'])));
                } else {
                    $record_count = $this->OoscVillage->find('count', array('conditions' => array('ov_id' => $OoscVillage['village_number'])));
                }
                
                if ($record_count > 0) {
                    // Get Village Name exist error from DB table
                    $village_name_error = $this->Message->getMessage("1058", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To Update Village
                        $this->OoscVillage->id = (int) $this->params->pass[1];
                        unset($village_details['OoscVillage']['ov_date_added']);
                    } else {
                        // To Add Village
                        $this->OoscVillage->create();
                    }
                    if ($this->OoscVillage->save($village_details)) {

                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $village_name = $this->request->data['OoscVillage']['village_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscVillageDetail->checkRecordExists($OoscVillage['village_number'], $language['OoscLanguage']['ol_id']);
                                $village_lang_details = array();
                                $village_lang_details['OoscVillageDetail'] = array(
                                    'ovd_village_id' => htmlentities($OoscVillage['village_number']),
                                    'ovd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ovd_village_name' => ucwords(htmlentities($village_name))
                                );

                                //Set array index for value persistent in the form
                                $village_details['OoscVillage']['ov_village_name_' . $language['OoscLanguage']['ol_id']] = $village_name;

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

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Village added.', json_encode($village_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1059", false), "success");
                            // Redirect to village list page
                            $this->redirect("villageList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Village updated.', json_encode($village_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1060", false), "success");
                            // Redirect to village list page
                            $this->redirect("villageList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Village Couldn\'t be added.', json_encode($village_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1061", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Village Couldn\'t be updated.', json_encode($village_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1062", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $village_name = $this->request->data['OoscVillage']['village_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $village_details['OoscVillage']['ov_village_name_' . $language['OoscLanguage']['ol_id']] = $village_name;
                        }
                    }
                }
            }

            // Set Village Details in variable
            $this->set('village_details', $village_details);
            // Set village name error in variable
            $this->set('village_name_error', $village_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to show Habitation list
    public function habitationList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importHabitationPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addHabitation')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
            array("title" => "Habitations", "url" => Router::url(array("controller" => "systems", "action" => "habitationList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Habitations");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'habitationList')) {
            // Check permission to view habitations
            if (parent::checkPermission('list_habitation')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $conditions = array();

            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'habitations');

            $show_district_filter = true;
            $search = false;
            $habitation_search_details = array();
            $habitation_search_details['OoscHabitation'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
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
                    $habitation_search_details['OoscHabitation'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'oh_habitation_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'oh_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['oh_district_id'] = $post_data['district'];
                    }

                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['oh_block_id'] = $post_data['block'];
                    }
                    
                    //Conditions for Village
                    if (isset($post_data['village']) && $post_data['village']) {
                        $search = true;
                        $conditions['oh_village_id'] = $post_data['village'];
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['oh_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('habitation_list_search_details')) {
                        $this->Session->delete('habitation_list_search_details');
                    }
                    if ($this->Session->check('habitation_list_search_details_conditions')) {
                        $this->Session->delete('habitation_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('habitation_list_search_details')) {
                        $this->Session->delete('habitation_list_search_details');
                    }
                    if ($this->Session->check('habitation_list_search_details_conditions')) {
                        $this->Session->delete('habitation_list_search_details_conditions');
                    }
                }
            }

            // Conditions for District ID
            if (isset($district_id) && !empty($district_id)) {
                $conditions['oh_district_id'] = $district_id;
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('habitation_list_search_details', $habitation_search_details);
                $this->Session->write('habitation_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('habitation_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('habitation_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }

            // Paginate in descending order
            $this->paginate['order'] = array('oh_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscHabitation');

            if ($this->Session->check('habitation_list_search_details')) {
                $this->set('habitation_search_details', $this->Session->read('habitation_list_search_details'));
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('habitation_list_search_details')['OoscHabitation']['district']);
                $this->set('block_details', $block_details);
                
                if(isset($this->Session->read('habitation_list_search_details')['OoscHabitation']['block']) && !empty($this->Session->read('habitation_list_search_details')['OoscHabitation']['block'])){
                    //$village_details = $this->OoscVillage->getVillageByPanchayat($this->Session->read('habitation_list_search_details')['OoscHabitation']['village']);
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('habitation_list_search_details')['OoscHabitation']['block'], '');
                    $this->set('village_details', $village_details);
                }
                
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('habitation_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('habitation_search_details', $habitation_search_details);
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

    // Add Habitation
    public function addHabitation() {
        // Access permission variable
        $access_permission = false;

        $logged_user = $this->Auth->user();
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Habitations', 'url' => Router::url(array("controller" => 'systems', 'action' => 'habitationList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Habitations", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Edit Habitation", "url" => Router::url(array("controller" => "systems", "action" => "addHabitation", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Habitation");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit habitation.
            if (parent::checkPermission('edit_habitation')) {
                $access_permission = true;
            }

            //Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'habitation', $this->params->pass[1]);
            $this->set('district_details', $district_details);
            
            //Get Habitation details from DB table for particular Habitation ID
            $habitation_details = $this->OoscHabitation->getHabitation($this->params->pass[1]);
            
            //Get All Blocks From DB Table
            $block_details = $this->OoscBlock->getAll($habitation_details['OoscHabitation']['oh_district_id'], 1, 'habitation', $this->params->pass[1]);
            $this->set('block_details', $block_details);
            
            $village_details = $this->OoscVillage->getVillageByBlockDropDown($habitation_details['OoscHabitation']['oh_block_id']);
            $this->set('village_details', $village_details);

            //Set Habitation name of all languages in variables to show up in the edit form
            $habitationLanguageDetails = $this->OoscHabitationDetail->getHabitationDetails($this->params->pass[1]);
            if (isset($habitationLanguageDetails)) {
                foreach ($habitationLanguageDetails as $habitationLanguageDetail) {
                    //Set array index for value persistent in the form
                    $habitation_details['OoscHabitation']['oh_habitation_name_' . $habitationLanguageDetail['OoscHabitationDetail']['ohd_language_id']] = $habitationLanguageDetail['OoscHabitationDetail']['ohd_habitation_name'];
                }
            }
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Habitations", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Add Habitation", "url" => Router::url(array("controller" => "systems", "action" => "addHabitation"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Habitation");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add habitation
            if (parent::checkPermission('add_habitation')) {
                $access_permission = true;
            }

            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);

            // Habitation details 
            $habitation_details = array();
            $habitation_details['OoscHabitation'] = array(
                'oh_block_id' => '',
                'oh_village_id' => '',
                'oh_habitation_name' => ''
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            //Get All Languages
            $languages = $this->OoscLanguage->getAll();
            $this->set('languages', $languages);
            // Habitation Name exists error variable
            $habitation_name_error = '';

            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                extract($this->request->data);
                // Get District ID for Selected Block : Get Block Details Here
                $block = $this->OoscBlock->getBlock($OoscHabitation['block']);
                $district_id = $block['OoscBlock']['ob_district_id'];

                $habitation_details = array();
                $habitation_details['OoscHabitation'] = array(
                    'oh_district_id' => htmlentities($district_id),
                    'oh_block_id' => htmlentities($OoscHabitation['block']),
                    'oh_village_id' => htmlentities($OoscHabitation['village']),
                    'oh_id' => htmlentities($OoscHabitation['habitation_number']),
                    'oh_habitation_name' => ucwords(htmlentities($OoscHabitation['habitation_name_' . $languages[0]['OoscLanguage']['ol_id']])),
                    'oh_date_added' => date("Y-m-d H:i:s")
                );

                // Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($district_id, 1, 'habitation');
                $this->set('block_details', $block_details);
                
                // Get All Villages From DB Table
                $village_details = $this->OoscVillage->getVillageByBlockDropDown($OoscHabitation['block']);
                $this->set('village_details', $village_details);
                
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscHabitation->find('count', array('conditions' => array('oh_habitation_name' => $OoscHabitation['habitation_name_' . $languages[0]['OoscLanguage']['ol_id']], 'oh_village_id' => $OoscHabitation['village'], 'oh_id !=' => $OoscHabitation['habitation_number'])));
                } else {
                    $record_count = $this->OoscHabitation->find('count', array('conditions' => array('oh_id' => $OoscHabitation['habitation_number'])));
                }
                
                if ($record_count > 0) {
                    // Get Habitation Name exist error from DB table
                    $habitation_name_error = $this->Message->getMessage("1063", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To Update Habitation
                        $this->OoscHabitation->id = (int) $this->params->pass[1];
                        unset($habitation_details['OoscHabitation']['oh_date_added']);
                    } else {
                        // To Add Habitation
                        $this->OoscHabitation->create();
                    }
                    if ($this->OoscHabitation->save($habitation_details)) {

                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $habitation_name = $this->request->data['OoscHabitation']['habitation_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscHabitationDetail->checkRecordExists($OoscHabitation['habitation_number'], $language['OoscLanguage']['ol_id']);
                                $habitation_lang_details = array();
                                $habitation_lang_details['OoscHabitationDetail'] = array(
                                    'ohd_habitation_id' => htmlentities($OoscHabitation['habitation_number']),
                                    'ohd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ohd_habitation_name' => ucwords(htmlentities($habitation_name))
                                );

                                //Set array index for value persistent in the form
                                $habitation_details['OoscHabitation']['oh_habitation_name_' . $language['OoscLanguage']['ol_id']] = $habitation_name;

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

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Habitation added.', json_encode($habitation_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1064", false), "success");
                            // Redirect to habitation list page
                            $this->redirect("habitationList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Habitation updated.', json_encode($habitation_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1065", false), "success");
                            // Redirect to habitation list page
                            $this->redirect("habitationList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Habitation Couldn\'t be added.', json_encode($habitation_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1066", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Habitation Couldn\'t be updated.', json_encode($habitation_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1067", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $habitation_name = $this->request->data['OoscHabitation']['habitation_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $habitation_details['OoscHabitation']['oh_habitation_name_' . $language['OoscLanguage']['ol_id']] = $habitation_name;
                        }
                    }
                }
            }

            // Set Habitation Details in variable
            $this->set('habitation_details', $habitation_details);
            // Set habitation name error in variable
            $this->set('habitation_name_error', $habitation_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    // Function to show Dise Code list
    public function diseCodeList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "diseCodeList"))),
            array("type" => "import", 'title' => 'Import','data-target' => "importSchoolPopup", 'url' => 'javascript://'),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addDiseCode')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "diseCodeList"))),
            array("title" => "DISE Codes", "url" => Router::url(array("controller" => "systems", "action" => "diseCodeList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "DISE Codes");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'diseCodeList')) {
            // Check permission to view state
            if (parent::checkPermission('list_dise_code')) {
                $access_permission = true;
            }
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
            $this->set('controller', 'systems');
            $this->set('params', 'disecodes');

            $show_district_filter = true;
            $search = false;
            $disecode_search_details = array();
            $disecode_search_details['OoscDiseCode'] = array(
                'search_term' => '',
                'district' => '',
                'assembly' => '',
                'cdblock' => '',
                'block' => '',
                'cluster' => '',
                'panchayat' => '',
                //'village' => '',
                'rural_urban_status' => '0',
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
                        'cdblock' => isset($post_data['cdblock']) ? $post_data['cdblock'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : 0,
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : 0,
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : 0,
                        //'village' => isset($post_data['village']) ? $post_data['village'] : 0,
                        //EOC: Added the parameter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                        'status' => isset($post_data['status']) ? $post_data['status'] : '',
                        'rural_urban_status' => isset($post_data['rural_urban_status']) ? $post_data['rural_urban_status'] : '0'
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
                    
                    //Conditions for CDBlock
                    if (isset($post_data['cdblock']) && $post_data['cdblock']) {
                        $search = true;
                        $conditions['odc_cdblock_id'] = $post_data['cdblock'];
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
                    //if (isset($post_data['village']) && $post_data['village']) {
                    //    $search = true;
                    //    //$conditions['OoscDiseCodeToVillage.odctv_village_id'] = $post_data['village'];//use it if page become slow due to FIND_IN_SET()
                    //    $conditions[] = array('FIND_IN_SET('.$post_data['village'].', `odc_village_id`) > 0');//Added this condtion so that all the mapped villages will show on the listing page while applying filters.
                    //}
                    //EOC: Made changes to apply the filter of all remaining area filter. By Akash Roshan On 19-November-2020 PM ID: 119823
                    
                    //Conditions for Rural/Urban Status
                    if (isset($post_data['rural_urban_status']) && $post_data['rural_urban_status'] != '0') {
                        $search = true;
                        $conditions['odc_rural_urban_status'] = (isset($post_data['rural_urban_status']) && $post_data['rural_urban_status'] == '2') ? 2 : 1;
                    }
                    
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
            
            // Paginate in descending order
            $this->paginate['order'] = array('odc_date_updated' => 'desc');
            //Added condition and group by to fetch the group of unique villages mapped to school. By Akash
            //$this->paginate['conditions'][] = array('ovd_language_id = 1',  'obd_language_id = 1',  'odd_language_id  = 1');
            $this->paginate['group'] = array('odc_id');
            
            $this->paginate['joins'] = array(
                array(
                            'type' => 'LEFT',
                            'table' => 'oosc_assemblies',
                            'alias' => 'OoscAssembly',
                            'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                ),
                array(
                            'type' => 'LEFT',
                            'table' => 'oosc_cdblocks',
                            'alias' => 'OoscCdblock',
                            'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCdblock.ocb_id')
                ),
                array(
                            'type' => 'LEFT',
                            'table' => 'oosc_clusters',
                            'alias' => 'OoscCluster',
                            'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                ),
                array(
                            'type' => 'LEFT',
                            'table' => 'oosc_panchayats',
                            'alias' => 'OoscPanchayat',
                            'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                )
            );
            //$this->paginate['fields'] = array('OoscDiseCode.*','OoscDiseCodeToVillage.*', 'group_concat(OoscVillage.ov_village_name) as all_villages', 'OoscVillage.*', 'OoscPanchayat.*', 'OoscCluster.*', 'OoscBlock.*', 'OoscAssembly.*', 'OoscDistrict.*');
            $this->paginate['fields'] = array('OoscDiseCode.*', 'OoscPanchayat.*', 'OoscCluster.*', 'OoscCdblock.*', 'OoscBlock.*', 'OoscAssembly.*', 'OoscDistrict.*');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscDiseCode');
            
            if ($this->Session->check('disecode_list_search_details')) {
                $this->set('disecode_search_details', $this->Session->read('disecode_list_search_details'));

                //Fetching the area filter details from the database.
                //Assembly
                //$assembly_details = $this->OoscAssembly->getAll($this->Session->read('disecode_list_search_details')['OoscDiseCode']['district']);
                $assembly_details = $this->OoscDiseCode->getAssembliesByDistrictThroughDisecodesDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['district']);
                $this->set('assembly_details', $assembly_details);
                
                //Fetching the area filter details from the database.
                //CDBlock
                $cdblock_details = $this->OoscCdblock->getAll('', 1);
                $this->set('cdblock_details', $cdblock_details);

                //Block
                $block_details = $this->OoscBlock->getAll($this->Session->read('disecode_list_search_details')['OoscDiseCode']['district']);
                $this->set('block_details', $block_details);

                //Cluster
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block'])) {
                    //Clusters
                    //$cluster_details = $this->OoscCluster->getClusterByBlockDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']);
                    $cluster_details = $this->OoscDiseCode->getClustersByBlockThroughDisecodesDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayat
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block'])) {
                    //Panchayat
                    //$panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['cluster']);
                    $panchayat_details = $this->OoscDiseCode->getPanchayatsByBlockThroughDisecodesDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //Village
                if (isset($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block']) && !empty($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block'])) {
                    $extra_condition = array();
                    if (isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                        $extra_condition = array('ov_id' => $user_mapped_village_array);
                    }
                    //Village
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('disecode_list_search_details')['OoscDiseCode']['block'], '', $extra_condition);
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

    // Add Dise Code
    public function addDiseCode() {
        
        ini_set('memory_execution_time', '-1');
        ini_set('memory_limit', '-1');
        
        // Access permission variable
        $access_permission = false;
        
        $language_id = 1;//Setting language english for the dropdown content.
        $logged_user = $this->Auth->user();
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All DISE Codes', 'url' => Router::url(array("controller" => 'systems', 'action' => 'diseCodeList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        
        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "diseCodeList"))),
                array("title" => "DISE Codes", "url" => Router::url(array("controller" => "systems", "action" => "diseCodeList"))),
                array("title" => "Edit DISE Code", "url" => Router::url(array("controller" => "systems", "action" => "addDiseCode", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit DISE Code");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit DISE code.
            if (parent::checkPermission('edit_dise_code')) {
                $access_permission = true;
            }

            // Get district details from DB table
            $disecode_details = $this->OoscDiseCode->getDiseCode($this->params->pass[1]);
            
            $district_details = $this->OoscDistrict->getDistrictList(1, 'disecode', $this->params->pass[1]);
            $this->set('district_details', $district_details);
        } else {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "disecodeList"))),
                array("title" => "DISE Codes", "url" => Router::url(array("controller" => "systems", "action" => "disecodeList"))),
                array("title" => "Add DISE Code", "url" => Router::url(array("controller" => "systems", "action" => "addDiseCode"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add DISE Code");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add DISE Code
            if (parent::checkPermission('add_dise_code')) {
                $access_permission = true;
            }
            
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);

            // DISE Code details 
            $disecode_details = array();
            $disecode_details['OoscDiseCode'] = array(
                'odc_assembly_id' => '',
                'odc_cdblock_id' => '',
                'odc_block_id' => '',
                'odc_cluster_id' => '',
                'odc_panchayat_id' => '',
                'odc_village_id' => '',
                'odc_school_name' => '',
                'odc_rural_urban_status' => '1',
                'odc_school_special_training_center' => '',
            );
        }
        $this->set('edit', $edit);
        // Set breadcumbs 
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            // DISE Code exists error variable
            $dise_code_error = '';
            
            //Is School a Special Training Center
            $si_school_special_training_center = $this->OoscDropdownContent->getDropDownValuesByField($language_id, 'schoolInformation', 'school_special_training_center');
            $this->set("si_school_special_training_center", $si_school_special_training_center);
            
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                extract($this->request->data);
                // Get District ID for Selected Block : Get Block Details Here
                $disecode_details = array();
                $disecode_details['OoscDiseCode'] = array(
                    'odc_district_id' => htmlentities($OoscDiseCode['district_id']),
                    'odc_assembly_id' => isset($OoscDiseCode['assembly']) && $OoscDiseCode['assembly'] != '' ? htmlentities($OoscDiseCode['assembly']) : '',
                    'odc_cdblock_id' => isset($OoscDiseCode['cdblock']) && $OoscDiseCode['cdblock'] != '' ? htmlentities($OoscDiseCode['cdblock']) : '',
                    'odc_block_id' => htmlentities($OoscDiseCode['block']),
                    'odc_cluster_id' => isset($OoscDiseCode['cluster']) && $OoscDiseCode['cluster'] != '' ? htmlentities($OoscDiseCode['cluster']) : '',
                    'odc_panchayat_id' => isset($OoscDiseCode['panchayat']) && $OoscDiseCode['panchayat'] != '' ? htmlentities($OoscDiseCode['panchayat']) : '',
                    'odc_village_id' => htmlentities(trim(implode(',', $OoscDiseCode['village']), ',')),
                    'odc_dise_code' => htmlentities($OoscDiseCode['dise_code']),
                    'odc_school_name' => ucwords(htmlentities($OoscDiseCode['school_name'])),
                    'odc_rural_urban_status' => $OoscDiseCode['rural_urban_status'],
                    'odc_school_special_training_center' => $OoscDiseCode['is_school_special_training_center'],
                    'odc_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                // Record count to Check Updating of DISE Code for other DISE Code ID
                $record_count = 0;
                if(!$edit) {
                    // Check unique validation
                    $record_count = $this->OoscDiseCode->getCount(array('odc_dise_code' => $OoscDiseCode['dise_code']));//Made changes to let user edit the school detail in the add mode.
                }
                if ($record_count > 0) {
                    // Get DISE Code exist error from DB table
                    $dise_code_error = $this->Message->getMessage("1068", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To Update DISE Code
                        $this->OoscDiseCode->id = (int) $this->params->pass[1];
                        unset($disecode_details['OoscDiseCode']['odc_date_added']);
                        
                    } else {
                        // To Add DISE Code
                        $this->OoscDiseCode->create();
                    }
                    if ($this->OoscDiseCode->save($disecode_details)) {
                        $dice_code_id = $this->OoscDiseCode->id;
                        
                        //BOC: To update the area details in user Area Mapping table for Surveyor and Planning officer so that User will also be moved in case of school moved.
                        //Added by Arihant Jain on 11-March-2021
                        if ($edit) {
                            
                            $district_id_for_user_area = isset($OoscDiseCode['district_id']) && $OoscDiseCode['district_id'] != '' ? $OoscDiseCode['district_id'] : NULL;
                            $block_id_for_user_area = isset($OoscDiseCode['block']) && $OoscDiseCode['block'] != '' ? $OoscDiseCode['block'] : NULL;
                            $cluster_id_for_user_area = isset($OoscDiseCode['cluster']) && $OoscDiseCode['cluster'] != '' ? $OoscDiseCode['cluster'] : NULL;
                            $panchayat_id_for_user_area = isset($OoscDiseCode['panchayat']) && $OoscDiseCode['panchayat'] != '' ? $OoscDiseCode['panchayat'] : NULL;
                            
                            $this->OoscUserArea->updateAll(
                                array('oua_district_id' => htmlentities($district_id_for_user_area), 'oua_block_id' => htmlentities($block_id_for_user_area), 'oua_cluster_id' => htmlentities($cluster_id_for_user_area), 'oua_panchayat_id' => htmlentities($panchayat_id_for_user_area)), array('oua_dise_code_id' => (int) $dice_code_id)
                            );
                        }
                        //EOC: To update the area details in user Area Mapping table for Surveyor and Planning officer so that User will also be moved in case of school moved.
                        
                        //First deleting the entry of dise code in the table and then making entry for all selected village.
                        $this->OoscDiseCodeToVillage->deleteAll(array('OoscDiseCodeToVillage.odctv_dise_code_id' => $dice_code_id));
                        
                        //To make entry in the oosc_dise_code_to_villages table.
                        $diceCodeToVillageArray = array();
                        foreach($OoscDiseCode['village'] as $key => $village_id) {
                            if($village_id != '' && $village_id > 0) {
                                $diceCodeToVillageArray[$key]['OoscDiseCodeToVillage'] = array(
                                    'odctv_dise_code_id' => $dice_code_id,
                                    'odctv_village_id' => htmlentities($village_id),
                                    'odctv_status' => $OoscDiseCode['block'],
                                    'odctv_date_added' => date("Y-m-d H:i:s")
                                );
                            }
                        }
                        $this->OoscDiseCodeToVillage->saveall($diceCodeToVillageArray);
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New DISE Code added.', json_encode($disecode_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1069", false), "success");
                            // Redirect to DISE Code list page
                            $this->redirect("diseCodeList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'DISE Code updated.', json_encode($disecode_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1070", false), "success");
                            // Redirect to DISE Code list page
                            $this->redirect("diseCodeList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'DISE Code Couldn\'t be added.', json_encode($disecode_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1071", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'DISE Code Couldn\'t be updated.', json_encode($disecode_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1072", false), "danger");
                        }
                    }
                }
            }
            
            // Get DISE code details from DB table for particular DISE Code
            //Fetching the area filter details from the database.
            
            //Assembly
                $assembly_details = $this->OoscAssembly->getAll('', 1);
                $this->set('assembly_details', $assembly_details);
            
            
            //CDBlock
            //if (isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id'])) {
                $cdblock_details = $this->OoscCdblock->getAll('', 1);
                $this->set('cdblock_details', $cdblock_details);
            //}
            
            //Block
//            if (isset($disecode_details['OoscDiseCode']['odc_assembly_id']) && !empty($disecode_details['OoscDiseCode']['odc_assembly_id'])) {
//                $block_details = $this->OoscBlock->getBlockByAssemblyDropDown($disecode_details['OoscDiseCode']['odc_assembly_id']);
//                $this->set('block_details', $block_details);
//            }
            
            if (isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id'])) {
                $block_details = $this->OoscBlock->getAll($disecode_details['OoscDiseCode']['odc_district_id']);
                $this->set('block_details', $block_details);
            }
            
            //Cluster
                $cluster_details = $this->OoscCluster->getAll('', 1);
                $this->set('cluster_details', $cluster_details);
            
            //Panchayat
                $panchayat_details = $this->OoscPanchayat->getAll('', 1);
                $this->set('panchayat_details', $panchayat_details);
            
            //Village
            if (isset($disecode_details['OoscDiseCode']['odc_block_id']) && !empty($disecode_details['OoscDiseCode']['odc_block_id'])) {
                $extra_condition = array();
                if (isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                    $extra_condition = array('ov_id' => $user_mapped_village_array);
                }
                $village_details = $this->OoscVillage->getVillageByBlockDropDown($disecode_details['OoscDiseCode']['odc_block_id'], '', $extra_condition);
                $this->set('village_details', $village_details);
            }
            
            // Set DISE Code Details in variable
            $this->set('disecode_details', $disecode_details);
            // Set DISE Code error in variable
            $this->set('dise_code_error', $dise_code_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    /*
     * Function to get blocks based on district
     */

    public function getBlocks() {
        $html = '';
        if (isset($this->request->data['district']) && !empty($this->request->data['district'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $blocks = $this->OoscBlock->getAll($this->request->data['district']);
            } else {
                $blocks = $this->OoscBlock->getAll($this->request->data['district'], 1);
            }
            if (isset($blocks) && !empty($blocks)) {
                foreach ($blocks as $block) {
                    $html .= '<option value="' . $block['OoscBlock']['ob_id'] . '">' . $block['OoscBlock']['ob_block_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('block' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    /*
     * Function to get assembly based on district
     */

    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getAssembly
     * PURPOSE: Function to get assembly based on district
     * CALLED FROM:
     *   1. \app\webroot\js\custom.js
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 19-Nov-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    /*public function getAssembly() {
        $html = '';
        if (isset($this->request->data['district']) && !empty($this->request->data['district'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $assemblies = $this->OoscAssembly->getAll($this->request->data['district']);
            } else {
                $assemblies = $this->OoscAssembly->getAll($this->request->data['district'], 1);
            }
            if (isset($assemblies) && !empty($assemblies)) {
                foreach ($assemblies as $assembly) {
                    $html .= '<option value="' . $assembly['OoscAssembly']['oa_id'] . '">' . $assembly['OoscAssembly']['oa_assembly_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('assembly' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }*/
    /* End:
     * Function Name: getAssembly
     * PM ID: 119823
     */
    
    //function added by Arihant Jain to get all CDBlocks on basis of selected districts
    public function getCdblock() {
        $html = '';
        if (isset($this->request->data['district']) && !empty($this->request->data['district'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $cdblocks = $this->OoscCdblock->getAll($this->request->data['district']);
            } else {
                $cdblocks = $this->OoscCdblock->getAll($this->request->data['district'], 1);
            }
            if (isset($cdblocks) && !empty($cdblocks)) {
                foreach ($cdblocks as $cdblock) {
                    $html .= '<option value="' . $cdblock['OoscCdblock']['ocb_id'] . '">' . $cdblock['OoscCdblock']['ocb_cdblock_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('cdblock' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getBlocksByAssembly
     * PURPOSE: Function to get blocks based on Assembly. It will help to populate the dropdown value of block on changing the assembly by AJAX.
     * PARAMETERS:
     *  1. assembly - id of the select assembly
     *  2. check_status - 0/1 (To fetch the block which are active)
     * RETURN VALUES:
     *   Json value of block
     * CALLED FROM:
     *   1. \webroot\js\custom.js
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 19-Nov-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getBlocksByAssembly() {
        $html = '';
        if (isset($this->request->data['assembly']) && !empty($this->request->data['assembly'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $blocks = $this->OoscBlock->getBlockByAssemblyDropDown($this->request->data['assembly']);
            } else {
                $blocks = $this->OoscBlock->getBlockByAssemblyDropDown($this->request->data['assembly'], 1);
            }
            if (isset($blocks) && !empty($blocks)) {
                foreach ($blocks as $block) {
                    $html .= '<option value="' . $block['OoscBlock']['ob_id'] . '">' . $block['OoscBlock']['ob_block_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('block' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    /* End:
     * Function Name: getBlocksByAssembly
     * PM ID: 119823
     */
    
    /*
     * Function to get clusters based on block
     */

    public function getClusters() {
        $html = '';
        if (isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $clusters = $this->OoscCluster->getAll($this->request->data['block']);
            } else {
                $clusters = $this->OoscCluster->getAll($this->request->data['block'], 1);
            }
            if (isset($clusters) && !empty($clusters)) {
                foreach ($clusters as $cluster) {
                    $html .= '<option value="' . $cluster['OoscCluster']['oc_id'] . '">' . $cluster['OoscCluster']['oc_cluster_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('cluster' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    /*
     * Function to get panchayats based on block
     */

    public function getPanchayats() {
        $html = '';
        if (isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $panchayats = $this->OoscPanchayat->getAll($this->request->data['block']);
            } else {
                $panchayats = $this->OoscPanchayat->getAll($this->request->data['block'], 1);
            }
            if (isset($panchayats) && !empty($panchayats)) {
                foreach ($panchayats as $panchayat) {
                    $html .= '<option value="' . $panchayat['OoscPanchayat']['op_id'] . '">' . $panchayat['OoscPanchayat']['op_panchayat_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('panchayat' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: get_panchayats_by_cluster
     * PURPOSE: Function to get panchayats based on Cluster. It will help to populate the dropdown value of panchayat on changing the cluster by AJAX.
     * PARAMETERS:
     *  1. cluster - id of the select cluster
     *  2. check_status - 0/1 (To fetch the panchayat which are active)
     * RETURN VALUES:
     *   Json value of panchayat
     * CALLED FROM:
     *   1. \webroot\js\custom.js
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 05-November-2020
     * PM ID: 119819
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    /*
    public function getPanchayatsByCluster() {
        $html = '';
        if (isset($this->request->data['cluster']) && !empty($this->request->data['cluster'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $panchayats = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->request->data['cluster']);
            } else {
                $panchayats = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->request->data['cluster'], 1);
            }
            if (isset($panchayats) && !empty($panchayats)) {
                foreach ($panchayats as $panchayat) {
                    $html .= '<option value="' . $panchayat['OoscPanchayat']['op_id'] . '">' . $panchayat['OoscPanchayat']['op_panchayat_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('panchayat' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }*/
    /* End:
     * Function Name: getPanchayatsByCluster
     * PM ID: 119819
     */
    
    /*
     * Function to get villages based on cluster
     */

    public function getVillages() {
        $html = '';
        if (isset($this->request->data['cluster']) && !empty($this->request->data['cluster'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $villages = $this->OoscVillage->getAll($this->request->data['cluster']);
            } else {
                $villages = $this->OoscVillage->getAll($this->request->data['cluster'], 1);
            }
            if (isset($villages) && !empty($villages)) {
                foreach ($villages as $village) {
                    $html .= '<option value="' . $village['OoscVillage']['ov_id'] . '">' . $village['OoscVillage']['ov_village_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('village' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    /*
     * Function to get villages based on cluster
     */

    public function getVillagesByBlock() {
        $html = '';
        if (isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $villages = $this->OoscVillage->getVillageByBlockDropDown($this->request->data['block']);
            } else {
                $villages = $this->OoscVillage->getVillageByBlockDropDown($this->request->data['block'], 1);
            }
            if (isset($villages) && !empty($villages)) {
                foreach ($villages as $village) {
                    $html .= '<option value="' . $village['OoscVillage']['ov_id'] . '">' . $village['OoscVillage']['ov_village_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('village' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getVillagesByPanchayat
     * PURPOSE: Function to get Villages by Panchayat. It will help to populate the dropdown value of Villages on changing the Panchayat by AJAX.
     * PARAMETERS:
     *  1. panchayat - id of the select panchayat
     *  2. check_status - 0/1 (To fetch the panchayat which are active)
     *  3. $included_villages - comma separated village id. It will add the extra condition with these village id.
     *          We have added this to get all the passed villages in the result if it is in pnachayat.
     * RETURN VALUES:
     *   Json value of villages
     * CALLED FROM:
     *   1. \webroot\js\custom.js
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 05-November-2020
     * PM ID: 119819
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    /*
    public function getVillagesByPanchayat($included_villages = '') {
        $html = '';

        $extra_condition = array();
        if ($included_villages != '') {
            $extra_condition = array('ov_id' => explode(',', $included_villages));
        }

        if (isset($this->request->data['panchayat']) && !empty($this->request->data['panchayat'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $villages = $this->OoscVillage->getVillageByPanchayatDropDown($this->request->data['panchayat'], '', $extra_condition);
            } else {
                $villages = $this->OoscVillage->getVillageByPanchayatDropDown($this->request->data['panchayat'], 1, $extra_condition);
            }
            if (isset($villages) && !empty($villages)) {
                foreach ($villages as $village) {
                    $html .= '<option value="' . $village['OoscVillage']['ov_id'] . '">' . $village['OoscVillage']['ov_village_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('village' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    */
    /* End:
     * Function Name: getVillagesByPanchayat
     * PM ID: 119819
     */

    /*
     * Function to get habitations based on village
     */
    public function getHabitations() {
        $html = '';
        if (isset($this->request->data['village']) && !empty($this->request->data['village'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $habitations = $this->OoscHabitation->getAll($this->request->data['village']);
            } else {
                $habitations = $this->OoscHabitation->getAll($this->request->data['village'], 1);
            }
            if (isset($habitations) && !empty($habitations)) {
                foreach ($habitations as $habitation) {
                    $html .= '<option value="' . $habitation['OoscHabitation']['oh_id'] . '">' . $habitation['OoscHabitation']['oh_habitation_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('habitation' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    
    /*
     * Function to get tagged habitations based on village for the logged in users
     */
    public function getTaggedHabitations() {
        $html = '';
        $tagHabitationStatus = 0;
        if (isset($this->request->data['village']) && !empty($this->request->data['village'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $habitations = $this->OoscHabitation->getAll($this->request->data['village']);
            } else {
                $habitations = $this->OoscHabitation->getAll($this->request->data['village'], 1);
            }
            if (isset($habitations) && !empty($habitations)) {
                foreach ($habitations as $habitation) {
                    //BOC: Made changes by add only those habitation which are tagged to this viallge for the logged in user if user is Surveyor
                    if(isset($this->request->data['user_type_id']) && !empty($this->request->data['user_type_id']) && $this->request->data['user_type_id'] == '8'){ 
                        $tagHabitationStatus = 1;
                        if (isset($this->request->data['user_id']) && !empty($this->request->data['user_id'])) {
                            $udise_for_user = '';
                            $udisecode_details = $this->OoscUser->getSchoolDetailsBySurveyorId($this->request->data['user_id'], 1);
                            if(count($udisecode_details) > 0) {
                                $udise_for_user = $udisecode_details[0]['OoscDiseCode']['odc_dise_code'];
                            }
                            if($udise_for_user != ''){
                                $checktagging = $this->OoscHabitationsTaggedToDisecode->checkHabitationTaggingWithSchool($habitation['OoscHabitation']['oh_id'], $udise_for_user);
                                if($checktagging){
                                    $html .= '<option value="' . $habitation['OoscHabitation']['oh_id'] . '">' . $habitation['OoscHabitation']['oh_habitation_name'] . '</option>';
                                }
                            }
                        }else{
                            $html .= '<option value="' . $habitation['OoscHabitation']['oh_id'] . '">' . $habitation['OoscHabitation']['oh_habitation_name'] . '</option>';
                        }
                    }else{
                        $html .= '<option value="' . $habitation['OoscHabitation']['oh_id'] . '">' . $habitation['OoscHabitation']['oh_habitation_name'] . '</option>';
                    }
                    //EOC: Made changes by add only those habitation which are tagged to this viallge for the logged in user if user is Surveyor
                }
            }
        }
        if ($html != '') {
            $output = array('habitation' => $html);
            echo json_encode($output);
        } else {
            if($tagHabitationStatus == 1){
                echo 'no habitation tagged failure';
            }else{
                echo 'failure';
            }
        }
        die;
    }

    public function getSchoolsByVillage($extra_condition = array()) {
        $html = '';
        if (isset($this->request->data['village']) && !empty($this->request->data['village'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $villages = $this->OoscDiseCode->getSchoolsByVillageDropDown($this->request->data['village'], '', $extra_condition);
            } else {
                $villages = $this->OoscDiseCode->getSchoolsByVillageDropDown($this->request->data['village'], '1', $extra_condition);
            }
            if (isset($villages) && !empty($villages)) {
                foreach ($villages as $village) {
                    $html .= '<option value="' . $village['OoscDiseCode']['odc_id'] . '">' . $village['OoscDiseCode']['odc_school_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('school' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    // Function for language listing
    public function languageList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addLanguage')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
            array("title" => "Languages", "url" => Router::url(array("controller" => "systems", "action" => "languageList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Languages");
        // Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'languageList')) {
            // Check permission to view language
            if (parent::checkPermission('list_language')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'languages');

            $search = false;
            $language_search_details = array();
            $language_search_details['OoscLanguage'] = array(
                'search_term' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $language_search_details['OoscLanguage'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ol_language_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['ol_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('language_list_search_details')) {
                        $this->Session->delete('language_list_search_details');
                    }
                    if ($this->Session->check('language_list_search_details_conditions')) {
                        $this->Session->delete('language_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('language_list_search_details')) {
                        $this->Session->delete('language_list_search_details');
                    }
                    if ($this->Session->check('language_list_search_details_conditions')) {
                        $this->Session->delete('language_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('language_list_search_details', $language_search_details);
                $this->Session->write('language_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('language_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('language_list_search_details_conditions');
            }

            // Paginate in descending order
            $this->paginate['order'] = array('ol_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscLanguage');

            if ($this->Session->check('language_list_search_details')) {
                $this->set('language_search_details', $this->Session->read('language_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('language_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('language_search_details', $language_search_details);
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

    // Function to add language
    public function addLanguage() {
        // Access permission
        $access_permission = false;
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Languages', 'url' => Router::url(array("controller" => 'systems', 'action' => 'languageList')))
        );
        $this->set('buttons', $buttons);
        // Language name exists error variable
        $language_name_error = '';
        // To check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
                array("title" => "Languages", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
                array("title" => "Edit Language", "url" => Router::url(array("controller" => "systems", "action" => "addLanguage", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Language");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check pemission to edit language
            if (parent::checkPermission('edit_language')) {
                $access_permission = true;
            }
            // Get language details from DB table for particular language id.
            $language_details = $this->OoscLanguage->getLanguage($this->params->pass[1]);
        } else {
            // Breadcumbs 
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
                array("title" => "Language", "url" => Router::url(array("controller" => "systems", "action" => "languageList"))),
                array("title" => "Add Language", "url" => Router::url(array("controller" => "systems", "action" => "addLanguage"))),
            );
            // Set pagetitle
            $this->set('pagetitle', "Add Language");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add language
            if (parent::checkPermission('add_language')) {
                $access_permission = true;
            }
            // Language details 
            $language_details = array();
            $language_details['OoscLanguage'] = array(
                'ol_id' => '',
                'ol_language_name' => ''
            );
        }
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data in variable from request
                $language_name = $this->request->data['OoscLanguage']['language_name'];
                // Language details
                $language_details = array();
                $language_details['OoscLanguage'] = array(
                    'ol_language_name' => ucwords($language_name),
                    'ol_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscLanguage->find('count', array('conditions' => array('ol_language_name' => $language_name, 'ol_id !=' => (int) $this->params->pass[1])));
                } else {
                    // Record count to check re-entry of district name 
                    $record_count = $this->OoscLanguage->find('count', array('conditions' => array('ol_language_name' => $language_name)));
                }

                if ($record_count > 0) {
                    // Get language name error from DB table
                    $language_name_error = $this->Message->getMessage("1043", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update language 
                        $this->OoscLanguage->id = (int) $this->params->pass[1];
                        unset($language_details['OoscLanguage']['ol_date_added']);
                    } else {
                        // To add language
                        $this->OoscLanguage->create();
                    }

                    if ($this->OoscLanguage->save($language_details)) {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Language added.', json_encode($language_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1044", false), "success");
                            // Redirect to language list page
                            $this->redirect("languageList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Language updated.', json_encode($language_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1045", false), "success");
                            // Redirect to language list page
                            $this->redirect("languageList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Language Couldn\'t be added.', json_encode($language_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1046", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Language Couldn\'t be updated.', json_encode($language_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1035", false), "danger");
                        }
                    }
                }
            }
            // Set language details in variable
            $this->set('language_details', $language_details);
            // Set language name error in variable
            $this->set('language_name_error', $language_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    /**
     * Function to generate Panchayat ID on the basis of District and Block ID
     */
    /*public function generatePanchayatId() {
        $panchayatID = ''; //defined panchayat ID variable
        if (isset($this->request->data['district']) && !empty($this->request->data['district']) && isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            $lastPanchayat = $this->OoscPanchayat->getLastPanchayatIdByDistrict($this->request->data['district']);
            if (isset($lastPanchayat) && !empty($lastPanchayat)) {
                $lastPanchayatID = substr($lastPanchayat['OoscPanchayat']['op_id'], -3);
                $panchayatID = $lastPanchayatID + 1;
                switch (strlen($panchayatID)) {
                    case 1:
                        $panchayatID = '00' . $panchayatID;
                        break;
                    case 2:
                        $panchayatID = '0' . $panchayatID;
                        break;
                }
                $panchayatID = $this->request->data['block'] . $panchayatID;
            } else {
                //This is going to be first panchayat in selected district and block
                $panchayatID = $this->request->data['block'] . '001';
            }
        }
        if ($panchayatID != '') {
            $output = array('id' => $panchayatID);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }*/

    /**
     * Function to generate Village ID on the basis of District and Block ID
     */
    public function generateVillageId() {
        $villageID = ''; //defined village ID variable
        if (isset($this->request->data['district']) && !empty($this->request->data['district']) && isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            $lastVillage = $this->OoscVillage->getLastVillageIdByDistrict($this->request->data['district']);
            if (isset($lastVillage) && !empty($lastVillage)) {
                $lastVillageID = substr($lastVillage['OoscVillage']['ov_id'], -4);
                $villageID = $lastVillageID + 1;
                switch (strlen($villageID)) {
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
                $villageID = $this->request->data['block'] . $villageID;
            } else {
                //This is going to be first village in selected district and block
                $villageID = $this->request->data['block'] . '0001';
            }
        }
        if ($villageID != '') {
            $output = array('id' => $villageID);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    /**
     * Function to generate Habitation/Tola ID on the basis of District and Block ID
     */
    public function generateHabitationId() {
        $habitationID = ''; //defined habitation ID variable
        if (isset($this->request->data['district']) && !empty($this->request->data['district']) && isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            $lastHabitation = $this->OoscHabitation->getLastHabitationIdByDistrict($this->request->data['district']);
            if (isset($lastHabitation) && !empty($lastHabitation)) {
                $lastHabitationID = substr($lastHabitation['OoscHabitation']['oh_id'], -5);
                $habitationID = $lastHabitationID + 1;
                switch (strlen($habitationID)) {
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
                $habitationID = $this->request->data['block'] . $habitationID;
            } else {
                //This is going to be first panchayat in selected district and block
                $habitationID = $this->request->data['block'] . '00001';
            }
        }
        if ($habitationID != '') {
            $output = array('id' => $habitationID);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

    // Function to change status of task
    public function status() {
        // Access permission variable
        $access_permission = true;
        // Check for params value set in url
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && isset($this->params->pass[1]) && $this->params->pass[0] != '' && $this->params->pass[1] != '' && $this->params->pass[2] != '') {
            if ($this->params->pass[0] == 'district') {
                if (parent::checkPermission('edit_district')) {
                    $access_permission = true;
                }
            }
        }
        if ($access_permission) {
            // To change status of district
            if ($this->params->pass[0] == 'district') {
                // update status
                if ($this->OoscDistrict->updateAll(
                                array('od_status' => (int) $this->params->pass[2]), array('od_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'District (District ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'District (District ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1033", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'District Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1035", false), "danger");
                }
                // Redirect to district list
                $this->redirect(array('action' => 'districtList'));
            }
            // To change status of assembly
            else if ($this->params->pass[0] == 'assembly') {
                // update status
                if ($this->OoscAssembly->updateAll(
                                array('oa_status' => (int) $this->params->pass[2]), array('oa_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Assembly (Assembly ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Assembly (Assembly ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1141", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1143", false), "danger");
                }
                // Redirect to assembly list
                $this->redirect(array('action' => 'assemblyList'));
            }
            // To change status of CDBlock
            else if ($this->params->pass[0] == 'cdblock') {
                // update status
                if ($this->OoscCdblock->updateAll(
                                array('ocb_status' => (int) $this->params->pass[2]), array('ocb_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'CDBlock (CDBlock ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'CDBlock (CDBlock ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1146", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'CDBlock Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1148", false), "danger");
                }
                // Redirect to CDBlock list
                $this->redirect(array('action' => 'cdblockList'));
            }
            // To change status of Zone
            else if ($this->params->pass[0] == 'zone') {
                // update status
                if ($this->OoscBlock->updateAll(
                                array('ob_status' => (int) $this->params->pass[2]), array('ob_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Zone (Zone ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Zone (Zone ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1040", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Zone Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1042", false), "danger");
                }
                // Redirect to zone list
                $this->redirect(array('action' => 'zoneList'));
            }
            // To change status of Cluster
            else if ($this->params->pass[0] == 'cluster') {
                // update status
                if ($this->OoscCluster->updateAll(
                                array('oc_status' => (int) $this->params->pass[2]), array('oc_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Cluster (Cluster ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Cluster (Cluster ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1050", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Cluster Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1052", false), "danger");
                }
                // Redirect to cluster list
                $this->redirect(array('action' => 'clusterList'));
            }
            // To change status of Panchayat
            else if ($this->params->pass[0] == 'panchayat') {
                // update status
                if ($this->OoscPanchayat->updateAll(
                                array('op_status' => (int) $this->params->pass[2]), array('op_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Panchayat (Panchayat ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Panchayat (Panchayat ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1055", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Panchayat Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1057", false), "danger");
                }
                // Redirect to panchayat list
                $this->redirect(array('action' => 'panchayatList'));
            }
            // To change status of Village
            else if ($this->params->pass[0] == 'village') {
                // update status
                if ($this->OoscVillage->updateAll(
                                array('ov_status' => (int) $this->params->pass[2]), array('ov_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Village (Village ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Village (Village ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1060", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Village Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1062", false), "danger");
                }
                // Redirect to village list
                $this->redirect(array('action' => 'villageList'));
            }
            // To change status of Habitation
            else if ($this->params->pass[0] == 'habitation') {
                // update status
                if ($this->OoscHabitation->updateAll(
                                array('oh_status' => (int) $this->params->pass[2]), array('oh_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Habitation (Habitation ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Habitation (Habitation ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1065", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Habitation Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1067", false), "danger");
                }
                // Redirect to habitation list
                $this->redirect(array('action' => 'habitationList'));
            }
            // To change status of DISE Code
            else if ($this->params->pass[0] == 'disecode') {
                // update status
                if ($this->OoscDiseCode->updateAll(
                                array('odc_status' => (int) $this->params->pass[2]), array('odc_id' => $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'DISE Code (DISE Code ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'DISE Code (DISE Code ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1070", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'DISE Code Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1072", false), "danger");
                }
                // Redirect to habitation list
                $this->redirect(array('action' => 'diseCodeList'));
            }
            // To change status of Language
            else if ($this->params->pass[0] == 'language') {
                // update status
                if ($this->OoscLanguage->updateAll(
                                array('ol_status' => (int) $this->params->pass[2]), array('ol_id' => (int) $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Language (Language ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Language (Language ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1045", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Language Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1047", false), "danger");
                }
                // Redirect to task list
                $this->redirect(array('action' => 'languageList'));
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
        die;
    }

    /*
     * Function to show notifications of user with pagination in separate page
     */

    public function notifications() {

        $breadcrumbs = array(
            array("title" => "Notifications", "url" => Router::url(array("controller" => "systems", "action" => "notifications"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Notifications");

        //Set current tab to show as selected
        $tab = isset($this->params['named']['tab']) ? $this->params['named']['tab'] : '';
        $this->set("tab", $tab);

        //Update All notification status as read
        if (isset($this->params->named['notify']) && $this->params->named['notify'] == 'all') {
            //Update status via model function - Set notification as read
            $this->OoscNotificationAlert->updateStatusforAll($this->Auth->user('ou_id'));
        }

        //Get Notifications which are marked as Other or Not Important
        if (isset($tab) && $tab == '2') {
            $this->paginate['conditions'] = array('ona_user_id' => (int) $this->Auth->user('ou_id'), 'ona_is_important' => 0);
        }

        //Get Notifications which are marked as Important
        if ((isset($tab) && $tab == '1') || empty($tab)) {
            $this->paginate['conditions'] = array('ona_user_id' => (int) $this->Auth->user('ou_id'), 'ona_is_important' => 1);
        }

        $this->paginate['order'] = array('ona_id' => 'desc');
        $this->Paginator->settings = $this->paginate;
        //Get Notifications
        $notificationsList = $this->paginate('OoscNotificationAlert');

        //Set Notifications
        $this->set('notificationsList', $notificationsList);

        //Get Count of Important Notifications
        $importantNotificationsCount = $this->OoscNotificationAlert->getCount(0, $this->Auth->user('ou_id'));
        $this->set('importantNotificationsCount', $importantNotificationsCount);

        //Get Count of Other Notifications
        $otherNotificationsCount = $this->OoscNotificationAlert->getCount(0, $this->Auth->user('ou_id'), 1);
        $this->set('otherNotificationsCount', $otherNotificationsCount);
        //Get No record message
        $this->set('norecord', $this->Message->getMessage("1030", false));
    }

    /*
     * Function definition to mark notification status as read
     */

    public function updateNotificationStatus() {
        $output = array(
            'unread' => '',
            'error' => true
        );

        if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
            //Update status via model function - Set notification as read
            $this->OoscNotificationAlert->updateStatus($this->params->pass[0], 1);

            //Get Total notification Count Unread
            $notificationCount = $this->OoscNotificationAlert->getCount(0, $this->Auth->user('ou_id'));

            $output = array(
                'unread' => $notificationCount,
                'error' => false
            );
        }
        echo json_encode($output);
        die;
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

    public function export() {
        ini_set('memory_execution_time', '-1');
        ini_set('memory_limit', '-1');

        $this->layout = false;
        $export = false;
        if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
            $type = $this->params->pass[0];
            $filter_options = '';
            $quick_report = '';
            if (isset($this->params->pass[1]) && !empty($this->params->pass[1])) {
                if (json_decode(base64_decode($this->params->pass[1]), true) != 'noconditions') {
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
            // Quick Export for Tasks List
            if ($quick_report == '1') {
                //Total Records Limit
                $limit = Configure::read('QUICK_EXPORT_ITERATION_LIMIT');
                // create new empty worksheet and set default font
                $this->PhpExcel->createWorksheet();

                if ($type == 'districts') {
                    // Get Districts details from DB table for limit 1000.
                    $districts = $this->OoscDistrict->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('District Name')),
                        array('label' => __('District ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($districts) && count($districts) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($districts as $district) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($district['OoscDistrict']['od_district_name']) && !empty($district['OoscDistrict']['od_district_name']) ? $district['OoscDistrict']['od_district_name'] : "NA",
                                isset($district['OoscDistrict']['od_id']) && !empty($district['OoscDistrict']['od_id']) ? $district['OoscDistrict']['od_id'] : "NA",
                                isset($district['OoscDistrict']['od_status']) && !empty($district['OoscDistrict']['od_status']) ? 'Enabled' : 'Disabled',
                                (isset($district['OoscDistrict']['od_date_updated']) && !empty($district['OoscDistrict']['od_date_updated']) && $district['OoscDistrict']['od_date_updated'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($district['OoscDistrict']['od_date_updated'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Districts List exported into excel.';
                    }
                }else if ($type == 'assemblies') {
                    // Get Districts details from DB table for limit 1000.
                    $assemblies = $this->OoscAssembly->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Assembly Name')),
                        array('label' => __('Assembly ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($assemblies) && count($assemblies) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($assemblies as $assembly) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($assembly['OoscAssembly']['oa_assembly_name']) && !empty($assembly['OoscAssembly']['oa_assembly_name']) ? $assembly['OoscAssembly']['oa_assembly_name'] : "NA",
                                isset($assembly['OoscAssembly']['oa_id']) && !empty($assembly['OoscAssembly']['oa_id']) ? $assembly['OoscAssembly']['oa_id'] : "NA",
                                isset($assembly['OoscAssembly']['oa_status']) && !empty($assembly['OoscAssembly']['oa_status']) ? 'Enabled' : 'Disabled',
                                (isset($assembly['OoscAssembly']['oa_date_updated']) && !empty($assembly['OoscAssembly']['oa_date_updated']) && $assembly['OoscAssembly']['oa_date_updated'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($assembly['OoscAssembly']['oa_date_updated'])) : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Assembly List exported into excel.';
                    }
                }  else if ($type == 'cdblocks') {
                    // Get CD Blocks details from DB table for limit 1000.
                    $cdblocks = $this->OoscCdblock->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('CD Block Name')),
                        array('label' => __('CDBlock ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));
                    
                    if (!empty($cdblocks) && count($cdblocks) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($cdblocks as $cdblock) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($cdblock['OoscCdblock']['ocb_cdblock_name']) && !empty($cdblock['OoscCdblock']['ocb_cdblock_name']) ? $cdblock['OoscCdblock']['ocb_cdblock_name'] : "NA",
                                isset($cdblock['OoscCdblock']['ocb_id']) && !empty($cdblock['OoscCdblock']['ocb_id']) ? $cdblock['OoscCdblock']['ocb_id'] : "NA",
                                isset($cdblock['OoscCdblock']['ocb_status']) && !empty($cdblock['OoscCdblock']['ocb_status']) ? 'Enabled' : 'Disabled',
                                (isset($cdblock['OoscCdblock']['ocb_date_added']) && !empty($cdblock['OoscCdblock']['ocb_date_added']) && $cdblock['OoscCdblock']['ocb_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($cdblock['OoscCdblock']['ocb_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'CDBlock List exported into excel.';
                    }
                }   else if ($type == 'zones') {
                    // Get Blocks details from DB table for limit 1000.
                    $blocks = $this->OoscBlock->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Zone Name')),
                        array('label' => __('Zone ID')),
                        array('label' => __('District Name')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));
                    
                    if (!empty($blocks) && count($blocks) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($blocks as $block) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($block['OoscBlock']['ob_block_name']) && !empty($block['OoscBlock']['ob_block_name']) ? $block['OoscBlock']['ob_block_name'] : "NA",
                                isset($block['OoscBlock']['ob_id']) && !empty($block['OoscBlock']['ob_id']) ? $block['OoscBlock']['ob_id'] : "NA",
                                isset($block['OoscDistrict']['od_district_name']) && !empty($block['OoscDistrict']['od_district_name']) ? $block['OoscDistrict']['od_district_name'] : 'NA',
                                isset($block['OoscBlock']['ob_status']) && !empty($block['OoscBlock']['ob_status']) ? 'Enabled' : 'Disabled',
                                (isset($block['OoscBlock']['ob_date_added']) && !empty($block['OoscBlock']['ob_date_added']) && $block['OoscBlock']['ob_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($block['OoscBlock']['ob_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Zone List exported into excel.';
                    }
                } else if ($type == 'clusters') {
                    // Get Clusters details from DB table for limit 1000.
                    $results = $this->OoscCluster->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Cluster Name')),
                        array('label' => __('Cluster ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($result['OoscCluster']['oc_cluster_name']) && !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] : "NA",
                                isset($result['OoscCluster']['oc_id']) && !empty($result['OoscCluster']['oc_id']) ? $result['OoscCluster']['oc_id'] : "NA",
                                isset($result['OoscCluster']['oc_status']) && !empty($result['OoscCluster']['oc_status']) ? 'Enabled' : 'Disabled',
                                (isset($result['OoscCluster']['oc_date_added']) && !empty($result['OoscCluster']['oc_date_added']) && $result['OoscCluster']['oc_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscCluster']['oc_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Cluster List exported into excel.';
                    }
                } else if ($type == 'panchayats') {
                    // Get Panchayats details from DB table for limit 1000.
                    $results = $this->OoscPanchayat->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Panchayat/Municipal Name')),
                        array('label' => __('Panchayat/Municipal ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($result['OoscPanchayat']['op_panchayat_name']) && !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] : "NA",
                                isset($result['OoscPanchayat']['op_id']) && !empty($result['OoscPanchayat']['op_id']) ? $result['OoscPanchayat']['op_id'] : "NA",
                                isset($result['OoscPanchayat']['op_status']) && !empty($result['OoscPanchayat']['op_status']) ? 'Enabled' : 'Disabled',
                                (isset($result['OoscPanchayat']['op_date_added']) && !empty($result['OoscPanchayat']['op_date_added']) && $result['OoscPanchayat']['op_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscPanchayat']['op_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Panchayat List exported into excel.';
                    }
                } else if ($type == 'villages') {
                    // Get Villages details from DB table for limit 1000.
                    $results = $this->OoscVillage->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Village/Ward Name')),
                        array('label' => __('Village/Ward ID')),
                        array('label' => __('Zone')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : "NA",
                                isset($result['OoscVillage']['ov_id']) && !empty($result['OoscVillage']['ov_id']) ? $result['OoscVillage']['ov_id'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
                                isset($result['OoscVillage']['ov_status']) && !empty($result['OoscVillage']['ov_status']) ? 'Enabled' : 'Disabled',
                                (isset($result['OoscVillage']['ov_date_added']) && !empty($result['OoscVillage']['ov_date_added']) && $result['OoscVillage']['ov_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscVillage']['ov_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Village List exported into excel.';
                    }
                } else if ($type == 'habitations') {
                    // Get Habitations details from DB table for limit 1000.
                    $results = $this->OoscHabitation->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Habitation Name')),
                        array('label' => __('Habitation ID')),
                        array('label' => __('Village/Ward')),
                        array('label' => __('Zone')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($result['OoscHabitation']['oh_habitation_name']) && !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] : "NA",
                                isset($result['OoscHabitation']['oh_id']) && !empty($result['OoscHabitation']['oh_id']) ? $result['OoscHabitation']['oh_id'] : "NA",
                                isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
                                isset($result['OoscHabitation']['oh_status']) && !empty($result['OoscHabitation']['oh_status']) ? 'Enabled' : 'Disabled',
                                (isset($result['OoscHabitation']['oh_date_added']) && !empty($result['OoscHabitation']['oh_date_added']) && $result['OoscHabitation']['oh_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscHabitation']['oh_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Habitation List exported into excel.';
                    }
                } else if ($type == 'disecodes') {
                    // Get DISE Code details from DB table for limit 1000.
                    $results = $this->OoscDiseCode->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('DISE Code')),
                        array('label' => __('School Name')),
                        array('label' => __('Panchayat/Municipal')),
                        array('label' => __('Cluster')),
                        array('label' => __('Zone')),
                        array('label' => __('CDBlock')),
                        array('label' => __('Assembly')),
                        array('label' => __('District')),
                        array('label' => __('Rural/Urban')),
                        array('label' => __('Is School a Special Training Center?')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($results) && count($results) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($results as $result) {
                            //set the rural urban status for the child. By Saurav Choudhary on 30-Dec-2021. Bug #126555
                            $rural_urban_status = "NA";
                            if(isset($result['OoscDiseCode']['odc_rural_urban_status']) && !empty($result['OoscDiseCode']['odc_rural_urban_status'])){
                                if($result['OoscDiseCode']['odc_rural_urban_status'] == 1){
                                    $rural_urban_status = "Rural";
                                } elseif($result['OoscDiseCode']['odc_rural_urban_status'] == 2) {
                                    $rural_urban_status = "Urban";
                                }
                            }
                            //set the Is School a Special Training Center? status for the child. By Saurav Choudhary on 30-Dec-2021. Bug #126555
                            $stp_status = "NA";
                            if(isset($result['OoscDiseCode']['odc_school_special_training_center']) && !empty($result['OoscDiseCode']['odc_school_special_training_center'])){
                                if($result['OoscDiseCode']['odc_school_special_training_center'] == 241){
                                    $stp_status = "No";
                                } elseif($result['OoscDiseCode']['odc_school_special_training_center'] == 242) {
                                    $stp_status = "Yes, Residential Special Training Center";
                                } elseif($result['OoscDiseCode']['odc_school_special_training_center'] == 243) {
                                    $stp_status = "Yes, Non-Residential Special Training Center";
                                }
                            }
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($result['OoscDiseCode']['odc_dise_code']) && !empty($result['OoscDiseCode']['odc_dise_code']) ? $result['OoscDiseCode']['odc_dise_code'] : "NA",
                                isset($result['OoscDiseCode']['odc_school_name']) && !empty($result['OoscDiseCode']['odc_school_name']) ? $result['OoscDiseCode']['odc_school_name'] : "NA",
                                isset($result['OoscPanchayat']['op_panchayat_name']) && !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] : "NA",
                                isset($result['OoscCluster']['oc_cluster_name']) && !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscCdblock']['ocb_cdblock_name']) && !empty($result['OoscCdblock']['ocb_cdblock_name']) ? $result['OoscCdblock']['ocb_cdblock_name'] : "NA",
                                isset($result['OoscAssembly']['oa_assembly_name']) && !empty($result['OoscAssembly']['oa_assembly_name']) ? $result['OoscAssembly']['oa_assembly_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
                                $rural_urban_status,
                                $stp_status,
                                isset($result['OoscDiseCode']['odc_status']) && !empty($result['OoscDiseCode']['odc_status']) ? 'Enabled' : 'Disabled',
                                (isset($result['OoscDiseCode']['odc_date_added']) && !empty($result['OoscDiseCode']['odc_date_added']) && $result['OoscDiseCode']['odc_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscDiseCode']['odc_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'DISE Code List exported into excel.';
                    }
                } else if ($type == 'languages') {
                    // Get Languages details from DB table for limit 1000.
                    $languages = $this->OoscLanguage->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Language Name')),
                        array('label' => __('Status')),
                        array('label' => __('Added On')),
                    );
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($languages) && count($languages) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($languages as $language) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                isset($language['OoscLanguage']['ol_language_name']) && !empty($language['OoscLanguage']['ol_language_name']) ? $language['OoscLanguage']['ol_language_name'] : "NA",
                                isset($language['OoscLanguage']['ol_status']) && !empty($language['OoscLanguage']['ol_status']) ? 'Enabled' : 'Disabled',
                                (isset($language['OoscLanguage']['ol_date_added']) && !empty($language['OoscLanguage']['ol_date_added']) && $language['OoscLanguage']['ol_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($language['OoscLanguage']['ol_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Languages List exported into excel.';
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
        } else {

            require_once APP . 'Vendor/PHPExcel/Shared/Date.php';

            //Code for Full Excel Export
            //Check Scheduled Jobs of Export
            //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
            require APP . 'Vendor/vendor/autoload.php';
            
            $commandFile = Configure::read('EXPORT_EXCEL_PATH') . "shell_command.txt";
            $commandFileHandler = fopen($commandFile, "a");

            //Check and Set a bit into log file to run the cron
            $bitFile = Configure::read('EXPORT_EXCEL_PATH') . "full_export_bit.txt";
            //Get Previous Bit
            $bitFileHandler = fopen($bitFile, "r");
            $bitFileContent = fread($bitFileHandler, 100);
            fclose($bitFileHandler);
            //Ends            
            if ($bitFileContent == 1) {
                //Do not run the cron
                $checkJob = $this->OoscExportJob->find("first", array(
                    'conditions' => array('oej_status !=' => '3'), 'order' => array('oej_id ASC')
                        )
                );
                if (isset($checkJob) && !empty($checkJob)) {
                    $attachments = array();
                    $data = '';
                    $subject = 'Export Bit set 1';
                    $to = Configure::read("send_mail_to");
                    $cc = Configure::read("send_mail_cc");
                    if (isset($cc) && !empty($cc)) {
                        $cc = explode(",", $cc);
                    }
                    parent::sendMail($to, $cc, $subject, $data, 'default', 'smtp', 'html', $attachments);
                }
            } else {
                //Set the bit
                $bitFileHandler = fopen($bitFile, "w+");
//                fwrite($bitFileHandler, '1');                
                fclose($bitFileHandler);

                $checkJob = $this->OoscExportJob->find("first", array(
                    'conditions' => array('oej_status !=' => '3'), 'order' => array('oej_id ASC')
                        )
                );

                if (isset($checkJob) && !empty($checkJob)) {
                    $type = $checkJob['OoscExportJob']['oej_export_entity'];

                    if (!empty($type)) {
                        $fileName = "oosc_" . $type . "_" . strtotime(date("d-M-Y H:i:s")) . ".xlsx";

                        if (file_exists(Configure::read('EXPORT_EXCEL_PATH') . $fileName)) {
                            unlink(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                        }

                        $index = $checkJob['OoscExportJob']['oej_index'];
                        //Get All Users from DB Table
                        if (isset($index) && $index != '') {
                            //Starting Index
                            $offset = $index - 1;
                            //Total Records Limit
                            $limit = Configure::read('FULL_EXPORT_ITERATION_LIMIT');
                            //Last index for next iteration
                            $lastIndex = $index + $limit;

                            //Get Filename
                            if ($index > 1) {
                                $fileName = $checkJob['OoscExportJob']['oej_file_name'];
                            }

                            if ($index == 1) {
                                //Write Excel File Header
                                parent::writeIntoExcel('header', $fileName, array(), $type);
                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                //Check if unformatted excel required
                                if (Configure::read('FULL_EXPORT_TYPE') == '1') {
                                    $csvFileName = 'oosc_' . $type . '_0' . '.csv';
                                    //Convert excel file into CSV
                                    shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                }
                                //EOC
                            }
                            $filter_options = '';
                            if (!empty($checkJob['OoscExportJob']['oej_filter_options'])) {
                                $filter_options = json_decode($checkJob['OoscExportJob']['oej_filter_options'], true);
                            }

                            if (is_numeric($offset) != '' && is_numeric($limit) != '') {
                                switch ($type) {
                                    // Full Export for Users  
                                    case 'users':
                                        //Get Users from DB Table
                                        $users = $this->OoscUser->getAllforExport($filter_options, $offset, $limit);
                                        //Get Users count
                                        $totalCount = $this->OoscUser->getCount($filter_options);
                                        if (!empty($users) && count($users) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($users as $user) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    $user['OoscUser']['ou_user_first_name'] . ' ' . $user['OoscUser']['ou_user_last_name'],
                                                    $user['OoscUser']['ou_user_name'],
                                                    isset($user['OoscUser']['ou_email_id']) && !empty($user['OoscUser']['ou_email_id']) ? $user['OoscUser']['ou_email_id'] : 'NA',
                                                    $user['OoscUser']['ou_user_unique_code'],
                                                    isset($user['OoscUser']['ou_user_contact_no']) && !empty($user['OoscUser']['ou_user_contact_no']) ? $user['OoscUser']['ou_user_contact_no'] : 'NA',
                                                    $user['OoscUserType']['out_user_type'],
                                                    ($user['OoscUser']['ou_status'] == '1') ? 'Enabled' : 'Disabled',
                                                    date("d-M-Y h:i A", strtotime($user['OoscUser']['ou_date_added']))
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Users List exported into excel.';
                                        }
                                        break;
                                    // Full Export for User Type
                                    case 'users_type':
                                        ///Get User Types from DB Table
                                        $userTypes = $this->OoscUserType->getAllforExport($filter_options, $offset, $limit);
                                        //Get User Types count
                                        $totalCount = $this->OoscUserType->getCount();
                                        if (!empty($userTypes) && count($userTypes) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($userTypes as $userType) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    $userType['OoscUserType']['out_user_type'],
                                                    date("d-M-Y h:i A", strtotime($userType['OoscUserType']['out_date_added'])),
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'User Types List exported into excel.';
                                        }
                                        break;
                                    // Full Export for User Areas
                                    case 'usersareas':
                                        ///Get User Areas from DB Table
                                        $userAreas = $this->OoscUserArea->getAllforExport($filter_options, $offset, $limit);
                                        //Get User Areas count
                                        $totalCount = $this->OoscUserArea->getCount($filter_options);
                                        if (!empty($userAreas) && count($userAreas) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($userAreas as $user) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    $user['OoscUser']['ou_user_first_name'] . ' ' . $user['OoscUser']['ou_user_last_name'],
                                                    isset($user['OoscDistrict']['od_district_name']) && !empty($user['OoscDistrict']['od_district_name']) ? $user['OoscDistrict']['od_district_name'] : 'NA',
                                                    isset($user['OoscBlock']['ob_block_name']) && !empty($user['OoscBlock']['ob_block_name']) ? $user['OoscBlock']['ob_block_name'] : 'NA',
                                                    isset($user['OoscCluster']['oc_cluster_name']) && !empty($user['OoscCluster']['oc_cluster_name']) ? $user['OoscCluster']['oc_cluster_name'] : 'NA',
                                                    isset($user['OoscPanchayat']['op_panchayat_name']) && !empty($user['OoscPanchayat']['op_panchayat_name']) ? $user['OoscPanchayat']['op_panchayat_name'] : 'NA',
                                                    isset($user['OoscVillage']['ov_village_name']) && !empty($user['OoscVillage']['ov_village_name']) ? $user['OoscVillage']['ov_village_name'] : 'NA',
                                                    isset($user['OoscHabitation']['oh_habitation_name']) && !empty($user['OoscHabitation']['oh_habitation_name']) ? $user['OoscHabitation']['oh_habitation_name'] : 'NA',
                                                    isset($user['OoscDiseCode']['odc_school_name']) && !empty($user['OoscDiseCode']['odc_school_name']) ? $user['OoscDiseCode']['odc_school_name'] : 'NA',
                                                    isset($user['OoscDiseCode']['odc_dise_code']) && !empty($user['OoscDiseCode']['odc_dise_code']) ? $user['OoscDiseCode']['odc_dise_code'] : 'NA',
                                                    date("d-M-Y h:i A", strtotime($user['OoscUserArea']['oua_date_added'])),
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'User Areas List exported into excel.';
                                        }
                                        break;
                                    // Full Export for District
                                    case 'districts':
                                        ///Get Districts from DB Table
                                        $districts = $this->OoscDistrict->getAllforExport($filter_options, $offset, $limit);
                                        //Get Districts count
                                        $totalCount = $this->OoscDistrict->getCount($filter_options);
                                        if (!empty($districts) && count($districts) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($districts as $district) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($district['OoscDistrict']['od_district_name']) && !empty($district['OoscDistrict']['od_district_name']) ? $district['OoscDistrict']['od_district_name'] : "NA",
                                                    isset($district['OoscDistrict']['od_id']) && !empty($district['OoscDistrict']['od_id']) ? $district['OoscDistrict']['od_id'] : "NA",
                                                    isset($district['OoscDistrict']['od_status']) && !empty($district['OoscDistrict']['od_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($district['OoscDistrict']['od_date_updated']) && !empty($district['OoscDistrict']['od_date_updated']) && $district['OoscDistrict']['od_date_updated'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($district['OoscDistrict']['od_date_updated'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Districts List exported into excel.';
                                        }
                                        break;
                                    // Full Export for CDBlocks
                                    case 'cdblocks':
                                        ///Get Blocks from DB Table
                                        $cdblocks = $this->OoscCdblock->getAllforExport($filter_options, $offset, $limit);
                                        //Get Blocks count
                                        $totalCount = $this->OoscCdblock->getCount($filter_options);
                                        if (!empty($cdblocks) && count($cdblocks) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($cdblocks as $cdblock) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($cdblock['OoscCdblock']['ocb_cdblock_name']) && !empty($cdblock['OoscCdblock']['ocb_cdblock_name']) ? $cdblock['OoscCdblock']['ocb_cdblock_name'] : "NA",
                                                    isset($cdblock['OoscCdblock']['ocb_id']) && !empty($cdblock['OoscCdblock']['ocb_id']) ? $cdblock['OoscCdblock']['ocb_id'] : "NA",
                                                    isset($cdblock['OoscCdblock']['ocb_status']) && !empty($cdblock['OoscCdblock']['ocb_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($cdblock['OoscCdblock']['ocb_date_added']) && !empty($cdblock['OoscCdblock']['ocb_date_added']) && $cdblock['OoscCdblock']['ocb_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($cdblock['OoscCdblock']['ocb_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'CDBlocks List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Zones
                                    case 'zones':
                                        ///Get Zones from DB Table
                                        $blocks = $this->OoscBlock->getAllforExport($filter_options, $offset, $limit);
                                        //Get Blocks count
                                        $totalCount = $this->OoscBlock->getCount($filter_options);
                                        if (!empty($blocks) && count($blocks) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($blocks as $block) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($block['OoscBlock']['ob_block_name']) && !empty($block['OoscBlock']['ob_block_name']) ? $block['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($block['OoscBlock']['ob_id']) && !empty($block['OoscBlock']['ob_id']) ? $block['OoscBlock']['ob_id'] : "NA",
                                                    isset($block['OoscDistrict']['od_district_name']) && !empty($block['OoscDistrict']['od_district_name']) ? $block['OoscDistrict']['od_district_name'] : 'NA',
                                                    isset($block['OoscBlock']['ob_status']) && !empty($block['OoscBlock']['ob_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($block['OoscBlock']['ob_date_added']) && !empty($block['OoscBlock']['ob_date_added']) && $block['OoscBlock']['ob_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($block['OoscBlock']['ob_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Zones List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Assemblies
                                    case 'assemblies':
                                        ///Get Blocks from DB Table
                                        $assemblies = $this->OoscAssembly->getAllforExport($filter_options, $offset, $limit);
                                        //Get Blocks count
                                        $totalCount = $this->OoscAssembly->getCount($filter_options);
                                        if (!empty($assemblies) && count($assemblies) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($assemblies as $assembly) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($assembly['OoscAssembly']['oa_assembly_name']) && !empty($assembly['OoscAssembly']['oa_assembly_name']) ? $assembly['OoscAssembly']['oa_assembly_name'] : "NA",
                                                    isset($assembly['OoscAssembly']['oa_id']) && !empty($assembly['OoscAssembly']['oa_id']) ? $assembly['OoscAssembly']['oa_id'] : "NA",
                                                    isset($assembly['OoscAssembly']['oa_status']) && !empty($assembly['OoscAssembly']['oa_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($assembly['OoscAssembly']['oa_date_updated']) && !empty($assembly['OoscAssembly']['oa_date_updated']) && $assembly['OoscAssembly']['oa_date_updated'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($assembly['OoscAssembly']['oa_date_updated'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Assemblies List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Clusters
                                    case 'clusters':
                                        ///Get Blocks from DB Table
                                        $clusters = $this->OoscCluster->getAllforExport($filter_options, $offset, $limit);
                                        //Get Blocks count
                                        $totalCount = $this->OoscCluster->getCount($filter_options);
                                        if (!empty($clusters) && count($clusters) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($clusters as $cluster) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($cluster['OoscCluster']['oc_cluster_name']) && !empty($cluster['OoscCluster']['oc_cluster_name']) ? $cluster['OoscCluster']['oc_cluster_name'] : "NA",
                                                    isset($cluster['OoscCluster']['oc_id']) && !empty($cluster['OoscCluster']['oc_id']) ? $cluster['OoscCluster']['oc_id'] : "NA",
                                                    isset($cluster['OoscCluster']['oc_status']) && !empty($cluster['OoscCluster']['oc_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($cluster['OoscCluster']['oc_date_added']) && !empty($cluster['OoscCluster']['oc_date_added']) && $cluster['OoscCluster']['oc_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($cluster['OoscCluster']['oc_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Assemblies List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Panchayats
                                    case 'panchayats':
                                        ///Get Panchayats from DB Table
                                        $panchayats = $this->OoscPanchayat->getAllforExport($filter_options, $offset, $limit);
                                        //Get Panchayats count
                                        $totalCount = $this->OoscPanchayat->getCount($filter_options);
                                        if (!empty($panchayats) && count($panchayats) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($panchayats as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($result['OoscPanchayat']['op_panchayat_name']) && !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] : "NA",
                                                    isset($result['OoscPanchayat']['op_id']) && !empty($result['OoscPanchayat']['op_id']) ? $result['OoscPanchayat']['op_id'] : "NA",
                                                    isset($result['OoscPanchayat']['op_status']) && !empty($result['OoscPanchayat']['op_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($result['OoscPanchayat']['op_date_added']) && !empty($result['OoscPanchayat']['op_date_added']) && $result['OoscPanchayat']['op_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscPanchayat']['op_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Panchayats List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Villages
                                    case 'villages':
                                        ///Get Villages from DB Table
                                        $villages = $this->OoscVillage->getAllforExport($filter_options, $offset, $limit);
                                        //Get Panchayats count
                                        $totalCount = $this->OoscVillage->getCount($filter_options);
                                        if (!empty($villages) && count($villages) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($villages as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : "NA",
                                                    isset($result['OoscVillage']['ov_id']) && !empty($result['OoscVillage']['ov_id']) ? $result['OoscVillage']['ov_id'] : "NA",
                                                    isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
                                                    isset($result['OoscVillage']['ov_status']) && !empty($result['OoscVillage']['ov_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($result['OoscVillage']['ov_date_added']) && !empty($result['OoscVillage']['ov_date_added']) && $result['OoscVillage']['ov_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscVillage']['ov_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Villages List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Habitations
                                    case 'habitations':
                                        ///Get Habitations from DB Table
                                        $habitations = $this->OoscHabitation->getAllforExport($filter_options, $offset, $limit);
                                        //Get Panchayats count
                                        $totalCount = $this->OoscHabitation->getCount($filter_options);
                                        if (!empty($habitations) && count($habitations) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($habitations as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($result['OoscHabitation']['oh_habitation_name']) && !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] : "NA",
                                                    isset($result['OoscHabitation']['oh_id']) && !empty($result['OoscHabitation']['oh_id']) ? $result['OoscHabitation']['oh_id'] : "NA",
                                                    isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : "NA",
                                                    isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
                                                    isset($result['OoscHabitation']['oh_status']) && !empty($result['OoscHabitation']['oh_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($result['OoscHabitation']['oh_date_added']) && !empty($result['OoscHabitation']['oh_date_added']) && $result['OoscHabitation']['oh_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($result['OoscHabitation']['oh_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Habitations List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Disecodes
                                    case 'disecodes':
                                        ///Get DiseCodes from DB Table
                                        $disecodes = $this->OoscDiseCode->getAllforExport($filter_options, $offset, $limit);
                                        //Get DiseCodes count
                                        $totalCount = $this->OoscDiseCode->getCount($filter_options);
                                        if (!empty($disecodes) && count($disecodes) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($disecodes as $disecode) {
                                                //set the rural urban status for the child. By Saurav Choudhary on 30-Dec-2021. Bug #126555
                                                $rural_urban_status = "NA";
                                                if(isset($disecode['OoscDiseCode']['odc_rural_urban_status']) && !empty($disecode['OoscDiseCode']['odc_rural_urban_status'])){
                                                    if($disecode['OoscDiseCode']['odc_rural_urban_status'] == 1){
                                                        $rural_urban_status = "Rural";
                                                    } elseif($disecode['OoscDiseCode']['odc_rural_urban_status'] == 2) {
                                                        $rural_urban_status = "Urban";
                                                    }
                                                }
                                                //set the Is School a Special Training Center? status for the child. By Saurav Choudhary on 30-Dec-2021. Bug #126555
                                                $stp_status = "NA";
                                                if(isset($disecode['OoscDiseCode']['odc_school_special_training_center']) && !empty($disecode['OoscDiseCode']['odc_school_special_training_center'])){
                                                    if($disecode['OoscDiseCode']['odc_school_special_training_center'] == 241){
                                                        $stp_status = "No";
                                                    } elseif($disecode['OoscDiseCode']['odc_school_special_training_center'] == 242) {
                                                        $stp_status = "Yes, Residential Special Training Center";
                                                    } elseif($disecode['OoscDiseCode']['odc_school_special_training_center'] == 243) {
                                                        $stp_status = "Yes, Non-Residential Special Training Center";
                                                    }
                                                }
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($disecode['OoscDiseCode']['odc_dise_code']) && !empty($disecode['OoscDiseCode']['odc_dise_code']) ? $disecode['OoscDiseCode']['odc_dise_code'] : "NA",
                                                    isset($disecode['OoscDiseCode']['odc_school_name']) && !empty($disecode['OoscDiseCode']['odc_school_name']) ? $disecode['OoscDiseCode']['odc_school_name'] : "NA",
                                                    isset($disecode['OoscPanchayat']['op_panchayat_name']) && !empty($disecode['OoscPanchayat']['op_panchayat_name']) ? $disecode['OoscPanchayat']['op_panchayat_name'] : "NA",
                                                    isset($disecode['OoscCluster']['oc_cluster_name']) && !empty($disecode['OoscCluster']['oc_cluster_name']) ? $disecode['OoscCluster']['oc_cluster_name'] : "NA",
                                                    isset($disecode['OoscBlock']['ob_block_name']) && !empty($disecode['OoscBlock']['ob_block_name']) ? $disecode['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($disecode['OoscCdblock']['ocb_cdblock_name']) && !empty($disecode['OoscCdblock']['ocb_cdblock_name']) ? $disecode['OoscCdblock']['ocb_cdblock_name'] : "NA",
                                                    isset($disecode['OoscAssembly']['oa_assembly_name']) && !empty($disecode['OoscAssembly']['oa_assembly_name']) ? $disecode['OoscAssembly']['oa_assembly_name'] : "NA",
                                                    isset($disecode['OoscDistrict']['od_district_name']) && !empty($disecode['OoscDistrict']['od_district_name']) ? $disecode['OoscDistrict']['od_district_name'] : 'NA',
                                                    $rural_urban_status,
                                                    $stp_status,
                                                    isset($disecode['OoscDiseCode']['odc_status']) && !empty($disecode['OoscDiseCode']['odc_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($disecode['OoscDiseCode']['odc_date_added']) && !empty($disecode['OoscDiseCode']['odc_date_added']) && $disecode['OoscDiseCode']['odc_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($disecode['OoscDiseCode']['odc_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Dise Codes List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Languages
                                    case 'languages':
                                        ///Get Languages from DB Table
                                        $languages = $this->OoscLanguage->getAllforExport($filter_options, $offset, $limit);
                                        //Get Languages count
                                        $totalCount = $this->OoscLanguage->getCount($filter_options);
                                        if (!empty($languages) && count($languages) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($languages as $language) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($language['OoscLanguage']['ol_language_name']) && !empty($language['OoscLanguage']['ol_language_name']) ? $language['OoscLanguage']['ol_language_name'] : "NA",
                                                    isset($language['OoscLanguage']['ol_status']) && !empty($language['OoscLanguage']['ol_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($language['OoscLanguage']['ol_date_added']) && !empty($language['OoscLanguage']['ol_date_added']) && $language['OoscLanguage']['ol_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($language['OoscLanguage']['ol_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Languages List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Households
                                    case 'households':
                                        ///Get Households from DB Table
                                        $households = $this->OoscHouseholdTempDetail->getAllforExport($filter_options, $offset, $limit);
                                        //Get Households count                                        
                                        $totalCount = $this->OoscHouseholdTempDetail->getCount($filter_options);
                                        if (!empty($households) && count($households) > 0) {
                                            $export = true;
                                            $record_counter = $index;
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

                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($households as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    $result['OoscHouseholdTempDetail']['ohd_household_code'],
                                                    $result['OoscHouseholdTempDetail']['ohd_household_head'],
                                                    $result['OoscDistrict']['od_district_name'] . ' (' . $result['OoscDistrict']['od_id'] . ')',
                                                    $result['OoscBlock']['ob_block_name'] . ' (' . $result['OoscBlock']['ob_id'] . ')',
                                                    !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] . ' (' . $result['OoscCluster']['oc_id'] . ')' : 'NA',
                                                    !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] . ' (' . $result['OoscPanchayat']['op_id'] . ')': 'NA',
                                                    !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] . ' (' . $result['OoscVillage']['ov_id'] . ')' : 'NA',
                                                    !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] . ' (' . $result['OoscHabitation']['oh_id'] . ')' : 'NA',
                                                    (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '1') ? 'Male' : (($result['OoscHouseholdTempDetail']['ohd_household_gender'] == '2') ? 'Female' : 'Transgender')),
                                                    $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_marital_status']],
                                                    $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_religion']],
                                                    $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_social_group']],
                                                    $dropdownContentList[$result['OoscHouseholdTempDetail']['ohd_main_occupation']],
                                                    ($result['OoscHouseholdTempDetail']['ohd_is_in_bpl'] == '1') ? 'Yes' : 'No',
                                                    $result['OoscHouseholdTempDetail']['ohd_total_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_male_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_female_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_transgender_members'],
                                                    //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                                    $result['OoscHouseholdTempDetail']['ohd_3_5_yr_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_6_10_yr_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_11_13_yr_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_14_15_yr_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_16_17_yr_members'],
                                                    $result['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'],
                                                    $result['OoscUser']['ou_user_first_name'] . ' ' . $result['OoscUser']['ou_user_last_name'] . ' (' . $result['OoscUser']['ou_user_name'] . ')',
                                                    date("d-M-Y h:i A", strtotime($result['OoscHouseholdTempDetail']['ohd_survey_date'])),
                                                    $result['OoscHouseholdTempDetail']['ohd_survey_year'],
                                                    (($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '1') ? 'Pending' : (($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') ? 'Approved' : 'Disapproved')),
                                                    date("d-M-Y h:i A", strtotime($result['OoscHouseholdTempDetail']['ohd_date_added'])),
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type, Configure::read('FULL_EXPORT_TYPE'));
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Household List exported into excel.';
                                        }
                                        break;
                                    // Full Export for Children
                                    case 'children':
                                        ///Get Children from DB Table
                                        $children = $this->OoscChildrenTempDetail->getAllforExport($filter_options, $offset, $limit);
                                        //Get Children count                                        
                                        $totalCount = $this->OoscChildrenTempDetail->getCount($filter_options);
                                        if (!empty($children) && count($children) > 0) {
                                            $export = true;
                                            $record_counter = $index;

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
                                            
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($children as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    $result['OoscChildrenTempDetail']['ocd_id'],
                                                    $result['OoscChildrenTempDetail']['ocd_household_code'],
                                                    $result['OoscChildrenTempDetail']['ocd_sno'],
                                                    $result['OoscChildrenTempDetail']['ocd_child_name'],
                                                    $result['OoscChildrenTempDetail']['ocd_father_name'],
                                                    $result['OoscChildrenTempDetail']['ocd_mother_name'],
                                                    !empty($result['od']['od_district_name']) ? $result['od']['od_district_name'] : 'NA',
                                                    !empty($result['ob']['ob_block_name']) ? $result['ob']['ob_block_name'] : 'NA',
                                                    !empty($result['oc']['oc_cluster_name']) ? $result['oc']['oc_cluster_name'] : 'NA',
                                                    !empty($result['op']['op_panchayat_name']) ? $result['op']['op_panchayat_name'] : 'NA',
                                                    !empty($result['Village']['ov_village_name']) ? $result['Village']['ov_village_name'] : 'NA',
                                                    !empty($result['Habitation']['oh_habitation_name']) ? $result['Habitation']['oh_habitation_name'] : 'NA',
                                                    !empty($result['OoscChildrenTempDetail']['ocd_dob']) && $result['OoscChildrenTempDetail']['ocd_dob'] != '0000-00-00' ? date("d-M-Y", strtotime($result['OoscChildrenTempDetail']['ocd_dob'])) : 'NA',
                                                    $result['OoscChildrenTempDetail']['ocd_age'] . ' Years',
                                                    (($result['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : (($result['OoscChildrenTempDetail']['ocd_gender'] == '2') ? 'Female' : 'Transgender')),
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_marital_status']],
                                                    ($result['OoscChildrenTempDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No',
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_education_status']],
                                                    (!empty($result['OoscChildrenTempDetail']['ocd_enrolled_class']) ? $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_class']] : (!empty($result['OoscChildrenTempDetail']['ocd_dropout_class']) ? $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_dropout_class']] :'NA')),
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_institute']],
                                                    (($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '1') ? 'Pending' : (($result['OoscHouseholdTempDetail']['ohd_approval_status'] == '2') ? 'Approved' : 'Disapproved')),
                                                    $result['ou']['ou_user_first_name']." ".$result['ou']['ou_user_last_name'],
                                                    !empty($result['OoscChildrenTempDetail']['ocd_date_added']) && $result['OoscChildrenTempDetail']['ocd_date_added'] != '0000-00-00 00:00:00' ? date("d-M-Y h:i A", strtotime($result['OoscChildrenTempDetail']['ocd_date_added'])) : 'NA',
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type, Configure::read('FULL_EXPORT_TYPE'));
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Children List exported into excel.';
                                        }
                                        break;
                                        
                                    case 'villagesDashboard':
                                        //Get Users from DB Table
                                        $villages = $this->OoscChildrenTempDetail->getAllforFullVillageDashbaord($filter_options,$offset,$limit);
										
                                        //Get Users count
                                        $totalCount = $this->OoscVillage->getCount($filter_options);
                                        if (!empty($villages) && count($villages) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
                                            foreach ($villages as $result) {
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : 'NA' ,
                                                    !empty($result['total_tola_surveyed']) ? $result['total_tola_surveyed']: '0' ,
                                                    !empty($result['total_tola_survey_pending']) ? $result['total_tola_survey_pending']: '0' ,
                                                    !empty($result['total_children_identified']) ? $result['total_children_identified']: '0' ,
                                                    !empty($result['total_children_planned']) ? $result['total_children_planned']: '0' ,
                                                    !empty($result['total_children_enrolled']) ? $result['total_children_enrolled']: '0' ,
                                                    !empty($result['total_children_monitored']) ? $result['total_children_monitored']: '0' ,
                                                );
                                                $record_counter++;
                                            }
                                            
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type);
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Revenue Villages exported into excel.';
                                        }
                                        break;
                                    // Full Export for Special Training Center
                                    /*case 'childrenMonitoring':
                                        ///Get Children from DB Table
                                        $childrenMonitoring = $this->OoscChildrenMonitoringFormTempDetail->getAllforExport($filter_options, $offset, $limit);
                                        //Get Children count                                        
                                        $totalCount = $this->OoscChildrenMonitoringFormTempDetail->getCount($filter_options);
                                        if (!empty($childrenMonitoring) && count($childrenMonitoring) > 0) {
                                            $export = true;
                                            $record_counter = $index;
                                            //Array contains data to write into excel
                                            $dataArray = array();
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

                                            foreach ($childrenMonitoring as $result) {
                                                $dataArray[] = array(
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
                                                    date("d-M-Y h:i A", strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_monitoring_date'])),
                                                    ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_pray_practice'] == '1') ? 'Yes' : 'No',
                                                    ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_play_activity'] == '1') ? 'Yes' : 'No',
                                                    ($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_tlm_availability'] == '1') ? 'Yes' : 'No',
                                                    "'" . $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_latitude'],
                                                    "'" . $result['OoscChildrenMonitoringFormTempDetail']['ocmfd_longitude'],
                                                    isset($result['SurveyDetail']['ocd_child_name']) && !empty($result['SurveyDetail']['ocd_child_name']) ? $result['SurveyDetail']['ocd_child_name'] : 'NULL',
//                                                    isset($result['MonitoringFormData']['ocmd_social_group']) && !empty($result['MonitoringFormData']['ocmd_social_group']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_social_group']] : 'NULL',
                                                    isset($result['MonitoringFormData']['ocmd_class_id']) && !empty($result['MonitoringFormData']['ocmd_class_id']) ? $result['MonitoringFormData']['ocmd_class_id'] : 'NULL',
                                                    isset($result['MonitoringFormData']['ocmd_attendance']) && !empty($result['MonitoringFormData']['ocmd_attendance']) ? $result['MonitoringFormData']['ocmd_attendance'] == '1' ? 'Present' : 'Absent' : 'NULL',
                                                    (isset($result['MonitoringFormData']['ocmd_attendance']) && $result['MonitoringFormData']['ocmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['ocmd_language']) && !empty($result['MonitoringFormData']['ocmd_language']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_language']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_language']] : 'NULL'),
                                                    (isset($result['MonitoringFormData']['ocmd_attendance']) && $result['MonitoringFormData']['ocmd_attendance'] != '1') ? 'To be examined' : (isset($result['MonitoringFormData']['ocmd_math']) && !empty($result['MonitoringFormData']['ocmd_math']) && isset($dropdownContentList[$result['MonitoringFormData']['ocmd_math']]) ? $dropdownContentList[$result['MonitoringFormData']['ocmd_math']] : 'NULL'),
                                                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column
                                                    isset($result['SurveyDetail']['ocd_is_child_disabled']) ? ($result['SurveyDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No' : 'NA',
                                                    date("d-M-Y h:i A", strtotime($result['OoscChildrenMonitoringFormTempDetail']['ocmfd_date_added']))
                                                );
                                                $record_counter++;
                                            }
                                            if (!empty($dataArray)) {
                                                //Write data into Excel File
                                                parent::writeIntoExcel('data', $fileName, $dataArray, $type, Configure::read('FULL_EXPORT_TYPE'));
                                                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                                                $csvIndex = ceil($index / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                                $csvFileName = 'oosc_' . $type . '_' . $csvIndex . '.csv';
                                                //Convert excel file into CSV
                                                shell_exec('ssconvert ' . Configure::read('EXPORT_EXCEL_PATH') . $fileName . ' ' . Configure::read('EXPORT_EXCEL_PATH') . $csvFileName);
                                                //EOC
                                            }
                                            //Audit Log Entry
                                            $audit_log_message = 'Children Monitoring List exported into excel.';
                                        }
                                        break;
                                        */
                                }
                            }
                        }

                        // close table and output
                        if ($export && !empty($fileName)) {
                            $download_url = FULL_BASE_URL . Configure::read('ROOT_DIR') . 'files/export_excel/' . $fileName;
                            //Send Email to notify about excel export
                            $user_details = $this->OoscUser->getUser($checkJob['OoscExportJob']['oej_user_id']);
                            $audit_log_message = $audit_log_message . ' <a href="' . $download_url . '">Download Excel</a>';
                            //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality 
                            //Check if unformatted excel required
                            if (Configure::read('FULL_EXPORT_TYPE') == '1') {
                                if ($lastIndex != '') {
                                    if ($lastIndex >= $totalCount) {
                                        $totalCSVFiles = ceil($totalCount / Configure::read('FULL_EXPORT_ITERATION_LIMIT'));
                                        $csvFileList = array();
                                        $csvFileList[] = Configure::read('EXPORT_EXCEL_PATH') . 'oosc_' . $type . '_0' . '.csv';
                                        for ($i = 1; $i <= $totalCSVFiles; $i++) {
                                            $csvFileList[] = Configure::read('EXPORT_EXCEL_PATH') . 'oosc_' . $type . '_' . $i . '.csv';
                                        }
                                        shell_exec('cat ' . implode(" ", $csvFileList) . ' > ' . Configure::read('EXPORT_EXCEL_PATH') . str_replace('.xlsx', '.csv', $fileName));
                                        //Unlink all CSV files
                                        for ($i = 0; $i <= $totalCSVFiles; $i++) {
                                            unlink(Configure::read('EXPORT_EXCEL_PATH') . 'oosc_' . $type . '_' . $i . '.csv');
                                        }
                                        //Command added into the file to execute through another shell script
                                        $command = 'ssconvert --export-type Gnumeric_Excel:xlsx ' . Configure::read('EXPORT_EXCEL_PATH') . str_replace('.xlsx', '.csv', $fileName) . ' ' . Configure::read('EXPORT_EXCEL_PATH') . 'oosc_' . $type . '_' . $checkJob['OoscExportJob']['oej_id'] . '.xlsx' . " 2>&1 >/dev/null" . "\n";
                                        fwrite($commandFileHandler, $command);
                                        fclose($commandFileHandler);

                                        //Unlink excel file
                                        unlink(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                                        //Update the new file name in DB
                                        $fileName = 'oosc_' . $type . '_' . $checkJob['OoscExportJob']['oej_id'] . '.xlsx';
                                        //Update the download URL
                                        $download_url = FULL_BASE_URL . Configure::read('ROOT_DIR') . 'files/export_excel/' . $fileName;
                                    }
                                }
                            }
                            //EOC #114792
                            //Send Full Export Notification and update job status
                            parent::sendFullExportNotification($user_details, $type, $lastIndex, $totalCount, $fileName, $audit_log_message, $download_url, $checkJob['OoscExportJob']['oej_id']);
                        }
                    }
                }
                //BOC neeraj.kumar@velsof.com - 17-Sep-2019 for Full export changes
                //Reset the bit
                $bitFileHandler = fopen($bitFile, "w+");
                fwrite($bitFileHandler, '0');
                //Ends
                //Close Log File
                fclose($bitFileHandler);
                //EOC
            }
        }
        die;
    }
    
    //Function to set survey year
    public function surveyYear() {
        
        // Access permission
        $access_permission = false;
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "SurveyYear"))),
            array("title" => "Survey Year", "url" => Router::url(array("controller" => "systems", "action" => "surveyYear"))),
        );
        
        // Set pagetitle in variable
        $this->set('pagetitle', "Survey Year");
        
        // Check permission to change survey year
        if (parent::checkPermission('change_survey_year')) {
            $access_permission = true;
        }

        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            
            // To check request data
            if (isset($this->request->data) && !empty($this->request->data)) {
                
                // Save data in variable from request
                $selected_survey_year = isset($this->request->data['SurveyYear']['survey_year_id']) ? trim($this->request->data['SurveyYear']['survey_year_id']) : Configure::read('SURVEY_YEAR');
                
                if ($this->OoscConfigureData->updateAll(
                    array('ocd_configure_value' => $selected_survey_year), array('ocd_configure_key' => 'survey_year')
                )) {
                    //Audit Log Entry
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Survey Year Updated.', json_encode($selected_survey_year), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1137", false), "success");
                    // Redirect to Survey year page
                    $this->redirect("SurveyYear");
                } else {
                    //Audit Log Entry
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Survey Year Couldn\'t be Updated.', json_encode($selected_survey_year), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1138", false), "danger");
                }
            }

            // Set the already saved survey year for view
            $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
            $this->set('survey_year_detail', $survey_year_detail);
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    //Function to set API Version
    public function apiVersionUpgrade() {
        
        // Access permission
        $access_permission = false;
        
        $api_version_error = '';
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "apiVersionUpgrade"))),
            array("title" => "API Version Upgrade", "url" => Router::url(array("controller" => "systems", "action" => "apiVersionUpgrade"))),
        );
        
        // Set pagetitle in variable
        $this->set('pagetitle', "API Version Upgrade");
        
        // Check permission to change api version
        if (parent::checkPermission('api_version_upgrade')) {
            $access_permission = true;
        }

        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            
            // To check request data
            if (isset($this->request->data) && !empty($this->request->data)) {
                
                // Save data in variable from request
                $api_version = isset($this->request->data['APIVersionUpgrade']['api_version']) && !empty($this->request->data['APIVersionUpgrade']['api_version']) ? trim($this->request->data['APIVersionUpgrade']['api_version']) : Configure::read('MOBILE_API_VERSION');
                
                $validated = true;
                if (empty($api_version)) {
                    $api_version_error = $this->Message->getMessage("1149", false);
                    $validated = false;
                }
                
                if ($validated) {
                    if ($this->OoscConfigureData->updateAll(
                        array('ocd_configure_value' => htmlentities($api_version)), array('ocd_configure_key' => 'mobile_api_version')
                    )) {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'API Veriosn Upgraded.', json_encode($api_version), NULL, NULL);
                        $this->_flash($this->Message->getMessage("1150", false), "success");
                        // Redirect to Survey year page
                        $this->redirect("apiVersionUpgrade");
                    } else {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'API Version Couldn\'t be Upgraded.', json_encode($api_version), NULL, NULL);
                        $this->_flash($this->Message->getMessage("1151", false), "danger");
                    }
                }
            }
            
            // Set the already saved api version for view
            $api_version_upgrade_details = $this->OoscConfigureData->getValueByKey('mobile_api_version');
            $this->set('api_version_upgrade_details', $api_version_upgrade_details);
            
            //Set api version error in variable
            $this->set('api_version_error', $api_version_error);
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    //Function to set Flash Message with start and end date
    public function flashMessageOnMobileApp() {
        
        // Access permission
        $access_permission = false;
        
        $flat_message_error = '';
        
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "flashMessageOnMobileApp"))),
            array("title" => "Flash Message on Mobile App", "url" => Router::url(array("controller" => "systems", "action" => "flashMessageOnMobileApp"))),
        );
        
        // Set pagetitle in variable
        $this->set('pagetitle', "Flash Message on Mobile App");
        
        // Check permission to flat message on mobile app
        if (parent::checkPermission('message_to_flash_on_app')) {
            $access_permission = true;
        }
        
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        if ($access_permission) {
            
            $app_flash_message = '';
            $app_flash_message_start_date = '';
            $app_flash_message_end_date = '';
            
            // To check request data
            if (isset($this->request->data) && !empty($this->request->data)) {
                
                //Save data in variable from request
                $app_flash_message = isset($this->request->data['FlashMessageOnMobileApp']['app_flash_message']) && !empty($this->request->data['FlashMessageOnMobileApp']['app_flash_message']) ? trim($this->request->data['FlashMessageOnMobileApp']['app_flash_message']) : '';
                $app_flash_message_start_date = isset($this->request->data['FlashMessageOnMobileApp']['app_flash_message_start_date']) && !empty($this->request->data['FlashMessageOnMobileApp']['app_flash_message_start_date']) ? trim($this->request->data['FlashMessageOnMobileApp']['app_flash_message_start_date']) : '';
                $app_flash_message_end_date = isset($this->request->data['FlashMessageOnMobileApp']['app_flash_message_end_date']) && !empty($this->request->data['FlashMessageOnMobileApp']['app_flash_message_end_date']) ? trim($this->request->data['FlashMessageOnMobileApp']['app_flash_message_end_date']) : '';
                
                $validated = true;
                if (empty($app_flash_message)) {
                    $flat_message_error = $this->Message->getMessage("1152", false);
                    $validated = false;
                }else if(strtotime($app_flash_message_start_date) > strtotime($app_flash_message_end_date)){
                    $flat_message_error = $this->Message->getMessage("1153", false);
                    $validated = false;
                }
                
                if ($validated) {
                    if ($this->OoscConfigureData->updateAll(
                        array('ocd_configure_value' => "'".htmlentities($app_flash_message)."'"), array('ocd_configure_key' => 'app_flash_message')
                    )) {
                        //Update start date and end date for flash message
                        $this->OoscConfigureData->updateAll(
                            array('ocd_configure_value' => "'".$app_flash_message_start_date."'"), array('ocd_configure_key' => 'app_flash_message_start_date')
                        );
                        
                        $this->OoscConfigureData->updateAll(
                            array('ocd_configure_value' => "'".$app_flash_message_end_date."'"), array('ocd_configure_key' => 'app_flash_message_end_date')
                        );
                        
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Mobile App Flash Message Updated.', json_encode($this->request->data['FlashMessageOnMobileApp']), NULL, NULL);
                        $this->_flash($this->Message->getMessage("1154", false), "success");
                        // Redirect to Flash Message page
                        $this->redirect("flashMessageOnMobileApp");
                    } else {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Mobile App Flash Message Couldn\'t be Updated.', json_encode($this->request->data['FlashMessageOnMobileApp']), NULL, NULL);
                        $this->_flash($this->Message->getMessage("1155", false), "danger");
                    }
                }
            }
            
            //Set the already saved details for flash message for view
            $get_flash_message = $this->OoscConfigureData->getValueByKey('app_flash_message');
            $flash_message_details = isset($app_flash_message) && $app_flash_message != '' ? $app_flash_message : $get_flash_message;
            $this->set('flash_message_details', $flash_message_details);
            
            $get_flash_message_start_date = $this->OoscConfigureData->getValueByKey('app_flash_message_start_date');
            $flash_message_start_date_details = isset($app_flash_message_start_date) && $app_flash_message_start_date != '' ? $app_flash_message_start_date : $get_flash_message_start_date;
            $this->set('flash_message_start_date_details', $flash_message_start_date_details);
            
            $get_flash_message_end_date = $this->OoscConfigureData->getValueByKey('app_flash_message_end_date');
            $flash_message_end_date_details = isset($app_flash_message_end_date) && $app_flash_message_end_date != '' ? $app_flash_message_end_date : $get_flash_message_end_date;
            $this->set('flash_message_end_date_details', $flash_message_end_date_details);
            
            //Set flat message error in variable
            $this->set('flat_message_error', $flat_message_error);
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    //Function to get all assemblies on basis of selected district according to new master mapping.
    public function getAssembliesByDistrictThroughDisecodes() {
        $html = '';
        $assemblies = array();
        if (isset($this->request->data['district']) && !empty($this->request->data['district'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $assemblies = $this->OoscDiseCode->getAssembliesByDistrictThroughDisecodesDropDown($this->request->data['district']);
            } else {
                $assemblies = $this->OoscDiseCode->getAssembliesByDistrictThroughDisecodesDropDown($this->request->data['district'], 1);
            }
            if (isset($assemblies) && !empty($assemblies)) {
                foreach ($assemblies as $assembly) {
                    $html .= '<option value="' . $assembly['OoscAssembly']['oa_id'] . '">' . $assembly['OoscAssembly']['oa_assembly_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('assembly' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    
    //Function to get all cdblocks on basis of selected district according to new master mapping.
    public function getCDBlocksByDistrictThroughDisecodes() {
        $html = '';
        $cdblocks = array();
        if (isset($this->request->data['district']) && !empty($this->request->data['district'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $cdblocks = $this->OoscDiseCode->getCDBlocksByDistrictThroughDisecodesDropDown($this->request->data['district']);
            } else {
                $cdblocks = $this->OoscDiseCode->getCDBlocksByDistrictThroughDisecodesDropDown($this->request->data['district'], 1);
            }
            if (isset($cdblocks) && !empty($cdblocks)) {
                foreach ($cdblocks as $cdblock) {
                    $html .= '<option value="' . $cdblock['OoscCDBlock']['ocb_id'] . '">' . $cdblock['OoscCDBlock']['ocb_cdblock_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('cdblock' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    
    //Function to get all clusters on basis of selected block according to new master mapping.
    public function getClustersByBlockThroughDisecodes() {
        $html = '';
        $clusters = array();
        if (isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                $clusters = $this->OoscDiseCode->getClustersByBlockThroughDisecodesDropDown($this->request->data['block']);
            } else {
                $clusters = $this->OoscDiseCode->getClustersByBlockThroughDisecodesDropDown($this->request->data['block'], 1);
            }
            if (isset($clusters) && !empty($clusters)) {
                foreach ($clusters as $cluster) {
                    $html .= '<option value="' . $cluster['OoscCluster']['oc_id'] . '">' . $cluster['OoscCluster']['oc_cluster_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('cluster' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }
    
    //Function to get all panchayats on basis of selected block according to new master mapping.
    public function getPanchayatsByBlockThroughDisecodes() {
        $html = '';
        if (isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            if (isset($this->request->data['check_status']) && empty($this->request->data['check_status'])) {
                //need to do changes
                $panchayats = $this->OoscDiseCode->getPanchayatsByBlockThroughDisecodesDropDown($this->request->data['block']);
            } else {
                //need to do changes
                $panchayats = $this->OoscDiseCode->getPanchayatsByBlockThroughDisecodesDropDown($this->request->data['block'], 1);
            }
            if (isset($panchayats) && !empty($panchayats)) {
                foreach ($panchayats as $panchayat) {
                    $html .= '<option value="' . $panchayat['OoscPanchayat']['op_id'] . '">' . $panchayat['OoscPanchayat']['op_panchayat_name'] . '</option>';
                }
            }
        }
        if ($html != '') {
            $output = array('panchayat' => $html);
            echo json_encode($output);
        } else {
            echo 'failure';
        }
        die;
    }

}

?>
