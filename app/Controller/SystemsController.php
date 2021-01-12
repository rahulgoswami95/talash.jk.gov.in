<?php

class SystemsController extends AppController {

    // Models uses

    public $uses = array('OoscDistrict', 'OoscDistrictDetail', 'OoscAuditLog', 'OoscExportJob', 'OoscBlock', 'OoscBlockDetail', 'OoscLanguage', 'OoscCluster', 'OoscClusterDetail', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscVillage', 'OoscVillageDetail', 'OoscHabitation', 'OoscHabitationDetail', 'OoscDiseCode', 'OoscExportJob', 'OoscDropdownContent', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscNotification', 'OoscNotificationAlert', 'OoscChildrenMonitoringFormTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscAssembly', 'OoscAssemblyDetail', 'OoscDiseCodeToVillage', 'OoscConfigureData');

    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('export');
    }

    // Function for district listing
    public function districtList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "districtList"))),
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
                    'od_id' => $district_number,
                    'od_district_name' => ucwords($district_name),
                    'od_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscDistrict->find('count', array('conditions' => array('OR' => array('od_id' => $district_number, 'od_district_name' => $district_name), 'od_id !=' => (int) $this->params->pass[1])));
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
                        $this->OoscDistrict->id = (int) $this->params->pass[1];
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
                                    'odd_district_id' => $district_number,
                                    'odd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'odd_district_name' => ucwords($district_name)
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

    // Function to show blocks list
    public function blockList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addBlock')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
            array("title" => "Blocks", "url" => Router::url(array("controller" => "systems", "action" => "blockList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Blocks");
        //Access permission variable
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'systems') && isset($this->params['action']) && ($this->params['action'] == 'blockList')) {
            // Check permission to view state
            if (parent::checkPermission('list_block')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            // set controller and params
            $this->set('controller', 'systems');
            $this->set('params', 'blocks');

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            //Search Listing
            $search = false;
            $block_search_details = array();
            $block_search_details['OoscBlock'] = array(
                'search_term' => '',
                'district' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $block_search_details['OoscBlock'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['ob_block_name LIKE'] = '%' . trim($post_data['search_term']) . '%';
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
                    if ($this->Session->check('block_list_search_details')) {
                        $this->Session->delete('block_list_search_details');
                    }
                    if ($this->Session->check('block_list_search_details_conditions')) {
                        $this->Session->delete('block_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('block_list_search_details')) {
                        $this->Session->delete('block_list_search_details');
                    }
                    if ($this->Session->check('block_list_search_details_conditions')) {
                        $this->Session->delete('block_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('block_list_search_details', $block_search_details);
                $this->Session->write('block_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('block_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('block_list_search_details_conditions');
            }

            // Paginate in descending order
            $this->paginate['order'] = array('ob_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscBlock');

            if ($this->Session->check('block_list_search_details')) {
                $this->set('block_search_details', $this->Session->read('block_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('block_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('block_search_details', $block_search_details);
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

    // Add Block
    public function addBlock() {
        // Access permission variable
        $access_permission = false;
        // List all states button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Blocks', 'url' => Router::url(array("controller" => 'systems', 'action' => 'blockList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        // Block Name exists error variable
        $block_name_error = '';

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'block', $this->params->pass[1]);
            $this->set('district_details', $district_details);

            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
                array("title" => "Blocks", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
                array("title" => "Edit Block", "url" => Router::url(array("controller" => "systems", "action" => "addBlock", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Block");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit state.
            if (parent::checkPermission('edit_block')) {
                $access_permission = true;
            }
            // Get Block details from DB table for particular block id
            $block_details = $this->OoscBlock->getBlock($this->params->pass[1]);

            //Set Block name of all languages in variables to show up in the edit form
            $blockLanguageDetails = $this->OoscBlockDetail->getBlockDetails($this->params->pass[1]);
            if (isset($blockLanguageDetails)) {
                foreach ($blockLanguageDetails as $blockLanguageDetail) {
                    //Set array index for value persistent in the form
                    $block_details['OoscBlock']['ob_block_name_' . $blockLanguageDetail['OoscBlockDetail']['obd_language_id']] = $blockLanguageDetail['OoscBlockDetail']['obd_block_name'];
                }
            }
        } else {
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
                array("title" => "Blocks", "url" => Router::url(array("controller" => "systems", "action" => "blockList"))),
                array("title" => "Add Block", "url" => Router::url(array("controller" => "systems", "action" => "addBlock"))),
            );
            // Set breadcumbs
            $this->set('pagetitle', "Add Block");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Block
            if (parent::checkPermission('add_block')) {
                $access_permission = true;
            }
            // Block details 
            $block_details = array();
            $block_details['OoscBlock'] = array(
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
                $block_number = $this->request->data['OoscBlock']['block_number'];
                $block_name = $this->request->data['OoscBlock']['block_name_' . $languages[0]['OoscLanguage']['ol_id']];
                $district_id = $this->request->data['OoscBlock']['district_id'];
                // Block details
                $block_details = array();
                $block_details['OoscBlock'] = array(
                    'ob_id' => $block_number,
                    'ob_block_name' => ucwords($block_name),
                    'ob_district_id' => $district_id,
                    'ob_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Block name for other Block id
                    $record_count = $this->OoscBlock->find('count', array('conditions' => array('ob_block_name' => $block_name, 'ob_district_id' => $district_id, 'ob_id !=' => $block_number)));
                }else{
                    $record_count = $this->OoscBlock->find('count', array('conditions' => array('ob_id' => $block_number)));
                }
                
                if ($record_count > 0) {
                    // Get block name exist error from DB table
                    $block_name_error = $this->Message->getMessage("1038", false);
                    $validated = false;
                }

                if ($validated) {
                    if ($edit) {
                        // To update block
                        $this->OoscBlock->id = $this->params->pass[1];
                        unset($block_details['OoscBlock']['ob_date_added']);
                    } else {
                        // To add block
                        $this->OoscBlock->create();
                    }
                    if ($this->OoscBlock->save($block_details)) {
                        //Insert and Update details in Language Table
                        if (isset($languages)) {
                            foreach ($languages as $language) {
                                $block_name = $this->request->data['OoscBlock']['block_name_' . $language['OoscLanguage']['ol_id']];
                                $languageDataExist = $this->OoscBlockDetail->checkRecordExists($block_number, $language['OoscLanguage']['ol_id']);
                                $block_lang_details = array();
                                $block_lang_details['OoscBlockDetail'] = array(
                                    'obd_block_id' => $block_number,
                                    'obd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'obd_block_name' => ucwords($block_name)
                                );

                                //Set array index for value persistent in the form
                                $block_details['OoscBlock']['ob_block_name_' . $language['OoscLanguage']['ol_id']] = $block_name;

                                if ($languageDataExist) {
                                    //Update Details in language table
                                    $this->OoscBlockDetail->id = (int) $languageDataExist;
                                } else {
                                    //Insert Details in language table
                                    $this->OoscBlockDetail->create();
                                }
                                $this->OoscBlockDetail->save($block_lang_details);
                            }
                        }
                        //Ends

                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New Block added.', json_encode($block_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1039", false), "success");
                            // Redirect to block list page
                            $this->redirect("blockList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Block updated.', json_encode($block_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1040", false), "success");
                            // Redirect to state list page
                            $this->redirect("blockList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Block Couldn\'t be added.', json_encode($block_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1041", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Block Couldn\'t be updated.', json_encode($block_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1042", false), "danger");
                        }
                    }
                } else {
                    if (isset($languages)) {
                        foreach ($languages as $language) {
                            $block_name = $this->request->data['OoscBlock']['block_name_' . $language['OoscLanguage']['ol_id']];
                            //Set array index for value persistent in the form
                            $block_details['OoscBlock']['ob_block_name_' . $language['OoscLanguage']['ol_id']] = $block_name;
                        }
                    }
                }
            }
            // Set block details in variable
            $this->set('block_details', $block_details);
            // Set block name error in variable
            $this->set('block_name_error', $block_name_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
    // Function to show assemblies list
    public function assemblyList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "assemblyList"))),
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

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            //Search Listing
            $search = false;
            $assembly_search_details = array();
            $assembly_search_details['OoscAssembly'] = array(
                'search_term' => '',
                'district' => '',
                'status' => ''
            );
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $assembly_search_details['OoscAssembly'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['oa_assembly_name LIKE'] = '%' . trim($post_data['search_term']) . '%';
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['oa_district_id'] = $post_data['district'];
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
    
    // Add Assembly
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
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'assembly', $this->params->pass[1]);
            $this->set('district_details', $district_details);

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
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);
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
                'oa_district_id' => '',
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
                $district_id = $this->request->data['OoscAssembly']['district_id'];
                // Block details
                $assembly_details = array();
                $assembly_details['OoscAssembly'] = array(
                    'oa_id' => $assembly_number,
                    'oa_assembly_name' => ucwords($assembly_name),
                    'oa_district_id' => $district_id,
                    'oa_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Block name for other Block id
                    $record_count = $this->OoscAssembly->find('count', array('conditions' => array('oa_assembly_name' => $assembly_name, 'oa_district_id' => $district_id, 'oa_id !=' => $assembly_number)));
                }else{
                    $record_count = $this->OoscAssembly->find('count', array('conditions' => array('oa_id' => $assembly_number)));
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
                                    'oad_assembly_id' => $assembly_number,
                                    'oad_language_id' => $language['OoscLanguage']['ol_id'],
                                    'oad_assembly_name' => ucwords($assembly_name)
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
                            $this->_flash($this->Message->getMessage("1039", false), "success");
                            // Redirect to assembly list page
                            $this->redirect("assemblyList");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly updated.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1040", false), "success");
                            // Redirect to assembly list page
                            $this->redirect("assemblyList");
                        }
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly Couldn\'t be added.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1041", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Assembly Couldn\'t be updated.', json_encode($assembly_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1042", false), "danger");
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

    // Function to show Clusters list
    public function clusterList() {
        // Export to excel and add new buttons
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "systems", "action" => "clusterList"))),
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

            $show_district_filter = true;
            $search = false;
            $cluster_search_details = array();
            $cluster_search_details['OoscCluster'] = array(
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
                    $cluster_search_details['OoscCluster'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'oc_cluster_name LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['oc_district_id'] = $post_data['district'];
                    }

                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['oc_block_id'] = $post_data['block'];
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

            // Conditions for District ID
            if (isset($district_id) && !empty($district_id)) {
                $conditions['oc_district_id'] = $district_id;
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
                $block_details = $this->OoscBlock->getAll($this->Session->read('cluster_list_search_details')['OoscCluster']['district']);
                $this->set('block_details', $block_details);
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

            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'cluster', $this->params->pass[1]);
            $this->set('district_details', $district_details);

            // Get Cluster details from DB table for particular Cluster ID
            $cluster_details = $this->OoscCluster->getCluster($this->params->pass[1]);
            // Get All Blocks From DB Table
            $block_details = $this->OoscBlock->getAll($cluster_details['OoscCluster']['oc_district_id'], 1, 'cluster', $this->params->pass[1]);
            $this->set('block_details', $block_details);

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

            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);

            // Cluster details 
            $cluster_details = array();
            $cluster_details['OoscCluster'] = array(
                'oc_block_id' => '',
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
                // Get District ID for Selected Block : Get Block Details Here
                $block = $this->OoscBlock->getBlock($OoscCluster['block']);
                $district_id = $block['OoscBlock']['ob_district_id'];

                $cluster_details = array();
                $cluster_details['OoscCluster'] = array(
                    'oc_district_id' => $district_id,
                    'oc_block_id' => $OoscCluster['block'],
                    'oc_id' => $OoscCluster['cluster_number'],
                    'oc_cluster_name' => ucwords($OoscCluster['cluster_name_' . $languages[0]['OoscLanguage']['ol_id']]),
                    'oc_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of Block name for other Block id
                    $record_count = $this->OoscCluster->find('count', array('conditions' => array('oc_cluster_name' => $OoscCluster['cluster_name_' . $languages[0]['OoscLanguage']['ol_id']], 'oc_block_id' => $OoscCluster['block'], 'oc_id !=' => $OoscCluster['cluster_number'])));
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
                                    'ocd_cluster_id' => $OoscCluster['cluster_number'],
                                    'ocd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ocd_cluster_name' => ucwords($cluster_name)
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
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addPanchayat')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
            array("title" => "Panchayats", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Panchayats");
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

            $show_district_filter = true;
            $search = false;
            $panchayat_search_details = array();
            $panchayat_search_details['OoscPanchayat'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                'cluster' => '',
                'status' => ''
            );

            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);

            $this->set('show_district_filter', $show_district_filter);

            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $panchayat_search_details['OoscPanchayat'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : 0,
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'op_panchayat_name LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for District
                    if (isset($post_data['district']) && $post_data['district']) {
                        $search = true;
                        $conditions['op_district_id'] = $post_data['district'];
                    }

                    //Conditions for Block
                    if (isset($post_data['block']) && $post_data['block']) {
                        $search = true;
                        $conditions['op_block_id'] = $post_data['block'];
                    }
                    
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['op_cluster_id'] = $post_data['cluster'];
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
                
                $block_details = $this->OoscBlock->getAll($this->Session->read('panchayat_list_search_details')['OoscPanchayat']['district']);
                $this->set('block_details', $block_details);
                
                $cluster_details = $this->OoscCluster->getAll($this->Session->read('panchayat_list_search_details')['OoscPanchayat']['block']);
                $this->set('cluster_details', $cluster_details);
                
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
            array('type' => 'list', 'title' => 'List All Panchayats', 'url' => Router::url(array("controller" => 'systems', 'action' => 'panchayatList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);

        // To check edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Panchayats", "url" => Router::url(array("controller" => "systems", "action" => "panchayatList"))),
                array("title" => "Edit Panchayat", "url" => Router::url(array("controller" => "systems", "action" => "addPanchayat", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Panchayat");
            // Edit variable set true to implement updating functionality
            $edit = true;
            // Check permission to edit panchayat.
            if (parent::checkPermission('edit_panchayat')) {
                $access_permission = true;
            }

            //Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1, 'panchayat', $this->params->pass[1]);
            $this->set('district_details', $district_details);

            //Get Panchayat details from DB table for particular Panchayat ID
            $panchayat_details = $this->OoscPanchayat->getPanchayat($this->params->pass[1]);
            
            //Get All Blocks From DB Table
            $block_details = $this->OoscBlock->getAll($panchayat_details['OoscPanchayat']['op_district_id'], 1, 'panchayat', $this->params->pass[1]);
            $this->set('block_details', $block_details);
            
            //Get All Clusters From DB Table
            $cluster_details = $this->OoscCluster->getAll($panchayat_details['OoscPanchayat']['op_block_id'], 1, 'panchayat', $this->params->pass[1]);
            $this->set('cluster_details', $cluster_details);
            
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
                array("title" => "Add Panchayat", "url" => Router::url(array("controller" => "systems", "action" => "addPanchayat"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Panchayat");
            // Edit variable set false to implement adding functionality
            $edit = false;
            // Check permission to add Panchayat
            if (parent::checkPermission('add_panchayat')) {
                $access_permission = true;
            }

            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);

            // Panchayat details 
            $panchayat_details = array();
            $panchayat_details['OoscPanchayat'] = array(
                'op_block_id' => '',
                'op_cluster_id' => '',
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
                // Get District ID for Selected Block : Get Block Details Here
                $cluster = $this->OoscCluster->getCluster($OoscPanchayat['cluster']);
                $block = $this->OoscBlock->getBlock($OoscPanchayat['block']);
                $district_id = $block['OoscBlock']['ob_district_id'];

                $panchayat_details = array();
                $panchayat_details['OoscPanchayat'] = array(
                    'op_district_id' => $district_id,
                    'op_block_id' => $OoscPanchayat['block'],
                    'op_cluster_id' => $OoscPanchayat['cluster'],
                    'op_id' => $OoscPanchayat['panchayat_number'],
                    'op_panchayat_name' => ucwords($OoscPanchayat['panchayat_name_' . $languages[0]['OoscLanguage']['ol_id']]),
                    'op_date_added' => date("Y-m-d H:i:s")
                );

                // Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($district_id, 1, 'panchayat');
                $this->set('block_details', $block_details);
                
                $cluster_details = $this->OoscCluster->getAll($OoscPanchayat['block'], 1, 'panchayat');
                $this->set('cluster_details', $cluster_details);

                $validated = true;
                // Check unique validation
                if ($edit) {
                    // Record count to check updating of district name
                    $record_count = $this->OoscPanchayat->find('count', array('conditions' => array('op_panchayat_name' => $OoscPanchayat['panchayat_name_' . $languages[0]['OoscLanguage']['ol_id']], 'op_block_id' => $OoscPanchayat['block'], 'op_id !=' => $OoscPanchayat['panchayat_number'])));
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
                                    'opd_panchayat_id' => $OoscPanchayat['panchayat_number'],
                                    'opd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'opd_panchayat_name' => ucwords($panchayat_name)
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
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addVillage')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "villageList"))),
            array("title" => "Villages", "url" => Router::url(array("controller" => "systems", "action" => "villageList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Villages");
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
                'cluster' => '',
                'panchayat' => '',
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
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ov_village_name LIKE' => '%' . trim($post_data['search_term']) . '%'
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
                    
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['ov_cluster_id'] = $post_data['cluster'];
                    }
                    
                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && $post_data['panchayat']) {
                        $search = true;
                        $conditions['ov_panchayat_id'] = $post_data['panchayat'];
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
                
                $cluster_details = $this->OoscCluster->getAll($this->Session->read('village_list_search_details')['OoscVillage']['block']);
                $this->set('cluster_details', $cluster_details);
                
                if(isset($this->Session->read('village_list_search_details')['OoscVillage']['cluster']) && $this->Session->read('village_list_search_details')['OoscVillage']['cluster'] != 0){
                    $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($this->Session->read('village_list_search_details')['OoscVillage']['cluster']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                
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
            array('type' => 'list', 'title' => 'List All Villages', 'url' => Router::url(array("controller" => 'systems', 'action' => 'villageList')))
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
            $this->set('pagetitle', "Edit Village");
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

            //Get All Clusters From DB Table
            $cluster_details = $this->OoscCluster->getAll($village_details['OoscVillage']['ov_block_id'], 1, 'village', $this->params->pass[1]);
            $this->set('cluster_details', $cluster_details);
            
            //Get All Panchayats From DB Table
            $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($village_details['OoscVillage']['ov_cluster_id']);
            $this->set('panchayat_details', $panchayat_details);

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
            $this->set('pagetitle', "Add Village");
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
                'ov_cluster_id' => '',
                'ov_panchayat_id' => '',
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
                    'ov_district_id' => $district_id,
                    'ov_block_id' => $OoscVillage['block'],
                    'ov_cluster_id' => $OoscVillage['cluster'],
                    'ov_panchayat_id' => $OoscVillage['panchayat'],
                    'ov_id' => $OoscVillage['village_number'],
                    'ov_village_name' => ucwords($OoscVillage['village_name_' . $languages[0]['OoscLanguage']['ol_id']]),
                    'ov_date_added' => date("Y-m-d H:i:s")
                );
                
                //Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($district_id, 1, 'village');
                $this->set('block_details', $block_details);
                
                //Get All Clusters From DB Table
                $cluster_details = $this->OoscCluster->getAll($OoscVillage['block'], 1, 'village');
                $this->set('cluster_details', $cluster_details);
                
                // Get All Panchayats From DB Table
                $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($OoscVillage['cluster']);
                $this->set('panchayat_details', $panchayat_details);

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
                                    'ovd_village_id' => $OoscVillage['village_number'],
                                    'ovd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ovd_village_name' => ucwords($village_name)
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
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'systems', 'action' => 'addHabitation')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "System", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
            array("title" => "Tolas", "url" => Router::url(array("controller" => "systems", "action" => "habitationList")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Tolas");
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
                            'oh_habitation_name LIKE' => '%' . trim($post_data['search_term']) . '%'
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
                    
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && $post_data['cluster']) {
                        $search = true;
                        $conditions['oh_cluster_id'] = $post_data['cluster'];
                    }
                    
                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && $post_data['panchayat']) {
                        $search = true;
                        $conditions['oh_panchayat_id'] = $post_data['panchayat'];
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
                
                $cluster_details = $this->OoscCluster->getAll($this->Session->read('habitation_list_search_details')['OoscHabitation']['block']);
                $this->set('cluster_details', $cluster_details);
                
                if(isset($this->Session->read('habitation_list_search_details')['OoscHabitation']['cluster']) && $this->Session->read('habitation_list_search_details')['OoscHabitation']['cluster'] != 0){
                    $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($this->Session->read('habitation_list_search_details')['OoscHabitation']['cluster']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                
                if(isset($this->Session->read('habitation_list_search_details')['OoscHabitation']['village']) && $this->Session->read('habitation_list_search_details')['OoscHabitation']['village'] != 0){
                    $village_details = $this->OoscVillage->getVillageByPanchayat($this->Session->read('habitation_list_search_details')['OoscHabitation']['village']);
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
                array("title" => "Tolas", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Edit Tola", "url" => Router::url(array("controller" => "systems", "action" => "addHabitation", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Tola");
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

            //Get All Clusters From DB Table
            $cluster_details = $this->OoscCluster->getAll($habitation_details['OoscHabitation']['oh_block_id'], 1, 'habitation', $this->params->pass[1]);
            $this->set('cluster_details', $cluster_details);
            
            //Get All Panchayats From DB Table
            $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($habitation_details['OoscHabitation']['oh_cluster_id']);
            $this->set('panchayat_details', $panchayat_details);
            
            $village_details = $this->OoscVillage->getVillageByPanchayat($habitation_details['OoscHabitation']['oh_panchayat_id']);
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
                array("title" => "Tolas", "url" => Router::url(array("controller" => "systems", "action" => "habitationList"))),
                array("title" => "Add Tola", "url" => Router::url(array("controller" => "systems", "action" => "addHabitation"))),
            );

            // Set breadcumbs
            $this->set('pagetitle', "Add Tola");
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
                'oh_cluster_id' => '',
                'oh_panchayat_id' => '',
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
                    'oh_district_id' => $district_id,
                    'oh_block_id' => $OoscHabitation['block'],
                    'oh_cluster_id' => $OoscHabitation['cluster'],
                    'oh_panchayat_id' => $OoscHabitation['panchayat'],
                    'oh_village_id' => $OoscHabitation['village'],
                    'oh_id' => $OoscHabitation['habitation_number'],
                    'oh_habitation_name' => ucwords($OoscHabitation['habitation_name_' . $languages[0]['OoscLanguage']['ol_id']]),
                    'oh_date_added' => date("Y-m-d H:i:s")
                );

                // Get All Blocks From DB Table
                $block_details = $this->OoscBlock->getAll($district_id, 1, 'habitation');
                $this->set('block_details', $block_details);
                
                //Get All Clusters From DB Table
                $cluster_details = $this->OoscCluster->getAll($OoscHabitation['block'], 1, 'habitation');
                $this->set('cluster_details', $cluster_details);
                
                // Get All Panchayats From DB Table
                $panchayat_details = $this->OoscPanchayat->getPanchayatsByCluster($OoscHabitation['cluster']);
                $this->set('panchayat_details', $panchayat_details);
                
                // Get All Villages From DB Table
                $village_details = $this->OoscVillage->getVillageByPanchayat($OoscHabitation['village']);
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
                                    'ohd_habitation_id' => $OoscHabitation['habitation_number'],
                                    'ohd_language_id' => $language['OoscLanguage']['ol_id'],
                                    'ohd_habitation_name' => ucwords($habitation_name)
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
            
            // Paginate in descending order
            $this->paginate['order'] = array('odc_date_updated' => 'desc');
            //Added condition and group by to fetch the group of unique villages mapped to school. By Akash
            $this->paginate['conditions'][] = array('ovd_language_id = 1',  'opd_language_id = 1',  'ocd_language_id = 1',  'obd_language_id = 1',  'oad_language_id  = 1',  'odd_language_id  = 1');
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

    // Add Dise Code
    public function addDiseCode() {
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
                'odc_block_id' => '',
                'odc_cluster_id' => '',
                'odc_panchayat_id' => '',
                'odc_village_id' => '',
                'odc_school_name' => '',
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
                    'odc_district_id' => $OoscDiseCode['district_id'],
                    'odc_assembly_id' => $OoscDiseCode['assembly'],
                    'odc_block_id' => $OoscDiseCode['block'],
                    'odc_cluster_id' => $OoscDiseCode['cluster'],
                    'odc_panchayat_id' => $OoscDiseCode['panchayat'],
                    'odc_village_id' => trim(implode(',', $OoscDiseCode['village']), ','),
                    'odc_dise_code' => $OoscDiseCode['dise_code'],
                    'odc_school_name' => ucwords($OoscDiseCode['school_name']),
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
                        
                        //First deleting the entry of dise code in the table and then making entry for all selected village.
                        $this->OoscDiseCodeToVillage->deleteAll(array('OoscDiseCodeToVillage.odctv_dise_code_id' => $dice_code_id));
                        
                        //To make entry in the oosc_dise_code_to_villages table.
                        $diceCodeToVillageArray = array();
                        foreach($OoscDiseCode['village'] as $key => $village_id) {
                            if($village_id != '' && $village_id > 0) {
                                $diceCodeToVillageArray[$key]['OoscDiseCodeToVillage'] = array(
                                    'odctv_dise_code_id' => $dice_code_id,
                                    'odctv_village_id' => $village_id,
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
            if (isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id'])) {
                $assembly_details = $this->OoscAssembly->getAll($disecode_details['OoscDiseCode']['odc_district_id']);
                $this->set('assembly_details', $assembly_details);
            }
            
            //Block
            if (isset($disecode_details['OoscDiseCode']['odc_assembly_id']) && !empty($disecode_details['OoscDiseCode']['odc_assembly_id'])) {
                $block_details = $this->OoscBlock->getBlockByAssemblyDropDown($disecode_details['OoscDiseCode']['odc_assembly_id']);
                $this->set('block_details', $block_details);
            }
            
            //Cluster
            if (isset($disecode_details['OoscDiseCode']['odc_block_id']) && !empty($disecode_details['OoscDiseCode']['odc_block_id'])) {
                //Clusters
                $cluster_details = $this->OoscCluster->getClusterByBlockDropDown($disecode_details['OoscDiseCode']['odc_block_id']);
                $this->set('cluster_details', $cluster_details);
            }
            //Panchayat
            if (isset($disecode_details['OoscDiseCode']['odc_cluster_id']) && !empty($disecode_details['OoscDiseCode']['odc_cluster_id'])) {
                //Panchayat
                $panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($disecode_details['OoscDiseCode']['odc_cluster_id']);
                $this->set('panchayat_details', $panchayat_details);
            }
            //Village
            if (isset($disecode_details['OoscDiseCode']['odc_panchayat_id']) && !empty($disecode_details['OoscDiseCode']['odc_panchayat_id'])) {
                $extra_condition = array();
                if (isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                    $extra_condition = array('ov_id' => $user_mapped_village_array);
                }
                
                //Village
                $village_details = $this->OoscVillage->getVillageByPanchayatDropDown($disecode_details['OoscDiseCode']['odc_panchayat_id'], '', $extra_condition);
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
    public function getAssembly() {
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
    }
    /* End:
     * Function Name: getAssembly
     * PM ID: 119823
     */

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
    }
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
    public function generatePanchayatId() {
        $panchayatID = ''; //defined panchayat ID variable
        if (isset($this->request->data['district']) && !empty($this->request->data['district']) && isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            $lastPanchayat = $this->OoscPanchayat->getLastPanchayatIdByDistrict($this->request->data['district']);
            if (isset($lastPanchayat) && !empty($lastPanchayat)) {
                $lastPanchayatID = (int) substr($lastPanchayat['OoscPanchayat']['op_id'], -3);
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
    }

    /**
     * Function to generate Village ID on the basis of District and Block ID
     */
    public function generateVillageId() {
        $villageID = ''; //defined village ID variable
        if (isset($this->request->data['district']) && !empty($this->request->data['district']) && isset($this->request->data['block']) && !empty($this->request->data['block'])) {
            $lastVillage = $this->OoscVillage->getLastVillageIdByDistrict($this->request->data['district']);
            if (isset($lastVillage) && !empty($lastVillage)) {
                $lastVillageID = (int) substr($lastVillage['OoscVillage']['ov_id'], -4);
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
                $lastHabitationID = (int) substr($lastHabitation['OoscHabitation']['oh_id'], -5);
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
                                array('od_status' => (int) $this->params->pass[2]), array('od_id' => (int) $this->params->pass[1])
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
            // To change status of Block
            else if ($this->params->pass[0] == 'block') {
                // update status
                if ($this->OoscBlock->updateAll(
                                array('ob_status' => (int) $this->params->pass[2]), array('ob_id' => (int) $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Block (Block ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'Block (Block ID - ' . $this->params->pass[2] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1040", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Block Status Couldn\'t be updated.', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1042", false), "danger");
                }
                // Redirect to block list
                $this->redirect(array('action' => 'blockList'));
            }
            // To change status of Cluster
            else if ($this->params->pass[0] == 'cluster') {
                // update status
                if ($this->OoscCluster->updateAll(
                                array('oc_status' => (int) $this->params->pass[2]), array('oc_id' => (int) $this->params->pass[1])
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
                                array('op_status' => (int) $this->params->pass[2]), array('op_id' => (int) $this->params->pass[1])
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
                                array('ov_status' => (int) $this->params->pass[2]), array('ov_id' => (int) $this->params->pass[1])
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
                                array('oh_status' => (int) $this->params->pass[2]), array('oh_id' => (int) $this->params->pass[1])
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
                                array('odc_status' => (int) $this->params->pass[2]), array('odc_id' => (int) $this->params->pass[1])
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
                        array('label' => __('Status')),
                        array('label' => __('Added On')),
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
                                isset($district['OoscDistrict']['od_status']) && !empty($district['OoscDistrict']['od_status']) ? 'Enabled' : 'Disabled',
                                (isset($district['OoscDistrict']['od_date_added']) && !empty($district['OoscDistrict']['od_date_added']) && $district['OoscDistrict']['od_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($district['OoscDistrict']['od_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Districts List exported into excel.';
                    }
                } else if ($type == 'blocks') {
                    // Get Blocks details from DB table for limit 1000.
                    $blocks = $this->OoscBlock->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Block Name')),
                        array('label' => __('District Name')),
                        array('label' => __('Status')),
                        array('label' => __('Added On'))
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
                                isset($block['OoscDistrict']['od_district_name']) && !empty($block['OoscDistrict']['od_district_name']) ? $block['OoscDistrict']['od_district_name'] : 'NA',
                                isset($block['OoscBlock']['ob_status']) && !empty($block['OoscBlock']['ob_status']) ? 'Enabled' : 'Disabled',
                                (isset($block['OoscBlock']['ob_date_added']) && !empty($block['OoscBlock']['ob_date_added']) && $block['OoscBlock']['ob_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($block['OoscBlock']['ob_date_added'])) . '##DateFormat' : 'NA',
                            ));
                            $record_counter++;
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Block List exported into excel.';
                    }
                } else if ($type == 'clusters') {
                    // Get Clusters details from DB table for limit 1000.
                    $results = $this->OoscCluster->getAllforQuickExport($filter_options, $limit);
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Cluster Name')),
                        array('label' => __('Block')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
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
                                isset($result['OoscCluster']['oc_cluster_name']) && !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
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
                        array('label' => __('Panchayat Name')),
                        array('label' => __('Block')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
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
                                isset($result['OoscPanchayat']['op_panchayat_name']) && !empty($result['OoscPanchayat']['op_panchayat_name']) ? $result['OoscPanchayat']['op_panchayat_name'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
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
                        array('label' => __('Village Name')),
                        array('label' => __('Block')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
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
                                isset($result['OoscVillage']['ov_village_name']) && !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] : "NA",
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
                        array('label' => __('Tola Name')),
                        array('label' => __('Block')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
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
                                isset($result['OoscHabitation']['oh_habitation_name']) && !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] : "NA",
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
                        array('label' => __('Block')),
                        array('label' => __('District')),
                        array('label' => __('Status')),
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
                                isset($result['OoscDiseCode']['odc_dise_code']) && !empty($result['OoscDiseCode']['odc_dise_code']) ? $result['OoscDiseCode']['odc_dise_code'] : "NA",
                                isset($result['OoscDiseCode']['odc_school_name']) && !empty($result['OoscDiseCode']['odc_school_name']) ? $result['OoscDiseCode']['odc_school_name'] : "NA",
                                isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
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
            App::import('Vendor', 'PhpOffice', array('file' => 'PhpOffice/PhpSpreadsheet/Spreadsheet.php'));
            App::import('Vendor', 'PhpOffice', array('file' => 'PhpOffice/PhpSpreadsheet/Writer/Xlsx.php'));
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
                                                    date("d-M-Y h:i A", strtotime($user['OoscUserArea']['oua_date_added']))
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
                                                    isset($district['OoscDistrict']['od_status']) && !empty($district['OoscDistrict']['od_status']) ? 'Enabled' : 'Disabled',
                                                    (isset($district['OoscDistrict']['od_date_added']) && !empty($district['OoscDistrict']['od_date_added']) && $district['OoscDistrict']['od_date_added'] != '0000-00-00 00:00:00') ? date("d-M-Y h:i A", strtotime($district['OoscDistrict']['od_date_added'])) : 'NA',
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
                                    // Full Export for Blocks
                                    case 'blocks':
                                        ///Get Blocks from DB Table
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
                                            $audit_log_message = 'Blocks List exported into excel.';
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
                                                    isset($result['OoscBlock']['ob_block_name']) && !empty($result['OoscBlock']['ob_block_name']) ? $result['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($result['OoscDistrict']['od_district_name']) && !empty($result['OoscDistrict']['od_district_name']) ? $result['OoscDistrict']['od_district_name'] : 'NA',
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
                                                $dataArray[] = array(
                                                    $record_counter,
                                                    isset($disecode['OoscDiseCode']['odc_dise_code']) && !empty($disecode['OoscDiseCode']['odc_dise_code']) ? $disecode['OoscDiseCode']['odc_dise_code'] : "NA",
                                                    isset($disecode['OoscDiseCode']['odc_school_name']) && !empty($disecode['OoscDiseCode']['odc_school_name']) ? $disecode['OoscDiseCode']['odc_school_name'] : "NA",
                                                    isset($disecode['OoscBlock']['ob_block_name']) && !empty($disecode['OoscBlock']['ob_block_name']) ? $disecode['OoscBlock']['ob_block_name'] : "NA",
                                                    isset($disecode['OoscDistrict']['od_district_name']) && !empty($disecode['OoscDistrict']['od_district_name']) ? $disecode['OoscDistrict']['od_district_name'] : 'NA',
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
                                                    $result['OoscHouseholdTempDetail']['ohd_id'],
                                                    $result['OoscHouseholdTempDetail']['ohd_household_code'],
                                                    $result['OoscHouseholdTempDetail']['ohd_household_head'],
                                                    $result['OoscDistrict']['od_district_name'] . ' (' . $result['OoscDistrict']['od_id'] . ')',
                                                    $result['OoscBlock']['ob_block_name'] . ' (' . $result['OoscBlock']['ob_id'] . ')',
                                                    !empty($result['OoscCluster']['oc_cluster_name']) ? $result['OoscCluster']['oc_cluster_name'] . ' (' . $result['OoscCluster']['oc_id'] . ')' : 'NA',
                                                    !empty($result['OoscVillage']['ov_village_name']) ? $result['OoscVillage']['ov_village_name'] . ' (' . $result['OoscVillage']['ov_id'] . ')' : 'NA',
                                                    !empty($result['OoscHabitation']['oh_habitation_name']) ? $result['OoscHabitation']['oh_habitation_name'] . ' (' . $result['OoscHabitation']['oh_id'] . ')' : 'NA',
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
                                                    date("d-M-Y h:i A", strtotime($result['OoscHouseholdTempDetail']['ohd_survey_date'])),
                                                    $result['OoscHouseholdTempDetail']['ohd_survey_year'],
                                                    $result['OoscHouseholdTempDetail']['ohd_latitude'] . ' / ' . $result['OoscHouseholdTempDetail']['ohd_longitude'],
                                                    date("d-M-Y h:i A", strtotime($result['OoscHouseholdTempDetail']['ohd_date_added']))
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
                                                    $result['OoscChildrenTempDetail']['ocd_household_code'],
                                                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added household information corresponding children
                                                    $result['OoscHouseholdTempDetails']['ohd_household_head'],
                                                    //BOC neeraj.kumar@velsof.com 12-Sep-2019 Added 2 new column for getting district name and block name
                                                    $result['od']['od_district_name'],
                                                    $result['ob']['ob_block_name'],
                                                    $result['Village']['ov_village_name'],
                                                    $result['Habitation']['oh_habitation_name'],
                                                    $result['ou']['ou_user_first_name'] . " " . $result['ou']['ou_user_last_name'],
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
                                                    date("d-M-Y h:i A", strtotime($result['OoscHouseholdTempDetails']['ohd_survey_date'])),
                                                    $result['OoscHouseholdTempDetails']['ohd_survey_year'],
                                                    $result['OoscHouseholdTempDetails']['ohd_latitude'] . ' / ' . $result['OoscHouseholdTempDetails']['ohd_longitude'],
                                                    //EOC #115947
                                                    $result['OoscChildrenTempDetail']['ocd_sno'],
                                                    $result['OoscChildrenTempDetail']['ocd_child_name'],
                                                    $result['OoscChildrenTempDetail']['ocd_father_name'],
                                                    $result['OoscChildrenTempDetail']['ocd_mother_name'],
                                                    !empty($result['OoscChildrenTempDetail']['ocd_dob']) && $result['OoscChildrenTempDetail']['ocd_dob'] != '0000-00-00' ? date("d-M-Y", strtotime($result['OoscChildrenTempDetail']['ocd_dob'])) : 'NA',
                                                    $result['OoscChildrenTempDetail']['ocd_age'] . ' Years',
                                                    ($result['OoscChildrenTempDetail']['ocd_gender'] == '1') ? 'Male' : 'Female',
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_marital_status']],
                                                    ($result['OoscChildrenTempDetail']['ocd_is_child_disabled'] == '1') ? 'Yes' : 'No',
                                                    ($result['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '1') ? 'Yes' : 'No',
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_education_status']],
                                                    !empty($result['OoscChildrenTempDetail']['ocd_enrolled_class']) ? $result['OoscChildrenTempDetail']['ocd_enrolled_class'] : 'NA',
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_enrolled_institute']],
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_first_reason']],
                                                    $dropdownContentList[$result['OoscChildrenTempDetail']['ocd_second_reason']],
                                                    ($result['OoscChildrenTempDetail']['ocd_added_to_coaching'] == '1') ? 'Yes' : 'No',
                                                    !empty($result['OoscChildrenTempDetail']['ocd_date_added_to_coaching']) && $result['OoscChildrenTempDetail']['ocd_date_added_to_coaching'] != '0000-00-00 00:00:00' ? date("d-M-Y h:i A", strtotime($result['OoscChildrenTempDetail']['ocd_date_added_to_coaching'])) : 'NA',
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

                                    case 'childrenMonitoring':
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
        
        //Survey Year detail set
        $survey_year_details = '';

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
    

}

?>