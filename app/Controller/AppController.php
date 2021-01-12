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
    
    public $components = array(
        'Auth' => array(
            'loginRedirect' => array(
                'controller' => 'dashboards',
                'action' => 'dashboard'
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
        'DebugKit.Toolbar', 'Flash', 'Session', 'Paginator', 'Message', 'PhpExcel');
    public $paginate = array('limit' => 10);
    public $helpers = array('PhpExcel');

    public function initialize() {
        parent::initialize();
    }
    
    public function beforeFilter() {
        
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
    
    protected function writeIntoExcel($type, $fileName, $data, $entity,$excelType = 1) {
        //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
//        require_once APP . 'Vendor/PHPExcel.php';
//        require_once APP . 'Vendor/PHPExcel/IOFactory.php';
        
        $objPHPExcel = new PhpOffice\PhpSpreadsheet\Spreadsheet();
        
//        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        
        //EOC
        if (isset($type) && $type == 'header') {
            //Excel file Header
            Switch ($entity) {
                case 'users':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Username');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Email');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Unique Code');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'User Type');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Added On');
                    break;
                case 'users_type':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'User Type');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Added On');
                    break;
                case 'usersareas':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Cluster');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Panchayat');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Village');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Added On');
                    break;
                case 'districts':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Added On');
                    break;
                case 'blocks':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Block Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Added On');
                    break;
                case 'panchayats':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Panchayat Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Added On');
                    break;
                case 'villages':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Village Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Added On');
                    break;
                case 'habitations':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Tola Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Added On');
                    break;
                case 'disecodes':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'DISE Code');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'School Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Added On');
                    break;
                case 'languages':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Language Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Added On');
                    break;
                case 'childrencoaching':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Center Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Cluster');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Panchayat');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Village');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Added On');
                    break;
                case 'womencoaching':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Center Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Cluster');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Panchayat');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Village');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Added On');
                    break;
                case 'households':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
		    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Household ID');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Household Code');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Household Head');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Cluster');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Village');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Shiksha Sevak/KRP');
                    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Household Gender');
                    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Marital Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Religion');
                    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Social Group');
                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Main Occupation');
                    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Is in BPL?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Total Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Male Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Female Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('T1', '3-5 Years Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('U1', '6-13 Years Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('V1', '14-18 Years Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Is Migrated?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'Where Migrated');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Who Migrated');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'Survey Date');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'Survey Year');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'Latitude/Longitude');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'Added On');
                    break;
                case 'children':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Household Code');
                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added household information corresponding children
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Household Head');
                    //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added 3 new column
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Village'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Tola'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Shiksha Sevak / KRP name');
                    //EOC
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Household Gender');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Marital Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Religion'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Social Group'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Main Occupation');
                    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Is in BPL?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Total Members'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Male Members'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Female Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('R1', '3-5 Years Members');
                    $objPHPExcel->getActiveSheet()->SetCellValue('S1', '6-13 Years Members'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('T1', '14-18 Years Members'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Is Migrated?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Where Migrated');
                    $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Who Migrated'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'Survey Date');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Survey Year');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'Latitude/Longitude');
                    //EOC #115947
                    $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'Child S.No.');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'Child Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'Father Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'Mother Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'DOB');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'Age');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'Gender');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'Marital Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'Is Child Disabled?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'Is Child Engaged Work?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'Education Status');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'Enrolled Class');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'Enrolled Institute');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'First Reason');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'Second Reason');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AP1', 'Added to Coaching');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AQ1', 'Date Added to Coaching');
                    $objPHPExcel->getActiveSheet()->SetCellValue('AR1', 'Added On');
                    break;
                case 'women':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Block Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Village'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Tola'); 
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Shiksha Sevak / KRP name');                                                         
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Women Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Father/Husband Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Social Group');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'DOB');
                    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Survey date');
                    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Survey Year');
                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Added to Coaching');
                    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Date Added to Coaching');
                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Added On');                   
                    break;
                //BOC #115166 neeraj.kumar@velsof.com 30-Sep-2019 Full export changes for monitoring page
                case 'childrenMonitoring':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
//                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Shiksha Sevak / KRP name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Form Id');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'KRP Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'School Name');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'School Udise Code');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Panchayat Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Coaching Center');
                    $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Monitoring Date');
                    $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Prayer Practice');
                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Play Activity');
					$objPHPExcel->getActiveSheet()->SetCellValue('N1', 'TLM Availability');
                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Latitude');                   
                    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Longitude');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Child Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Class');
                    $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Attendance');
                    $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Language');
                    $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Math');
                    //BOC #115947 neeraj.kumar@velsof.com 19-Feb-2020 , Added disability column
                    $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Is Child Disabled?');
                    $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Added On');
                    break;
                case 'womenMonitoring':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Form Id');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'KRP Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Panchayat Name');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Tola');
                    $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Coaching Center');
                    $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Monitoring Date');
                    $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Song Practice');
					$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Monthly Activity');
					$objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TLM Availability');
                    $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Latitude');
                    $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Longitude');
                    $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Women Name');
                    $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Attendance');
                    $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Language');
                    $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Math');
                    $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Added On');                                     
                    break;   
                //BOC #115947 neeraj.kumar@velsof.com : 10-Feb-2020 , 
                case 'krpListingChildren':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'KRP Name');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Username');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Number of Women');
                    break;
                //BOC #115947 neeraj.kumar@velsof.com : 10-Feb-2020 , 
                case 'krpListingWomen':
                    $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S.No.');
                    $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'KRP Name');                    
                    $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Username');
                    $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'District');
                    $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Block');
                    $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Number of Women');
                    break;
            }            

            //Save Excel file with header
//            $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//            $objWriter->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
            //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
            $objWriter = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($objPHPExcel);
            $objWriter->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
            //EOC
        }
        
        //Write data into Excel File
        if (isset($type) && $type == 'data') {
            if ($excelType == '1') {
                $sheet = $objPHPExcel->getActiveSheet();
                $row = $sheet->getHighestRow();
            } else {
                $objPHPExcel = PhpOffice\PhpSpreadsheet\IOFactory::load(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                $objPHPExcel->setActiveSheetIndex(0);
                $sheet = $objPHPExcel->getActiveSheet();
                $row = $sheet->getHighestRow() + 1;
            }
//            $objPHPExcel = PHPExcel_IOFactory::load(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
//            $objPHPExcel->setActiveSheetIndex(0);
//            $sheet = $objPHPExcel->getActiveSheet();
//            $row = $sheet->getHighestRow() + 1;

            if (!empty($data)) {
                $sheet->fromArray($data, NULL, 'A' . $row);
                if ($excelType == '1') {
                    //Nothing to do                    
                } else {
                    //Get Column range to update cell type - added by Harsh on 06-Dec-2018
                    $column_range = ($row + count($data)) - 1;
                    //Set column type date if date is coming - added by Harsh on 06-Dec-2018
                    Switch ($entity) {
                        case 'users':
                            $sheet->getStyle('I2:I' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'users_type':
                            $sheet->getStyle('C2:C' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'usersareas':
                            $sheet->getStyle('I2:I' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'districts':
                            $sheet->getStyle('D2:D' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'blocks':
                            $sheet->getStyle('E2:E' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'panchayats':
                            $sheet->getStyle('F2:F' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'villages':
                            $sheet->getStyle('F2:F' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'habitations':
                            $sheet->getStyle('F2:F' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'disecodes':
                            $sheet->getStyle('G2:G' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'languages':
                            $sheet->getStyle('D2:D' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'childrencoaching':
                            $sheet->getStyle('J2:J' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'womencoaching':
                            $sheet->getStyle('J2:J' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'households':
                            $sheet->getStyle('Y2:Y' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Survey Date
                            $sheet->getStyle('AB2:AB' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added On Date
                            break;
                        case 'children':
                            $sheet->getStyle('J2:G' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //DOB
                            $sheet->getStyle('V2:S' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy'); //Added to Coaching Date
                            $sheet->getStyle('W2:T' . $column_range)->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm'); //Added On Date
                            break;
                    }
                }
                //Ends
//                $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//                $objWriter->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                //BOC #114792 neeraj.kumar@velsof.com 16-Sep-2019 added full export functionality
                $objWriter = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($objPHPExcel);
                $objWriter->save(Configure::read('EXPORT_EXCEL_PATH') . $fileName);
                //EOC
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
                    
                    //Send Notification
                    $this->sendNotification('1001', 'User', $user['OoscUser']['ou_id'], 'default', $download_link, $download_link);
                    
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
   
    protected function sendNotification($code, $sendToType = NULL, $sendTo, $emailTemplate = 'default', $redirectURL = '', $param = '') {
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
                        if ($this->saveNotification($code, $users, $redirectURL, $param)) {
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

    protected function saveNotification($code, $users, $redirectURL, $param) {
        if (isset($code) && !empty($code)) {
            if (isset($users) && !empty($users)) {
                //Import Notification Model & Create Model Object
                App::import("model", "OoscNotification");
                $this->OoscNotification = new OoscNotification();

                //Import Notification Alert Model & Create Model Object
                App::import("model", "OoscNotificationAlert");
                $this->OoscNotificationAlert = new OoscNotificationAlert();

                //Get notification content
                $notification = $this->OoscNotification->getNotification($code);
                if (!empty($notification)) {
                    foreach ($users as $user) {
                        $data = array();
                        $data['OoscNotificationAlert'] = array(
                            'ona_user_id' => $user['ou_id'],
                            'ona_notification_content' => sprintf($notification['OoscNotification']['on_notification_content'], $param),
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
    
    protected function sendMail($to, $cc = '', $subject, $data, $template, $config = 'smtp', $type = "html", $attachments = array(), $headers = array()) {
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
        $Email->template('custom_email', null);
        $Email->viewVars($data);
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
            $encryption_key = "VelocityOOSCGujaratAdharEncryptDecrypt"; 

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
            $decryption_key = "VelocityOOSCGujaratAdharEncryptDecrypt";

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

}

