<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Controller', 'Controller');

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		http://book.cakephp.org/2.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller {
    
    // Models uses
    public $uses = array('OoscChildByReporterTempDetails', 'OoscDistrict', 'OoscBlock', 'OoscVillage','OoscExportJob');
        
    public $components = array(
        'Auth' => array(
            'loginRedirect' => array(
                'controller' => 'dashboards',
                'action' => 'home'
            ),
            'logoutRedirect' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'authenticate' => array(
                'Form' => array(
                    'userModel' => 'OoscUser',
                    'fields' => array(
                        'username' => 'ou_user_name', 'password' => 'ou_password'
                    ),
                    'passwordHasher' => 'Blowfish',
                    'scope' => array('OoscUser.ou_status' => 1)
                )
            )
        ),
        'DebugKit.Toolbar', 'Flash', 'Session', 'Paginator', 'Message', 'PhpExcel', 'RequestHandler');
    public $paginate = array('limit' => 10);
    public $helpers = array('PhpExcel', 'MyForm');
    
    public function initialize() {
        parent::initialize();
    }
    
    public function beforeFilter() {
        $this->Auth->allow('createChildPdf');
        //Get All User permissions - Call only once after each login
        $userPermissionsKeys = array();

        if (!$this->Session->check('userPermissions') && $this->Auth->user('ou_id')) {
            $loggedUser = $this->Auth->user();
            //Import user permission Model & Create Model Object
            App::import("model", "OoscUserPermission");
            $this->OoscUserPermission = new OoscUserPermission();
            $userPermissions = $this->OoscUserPermission->find('all', array(
                    'conditions' => array('oup_user_type_id' => (int) $loggedUser['OoscUserType']['out_id'])
                )
            );
            if (isset($userPermissions) && !empty($userPermissions)) {
                foreach ($userPermissions as $userPermission) {
                    $userPermissionsKeys['permission_id'][] = $userPermission['OoscAccessPermission']['oap_id'];
                    $userPermissionsKeys['permission_key'][] = $userPermission['OoscAccessPermission']['oap_permission_key'];
                    $userPermissionsKeys['permission'][] = $userPermission['OoscAccessPermission']['oap_access_permission'];
                }
            }
            //Set userPermissions 
            $this->Session->write('userPermissions', $userPermissionsKeys);
            //Set Table List Count
            $this->Session->write('tableListCount', $this->paginate['limit']);
        }

        if ($this->Auth->user('ou_id')) {
            $loggedUser = $this->Auth->user();
            $this->set("loggedUser", $loggedUser);
            
            //Set Table List Count
            if (isset($this->params['named']['listCount']) && !empty($this->params['named']['listCount'])) {
                //Set Table List Count
                $this->Session->write('tableListCount', $this->params['named']['listCount']);
            }
            if ($this->Session->check('tableListCount')) {
                $this->paginate['limit'] = $this->Session->read('tableListCount');
                $this->Paginator->settings = $this->paginate;
            } else {
                $this->Paginator->settings = $this->paginate;
            }
            
            /*
             * Get recent 5 notifications to show
             */
            //Import Notification model and create object
            App::import("model", "OoscNotificationAlert");
            $this->OoscNotificationAlert = new OoscNotificationAlert();

            $notificationCount = 5;
            $recentNotifications = $this->OoscNotificationAlert->getRecentNotifications($notificationCount, $this->Auth->user('ou_id'));
            $this->set('recentNotifications', $recentNotifications);

            //Get Total notification Count Unread
            $notificationCount = $this->OoscNotificationAlert->getCount(0, $this->Auth->user('ou_id'));
            $this->set('notificationCount', $notificationCount);
            /*
             * End Notification
             */
			 
			//Get Pages Created in Design Layout section - added by Harsh Agarwal on 21-Apr-2021 to list in Sidebar
			App::import("model", "PageLayout");
            $this->PageLayout = new PageLayout();
			
			$pageLayouts = $this->PageLayout->getPageLayoutOfLevel(1); //1 is Admin Level - Right now we have fixed level defined as Admin Level
			$this->set('pageLayouts', $pageLayouts);
			//End - Get Pages Created in Design Layout section
        }
    }
    
    public function beforeRender() {
        $this->set('pageURL', $this->here);
        $startRecord = 1;
        if (isset($this->params['named']['page']) && !empty($this->params['named']['page'])) {
            $startRecord = ($this->params['named']['page'] - 1) * $this->Paginator->settings['limit'] + 1;
        }
        $this->set('startRecord', $startRecord);
    }
    
    public function afterRender() {
        //Delete session of Flash message
	if ($this->Session->check('message')) {
	    $this->Session->delete('message');
	}
	if ($this->Session->check('message_type')) {
            $this->Session->delete('message_type');
	}
    }
    
    /*
     * Function check User Access Permission
     */

    protected function checkPermission($permission_key = '') {
        $allowed = $this->Session->read('userPermissions');
        if (isset($allowed['permission_key'])) {
            if (in_array($permission_key, $allowed['permission_key'])) {
                return true;
            }
        }
        //BOC: code added by Saurav Choudhary (saurav.chaudhary@velsof.com)
        //if not login, redirect to login page
        elseif(!$this->Auth->user()){
            $this->redirect($this->Auth->logout());
        }
        //EOC: code added by Saurav Choudhary (saurav.chaudhary@velsof.com)
        return false;
    }

    /*
     * Function to show No Access Page to User if no permission
     */

    protected function showNoAccess() {
        $this->render('/Errors/no_permission');
    }
    
    protected function AuditLog($user_id, $user_name, $user_type, $action_heading, $action_details = NULL, $entity_id = NULL) {

        //Import Audit Log Model & Create Model Object
        App::import("model", "OoscAuditLog");
        $this->OoscAuditLog = new OoscAuditLog();

        //Initiate DB Table Insertion
        $this->OoscAuditLog->create();
        //Preparing data for DB Table
        $audittraildata = array();
        $audittraildata["OoscAuditLog"]["oal_user_id"] = $user_id;
        $audittraildata["OoscAuditLog"]["oal_user_name"] = $user_name;
        $audittraildata["OoscAuditLog"]["oal_user_type"] = $user_type;
        $audittraildata["OoscAuditLog"]["oal_action_heading"] = $action_heading;
        $audittraildata["OoscAuditLog"]["oal_action_details"] = $action_details;
        $audittraildata["OoscAuditLog"]["oal_entity_id"] = $entity_id;
        $audittraildata["OoscAuditLog"]["oal_user_ip_address"] = $this->getRealIpAddr();
        $audittraildata["OoscAuditLog"]["oal_date_added"] = date("Y-m-d H:i:s");

        //Save Data into DB Table
        $this->OoscAuditLog->save($audittraildata);
    }

    /*
     * Function definition to show flash messages on screen
     */
    protected function _flash($message, $type = 'message', $pnotify = true) {
        $this->Session->write('pnotify', $pnotify);
        if ($pnotify) {
            $this->Session->write('message', $message);
            $this->Session->write('message_type', $type);
        } else {
            $message = '<div class="alert alert-'.$type.' fade in"><a href="#" class="close" data-dismiss="alert">×</a>' . $message . '</div>';
            $this->Session->setFlash($message, 'default', array(), 'Message.flash');
        }
    }

    protected function scheduleExportJob($type = '', $filterOptions = '') {
        if (isset($type) && !empty($type)) {
            //Import Audit Log Model & Create Model Object
            App::import("model", "OoscExportJob");
            $this->OoscExportJob = new OoscExportJob();
            
            if($this->Auth->user("ou_id")) {
                $user_id = $this->Auth->user("ou_id");
            }
            
            $checkJob = $this->OoscExportJob->find("count", array(
                    'conditions' => array('oej_export_entity' => $type, 'oej_user_id' => (int) $user_id, 'oej_status' => '1')
                )
            );
            if ($checkJob == 0) {
                $this->OoscExportJob->create();
                $data['OoscExportJob'] = array(
                    'oej_user_id' => $user_id,
                    'oej_export_entity' => $type,
                    'oej_filter_options' => base64_decode($filterOptions),
                    'oej_date_added' => date("Y-m-d H:i:s")
                );
                if ($this->OoscExportJob->Save($data)) {
                    return $this->OoscExportJob->getLastInsertID();
                }
            } else {
                return '1';
            }
        }
        die;
    }
    
    /**
     * Funtion to write log for Mobile App API calls
     */
    public function logAppRequest($request, $response) {

        $logfile = fopen(WWW_ROOT . "files/api_logs/".date("Y-m-d")."_oosc_App.log", "a+");
        
        $postParams = array();
        $post_params = $this->request->data;
        if (isset($post_params)) {
            foreach ($post_params as $key => $value) {
                $postParams[$key] = $value;
            }
        }
        $getParams = array();
        $get_params = $this->request->query;
        if (isset($get_params)) {
            foreach ($get_params as $key => $value) {
                $getParams[$key] = $value;
            }
		}
		
		$requestHeaders = apache_request_headers();
		
        $message = date("Y-m-d H:i:s") . "	" . $request . "	" . $_SERVER["REMOTE_ADDR"] . "	" . $_SERVER["REQUEST_URI"] . "	" . json_encode($getParams) . "	" . json_encode($postParams) . " " . json_encode($requestHeaders) . "	" . $response . "\n";
        fwrite($logfile, $message);
        fclose($logfile);
    }
    
    /**
     * Funtion to write log for Evidhya User APIs
     */
    public function logEvidhyaApiRequestResponse($type, $logrequestdata, $logresponsedata, $logfilepath = '') {
        if(!empty($logfilepath) && $logfilepath != ''){
            $logfile = fopen($logfilepath, "a+");
        }else{
            $logfile = fopen(WWW_ROOT . "files/api_logs/".date("Y-m-d")."_evidhya_api.log", "a+");
        }
        $message = '-----Start-------'. "\n".$type . "\n". $logrequestdata . "\n". $logresponsedata . "\n"."-------End--------"."\n"."\n";
        fwrite($logfile, $message);
        fclose($logfile);
    }
    
    /**
     * Funtion to write log for Evidhya Udise Update/Create
     */
    public function logEvidhyaDisecodeProcess($logDisecodeData, $logDisecodeFilePath = '') {
        if(!empty($logDisecodeFilePath) && $logDisecodeFilePath != ''){
            $logfile = fopen($logDisecodeFilePath, "a+");
        }else{
            $logfile = fopen(WWW_ROOT . "files/api_logs/".date("Y-m-d")."_evidhya_api.log", "a+");
        }
        $message = '-----Start-------'. "\n". $logDisecodeData . "\n"."-------End--------"."\n"."\n";
        fwrite($logfile, $message);
        fclose($logfile);
    }
    
    /*
     * Function definition to get IP Address
     */
    public function getRealIpAddr() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {   //check ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {   //to check ip is pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
    
    protected function writeIntoExcel($type, $fileName, $data, $entity, $excelType = 1) {
        // create new empty worksheet and set default font
        $this->PhpExcel->createWorksheet();
        
        if (isset($type) && $type == 'header') {
            //Excel file Header
            Switch ($entity) {
                case 'users':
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
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'users_type':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('User Type')),
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'usersareas':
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
                        array('label' => __('Date Added/Updated')),
                    );
                    break;
                case 'districts':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('District Name')),
                        array('label' => __('District ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'zones':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Zone Name')),
                        array('label' => __('Zone ID')),
                        array('label' => __('District Name')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'cdblocks':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('CD Block Name')),
                        array('label' => __('CDBlock ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'assemblies':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Assembly Name')),
                        array('label' => __('Assembly ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On')),
                    );
                    break;
                case 'clusters':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Cluster Name')),
                        array('label' => __('Cluster ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    break;
                case 'panchayats':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Panchayat/Municipal Name')),
                        array('label' => __('Panchayat/Municipal ID')),
                        array('label' => __('Status')),
                        array('label' => __('Added/Updated On'))
                    );
                    break;
                case 'villages':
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
                    break;
                case 'habitations':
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
                    break;
                case 'disecodes':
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
                    break;
                case 'languages':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Language Name')),
                        array('label' => __('Status')),
                        array('label' => __('Added On')),
                    );
                    break;
                case 'households':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Household Code')),
                        array('label' => __('Household Head')),
                        array('label' => __('District')),
                        array('label' => __('Zone')),
                        array('label' => __('Cluster')),
                        array('label' => __('Panchayat/Municipal')),
                        array('label' => __('Village/Ward')),
                        array('label' => __('Habitation')),
                        array('label' => __('Household Gender')),
                        array('label' => __('Marital Status')),
                        array('label' => __('Religion')),
                        array('label' => __('Social Group')),
                        array('label' => __('Main Occupation')),
                        array('label' => __('Is in BPL?')),
                        array('label' => __('Total Members')),
                        array('label' => __('Male Members')),
                        array('label' => __('Female Members')),
                        array('label' => __('Transgender Members')),
                        array('label' => __('Age: 3-5+ Members')),
                        array('label' => __('Age: 6-10+ Members')),
                        array('label' => __('Age: 11-13+ Members')),
                        array('label' => __('Age: 14-15+ Members')),
                        array('label' => __('Age: 16-17+ Members')),
                        array('label' => __('Age: 18+ Members')),
                        array('label' => __('Surveyor')),
                        array('label' => __('Survey Date')),
                        array('label' => __('Survey Year')),
                        array('label' => __('Approval Status')),
                        array('label' => __('Added On'))
                    );
                    break;
                case 'children':
                    //Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Registration ID')),
                        array('label' => __('Household Code')),                        
                        array('label' => __('Child S.No.')),                        
                        array('label' => __('Child Name')),
                        array('label' => __('Father Name')),
                        array('label' => __('Mother Name')),
                        array('label' => __('District Name')),
                        array('label' => __('Zone Name')),
                        array('label' => __('Cluster')),
                        array('label' => __('Panchayat/Municipal')), 
                        array('label' => __('Village/Ward')),
                        array('label' => __('Habitation')), 
                        array('label' => __('DOB')),
                        array('label' => __('Age')),
                        array('label' => __('Gender')),
                        array('label' => __('Marital Status')),
                        array('label' => __('Is Child Disabled?')),
                        array('label' => __('Education Status')),
                        array('label' => __('Enrolled/Dropped-Out Class')),
                        array('label' => __('Enrolled Institute')),
                        array('label' => __('Approval Status')),
                        array('label' => __('Surveyor')),
                        array('label' => __('Added On')),
                    );
                    break;
                case 'villagesDashboard':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                        array('label' => __('Village Name')),
                        array('label' => __('Habitation (Surveyed)')),
                        array('label' => __('Habitation (Survey Pending)')),
                        array('label' => __('OOSC Identified')),
                        array('label' => __('OOSC Planned')),
                        array('label' => __('OOSC Enrolled')),
                        array('label' => __('OOSC Monitored'))
                    );
					break;
                //BOC #115166 neeraj.kumar@velsof.com 30-Sep-2019 Full export changes for monitoring page
                case 'childrenMonitoring':
                    // Table heading
                    $tableHeader = array(
                        array('label' => __('S.No.')),
                    );
//                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Shiksha Sevak / KRP name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Form Id');                    
//                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'KRP Name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District Name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block Name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'School Name');                    
//                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'School Udise Code');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Panchayat Name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Habitation');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Coaching Center');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Monitoring Date');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Prayer Practice');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Play Activity');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'TLM Availability');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Latitude');                   
//                    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Longitude');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Child Name');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Class');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Attendance');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Language');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Math');
//                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column
//                    $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Is Child Disabled?');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Added On');
                    break;
            }            
            // add heading with different font and bold text
            $this->PhpExcel->addTableHeader($tableHeader, array('bold' => true));
            //creating excel sheet using PhpExcel Vendor
            $this->PhpExcel->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);            
        }
        
        //Write data into Excel File
        if (isset($type) && $type == 'data') {
            if (!empty($data)) {
                    Switch ($entity) {
                        case 'users':
                            foreach ($data as $user) {
                                $this->PhpExcel->addTableRow(array(
                                    $user[0],
                                    $user[1],
                                    $user[2],
                                    $user[3],
                                    $user[4],
                                    $user[5],
                                    $user[6],
                                    $user[7],
                                    $user[8],
                                ));
                            }
                            break;
                        case 'users_type':
                            foreach ($data as $usertype) {
                                $this->PhpExcel->addTableRow(array(
                                    $usertype[0],
                                    $usertype[1],
                                    $usertype[2],
                                ));
                            }
                            break;
                        case 'usersareas':
                            foreach ($data as $userarea) {
                                $this->PhpExcel->addTableRow(array(
                                    $userarea[0],
                                    $userarea[1],
                                    $userarea[2],
                                    $userarea[3],
                                    $userarea[4],
                                    $userarea[5],
                                    $userarea[6],
                                    $userarea[7],
                                    $userarea[8],
                                    $userarea[9],
                                    $userarea[10],
                                ));
                            }
                            break;
                        case 'districts':
                            foreach ($data as $district) {
                                $this->PhpExcel->addTableRow(array(
                                    $district[0],
                                    $district[1],
                                    $district[2],
                                    $district[3],
                                    $district[4],
                                ));
                            }
                            break;
                        case 'cdblocks':
                            foreach ($data as $cdblock) {
                                $this->PhpExcel->addTableRow(array(
                                    $cdblock[0],
                                    $cdblock[1],
                                    $cdblock[2],
                                    $cdblock[3],
                                    $cdblock[4],
                                ));
                            }
                            break;
                        case 'zones':
                            foreach ($data as $block) {
                                $this->PhpExcel->addTableRow(array(
                                    $block[0],
                                    $block[1],
                                    $block[2],
                                    $block[3],
                                    $block[4],
                                    $block[5],
                                ));
                            }
                            break;
                        case 'assemblies':
                            foreach ($data as $assembly) {
                                $this->PhpExcel->addTableRow(array(
                                    $assembly[0],
                                    $assembly[1],
                                    $assembly[2],
                                    $assembly[3],
                                    $assembly[4],
                                ));
                            }
                            break;
                        case 'clusters':
                            foreach ($data as $cluster) {
                                $this->PhpExcel->addTableRow(array(
                                    $cluster[0],
                                    $cluster[1],
                                    $cluster[2],
                                    $cluster[3],
                                    $cluster[4],
                                ));
                            }
                            break;
                        case 'panchayats':
                            foreach ($data as $panchayat) {
                                $this->PhpExcel->addTableRow(array(
                                    $panchayat[0],
                                    $panchayat[1],
                                    $panchayat[2],
                                    $panchayat[3],
                                    $panchayat[4],
                                ));
                            }
                            break;
                        case 'villages':
                            foreach ($data as $village) {
                                $this->PhpExcel->addTableRow(array(
                                    $village[0],
                                    $village[1],
                                    $village[2],
                                    $village[3],
                                    $village[4],
                                    $village[5],
                                    $village[6],
                                ));
                            }
                            break;
                        case 'habitations':
                            foreach ($data as $habitation) {
                                $this->PhpExcel->addTableRow(array(
                                    $habitation[0],
                                    $habitation[1],
                                    $habitation[2],
                                    $habitation[3],
                                    $habitation[4],
                                    $habitation[5],
                                    $habitation[6],
                                    $habitation[7],
                                ));
                            }
                            break;
                        case 'disecodes':
                            foreach ($data as $disecode) {
                                $this->PhpExcel->addTableRow(array(
                                    $disecode[0],
                                    $disecode[1],
                                    $disecode[2],
                                    $disecode[3],
                                    $disecode[4],
                                    $disecode[5],
                                    $disecode[6],
                                    $disecode[7],
                                    $disecode[8],
                                    $disecode[9],
                                    $disecode[10],
                                    $disecode[11],
                                    $disecode[12],
                                ));
                            }
                            break;
                        case 'languages':
                            foreach ($data as $language) {
                                $this->PhpExcel->addTableRow(array(
                                    $language[0],
                                    $language[1],
                                    $language[2],
                                    $language[3],
                                ));
                            }
                            break;
                        case 'households':
                            foreach ($data as $households) {
                                $this->PhpExcel->addTableRow(array(
                                    $households[0],
                                    $households[1],
                                    $households[2],
                                    $households[3],
                                    $households[4],
                                    $households[5],
                                    $households[6],
                                    $households[7],
                                    $households[8],
                                    $households[9],
                                    $households[10],
                                    $households[11],
                                    $households[12],
                                    $households[13],
                                    $households[14],
                                    $households[15],
                                    $households[16],
                                    $households[17],
                                    $households[18],
                                    $households[19],
                                    $households[20],
                                    $households[21],
                                    $households[22],
                                    $households[23],
                                    $households[24],
                                    $households[25],
                                    $households[26],
                                    $households[27],
                                    $households[28],
                                    $households[29],
                                ));
                            }
                            break;
                        case 'children':
                            foreach ($data as $children) {
                                $this->PhpExcel->addTableRow(array(
                                    $children[0],
                                    $children[1],
                                    $children[2],
                                    $children[3],
                                    $children[4],
                                    $children[5],
                                    $children[6],
                                    $children[7],
                                    $children[8],
                                    $children[9],
                                    $children[10],
                                    $children[11],
                                    $children[12],
                                    $children[13],
                                    $children[14],
                                    $children[15],
                                    $children[16],
                                    $children[17],
                                    $children[18],
                                    $children[19],
                                    $children[20],
                                    $children[21],
                                    $children[22],
                                    $children[23],
                                ));
                            }
                            break;
						case 'villagesDashboard':
                            foreach ($data as $village) {
                                $this->PhpExcel->addTableRow(array(
                                    $village[0],
                                    $village[1],
                                    $village[2],
                                    $village[3],
                                    $village[4],
                                    $village[5],
                                    $village[6],
                                    $village[7],
                                ));
                            }
                            break;
                    }
                //creating excel sheet using PhpExcel Vendor
                $this->PhpExcel->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                }
            }
        }
    
    /**
     * Function to send notification to user for Full Export
     */
    protected function sendFullExportNotification($user, $entity, $lastIndex, $totalCount, $fileName, $auditLogMsg, $download_link, $updateID) {
        //Import Audit Log Model & Create Model Object
        App::import("model", "OoscExportJob");
        $this->OoscExportJob = new OoscExportJob();

        if (!empty($entity) && !empty($fileName)) {
            if ($lastIndex != '') {
                if ($lastIndex >= $totalCount) {
                    $this->OoscExportJob->updateAll(
                            array('oej_file_name' => "'" . $fileName . "'", 'oej_index' => $totalCount, 'oej_status' => '3'), array('oej_id' => (int) $updateID)
                    );
                    //cause a 61 seconds delay in sending notification so that the chunk csv can be converted to xlsx file meanwhile. By Saurav Choudhary on 28-Dec-2021
                    sleep(61);
                    //Send Notification
                    $this->sendNotification('1001', 'User', $user['OoscUser']['ou_id'], 'default', $download_link, $download_link, $auditLogMsg);
                    
                    if ($auditLogMsg != '') {
                        $this->AuditLog($user['OoscUser']['ou_id'], $user['OoscUser']['ou_user_name'], $user['OoscUserType']['out_user_type'], $auditLogMsg, NULL, NULL, NULL, NULL, $user['OoscUser']['ou_id'], $user['OoscUser']['ou_user_name'], $user['OoscUserType']['out_user_type']);
                    }
                } else {
                    $this->OoscExportJob->updateAll(
                            array('oej_file_name' => "'" . $fileName . "'", 'oej_index' => $lastIndex, 'oej_status' => '2'), array('oej_id' => (int) $updateID)
                    );
                }
            }
        }
    }
    
    /*
     * Function definition to get Notification type and content and take action accordingly
     * @param int $code
     * @param string $sendToType (team/user)
     * @param int $sendTo
     */
   
    protected function sendNotification($code, $sendToType = NULL, $sendTo, $emailTemplate = 'default', $redirectURL = '', $param = '', $auditLogMsg = '') {
        //Import Notification Model & Create Model Object
        App::import("model", "OoscNotification");
        $this->OoscNotification = new OoscNotification();

        if (isset($code) && !empty($code)) {
            //Get notification details
            $notification = $this->OoscNotification->getNotification($code);
            if (!empty($notification)) {
                //If notification is system notification
                if ($notification['OoscNotification']['on_notification_type'] == '1') {
                    $users = $this->getUserNotificationID($sendToType, $sendTo);
                    if ($users) {
                        //Save notification in database to show in notification bar of user panel
                        if ($this->saveNotification($code, $users, $redirectURL, $param, $auditLogMsg)) {
                            return true;
                        }
                    }
                }
            }
        }
    }

    /*
     * Function definition to save notification alerts in database for display
     */

    protected function saveNotification($code, $users, $redirectURL, $param, $auditLogMsg = '') {
        if (isset($code) && !empty($code)) {
            if (isset($users) && !empty($users)) {
                //Import Notification Model & Create Model Object
                App::import("model", "OoscNotification");
                $this->OoscNotification = new OoscNotification();

                //Import Notification Alert Model & Create Model Object
                App::import("model", "OoscNotificationAlert");
                $this->OoscNotificationAlert = new OoscNotificationAlert();

                if(isset($auditLogMsg) && $auditLogMsg != ''){
                    $auditLogArray = explode('<a', $auditLogMsg);
                    if(!empty($auditLogArray)){
                        $auditLogMsg = $auditLogArray[0];
                    }
                }

                //Get notification content
                $notification = $this->OoscNotification->getNotification($code);
                if (!empty($notification)) {
                    foreach ($users as $user) {
                        $data = array();
                        $data['OoscNotificationAlert'] = array(
                            'ona_user_id' => $user['ou_id'],
                            'ona_notification_content' => $auditLogMsg." ".sprintf($notification['OoscNotification']['on_notification_content'], $param),
                            'ona_redirect_url' => $redirectURL,
                            'ona_date_added' => date("Y-m-d H:i:s"),
                            'ona_is_important' => $notification['OoscNotification']['on_is_important']
                        );
                        $this->OoscNotificationAlert->create();
                        $this->OoscNotificationAlert->save($data);
                    }
                    return true;
                }
            }
        }
        return false;
    }
    
    /*
     * Function definition to get user IDs based on Notification type
     * @params string $sendToType
     * @params int $sendTo
     */

    protected function getUserNotificationID($sendToType, $sendTo) {
        if (isset($sendToType) && !empty($sendToType)) {
            if (isset($sendTo) && !empty($sendTo)) {
                switch ($sendToType) {
                    case "User":
                        $userList = array();
                        //Import Team User Model & Create Model Object
                        App::import("model", "OoscUser");
                        $this->OoscUser = new OoscUser();

                        //Get Team Users
                        $user = $this->OoscUser->getUser($sendTo);
                        if (!empty($user)) {
                            $userList[] = $user['OoscUser'];
                            return $userList;
                        }
                        break;
                }
            }
        }
        return false;
    }
    
    protected function sendMail($to, $cc = '', $subject, $data, $template = 'custom_email', $config = 'smtp', $type = "html", $attachments = array(), $headers = array()) {
        App::uses('CakeEmail', 'Network/Email');

        /**
         * Changes added to add email in Email Repository - Done by Harsh on 24-Jul-2018
         * Change request has been raised on 29-Jun-2018 - Point 8
         */

        $Email = new CakeEmail();
        $Email->config($config);
        if (isset($to)) {
            $Email->to($to);
        }
        if (isset($cc) && !empty($cc)) {
            $Email->cc($cc);
        }
        $Email->subject($subject);        
        $Email->template($template, null);
        $Email->viewVars(compact('data'));
        $Email->emailFormat($type); // because we like to send pretty mail
        //Headers included in email being sent to the recipients
        if (isset($headers) && !empty($headers)) {
            $Email->setHeaders($headers);
        }

        if (count($attachments) > 0) {
            $Email->addAttachments($attachments);
        }
        try {
            $Email->send();
            $response = $Email->readReceipt();
            $this->set('smtp_error', implode(",", $response));
            if (count($response) > 0) {
                return implode(",", $response);
            } else {
                return true;
            }
        } catch (SocketException $e) {
            $this->set('smtp_error', $e->getMessage());
            return $e->getMessage();
        }
    }
    
    //Function to encrypt the adhar number so that encrypted adhar number can be saved in database
    //Added by Arihant Jain on 29-Dec-2020
    protected function encryptAdharNumber($adharNumber = ''){
        $encryptedAdharNumber = '';
        if($adharNumber != '' && $adharNumber != NULL){
            
            // Store the cipher method 
            $ciphering = "AES-128-CTR"; 

            // Use OpenSSl Encryption method 
            $iv_length = openssl_cipher_iv_length($ciphering); 
            $options = 0; 

            // Non-NULL Initialization Vector for encryption 
            $encryption_iv = '1234567891011121'; 

            // Store the encryption key 
            $encryption_key = "VelocityOOSCJammuKashmirAdharEncryptDecrypt"; 

            // Use openssl_encrypt() function to encrypt the data 
            $encryptedAdharNumber = openssl_encrypt($adharNumber, $ciphering, $encryption_key, $options, $encryption_iv); 
            
            
//            // Store cipher method 
//            $ciphering = "BF-CBC"; 
//
//            // Use OpenSSl encryption method 
//            $iv_length = openssl_cipher_iv_length($ciphering); 
//            $options = 0; 
//
//            // Use random_bytes() function which gives 
//            // randomly 16 digit values 
//            $encryption_iv = random_bytes($iv_length); 
//
//            // Alternatively, we can use any 16 digit 
//            // characters or numeric for iv 
//            $encryption_key = openssl_digest(php_uname(), 'MD5', TRUE); 
//
//            // Encryption of string process starts 
//            $encryptedAdharNumber = openssl_encrypt($adharNumber, $ciphering, $encryption_key, $options, $encryption_iv); 
            
        }
        return $encryptedAdharNumber;
    }
    
    //Function to descrpy the adhar number so that saved encrypted adhar number can be encrypted and can be shown on dront end
    //Added by Arihant Jain on 29-Dec-2020
    protected function decryptAdharNumber($encryptedAdharNumber = ''){
        $adharNumber = '';
        if($encryptedAdharNumber != '' && $encryptedAdharNumber != NULL){
            
            // Store the cipher method 
            $ciphering = "AES-128-CTR"; 

            // Use OpenSSl Encryption method 
            $iv_length = openssl_cipher_iv_length($ciphering); 
            $options = 0; 
            
            // Non-NULL Initialization Vector for decryption 
            $decryption_iv = '1234567891011121'; 

            // Store the decryption key 
            $decryption_key = "VelocityOOSCJammuKashmirAdharEncryptDecrypt";

            // Use openssl_decrypt() function to decrypt the data 
            $adharNumber = openssl_decrypt ($encryptedAdharNumber, $ciphering, $decryption_key, $options, $decryption_iv); 
            
            
//            // Store cipher method 
//            $ciphering = "BF-CBC"; 
//
//            // Use OpenSSl encryption method 
//            $iv_length = openssl_cipher_iv_length($ciphering); 
//            $options = 0; 
//
//            // Decryption of string process starts 
//            // Used random_bytes() which gives randomly 
//            // 16 digit values 
//            $decryption_iv = random_bytes($iv_length); 
//
//            // Store the decryption key 
//            $decryption_key = openssl_digest(php_uname(), 'MD5', TRUE); 
//
//            // Descrypt the string 
//            $adharNumber = openssl_decrypt ($encryptedAdharNumber, $ciphering, $decryption_key, $options, $decryption_iv);
            
        }
        return $adharNumber;
    }
    /**
     * BOC
     * @use Funtion to write log for cron jobs
     * @author Amit Kumar Maurya
     * @date 5-Feb-2021
     */
    protected function logCronJob($content, $fileName, $mode = 'a+') {
        $dirPath = WWW_ROOT . "files/cron_logs";
        $filePath = $dirPath."/".$fileName;
        if (!is_dir($dirPath)) {
            mkdir($dirPath, 775, true);
        }
        $logfile = fopen($filePath, $mode);
        fwrite($logfile, $this->getMicroTime().': '.$content."\n");
        fclose($logfile);
    }
    
    /**
     * Get Time with Micro Time
     * @param String $format
     * @return String formated date in string 
     * 
     * @author Amit Kumar Maurya
     * @date 5-Feb-2021
     */
    private function getMicroTime($format = 'Y-m-d H:i:s.u') {
        try{
            $now = DateTime::createFromFormat('U.u', number_format(microtime(true), 6, '.', ''));
            return $now->format($format);
        } catch (Exception $ex) {
            return $now->format("m-d-Y H:i:s.u");
        }
    }
    
    /*
     * Function to create PDF for the reported child
     * @param $id -> report ID of the child i.e. primary key
     * @param $type -> acknowledgement OR export
     * 
     * @author Saurav Choudhary
     * @date 09-Apr-2021
     */
    public function createChildPdf($id = '', $type = 'acknowledgement', $export_array = array(), $filter_options = array()) {
        $contentStart = '';
        $contentMain = '';
        $contentEnd = '';
        //set $id and $type if createChildPdf() function is called via ajax request
        if(isset($this->request->data['id']) && !empty($this->request->data['id'])){
            $id = $this->request->data['id'];
            $type = $this->request->data['type'];
        }
        //checking whether pdf is being prepared for acknowledgement 
        if($type == 'acknowledgement'){
            //get the child data for the given $id
            $childData = $this->OoscChildByReporterTempDetails->getChildByIdFromReporter($id);
            //setting the processed content in an array
            $childDataProcessed = array(
                'ocbrtd_id' => $childData['OoscChildByReporterTempDetails']['ocbrtd_id'],
                'ocbrtd_date_added' => date("d-M-Y", strtotime($childData['OoscChildByReporterTempDetails']['ocbrtd_date_added'])),
                'ocbrtd_reporter_name' => $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_name'],
                'ocbrtd_reporter_phone_number' => $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_phone_number'],
                'ocbrtd_reporter_email' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_email']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_email'] : 'NA' ,
                'ocbrtd_child_name' => $childData['OoscChildByReporterTempDetails']['ocbrtd_child_name'],
                'ocbrtd_father_name' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_father_name']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_father_name'] : 'NA' ,
                'ocbrtd_mother_name' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_mother_name']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_mother_name'] : 'NA' ,
                'ocbrtd_child_gender' => $childData['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1 ? 'Male' : ($childData['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2 ? 'Female' : 'Transgender') ,
                'ocbrtd_child_age' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_child_age']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_child_age'] . ' years' : 'NA',
                'ocbrtd_child_phone_number' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number'] : 'NA' ,
                'ocbrtd_child_address' => $childData['OoscChildByReporterTempDetails']['ocbrtd_child_address'],
                'od_district_name' => $childData['od']['od_district_name'],
                'ob_block_name' => $childData['ob']['ob_block_name'],
                'ov_village_name' => $childData['Village']['ov_village_name'],
                'ocbrtd_reporter_address' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_address']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_address'] : 'NA' ,
                'ocbrtd_reporter_organization_name' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_name']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_name'] : 'NA' ,
                'ocbrtd_reporter_organization_address' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_address']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_organization_address'] : 'NA' ,
                'ocbrtd_where_child_is_currently' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_where_child_is_currently']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_where_child_is_currently'] : 'NA' ,
                'ocbrtd_current_status_of_child' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_current_status_of_child']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_current_status_of_child'] : 'NA' ,
                'ocbrtd_source_of_info' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_source_of_info']) ? ($childData['OoscChildByReporterTempDetails']['ocbrtd_source_of_info'] == 1 ? 'By Child' : ($childData['OoscChildByReporterTempDetails']['ocbrtd_source_of_info'] == 2 ? 'By Survey' : 'NA')) : 'NA' ,
                'child_belongs_to_other_state' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state']) ? ( $childData['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state'] == 1 ? 'Yes' : 'No' ) : 'No',
                'same_as_correspondence' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_same_as_correspondence']) ? ( $childData['OoscChildByReporterTempDetails']['ocbrtd_same_as_correspondence'] == 1 ? 'Yes' : 'No' ) : 'No',
                'district_permanent' => !empty($childData['od_permanent']['od_district_name']) ? $childData['od_permanent']['od_district_name'] : 'NA',
                'block_permanent' => !empty($childData['ob_permanent']['ob_block_name']) ? $childData['ob_permanent']['ob_block_name'] : 'NA',
                'village_permanent' => !empty($childData['Village_permanent']['ov_village_name']) ? $childData['Village_permanent']['ov_village_name'] : 'NA',
                'child_address_permanent' => !empty($childData['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent']) ? $childData['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent'] : 'NA',
            );
            $reporter_type_and_address_rows = '';
            //if reporter is individual, set the table rows accordingly
            if ($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_type'] == 1) {
                $reporter_type_and_address_rows = "<tr>
                                                        <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter Type</th>
                                                        <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Individual</td>
                                                    </tr>
                                                    <tr>
                                    <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter's Address</th>
                                    <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_address'] . "</td>
                                </tr>";
            }
            //if reporter is organizational, set the table rows accordingly
            elseif ($childData['OoscChildByReporterTempDetails']['ocbrtd_reporter_type'] == 2) {
                $reporter_type_and_address_rows = "<tr>
                                                        <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter Type</th>
                                                        <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Organizational</td>
                                                    </tr>
                                                    <tr>
                                    <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter's Organization's Name</th>
                                    <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_organization_name'] . "</td>
                                </tr>
                                                    <tr>
                                    <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter's Organization's Address</th>
                                    <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_organization_address'] . "</td>
                                </tr>";
            } else {
                //do nothing
            }
            //set the permanent address rows according to availability of permanent address
            //set permanent address only when child does not hail from other state
                if($childDataProcessed['same_as_correspondence'] == 'No'){
                    $permanent_address_fields = "<tr>
                                    <td colspan='2' style='border: 1px solid #dddddd; text-align: left; padding: 7px;'><i>Permanent Address</i></td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>District</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['district_permanent'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Block</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['block_permanent'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Village</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['village_permanent'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Permanent Address</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px; white-space: pre-wrap;'>". $childDataProcessed['child_address_permanent'] ."</td>
                                </tr>";
                } else {
                    $permanent_address_fields = "<tr>
                                  <td colspan='2' style='border: 1px 1px 0 1px solid #dddddd; text-align: left; padding: 7px;'><i>Permanent Address</i></td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>District</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['od_district_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Block</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['ob_block_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Village</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['ov_village_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Address</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px; white-space: pre-wrap;'>". $childDataProcessed['ocbrtd_child_address'] ."</td>
                                </tr>";
                }
            $phone_number_owner = '';
            //set phone number owner, whether child or parent
            if($childDataProcessed['ocbrtd_child_phone_number'] != 'NA'){
                if($childData['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 1){
                    $phone_number_owner = ' (Child)';
                }elseif($childData['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 2){
                    $phone_number_owner = ' (Parent)';
                }
            }
            //preparing heading data like report id and reported on data
            $contentStart = "<style type='text/css'>
                @font-face {
                    font-family: 'arial';           
                    src: url('http://localhost/oosc-jharkhand-prototype/css/fonts/arial.ttf') format('truetype');
                    font-weight: normal;
                    font-style: normal;
                } 
            </style>";
            //preparing the table data
            $contentMain = "<div class='col-md-12' style='padding: 10px 20px; '>
                            <table border='0' width='100%' style='border-collapse: collapse;'>
                                <tr>
                                    <td colspan='2' style=' text-align: center; padding: 10px 0px;'>ACKNOWLEDGEMENT</td>
                                </tr>
                                <tr>
                                    <td colspan='2'>Reported Child details are as follows:</td>
                                </tr>
                                <tr>
                                    <td style=' text-align: left; padding: 15px 0px;'><strong>Report ID: </strong>". $childDataProcessed['ocbrtd_id']."</th>
                                    <td style=' text-align: right; padding: 15px 0px;'><strong>Reported On: </strong>" . $childDataProcessed['ocbrtd_date_added'] . "</td>
                                </tr>
                                <tr>
                                    <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter Name</th>
                                    <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_name'] . "</td>
                                </tr>
                                <tr>
                                    <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter Phone Number</th>
                                    <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_phone_number'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Reporter Email</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_reporter_email'] . "</td>
                                </tr>
                                ".$reporter_type_and_address_rows."
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child Name</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_child_name'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child's Father Name</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_father_name'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child's Mother Name</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_mother_name'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Gender</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_child_gender'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Age</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_child_age'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Phone Number</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_child_phone_number'] . $phone_number_owner. "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child Current Location</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_where_child_is_currently'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child Current Status</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['ocbrtd_current_status_of_child'] . "</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Child belongs to other state</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>" . $childDataProcessed['child_belongs_to_other_state'] . "</td>
                                </tr>
                                <tr>
                                    <td colspan='2' style='border: 1px solid #dddddd; text-align: left; padding: 7px;'><i>Current Address</i></td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>District</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['od_district_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Block</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['ob_block_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Village</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['ov_village_name'] ."</td>
                                </tr>
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Address</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px; white-space: pre-wrap;'>". $childDataProcessed['ocbrtd_child_address'] ."</td>
                                </tr>
								".$permanent_address_fields."
                                <tr>
                                  <th style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>Source of Information</th>
                                  <td style='border: 1px solid #dddddd; text-align: left; padding: 7px;'>". $childDataProcessed['ocbrtd_source_of_info'] ."</td>
                                </tr>
                            </table>
                            </div>";
            
            $filename = $id.'_reported_child.pdf';
            $filepath = Configure::read('REPORTED_CHILD_PDF_PATH') . $filename;
        } 
        //if pdf is being created for export purpose
        elseif($type == 'export') {
            $district_id = !empty($filter_options['ocbrtd_district_id']) ? $filter_options['ocbrtd_district_id'] : '';
            $block_id = !empty($filter_options['ocbrtd_block_id']) ? $filter_options['ocbrtd_block_id'] : '';
            $village_id = !empty($filter_options['ocbrtd_village_id']) ? $filter_options['ocbrtd_village_id'] : '';
            //setting blank array for district, block, village names
            $filter_names = array(
                'district_name' => '',
                'block_name' => '',
                'village_name' => '',
            );
            //getting district name
            if(!empty($district_id)){
                $district_filter_name = $this->OoscDistrict->getDistrict($district_id);
                $filter_names['district_name'] = $district_filter_name['OoscDistrict']['od_district_name'];
            } else {
                $filter_names['district_name'] = 'All';
            }
            //getting block name
            if(!empty($block_id)){
                $block_filter_name = $this->OoscBlock->getBlock($block_id);
                $filter_names['block_name'] = $block_filter_name['OoscBlock']['ob_block_name'];
            } else {
                $filter_names['block_name'] = 'All';
            }
            //getting village name
            if(!empty($village_id)){
                $village_filter_name = $this->OoscVillage->getVillage($village_id);
                $filter_names['village_name'] = $village_filter_name['OoscVillage']['ov_village_name'];
            } else {
                $filter_names['village_name'] = 'All';
            }
            
            //setting content head section
            $contentStart = "<div class='col-md-12' style='padding: 10px 20px'>
                        <table width='100%' style='border-collapse: collapse; table-layout: fixed; padding: 20px 10px' >
                            <tr>
                                <td colspan='3'>Following are the details of Out-of-School Children reported via public interface for the specified region.</td>
                            </tr>
                            <tr>
                                <td><b>District:</b> ".$filter_names['district_name']."</td>
                                <td><b>Block:</b> ".$filter_names['block_name']."</td>
                                <td><b>Village:</b> ".$filter_names['village_name']."</td>
                            </tr>
                        </table>
                        <br>
                        <table width='100%' style='border-collapse: collapse; table-layout: fixed' >
                        <tr>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 4%;'>S. No.</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 15%;'>Child Personal Details</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 11%;'>Child Age, Gender and Belongs to</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 13%;'>Child Current Address Details</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 13%;'>Child Permanent Address Details</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 9%;'>Status</th>
                          <th style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 5%;'>Registration ID</th>
                        </tr>";
            //simple counter for serial number
            $counter = 0;
            //loop through each array of reported child to be exported in PDF
            foreach($export_array as $export_array){
                //prepare permanent address
                //add district, block and village only when child does not belongs to other state
                if(!empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state']) && $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state'] == 1){
                    $ocbrtd_child_address_permanent = $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent'];
                } else {
                    $ocbrtd_child_address_permanent = $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_address_permanent'].',<br>Village: '.$export_array['Village_permanent']['ov_village_name'].',<br>Block: '.$export_array['ob_permanent']['ob_block_name'].',<br>District: '.$export_array['od_permanent']['od_district_name'];
                }
                $counter++;
                $childDataProcessed = array(
                    'ocbrtd_child_name' => $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_name'],
                    'ocbrtd_father_name' => !empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_father_name']) ? $export_array['OoscChildByReporterTempDetails']['ocbrtd_father_name'] : 'NA',
                    'ocbrtd_mother_name' => !empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_mother_name']) ? $export_array['OoscChildByReporterTempDetails']['ocbrtd_mother_name'] : 'NA',
                    'ocbrtd_child_phone_number' => !empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number']) ? $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_phone_number'] : 'NA' ,
                    'ocbrtd_child_gender' => $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 1 ? 'Male' : ($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_gender'] == 2 ? 'Female' : 'Transgender') ,
                    'ocbrtd_child_age' => !empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_age']) ? $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_age'] . ' years' : 'NA',
                    'ocbrtd_child_belongs_to_other_state' => !empty($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state']) ? ($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_belongs_to_other_state'] == 1 ? 'Yes' : 'No') : 'No',
                    'ocbrtd_child_address' => $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_address'].',<br>Village: '.$export_array['Village']['ov_village_name'].',<br>Block: '.$export_array['ob']['ob_block_name'].',<br>District: '.$export_array['od']['od_district_name'],
                    'ocbrtd_child_address_permanent' => $ocbrtd_child_address_permanent,
                    //Child status if not pending, otherewise blank
                    'ocbrtd_child_status' => (($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_status']) == 0 ? '' : Configure::read('CHILD_STATUS_'.$export_array['OoscChildByReporterTempDetails']['ocbrtd_child_status'])),
                    //Child registration ID if status is 'child identified', otherwise blank
                    'ocbrtd_child_registration_id' => (in_array($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_status'], [ 1, 2, 3]) ? $export_array['OoscChildByReporterTempDetails']['ocbrtd_child_registration_id']  : ''),
                );
                $phone_number_owner = '';
                //set phone number owner, whether child or parent
                if($childDataProcessed['ocbrtd_child_phone_number'] != 'NA'){
                    if($export_array['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 1){
                        $phone_number_owner = ' (Child)';
                    }elseif($export_array['OoscChildByReporterTempDetails']['ocbrtd_phone_owner'] == 2){
                        $phone_number_owner = ' (Parent)';
                    }
                }
                //setting cell color depending on status
                if($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_status'] == 0){
                    $cell_color = 'white';
                }elseif(in_array($export_array['OoscChildByReporterTempDetails']['ocbrtd_child_status'], [ 1, 2, 3])){
                    $cell_color = '#42c439';    //green color
                }else{
                    $cell_color = 'red';
                }
                $contentMain .= "<tr>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 4%;'>".$counter."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 15%;'>Child Name: ".$childDataProcessed['ocbrtd_child_name']."<br>Father Name: ".$childDataProcessed['ocbrtd_father_name']."<br>Mother Name: ".$childDataProcessed['ocbrtd_mother_name']."<br>Phone No.: ".$childDataProcessed['ocbrtd_child_phone_number'].$phone_number_owner."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 11%;'>".$childDataProcessed['ocbrtd_child_age'].",<br>".$childDataProcessed['ocbrtd_child_gender'].",<br>Belongs to other state: ".$childDataProcessed['ocbrtd_child_belongs_to_other_state']."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 13%;'>".$childDataProcessed['ocbrtd_child_address']."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 13%;'>".$ocbrtd_child_address_permanent."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 9%; background-color: ".$cell_color."'>".$childDataProcessed['ocbrtd_child_status']."</td>
                            <td style='border: 1px solid #dddddd; text-align: left; padding: 8px; width: 5%;'>".$childDataProcessed['ocbrtd_child_registration_id']."</td>
                        </tr>";
            }
            $contentEnd = "</tr></table></div>";
            $filename = 'export_reported_children_'.time().'.pdf';
            $filepath = Configure::read('REPORTED_CHILD_EXPORT_PDF_PATH') . $filename;
        }
        
        $contentstr = $contentStart . $contentMain . $contentEnd;
        require_once( ROOT . DS . 'app/Vendor/dompdf/dompdf_config.inc.php');

        if ( get_magic_quotes_gpc() )
                $contentstr = stripslashes($contentstr);

        $dompdf = new DOMPDF();
        $dompdf->set_base_path("");
        $dompdf->load_html($contentstr);
        $dompdf->set_paper('a4', 'portrait');
        $dompdf->render();
                
        if ( $_dompdf_show_warnings ) {
                foreach ($_dompdf_warnings as $msg)
                        echo $msg . "\n";
                        flush();
        }

        $options = array("type" => "inline");
        file_put_contents($filepath, $dompdf->output());
        //show exported pdf
        if($type == 'export') {
            $dompdf->stream("report.pdf", array("Attachment" => 0));
        }
        //send response to ajax callee function if createChildPdf() is called via ajax request
        if(isset($this->request->data['id']) && !empty($this->request->data['id'])){
            echo Configure::read('SITE_URL').'files/public_interface/reported_child_pdf/'.$id.'_reported_child.pdf';die;
        }
        
    }
    // EOC
    
    /**
     * Funtion to create zip and remove the original file
     * Arihant Jain on 29-Sep-2021
     * PM ID: http://pm.veldev.com/issues/124406
     */
    public function createZipRemoveOriginalOnStatus($fileName, $filePath, $zipFileName, $zipFilePath, $removeStatus = 0){
        
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath.$zipFileName, ZIPARCHIVE::CREATE) !== TRUE) {
            die ("Could not open archive");
        }else{
            $zip->addFile($filePath.$fileName);
        }
        $zip->close(); 
        
        if($removeStatus == 1){
            if(file_exists($filePath.$fileName)) {
                unlink($filePath.$fileName);
            }
        }
    }
    
    /*
     * Start: maskEmailAddress
     * Purpose: To create the mask of email to show the user
     * By Arihant Jain
     * On 29-Sep-2021
     * PM ID: 124804
     */
    function maskEmailAddress($email)
    {
        if(filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            list($first, $last) = explode('@', $email);
            $first = str_replace(substr($first, '3'), str_repeat('*', strlen($first)-3), $first);
            $last = explode('.', $last);
            $last_domain = str_replace(substr($last['0'], '1'), str_repeat('*', strlen($last['0'])-1), $last['0']);
            $hideEmailAddress = $first.'@'.$last_domain.'.'.$last['1'];
            return $hideEmailAddress;
        }
    }
    /*
     * End: maskEmailAddress
     * PM ID: 124804
    */
    
        /*
     * Start: resetPasswordTokenGenerator
     * Purpose: To create reset Password Token
     * By Arihant Jain
     * On 29-Sep-2021
     * PM ID: 124804
     */
    function resetPasswordTokenGenerator()
    {
        return rand(100000000000000, 9999999999999999);
    }
    /*
     * End: resetPasswordTokenGenerator
     * PM ID: 124804
    */
    
}

