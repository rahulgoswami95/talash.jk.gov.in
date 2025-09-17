<?php
class UsersController extends AppController {

    public $uses = array('OoscUser', 'OoscUserType', 'OoscUserArea', 'OoscUserPermission', 'OoscAccessPermission', 'OoscExportJob', 'OoscDistrict', 'OoscBlock', 'OoscCluster', 'OoscVillage', 'OoscHabitation', 'OoscPanchayat', 'OoscDiseCode', 'Attempt', 'MyCakeSession');

    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    //public $components = array('Security');
    public $components = array( 'Security', 'Attempt');
    
    //Added to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
    public $loginAttemptLimit = 5;
    public $loginAttemptDuration = '+1 hour';
    
    /*
     * Function to work just after controller calls
     */
    
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('resetPassword', 'forgetPassword');
        //functions which are preverted from the CSRF token check (Added by Arihant Jain on 18-Sep-2021 PM ID: 124581)
        //added new function 'editPermissions' to prevent csrf check. By Saurav Choudhary on 04-Jan-2022.
        $this->Security->unlockedActions = array('resetPassword', 'forgetPassword', 'addUser', 'addUserArea', 'login', 'logout', 'changePassword', 'uploadProfilePhoto',  'userTypeList', 'lists', 'userAreasLists', 'status', 'scheduleExport', 'export', 'excelExportStatus', 'users_on_search_term', 'schoolAllocatedOtherSurveyor', 'editPermissions');
    }
    
    public function index() {
	$this->redirect($this->Auth->redirectUrl());
    }
    
    /*
     * Function to user login
     */
    public function login() {
        $this->layout = "login_layout";
        //Check if user is already logged in
        
        //BOC: Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
        // check for repeated login attempts
        if ($this->Attempt->limit('login', $this->loginAttemptLimit)) {
            
            if ($this->Auth->user()) {
                $this->redirect($this->Auth->redirectUrl());
            }
            // Variable to check status of enabled users and enabled company for that users
            $validated = false;
            // To check request data by post
            if ($this->request->is('post')) {
                // Get Enabled users only 
                $users = $this->OoscUser->getUserByUserName($this->request->data['OoscUser']['ou_user_name']);
                if (isset($users) && !empty($users)) {
                    if (!$validated) {
                        // Check status of users if enabled then only check for company enabled
                        if ($users['OoscUser']['ou_status'] == true) {
                            $validated = true;
                        } else {
                            //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
                            $this->Attempt->fail('login', $this->loginAttemptDuration);
                            
                            // Get Error message from database
                            $this->_flash($this->Message->getMessage("1028", false), "danger", false);
                            
                            //BOC: Commented to remove remember me functionality from the login page (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                            // To Persitent the Username and Password with new entered value
                            //if (!empty($this->request->data["remember"]) && $this->request->data["remember"] != NULL) {
                            //    //Set cookie for 1 year
                            //    setcookie("member_login", $this->request->data["OoscUser"]["ou_user_name"], time() + (365 * 24 * 60 * 60));
                            //} else {
                            //    if (isset($_COOKIE["member_login"])) {
                            //        setcookie("member_login", "", time() - 3600);
                            //    }
                            //}
                            //EOC: Commented to remove remember me functionality from the login page (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                        }
                    }
                } else {
                    //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
                    $this->Attempt->fail('login', $this->loginAttemptDuration);
                    
                    // Get Error message from database
                    $this->_flash($this->Message->getMessage("1028", false), "danger", false);
                }
                
                if ($validated) {
                    if ($this->Auth->login()) {

			//BOC: To check if entered using default password. if yes, redirect to the reset password page as asked by J&K team. By Arihant Jain on 28-Sep-2021 (PM ID: 124804)
			if($this->Auth->user('ou_default_password_status') == '1'){
				$resetPasswordToken = $this->Auth->user('ou_reset_password_token');
				$this->Session->destroy();
				parent::_flash($this->Message->getMessage("1194", false), 'warning');
				$this->redirect(array("action" => "resetPassword", $resetPasswordToken));
			}
			//EOC: To check if entered using default password. if yes, redirect to the reset password page as asked by J&K team. By Arihant Jain on 28-Sep-2021 (PM ID: 124804)

                        // Set user type in session variable 
                        $this->Session->write('user_type', $this->Auth->user('OoscUserType')['out_id']);
                        // Set User first name in variable
                        $this->Session->write('user_first_name', $this->Auth->user('ou_user_first_name'));
                        $this->Session->write('user_last_name', $this->Auth->user('ou_user_last_name'));
                        
                        //BOC: Commented to remove remember me functionality from the login page (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                        //if (!empty($this->request->data["remember"]) && $this->request->data["remember"] != NULL) {
                        //    //Set cookie for 1 year
                        //    setcookie("member_login", $this->request->data["OoscUser"]["ou_user_name"], time() + (365 * 24 * 60 * 60));
                        //} else {
                        //    if (isset($_COOKIE["member_login"])) {
                        //        setcookie("member_login", "", time() - 3600);
                        //    }
                        //}
                        //EOC: Commented to remove remember me functionality from the login page (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                        
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], $this->Auth->user('ou_user_name') . ' [' . $this->Auth->user('OoscUserType')['out_user_type'] . '] logged-in.', NULL, NULL);
                        $this->redirect($this->Auth->redirectUrl());
                    } else {
                        //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
                        $this->Attempt->fail('login', $this->loginAttemptDuration);
                        
                        $this->_flash($this->Message->getMessage("1028", false), "danger");
                    }
                } else {
                    $this->_flash($this->Message->getMessage('1029', false), 'danger');
                } 
            }            
        } else {
            // $loginAttemptLimit reached
            $this->_flash('Login limit exceeded, please try again later.', 'danger');
            $this->Session->setFlash('Login limit exceeded, please try again later.');
        }
        //EOC: Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 16-Sep-2021 PM ID: 124581)
    }
    
    /**
     * Function for log out
     * @return null
     */
    public function logout() {
        //Audit Log Entry
        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], $this->Auth->user('ou_user_name') . ' [' . $this->Auth->user('OoscUserType')['out_user_type'] . '] logged-out.', NULL, NULL);

        $this->Session->destroy();
        $this->redirect($this->Auth->logout());
    }
    
    /*
     * Function to upload Profile Photo
     */
    public function uploadProfilePhoto() {
        
        $breadcrumbs = array(
            array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
            array("title" => "Upload Profile Photo", "url" => Router::url(array("controller" => "users", "action" => "uploadProfilePhoto"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Upload Profile Photo");
        
        //Check if permission given
        $access_permission = false;
        if (parent::checkPermission('upload_profile_photo')) {
            $access_permission = true;
        }
        if ($access_permission) {
            //Variables contain error messages
            $file_upload_error = '';
            
            //Handle Post Request
            if (isset($this->request->data['submit']) && $this->request->data['submit'] == 'Upload') {

                $allowed = array(
                    'jpg' => array("image/jpeg", "image/jpg"),
                    'png' => array("image/png"),
                    'gif' => array("image/gif")
                );
                $maxSize = '2097152'; //2 MB

                $filename = strtolower($_FILES["file"]["name"]);
                $filetype = $_FILES["file"]["type"];
                $filesize = $_FILES["file"]["size"];

                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if (isset($allowed[$ext]) && in_array($filetype, $allowed[$ext])) {
                    if ($filesize <= $maxSize) {
                        $user_image = 'profile_pic_'.$this->Auth->user('ou_id').'.'.$ext;
                        if (move_uploaded_file($_FILES["file"]["tmp_name"], WWW_ROOT . "files/profile_photo/" . $user_image)) {
                            if ($this->OoscUser->updateAll(
                                array('ou_profile_image' => "'".$user_image."'"),
                                array('ou_id' => (int)$this->Auth->user('ou_id'))
                            )) {
                                //Audit Log Entry
                                parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Profile photo uploaded.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type']);
                                parent::_flash($this->Message->getMessage("1097", false), 'success');
                            } else {
                                //Audit Log Entry
                                parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Profile photo could not be uploaded.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type']);
                                parent::_flash($this->Message->getMessage("1098", false), 'error');
                            }
                            $this->redirect(array("action" => "uploadProfilePhoto"));
                        }
                    } else {
                        $file_upload_error = sprintf($this->Message->getMessage("1099", false), '2');
                    }
                } else {
                    $file_upload_error = sprintf($this->Message->getMessage("1100", false), '.jpg, .png and .gif');
                }
            }
            
            $this->set('file_upload_error', $file_upload_error);
            
            //Get User Details
            $userDetails = $this->OoscUser->getUser($this->Auth->user('ou_id'));
            $this->set("userDetails", $userDetails);
        } else {
            parent::showNoAccess();
        }
    }
    
    /*
     * Function to change password
     */
    public function changePassword() {
        $breadcrumbs = array(
            array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
            array("title" => "Change Password", "url" => Router::url(array("controller" => "users", "action" => "changePassword"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Change Password");
        
        //Check if permission given
        $access_permission = false;
        if (parent::checkPermission('change_password')) {
            $access_permission = true;
        }
        
        if ($access_permission) {
            //Variables contain error messages
            $password_error = '';
            $confirm_password_error = '';
            
            $form_details = array(
                'password' => '',
                'confirm_password' => ''
            );
            
            //Handle Post Request
            if (isset($this->request->data['submit']) && $this->request->data['submit'] == 'Submit') {
                //Extract Submitted values into variables (Post Array into variables)
                extract($this->request->data);
                
                $validated = true;
                
                $password = trim($password);
                $confirm_password = trim($confirm_password);
                
                $form_details = array(
                    'password' => $password,
                    'confirm_password' => $confirm_password
                );

                //Validation Check for Password field
                if (!isset($password) || empty($password)) {
                    $password_error = $this->Message->getMessage("1093", false);
                    $validated = false;
                } else {
                    if (strlen($password) < 5) {
                        $password_error = $this->Message->getMessage("1094", false);
                        $validated = false;
                    }
                }

                //Validation Check for Confirm Password field
                if (!isset($confirm_password) || empty($confirm_password)) {
                    $confirm_password_error = $this->Message->getMessage("1093", false);
                    $validated = false;
                } else {
                    if (strlen($confirm_password) < 5) {
                        $confirm_password_error = $this->Message->getMessage("1094", false);
                        $validated = false;
                    } else if ($confirm_password != $password) {
                        $confirm_password_error = $this->Message->getMessage("1095", false);
                        $validated = false;
                    }
                }
                
                if ($validated) {
                    $password = Security::hash($password, 'blowfish', false);
                    
                    if ($this->OoscUser->updateAll(
                        array('ou_password' => "'".$password."'"),
                        array('ou_id' => (int)$this->Auth->user('ou_id'))
                    )) {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Password changed.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type']);
                        
                        //BOC: Made changes to destroy session and redirect on login page adter change password (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                        //$this->Session->destroy();
                        
                        $this->MyCakeSession->updateAll(
                            array('data' => "''"),
                            array('data like ' => '%"ou_id";s:%:"'.$this->Auth->user('ou_id').'";s:15:"ou_user_type_id"%')
                            
                        ); 
                        $this->Session->destroy();
                        parent::_flash($this->Message->getMessage("1092", false), 'success');
                        $this->redirect($this->Auth->logout());
                        //EOC: Made changes to destroy session and redirect on login page adter change password (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
                        
                    } else {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Failed to change password.', NULL, NULL, NULL, NULL, $this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type']);
                        parent::_flash($this->Message->getMessage("1096", false), 'error');
                    }
                    $this->redirect(array("action" => "changePassword"));
                }
            }
            
            $this->set("form_details", $form_details);
            $this->set("password_error", $password_error);
            $this->set("confirm_password_error", $confirm_password_error);
        } else {
            parent::showNoAccess();
        }
    }

    public function userTypeList() {
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "users", "action" => "userTypeList")))
        );
        $this->set('buttons', $buttons);
        $breadcrumbs = array(
            array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
            array("title" => "User Type", "url" => Router::url(array("controller" => "users", "action" => "userTypeList"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "User Type");
        // access permission
        $access_permission = true;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'users') && isset($this->params['action']) && ($this->params['action'] == 'userTypeList')) {
            if (parent::checkPermission('view_user_type')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $this->set('controller', 'users');
            $this->set('params', 'users_type');
            
            //Search Listing
            $search = false;
            $user_type_search_details = array();
            $user_type_search_details['OoscUserType'] = array(
                'search_term' => ''
            );
            
            //BOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            $area_based_access_condition = array();
            $user_id = $this->Auth->user('ou_id');
            $user_type_id = $this->Auth->user('ou_user_type_id');
            
            //To show only the surveyor
            if($user_type_id == 8) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
                $area_based_access_condition[]['out_id !='] = 3;
                $area_based_access_condition[]['out_id !='] = 4;
                $area_based_access_condition[]['out_id !='] = 6;
                $area_based_access_condition[]['out_id !='] = 7;
                $area_based_access_condition[]['out_id !='] = 8;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 7) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
                $area_based_access_condition[]['out_id !='] = 3;
                $area_based_access_condition[]['out_id !='] = 4;
                $area_based_access_condition[]['out_id !='] = 6;
                $area_based_access_condition[]['out_id !='] = 7;
                $area_based_access_condition[]['out_id !='] = 8;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 6) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
                $area_based_access_condition[]['out_id !='] = 3;
                $area_based_access_condition[]['out_id !='] = 4;
                $area_based_access_condition[]['out_id !='] = 6;
                $area_based_access_condition[]['out_id !='] = 7;
                $area_based_access_condition[]['out_id !='] = 8;
            }
            //To show all users of the block
            else if($user_type_id == 4) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
                $area_based_access_condition[]['out_id !='] = 3;
                $area_based_access_condition[]['out_id !='] = 4;
            }
            //To show all users of the district
            else if($user_type_id == 3) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
                $area_based_access_condition[]['out_id !='] = 3;
            }
            //To show all users of the state
            else if($user_type_id == 2) {
                $area_based_access_condition[]['out_id !='] = 1;
                $area_based_access_condition[]['out_id !='] = 2;
            }
            //EOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $user_type_search_details['OoscUserType'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : ''
                    );
                    
                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'out_user_type LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }
                    
                    //Destroy session in case of new search
                    if ($this->Session->check('user_type_list_search_details')) {
                        $this->Session->delete('user_type_list_search_details');
                    }
                    if ($this->Session->check('user_type_list_search_details_conditions')) {
                        $this->Session->delete('user_type_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('user_type_list_search_details')) {
                        $this->Session->delete('user_type_list_search_details');
                    }
                    if ($this->Session->check('user_type_list_search_details_conditions')) {
                        $this->Session->delete('user_type_list_search_details_conditions');
                    }
                }
            }
            
            //Merging the condition to add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)  
            $conditions[] = $area_based_access_condition;
            
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('user_type_list_search_details', $user_type_search_details);
                $this->Session->write('user_type_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('user_type_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('user_type_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }
            
            $this->paginate['order'] = array('out_date_updated' => 'desc');
            $this->Paginator->settings = $this->paginate;
            
            $query = $this->paginate('OoscUserType');
            
            if ($this->Session->check('user_type_list_search_details')) {
                $this->set('user_type_search_details', $this->Session->read('user_type_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('user_type_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('user_type_search_details', $user_type_search_details);
            }
            
            if (!empty($query) && count($query)>0) {
                $this->set('results', $query);
            } else {
                //Get No record message
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
        } else {
            parent::showNoAccess();
        }
    }

    /*
     * Function for user list
     */
    public function lists() {
        
        $this->OoscUser->recursive = -1;
        
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'users', 'action' => 'addUser')))
        );
        $this->set('buttons', $buttons);
        $breadcrumbs = array(
            array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Users");
        // access permission
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'users') && isset($this->params['action']) && ($this->params['action'] == 'lists')) {
            // Check access permission for view user's list
            if (parent::checkPermission('list_user')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $this->set('controller', 'users');
            $this->set('params', 'users');
            
            //BOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            $area_based_access_condition = array();
            $user_id = $this->Auth->user('ou_id');
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
            
            //To show only the surveyor
            if($user_type_id == 8) {
                $area_based_access_condition[]['ou_id'] = $user_id;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 7) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 6) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
            }
            //To show all users of the block
            else if($user_type_id == 4) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 4;
            }
            //To show all users of the district
            else if($user_type_id == 3) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 3;
                
                //Added code to access only one next lower level users as asked by J&K Team. Added by Arihant Jain on 19-Oct-2021 (PM ID: 125348)
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
                
            }
            //To show all users of the states
            else if($user_type_id == 2) {
                $area_based_access_condition[]['ou_user_type_id !='] = 1;
                $area_based_access_condition[]['ou_user_type_id !='] = 2;
                
                //Added code to access only one next lower level users as asked by J&K Team. Added by Arihant Jain on 19-Oct-2021 (PM ID: 125348) 
                $area_based_access_condition[]['ou_user_type_id !='] = 4;
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
            }
            //EOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            
            //User Types List
            $user_type_details = $this->OoscUserType->getAll($user_type_id);
            $this->set('user_type_details', $user_type_details);
            
            $search = false;
            $user_search_details = array();
            $user_search_details['OoscUser'] = array(
                'search_term' => '',
                'status' => '',
                'user_type' => ''
            );
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $user_search_details['OoscUser'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'status' => isset($post_data['status']) ? $post_data['status'] : '',
                        'user_type' => isset($post_data['user_type']) ? $post_data['user_type'] : ''
                    );
                    
                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'ou_user_first_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ou_user_last_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ou_user_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ou_email_id LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ou_user_contact_no LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'ou_user_unique_code LIKE' => '%' . trim($post_data['search_term']) . '%',
                        );
                    }
                    
                    //Conditions for Status
                    if (isset($post_data['status']) && !empty($post_data['status'])) {
                        $search = true;
                        $conditions['ou_status'] = (isset($post_data['status']) && $post_data['status'] == '1') ? 1 : 0;
                    }
                    
                    //Conditions for User Type
                    if (isset($post_data['user_type']) && !empty($post_data['user_type'])) {
                        $search = true;
                        $conditions['ou_user_type_id'] = $post_data['user_type'];
                    }
                    
                    //Destroy session in case of new search
                    if ($this->Session->check('user_list_search_details')) {
                        $this->Session->delete('user_list_search_details');
                    }
                    if ($this->Session->check('user_list_search_details_conditions')) {
                        $this->Session->delete('user_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('user_list_search_details')) {
                        $this->Session->delete('user_list_search_details');
                    }
                    if ($this->Session->check('user_list_search_details_conditions')) {
                        $this->Session->delete('user_list_search_details_conditions');
                    }
                }
            }

            //$conditions['ou_user_type_id !='] = 1; //Exclude admin //Commented by Harsh Agarwal (hagarwal@velsof.com) on 11-Mar-2020 to include Admin Users in listing
            
            //Merging the condition to add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)  
            $conditions[] = $area_based_access_condition;
            
            // If search is true then set session variable
            if ($search) {
                $this->Session->write('user_list_search_details', $user_search_details);
                $this->Session->write('user_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('user_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('user_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }
            
            $this->paginate['order'] = array('ou_date_updated' => 'desc');
            
            //Made changes not to add join with user area table for admin and state level users to add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)  
            if($user_type_id == 1 || $user_type_id == 2){
                $this->paginate['joins'] = array(
                    array(
                        'table' => 'oosc_user_types',
                        'type' => 'left',
                        'alias' => 'OoscUserType',
                        'conditions' => array('OoscUser.ou_user_type_id = OoscUserType.out_id')
                    ) 
                );
            }else{
                $this->paginate['joins'] = array(
                    array(
                        'table' => 'oosc_user_types',
                        'type' => 'left',
                        'alias' => 'OoscUserType',
                        'conditions' => array('OoscUser.ou_user_type_id = OoscUserType.out_id')
                    ),
                    array(
                        'table' => 'oosc_user_areas',
                        'type' => 'left',
                        'alias' => 'OoscUserArea',
                        'conditions' => array('OoscUserArea.oua_user_id = OoscUser.ou_id')
                    ) 
                );
            }
            
            $this->paginate['fields'] = array('OoscUser.*, OoscUserType.*');
            
            $this->Paginator->settings = $this->paginate;
            
            $query = $this->paginate('OoscUser');
            $results = $query;
            
            if ($this->Session->check('user_list_search_details')) {
                $this->set('user_search_details', $this->Session->read('user_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('user_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('user_search_details', $user_search_details);
            }
            
            if (!empty($query) && count($query)>0) {
                // Set result in variable
                $this->set('results', $results);
            } else {
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
        } else {
            parent::showNoAccess();
        }
    }
    
    /*
     * Function for user areas list
     */
    public function userAreasLists() {
        $buttons = array(
            array("type" => "export", "title" => "Export To Excel", "url" => Router::url(array("controller" => "users", "action" => "userAreasLists"))),
            array("type" => "add", 'title' => 'Add New', 'url' => Router::url(array("controller" => 'users', 'action' => 'addUserArea')))
        );
        $this->set('buttons', $buttons);
        $breadcrumbs = array(
            array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
            array("title" => "Users Areas", "url" => Router::url(array("controller" => "users", "action" => "userAreasLists"))),
        );
        $this->set('breadcrumbs', $breadcrumbs);
        $this->set('pagetitle', "Users Areas");
        // access permission
        $access_permission = false;
        if (isset($this->params['controller']) && ($this->params['controller'] == 'users') && isset($this->params['action']) && ($this->params['action'] == 'userAreasLists')) {
            // Check access permission for view user's area list
            if (parent::checkPermission('list_user_area')) {
                $access_permission = true;
            }
        }
        if ($access_permission) {
            $this->set('controller', 'users');
            $this->set('params', 'usersareas');
            
            //BOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            $area_based_access_condition = array();
            $user_id = $this->Auth->user('ou_id');
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
            
            //To show only the surveyor
            if($user_type_id == 8) {
                $area_based_access_condition[]['ou_id'] = $user_id;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 7) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
            }
            //To show the all surveyor and school head master 
            else if($user_type_id == 6) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_dise_code_id'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
            }
            //To show all users of the block
            else if($user_type_id == 4) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_block_id'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 4;
            }
            //To show all users of the district
            else if($user_type_id == 3) {
                if(isset($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $area_based_access_condition[]['OoscUserArea.oua_district_id'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                }
                $area_based_access_condition[]['ou_user_type_id !='] = 3;
                
                //Added code to access only one next lower level users as asked by J&K Team. Added by Arihant Jain on 19-Oct-2021 (PM ID: 125348)
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
            }
            //To show all users of the state
            else if($user_type_id == 2) {
                $area_based_access_condition[]['ou_user_type_id !='] = 1;
                $area_based_access_condition[]['ou_user_type_id !='] = 2;
                
                //Added code to access only one next lower level users as asked by J&K Team. Added by Arihant Jain on 19-Oct-2021 (PM ID: 125348)
                $area_based_access_condition[]['ou_user_type_id !='] = 4;
                $area_based_access_condition[]['ou_user_type_id !='] = 6;
                $area_based_access_condition[]['ou_user_type_id !='] = 7;
                $area_based_access_condition[]['ou_user_type_id !='] = 8;
            }
            
            $this->set('user_id', $user_id);
            $this->set('user_type_id', $user_type_id);
            $this->set('userAreaDetails', $userAreaDetails);            
            //EOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            
            //User Types List
            $user_type_details = $this->OoscUserType->getAll($user_type_id);
            $this->set('user_type_details', $user_type_details);
            
            $show_district_filter = true;
            $search = false;
            $user_area_search_details = array();
            $user_area_search_details['OoscUserArea'] = array(
                'search_term' => '',
                'district' => '',
                'block' => '',
                'cluster' => '',
                'panchayat' => '',
                'village' => ''
            );
            
            $district_details = $this->OoscDistrict->getAll();
            $this->set('district_details', $district_details);
            
            $this->set('show_district_filter', $show_district_filter);
            
            //BOC: Setting filter according to the user's area. To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            if (!$this->Session->check('user_area_list_search_details_conditions') || (isset($this->request->data['reset']) && $this->request->data['reset'] == '1')) {
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['filter'] = 1;
                        $this->request->data['search_term'] = '';
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['cluster'] = $userAreaDetails[0]['OoscUserArea']['oua_cluster_id'];
                        $this->request->data['panchayat'] = $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id'];
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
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
                    }
                }
            }
            //EOC: Setting filter according to the user's area. To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            
            $conditions = array();
            if (isset($this->request->data) && !empty($this->request->data)) {
                $post_data = $this->request->data;
                if (isset($post_data['filter']) && $post_data['filter'] == '1') {
                    $user_area_search_details['OoscUserArea'] = array(
                        'search_term' => isset($post_data['search_term']) ? $post_data['search_term'] : '',
                        'district' => isset($post_data['district']) ? $post_data['district'] : '',
                        'block' => isset($post_data['block']) ? $post_data['block'] : '',
                        'cluster' => isset($post_data['cluster']) ? $post_data['cluster'] : '',
                        'panchayat' => isset($post_data['panchayat']) ? $post_data['panchayat'] : '',
                        'village' => isset($post_data['village']) ? $post_data['village'] : ''
                    );
                    
                    //Conditions for Search Term
                    if (isset($post_data['search_term']) && $post_data['search_term'] != '') {
                        $search = true;
                        $conditions['OR'] = array(
                            'OoscUser.ou_user_first_name LIKE' => '%' . trim($post_data['search_term']) . '%',
                            'OoscUser.ou_user_last_name LIKE' => '%' . trim($post_data['search_term']) . '%'
                        );
                    }
                    
                    //Conditions for District
                    if (isset($post_data['district']) && !empty($post_data['district'])) {
                        $search = true;
                        $conditions['oua_district_id'] = $post_data['district'];
                    }
                    
                    //Conditions for Block
                    if (isset($post_data['block']) && !empty($post_data['block'])) {
                        $search = true;
                        $conditions['oua_block_id'] = $post_data['block'];
                    }
                    
                    //Conditions for Cluster
                    if (isset($post_data['cluster']) && !empty($post_data['cluster'])) {
                        $search = true;
                        $conditions['oua_cluster_id'] = $post_data['cluster'];
                    }
                    
                    //Conditions for Panchayat
                    if (isset($post_data['panchayat']) && !empty($post_data['panchayat'])) {
                        $search = true;
                        $conditions['oua_panchayat_id'] = $post_data['panchayat'];
                    }
                    
                    //Conditions for Village
                    if (isset($post_data['village']) && !empty($post_data['village'])) {
                        $search = true;
                        $conditions['oua_village_id'] = $post_data['village'];
                    }
                    
                    //Destroy session in case of new search
                    if ($this->Session->check('user_area_list_search_details')) {
                        $this->Session->delete('user_area_list_search_details');
                    }
                    if ($this->Session->check('user_area_list_search_details_conditions')) {
                        $this->Session->delete('user_area_list_search_details_conditions');
                    }
                } else if (isset($post_data['reset']) && $post_data['reset'] == '1') {
                    //Destroy session in case of new search
                    if ($this->Session->check('user_area_list_search_details')) {
                        $this->Session->delete('user_area_list_search_details');
                    }
                    if ($this->Session->check('user_area_list_search_details_conditions')) {
                        $this->Session->delete('user_area_list_search_details_conditions');
                    }
                }
            }
            
            //Merging the condition to add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)  
            $conditions[] = $area_based_access_condition;
            
            // If search is true then set session variable    
            if ($search) {
                $this->Session->write('user_area_list_search_details', $user_area_search_details);
                $this->Session->write('user_area_list_search_details_conditions', $conditions);
            }
            if ($this->Session->check('user_area_list_search_details_conditions')) {
                $this->paginate['conditions'] = $this->Session->read('user_area_list_search_details_conditions');
            } else if (!empty($conditions)) {
                $this->paginate['conditions'] = $conditions;
            }
            
            $this->paginate['order'] = array('oua_date_updated' => 'desc');
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'left',
                    'alias' => 'OoscUser',
                    'conditions' => array('OoscUser.ou_id = OoscUserArea.oua_user_id')
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'left',
                    'alias' => 'OoscDistrict',
                    'conditions' => array('OoscDistrict.od_id = OoscUserArea.oua_district_id')
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'left',
                    'alias' => 'OoscBlock',
                    'conditions' => array('OoscBlock.ob_id = OoscUserArea.oua_block_id')
                ),
                array(
                    'table' => 'oosc_clusters',
                    'type' => 'left',
                    'alias' => 'OoscCluster',
                    'conditions' => array('OoscCluster.oc_id = OoscUserArea.oua_cluster_id')
                ),
                array(
                    'table' => 'oosc_panchayats',
                    'type' => 'left',
                    'alias' => 'OoscPanchayat',
                    'conditions' => array('OoscPanchayat.op_id = OoscUserArea.oua_panchayat_id')
                ),
                array(
                    'table' => 'oosc_villages',
                    'type' => 'left',
                    'alias' => 'OoscVillage',
                    'conditions' => array('OoscVillage.ov_id = OoscUserArea.oua_village_id')
                ),
                //BOC: Added join to find the school name. By Akash Roshan On 17-November-2020 PM ID: 119820
                array(
                    'table' => 'oosc_dise_codes',
                    'type' => 'left',
                    'alias' => 'OoscDiseCode',
                    'conditions' => array('OoscUserArea.oua_dise_code_id = OoscDiseCode.odc_id'),
                ),
                //EOC: Added join to find the school name. By Akash Roshan On 17-November-2020 PM ID: 119820
            );
            //Set joins array if available
            if (isset($joins) && !empty($joins)) {
                $this->paginate['joins'] = $joins;
                //Added fields to find the school name.
                $this->paginate['fields'] = array('OoscUser.ou_user_first_name, OoscUser.ou_user_last_name, OoscUserArea.*, OoscDistrict.od_district_name, OoscBlock.ob_block_name, OoscCluster.oc_cluster_name, OoscPanchayat.op_panchayat_name, OoscVillage.ov_village_name, OoscDiseCode.odc_school_name, OoscDiseCode.odc_dise_code');
            }
            $this->Paginator->settings = $this->paginate;
            $query = $this->paginate('OoscUserArea');
            $results = $query;
            
            if ($this->Session->check('user_area_list_search_details')) {
                //Blocks
                if (isset($this->Session->read('user_area_list_search_details')['OoscUserArea']['district']) && !empty($this->Session->read('user_area_list_search_details')['OoscUserArea']['district'])) {
                    $block_details = $this->OoscBlock->getAll($this->Session->read('user_area_list_search_details')['OoscUserArea']['district']);
                    $this->set('block_details', $block_details);
                }
                //Clusters
                if (isset($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']) && !empty($this->Session->read('user_area_list_search_details')['OoscUserArea']['block'])) {
                    //$cluster_details = $this->OoscCluster->getAll($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']);
                    $cluster_details = $this->OoscDiseCode->getClustersByBlockThroughDisecodesDropDown($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']);
                    $this->set('cluster_details', $cluster_details);
                }
                //Panchayats
                if (isset($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']) && !empty($this->Session->read('user_area_list_search_details')['OoscUserArea']['block'])) {
                    //$panchayat_details = $this->OoscPanchayat->getPanchayatByClusterDropDown($this->Session->read('user_area_list_search_details')['OoscUserArea']['cluster']);
                    $panchayat_details = $this->OoscDiseCode->getPanchayatsByBlockThroughDisecodesDropDown($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']);
                    $this->set('panchayat_details', $panchayat_details);
                }
                //Villages
                if (isset($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']) && !empty($this->Session->read('user_area_list_search_details')['OoscUserArea']['block'])) {
                    //$village_details = $this->OoscVillage->getVillageByPanchayatDropDown($this->Session->read('user_area_list_search_details')['OoscUserArea']['panchayat']);
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($this->Session->read('user_area_list_search_details')['OoscUserArea']['block']);
                    $this->set('village_details', $village_details);
                }
                $this->set('user_area_search_details', $this->Session->read('user_area_list_search_details'));
                $this->set('filterOptions', base64_encode(json_encode($this->Session->read('user_area_list_search_details_conditions'))));
            } else {
                $this->set('filterOptions', base64_encode(json_encode($conditions)));
                $this->set('user_area_search_details', $user_area_search_details);
            }
            
            if (!empty($query) && count($query)>0) {
                // Set result in variable
                $this->set('results', $results);
            } else {
                $this->set('norecord', $this->Message->getMessage("1030", false));
            }
        } else {
            parent::showNoAccess();
        }
    }
    
    /**
     * Function to map areas with User
     */
    public function addUserArea() {
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Users Areas', 'url' => Router::url(array("controller" => 'users', 'action' => 'userAreasLists')))
        );
        $this->set('buttons', $buttons);

        // access permission
        $access_permission = false;
        
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            $breadcrumbs = array(
                array("title" => "Users Areas", "url" => Router::url(array("controller" => "users", "action" => "userAreasLists"))),
                array("title" => "Edit User Area", "url" => Router::url(array("controller" => "users", "action" => "addUserArea"))),
            );
            $this->set('breadcrumbs', $breadcrumbs);
            $this->set('pagetitle', "Edit User Area");
        } else {
            $breadcrumbs = array(
                array("title" => "Users Areas", "url" => Router::url(array("controller" => "users", "action" => "userAreasLists"))),
                array("title" => "Add User Area", "url" => Router::url(array("controller" => "users", "action" => "addUserArea"))),
            );
            $this->set('breadcrumbs', $breadcrumbs);
            $this->set('pagetitle', "Add User Area");
        }
        if (parent::checkPermission('map_user_area')) {
            $access_permission = true;
        }
        
        if ($access_permission) {
            
            // Get district details from DB table
            $district_details = $this->OoscDistrict->getDistrictList(1);
            $this->set('district_details', $district_details);
            
            //Code commented because now users are populated on basis of search (not added all users in dopdown on page load)
            //$user_details = $this->OoscUser->getAll();
            //$this->set('user_details', $user_details);
            
            if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
                // To Edit
                $user_area_details = $this->OoscUserArea->getUserAreasById($this->params->pass[1]);
                $this->set('user_area_details', $user_area_details);
                
                //Code commented because now users are populated on basis of search (not added all users in dopdown on page load)
                //$user_details = $this->OoscUser->getSingleUser($user_area_details['OoscUserArea']['oua_user_id']);
                //$this->set('user_details', $user_details);
			
                $userInfo = $this->OoscUser->getUser($user_area_details['OoscUserArea']['oua_user_id']);
                $this->set('userInfo', $userInfo);
                
                //Blocks
                if (isset($user_area_details['OoscUserArea']['oua_district_id']) && !empty($user_area_details['OoscUserArea']['oua_district_id'])) {
                    $block_details = $this->OoscBlock->getAll($user_area_details['OoscUserArea']['oua_district_id']);
                    $this->set('block_details', $block_details);
                }
                
                //Villages
                if (isset($user_area_details['OoscUserArea']['oua_block_id']) && !empty($user_area_details['OoscUserArea']['oua_block_id'])) {
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($user_area_details['OoscUserArea']['oua_block_id']);
                    $this->set('village_details', $village_details);
                }
                
                //Schools
                if (isset($user_area_details['OoscUserArea']['oua_village_id']) && !empty($user_area_details['OoscUserArea']['oua_village_id'])) {
                    $school_details = $this->OoscDiseCode->getSchoolsByVillageDropDown($user_area_details['OoscUserArea']['oua_village_id']);
                    $this->set('school_details', $school_details);
                }
            }
            
            if (isset($this->request->data) && !empty($this->request->data)) {
                
                $postData = $this->request->data['OoscUser'];
                
                //Made changes to save the cluster and panchayat same as in selected school for Surveyor and Planning Officer
                //Here the user type is fetched and if 
                $thisUserType = 0;
                if(isset($postData['user']) && $postData['user'] != ''){
                    $user_data = $this->OoscUser->getSingleUser($postData['user']);
                    if(!empty($user_data) && isset($user_data[0]['OoscUser']['ou_user_type_id'])){
                        $thisUserType = $user_data[0]['OoscUser']['ou_user_type_id'];
                        if($thisUserType == '7' || $thisUserType == '8'){
                            if(isset($postData['school']) && $postData['school'] != 0){
                                $school_details = $this->OoscDiseCode->getDiseCode($postData['school']);
                                if(!empty($school_details)){
                                    $clusterBySchool = $school_details['OoscDiseCode']['odc_cluster_id'];
                                    $panchayatBySchool = $school_details['OoscDiseCode']['odc_panchayat_id'];
                                }
                            }
                        }
                    }
                }
                
                //handle KRP and Shiksha sevak fields
                //Set block NULL for district officer.
                if (!isset($postData['block'])) {
                    $postData['block'] = NULL;
                }
                
                //Set Cluster NULL for KRP and same as in school for Surveyor and Planning Officer
                if($thisUserType == '7' || $thisUserType == '8'){
                    $postData['cluster'] = isset($clusterBySchool)? $clusterBySchool: NULL;    
                }else if (!isset($postData['cluster'])) {
                    $postData['cluster'] = NULL;
                }
                
                //Set Panchayat NULL for KRP and same as in school for Surveyor and Planning Officer
                if($thisUserType == '7' || $thisUserType == '8'){
                    $postData['panchayat'] = isset($panchayatBySchool)? $panchayatBySchool: NULL;
                }else if (!isset($postData['panchayat'])) {
                    $postData['panchayat'] = NULL;
                }
                
                //Set Village NULL for KRP
                if (!isset($postData['village'])) {
                    $postData['village'] = NULL;
                }
                
                //Set Habitation NULL for KRP
                if (!isset($postData['habitation'])) {
                    $postData['habitation'] = NULL;
                }
                
                //Set School blank because except the surveyor and planned school will not be mapped.
                if (!isset($postData['school'])) {
                    $postData['school'] = 0;
                }else if(isset($postData['school']) && $postData['school'] == ''){
                    $postData['school'] = 0;
                }
                
                //Commented by Arihant Jain as multiple teachers can be created for one school so username will have to be entered.
                //BOC: Made changes to fetch the user-type and to add validation for the school for surveyor. By Akash Roshan On 18-November-2020 PM ID: 119820
                //$userDatails = $this->OoscUser->getUser($postData['user']);
                //$is_surveyor_user = false;
                //$dise_code = '';
                //if(count($userDatails) > 0 && $userDatails['OoscUser']['ou_user_type_id'] == 8) {
                //    $is_surveyor_user  = true;
                //    //Fetching the school dise code by the id. so that we can update the username by dise-code for the surveyor
                //    $school_details = $this->OoscDiseCode->getDiseCode($postData['school']);
                //    if(count($school_details) > 0) {
                //        $dise_code = $school_details['OoscDiseCode']['odc_dise_code'];
                //    }
                //}
                //EOC: Made changes to fetch the user-type. By Akash Roshan On 18-November-2020 PM ID: 119820
                
                $checkUserAreaExist = $this->OoscUserArea->checkUserAreaExist($postData['user'], $postData['district_id'], $postData['block'], $postData['cluster'], $postData['panchayat'], $postData['village'], $postData['habitation']);

                $error = true;
                
                if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
                    //Update Details
                    if ($this->OoscUserArea->updateUserAreaDetails($this->params->pass[1], $postData['user'], htmlentities($postData['district_id']), htmlentities($postData['block']), htmlentities($postData['cluster']), htmlentities($postData['panchayat']), htmlentities($postData['village']), htmlentities($postData['habitation']), htmlentities($postData['school']))) {
                        $error = false;
                    }
                } else {
                    if (isset($checkUserAreaExist['OoscUserArea']['oua_id']) && !empty($checkUserAreaExist['OoscUserArea']['oua_id']))  {
                        //Update Details
                        if ($this->OoscUserArea->updateUserAreaDetails($checkUserAreaExist['OoscUserArea']['oua_id'], htmlentities($postData['user']), htmlentities($postData['district_id']), htmlentities($postData['block']), htmlentities($postData['cluster']), htmlentities($postData['panchayat']), htmlentities($postData['village']), htmlentities($postData['habitation']), htmlentities($postData['school']))) {
                            $error = false;
                        }
                    } else {
                        //Insert Details
                        if ($this->OoscUserArea->insertUserAreaDetails(htmlentities($postData['user']), htmlentities($postData['district_id']), htmlentities($postData['block']), htmlentities($postData['cluster']), htmlentities($postData['panchayat']), htmlentities($postData['village']), htmlentities($postData['habitation']), htmlentities($postData['school']))) {
                            $error = false;
                        }
                    }
                }
                
                if (!$error) {
                    
                    //Commented by Arihant Jain as multiple teachers can be created for one school so username will have to be entered.
                    ////Added code to update the dise code in the username for the surveyor user.
                    //if($is_surveyor_user && $dise_code != '') {
                    //    //Update the dise code as username in the users table for the surveyor.
                    //    $this->OoscUser->updateDiseCodeSurveyor($postData['user'], $dise_code);
                    //}
                    
                    //Success Message
                    //Audit Log Entry
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Areas mapped successfully.', json_encode($this->request->data), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1081", false), "success");
                    // Redirect to user listing page 
                    $this->redirect("userAreasLists");
                } else {
                    //Error Message
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Areas could not be mapped successfully.', json_encode($this->request->data), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1081", false), "danger");
                }
            }else{
                
                //BOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
                $user_id = $this->Auth->user('ou_id');
                $user_type_id = $this->Auth->user('ou_user_type_id');
                $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
                $this->set('user_id', $user_id);
                $this->set('user_type_id', $user_type_id);
                $this->set('userAreaDetails', $userAreaDetails);
                //EOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
                
                //BOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
                if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                    //Adding filter of the district of surveyor and planning officer.
                    if(in_array($user_type_id, array('7', '8'))) {
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                        $this->request->data['school'] = $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'];
                    }
                    //Monitor and Cluster Officer filters
                    else if(in_array($user_type_id, array('5', '6'))) {
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = $userAreaDetails[0]['OoscUserArea']['oua_village_id'];
                        $this->request->data['school'] = '';
                    }
                    //Block Officer filters
                    else if($user_type_id == '4') {
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = $userAreaDetails[0]['OoscUserArea']['oua_block_id'];
                        $this->request->data['village'] = '';
                        $this->request->data['school'] = '';
                    }
                    //District Officer filters
                    else if($user_type_id == '3') {
                        $this->request->data['district'] = $userAreaDetails[0]['OoscUserArea']['oua_district_id'];
                        $this->request->data['block'] = '';
                        $this->request->data['village'] = '';
                        $this->request->data['school'] = '';
                    }
                }
                
                //Blocks
                if (isset($userAreaDetails[0]['OoscUserArea']['oua_district_id']) && !empty($userAreaDetails[0]['OoscUserArea']['oua_district_id'])) {
                    $block_details = $this->OoscBlock->getAll($userAreaDetails[0]['OoscUserArea']['oua_district_id']);
                    $this->set('block_details', $block_details);
                }
                
                //Villages
                if (isset($userAreaDetails[0]['OoscUserArea']['oua_block_id']) && !empty($userAreaDetails[0]['OoscUserArea']['oua_block_id'])) {
                    $village_details = $this->OoscVillage->getVillageByBlockDropDown($userAreaDetails[0]['OoscUserArea']['oua_block_id']);
                    $this->set('village_details', $village_details);
                }
                
                //Schools
                if (isset($userAreaDetails[0]['OoscUserArea']['oua_village_id']) && !empty($userAreaDetails[0]['OoscUserArea']['oua_village_id'])) {
                    $school_details = $this->OoscDiseCode->getSchoolsByVillageDropDown($userAreaDetails[0]['OoscUserArea']['oua_village_id']);
                    $this->set('school_details', $school_details);
                }
                //EOC: To add the area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            }
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to add user
    public function addUser() {
        $buttons = array(
            array('type' => 'list', 'title' => 'List All Users', 'url' => Router::url(array("controller" => 'users', 'action' => 'lists')))
        );
        $this->set('buttons', $buttons);

        // access permission
        $access_permission = false;
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            $breadcrumbs = array(
                array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
                array("title" => "Edit User", "url" => Router::url(array("controller" => "users", "action" => "addUser", 'edit', $this->params->pass[1]))),
            );
            $this->set('breadcrumbs', $breadcrumbs);
            $this->set('pagetitle', "Edit User");
            if (parent::checkPermission('edit_user')) {
                $access_permission = true;
            }
        } else {
            $breadcrumbs = array(
                array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
                array("title" => "Add User", "url" => Router::url(array("controller" => "users", "action" => "addUser"))),
            );
            $this->set('breadcrumbs', $breadcrumbs);
            $this->set('pagetitle', "Add User");
            if (parent::checkPermission('add_user')) {
                $access_permission = true;
            }
        }

        if ($access_permission) {
            if (isset($this->params->pass[1])) {
                $redirect_url = base64_decode($this->params->pass[1]);
            }
            // User Type Details
            //To fetch the roles on basis of area based access by Arihant Jain on 27-Sep-2021 (PM ID: 124804)
            $user_id = $this->Auth->user('ou_id');
            $user_type_id = $this->Auth->user('ou_user_type_id');
            $user_type_details = $this->OoscUserType->getAll($user_type_id);
            $this->set('user_type_details', $user_type_details);
            
            // User exists error
            $user_email_error = '';
            $user_name_error = '';
            $user_code_error = '';

            if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
                // To Edit
                $user_details = $this->OoscUser->getUser($this->params->pass[1]);
                
                $edit = true;
                $this->set('edit_page', 1);
            } else {
                // Check for create admin
                if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
                    // Get all user type from DB table.
                    $user_types = $this->OoscUserType->getAll($user_type_id);
                    
                    // Set user type in variable
                    $this->set('user_types', $user_types);
                }
                $this->set('edit_page', null);
                $edit = false;

                $user_details = array();
                $user_details['OoscUser'] = array(
                    'ou_user_type_id' => '',
                    'ou_user_first_name' => '',
                    'ou_user_last_name' => '',
                    'ou_user_name' => '',
                    'ou_user_unique_code' => '',
                    'ou_email_id' => '',
                    'ou_password' => '',
                    'ou_user_contact_no' => '',
                    'ou_date_added' => '',
                );
            }
            
            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                
                // Extract the post data
                extract($this->request->data);
                
                // Save data in to variable from request
                $user_type_id = $OoscUser['user_type'];
                $user_first_name = $OoscUser['first_name'];
                $user_last_name = $OoscUser['last_name'];
                //Made changes to store the username if not found. By Akash Roshan On 17-November-2020 PM ID: 119820
                //$username = isset($OoscUser['username']) ? $OoscUser['username'] : NULL;
                $username = $OoscUser['username'];
                $unique_code = isset($OoscUser['unique_code']) && $OoscUser['unique_code'] != '' ? $OoscUser['unique_code']: NULL;
                $email = $OoscUser['email'];
                $password = isset($OoscUser['password'])?$OoscUser['password']:'';
                $contact_no = isset($OoscUser['contact_no']) && !empty($OoscUser['contact_no']) ? $OoscUser['contact_no'] : NULL;
                
                // User details
                $user_details = array();
                $user_details['OoscUser'] = array(
                    'ou_user_type_id' => $user_type_id,
                    'ou_user_first_name' => ucwords(htmlentities($user_first_name)),
                    'ou_user_last_name' => ucwords(htmlentities($user_last_name)),
                    'ou_user_name' => htmlentities($username),
                    'ou_user_unique_code' => !empty(htmlentities($unique_code)) ? htmlentities($unique_code) : NULL,
                    'ou_email_id' => !empty(htmlentities($email)) ? htmlentities($email) : NULL,
                    'ou_password' => Security::hash($password, 'blowfish', false),
                    'ou_user_contact_no' => htmlentities($contact_no),
                    'ou_date_added' => date("Y-m-d H:i:s")
                );
                $validated = true;
                // Check unique validation 
                if ($edit) {
                    $user_id = (int) $this->params->pass[1];
                    // Record count to check username exist during adding user.
                    if (isset($email) && !empty($email)) {
                        $record_count = $this->OoscUser->find('count', array('conditions' => array('ou_email_id' => $email, 'ou_id !=' => (int) $user_id)));
                    }
                    $record_count1 = $this->OoscUser->find('count', array('conditions' => array('ou_user_name' => $username, 'ou_id !=' => (int) $user_id)));
                    
                    if($unique_code != '' && $unique_code != NULL){
                    $record_count2 = $this->OoscUser->find('count', array('conditions' => array('ou_user_unique_code' => $unique_code, 'ou_id !=' => (int) $user_id)));
                    }
                } else {
                    // Record count to check email id and username exist during adding user.
                    if (isset($email) && !empty($email)) {
                        $record_count = $this->OoscUser->find('count', array('conditions' => array('ou_email_id' => $email)));
                    }
                    
                    //Commented by Arihant Jain as multiple teachers can be created for one school so username will have to be entered.
                    //BOC: Made changes to not validate the username while adding new surveyor. As username will updated by the "User Area" module by the schoold code. By Akash Roshan On 17-November-2020 PM ID: 119820
                    //if($user_type_id == '8') {
                    //    $record_count1 = 0;
                    //}
                    //EOC: Made changes to not validate the username while adding new surveyor. As username will updated by the "User Area" module by the schoold code. By Akash Roshan On 17-November-2020 PM ID: 119820
                    //else {
                    //    $record_count1 = $this->OoscUser->find('count', array('conditions' => array('ou_user_name' => $username)));
                    //}
                    
                    $record_count1 = $this->OoscUser->find('count', array('conditions' => array('ou_user_name' => $username)));
                    
                    if($unique_code != '' && $unique_code != NULL){
                    $record_count2 = $this->OoscUser->find('count', array('conditions' => array('ou_user_unique_code' => $unique_code)));
                }
                }

                if (isset($record_count) && $record_count > 0) {
                    // Get user email exist error message from DB table .
                    $user_email_error = $this->Message->getMessage("1078", false);
                    $validated = false;
                }
                if (isset($record_count1) && $record_count1 > 0) {
                    // Get username exist error message from DB table .
                    $user_name_error = $this->Message->getMessage("1079", false);
                    $validated = false;
                }
                if (isset($record_count2) && $record_count2 > 0) {
                    // Get user exist error message from DB table .
                    $user_code_error = $this->Message->getMessage("1080", false);
                    $validated = false;
                }
                if ($validated) {
                    if ($edit) {
                        // To edit User
                        $this->OoscUser->id = (int) $this->params->pass[1];
                        if (empty($password) || $password == '') {
                            unset($user_details['OoscUser']['ou_password']);
                        }
                        unset($user_details['OoscUser']['ou_date_added']);
                    } else {
                        //Set the default password status and reset token as so that after first login, user have to reset the password. Added by Arihant Jain on 29-Sep-2021 (PM ID: 124804)
                        $user_details['OoscUser']['ou_reset_password_token'] = parent::resetPasswordTokenGenerator();
                        $user_details['OoscUser']['ou_default_password_status'] = 1;
                        
                        // To add user 
                        $this->OoscUser->create();
                    }
                    if ($this->OoscUser->save($user_details)) {
                        // Get last insered id 
                        $user_id = $this->OoscUser->id;
                        if($edit){
                            $user_id = isset($this->params->pass[1]) && !empty($this->params->pass[1]) ? $this->params->pass[1]:'' ;
                        }
                        
                        //Map User with selected Areas
                        
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'New User added.', json_encode($user_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1132", false), "success");
                            // Redirect to user listing page 
                            $this->redirect("lists");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User updated.', json_encode($user_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1131", false), "success");
                            // Redirect to user listin page
                            $this->redirect("lists");
                        }                        
                    } else {
                        if (!$edit) {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Couldn\'t be added', json_encode($user_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1076", false), "danger");
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Couldn\'t be updated.', json_encode($user_details), NULL, NULL);
                            $this->_flash($this->Message->getMessage("1077", false), "danger");
                        }
                    }
                } else {
                    if (!$edit) {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Couldn\'t be added', json_encode($user_details), NULL, NULL);
                    } else {
                        //Audit Log Entry
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Couldn\'t be updated.', json_encode($user_details), NULL, NULL);
                    }
                }
            }
            // Set User details in variable
            $this->set('user_details', $user_details);
            // Set user email exist error
            $this->set('user_email_error', $user_email_error);
            // Set user name error
            $this->set('user_name_error', $user_name_error);
            // Set admin user error
            $this->set('user_code_error', $user_code_error);
        } else {
            // No access permission
            parent::showNoAccess();
        }
    }

    // Function to change status of user
    public function status() {
        // Access permission variable
        $access_permission = false;
        // To check for params value set in url
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && isset($this->params->pass[1]) && $this->params->pass[0] != '' && $this->params->pass[1] != '' && $this->params->pass[2] != '') {
            if ($this->params->pass[0] == 'user') {
                // Check permission to update status of user.
                if (parent::checkPermission('edit_user')) {
                    $access_permission = true;
                }
            }
            
        }
        if ($access_permission) {
            // Check for user
            if ($this->params->pass[0] == 'user') {
                if ($this->OoscUser->updateAll(
                                array('ou_status' => (int) $this->params->pass[2]), array('ou_id' => (int) $this->params->pass[1])
                        )) {
                    //Audit Log Entry
                    if ($this->params->pass[2]) {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'User (User ID - ' . $this->params->pass[2] . ') Enabled.', NULL, NULL);
                    } else {
                        parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Updated', 'User (User ID - ' . $this->params->pass[1] . ') Disabled.', NULL, NULL);
                    }
                    $this->_flash($this->Message->getMessage("1075", false), "success");
                } else {
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'User Couldn\'t be updated', $this->params->pass[0], NULL, NULL);
                    $this->_flash($this->Message->getMessage("1077", false), "danger");
                }
                // Redirect to user list page
                $this->redirect(array('action' => 'lists'));
            }
            
        } else {
            // No access permission
            parent::showNoAccess();
        }
        die;
    }
    
    public function editPermissions() {
        // access permission
        $access_permission = true;
        // List all user types button
        $buttons = array(
            array('type' => 'list', 'title' => 'List All User Type', 'url' => Router::url(array("controller" => 'users', 'action' => 'userTypeList')))
        );
        // Set button in variable
        $this->set('buttons', $buttons);
        // To check for edit page
        if (isset($this->params->pass[0]) && isset($this->params->pass[1]) && $this->params->pass[0] == 'edit' && !empty($this->params->pass[1])) {
            // Breadcumbs
            $breadcrumbs = array(
                array("title" => "Users", "url" => Router::url(array("controller" => "users", "action" => "lists"))),
                array("title" => "User Type", "url" => Router::url(array("controller" => "users", "action" => "userTypeList"))),
                array("title" => "Edit Permissions", "url" => Router::url(array("controller" => "users", "action" => "editPermissions"))),
            );
            // Get permissions from DB Table for particular user
            $user_permission = $this->OoscUserPermission->getPermissionsbyUserType($this->params->pass[1]);
            // Set user permission in variable
            $this->set('user_permission', $user_permission);
            // Set pagetitle in variable
            $this->set('pagetitle', "Edit Permissions");
            // Set user type in variable
            $this->set('user_type_id', $this->params->pass[1]);
            // Edit variable set true to implement updating functionality 
            $edit = true;
        }
        // Set breadcumbs in variable
        $this->set('breadcrumbs', $breadcrumbs);
        // Check Permission to set permission
        if (parent::checkPermission('set_permission')) {
            // User permission details 
            $user_permission_details = array();
            $user_permission_details['OoscUserPermission'] = array(
                'oup_user_type_id' => '',
                'oup_permission_id' => ''
            );
            // User, User type error variables
            $user_error = '';
            $user_type_id = '';
            //Get All User Types
            $query = $this->OoscUserType->getAll();
            $this->set('user_typer_details', $query);

            //Get All Permissions Group
            $accessPermissionGroups = $this->OoscAccessPermission->getAllGroup();
            // Accesspermission list
            $accessPermissionsList = array();
            if (isset($accessPermissionGroups) && !empty($accessPermissionGroups)) {
                $this->set('accessPermissionGroups', $accessPermissionGroups);
                foreach ($accessPermissionGroups as $accessPermissionGroup) {
                    //Get All Access Permissions
                    $accessPermissions = $this->OoscAccessPermission->getAllbyGroup($accessPermissionGroup['OoscAccessPermission']['oap_group']);
                    if (isset($accessPermissions) && !empty($accessPermissions)) {
                        foreach ($accessPermissions as $accessPermission) {
                            $accessPermissionsList[$accessPermissionGroup['OoscAccessPermission']['oap_group']][] = array(
                                'id' => $accessPermission['OoscAccessPermission']['oap_id'],
                                'name' => $accessPermission['OoscAccessPermission']['oap_access_permission']
                            );
                        }
                    }
                }
            }
            //debug($accessPermissionsList);die;
            $this->set('accessPermissionsList', $accessPermissionsList);

            //Get All User Permissions based on User Type

            $userPermissions = $this->OoscUserPermission->getPermissionsbyUserType($this->params->pass[1]);
            $this->set('userPermissions', $userPermissions);
            $user_permission_details = array();
            $user_permission_details['OoscUserPermission'] = array(
                'oup_user_type_id' => $this->params->pass[1]
            );

            $user_permission_details['OoscUserPermission']['permissions'] = array();
            $user_permission_ids = array();
            if (count($userPermissions) > 0) {
                foreach ($userPermissions as $userPermission) {
                    $user_permission_ids[] = $userPermission['OoscUserPermission']['oup_permission_id'];
                }
                $user_permission_details['OoscUserPermission']['permissions'] = $user_permission_ids;
            }

            // To check request data 
            if (isset($this->request->data) && !empty($this->request->data)) {
                // Save data into variable from request
                $user_type_id = $this->request->data['OoscUserPermission']['user_type'];
                if (isset($this->request->data['permissions'])) {
                    $permissions = $this->request->data['permissions'];
                } else {
                    $permissions = null;
                }
                
                $permissionUpdated = false;
                $permissions_list = '';
                if (isset($permissions) && !empty($permissions) && count($permissions) > 0) {
                    $permissions_list = implode(",", $permissions);
                }
                $this->OoscUserPermission->deleteAll(
                        array('oup_user_type_id' => (int) $user_type_id, 'oup_permission_id NOT' => $permissions_list)
                );
                //Data prepared for Audit Log
                $audit_log_data = array();
                $audit_log_data['OoscUserPermission'] = array(
                    'oup_user_type_id' => (int) $user_type_id,
                    'oup_permission_id' => $permissions_list
                );

                if (isset($permissions) && !empty($permissions) && count($permissions) > 0) {
                    foreach ($permissions as $permission) {
                        $permission_count = $this->OoscUserPermission->find('count', array(
                            'conditions' => array(
                                'oup_permission_id' => (int) $permission,
                                'oup_user_type_id' => (int) $user_type_id
                            )
                                )
                        );
                        if ($permission_count > 0) {
                            //Do Nothing
                        } else {
                            $data = array();
                            $data['OoscUserPermission'] = array(
                                'oup_user_type_id' => (int) $user_type_id,
                                'oup_permission_id' => (int) $permission
                            );
                            $this->OoscUserPermission->create();
                            if ($this->OoscUserPermission->save($data)) {
                                $permissionUpdated = true;
                            }
                        }
                    }
                }
                // If all unselected permissions.
                if (isset($user_type_id)) {
                    $permissionUpdated = true;
                }
                
                if ($permissionUpdated) {
                    //Audit Log Entry
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Permissions updated for User Type.', json_encode($audit_log_data), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1036", false), "success");
                    // Redirect to user type list
                    $this->redirect("userTypeList");
                } else {
                    //Audit Log Entry
                    parent::AuditLog($this->Auth->user('ou_id'), $this->Auth->user('ou_user_name'), $this->Auth->user('OoscUserType')['out_user_type'], 'Permissions couldn\'t for User Type.', json_encode($audit_log_data), NULL, NULL);
                    $this->_flash($this->Message->getMessage("1037", false), "danger");
                    // Redirect to user type list
                    $this->redirect("userTypeList");
                }
                $user_permission_details['OoscUserPermission'] = array(
                    'oup_user_type_id' => $this->params->pass[1],
                    'permissions' => isset($permissions) ? $permissions : ''
                );
            }
            // Set user permission details in variable
            $this->set('user_permission_details', $user_permission_details);
            
            //Get No record message
            $this->set('norecord', $this->Message->getMessage("1030", false));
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
            
            $output = '';
            //Check Scheduled Jobs of Export
            $checkJob = $this->OoscExportJob->find("first", array(
                'conditions' => array('oej_export_entity' => $type, 'oej_status !=' => '3')
                    )
            );

            $fileName = "oosc_" . $type . "_" . strtotime(date("d-M-Y H:i:s")) . ".xlsx";

            if (file_exists(Configure::read('EXPORT_EXCEL_PATH') . $fileName)) {
                unlink(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
            }

            if ($quick_report == '1') {
                //Total Records Limit
                $limit = Configure::read('QUICK_EXPORT_ITERATION_LIMIT');
                // create new empty worksheet and set default font
                $this->PhpExcel->createWorksheet();
                if ($type == 'users') {
                    //Get Users List from DB Table
                    $query = $this->OoscUser->getAllforQuickExport($filter_options, $limit);
                    $users = $query;
                    
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Name')),
                        array('label' => __('Username')),
                        array('label' => __('Email')),
                        array('label' => __('Employee ID')),
                        array('label' => __('Contact No.')),
                        array('label' => __('User Type')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($users) && count($users) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($users as $user) {
                            $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                $user['OoscUser']['ou_user_first_name'] . ' ' . $user['OoscUser']['ou_user_last_name'],
                                $user['OoscUser']['ou_user_name'],
                                isset($user['OoscUser']['ou_email_id']) && !empty($user['OoscUser']['ou_email_id']) ? $user['OoscUser']['ou_email_id'] : 'NA',   
                                $user['OoscUser']['ou_user_unique_code'],
                                isset($user['OoscUser']['ou_user_contact_no']) && !empty($user['OoscUser']['ou_user_contact_no']) ? $user['OoscUser']['ou_user_contact_no'] : 'NA',   
                                $user['OoscUserType']['out_user_type'],
                                ($user['OoscUser']['ou_status'] == '1') ? 'Enabled' : 'Disabled',
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($user['OoscUser']['ou_date_added'])) . '##DateFormat',
                            ));
                            $record_counter++; 
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Users List exported into excel.';
                    }
                } else if ($type == 'users_type') {
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('User Type')),
                        array('label' => __('Added/Updated On')),
                    );
                     // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    //Get All user type from DB Table
                    $users_type = $this->OoscUserType->getAllforQuickExport($filter_options, $limit);
                    if (!empty($users_type) && count($users_type) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($users_type as $users_type) {
                           $this->PhpExcel->addTableRow(array(
                                $record_counter,
                                $users_type['OoscUserType']['out_user_type'],
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($users_type['OoscUserType']['out_date_added'])) . '##DateFormat',
                            ));
                            $record_counter++;
                        }
                    //Audit Log Entry
                    $audit_log_message = 'User Types exported into excel.';
                    }
                } else if ($type == 'usersareas') {
                    //Get Users List from DB Table
                    $query = $this->OoscUserArea->getAllforQuickExport($filter_options, $limit);
                    $users = $query;
                    
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Name')),
                        array('label' => __('District')),
                        array('label' => __('Zone')),
                        array('label' => __('Cluster')),
                        array('label' => __('Panchayat/Municipal')),
                        array('label' => __('Village/Ward')),
                        array('label' => __('Habitation')),
                        array('label' => __('School')),
                        array('label' => __('UDise Code')),
                        array('label' => __('Date Added/Updated'))
                    );
                    
                    // add heading with different font and bold text
                    $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));

                    if (!empty($users) && count($users) > 0) {
                        $export = true;
                        $record_counter = 1;
                        foreach ($users as $user) {
                            $this->PhpExcel->addTableRow(array(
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
                                PHPExcel_Shared_Date::PHPToExcel(strtotime($user['OoscUserArea']['oua_date_added'])) . '##DateFormat',
                            ));
                            $record_counter++; 
                        }
                        //Audit Log Entry
                        $audit_log_message = 'Users Areas List exported into excel.';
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
     * Function to get Excel Export Status via Ajax Request
     */
    public function excelExportStatus() {
        $entity = '';
        if (isset($this->params->pass[0]) && !empty($this->params->pass[0])) {
            $entity = $this->params->pass[0];   
        }        
        if (!empty($entity)) {
            if($this->Auth->user('ou_id')) {
                $user_id = $this->Auth->user('ou_id');
            }
            //Get Last request of users list export
            $exportRequest = $this->OoscExportJob->find('first', array('conditions' => array('oej_user_id' => (int)$user_id,'oej_export_entity' => $entity), 'order' => array('oej_id DESC')));
            
            if (isset($exportRequest) && !empty($exportRequest)) {
                if ($exportRequest['OoscExportJob']['oej_status'] != '3') {
                    
                    //Get Total Records to be exported
                    //Job is in Progress
                    if (!empty($exportRequest['OoscExportJob']['oej_file_name'])) {
                        $totalRows = $exportRequest['OoscExportJob']['oej_index'];                        
                        if ($totalRows > 1) {
                            echo $totalRows = $totalRows - 1;
                            //echo $totalRows . ' out of ' . $allRows;
                        } else {
                            echo 'running';
                        }
                    } else {
                        echo 'pending';
                    }
                } else {
                    //Job Completed
                    echo 'done';
                }
            }
        }
        die;
    }
    /**
     * BOC: function users_on_search_term
     * Detail: This function to handle the ajax request when admin search user name on the user dropdown
     * These changes are made becuase in first time load of all users, it was taking time while creating user area
     * These changes are done by Arihant Jain on 29-August-2020
     */
    public function users_on_search_term() {
		$response = array(
            'total_count' => 0,
            'items' => array()
        );
        if(isset($_GET['search']) && $_GET['search'] != ''){
            //Call the model function on the searched term so that related users can be fetched
            $user_details = $this->OoscUser->getUserBySearch($_GET['search']);
            if(!empty($user_details)){
				$response['total_count'] = count($user_details);
                foreach($user_details as $user){
                    //Keeping all users in the 
					$response['items'][] = array(
						'id' => $user['OoscUser']['ou_id'],
						'name' => $user['OoscUser']['ou_user_first_name'] . ' ' . $user['OoscUser']['ou_user_last_name'] . '('.$user['OoscUser']['ou_user_unique_code'].') - ' . $user['OoscUserType']['out_user_type']
					);
                }
            }
        }
        
        echo json_encode($response);die;
    }
    /** 
     * EOC: function users_on_search_term
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: schoolAllocatedOtherSurveyor
     * Purpose: This function will ensure that school will not mapped to multiple surveyor users.
     * RETURN VALUES:
     *   Count of surveyor users for which same school has assigned
     * CALLED FROM:
     *   1. \app\View\Users\add_user_area.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 18-November-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function schoolAllocatedOtherSurveyor() {
        $return_result = '';
        if (isset($this->request->data['user_id']) && !empty($this->request->data['user_id']) && isset($this->request->data['dise_code_id']) && !empty($this->request->data['dise_code_id'])) {
            $user_id = $this->request->data['user_id'];
            $dise_code_id = $this->request->data['dise_code_id'];
            
            //Calling function to check that discode allocated to any other user or not.
            $allocated_to_other = $this->OoscDiseCode->schoolAllocatedOtherSurveyor($user_id, $dise_code_id);
            if($allocated_to_other > 0) {
                $return_result = $allocated_to_other;
            }
        }
        echo $return_result;
        die();
    }
    /* End:
     * Function Name: schoolAllocatedOtherSurveyor
     * PM ID: 119820
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: resetPasswordRequestByAdmin
     * Purpose: This function is to reset the password.
     * RETURN VALUES:
     *   N/A
     * CALLED FROM:
     *   1. 
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 27-Sep-2021
     * PM ID: 124804
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
    */
    public function resetPasswordRequestByAdmin(){
        
        if(isset($this->params->pass[0]) && $this->params->pass[0] == 'resetByAdmin' && isset($this->params->pass[1]) && $this->params->pass[1] != ''){
            
            $user_id = $this->params->pass[1];
            $userDetails = $this->OoscUser->getUser($user_id);
            if(isset($userDetails) && !empty($userDetails)){
                
                if(isset($userDetails['OoscUserType']['out_id']) && ($userDetails['OoscUserType']['out_id'] == 2 || $userDetails['OoscUserType']['out_id'] == 3 || $userDetails['OoscUserType']['out_id'] == 4 || $userDetails['OoscUserType']['out_id'] == 6)){
                    
                    if(isset($userDetails['OoscUser']['ou_email_id']) && $userDetails['OoscUser']['ou_email_id'] != ''){
                        
                        $resetPasswordToken = rand(100000000000000, 9999999999999999);
                        
                        if ($this->OoscUser->updateAll(
                            array('ou_reset_password_token' => "'".$resetPasswordToken."'"),
                            array('ou_id' => (int)$user_id)
                        )) {
                            //reset Password Email to sent
                            $resetEmailData = array(
                                'user_first_name' => $userDetails['OoscUser']['ou_user_first_name'],
                                'user_name' => $userDetails['OoscUser']['ou_user_name'],
                                'reset_password_url' => Configure::read('SITE_URL') . "users/resetPassword/" . $resetPasswordToken,
                            );
                            $resetEmailSubject = 'TALAASH - Reset Password';
                            $resetEmailTo = trim($userDetails['OoscUser']['ou_email_id']);
                            $resetEmailCc = '';
                            $resetEmailTemplate = 'reset_password';
                            parent::sendMail($resetEmailTo, $resetEmailCc, $resetEmailSubject, $resetEmailData, $resetEmailTemplate, 'smtp', 'html', array());
                            
                            //Audit Log Entry
                            parent::AuditLog($user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Reset Password Email Sent By Admin.', NULL, NULL, NULL, NULL, $user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                            parent::_flash($this->Message->getMessage("1193", false), 'success');
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Failed to sending Reset Password Email by Admin.', NULL, NULL, NULL, NULL, $user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                            parent::_flash($this->Message->getMessage("1192", false), 'error');
                        }
                        $this->redirect(array("action" => "lists"));
                        
                    }else{
                        //error - user should have email while it is not here
                        parent::_flash($this->Message->getMessage("1191", false), 'error');
                        $this->redirect(array("action" => "lists"));
                    }
                }else if(isset($userDetails['OoscUserType']['out_id']) && ($userDetails['OoscUserType']['out_id'] == 8 || $userDetails['OoscUserType']['out_id'] == 7)){
                    if(isset($userDetails['OoscUserArea']['oua_dise_code_id']) && $userDetails['OoscUserArea']['oua_dise_code_id'] != ''){
                        
                        $disecodeOfUser = $this->OoscDiseCode->getDiseCode($userDetails['OoscUserArea']['oua_dise_code_id']);
                        $password = Security::hash($disecodeOfUser['OoscDiseCode']['odc_dise_code'], 'blowfish', false);
                        
                        $resetPasswordToken = rand(100000000000000, 9999999999999999);
                        if ($this->OoscUser->updateAll(
                            array('ou_password' => "'".$password."'", 'ou_default_password_status' => 1, 'ou_reset_password_token' => "'".$resetPasswordToken."'"),
                            array('ou_id' => (int)$user_id)
                        )) {
                            
                            if(isset($userDetails['OoscUser']['ou_email_id']) && $userDetails['OoscUser']['ou_email_id'] != ''){
                                //reset Password Email to sent
                                $resetEmailData = array(
                                    'user_first_name' => $userDetails['OoscUser']['ou_user_first_name'],
                                    'user_name' => $userDetails['OoscUser']['ou_user_name']
                                );
                                $resetEmailSubject = 'TALAASH - Password set to Default Password';
                                $resetEmailTo = trim($userDetails['OoscUser']['ou_email_id']);
                                $resetEmailCc = '';
                                $resetEmailTemplate = 'set_default_password';
                                parent::sendMail($resetEmailTo, $resetEmailCc, $resetEmailSubject, $resetEmailData, $resetEmailTemplate, 'smtp', 'html', array());
                            }
                            
                            //Audit Log Entry
                            parent::AuditLog($user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Password Reset By Admin.', NULL, NULL, NULL, NULL, $user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                            parent::_flash($this->Message->getMessage("1195", false), 'success');
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Failed to Reset Password by Admin.', NULL, NULL, NULL, NULL, $user_id, $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                            parent::_flash($this->Message->getMessage("1096", false), 'error');
                        }
                        $this->redirect(array("action" => "lists"));
                    }else{
                        //error - user is not mapped with area
                        parent::_flash($this->Message->getMessage("1190", false), 'error');
                        $this->redirect(array("action" => "lists"));
                    }
                }
                
            }else{
                //error - user does not exist
                parent::_flash($this->Message->getMessage("1003", false), 'error');
                $this->redirect(array("action" => "lists"));
            }
        }else{
            $this->redirect(array("action" => "lists"));
        }
        die;
    }
    /* End:
     * Function Name: resetPasswordRequestByAdmin
     * PM ID: 124804
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: resetPassword
     * Purpose: This function is to reset the password.
     * RETURN VALUES:
     *   N/A
     * CALLED FROM:
     *   1. 
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 27-Sep-2021
     * PM ID: 124804
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
    */
    public function resetPassword(){
        
        if(isset($this->params->pass[0]) && isset($this->params->pass[0]) != ''){
            
            $checkIfTokenExistForUser = $this->OoscUser->getUserByResetPasswordToken(trim($this->params->pass[0]));
            if(!(isset($checkIfTokenExistForUser) && !empty($checkIfTokenExistForUser))){ //Condition if token not exist
                $this->set('link_error_status', 'true');
                $this->set('link_error_status', $this->Message->getMessage("2006", false));
            }else if(isset($this->request->data['OoscUser'])){
                $resetPasswordToken = isset($this->params->pass[0])? $this->params->pass[0]: '';
                $resetPasswordUserName = isset($this->request->data['OoscUser']['ou_user_name'])? $this->request->data['OoscUser']['ou_user_name']: '';
                $resetPasswordPassword = isset($this->request->data['OoscUser']['ou_password'])? $this->request->data['OoscUser']['ou_password']: '';
                
                //Check if entered user name exist or not
                $resetPasswordUsers = $this->OoscUser->getUserByUserName($resetPasswordUserName);
                if (isset($resetPasswordUsers) && !empty($resetPasswordUsers)) {
                    //Check if token from URL and token for user match
                    if(isset($resetPasswordUsers['OoscUser']['ou_reset_password_token']) && $resetPasswordUsers['OoscUser']['ou_reset_password_token'] == $resetPasswordToken){

                        $password = Security::hash($resetPasswordPassword, 'blowfish', false);
                        if ($this->OoscUser->updateAll(
                            array('ou_password' => "'".$password."'", 'ou_default_password_status' => 0, 'ou_reset_password_token' => NULL),
                            array('ou_id' => (int)$resetPasswordUsers['OoscUser']['ou_id'])
                        )) {
                            //Audit Log Entry
                            parent::AuditLog($resetPasswordUsers['OoscUser']['ou_id'], $resetPasswordUsers['OoscUser']['ou_user_name'], $resetPasswordUsers['OoscUserType']['out_user_type'], 'Password Reset By Front End User.', NULL, NULL, NULL, NULL, $resetPasswordUsers['OoscUser']['ou_id'], $resetPasswordUsers['OoscUser']['ou_user_name'], $resetPasswordUsers['OoscUserType']['out_user_type']);
                            $this->Session->destroy();
                            $this->Session->write('Auth.redirect', '/dashboards/home');//Redirect to dashboard page so that reset password page could not open again
                            parent::_flash($this->Message->getMessage("1196", false), 'success'); //Success - Password Reset Successfully
                            $this->redirect(array("action" => "login"));
                        } else {
                            //Audit Log Entry
                            parent::AuditLog($resetPasswordUsers['OoscUser']['ou_id'], $resetPasswordUsers['OoscUser']['ou_user_name'], $resetPasswordUsers['OoscUserType']['out_user_type'], 'Failed to Reset Password by Front End User.', NULL, NULL, NULL, NULL, $resetPasswordUsers['OoscUser']['ou_id'], $resetPasswordUsers['OoscUser']['ou_user_name'], $resetPasswordUsers['OoscUserType']['out_user_type']);
                            parent::_flash($this->Message->getMessage("1192", false), 'error'); //error - Password could not be Reset. Please try later
                            $this->redirect(array("action" => "resetPassword", $resetPasswordToken));
                        }
                    }else{
                        parent::_flash($this->Message->getMessage("1197", false), 'error'); //error - reset password link has been expired
                        $this->redirect(array("action" => "resetPassword", $resetPasswordToken));
                    }
                }else{
                    parent::_flash($this->Message->getMessage("1110", false), 'error'); //error - UserName Does Not Exist
                    $this->redirect(array("action" => "resetPassword", $resetPasswordToken));
                }
            }
        }else{
            $this->set('link_error_status', 'true');
            $this->set('link_error_status', $this->Message->getMessage("2006", false));
        }
        $this->layout = "reset_password_layout";
    }
    /* End:
     * Function Name: resetPassword
     * PM ID: 124804
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: forgotPassword
     * Purpose: This function is to implement the forgot password funcvtionality.
     * RETURN VALUES:
     *   N/A
     * CALLED FROM:
     *   1. 
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 29-Sep-2021
     * PM ID: 124804
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
    */
    public function forgetPassword(){
        
        if(isset($this->request->data['OoscUser'])){
            
            $forgotPasswordUserName = isset($this->request->data['OoscUser']['ou_user_name'])? $this->request->data['OoscUser']['ou_user_name']: '';
            
            //Check if entered user name exist or not
            $forgotPasswordUsers = $this->OoscUser->getUserByUserName($forgotPasswordUserName);
            if (isset($forgotPasswordUsers) && !empty($forgotPasswordUsers)) {
                
                $forgotPasswordEmailAddress = isset($forgotPasswordUsers['OoscUser']['ou_email_id'])? $forgotPasswordUsers['OoscUser']['ou_email_id']: '';
                
                if($forgotPasswordEmailAddress != ''){
                            
                    $forgotPasswordToken = rand(100000000000000, 9999999999999999);
                        
                    if ($this->OoscUser->updateAll(
                        array('ou_reset_password_token' => "'".$forgotPasswordToken."'"),
                        array('ou_id' => (int)$forgotPasswordUsers['OoscUser']['ou_id'])
                    )) {
                        //reset Password Email to sent
                        $forgotPasswordEmailData = array(
                            'user_first_name' => $forgotPasswordUsers['OoscUser']['ou_user_first_name'],
                            'user_name' => $forgotPasswordUsers['OoscUser']['ou_user_name'],
                            'reset_password_url' => Configure::read('SITE_URL') . "users/resetPassword/" . $forgotPasswordToken,
                        );
                        $forgotPasswordEmailSubject = 'TALAASH - Reset Password';
                        $forgotPasswordEmailTo = trim($forgotPasswordUsers['OoscUser']['ou_email_id']);
                        $forgotPasswordEmailCc = '';
                        $forgotPasswordEmailTemplate = 'reset_password';
                        parent::sendMail($forgotPasswordEmailTo, $forgotPasswordEmailCc, $forgotPasswordEmailSubject, $forgotPasswordEmailData, $forgotPasswordEmailTemplate, 'smtp', 'html', array());
                        
                        //Audit Log Entry
                        parent::AuditLog($forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type'], 'Reset Password Email Request Completed.', NULL, NULL, NULL, NULL, $forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type']);
                        $success_message = $this->Message->getMessage("1193", false).' to '. parent::maskEmailAddress($forgotPasswordUsers['OoscUser']['ou_email_id']);
                        parent::_flash($success_message, 'success');
                    } else {
                        //Audit Log Entry
                        parent::AuditLog($forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type'], 'Failed to sending Reset Password Email Requested by User.', NULL, NULL, NULL, NULL, $forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type']);
                        parent::_flash($this->Message->getMessage("1192", false), 'error');
                    }
                    $this->redirect(array("action" => "forgetPassword"));
                    
                }else{
                    parent::_flash($this->Message->getMessage("1198", false), 'error'); //Error - Email does not exist, ask your upper level officer to reset to default password.
                    $this->redirect(array("action" => "forgetPassword"));   
                }
            }else{
                parent::_flash($this->Message->getMessage("1110", false), 'error'); //error - UserName Does Not Exist
                $this->redirect(array("action" => "forgetPassword"));
            }
        }
        $this->layout = "forgot_password_layout";
    }
    /* End:
     * Function Name: forgotPassword
     * PM ID: 124804
     */
    
}
?>
