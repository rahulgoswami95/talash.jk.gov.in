<?php

class DesignController extends AppController {

    // Models uses
    public $uses = array('PageLayout', 'PageComponent', 'PageLayoutRow', 'PageLayoutRowColumn', 'PageLayoutComponent', 'OoscUser');
    
    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    public $components = array('Security');
    
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow();
        
        //functions which are preverted from the CSRF token check (Added by Arihant Jain on 18-Sep-2021 PM ID: 124581)
        //added function 'addNewLayout' to prevent csrf check. By Saurav Choudhary on 04-Jan-2022
        $this->Security->unlockedActions = array('layoutDesign', 'components', 'status', 'getDashboardComponents', 'addNewLayout');
    }
    
    /*
     * Function to list all the dashboard layouts
     */
    public function layoutDesign() {
		// Export to excel and add new buttons
        $buttons = array(
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'design', 'action' => 'addNewLayout')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign"))),
            array("title" => "Layouts", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Page Layouts");
        // Check Access permissions
        $access_permission = false;
        if (parent::checkPermission('view_layout')) {
            $access_permission = true;
        }
        
        // Set pagetitle in variable
        $this->set('title', 'Page Layouts');
        
        if ($access_permission) {
            
			// set controller and params
            $this->set('controller', 'design');
            $this->set('params', 'layoutDesign');

            $search = false;
            $design_search_details = array();
            $design_search_details['PageLayout'] = array(
                'search_term' => '',
                'status' => ''
            );
            $conditions = array();
			
			if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $design_search_details['PageLayout'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'pl_layout_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'pl_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['pl_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('design_list_search_details')) {
                        $this->Session->delete('design_list_search_details');
                    }
                    if ($this->Session->check('design_list_search_details_conditions')) {
                        $this->Session->delete('design_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('design_list_search_details')) {
                        $this->Session->delete('design_list_search_details');
                    }
                    if ($this->Session->check('design_list_search_details_conditions')) {
                        $this->Session->delete('design_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('design_list_search_details', $design_search_details);
                $this->Session->write('design_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('design_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('design_list_search_details_conditions');
            }
			
            $this->paginate['order'] = array('pl_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('PageLayout');
			
			if ($this->Session->check('design_list_search_details')) {
                $this->set('design_search_details', $this->Session->read('design_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('design_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('design_search_details', $design_search_details);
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

    /*
     * Function to add new layout and edit layout 
     */
    public function addNewLayout() {
		
		$buttons = array(
            array('type' => 'list', 'title' => 'List All Layouts', 'url' => Router::url(array("controller" => 'design', 'action' => 'layoutDesign')))
        );
        $this->set('buttons', $buttons);
		
        // Check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
			// Breadcumbs
            $breadcrumbs = array(
                array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign"))),
                array("title" => "Layouts", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign"))),
                array("title" => "Edit Layout", "url" => Router::url(array("controller" => "design", "action" => "addNewLayout", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', 'Edit Layout');
            // Edit variable set true to implement updating functionality
            $edit = true;
        } else {
			// Breadcumbs 
            $breadcrumbs = array(
                array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign"))),
                array("title" => "Layouts", "url" => Router::url(array("controller" => "design", "action" => "layoutDesign"))),
                array("title" => "Add Layout", "url" => Router::url(array("controller" => "design", "action" => "addNewLayout"))),
            );
            // Set page title in variable
            $this->set('pagetitle', 'Add New Layout');
            // Edit variable set false to implement adding functionality
            $edit = false;
        }
        $this->set('edit', $edit);
		// Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
		
        // access permission 
        $access_permission = false;
        // To check for edit page.
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Check permission to edit layout 
            if (parent::checkPermission('edit_layout')) {
                $access_permission = true;
            }
        } else {
            // Check permission to add layout
            if (parent::checkPermission('add_layout')) {
                $access_permission = true;
            }
        }
		
        if ($access_permission) {
            //POST Request Handler
            if (isset($this->request->data) && !empty($this->request->data)) {
                //Initialize output variable
                $output = '';

                //Get User type and layout title from Post Request
                $level = $this->request->data['level'];
                $layoutTitle = $this->request->data['layout_title'];
                
                //Decode Rows and columns details from Post Request
                $rows = json_decode($this->request->data['rows']);
				$rowheight = json_decode($this->request->data['rowheight']);
                $columns = json_decode($this->request->data['columns']);
                
                $layoutEditID = '';
                if (isset($edit) && $edit) {
                    if (isset($this->params->pass[1]) && !empty($this->params->pass[1])) {
                        //Section to delete already added component of dashboard layout
                        $layoutEditID = $this->params->pass[1];
                        
                        //Delete layout components
                        $this->PageLayoutComponent->deleteAll(
                            array('plc_layout_id' => (int)$layoutEditID)
                        );
                        //Delete Layout columns
                        $this->PageLayoutRowColumn->deleteAll(
                            array('plrc_layout_id' => (int)$layoutEditID)
                        );
                        //Delete Layout Rows
                        $this->PageLayoutRow->deleteAll(
                            array('plr_layout_id' => (int)$layoutEditID)
                        );
                    }
                }
                
                //Insert Layout details in Dashboard Layout DB Table
                $data = array();
                $data['PageLayout'] = array(
                    'pl_layout_name' => htmlentities($layoutTitle),
                    'pl_level' => (int)$level,
                    'pl_created_by' => (int)$this->Auth->user('ou_id'),
                    'pl_date_added' => date("Y-m-d H:i:s")
                );
                
                //Section to add Dashboard Layout
                if (isset($layoutEditID) && !empty($layoutEditID)) {
                    $this->PageLayout->id = $layoutEditID;
                } else {
                    $this->PageLayout->create();
                }
                //Save Dashboard Layout details in DB table
                if ($this->PageLayout->save($data)) {
                    //Set Layout ID for both insertion and updation
                    if (isset($layoutEditID) && !empty($layoutEditID)) {
                        $layoutID = $layoutEditID;
                    } else {
                        $layoutID = $this->PageLayout->getLastInsertID();
                    }

                    //Check if system generated Layout ID
                    if (isset($layoutID) && !empty($layoutID)) {
                        
                        //Audit Log Entry for layout creation
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Dashboard Layout "'.$layoutTitle.'" created.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);

                        //Define Row and Column array to hold row-column and column-component binding
                        $rowList = array();
                        $columnList = array();
                        if (isset($rows) && $rows) {
                            //Check each row and column binding and prepare row and column array
                            foreach ($rows as $key => $value) {
                                $row_column = explode("##", $value);
                                if (isset($row_column[0]) && !empty($row_column[0]) && isset($row_column[1]) && !empty($row_column[1])) {
                                    $rowList[$row_column[0]][] = $row_column[1];
                                }
                            }
                        }
                        if (isset($columns) && $columns) {
                            //Check each column and component binding and prepare column and component array
                            foreach ($columns as $key => $value) {
                                $column_component = explode("##", $value);
                                if (isset($column_component[0]) && !empty($column_component[0])) {
                                    $columnList[$column_component[0]][] = !empty($column_component[1]) ? $column_component[1] : NULL;
                                }
                            }
                        }

                        //Code to insert row and column in DB tables
                        if (isset($rowList) && !empty($rowList)) {
                            $rowCounter = 0;
                            foreach ($rowList as $key => $value) {
                                //Prepare data to insert into Layout row DB table
                                $data = array();
                                $data['PageLayoutRow'] = array(
                                    'plr_layout_id' => (int)$layoutID,
                                    'plr_row_id' => $key,
                                    'plr_height' => isset($rowheight[$rowCounter]) ? $rowheight[$rowCounter] : 200, //default height set to 200, use as hardcoded value for now
                                    'plr_sort_order' => 0,
                                    'plr_date_added' => date("Y-m-d H:i:s")
                                );

                                //Insert layout row details into DB table
                                $this->PageLayoutRow->create();
                                if ($this->PageLayoutRow->save($data)) {
                                    $layoutRowID = $this->PageLayoutRow->getLastInsertID();

                                    if (isset($layoutRowID) && !empty($layoutRowID)) {
                                        $rowCounter++; //Increment row counter by 1 to check if all rows created
                                        if (isset($value) && !empty($value)) {
                                            for ($i = 0; $i < count($value); $i++) {
                                                //Prepare data to insert into column table corresponding to row
                                                $data = array();
                                                $data['PageLayoutRowColumn'] = array(
                                                    'plrc_layout_id' => (int)$layoutID,
                                                    'plrc_row_id' => (int)$layoutRowID,
                                                    'plrc_column_id' => $value[$i],
                                                    'plrc_date_added' => date("Y-m-d H:i:s")
                                                );

                                                //Insert layout column details into DB table
                                                $this->PageLayoutRowColumn->create();
                                                if ($this->PageLayoutRowColumn->save($data)) {
                                                    $layoutColumnID = $this->PageLayoutRowColumn->getLastInsertID();

                                                    if (isset($layoutColumnID) && !empty($layoutColumnID)) {
                                                        if (isset($columnList[$value[$i]]) && !empty($columnList[$value[$i]])) {
                                                            //Iteration to map component with columns
                                                            for ($j = 0; $j < count($columnList[$value[$i]]); $j++) {
                                                                //Prepare data to insert into component table corresponding to column
                                                                $data = array();
                                                                $data['PageLayoutComponent'] = array(
                                                                    'plc_layout_id' => (int)$layoutID,
                                                                    'plc_row_id' => (int)$layoutRowID,
                                                                    'plc_column_id' => (int)$layoutColumnID,
                                                                    'plc_component_id' => $columnList[$value[$i]][$j],
                                                                    'plc_date_added' => date("Y-m-d H:i:s")
                                                                );

                                                                //Insert layout column components into DB table
                                                                $this->PageLayoutComponent->create();
                                                                $this->PageLayoutComponent->save($data);
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    //Audit log entry and show success/error message
                    if ($rowCounter == count($rowList)) {
                        if (isset($edit) && $edit) {
                            //Audit Log Entry for all rows updated under layout successfully
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'All rows of Dashboard Layout "'.$layoutTitle.'" updated successfully.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
                            parent::_flash($this->Message->getMessage("5027", false), 'success');
                        } else {
                            //Audit Log Entry for all rows created under layout successfully
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'All rows of Dashboard Layout "'.$layoutTitle.'" created successfully.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
                            parent::_flash($this->Message->getMessage("5025", false), 'success');
                        }
                    } else {
                        if (isset($edit) && $edit) {
                            //Audit Log Entry for all rows could not be updated under layout successfully
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'All rows of Dashboard Layout "'.$layoutTitle.'" could not be updated successfully.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
                            parent::_flash($this->Message->getMessage("5028", false), 'danger');
                        } else {
                            //Audit Log Entry for all rows could not be created successfully
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'All rows of Dashboard Layout "'.$layoutTitle.'" could not be created successfully.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
                            parent::_flash($this->Message->getMessage("5026", false), 'danger');
                        }
                    }
                    //Redirection on listing page
                    $output = array('redirect' => Router::url(array("controller" => "design", "action" => "layoutDesign")));
                    echo json_encode($output);
                    die;
                }
            }
            
            if (isset($edit) && $edit) {
                //Get Layout details
                $layoutDetails = $this->PageLayout->getPageLayout($this->params->pass[1]);
                $this->set("layoutDetails", $layoutDetails);

                //Initialize array variable to keep row-colum mapping
                $rowList = array();
				$rowProperty = array();
                //Initialize array variable to keep column-component mapping
                $columnList = array();
                //Initialize variable to keep dashboard components list HTML
                $dashboardComponentshtml = '';
                
                //Get Layout Rows-Columns-Components mapping
                if (isset($layoutDetails['PageLayout']['pl_id']) && !empty($layoutDetails['PageLayout']['pl_id'])) {
                    //Get Layout rows details
                    $rows = $this->PageLayoutRow->getLayoutRows($layoutDetails['PageLayout']['pl_id']);
                    
                    if (isset($rows) && !empty($rows)) {
                        //Iterate Layout rows to prepare array of row, column and component mapping
                        foreach ($rows as $row) {
                            if (isset($row['PageLayoutRow']['plr_id']) && !empty($row['PageLayoutRow']['plr_id'])) {
								$rowProperty[$row['PageLayoutRow']['plr_row_id']]['height'] = $row['PageLayoutRow']['plr_height'];
                                //Get Columns mapped to row
                                $columns = $this->PageLayoutRowColumn->getLayoutRowColumns($layoutDetails['PageLayout']['pl_id'], $row['PageLayoutRow']['plr_id']);
                                if (isset($columns) && !empty($columns)) {
                                    //Iterate columns to prepare row-column mapping array
                                    foreach ($columns as $column) {
                                        //Set Row to column mapping in an array
                                        $rowList[$row['PageLayoutRow']['plr_row_id']][] = $column['PageLayoutRowColumn']['plrc_column_id'];
                                        //Get Column-Component mapping
                                        $components = $this->PageLayoutComponent->getLayoutRowColumnComponent($layoutDetails['PageLayout']['pl_id'], $row['PageLayoutRow']['plr_id'], $column['PageLayoutRowColumn']['plrc_id']);
                                        if (isset($components) && !empty($components)) {
                                            //Iterate components to prepare column-component mapping array
                                            foreach ($components as $component) {
                                                //Get Component Name
                                                $componentDetails = $this->PageComponent->getComponentById($component['PageLayoutComponent']['plc_component_id']);
                                                if (isset($componentDetails) && !empty($componentDetails)) {
                                                    $columnList[$column['PageLayoutRowColumn']['plrc_column_id']][] = array(
                                                        'key' => $component['PageLayoutComponent']['plc_component_id'],
                                                        'name' => $componentDetails['PageComponent']['pc_component_title']
                                                    );
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    //Get Dashboard components list and HTML
                    $components = $this->PageComponent->getAllComponents();
					$components_list = '';
                    if (isset($components) && !empty($components)) {
						foreach ($components as $component) {
							$components_list .= '<li style="width: 100%;"><a href="javascript://" id="'.time().'" onclick="set_components(\''.$component['PageComponent']['pc_id'].'\', \''.$component['PageComponent']['pc_component_title'].'\', this);"><i class="icon-stack2"></i> '.$component['PageComponent']['pc_component_title'].'</a></li>';
                        }
                    }

                    if (isset($components_list) && !empty($components_list)) {
                        $dashboardComponentshtml = '<div class="panel-actions"><ul><li class="action"><a href="javascript://" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="icon-gear"></i></a><ul class="dropdown-menu dropdown-menu-right fixed-dropdown">'.$components_list.'</ul></li></ul></div>';
                    }
                    
                }
                //Assign variable to view variable
                $this->set('rowList', $rowList);
				$this->set('rowProperty', $rowProperty);
                $this->set('columnList', $columnList);
                $this->set('dashboardComponentshtml', $dashboardComponentshtml);
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
    
	/*
     * Function to list all the components
	 * Author - Harsh Agarwal
	 * Date - 08-Apr-2021
     */
    public function components() {
		// Export to excel and add new buttons
        $buttons = array(
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'design', 'action' => 'addNewComponent')))
        );
        // Set buttons in variable
        $this->set('buttons', $buttons);
        // Breadcumbs
        $breadcrumbs = array(
            array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "components"))),
            array("title" => "Components", "url" => Router::url(array("controller" => "design", "action" => "components")))
        );
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Set pagetitle in variable
        $this->set('pagetitle', "Components");
        // Check Access permissions
        $access_permission = false;
        if (parent::checkPermission('view_component')) {
            $access_permission = true;
        }
        
        // Set pagetitle in variable
        $this->set('title', 'Components');
        
        if ($access_permission) {
            
			// set controller and params
            $this->set('controller', 'design');
            $this->set('params', 'components');

            $search = false;
            $component_search_details = array();
            $component_search_details['component'] = array(
                'search_term' => '',
                'status' => ''
            );
            $conditions = array();
			
			if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $component_search_details['component'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : ''
                    );

                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'pc_component_title LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'pc_id LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }

                    //Conditions for Status
                    if (isset($post_data['status']) && $post_data['status']) {
                        $search = true;
                        $conditions['pc_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }

                    //Destroy session in case of new search
                    if ($this->Session->check('component_list_search_details')) {
                        $this->Session->delete('component_list_search_details');
                    }
                    if ($this->Session->check('component_list_search_details_conditions')) {
                        $this->Session->delete('component_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('component_list_search_details')) {
                        $this->Session->delete('component_list_search_details');
                    }
                    if ($this->Session->check('component_list_search_details_conditions')) {
                        $this->Session->delete('component_list_search_details_conditions');
                    }
                }
            }

            // If search is true then set session variable
            if ($search) {
                $this->Session->write('component_list_search_details', $component_search_details);
                $this->Session->write('component_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('component_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('component_list_search_details_conditions');
            }
			
            $this->paginate['order'] = array('pc_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('PageComponent');
			
			if ($this->Session->check('component_list_search_details')) {
                $this->set('component_search_details', $this->Session->read('component_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('component_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('component_search_details', $component_search_details);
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
	
	/*
     * Function to add new component and edit component
	 * Author - Harsh Agarwal
	 * Date - 08-Apr-2021
     */
    public function addNewComponent() {
		
		$buttons = array(
            array('type' => 'list', 'title' => 'List All Components', 'url' => Router::url(array("controller" => 'design', 'action' => 'components')))
        );
        $this->set('buttons', $buttons);
		
        // Check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
			// Breadcumbs
            $breadcrumbs = array(
                array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "components"))),
                array("title" => "Components", "url" => Router::url(array("controller" => "design", "action" => "components"))),
                array("title" => "Edit Component", "url" => Router::url(array("controller" => "design", "action" => "addNewComponent", $this->params->pass[0], $this->params->pass[1]))),
            );
            // Set pagetitle in variable
            $this->set('pagetitle', 'Edit Component');
            // Edit variable set true to implement updating functionality
            $edit = true;
        } else {
			// Breadcumbs 
            $breadcrumbs = array(
                array("title" => "Design", "url" => Router::url(array("controller" => "design", "action" => "components"))),
                array("title" => "Components", "url" => Router::url(array("controller" => "design", "action" => "components"))),
                array("title" => "Add Component", "url" => Router::url(array("controller" => "design", "action" => "addNewComponent"))),
            );
            // Set page title in variable
            $this->set('pagetitle', 'Add New Component');
            // Edit variable set false to implement adding functionality
            $edit = false;
        }
        $this->set('edit', $edit);
		// Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
		
        // access permission 
        $access_permission = false;
        // To check for edit page.
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Check permission to edit layout 
            if (parent::checkPermission('edit_component')) {
                $access_permission = true;
            }
        } else {
            // Check permission to add layout
            if (parent::checkPermission('add_component')) {
                $access_permission = true;
            }
        }
		
        if ($access_permission) {
			
			if ($edit) {
				//Get Component details
				$componentDetails = $this->PageComponent->getComponentById($this->params->pass[1]);
				$componentSettings = !empty($componentDetails['PageComponent']['pc_settings']) ? json_decode($componentDetails['PageComponent']['pc_settings'], 1) : '';
				$this->set("componentDetails", $componentDetails);
				$this->set("componentSettings", $componentSettings);
			}

            //POST Request Handler
            if (isset($this->request->data) && !empty($this->request->data)) {
                //Initialize output variable
                $output = '';

                //Get type and component title from Post Request
                $type = $this->request->data['PageComponent']['type'];
                $componentTitle = htmlentities($this->request->data['PageComponent']['component_title']);
				
				$componentFor = '';
				$xAxisColumn = '';
				$yAxisColumn = '';
				$operationType = '';
				$color = '';
				$statsOption = '';
				$statsIcon = '';
				$statsColor = '';
				
				if ($type == '1') { //If type is selected to Chart
					$componentFor = $this->request->data['PageComponent']['component_for'];
					$chartType = $this->request->data['PageComponent']['chart_type'];
					if ($componentFor == '1') { //For Household
						$xAxisColumn = $this->request->data['PageComponent']['xaxis_column'];
						$yAxisColumn = $this->request->data['PageComponent']['yaxis_column'];
					} else if ($componentFor == '2') { //For Children
						$xAxisColumn = $this->request->data['PageComponent']['xaxis_column_children'];
						$yAxisColumn = $this->request->data['PageComponent']['yaxis_column_children'];
					}
					$operationType = $this->request->data['PageComponent']['operation_type'];
					$color = $this->request->data['PageComponent']['component_color'];
					
					//Prepare JSON Encoded string for setting values
					$settings = json_encode(array(
						'graph_type' => $chartType,
						'x_axis_column' => $xAxisColumn,
						'y_axis_column' => $yAxisColumn,
						'operation_type' => $operationType,
						'color' => $color,
					));
				} else if ($type == '2') { //If type is selcted to Stats
					$statsOption = $this->request->data['PageComponent']['stats_options'];
					$statsIcon = $this->request->data['PageComponent']['stats_icons'];
					$statsColor = $this->request->data['PageComponent']['stats_colors'];
					
					//Prepare JSON Encoded string for setting values
					$settings = json_encode(array(
						'stats_type' => $statsOption,
						'stats_icon' => $statsIcon,
						'stats_color' => $statsColor,
					));
				}
				
                if (isset($edit) && $edit) {
                    if (isset($this->params->pass[1]) && !empty($this->params->pass[1])) {
                        //Section to delete already added component of dashboard layout
                        $componentEditID = $this->params->pass[1];
                    }
                }
                
                //Insert Layout details in Dashboard Layout DB Table
                $data = array();
                $data['PageComponent'] = array(
                    'pc_component_title' => htmlentities($componentTitle),
                    'pc_type' => (int)$type,
					'pc_component_for' => !empty($componentFor) ? (int)$componentFor : NULL,
					'pc_settings' => $settings,
                    'pc_date_added' => date("Y-m-d H:i:s")
                );
                
                //Section to add Dashboard Layout
                if (isset($componentEditID) && !empty($componentEditID)) {
                    $this->PageComponent->id = $componentEditID;
					unset($data['PageComponent']['pc_date_added']);
                } else {
                    $this->PageComponent->create();
                }
                //Save Dashboard Layout details in DB table
                if ($this->PageComponent->save($data)) {
                    //Set Layout ID for both insertion and updation
                    if (isset($componentEditID) && !empty($componentEditID)) {
                        $componentID = $componentEditID;
                    } else {
                        $componentID = $this->PageComponent->getLastInsertID();
                    }

                    //Check if system generated Layout ID
                    if (isset($componentID) && !empty($componentID)) {
                        if (isset($edit) && $edit) {
							//Audit Log Entry for layout creation
							parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component "'.$componentTitle.'" updated.', json_encode($data), NULL);
						} else {
							//Audit Log Entry for layout creation
							parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component "'.$componentTitle.'" created.', json_encode($data), NULL);
						}
                    }

					$this->_flash($this->Message->getMessage("1034", false), "success");					
                    $this->redirect("components");
                } else {
					if (isset($edit) && $edit) {
						//Audit Log Entry for layout creation
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component "'.$componentTitle.'" could not be updated.', json_encode($data), NULL);
					} else {
						//Audit Log Entry for layout creation
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component "'.$componentTitle.'" could not be created.', json_encode($data), NULL);
					}
					
					$this->_flash($this->Message->getMessage("1034", false), "danger");
					//Redirection on listing page
					$this->redirect("components");
				}
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }
	
    /*
     * Function to update status of Dashboard Layouts
     */
    public function status() {
        $access_permission = false;

        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && isset($this->params->pass[1]) && $this->params->pass[0] != '' && $this->params->pass[1] != '' && $this->params->pass[2] != '') {
			if ($this->params->pass[0] == 'layout') {
				// Check permission to edit layout 
				if (parent::checkPermission('edit_layout')) {
					$access_permission = true;
				}
			}
			if ($this->params->pass[0] == 'component') {
				// Check permission to edit component 
				if (parent::checkPermission('edit_component')) {
					$access_permission = true;
				}
			}
        }

        if ($access_permission) {
            // Update status of layout 
			if ($this->params->pass[0] == 'layout') {
				if ($this->PageLayout->updateAll(
					array('pl_status' => (int) $this->params->pass[2]), array('pl_id' => (int) $this->params->pass[1])
				)) {
					//Audit Log Entry
					if ($this->params->pass[2]) {
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Dashboard Layout enabled.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					} else {
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Dashboard Layout disabled.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					}
					parent::_flash($this->Message->getMessage("5027", false), 'success');
				} else {
					parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Dashboard Layout could not be updated.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					parent::_flash($this->Message->getMessage("5028", false), 'danger');
				}
				
				// Redirect to case model list
				$this->redirect(array('action' => 'layoutDesign'));
			}
			// Update status of component 
			if ($this->params->pass[0] == 'component') {
				if ($this->PageComponent->updateAll(
					array('pc_status' => (int) $this->params->pass[2]), array('pc_id' => (int) $this->params->pass[1])
				)) {
					//Audit Log Entry
					if ($this->params->pass[2]) {
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component enabled.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					} else {
						parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component disabled.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					}
					parent::_flash($this->Message->getMessage("5027", false), 'success');
				} else {
					parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type'], 'Component could not be updated.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_username'), $this->Auth->user('OoscUserType')['out_user_type']);
					parent::_flash($this->Message->getMessage("5028", false), 'danger');
				}
				
				// Redirect to case model list
				$this->redirect(array('action' => 'components'));
			}            
        } else {
            parent::showNoAccess();
        }
        die;
    }
    
    /*
     * Function to get dashboard components of user type
     */
    public function getDashboardComponents() {
        $components_list = '';
		
		//Get Dashboard components list and HTML
		$components = $this->PageComponent->getAllComponents();
		$components_list = '';
		if (isset($components) && !empty($components)) {
			foreach ($components as $component) {
				$components_list .= '<li style="width: 100%;"><a href="javascript://" id="'.time().'" onclick="set_components(\''.$component['PageComponent']['pc_id'].'\', \''.$component['PageComponent']['pc_component_title'].'\', this);"><i class="icon-stack2"></i> '.$component['PageComponent']['pc_component_title'].'</a></li>';
			}
		}
        
        if (isset($components_list) && !empty($components_list)) {
            $html = '<div class="panel-header panel-white bb-none"><h3 class="panel-title"></h3><div class="panel-actions"><ul><li class="action"><a href="javascript://" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="icon-gear" aria-hidden="true"></span></a><ul class="dropdown-menu dropdown-menu-right fixed-dropdown">'.$components_list.'</ul></li></ul></div></div>';
        } else {
            $html = '';
        }
        echo $html;
        die;
    }
}
?>
