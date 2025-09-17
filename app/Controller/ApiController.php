<?php

/**
 * Static content controller.
 *
 * This file will render views from views/pages/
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
App::uses('AppController', 'Controller');
App::uses('Security', 'Utility');

/**
 * Static content controller
 *
 * Override this controller by placing a copy in controllers directory of an application
 *
 * @package       app.Controller
 * 
 */
class ApiController extends AppController {

    /**
     * This controller does not use a model
     *
     * @var array
     */
    public $uses = array('OoscUser', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscBlock', 'OoscDistrict', 'OoscCluster', 'OoscVillage', 'OoscHabitation', 'OoscHabitationDetail', 'OoscUserType', 'OoscUserArea', 'OoscLanguage', 'OoscLanguageContent', 'OoscDropdownValue', 'OoscMessage', 'OoscDropdownContent', 'OoscDiseCode', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscNotificationAlert', 'OoscTrainingCenterMonitoringDetail', 'OoscConfigureData', 'OoscHabitationsTaggedToDisecode', 'OoscDistrictDetail', 'OoscAssembly', 'OoscAssemblyDetail', 'OoscBlockDetail', 'OoscClusterDetail', 'OoscVillageDetail', 'OoscDiseCodeToVillage','OoscHouseholdChildren', 'Attempt');
    
    //Added to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 19-Oct-2021 PM ID: 124496)
    public $loginAttemptLimit = 5;
    public $loginAttemptDuration = '+1 hour';
    
    //Added the Security Component to add the CSRF Token in the request (Added by Arihant Jain on 15-Sep-2021 PM ID: 124581)
    //public $components = array('Security'); 
    
    /**
     * Function to work just after controller calls
     */
    public function beforeFilter() {
        parent::beforeFilter();
        //Made changes to change the API name from checkAPIVersion to appCheckVersion. As it is updated in the API document. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $this->Auth->allow('appCheckVersion', 'userAuthentication', 'getConfiguration', 'getLanguages', 'getTranslations', 'getDropdownContent', 'getUserAreas', 'getSurveyDetails', 'postSurveyDetails', 'getChildrenMonitoringDetails', 'postChildrenMonitoring', 'appReportError', 'getNotifications', 'markReadNotifications', 'getSchoolDetails', 'getMonitoringDetails', 'postMonitoringDetails', 'getEvidyaToken', 'getEvidyaUsers', 'postHabitationCreateDetails', 'postAddTagHabitationDetails', 'postRemoveTagHabitationDetails', 'getHabitationsCurrentStatus', 'getEvidhyaDisecodes', 'deleteOldLogs', 'createZipOfApiLogAndRemoveOriginal', 'userLogout', 'forgetPassword', 'changePassword', 'userDeviceIdReset');
    }
    
    /**
     * Function to verify API version for each request
     * @param version String
     */
    public function verifyAPI($version) {
        if (isset($version) && !empty($version)) {
            
            $api_version_detail = $this->OoscConfigureData->getValueByKey('mobile_api_version');
            if($api_version_detail != ''){
                $defined_versions = $api_version_detail;
            }else{
                $defined_versions = Configure::read('MOBILE_API_VERSION');
            }
            //Made changes to check the version of API version. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            if ($version == $defined_versions) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to verify Device Id for each request
     * @param version Array
     * Purpose: if user is logged in to a device, we save the device id in database and when he try to login through another device without logout from first device, we show the error and prevent to login
     * Or if looged in, mobile app will forcefull logout
     * By Arihant Jain 
     * On 04-Oct-2021
     * PMS ID: 124496
     */
    public function verifyDeviceId($verifyDeviceIdConditions) {
        if (isset($verifyDeviceIdConditions) && !empty($verifyDeviceIdConditions)) {
            $userDetails = $this->OoscUser->find('first', array('conditions' => $verifyDeviceIdConditions));
            if(isset($userDetails) && !empty($userDetails)){
                return true;
            }else{
                return false;
            }
        }
        return false;
    }
    
    /**
     * checkToken function - To verify token
     * @author Harsh Agarwal - hagarwal@velsof.com
     * @date 28-Oct-2020
     * Task ID - NA
     * @return void
     */
    private function checkToken($token, $requestHeaders = array(), $postParams = array()) {
        if (!empty($token)) {
            $secretKey = Configure::read('APP_SECRET_KEY_FOR_TOKEN');
            $encryptDecryptTokenMethod = Configure::read('ENCRYPT_DECRYPT_METHOD_FOR_TOKEN');
            
            $decryptedString = json_decode($this->decrypt($token, $secretKey, $encryptDecryptTokenMethod), true);
            
            if (is_array($decryptedString) && !empty($decryptedString)) {
                $requestArray = array(
                    'device_id' => (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '',
                    'correlation_id' => (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '',
                    //'app_version' => (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '', (Commented this because we are using only device_id and correlation_id for token)
                );

                //Merge post requests with Headers Array (Commented this because we are using only device_id and correlation_id for token)
                //if (!empty($postParams)) {
                //    $requestArray = array_merge($requestArray, $postParams);
                //}

                $matchingResult = array_diff($requestArray, $decryptedString);

                if (empty($matchingResult)) {
                    return true;
                }
            }
        }
        return false;
        //return true;//bypass scenario
    }

    /**
     * AES/CBC/PKCS5Padding Decrypter
     *
     * @param $encryptedStr
     * @param $key
     * @return string
     */
//    private function encrypt($data, $key, $method = 'AES-256-CBC')
//    {
//            $ivSize = openssl_cipher_iv_length($method);
//            $iv = openssl_random_pseudo_bytes($ivSize);
//
//            $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
//
//            // For storage/transmission, we simply concatenate the IV and cipher text
//            $encrypted = base64_encode($iv . $encrypted);
//
//            return $encrypted;
//    }
//
//    private function decrypt($data, $key, $method = 'AES-256-CBC')
//    {
//            $data = base64_decode($data);
//            $ivSize = openssl_cipher_iv_length($method);
//            $iv = substr($data, 0, $ivSize);
//            $data = openssl_decrypt(substr($data, $ivSize), $method, $key, OPENSSL_RAW_DATA, $iv);
//
//            return $data;
//    }
    
    private function encrypt($data, $key, $method)
    {
        //$ivSize = openssl_cipher_iv_length($method);
        $iv = $key; //openssl_random_pseudo_bytes($ivSize);

        $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);

        // For storage/transmission, we simply concatenate the IV and cipher text
        $encrypted = base64_encode($encrypted);

        return $encrypted;
    }

    private function decrypt($data, $key, $method)
    {
        $data = base64_decode($data);
        //$ivSize = openssl_cipher_iv_length($method);
        $iv = $key; //substr($data, 0, $ivSize);
        $data = openssl_decrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);

        return $data;
    }
    
    /**
     * Function to check API version
     * @param version String
     * -------------------------------------------------------------------------
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 28-Oct-2020
     * PM ID: 119818
     * CHANGES: 
     *  1. Change the name of the function from checkAPIVersion() to appCheckVersion() according to the API document.
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function appCheckVersion() {
        $this->layout = false;

        //Output variable
        $response = array(
			'status' => 'failure',
			'message' => '',
			'message_code' => ''
                    );
	//Log Request
        parent::logAppRequest('appCheckVersion', json_encode($response));
        
        $error = false;
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Validate API Version
        $verify_version = $this->verifyAPI($apiVersion);

        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        
        if ($tokenMatch) {
                
                $api_version_detail = $this->OoscConfigureData->getValueByKey('mobile_api_version');
                if($api_version_detail != ''){
                    $defined_versions = $api_version_detail;
                }else{
                    $defined_versions = Configure::read('MOBILE_API_VERSION');
                }
            
                if ($verify_version) {
                        //API version validated successfully i.e. App is updated
                        $response = array(
                                'status' => 'success',
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1104', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => 1104,
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'version_info' => array(
                                        'is_updated' => true,
                                        'latest_version' => $defined_versions
                                )
                        );
                } else {
                        //APP is not updated
                        $response = array(
                                'status' => 'success',
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1105', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => 1105,
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'version_info' => array(
                                        'is_updated' => false,
                                        'latest_version' => $defined_versions
                                )
                        );
                }               
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
			$response = array(
				'status' => 'failure',
				'message' => $error_msg,
				'message_code' => $error_code
			);
        }

        //Log Request

        parent::logAppRequest('appCheckVersion', json_encode($response));
        //Send response to Source
        echo json_encode($response);
        die;
    }
    
    /**
     * Function to handle User Authentication API request
     * @param user string
     * @param password string
     * @param language_code string
     * @param version String
     */
    public function userAuthentication() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
                'response' => array(
                        'status' => 'failure',
                        'message' => '',
                        'message_code' => ''
                )
        );

        //Log Request
        parent::logAppRequest('userAuthentication', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($params['language_code']) && isset($apiVersion)) {
                if(isset($params['user']) && isset($params['password'])) {
                    //Input Params validated successfully
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                    //if ($apiVersion == Configure::read('MOBILE_API_VERSION')) {
                    if ($verify_version) {
                        //API version validated successfully
                        $username = $params['user'];
                        
                        //Changed the base64 encryption to AES-128-CBC encryption in the mobile app so done changes here as suggested in Security Audit (Added by Arihant Jain on 20-Sep-2021 PM ID: 124581)
                        $secretKey = Configure::read('APP_SECRET_KEY_FOR_TOKEN');
                        $encryptDecryptTokenMethod = Configure::read('ENCRYPT_DECRYPT_METHOD_FOR_TOKEN');
                        $password = $this->decrypt($params['password'], $secretKey, $encryptDecryptTokenMethod);
                        
                        if (!empty($username) && !empty($password)) {
                            
                            //BOC: Made changes by Arihant Jain on 19-Oct-2021 to implement the login limit as suggested by Security Audit team.
                            if ($this->Attempt->limit($params['user'], 'login', $this->loginAttemptLimit)){
                                
                            
                                //Get Hashed Password for username
                                $userDetails = $this->OoscUser->find('first', array('conditions' => array('ou_user_name' => $username)));
                                if (isset($userDetails['OoscUser']['ou_password']) && !empty($userDetails['OoscUser']['ou_password'])) {
                                //Security hashing to verify blowfish encrypted password
                                $password = Security::hash($password, 'blowfish', $userDetails['OoscUser']['ou_password']);
                                $validateLogin = $this->OoscUser->validateLogin($username, $password);
                                if ($validateLogin) {
                                    
                                    //To verify the logged in device id to prevent Simultaneous Login Possible. Added by Arihant Jain on 04-Oct-2021 (PM ID: 124496)
                                    $verify_device_conditions = array('OR' => array(array('ou_login_device_id' => $deviceId), array('ou_login_device_id' => NULL)),'ou_user_name' => $params['user']);
                                    $verify_device_id = $this->verifyDeviceId($verify_device_conditions);
                                    if($verify_device_id){
                                        
                                        //BOC: Made changes to login only Surveyor, Planning officer and Monitoring officer
                                        if(in_array($userDetails['OoscUser']['ou_user_type_id'], array('6','7','8'))){
                                            
                                            //BOC: To sent the reset password link if user logged in first time so that user can change password. Added by Arihant Jain on 29-Aug-2021 (PM ID: 124804) 
                                            if(isset($userDetails['OoscUser']['ou_default_password_status']) && $userDetails['OoscUser']['ou_default_password_status'] == 1){

                                                $resetPasswordToken = parent::resetPasswordTokenGenerator();
                                                if ($this->OoscUser->updateAll(
                                                    array('ou_reset_password_token' => "'".$resetPasswordToken."'"),
                                                    array('ou_id' => (int)$userDetails['OoscUser']['ou_id'])
                                                )) {
                                                    $output['response'] = array(
                                                        'status' => 'success',
                                                        'redirect_status' => 'true',
                                                        'redirect_url' => Configure::read('SITE_URL') . "users/resetPassword/" . $resetPasswordToken,
                                                        'user_id' => (int) $userDetails['OoscUser']['ou_id'],
                                                        'user_type_id' => (int) $userDetails['OoscUser']['ou_user_type_id'],
                                                        'first_name' => isset($userDetails['OoscUser']['ou_user_first_name']) && $userDetails['OoscUser']['ou_user_first_name'] != NULL ? $userDetails['OoscUser']['ou_user_first_name'] : '',
                                                        'last_name' => isset($userDetails['OoscUser']['ou_user_last_name']) && $userDetails['OoscUser']['ou_user_last_name'] != NULL ? $userDetails['OoscUser']['ou_user_last_name'] : '',
                                                        'username' => isset($userDetails['OoscUser']['ou_user_name']) && $userDetails['OoscUser']['ou_user_name'] != NULL ? $userDetails['OoscUser']['ou_user_name'] : '',
                                                        'message' => $this->OoscMessage->getMessageByLanguageCode('2005', isset($params['language_code']) ? $params['language_code'] : ''),
                                                        'message_code' => '2005',
                                                    );

                                                    //Audit Log Entry
                                                    parent::AuditLog($userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Reset Password Link Created and Sent through API.', NULL, NULL, NULL, NULL, $userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                                                }else{

                                                    //Audit Log Entry
                                                    parent::AuditLog($userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Reset Password Link could not be created which was requested through API.', NULL, NULL, NULL, NULL, $userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);

                                                    //Some error occured to create the reset password link. please try later
                                                    $error = true;
                                                    $error_code = 1199;
                                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                                }
                                            }else{
                                                
                                                //BOC: To save the login device id to prevent Simultaneous Login Possible. Added by Arihant Jain on 04-Oct-2021 (PM ID: 124496)
                                                $this->OoscUser->updateAll(array('ou_login_device_id' => "'".$deviceId."'"), array('ou_id' => $userDetails['OoscUser']['ou_id']));
                                                //EOC: To save the login device id to prevent Simultaneous Login Possible. Added by Arihant Jain on 04-Oct-2021 (PM ID: 124496)
                                                
                                                $output['response'] = array(
                                                    'status' => 'success',
                                                    'redirect_status' => 'false',
                                                    'redirect_url' => '',
                                                    'user_id' => (int) $userDetails['OoscUser']['ou_id'],
                                                    'user_type_id' => (int) $userDetails['OoscUser']['ou_user_type_id'],
                                                    'first_name' => isset($userDetails['OoscUser']['ou_user_first_name']) && $userDetails['OoscUser']['ou_user_first_name'] != NULL ? $userDetails['OoscUser']['ou_user_first_name'] : '',
                                                    'last_name' => isset($userDetails['OoscUser']['ou_user_last_name']) && $userDetails['OoscUser']['ou_user_last_name'] != NULL ? $userDetails['OoscUser']['ou_user_last_name'] : '',
                                                    'username' => isset($userDetails['OoscUser']['ou_user_name']) && $userDetails['OoscUser']['ou_user_name'] != NULL ? $userDetails['OoscUser']['ou_user_name'] : '',
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1108', isset($params['language_code']) ? $params['language_code'] : ''),
                                                    'message_code' => '1108',
                                                );
                                            }
                                            //EOC: To sent the reset password link if user logged in first time so that user can change password. Added by Arihant Jain on 29-Aug-2021 (PM ID: 124804) 

                                        }else{
                                            //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 19-Oct-2021 PM ID: 124496)
                                            $this->Attempt->fail($params['user'], 'login', $this->loginAttemptDuration);
                                            
                                            //User does not exist - Throw Error
                                            $error = true;
                                            $error_code = 1004;
                                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                        }
                                        //EOC: Made changes to login only Surveyor, Planning officer and Monitoring officer
                                        
                                    }else{
                                        //Invalid Device ID. Forcefully logout if not matched - Throw Error
                                        $error = true;
                                        $error_code = 1175;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    }
                                        
                                } else {
                                    //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 19-Oct-2021 PM ID: 124496)
                                    $this->Attempt->fail($params['user'], 'login', $this->loginAttemptDuration);
                                    
                                    //Invalid username or password - Throw Error
                                    $error = true;
                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    $error_code = 1004;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                }
                            } else {
                                    //Made changes to limit the wrong login attempt count as suggested in Security Audit (Added by Arihant Jain on 19-Oct-2021 PM ID: 124496)
                                    $this->Attempt->fail($params['user'], 'login', $this->loginAttemptDuration);
                                    
                                    //User does not exist - Throw Error
                                    $error = true;
                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    $error_code = 1004;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                }
                            
                            }else{
                                //Login Limit Reached
                                $error = true;
                                $error_code = 2027;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                            //EOC: Made changes by Arihant Jain on 19-Oct-2021 to implement the login limit as suggested by Security Audit team. 
                            
                        } else {
                            //Invalid Input Params - Throw Error
                            $error = true;
                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            $error_code = 1109;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        }
                    } else {
                        //Invalid API Version - Throw Error
                        $error = true;
                        //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        $error_code = 1106;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    }
                } else {
                    //Required User Name and Password - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1109;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }

        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('userAuthentication', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }    

    /**
     * Function to handle User Logout API request
     * @param user string
     * @param password string
     * @param language_code string
     * @param version String
     */
    public function userLogout() {
        
        $this->layout = false;
        $output = array(
                'response' => array(
                        'status' => 'failure',
                        'message' => '',
                        'message_code' => ''
                )
        );
        
        //Log Request
        parent::logAppRequest('userLogout', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($params['user_id']) && isset($params['language_code']) && isset($apiVersion)) {
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                //if ($apiVersion == Configure::read('MOBILE_API_VERSION')) {
                if ($verify_version) {
                    //API version validated successfully
                    //To verify the logged in device id to prevent Simultaneous Login Possible. Added by Arihant Jain on 04-Oct-2021 (PM ID: 124496)
                    $verify_device_conditions = array('ou_login_device_id' => $deviceId,'ou_id' => $params['user_id']);
                    $verify_device_id = $this->verifyDeviceId($verify_device_conditions);
                    if($verify_device_id){
                        $userId = $params['user_id'];
                        $userDetails = $this->OoscUser->find('first', array('conditions' => array('ou_id' => $userId)));
                        if (isset($userDetails) && !empty($userDetails)){
                            if($this->OoscUser->updateAll(
                                    array('ou_login_device_id' => NULL), array('ou_id' => $userDetails['OoscUser']['ou_id'])
                            )){
                                $output['response'] = array(
                                    'status' => 'success',
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1174', isset($params['language_code']) ? $params['language_code'] : ''),
                                    'message_code' => '1174',
                                );
                            }else{
                                //Some error occured  - Throw Error
                                $error = true;
                                $error_code = 1157;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }  
                        } else {
                            //User does not exist - Throw Error
                            $error = true;
                            $error_code = 1003;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }else{
                        //Invalid Device ID. Forcefully logout if not matched - Throw Error
                        $error = true;
                        $error_code = 1175;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
            //Token Mismatch Error
            $error = true;
            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            $error_code = 1107;
            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }
        
        //Log Request
        parent::logAppRequest('userLogout', json_encode($output));
        
        //Send response to Source
        echo json_encode($output);
        die;
    }
    
    /**
     * Function to forget password from mobile app
     * @param language_code string
     * @param version string
     * @param user_name string
     * By Arihant Jain
     * On 29-Sep-2021
     * PM ID: 124804
     */
    public function forgetPassword() {
        
        $this->layout = false;
        //Output variable, added the message and message_code. By Arihant Jain On 29-Sep-2021  (PM ID: 124804)
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );
        
        //Log Request
        parent::logAppRequest('forgetPassword', json_encode($output));
        
        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same.
        
        $params = $this->request->data; //Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            
            //Validate Input Params
            if (isset($params['language_code']) && isset($apiVersion) && isset($params['user_name']) && $params['user_name'] != '') {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
		    
                    $forgotPasswordUserName = $params['user_name'];
                    
                    //Check if entered user name exist or not
                    $forgotPasswordUsers = $this->OoscUser->getUserByUserName($forgotPasswordUserName);
                    if (isset($forgotPasswordUsers) && !empty($forgotPasswordUsers)) {
                        //get email of the user
                        $forgotPasswordEmailAddress = isset($forgotPasswordUsers['OoscUser']['ou_email_id'])? $forgotPasswordUsers['OoscUser']['ou_email_id']: '';
                        //check if email exist
                        if($forgotPasswordEmailAddress != ''){
                            //generate the token for reset password link 
                            $forgotPasswordToken = parent::resetPasswordTokenGenerator();
                            
                            //Update the token if the database so that can be checked while resetting the password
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
                                parent::AuditLog($forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type'], 'Reset Password Email Request from Mobile APP Completed. .', NULL, NULL, NULL, NULL, $forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type']);
                                
                                //Success code and message get and set in an array
                                $success_code = 1193;
                                $success_message = $this->OoscMessage->getMessageByLanguageCode($success_code, isset($params['language_code']) ? $params['language_code'] : '').' - '. parent::maskEmailAddress($forgotPasswordUsers['OoscUser']['ou_email_id']);
                                
                                $output['response'] = array(
                                    'status' => 'success',
                                    'message_code' => $success_code,
                                    'message' => $success_message
                                );
                                
                            } else {
                                //Audit Log Entry
                                parent::AuditLog($forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type'], 'Failed to sending Reset Password Email Requested by Mobile APP User.', NULL, NULL, NULL, NULL, $forgotPasswordUsers['OoscUser']['ou_id'], $forgotPasswordUsers['OoscUser']['ou_user_name'], $forgotPasswordUsers['OoscUserType']['out_user_type']);
                                //if reset password link could not be created
                                $error = true;
                                $error_code = 1192;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                            }
                            
                        }else{
                            //Error - If user does not have email
                            $error = true;
                            $error_code = 1198;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                        }
                    }else{
                        //Error - If entered user name does not exist
			$error = true;
			$error_code = 1110;
			$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }                    
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
		$error_code = 1001;
		$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
	    //Token Mismatch Error
	    $error = true;
	    $error_code = 1107;
	    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }
        
        //Log Request
        parent::logAppRequest('forgetPassword', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    
    /**
     * Function to change password from mobile app
     * @param language_code string
     * @param version string
     * @param user_name string
     * By Arihant Jain
     * On 01-Oct-2021
     * PM ID: 124804
     */
    public function changePassword() {
        
        $this->layout = false;
        //Output variable, added the message and message_code. By Arihant Jain On 29-Sep-2021  (PM ID: 124804)
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );
        
        //Log Request
        parent::logAppRequest('changePassword', json_encode($output));
        
        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same.
        
        $params = $this->request->data; //Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            
            //Validate Input Params
            if (isset($params['language_code']) && isset($apiVersion) && isset($params['user_id']) && $params['user_id'] != ''  && isset($params['old_password']) && $params['old_password'] != ''  && isset($params['new_password']) && $params['new_password'] != '') {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
		    
                    $changePasswordUserId = $params['user_id'];
                    
                    //Changed the base64 encryption to AES-128-CBC encryption in the mobile app so done changes here as suggested in Security Audit (Added by Arihant Jain on 10-Dec-2021 PM ID: 126338)
                    $secretKey = Configure::read('APP_SECRET_KEY_FOR_TOKEN');
                    $encryptDecryptTokenMethod = Configure::read('ENCRYPT_DECRYPT_METHOD_FOR_TOKEN');
                    $changePasswordOldPassword = $this->decrypt($params['old_password'], $secretKey, $encryptDecryptTokenMethod);
                    $changePasswordNewPassword = $this->decrypt($params['new_password'], $secretKey, $encryptDecryptTokenMethod);
                    //$changePasswordOldPassword = base64_decode($params['old_password']);
                    //$changePasswordNewPassword = base64_decode($params['new_password']);
                    
                    //Get Hashed Password for userid
                    $userDetails = $this->OoscUser->find('first', array('conditions' => array('ou_id' => $changePasswordUserId)));
                    if (isset($userDetails['OoscUser']['ou_password']) && !empty($userDetails['OoscUser']['ou_password'])) {
                        
                        //Security hashing to verify blowfish encrypted password
                        $changePasswordOldPasswordHash = Security::hash($changePasswordOldPassword, 'blowfish', $userDetails['OoscUser']['ou_password']);
                        $validateOldPassword = $this->OoscUser->validateOldPassword($changePasswordUserId, $changePasswordOldPasswordHash);
                        if ($validateOldPassword) {
                            
                            $changePasswordOldPasswordHash = Security::hash($changePasswordNewPassword, 'blowfish', false);
                            
                            if ($this->OoscUser->updateAll(
                                array('ou_password' => "'".$changePasswordOldPasswordHash."'"),
                                array('ou_id' => (int)$changePasswordUserId)
                            )) {
                                //Success code and message get and set in an array
                                $success_code = 1092;
                                $success_message = $this->OoscMessage->getMessageByLanguageCode($success_code, isset($params['language_code']) ? $params['language_code'] : '');
                                
                                $output['response'] = array(
                                    'status' => 'success',
                                    'message_code' => $success_code,
                                    'message' => $success_message
                                );
                                
                                //Audit Log Entry
                                parent::AuditLog($userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Password changed from mobile app.', NULL, NULL, NULL, NULL, $userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                                
                            } else {
                                
                                //Error - Password could not changed
                                $error = true;
                                $error_code = 1096;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                
                                //Audit Log Entry
                                parent::AuditLog($userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type'], 'Failed to change password from mobile app.', NULL, NULL, NULL, NULL, $userDetails['OoscUser']['ou_id'], $userDetails['OoscUser']['ou_user_name'], $userDetails['OoscUserType']['out_user_type']);
                            }                            
                        }else{
                            //Error - Old Password is wrong
                            $error = true;
                            $error_code = 2007;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }else{
                        //Error - If user does not exist
			$error = true;
			$error_code = 1003;
                    	$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
		$error_code = 1001;
		$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
	    //Token Mismatch Error
	    $error = true;
	    $error_code = 1107;
	    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }
        
        //Log Request
        parent::logAppRequest('changePassword', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    
    /**
     * Function to get configuration values
     * @param language_code string
     * @param version string
     * @param user_id int
     */
    public function getConfiguration() {
        
        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getConfiguration', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
        
            //Validate Input Params
            if (isset($params['language_code']) && isset($apiVersion) && isset($params['user_id']) && is_numeric($params['user_id'])) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully		    
                    //To verify the logged in device id to prevent Simultaneous Login Possible. Added by Arihant Jain on 04-Oct-2021 (PM ID: 124496)
                    $verify_device_conditions = array('ou_login_device_id' => $deviceId,'ou_id' => $params['user_id']);
                    $verify_device_id = $this->verifyDeviceId($verify_device_conditions);
                    if($verify_device_id){
                        //BOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        /*
                            SELECT
                                COUNT(*) AS `count`
                            FROM
                                `oosc_delhi`.`oosc_users` AS `OoscUser`
                            LEFT JOIN `oosc_delhi`.`oosc_user_types` AS `OoscUserType`
                            ON
                                (
                                    `OoscUser`.`ou_user_type_id` = `OoscUserType`.`out_id`
                                )
                            WHERE
                                `ou_id` = 1
                         */
                        $is_user_exist = $this->OoscUser->getCount(array('ou_id' => (int) $params['user_id']));
                        if($is_user_exist) {

                            //BOC: Added by Arihant Jain on 18-Dec-2020 to get and send the household approx count on configuration API
                            $household_approx_count = '';
                            $userDetails = $this->OoscUser->getUser($params['user_id']);
                            if (isset($userDetails['OoscUser']['ou_household_approx_count']) && $userDetails['OoscUser']['ou_household_approx_count'] != '' && $userDetails['OoscUser']['ou_household_approx_count'] != NULL) {
                                $household_approx_count = $userDetails['OoscUser']['ou_household_approx_count'];
                            }
                            //EOC: Added by Arihant Jain on 18-Dec-2020 to get and send the household approx count on configuration API

                            /*
                                SELECT
                                    COUNT(*) AS `count`
                                FROM
                                    `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
                                WHERE
                                    `ona_user_id` = 1 AND `ona_status` IN('0', '1')
                             */
                            $notification_count = $this->OoscNotificationAlert->getNotificationCountForUser($params['user_id']);
                            /*
                                SELECT
                                    COUNT(*) AS `count`
                                FROM
                                    `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
                                WHERE
                                    `ona_user_id` = 1 AND `ona_status` = '0'
                             */
                            $unread_notification_count = $this->OoscNotificationAlert->getNotificationCountForUser($params['user_id'], 0 /* 0 for unread notification */);

                            $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                            if($survey_year_detail != ''){
                                $s_year = $survey_year_detail;
                            }else{
                                $s_year = Configure::read('SURVEY_YEAR');
                            }

                            //BOC to get and send the flash message details
                            $flash_message_data = '';
                            $flash_message = $this->OoscConfigureData->getValueByKey('app_flash_message');
                            if($flash_message != ''){

                                $flash_message_start_date = $this->OoscConfigureData->getValueByKey('app_flash_message_start_date');
                                $start_date_timestamp = strtotime($flash_message_start_date);

                                $flash_message_end_date = $this->OoscConfigureData->getValueByKey('app_flash_message_end_date');
                                $end_date_timestamp = strtotime($flash_message_end_date) + 86399;

                                $current_timestamp = time();

                                if($current_timestamp <= $end_date_timestamp){
                                    if($current_timestamp >= $start_date_timestamp){
                                        $flash_message_data = $flash_message;
                                    }
                                }
                            }
                            //EOC to get and send the flash message details

                            //BOC to send if the requested user has access for create habitation and tagged habitation
                            //get user type of the request user
                            $user_type = isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] != '' && $userDetails['OoscUser']['ou_user_type_id'] != NULL ? $userDetails['OoscUser']['ou_user_type_id'] : 0;

                            //for create habitation permisison
                            $create_habitation_permission = 0;
                            $allowed_user_type_create_habitation = Configure::read('USER_TYPE_HABITATION_CREATE_MOBILEAPP');
                            $allowed_user_type_create_habitation_array = explode(',', $allowed_user_type_create_habitation);
                            if(in_array($user_type, $allowed_user_type_create_habitation_array)){
                                $create_habitation_permission = 1;
                            }

                            //for tag habitation permisison
                            $tag_habitation_permission = 0;
                            $allowed_user_type_tag_habitation = Configure::read('USER_TYPE_HABITATION_TAGGED_MOBILEAPP');
                            $allowed_user_type_tag_habitation_array = explode(',', $allowed_user_type_tag_habitation);
                            if(in_array($user_type, $allowed_user_type_tag_habitation_array)){
                                $tag_habitation_permission = 1;
                            }
                            //EOC to send if the requested user has access for create habitation and tagged habitation

                            $output['response'] = array(
                                'status' => 'success',
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'message_code' => '1112',
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1112', isset($params['language_code']) ? $params['language_code'] : ''),
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'data' => array(
                                    'survey_year' => $s_year,
                                    'notification_count' => $notification_count,
                                    'unread_notification_count' => $unread_notification_count,
                                    'household_approx_count' => $household_approx_count,
                                    'flash_message' => $flash_message_data,
                                    'create_habitation_permission' => $create_habitation_permission,
                                    'tag_habitation_permission' => $tag_habitation_permission,
                                )
                            );
                        }
                        //EOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID:119818
                        //BOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
                        else {
                            //user id (mandatory field) - Throw Error
                            $error = true;
                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        }
                        //EOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
                    }else{
                        //Invalid Device ID. Forcefully logout if not matched - Throw Error
                        $error = true;
                        $error_code = 1175;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }                    
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error = true;
		$error_code = 1001;
		$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
		//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
	    //Token Mismatch Error
	    $error = true;
	    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
	    $error_code = 1107;
	    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
	    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getConfiguration', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }

    /**
     * Function to get Languages
     * @param version String
     */
    public function getLanguages() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
                'response' => array(
                        'status' => 'failure',
                        'message' => '',
                        'message_code' => ''
                )
        );

        //Log Request
        parent::logAppRequest('getLanguages', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
        
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    $listLanguage = array();
                    //Get Languages
                    $languages = $this->OoscLanguage->getAll();
                    if (!empty($languages)) {
                        foreach ($languages as $language) {
                            $listLanguage[] = array(
                                'id' => (int) $language['OoscLanguage']['ol_id'],
                                'code' => $language['OoscLanguage']['ol_language_short_code'],
                                'name' => $language['OoscLanguage']['ol_language_name']
                            );
                        }

                        $output['response'] = array(
                            'status' => 'success',
                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'message' => $this->OoscMessage->getMessageByLanguageCode('1114', isset($params['language_code']) ? $params['language_code'] : ''),
                            'message_code' => '1114',
                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'languages' => $listLanguage
                        );
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
		$error_code = 1001;
		$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
		//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getLanguages', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }

    /**
     * Function to get Translations
     * @param fetch_type string
     * @param last_fetch_time string
     * @param version String
     */
    public function getTranslations() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getTranslations', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
        
            //Validate Input Params
            if (isset($params['fetch_type']) && isset($apiVersion)) {
                //BOC: Making last_fetch_time mandatory if the fetch_type is partial sent. By Akash Roshan On 30-Oct-2020  PM ID:119818
		$params['last_fetch_time'] = isset($params['last_fetch_time']) ? $params['last_fetch_time'] : '';//Intializing the last_fetch_time if it is not received from api request.
                if($params['fetch_type'] == 'partial' && empty($params['last_fetch_time'])) {
                    //Invalid Input Params - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1116;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
                //EOC: Making last_fetch_time mandatory if the fetch_type is partial sent. By Akash Roshan On 30-Oct-2020  PM ID:119818
		
		//Input Params validated successfully
		else {
		    //Validate API Version
		    $verify_version = $this->verifyAPI($apiVersion);
		    if ($verify_version) {
			//API version validated successfully
			//Get Languages - for getting language short code through language Id in response array
			$listLanguage = array();
			$languages = $this->OoscLanguage->getAll();
			if (!empty($languages)) {
			    foreach ($languages as $language) {
				$listLanguage[$language['OoscLanguage']['ol_id']] = $language['OoscLanguage']['ol_language_short_code'];
			    }
			}
			//End

			$listLanguageContent = array();
			//Get Translations
			$translations = $this->OoscLanguageContent->getAll($params['fetch_type'], $params['last_fetch_time']);
			if (!empty($translations)) {
			    foreach ($translations as $translation) {
				$listLanguageContent[] = array(
				    'language_code' => $listLanguage[$translation['OoscLanguageContent']['olc_language_id']],
				    'key' => $translation['OoscLanguageContent']['olc_key'],
				    'translation' => $translation['OoscLanguageContent']['olc_value']
				);
			    }

			    $output['response'] = array(
				'status' => 'success',
				//BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
				'message' => $this->OoscMessage->getMessageByLanguageCode('1115', isset($params['language_code']) ? $params['language_code'] : ''),
				'message_code' => '1115',
				//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
				'timestamp' => date("Y-m-d H:i:s"),
				'translations' => $listLanguageContent
			    );
			} else {
			    //If no data available
			    $output['response'] = array(
				'status' => 'success',
				//BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
				'message' => $this->OoscMessage->getMessageByLanguageCode('1115', isset($params['language_code']) ? $params['language_code'] : ''),
				'message_code' => '1115',
				//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
				'timestamp' => date("Y-m-d H:i:s"),
				'translations' => array()
			    );
			}
		    } else {
			//Invalid API Version - Throw Error
			$error = true;
			//BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
			$error_code = 1106;
			$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
			//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
		    }
		}
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
            //Token Mismatch Error
            $error = true;
            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            $error_code = 1107;
            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getTranslations', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }

    /**
     * Function to get Dropdowns Content
     * @param language_code String
     * @param fetch_type string
     * @param last_fetch_time string
     * @param version String
     */
    public function getDropdownContent() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getDropdownContent', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            if (isset($params['language_code']) && isset($params['fetch_type']) && isset($apiVersion)) {
                //Input Params validated successfully
                
                //BOC: Making last_fetch_time mandatory if the fetch_type is partial sent. By Akash Roshan On 31-Oct-2020 PM ID:119818
                $params['last_fetch_time'] = isset($params['last_fetch_time']) ? $params['last_fetch_time'] : '';//Intializing the last_fetch_time if it is not received from api request.
                if($params['fetch_type'] == 'partial' && empty($params['last_fetch_time'])) {
                    //Invalid Input Params - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 31-Oct-2020  PM ID: 119818
                    $error_code = 1116;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 31-Oct-2020  PM ID: 119818
                }
                //EOC: Making last_fetch_time mandatory if the fetch_type is partial sent. By Akash Roshan On 31-Oct-2020 PM ID:119818

                //Input Params validated successfully
                else {
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                    //if ($apiVersion == Configure::read('MOBILE_API_VERSION')) {
                    if ($verify_version) {
                        //API version validated successfully
                        $language_code = $params['language_code'];
                        $language_id = '';
                        //Get Language details by code
                        $language = $this->OoscLanguage->getLanguageByCode($language_code);
                        if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                            $language_id = $language['OoscLanguage']['ol_id'];
                        } else {
                            //Get Default Language
                            $language = $this->OoscLanguage->getDefaultLanguage();
                            if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                                $language_id = $language['OoscLanguage']['ol_id'];
                            }
                        }

                        //Get Languages - for getting language short code through language Id in response array
                        $listLanguage = array();
                        $languages = $this->OoscLanguage->getAll();
                        if (!empty($languages)) {
                            foreach ($languages as $language) {
                                $listLanguage[$language['OoscLanguage']['ol_id']] = $language['OoscLanguage']['ol_language_short_code'];
                            }
                        }
                        //End

                        $dropdownContent = array();
                        //Get Dropdown values by form
                        $dropdownValues = $this->OoscDropdownContent->getDropdownValues($language_id, $params['fetch_type'], $params['last_fetch_time']);
                        if (!empty($dropdownValues)) {
                            foreach ($dropdownValues as $dropdownValue) {
                                $dropdownContent[$dropdownValue['OoscDropdownContent']['odrc_form_name']][$dropdownValue['OoscDropdownContent']['odrc_field_name']][] = array(
                                    'id' => (int) $dropdownValue['OoscDropdownContent']['odrc_id'],
                                    'language_code' => $listLanguage[$dropdownValue['OoscDropdownValue']['odv_language_id']],
                                    'value' => $dropdownValue['OoscDropdownValue']['odv_value']
                                );
                            }
                        }

                        $output['response'] = array(
                            'status' => 'success',
                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'message' => $this->OoscMessage->getMessageByLanguageCode('1117', isset($params['language_code']) ? $params['language_code'] : ''),
                            'message_code' => '1117',
                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'timestamp' => date("Y-m-d H:i:s"),
                            'content' => (object) $dropdownContent
                        );
                    } else {
                        //Invalid API Version - Throw Error
                        $error = true;
                        //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        $error_code = 1106;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    }
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getDropdownContent', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    
    /**
     * Function to handle User Areas API request
     * @param user_id int
     * @param language_code string
     * @param version String
     */
    public function getUserAreas() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getUserAreas', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($params['user_id']) && isset($params['language_code']) && isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    $user_id = $params['user_id'];

                    //Get User details
                    $userDetails = $this->OoscUser->getUser($user_id);

                    if (!empty($user_id)) {

                        //Get Languages - for getting language short code through language Id in response array
                        $listLanguage = array();
                        $languages = $this->OoscLanguage->getAll();
                        if (!empty($languages)) {
                            foreach ($languages as $language) {
                                $listLanguage[$language['OoscLanguage']['ol_id']] = $language['OoscLanguage']['ol_language_short_code'];
                            }
                        }
                        //End

                        $listUserArea = array();
                        //Get Areas list on the basis of user id
                        
                        //Get All User's Districts
                        $userDistricts = $this->OoscUserArea->getUserAreas($user_id, 1);
                        if (!empty($userDistricts)) {
                            foreach ($userDistricts as $userDistrict) {
                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['id'] = $userDistrict['oosc_districts']['od_id'];
                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['name'][$userDistrict['oosc_district_details']['language_id']] = array(
                                    'language_code' => $listLanguage[$userDistrict['oosc_district_details']['language_id']],
                                    'value' => $userDistrict['oosc_district_details']['district_name']
                                );
                                
                                //Made changes to run the loop of lower level only for one language (PM iD: 127613)
                                if(isset($userDistrict['oosc_district_details']['language_id']) && $userDistrict['oosc_district_details']['language_id'] == '1'){
                                
                                //Get All User's Blocks by District
                                $userBlocks = $this->OoscUserArea->getBlocksByDistrict($user_id, $userDistrict['oosc_districts']['od_id']);
                                if (!empty($userBlocks)) {
                                    foreach ($userBlocks as $userBlock) {
                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['id'] = $userBlock['oosc_blocks']['ob_id'];
                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['name'][$userBlock['oosc_block_details']['language_id']] = array(
                                            'language_code' => $listLanguage[$userBlock['oosc_block_details']['language_id']],
                                            'value' => $userBlock['oosc_block_details']['block_name']
                                        );
                                        
                                        //Made changes to run the loop of lower level only for one language (PM iD: 127613)
                                        if(isset($userBlock['oosc_block_details']['language_id']) && $userBlock['oosc_block_details']['language_id'] == '1'){
                                        
                                        //6 for Monitoring Officer, they will be mapped to block level only, so fetching all the Village and Habitation for that block.
                                        if (isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                            
                                            //To get village on basis of block according to new master mapping
                                            $userVillages = $this->OoscVillage->getVillageByBlock($userBlock['oosc_blocks']['ob_id']);

                                            if (!empty($userVillages)) {
                                                foreach ($userVillages as $userVillage) {

                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['id'] = $userVillage['OoscVillage']['ov_id'];
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['name'][$userVillage['oosc_village_details']['language_id']] = array(
                                                        'language_code' => $listLanguage[$userVillage['oosc_village_details']['language_id']],
                                                        'value' => $userVillage['oosc_village_details']['village_name']
                                                    );
                                                    
                                                    //Made changes to run the loop of lower level only for one language (PM iD: 127613)
                                                    if(isset($userVillage['oosc_village_details']['language_id']) && $userVillage['oosc_village_details']['language_id'] == '1'){
                                                    
                                                    //Get All User's Habitations
                                                    $userHabitations = $this->OoscHabitation->getHabitationByVillage($userVillage['OoscVillage']['ov_id']);
                                                    if (!empty($userHabitations)) {
                                                        foreach ($userHabitations as $userHabitation) {
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['id'] = $userHabitation['OoscHabitation']['oh_id'];
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['tagged'] = '0';
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['name'][$userHabitation['oosc_habitation_details']['language_id']] = array(
                                                                'language_code' => $listLanguage[$userHabitation['oosc_habitation_details']['language_id']],
                                                                'value' => $userHabitation['oosc_habitation_details']['habitation_name']
                                                            );
                                                        }
                                                    } else {
                                                        //Empty Indexes of Villages and Habitations
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['tagged'] = '0';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['name'] = (object) array();
                                                    }
                                                    }
                                                }
                                            } else {
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['id'] = '1';
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['name'] = (object) array();
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['id'] = '1';
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['tagged'] = '0';
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['name'] = (object) array();
                                            }
                                        } else {

                                            //To get the udise code from the user id
                                            $udise_for_user = '';
                                            $udisecode_details = $this->OoscUser->getSchoolDetailsBySurveyorId($user_id, 1);
                                            if(count($udisecode_details) > 0) {
                                                $udise_for_user = $udisecode_details[0]['OoscDiseCode']['odc_dise_code'];
                                            }
                                            
                                            //BOC: 7,8 for Planning and  surveyor Officer. they will be mapped to school, so fetching all the village mapped to the school.
                                            if (isset($userDetails['OoscUser']['ou_user_type_id']) && in_array($userDetails['OoscUser']['ou_user_type_id'], array('7', '8'))) {

                                                //BOC: Made changes by Arihant Jain on 07-Dec-2021 to reduce the query time (PM ID: 126295)
                                                //Old code is in else so that it can run if dise code id does not exist in the user area table for user 7 and 8. Although it will not happen but kept in else for safe side.
                                                if(isset($userDetails['OoscUserArea']['oua_dise_code_id']) && $userDetails['OoscUserArea']['oua_dise_code_id'] != ''){
                                                    $all_school_mapped_villages = $this->OoscDiseCodeToVillage->getVillagesByDiseCodeId($userDetails['OoscUserArea']['oua_dise_code_id']);
                                                    $all_school_mapped_villages_array = array();
                                                    foreach($all_school_mapped_villages as $all_school_mapped_village) {
                                                        $all_school_mapped_villages_array[] = $all_school_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                                    }
                                                }else{
                                                    //Fetching all mapped villages to the school of planner and surveyor.
                                                    $all_school_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                                    $all_school_mapped_villages_array = array();
                                                    foreach($all_school_mapped_villages as $all_school_mapped_village) {
                                                        $all_school_mapped_villages_array[] = $all_school_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                                    }
                                                }

                                                //Now fetching the details of village in all language
                                                $userVillages = $this->OoscVillage->getVillageDetails($all_school_mapped_villages_array);
                                                if (!empty($userVillages)) {
                                                    foreach ($userVillages as $userVillage) {

                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['id'] = $userVillage['OoscVillage']['ov_id'];
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['name'][$userVillage['oosc_village_details']['language_id']] = array(
                                                            'language_code' => $listLanguage[$userVillage['oosc_village_details']['language_id']],
                                                            'value' => $userVillage['oosc_village_details']['village_name']
                                                        );
                                                        
                                                        //Made changes to run the loop of lower level only for one language (PM iD: 127613)
                                                        if(isset($userVillage['oosc_village_details']['language_id']) && $userVillage['oosc_village_details']['language_id'] == '1'){
                                                        
                                                        //Get the User's Habitations for the Surveyor and Planning Officer oon the basis of fetched village id.
                                                        $userHabitations = $this->OoscHabitation->getHabitationByVillage($userVillage['OoscVillage']['ov_id']);
                                                        if (!empty($userHabitations)) {
                                                            foreach ($userHabitations as $userHabitation) {

                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['id'] = $userHabitation['OoscHabitation']['oh_id'];
                                                                
                                                                //Made changes to run the loop of lower level only for one language (PM iD: 127613)
                                                                if(isset($userHabitation['oosc_habitation_details']['language_id']) && $userHabitation['oosc_habitation_details']['language_id'] == '1'){
                                                                
                                                                //BOC: code to send if habitation is tagged with school or not
                                                                if($udise_for_user != ''){
                                                                    $checktagging = $this->OoscHabitationsTaggedToDisecode->checkHabitationTaggingWithSchool($userHabitation['OoscHabitation']['oh_id'], $udise_for_user);
                                                                    if($checktagging){
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['tagged'] = '1';
                                                                    }else{
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['tagged'] = '0';
                                                                    }
                                                                }else{
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['tagged'] = '0';
                                                                }
                                                                //EOC: code to send if habitation is tagged with school or not

                                                                }
                                                                
                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['name'][$userHabitation['oosc_habitation_details']['language_id']] = array(
                                                                    'language_code' => $listLanguage[$userHabitation['oosc_habitation_details']['language_id']],
                                                                    'value' => $userHabitation['oosc_habitation_details']['habitation_name']
                                                                );
                                                            }
                                                        } else {
                                                            //Empty Indexes of Villages and Habitations
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['id'] = '1';
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['tagged'] = '0';
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['name'] = (object) array();
                                                        }
                                                        }
                                                    }
                                                } else {
                                                    //Empty Indexes of Villages and Habitations
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['id'] = '1';
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['name'] = (object) array();
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['id'] = '1';
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['tagged'] = '0';
                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['villages']['1']['habitations']['1']['name'] = (object) array();
                                                }
                                            }
                                            //EOC: 7,8 for Planning and  surveyor Officer. they will be mapped to school, so fetching all the village mapped to the school.

                                            //BOC: Added by Arihant Jain on 18-Dec-2020 to get and add the dise code and school name
                                            $userSchoolDetails = $this->OoscUserArea->getSchoolDetailsByUserId($user_id);
                                            if(!empty($userSchoolDetails)){
                                                $listUserArea['dise_code'] = $userSchoolDetails['OoscDiseCode']['odc_dise_code'];
                                                $listUserArea['school_name'] = $userSchoolDetails['OoscDiseCode']['odc_school_name'];
                                            }
                                            //EOC: Added by Arihant Jain on 18-Dec-2020 to get and add the dise code and school name
                                        }   
                                        }
                                    }
                                }
                                
                                }
                            }
                        }
                        $output['response'] = array(
                            'status' => 'success',
                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'message' => $this->OoscMessage->getMessageByLanguageCode('1118', isset($params['language_code']) ? $params['language_code'] : ''),
                            'message_code' => '1118',
                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            'timestamp' => date("Y-m-d H:i:s"),
                            'user_id' => (int) $user_id,
                            'areas' => (object) $listUserArea
                        );
                    } else {
                        //Invalid User Id - Throw Error
                        $error = true;
                        //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        $error_code = 1113;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getUserAreas', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }

    /**
     * Function to handle Get Survey Details API request
     * @param user_id int
     * @param survey_id int
     * @param habitation_id int
     * @param added_to_coaching int
     * @param added_to_school int
     * @param language_code string
     * @param fetch_type string
     * @param last_fetch_time string
     * @param version String
     */
    public function getSurveyDetails() {

        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getSurveyDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
        
            //Validate Input Params
            if (isset($params['user_id']) && isset($params['habitation_id']) && isset($params['language_code']) && isset($params['fetch_type']) && isset($params['last_fetch_time']) && isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    $user_id = $params['user_id'];
                    $habitation_id = $params['habitation_id'];
                    //Add a check for Added to Coaching Param of API Request
                    $added_to_coaching = '';
                    if (isset($params['added_to_coaching'])) {
                        $added_to_coaching = $params['added_to_coaching'];
                    }
                    //Add a check for Added to School Param of API Request
                    $added_to_school = '';
                    if (isset($params['added_to_school'])) {
                        $added_to_school = $params['added_to_school'];
                    }
                    $listSurvey = array();
                    
                    //BOC: Get the current survey year so that household uniqueness can be checked corresponding to survey year (PM ID: 126266)
                    $current_survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                    if($current_survey_year_detail != ''){
                        $current_survey_year = $current_survey_year_detail;
                    }else{
                        $current_survey_year = Configure::read('SURVEY_YEAR');
                    }
                    //EOC: Get the current survey year so that household uniqueness can be checked corresponding to survey year (PM ID: 126266)
                    
                    $getUserDetails = $this->OoscUser->getUser($user_id);
                    
                    //BOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    if(isset($getUserDetails['OoscUser']['ou_login_device_id']) && $getUserDetails['OoscUser']['ou_login_device_id'] == $deviceId){
                    //EOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    
                    //Made changes to fetch the survey details for the specific region for the (7) 'Planning Officer' (Village) and (6) 'Monitoring Officer' (Block).
                    //BOC: Made changes to send all the data in the string type as in the mobile it is handled as sting. By Akash Roshan On 08-November-2020 PM ID: 119819
                    if (isset($getUserDetails['OoscUser']['ou_user_type_id']) && in_array($getUserDetails['OoscUser']['ou_user_type_id'] , array('6', '7'))) {
                        //(6) 'Monitoring Officer' (Block)
                        if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {
                            $regionalDetails = $this->OoscUserArea->getUserAreas($user_id, 2);//2 for block
                        }
                        //(7) 'Planning Officer' (Village)
                        else if($getUserDetails['OoscUser']['ou_user_type_id'] == '7') {
                            $regionalDetails = $this->OoscUserArea->getUserAreas($user_id, 4);//4 for village
                        }
                        if (isset($regionalDetails) && !empty($regionalDetails)) {
                            //Check if Survey ID provided
                            if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                //Get Survey details
                                $survey_id = $params['survey_id'];
                                
                                //(6) 'Monitoring Officer' (Block)
                                if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {
                                    $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetailsByBlock($regionalDetails[0]['oosc_blocks']['ob_id'], $survey_id, $current_survey_year);
                                }
                                //(7) 'Planning Officer' (Village)
                                else if($getUserDetails['OoscUser']['ou_user_type_id'] == '7') {
                                    
                                    //BOC: Made changes by Arihant Jain on 07-Dec-2021 to reduce the query time (PM ID: 126295)
                                    //Old code is in else so that it can run if dise code id does not exist in the user area table for user 7 and 8. Although it will not happen but kept in else for safe side.
                                    if(isset($getUserDetails['OoscUserArea']['oua_dise_code_id']) && $getUserDetails['OoscUserArea']['oua_dise_code_id'] != ''){
                                        $user_mapped_village_array = array();
                                        $all_mapped_villages = $this->OoscDiseCodeToVillage->getVillagesByDiseCodeId($getUserDetails['OoscUserArea']['oua_dise_code_id']);
                                        if(count($all_mapped_villages) > 0) {
                                            foreach ($all_mapped_villages as $all_mapped_village) {
                                                $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                            }
                                        }
                                    }else{
                                        $user_mapped_village_array = array();
                                        $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                        if(count($all_mapped_villages) > 0) {
                                            foreach ($all_mapped_villages as $all_mapped_village) {
                                                $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                            }
                                        }
                                    }
                                    $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetailsByVillage($user_mapped_village_array, $survey_id, $current_survey_year);
                                }
                                if (isset($survey_details) && !empty($survey_details)) {
                                    $childrenSurvey = array();
                                    //Get All Children details for household
                                    $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($user_id, $survey_details['OoscHouseholdTempDetail']['ohd_id'], $added_to_coaching, $added_to_school);
                                    
                                    //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                    if(isset($children_details) && !empty($children_details)){
                                            foreach($children_details as $childrenKey => $children_data){                        
                                                    $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                                            }
                                    }
                                    //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                    
                                    if (isset($children_details) && !empty($children_details)) {
                                        foreach ($children_details as $children_detail) {
                                            $childrenSurvey[] = array(
                                                'id' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_id']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_id'])) ? $children_detail['OoscChildrenTempDetail']['ocd_id'] : "",
                                                'household_code' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_household_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_household_code'])) ? $children_detail['OoscChildrenTempDetail']['ocd_household_code'] : "",
                                                's_no' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_sno']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_sno'])) ? $children_detail['OoscChildrenTempDetail']['ocd_sno'] : "",
                                                'child_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_child_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_child_name'] : "",
                                                'father_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_father_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_father_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_father_name'] : "",
                                                'mother_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mother_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] : "",
                                                'dob' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? date("d-m-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : "",
                                                'age' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_age']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] : "",
                                                'gender' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_gender']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_gender'])) ? $children_detail['OoscChildrenTempDetail']['ocd_gender'] : "",
                                                'marital_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_marital_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] : "",
                                                'aadhar_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] : "",
                                                'aadhar_number' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : "",
                                                'dob_source' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'])) ? $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] : "",
                                                'is_child_disabled' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] : "",
                                                'disability_type' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_disability_type'])) ? $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] : "",
                                                /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'seeing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_seeing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] : "",
                                                'hearing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_hearing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] : "",
                                                'walking_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_walking_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] : "",
                                                'fine_motor_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] : "",
                                                'comm_understanding_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] : "",
                                                'comm_understood_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] : "",
                                                'concentrating_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] : "",
                                                'accepting_change_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] : "",
                                                'behaviour_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] : "",
                                                'making_friends_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] : "",
                                                'work_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'])) ? $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] : "",
                                                'is_child_engaged' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] : "",
                                                /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'education_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_education_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_education_status'] : "",
                                                /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'enrolled_class' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] : "",
                                                'enrolled_institute' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] : "",
                                                'is_commuting_outside' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] : "",
                                                'mode_of_transport' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] : "",
                                                'school_distance' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) ? $children_detail['OoscChildrenTempDetail']['ocd_school_distance'] : "",
                                                /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'dropout_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] : "",
                                                'covid_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] : "",
                                                'covid_impact_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] : "",
                                                'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                'child_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_status']) ? explode(',',$children_detail['OoscChildrenTempDetail']['ocd_child_status']) : array(),
                                                'reason1' => !empty($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] : "",
                                                'reason2' => !empty($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] : "",
                                                'child_date_updated' => !empty($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) ? $children_detail['OoscChildrenTempDetail']['ocd_date_updated'] : "",
                                                //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                'approval_status' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                                'disapproval_reason' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                                //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                'planning_details' => array(
                                                    'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                    'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                    'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                ),
                                                'enrolment_details' => array(
                                                    'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                    'where_enrol_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration'] : "",
                                                    'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                    'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                    'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                    'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                    'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
                                                    'admission_number' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_number'] : "",
                                                    'no_admission_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason'] : "",
                                                ),
                                                'monitoring_details' => array(
                                                    'last_followup_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_date'] : "",
                                                    'child_received_materials' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) ? $children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] : "",
                                                    'last_followup_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] : "",
                                                    'learning_progress' => !empty($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) ? $children_detail['OoscChildrenTempDetail']['ocd_learning_progress'] : "",
                                                ),
                                                'mainstreaming_details' => array(
                                                    'mainstream_udise_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'] : "",
                                                    'mainstream_institute_name' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'] : "",
                                                    'mainstream_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_date'] : "",
                                                    'mainstream_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_status'] : "",
                                                ),
                                            );
                                        }
                                    }
                                    //Survey List
                                    $listSurvey[] = array(
                                        'id' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_id']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_id'] : "",
                                        'habitation_id' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_habitation_id'] : "",
                                        //'surveyor_name' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                        //'surveyor_designation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                        //'surveyor_mobile' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
                                        'household_code' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_code']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_code']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_code'] : "",
                                        'household_head' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_head']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_head']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_head'] : "",
                                        'household_mobile1' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1'] : "",
                                        'household_mobile2' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2'] : "",
                                        'gender' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] : "",
                                        'marital_status' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_marital_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_marital_status']) ? $survey_details['OoscHouseholdTempDetail']['ohd_marital_status'] : "",
                                        'religion' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_religion']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_religion']) ? $survey_details['OoscHouseholdTempDetail']['ohd_religion'] : "",
                                        'social_group' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_social_group']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_social_group']) ? $survey_details['OoscHouseholdTempDetail']['ohd_social_group'] : "",
                                        'main_occupation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_main_occupation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_main_occupation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_main_occupation'] : "",
                                        'is_in_bpl' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) ? $survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'] : "",
                                        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        'total_members' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_total_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_total_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_total_members'] : "",
                                        'total_male' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_male_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_male_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_male_members'] : "",
                                        'total_female' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_female_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_female_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_female_members'] : "",
                                        'total_transgender' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_transgender_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_transgender_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_transgender_members'] : "",
                                        //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                        '3_5_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                        '6_10_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] : "",
                                        '11_13_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] : "",
                                        '14_15_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] : "",
                                        '16_17_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] : "",
                                        '18_plus_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] : "",
                                        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        
                                        //BOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                        //3-5 Years Details
                                        'population_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] : "0",
                                        'population_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] : "0",
                                        'govt_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] : "0",
                                        'govt_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] : "0",
                                        'pvt_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] : "0",
                                        'pvt_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] : "0",
                                        'non_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] : "0",
                                        'non_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] : "0",
                                        'oosc_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] : "0",
                                        'oosc_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] : "0",
                                        'drop_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] : "0",
                                        'drop_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] : "0",
                                        
                                        //6-10 Years Details
                                        'population_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] : "0",
                                        'population_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] : "0",
                                        'govt_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] : "0",
                                        'govt_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] : "0",
                                        'pvt_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] : "0",
                                        'pvt_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] : "0",
                                        'non_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] : "0",
                                        'non_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] : "0",
                                        'oosc_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] : "0",
                                        'oosc_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] : "0",
                                        'drop_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] : "0",
                                        'drop_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] : "0",
                                        
                                        //11-13 Years Details
                                        'population_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] : "0",
                                        'population_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] : "0",
                                        'govt_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] : "0",
                                        'govt_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] : "0",
                                        'pvt_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] : "0",
                                        'pvt_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] : "0",
                                        'non_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] : "0",
                                        'non_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] : "0",
                                        'oosc_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] : "0",
                                        'oosc_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] : "0",
                                        'drop_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] : "0",
                                        'drop_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] : "0",
                                        
                                        //14-15 Years Details
                                        'population_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] : "0",
                                        'population_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] : "0",
                                        'govt_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] : "0",
                                        'govt_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] : "0",
                                        'pvt_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] : "0",
                                        'pvt_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] : "0",
                                        'non_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] : "0",
                                        'non_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] : "0",
                                        'oosc_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] : "0",
                                        'oosc_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] : "0",
                                        'drop_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] : "0",
                                        'drop_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] : "0",
                                        
                                        //16-17 Years Details
                                        'population_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] : "0",
                                        'population_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'] : "0",
                                        'govt_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] : "0",
                                        'govt_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'] : "0",
                                        'pvt_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] : "0",
                                        'pvt_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'] : "0",
                                        'non_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] : "0",
                                        'non_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'] : "0",
                                        'oosc_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] : "0",
                                        'oosc_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] : "0",
                                        'drop_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] : "0",
                                        'drop_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'] : "0",
                                        
                                        'is_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] : "",//added it for the OOSC JH
                                        //EOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                        
                                        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        'migration_category' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) ? $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] : "",
                                        'when_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_when_migrated'] : "",
                                        'when_return' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) ? $survey_details['OoscHouseholdTempDetail']['ohd_when_return'] : "",
                                        'where_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] : "",
                                        'state_where_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) ? $survey_details['OoscHouseholdTempDetail']['ohd_outside_state'] : "",
                                        'who_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_who_migrated'] : "",
                                        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        
                                        'latitude' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_latitude']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_latitude'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_latitude'] : '',
                                        'longitude' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_longitude']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_longitude'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_longitude'] : '',
                                        //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                        'approval_status' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                        'disapproval_reason' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                        //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                        'household_date_updated' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_date_updated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_date_updated'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_date_updated'] : '',
                                        'children' => $childrenSurvey,
                                    );
                                }

                                $output['response'] = array(
                                    'status' => 'success',
                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1120', isset($params['language_code']) ? $params['language_code'] : ''),
                                    'message_code' => '1120',
                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    'timestamp' => date("Y-m-d H:i:s"),
                                    'user_id' => $user_id,
                                    'survey_id' => $survey_id,
                                    'habitation_id' => $habitation_id,
                                    'survey' => $listSurvey
                                );
                            } else {
                                //Send All Survey details related to user and provided area id
                                $userAccessDiseCodes = array();
                                //(6) 'Monitoring Officer' (Block)
                                if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {   
                                    $survey_details_direct = $this->OoscHouseholdTempDetail->getAllSurveyDetailsByBlock($regionalDetails[0]['oosc_blocks']['ob_id'], $params['fetch_type'], $params['last_fetch_time'], $current_survey_year);
                                    
                                    //To get all dise code for this user
                                    $allDiseCodes = $this->OoscDiseCode->getDiseCodeByBlock($regionalDetails[0]['oosc_blocks']['ob_id']);
                                    if(!empty($allDiseCodes)){
                                        foreach($allDiseCodes as $diseCodes){
                                            $userAccessDiseCodes[] = $diseCodes['OoscDiseCode']['odc_dise_code'];
                                        }
                                    }
                                }
                                //(7) 'Planning Officer' (Village)
                                else if($getUserDetails['OoscUser']['ou_user_type_id'] == '7') {
                                    
                                    //BOC: Made changes by Arihant Jain on 07-Dec-2021 to reduce the query time (PM ID: 126295)
                                    //Old code is in else so that it can run if dise code id does not exist in the user area table for user 7 and 8. Although it will not happen but kept in else for safe side.
                                    if(isset($getUserDetails['OoscUserArea']['oua_dise_code_id']) && $getUserDetails['OoscUserArea']['oua_dise_code_id'] != ''){
                                        $user_mapped_village_array = array();
                                        $all_mapped_villages = $this->OoscDiseCodeToVillage->getVillagesByDiseCodeId($getUserDetails['OoscUserArea']['oua_dise_code_id']);
                                        if(count($all_mapped_villages) > 0) {
                                            foreach ($all_mapped_villages as $all_mapped_village) {
                                                $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                            }
                                        }
                                    }else{
                                        $user_mapped_village_array = array();
                                        $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                        if(count($all_mapped_villages) > 0) {
                                            foreach ($all_mapped_villages as $all_mapped_village) {
                                                $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                            }
                                        }
                                    }
                                    
                                    $survey_details_direct = $this->OoscHouseholdTempDetail->getAllSurveyDetailsByVillage($user_mapped_village_array, $params['fetch_type'], $params['last_fetch_time'], $current_survey_year);
                                    
                                    //To get dise code for this user
                                    $userAreaDetails = $this->OoscUserArea->getUserAreasList($user_id);
                                    if(isset($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id']) && $userAreaDetails[0]['OoscUserArea']['oua_dise_code_id'] != ''){
                                        $userUdiseCode = $this->OoscDiseCode->getDiseCode($userAreaDetails[0]['OoscUserArea']['oua_dise_code_id']);
                                        if(!empty($userUdiseCode) && $userUdiseCode['OoscDiseCode']['odc_dise_code'] != ''){
                                            $userAccessDiseCodes[] = $userUdiseCode['OoscDiseCode']['odc_dise_code'];
                                        }
                                    }
                                }
                                
                                $survey_all_child_add = array();
                                if (isset($survey_details_direct) && !empty($survey_details_direct)) {
                                    foreach ($survey_details_direct as $survey_detail_direct) {
                                        $survey_all_child_add[] = $survey_detail_direct['OoscHouseholdTempDetail']['ohd_id'];
                                    }
                                }

                                $householdIds = array();
                                $householdIdsByDiseCodeData = $this->OoscChildrenTempDetail->getHouseholdIdsByDiseCode($userAccessDiseCodes);
                                if(!empty($householdIdsByDiseCodeData)){
                                    foreach($householdIdsByDiseCodeData as $householdIdsByDiseCode){
                                        $householdIds[] = $householdIdsByDiseCode['OoscChildrenTempDetail']['ocd_household_id'];
                                    }
                                }
                                $survey_details_by_udise = $this->OoscHouseholdTempDetail->getHouseholdsByIdsForSurvey($householdIds, $params['fetch_type'], $params['last_fetch_time'], $current_survey_year);
                                
                                if(is_array($survey_details_by_udise) && !empty($survey_details_by_udise)){
                                    $survey_details = array_merge($survey_details_direct, $survey_details_by_udise);
                                }else{
                                    $survey_details = $survey_details_direct;
                                }
                                
                                $surveyRemoveDuplicateEntry = array();
                                if (isset($survey_details) && !empty($survey_details)) {
                                    foreach ($survey_details as $survey_detail) {
                                        
                                    if(!in_array($survey_detail['OoscHouseholdTempDetail']['ohd_id'], $surveyRemoveDuplicateEntry)){
                                        $surveyRemoveDuplicateEntry[] =  $survey_detail['OoscHouseholdTempDetail']['ohd_id'];
                                        
                                        $childrenSurvey = array();
                                        //Get All Children details for household
                                        if(in_array($survey_detail['OoscHouseholdTempDetail']['ohd_id'], $survey_all_child_add)){
                                            $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($user_id, $survey_detail['OoscHouseholdTempDetail']['ohd_id'], $added_to_coaching, $added_to_school);
                                        }else{
                                            $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($user_id, $survey_detail['OoscHouseholdTempDetail']['ohd_id'], $added_to_coaching, $added_to_school, 1, $userAccessDiseCodes);
                                        }
                                        
                                        //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                        if(isset($children_details) && !empty($children_details)){
                                                foreach($children_details as $childrenKey => $children_data){
                                                        $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                                                }
                                        }
                                        //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                        
                                        if (isset($children_details) && !empty($children_details)) {
                                            foreach ($children_details as $children_detail) {
                                                $childrenSurvey[] = array(
                                                    'id' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_id']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_id'])) ? $children_detail['OoscChildrenTempDetail']['ocd_id'] : "",
                                                    'household_code' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_household_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_household_code'])) ? $children_detail['OoscChildrenTempDetail']['ocd_household_code'] : "",
                                                    's_no' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_sno']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_sno'])) ? $children_detail['OoscChildrenTempDetail']['ocd_sno'] : "",
                                                    'child_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_child_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_child_name'] : "",
                                                    'father_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_father_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_father_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_father_name'] : "",
                                                    'mother_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mother_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] : "",
                                                    'dob' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? date("d-m-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : "",
                                                    'age' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_age']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] : "",
                                                    'gender' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_gender']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_gender'])) ? $children_detail['OoscChildrenTempDetail']['ocd_gender'] : "",
                                                    'marital_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_marital_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] : "",
                                                    'aadhar_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] : "",
                                                    'aadhar_number' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : "",
                                                    'dob_source' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'])) ? $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] : "",
                                                    'is_child_disabled' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] : "",
                                                    'disability_type' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_disability_type'])) ? $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] : "",
                                                    /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                    'seeing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_seeing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] : "",
                                                    'hearing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_hearing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] : "",
                                                    'walking_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_walking_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] : "",
                                                    'fine_motor_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] : "",
                                                    'comm_understanding_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] : "",
                                                    'comm_understood_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] : "",
                                                    'concentrating_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] : "",
                                                    'accepting_change_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] : "",
                                                    'behaviour_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] : "",
                                                    'making_friends_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] : "",
                                                    'work_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'])) ? $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] : "",
                                                    'is_child_engaged' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] : "",
                                                     /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                    'education_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_education_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_education_status'] : "",
                                                    /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                    'enrolled_class' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] : "",
                                                    'enrolled_institute' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] : "",
                                                    'is_commuting_outside' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] : "",
                                                    'mode_of_transport' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] : "",
                                                    'school_distance' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) ? $children_detail['OoscChildrenTempDetail']['ocd_school_distance'] : "",
                                                     /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                    'dropout_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] : "",
                                                    'covid_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] : "",
                                                    'covid_impact_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] : "",
                                                    'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                    'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                    'child_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_status']) ? explode(',',$children_detail['OoscChildrenTempDetail']['ocd_child_status']) : array(),
                                                    'reason1' => !empty($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] : "",
                                                    'reason2' => !empty($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] : "",
                                                    'child_date_updated' => !empty($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) ? $children_detail['OoscChildrenTempDetail']['ocd_date_updated'] : "",
                                                    //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                    'approval_status' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                                    'disapproval_reason' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                                    //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                    'planning_details' => array(
                                                        'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                        'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                        'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                    ),
                                                    'enrolment_details' => array(
                                                        'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                        'where_enrol_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration'] : "",
                                                        'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                        'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                        'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                        'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                        'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
                                                        'admission_number' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_number'] : "",
                                                        'no_admission_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason'] : "",
                                                    ),
                                                    'monitoring_details' => array(
                                                        'last_followup_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_date'] : "",
                                                        'child_received_materials' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) ? $children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] : "",
                                                        'last_followup_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] : "",
                                                        'learning_progress' => !empty($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) ? $children_detail['OoscChildrenTempDetail']['ocd_learning_progress'] : "",
                                                    ),
                                                    'mainstreaming_details' => array(
                                                        'mainstream_udise_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'] : "",
                                                        'mainstream_institute_name' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'] : "",
                                                        'mainstream_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_date'] : "",
                                                        'mainstream_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_status'] : "",
                                                    ),
                                                );
                                            }
                                        }
                                        //Survey List
                                        $listSurvey[] = array(
                                            'id' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_id']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_id']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_id'] : "",
                                            'habitation_id' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id'] : "",
                                            //'surveyor_name' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                            //'surveyor_designation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                            //'surveyor_mobile' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
                                            'household_code' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_code']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_code']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_code'] : "",
                                            'household_head' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_head']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_head']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_head'] : "",
                                            'household_mobile1' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1'] : "",
                                            'household_mobile2' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2'] : "",                                            
                                            'gender' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_gender']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_gender']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_gender'] : "",
                                            'marital_status' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_marital_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_marital_status']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_marital_status'] : "",
                                            'religion' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_religion']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_religion']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_religion'] : "",
                                            'social_group' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_social_group']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_social_group']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_social_group'] : "",
                                            'main_occupation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation'] : "",
                                            'is_in_bpl' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl'] : "",
                                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'total_members' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_total_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_total_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_total_members'] : "",
                                            'total_male' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_male_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_male_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_male_members'] : "",
                                            'total_female' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_female_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_female_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_female_members'] : "",
                                            'total_transgender' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members'] : "",
                                            //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                            '3_5_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                            '6_10_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] : "",
                                            '11_13_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] : "",
                                            '14_15_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] : "",
                                            '16_17_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] : "",
                                            '18_plus_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] : "",
                                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            //BOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                            //3-5 Years Details
                                            'population_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] : "0",
                                            'population_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] : "0",
                                            'govt_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] : "0",
                                            'govt_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] : "0",
                                            'pvt_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] : "0",
                                            'pvt_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] : "0",
                                            'non_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] : "0",
                                            'non_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] : "0",
                                            'oosc_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] : "0",
                                            'oosc_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] : "0",
                                            'drop_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] : "0",
                                            'drop_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] : "0",
                                            //6-10 Years Details
                                            'population_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] : "0",
                                            'population_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] : "0",
                                            'govt_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] : "0",
                                            'govt_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] : "0",
                                            'pvt_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] : "0",
                                            'pvt_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] : "0",
                                            'non_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] : "0",
                                            'non_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] : "0",
                                            'oosc_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] : "0",
                                            'oosc_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] : "0",
                                            'drop_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] : "0",
                                            'drop_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] : "0",
                                            //11-13 Years Details
                                            'population_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] : "0",
                                            'population_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] : "0",
                                            'govt_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] : "0",
                                            'govt_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] : "0",
                                            'pvt_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] : "0",
                                            'pvt_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] : "0",
                                            'non_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] : "0",
                                            'non_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] : "0",
                                            'oosc_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] : "0",
                                            'oosc_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] : "0",
                                            'drop_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] : "0",
                                            'drop_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] : "0",
                                            //14-15 Years Details
                                            'population_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] : "0",
                                            'population_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] : "0",
                                            'govt_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] : "0",
                                            'govt_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] : "0",
                                            'pvt_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] : "0",
                                            'pvt_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] : "0",
                                            'non_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] : "0",
                                            'non_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] : "0",
                                            'oosc_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] : "0",
                                            'oosc_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] : "0",
                                            'drop_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] : "0",
                                            'drop_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] : "0",
                                            //16-17 Years Details
                                            'population_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] : "0",
                                            'population_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls'] : "0",
                                            'govt_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] : "0",
                                            'govt_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'] : "0",
                                            'pvt_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] : "0",
                                            'pvt_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'] : "0",
                                            'non_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] : "0",
                                            'non_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'] : "0",
                                            'oosc_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] : "0",
                                            'oosc_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] : "0",
                                            'drop_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] : "0",
                                            'drop_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'] : "0",
                                            'is_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated'] : "", //added it for the OOSC JH
                                            //EOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'migration_category' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_migration_category']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_migration_category']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_migration_category'] : "",
                                            'when_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated'] : "",
                                            'when_return' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_when_return']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_when_return']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_when_return'] : "",
                                            'where_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated'] : "",
                                            'state_where_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_outside_state']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_outside_state']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_outside_state'] : "",
                                            'who_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated'] : "",
                                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'latitude' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_latitude']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_latitude'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_latitude'] : '',
                                            'longitude' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_longitude']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_longitude'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_longitude'] : '',
                                            //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                            'approval_status' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                            'disapproval_reason' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                            //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                            'household_date_updated' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_date_updated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_date_updated'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_date_updated'] : '',
                                            'children' => $childrenSurvey,
                                        );
                                        
                                    }
                                    }
                                }

                                $output['response'] = array(
                                    'status' => 'success',
                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1120', isset($params['language_code']) ? $params['language_code'] : ''),
                                    'message_code' => '1120',
                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    'timestamp' => date("Y-m-d H:i:s"),
                                    'user_id' => $user_id,
                                    'habitation_id' => $habitation_id,
                                    'survey' => $listSurvey
                                );
                                
                            }
                        }
                    }
                    else {
                        //Check if Survey ID provided
                        if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                            //Get Survey details
                            $survey_id = $params['survey_id'];
                            $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails($user_id, $habitation_id, $survey_id, $current_survey_year);
                            if (isset($survey_details) && !empty($survey_details)) {
                                $childrenSurvey = array();
                                //Get All Children details for household
                                $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($user_id, $survey_details['OoscHouseholdTempDetail']['ohd_id'], $added_to_coaching, $added_to_school);
                                
                                //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                if(isset($children_details) && !empty($children_details)){
                                        foreach($children_details as $childrenKey => $children_data){                        
                                                $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                                        }
                                }
                                //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                
                                if (isset($children_details) && !empty($children_details)) {
                                    foreach ($children_details as $children_detail) {
                                        $childrenSurvey[] = array(
                                            'id' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_id']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_id'])) ? $children_detail['OoscChildrenTempDetail']['ocd_id'] : "",
                                            'household_code' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_household_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_household_code'])) ? $children_detail['OoscChildrenTempDetail']['ocd_household_code'] : "",
                                            's_no' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_sno']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_sno'])) ? $children_detail['OoscChildrenTempDetail']['ocd_sno'] : "",
                                            'child_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_child_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_child_name'] : "",
                                            'father_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_father_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_father_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_father_name'] : "",
                                            'mother_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mother_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] : "",
                                            'dob' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? date("d-m-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : "",
                                            'age' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_age']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] : "",
                                            'gender' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_gender']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_gender'])) ? $children_detail['OoscChildrenTempDetail']['ocd_gender'] : "",
                                            'marital_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_marital_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] : "",
                                            'aadhar_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] : "",
                                            'aadhar_number' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : "",
                                            'dob_source' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'])) ? $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] : "",
                                            'is_child_disabled' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] : "",
                                            'disability_type' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_disability_type'])) ? $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] : "",
                                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'seeing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_seeing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] : "",
                                            'hearing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_hearing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] : "",
                                            'walking_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_walking_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] : "",
                                            'fine_motor_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] : "",
                                            'comm_understanding_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] : "",
                                            'comm_understood_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] : "",
                                            'concentrating_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] : "",
                                            'accepting_change_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] : "",
                                            'behaviour_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] : "",
                                            'making_friends_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] : "",
                                            'work_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'])) ? $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] : "",
                                            'is_child_engaged' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] : "",
                                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'education_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_education_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_education_status'] : "",
                                            /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'enrolled_class' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] : "",
                                            'enrolled_institute' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] : "",
                                            'is_commuting_outside' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] : "",
                                            'mode_of_transport' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] : "",
                                            'school_distance' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) ? $children_detail['OoscChildrenTempDetail']['ocd_school_distance'] : "",
                                            /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                            'dropout_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] : "",
                                            'covid_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] : "",
                                            'covid_impact_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] : "",
                                            'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                            'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                            'child_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_status']) ? explode(',',$children_detail['OoscChildrenTempDetail']['ocd_child_status']) : array(),
                                            'reason1' => !empty($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] : "",
                                            'reason2' => !empty($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] : "",
                                            'child_date_updated' => !empty($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) ? $children_detail['OoscChildrenTempDetail']['ocd_date_updated'] : "",
                                            //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                            'approval_status' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                            'disapproval_reason' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                            //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                            'planning_details' => array(
                                                'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                            ),
                                            'enrolment_details' => array(
                                                'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                'where_enrol_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration'] : "",
                                                'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
                                                'admission_number' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_number'] : "",
                                                'no_admission_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason'] : "",
                                            ),
                                            'monitoring_details' => array(
                                                'last_followup_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_date'] : "",
                                                'child_received_materials' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) ? $children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] : "",
                                                'last_followup_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] : "",
                                                'learning_progress' => !empty($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) ? $children_detail['OoscChildrenTempDetail']['ocd_learning_progress'] : "",
                                            ),
                                            'mainstreaming_details' => array(
                                                'mainstream_udise_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'] : "",
                                                'mainstream_institute_name' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'] : "",
                                                'mainstream_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_date'] : "",
                                                'mainstream_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_status'] : "",
                                            ),
                                        );
                                    }
                                }
                                //Survey List
                                $listSurvey[] = array(
                                    'id' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_id']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_id'] : "",
                                    'habitation_id' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_habitation_id'] : "",
                                    //'surveyor_name' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                    //'surveyor_designation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                    //'surveyor_mobile' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
                                    'household_code' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_code']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_code']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_code'] : "",
                                    'household_head' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_head']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_head']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_head'] : "",
                                    'household_mobile1' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1'] : "",
                                    'household_mobile2' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2'] : "",
                                    'gender' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] : "",
                                    'marital_status' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_marital_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_marital_status']) ? $survey_details['OoscHouseholdTempDetail']['ohd_marital_status'] : "",
                                    'religion' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_religion']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_religion']) ? $survey_details['OoscHouseholdTempDetail']['ohd_religion'] : "",
                                    'social_group' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_social_group']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_social_group']) ? $survey_details['OoscHouseholdTempDetail']['ohd_social_group'] : "",
                                    'main_occupation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_main_occupation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_main_occupation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_main_occupation'] : "",
                                    'is_in_bpl' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) ? $survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'] : "",
                                    /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                    'total_members' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_total_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_total_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_total_members'] : "",
                                    'total_male' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_male_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_male_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_male_members'] : "",
                                    'total_female' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_female_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_female_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_female_members'] : "",
                                    'total_transgender' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_transgender_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_transgender_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_transgender_members'] : "",
                                    //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                    '3_5_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                    '6_10_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] : "",
                                    '11_13_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] : "",
                                    '14_15_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] : "",
                                    '16_17_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] : "",
                                    '18_plus_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] : "",
                                    /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                    //BOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                    //3-5 Years Details
                                    'population_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] : "0",
                                    'population_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] : "0",
                                    'govt_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] : "0",
                                    'govt_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] : "0",
                                    'pvt_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] : "0",
                                    'pvt_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] : "0",
                                    'non_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] : "0",
                                    'non_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] : "0",
                                    'oosc_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] : "0",
                                    'oosc_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] : "0",
                                    'drop_boys_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] : "0",
                                    'drop_girls_35' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] : "0",
                                    //6-10 Years Details
                                    'population_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] : "0",
                                    'population_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] : "0",
                                    'govt_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] : "0",
                                    'govt_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] : "0",
                                    'pvt_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] : "0",
                                    'pvt_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] : "0",
                                    'non_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] : "0",
                                    'non_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] : "0",
                                    'oosc_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] : "0",
                                    'oosc_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] : "0",
                                    'drop_boys_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] : "0",
                                    'drop_girls_610' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] : "0",
                                    //11-13 Years Details
                                    'population_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] : "0",
                                    'population_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] : "0",
                                    'govt_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] : "0",
                                    'govt_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] : "0",
                                    'pvt_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] : "0",
                                    'pvt_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] : "0",
                                    'non_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] : "0",
                                    'non_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] : "0",
                                    'oosc_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] : "0",
                                    'oosc_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] : "0",
                                    'drop_boys_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] : "0",
                                    'drop_girls_1113' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] : "0",
                                    //14-15 Years Details
                                    'population_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] : "0",
                                    'population_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] : "0",
                                    'govt_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] : "0",
                                    'govt_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] : "0",
                                    'pvt_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] : "0",
                                    'pvt_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] : "0",
                                    'non_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] : "0",
                                    'non_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] : "0",
                                    'oosc_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] : "0",
                                    'oosc_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] : "0",
                                    'drop_boys_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] : "0",
                                    'drop_girls_1415' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] : "0",
                                    //16-17 Years Details
                                    'population_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] : "0",
                                    'population_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'] : "0",
                                    'govt_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] : "0",
                                    'govt_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'] : "0",
                                    'pvt_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] : "0",
                                    'pvt_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'] : "0",
                                    'non_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] : "0",
                                    'non_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'] : "0",
                                    'oosc_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] : "0",
                                    'oosc_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] : "0",
                                    'drop_boys_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] : "0",
                                    'drop_girls_1617' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) ? $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'] : "0",
                                    'is_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] : "", //added it for the OOSC JH
                                    //EOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                    /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                    'migration_category' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) ? $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] : "",
                                    'when_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_when_migrated'] : "",
                                    'when_return' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) ? $survey_details['OoscHouseholdTempDetail']['ohd_when_return'] : "",
                                    'where_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] : "",
                                    'state_where_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) ? $survey_details['OoscHouseholdTempDetail']['ohd_outside_state'] : "",
                                    'who_migrated' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) ? $survey_details['OoscHouseholdTempDetail']['ohd_who_migrated'] : "",
                                    /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                    'latitude' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_latitude']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_latitude'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_latitude'] : '',
                                    'longitude' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_longitude']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_longitude'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_longitude'] : '',
                                    //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                    'approval_status' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                    'disapproval_reason' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                    //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                    'household_date_updated' => (!empty($survey_details['OoscHouseholdTempDetail']['ohd_date_updated']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_date_updated'])) ? $survey_details['OoscHouseholdTempDetail']['ohd_date_updated'] : '',
                                    'children' => $childrenSurvey,
                                );
                            }

                            $output['response'] = array(
                                'status' => 'success',
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1120', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => '1120',
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'timestamp' => date("Y-m-d H:i:s"),
                                'user_id' => $user_id,
                                'survey_id' => $survey_id,
                                'habitation_id' => $habitation_id,
                                'survey' => $listSurvey
                            );
                        } else {
                            //Send All Survey details related to user and provided area id
                            $survey_details = $this->OoscHouseholdTempDetail->getAllSurveyDetails($user_id, $habitation_id, $params['fetch_type'], $params['last_fetch_time'], $current_survey_year);
                            if (isset($survey_details) && !empty($survey_details)) {
                                foreach ($survey_details as $survey_detail) {
                                    $childrenSurvey = array();
                                    //Get All Children details for household
                                    $children_details = $this->OoscChildrenTempDetail->getAllChildrenDetails($user_id, $survey_detail['OoscHouseholdTempDetail']['ohd_id'], $added_to_coaching, $added_to_school);
                                    
                                    //BOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                    if(isset($children_details) && !empty($children_details)){
                                            foreach($children_details as $childrenKey => $children_data){                        
                                                    $children_details[$childrenKey]['OoscChildrenTempDetail']['ocd_aadhaar_number'] = $this->decryptAdharNumber($children_data['OoscChildrenTempDetail']['ocd_aadhaar_number']);
                                            }
                                    }
                                    //EOC: To decrypt the Adhar Number before saving on front end (Arihant Jain on 29-Dec-2020)
                                    
                                    if (isset($children_details) && !empty($children_details)) {
                                        foreach ($children_details as $children_detail) {
                                            $childrenSurvey[] = array(
                                                'id' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_id']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_id'])) ? $children_detail['OoscChildrenTempDetail']['ocd_id'] : "",
                                                'household_code' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_household_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_household_code'])) ? $children_detail['OoscChildrenTempDetail']['ocd_household_code'] : "",
                                                's_no' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_sno']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_sno'])) ? $children_detail['OoscChildrenTempDetail']['ocd_sno'] : "",
                                                'child_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_child_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_child_name'] : "",
                                                'father_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_father_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_father_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_father_name'] : "",
                                                'mother_name' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mother_name'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] : "",
                                                'dob' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? date("d-m-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])) : "",
                                                'age' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_age']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob'])) ? $children_detail['OoscChildrenTempDetail']['ocd_age'] : "",
                                                'gender' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_gender']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_gender'])) ? $children_detail['OoscChildrenTempDetail']['ocd_gender'] : "",
                                                'marital_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_marital_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] : "",
                                                'aadhar_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] : "",
                                                'aadhar_number' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'])) ? $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number'] : "",
                                                'dob_source' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'])) ? $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] : "",
                                                'is_child_disabled' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] : "",
                                                'disability_type' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_disability_type'])) ? $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] : "",
                                                /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'seeing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_seeing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] : "",
                                                'hearing_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_hearing_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] : "",
                                                'walking_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_walking_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] : "",
                                                'fine_motor_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] : "",
                                                'comm_understanding_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] : "",
                                                'comm_understood_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] : "",
                                                'concentrating_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] : "",
                                                'accepting_change_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] : "",
                                                'behaviour_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] : "",
                                                'making_friends_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] : "",
                                                'work_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'])) ? $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] : "",
                                                'is_child_engaged' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] : "",
                                                /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'education_status' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_education_status'])) ? $children_detail['OoscChildrenTempDetail']['ocd_education_status'] : "",
                                                /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                'enrolled_class' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] : "",
                                                'enrolled_institute' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'])) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] : "",
                                                'is_commuting_outside' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'])) ? $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] : "",
                                                'mode_of_transport' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'])) ? $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] : "",
                                                'school_distance' => (!empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) ? $children_detail['OoscChildrenTempDetail']['ocd_school_distance'] : "",
                                                /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                                //EOC: Code commented by Akash as not needed in OOSC Jharkhand - on 25-Nov-2020
                                                'dropout_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] : "",
                                                'covid_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] : "",
                                                'covid_impact_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] : "",
                                                'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                'child_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_status']) ? explode(',', $children_detail['OoscChildrenTempDetail']['ocd_child_status']) : array(),
                                                'reason1' => !empty($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] : "",
                                                'reason2' => !empty($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] : "",
                                                'child_date_updated' => !empty($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_date_updated']) ? $children_detail['OoscChildrenTempDetail']['ocd_date_updated'] : "",
                                                //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                'approval_status' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                                'disapproval_reason' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                                //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                                'planning_details' => array(
                                                    'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
                                                    'enroll_plan_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] : "",
                                                    'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                ),
                                                'enrolment_details' => array(
                                                    'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                    'where_enrol_duration' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol_duration'] : "",
                                                    'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                    'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                    'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                    'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                    'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
                                                    'admission_number' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_number']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_number'] : "",
                                                    'no_admission_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_no_admission_reason'] : "",
                                                ),
                                                'monitoring_details' => array(
                                                    'last_followup_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_date'] : "",
                                                    'child_received_materials' => !empty($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_child_received_materials']) ? $children_detail['OoscChildrenTempDetail']['ocd_child_received_materials'] : "",
                                                    'last_followup_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_last_followup_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_last_followup_status'] : "",
                                                    'learning_progress' => !empty($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_learning_progress']) ? $children_detail['OoscChildrenTempDetail']['ocd_learning_progress'] : "",
                                                ),
                                                'mainstreaming_details' => array(
                                                    'mainstream_udise_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_udise_code'] : "",
                                                    'mainstream_institute_name' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_institute_name'] : "",
                                                    'mainstream_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_date'] : "",
                                                    'mainstream_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_mainstream_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_mainstream_status'] : "",
                                                ),
                                            );
                                        }
                                    }
                                    //Survey List
                                    $listSurvey[] = array(
                                        'id' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_id']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_id']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_id'] : "",
                                        'habitation_id' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_habitation_id'] : "",
                                        //'surveyor_name' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                        //'surveyor_designation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                        //'surveyor_mobile' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
                                        'household_code' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_code']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_code']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_code'] : "",
                                        'household_head' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_head']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_head']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_head'] : "",
                                        'household_mobile1' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile1'] : "",
                                        'household_mobile2' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_mobile2'] : "",
                                        'gender' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_household_gender']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_household_gender']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_household_gender'] : "",
                                        'marital_status' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_marital_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_marital_status']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_marital_status'] : "",
                                        'religion' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_religion']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_religion']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_religion'] : "",
                                        'social_group' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_social_group']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_social_group']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_social_group'] : "",
                                        'main_occupation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_main_occupation'] : "",
                                        'is_in_bpl' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_is_in_bpl'] : "",
                                        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        'total_members' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_total_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_total_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_total_members'] : "",
                                        'total_male' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_male_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_male_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_male_members'] : "",
                                        'total_female' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_female_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_female_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_female_members'] : "",
                                        'total_transgender' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_transgender_members'] : "",
                                        //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                        '3_5_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                        '6_10_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] : "",
                                        '11_13_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] : "",
                                        '14_15_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] : "",
                                        '16_17_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] : "",
                                        '18_plus_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] : "",
                                        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        //BOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                        //3-5 Years Details
                                        'population_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] : "0",
                                        'population_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] : "0",
                                        'govt_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] : "0",
                                        'govt_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] : "0",
                                        'pvt_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] : "0",
                                        'pvt_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] : "0",
                                        'non_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] : "0",
                                        'non_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] : "0",
                                        'oosc_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] : "0",
                                        'oosc_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] : "0",
                                        'drop_boys_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] : "0",
                                        'drop_girls_35' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] : "0",
                                        //6-10 Years Details
                                        'population_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] : "0",
                                        'population_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] : "0",
                                        'govt_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] : "0",
                                        'govt_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] : "0",
                                        'pvt_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] : "0",
                                        'pvt_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] : "0",
                                        'non_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] : "0",
                                        'non_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] : "0",
                                        'oosc_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] : "0",
                                        'oosc_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] : "0",
                                        'drop_boys_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] : "0",
                                        'drop_girls_610' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] : "0",
                                        //11-13 Years Details
                                        'population_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] : "0",
                                        'population_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] : "0",
                                        'govt_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] : "0",
                                        'govt_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] : "0",
                                        'pvt_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] : "0",
                                        'pvt_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] : "0",
                                        'non_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] : "0",
                                        'non_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] : "0",
                                        'oosc_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] : "0",
                                        'oosc_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] : "0",
                                        'drop_boys_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] : "0",
                                        'drop_girls_1113' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] : "0",
                                        //14-15 Years Details
                                        'population_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] : "0",
                                        'population_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] : "0",
                                        'govt_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] : "0",
                                        'govt_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] : "0",
                                        'pvt_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] : "0",
                                        'pvt_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] : "0",
                                        'non_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] : "0",
                                        'non_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] : "0",
                                        'oosc_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] : "0",
                                        'oosc_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] : "0",
                                        'drop_boys_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] : "0",
                                        'drop_girls_1415' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] : "0",
                                        //16-17 Years Details
                                        'population_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] : "0",
                                        'population_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_population_girls'] : "0",
                                        'govt_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] : "0",
                                        'govt_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'] : "0",
                                        'pvt_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] : "0",
                                        'pvt_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'] : "0",
                                        'non_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] : "0",
                                        'non_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'] : "0",
                                        'oosc_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] : "0",
                                        'oosc_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] : "0",
                                        'drop_boys_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] : "0",
                                        'drop_girls_1617' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'] : "0",
                                        'is_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_is_migrated'] : "", //added it for the OOSC JH
                                        //EOC: Added the new fields by Akash for the OOSC JH - on 25-Nov-2020
                                        /*BOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        'migration_category' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_migration_category']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_migration_category']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_migration_category'] : "",
                                        'when_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_when_migrated'] : "",
                                        'when_return' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_when_return']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_when_return']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_when_return'] : "",
                                        'where_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_where_migrated'] : "",
                                        'state_where_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_outside_state']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_outside_state']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_outside_state'] : "",
                                        'who_migrated' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_who_migrated'] : "",
                                        /*EOC: Code uncommented by Arihant Jain for OOSC Gujrat - on 21-Dec-2020*/
                                        'latitude' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_latitude']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_latitude'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_latitude'] : '',
                                        'longitude' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_longitude']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_longitude'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_longitude'] : '',
                                        //BOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                        'approval_status' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_approval_status'] : '',
                                        'disapproval_reason' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_disapproval_reason'] : '',
                                        //EOC: Made changes to send the approval status and reason in the children and household both details so that in the mobile app filter fucntionality can by provided. By Akash Roshan On 13-November-2020 PM ID: 119818
                                        'household_date_updated' => (!empty($survey_detail['OoscHouseholdTempDetail']['ohd_date_updated']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_date_updated'])) ? $survey_detail['OoscHouseholdTempDetail']['ohd_date_updated'] : '',
                                        'children' => $childrenSurvey,
                                    );
                                }
                            }
                            //BOC: Made changes to send the success message even if no data found. By Akash Roshan On 13-November-2020 PM ID: 119818
                            $output['response'] = array(
                                'status' => 'success',
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1120', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => '1120',
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                'timestamp' => date("Y-m-d H:i:s"),
                                'user_id' => $user_id,
                                'habitation_id' => $habitation_id,
                                'survey' => $listSurvey
                            );
                            //EOC: Made changes to send the success message even if no data found. By Akash Roshan On 13-November-2020 PM ID: 119818
                        }
                    }
                    //EOC: Made changes to send all the data in the string type as in the mobile it is handled as sting. By Akash Roshan On 08-November-2020 PM ID: 119819
                    
                    //BOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    }else{
                        //Invalid Session (User is log out) - Throw Error
                        $error = true;
                        $error_code = 1107;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                    //EOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            }
        
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getSurveyDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }

    /**
     * Function to handle Post Husehold/Children Survey Details API request
     * @param user_id int
     * @param survey_id int
     * @param habitation_id int
     * @param year string
     * @param language_code string
     * @param survey Json Object
     * @param version String
     * @param type int
     * -------------------------------------------------------------------------
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 28-Oct-2020
     * PM ID:
     * CHANGES: 
     *  1. Change the name of the function from postChildrenSurvey() to postSurveyDetails() according to the API document.
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function postSurveyDetails() {
        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('postSurveyDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (isset($requestHeaders['app_version']) && !empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (isset($requestHeaders['device_id']) && !empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (isset($requestHeaders['correlation_id']) && !empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (isset($requestHeaders['token']) && !empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        //Param will be set only when request will be from web. In that case, we will skip the token and API Version verification
        $request_from_web = (isset($requestHeaders['request_from_web']) && !empty($requestHeaders['request_from_web'])) ? $requestHeaders['request_from_web'] : '0';
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        if($request_from_web == '1'){
            $tokenMatch = true;
        }else{
            //Decrypt Token using Secret
            $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        }
        
        if ($tokenMatch) {
            //Validate Input Params
            
            //Added the type parameter in the API. It can have value - 1/2/3 (1 - Survey, 2 - Planning, 3 - Monitoring)
            if (isset($params['user_id']) && isset($params['habitation_id']) && isset($params['udise_code']) && isset($params['survey']) && isset($params['year']) && isset($params['language_code']) && isset($apiVersion) && isset($params['type'])) {
                //Input Params validated successfully
                if($request_from_web == '1'){
                    $verify_version = true;
                }else{
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                }
                //if ($apiVersion == Configure::read('MOBILE_API_VERSION')) {
                if ($verify_version) {
                    //API version validated successfully
                    $user_id = $params['user_id'];
                    $habitation_id = $params['habitation_id'];
                    $udise_code = $params['udise_code'];
                    $data = json_decode($params['survey'], true);
                    $survey_year = $params['year'];
                    //Added the type parameter in the API. It can have value - 1/2/3 (1 - Survey, 2 - Planning, 3 - Monitoring)
                    $type = $params['type'];
                    
                    //BOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    $getUserDetailsForSession = $this->OoscUser->getUser($user_id);
                    if( (isset($getUserDetailsForSession['OoscUser']['ou_login_device_id']) && $getUserDetailsForSession['OoscUser']['ou_login_device_id'] == $deviceId) || $request_from_web == '1'){
                    //EOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                        
                    //BOC: Added by Arihant Jain on 18-December-2020 to fetch the household approx count and save in users table
                    $household_approx_count = isset($params['household_approx_count']) && $params['household_approx_count'] != '' && $params['household_approx_count'] != NULL ? $params['household_approx_count'] : '';
                    if(isset($household_approx_count) && $household_approx_count != '' && isset($user_id) && isset($type) && $type == 1){
                        $this->OoscUser->updateHouseholdApproxCount($user_id, $household_approx_count);
                    }
                    //EOC: Added by Arihant Jain on 18-December-2020 to fetch the household approx count and save in users table
                    
                    //Validate each input field coming from Mobile App
                    $validated = true;
                    $validation_message = '';
                    $validation_error_code = '';
                    
                    //Made changes to directly update the planning details without getting all household and children data.
                    if($type == 2) {
                        if(isset($params['survey_id']) && !empty($params['survey_id']) && isset($params['child_id']) && !empty($params['child_id']) && is_array($data)) {
                            //Validation of entry in the household table.
                            $entry_in_household_table = $this->OoscHouseholdTempDetail->getCount(array('ohd_id' => $params['survey_id'], 'ohd_habitation_id' => $params['habitation_id']));
                            if($entry_in_household_table > 0) {
                                //Validation of entry in the children table.
                                $entry_in_children_table = $this->OoscChildrenTempDetail->getCount(array('ocd_id' => $params['child_id'], 'ocd_household_id' => $params['survey_id']));
                                if($entry_in_children_table > 0) {
                                    //Calling function to update the planning details.
                                    if($this->OoscChildrenTempDetail->addPlanning($params['child_id'], $data['enroll_plan'], $user_id) != '') {
                                        $output['response'] = array(
                                            'status' => 'success',
                                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                            'message_code' => '1123',
                                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'timestamp' => date("Y-m-d H:i:s"),
                                            'survey_id' => (int) $params['survey_id'],
                                            'children_ids' => array(),
                                        );
                                    } else {
                                        //Invalid Input Params - Throw Error
                                        $error = true;
                                        $error_code = 1001;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                    }
                                } else {
                                    //Invalid Input Params - Throw Error
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                }
                            } else {
                                //Invalid Input Params - Throw Error
                                $error = true;
                                $error_code = 1001;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                            }
                        } else {
                            //Invalid Input Params - Throw Error
                            $error = true;
                            $error_code = 1001;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }
                    //Made changes to directly update the enrolment details without getting all household and children data.
                    //4 - Enrolment
                    else if($type == 4) {
                        if(isset($params['survey_id']) && !empty($params['survey_id']) && isset($params['child_id']) && !empty($params['child_id']) && is_array($data)) {
                            //Validation of entry in the household table.
                            $entry_in_household_table = $this->OoscHouseholdTempDetail->getCount(array('ohd_id' => $params['survey_id'], 'ohd_habitation_id' => $params['habitation_id']));
                            if($entry_in_household_table > 0) {
                                //Validation of entry in the children table.
                                $entry_in_children_table = $this->OoscChildrenTempDetail->getCount(array('ocd_id' => $params['child_id'], 'ocd_household_id' => $params['survey_id']));
                                if($entry_in_children_table > 0) {
                                    $enrollment_details = array(
                                        'where_enrol' => isset($data['where_enrol']) && !empty($data['where_enrol']) ? (int)$data['where_enrol'] : "",
                                        'where_enrol_duration' => isset($data['where_enrol_duration']) && !empty($data['where_enrol_duration']) ? (int)$data['where_enrol_duration'] : "",
                                        'enrolment_school_code' => isset($data['enrolment_school_code']) && !empty($data['enrolment_school_code']) ? (string)$data['enrolment_school_code'] : "",
                                        'enrolment_school_name' => isset($data['enrolment_school_name']) && !empty($data['enrolment_school_name']) ? (string)$data['enrolment_school_name'] : "",
                                        'enrolment_class' => isset($data['enrolment_class']) && !empty($data['enrolment_class']) ? (int)$data['enrolment_class'] : "",
                                        'admission_date' => isset($data['admission_date']) && !empty($data['admission_date']) ? (string)$data['admission_date'] : "",
                                        'admission_number' => isset($data['admission_number']) && !empty($data['admission_number']) ? (string)$data['admission_number'] : "",
                                        'no_admission_reason' => isset($data['no_admission_reason']) && !empty($data['no_admission_reason']) ? (int)$data['no_admission_reason'] : "",
                                        'enrolment_status' => 1,
                                    );
                                    
                                    //Calling function to update the planning details.
                                    if($this->OoscChildrenTempDetail->addEnrolment($params['child_id'], $enrollment_details) != '') {
                                        $output['response'] = array(
                                            'status' => 'success',
                                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                            'message_code' => '1123',
                                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'timestamp' => date("Y-m-d H:i:s"),
                                            'survey_id' => (int) $params['survey_id'],
                                            'children_ids' => array(),
                                        );
                                    } else {
                                        //Invalid Input Params - Throw Error
                                        $error = true;
                                        $error_code = 1001;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                    }
                                } else {
                                    //Invalid Input Params - Throw Error
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                }
                            } else {
                                //Invalid Input Params - Throw Error
                                $error = true;
                                $error_code = 1001;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                            }
                        } else {
                            //Invalid Input Params - Throw Error
                            $error = true;
                            $error_code = 1001;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }
                    //3 - Monitoring
                    else if($type == 3) {
                        if(isset($params['survey_id']) && !empty($params['survey_id']) && isset($params['child_id']) && !empty($params['child_id']) && is_array($data)) {
                            //Validation of entry in the household table.
                            $entry_in_household_table = $this->OoscHouseholdTempDetail->getCount(array('ohd_id' => $params['survey_id'], 'ohd_habitation_id' => $params['habitation_id']));
                            if($entry_in_household_table > 0) {
                                //Validation of entry in the children table.
                                $entry_in_children_table = $this->OoscChildrenTempDetail->getCount(array('ocd_id' => $params['child_id'], 'ocd_household_id' => $params['survey_id']));
                                if($entry_in_children_table > 0) {
                                    $monitoring_details['monitoring_details'] = array(
                                        'child_received_materials' => isset($data['child_received_materials']) && !empty($data['child_received_materials']) ? $data['child_received_materials'] : "",
                                        'learning_progress' => isset($data['learning_progress']) && !empty($data['learning_progress']) ? (int)$data['learning_progress'] : "",
                                        'monitoring_user_id' => $user_id,
                                        'followup_status' => isset($data['followup_status']) && !empty($data['followup_status']) ? (int)$data['followup_status'] : "",
                                        'followup_date' => date("Y-m-d H:i:s"),
                                    );
                                    
                                    //Calling function to update the monitotring details in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables.
                                    if($this->OoscChildrenTempDetail->addMonitoring($params['child_id'], $monitoring_details) != '') {
                                        //Retuning success message.
                                        $output['response'] = array(
                                            'status' => 'success',
                                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                            'message_code' => '1123',
                                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'timestamp' => date("Y-m-d H:i:s"),
                                            'survey_id' => (int) $params['survey_id'],
                                            'children_ids' => array(),
                                        );
                                    } else {
                                        //Invalid Input Params - Throw Error
                                        $error = true;
                                        $error_code = 1001;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                    }
                                } else {
                                    //Invalid Input Params - Throw Error
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                }
                            } else {
                                //Invalid Input Params - Throw Error
                                $error = true;
                                $error_code = 1001;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                            }
                        } else {
                            //Invalid Input Params - Throw Error
                            $error = true;
                            $error_code = 1001;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }
                    //5 - Mainstreaming
                    else if($type == 5) {
                        if(isset($params['survey_id']) && !empty($params['survey_id']) && isset($params['child_id']) && !empty($params['child_id']) && is_array($data)) {
                            //Validation of entry in the household table.
                            $entry_in_household_table = $this->OoscHouseholdTempDetail->getCount(array('ohd_id' => $params['survey_id'], 'ohd_habitation_id' => $params['habitation_id']));
                            if($entry_in_household_table > 0) {
                                //Validation of entry in the children table.
                                $entry_in_children_table = $this->OoscChildrenTempDetail->getCount(array('ocd_id' => $params['child_id'], 'ocd_household_id' => $params['survey_id']));
                                if($entry_in_children_table > 0) {
                                    $mainstreaming_details = array(
                                        'mainstream_udise_code' => isset($data['mainstream_udise_code']) && !empty($data['mainstream_udise_code']) ? $data['mainstream_udise_code'] : "",
                                        'mainstream_institute_name' => isset($data['mainstream_institute_name']) && !empty($data['mainstream_institute_name']) ? $data['mainstream_institute_name'] : "",
                                    );
                                    //Calling function to update the planning details.
                                    if($this->OoscChildrenTempDetail->addMainstreaming($params['child_id'], $mainstreaming_details) != '') {
                                        $output['response'] = array(
                                            'status' => 'success',
                                            //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                            'message_code' => '1123',
                                            //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                            'timestamp' => date("Y-m-d H:i:s"),
                                            'survey_id' => (int) $params['survey_id'],
                                            'children_ids' => array(),
                                        );
                                    } else {
                                        //Invalid Input Params - Throw Error
                                        $error = true;
                                        $error_code = 1001;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                    }
                                } else {
                                    //Invalid Input Params - Throw Error
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                                }
                            } else {
                                //Invalid Input Params - Throw Error
                                $error = true;
                                $error_code = 1001;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');   
                            }
                        } else {
                            //Invalid Input Params - Throw Error
                            $error = true;
                            $error_code = 1001;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    }
                    //Running code to save survey details.
                    else {
                        
                        //BOC: Get the current survey year so that household uniqueness can be checked corresponding to survey year (PM ID: 126266)
                        $current_survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                        if($current_survey_year_detail != ''){
                            $current_survey_year = $current_survey_year_detail;
                        }else{
                            $current_survey_year = Configure::read('SURVEY_YEAR');
                        }
                        //EOC: Get the current survey year so that household uniqueness can be checked corresponding to survey year (PM ID: 126266)
                        
                        //Validate Habitation and Household Code for its uniqueness - There must be only 1 combination of Habitation ID and Household Code exists into the DB table - added by Harsh on 31-Jan-2019
                        $householdExist = false;
                        if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                            //Check in case of update
                            $householdExist = $this->OoscHouseholdTempDetail->checkHouseholdExistByHabitation($habitation_id, $data['household_code'], $params['survey_id'], $current_survey_year);
                        } else {
                            //Check in case of new entry
                            $householdExist = $this->OoscHouseholdTempDetail->checkHouseholdExistByHabitation($habitation_id, $data['household_code'], '', $current_survey_year);
                        }
                        //Ends
                        if (!$householdExist) {
                            $child_sno = array();
                            //Child S.No. Validation
                            if (isset($data['children']) && !empty($data['children'])) {
                                foreach ($data['children'] as $child) {
                                    if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                        
                                        //This code is commented because now we don't need to check the serial number as it is being generated automatically
                                        //if ($this->OoscChildrenTempDetail->isChildSnoExist($params['survey_id'], $child)) {
                                        //    $validated = false;
                                        //    $validation_message = $this->OoscMessage->getMessageByLanguageCode('1014', $params['language_code']);
                                        //    $validation_error_code = 1014;
                                        //}
                                        
                                        $child_sno[] = $child['s_no'];
                                    } else {
                                        $child_sno[] = $child['s_no'];
                                    }

                                    //Check Age and DOB
                                    $dob = date("Y", strtotime($child['dob']));
                                    $age = $child['age'];
                                    
                                    //BOC: get and set the survey year
                                    $survey_year_detail = $this->OoscConfigureData->getValueByKey('survey_year');
                                    if($survey_year_detail != ''){
                                        $survey_year = $survey_year_detail;
                                    }else{
                                        $survey_year = Configure::read('SURVEY_YEAR');
                                    }
                                    $this->set('survey_year', $survey_year);
                                    //EOC: get and set the survey year
                                    
                                    //Made changes to calculate the DOB till 31-March-2021.
                                    $calculate_age = date_diff(date_create($survey_year.'-03-31'), date_create($child['dob']))->y;

                                    if ($calculate_age != $age) {
                                        $validated = false;
                                        $validation_message = $this->OoscMessage->getMessageByLanguageCode('1089', $params['language_code']);
                                        $validation_error_code = 1089;
                                    }
                                }

                                if (!empty($child_sno)) {
                                    $unique_child_sno = array_unique($child_sno);
                                    if (count($unique_child_sno) != count($child_sno)) {
                                        $validated = false;
                                        $validation_message = $this->OoscMessage->getMessageByLanguageCode('1015', $params['language_code']);
                                        $validation_error_code = 1015;
                                    }
                                }
                            }
                            
                            //Total Member Validation with Male/Female/Transgender Members count
                            if (isset($data['total_members']) && isset($data['total_male']) && isset($data['total_female']) && isset($data['total_transgender'])) {
                                $male_female_transgender = $data['total_male'] + $data['total_female'] + $data['total_transgender'];
                                if ($data['total_members'] != $male_female_transgender) {
                                    $validated = false;
                                    $validation_message = $this->OoscMessage->getMessageByLanguageCode('1016', $params['language_code']);
                                    $validation_error_code = 1016;
                                }
                            }
                            //Ends Validation

                            //Total Children validation as number of children cannot be decreased during edit
                            if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                //BOC: Updated code by Akash as fields were updated in the OOSC JH - 25-Nov-2020
                                //Made changes by Arihant Jain on 23-September-2021 for new age group (PMS ID: 124805)
                                $total_children = $data['3_5_years'] + $data['6_10_years'] + $data['11_13_years'] + $data['14_15_years'] + $data['16_17_years'] + $data['18_plus_years'];
                                //$total_children = $data['population_boys_35'] 
                                //                    + $data['population_girls_35'] 
                                //                    + $data['population_boys_610'] 
                                //                    + $data['population_girls_610']
                                //                    + $data['population_boys_1113']
                                //                    + $data['population_girls_1113']
                                //                    + $data['population_boys_1415']
                                //                    + $data['population_girls_1415']
                                //                    + $data['population_boys_1617']
                                //                    + $data['population_girls_1617'];
                                //EOC: Updated code by Akash as fields were updated in the OOSC JH - 25-Nov-2020
                                //Get Information from DB
                                $total_children_exists = $this->OoscHouseholdTempDetail->getTotalChildren($params['survey_id']);
                                if (isset($total_children_exists['0']['total'])) {
                                    if ($total_children_exists['0']['total'] > $total_children) {
                                        $validated = false;
                                        $validation_message = $this->OoscMessage->getMessageByLanguageCode('1088', $params['language_code']);
                                        $validation_error_code = 1088;
                                    }
                                }
                            }
                            //Ends
                            
                            if ($validated) {
                                //Check if Survey ID provided
                                if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                    //Edit Survey details
                                    $survey_id = $params['survey_id'];
                                    //Update survey details in database
                                    if ($this->OoscHouseholdTempDetail->updateDetails($survey_id, $user_id, $habitation_id, $data, $udise_code)) {
                                        //Update Children details in database
                                        if (isset($data['children']) && !empty($data['children'])) {
                                            
                                            //BOC: To encrypt the Adhar Number before saving in the database (Arihant Jain on 29-Dec-2020)
                                            foreach($data['children'] as $childKey => $childData){
                                                if(isset($childData['aadhar_number']) && $childData['aadhar_number'] != '' && $childData['aadhar_number'] != NULL){
                                                    $data['children'][$childKey]['aadhar_number'] = $this->encryptAdharNumber($childData['aadhar_number']);
                                                }
                                            }
                                            //EOC: To encrypt the Adhar Number before saving in the database (Arihant Jain on 29-Dec-2020)
                                            
                                            if ($response = $this->OoscChildrenTempDetail->updateDetails($survey_id, $user_id, $data, $type)) {
                                                $output['response'] = array(
                                                    'status' => 'success',
                                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                    'message_code' => '1123',
                                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                    'timestamp' => date("Y-m-d H:i:s"),
                                                    'survey_id' => (int) $survey_id,
                                                    'children_ids' => $response,
                                                );
                                            } else {
                                                $output['response'] = array(
                                                    'status' => 'failure',
                                                    'survey_id' => (int) $survey_id,
                                                    'message_code' => '1011',
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1011', $params['language_code']),
                                                );
                                            }
                                        } else {
                                            $output['response'] = array(
                                                'status' => 'success',
                                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                'message_code' => '1123',
                                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                'timestamp' => date("Y-m-d H:i:s"),
                                                'survey_id' => (int) $survey_id,
                                                'children_ids' => array(),
                                            );
                                        }
                                    } else {
                                        $output['response'] = array(
                                            'status' => 'failure',
                                            'survey_id' => (int) $survey_id,
                                            'message_code' => '1011',
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1011', $params['language_code']),
                                        );
                                    }
                                } else {
                                    //Insert Survey Details
                                    $survey_id = $this->OoscHouseholdTempDetail->insertDetails($user_id, $habitation_id, $data, $survey_year, $udise_code);
                                    if (!empty($survey_id)) {
                                        //Update Children details in database
                                        if (isset($data['children']) && !empty($data['children'])) {
                                            
                                            //BOC: To encrypt the Adhar Number before saving in the database (Arihant Jain on 29-Dec-2020)
                                            foreach($data['children'] as $childKey => $childData){
                                                if(isset($childData['aadhar_number']) && $childData['aadhar_number'] != '' && $childData['aadhar_number'] != NULL){
                                                    $data['children'][$childKey]['aadhar_number'] = $this->encryptAdharNumber($childData['aadhar_number']);
                                                }
                                            }
                                            //EOC: To encrypt the Adhar Number before saving in the database (Arihant Jain on 29-Dec-2020)
                                            
                                            if ($response = $this->OoscChildrenTempDetail->updateDetails($survey_id, $user_id, $data, $type)) {
                                                $output['response'] = array(
                                                    'status' => 'success',
                                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                    'message_code' => '1123',
                                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                    'timestamp' => date("Y-m-d H:i:s"),
                                                    'survey_id' => (int) $survey_id,
                                                    'children_ids' => $response,
                                                );
                                            } else {
                                                $output['response'] = array(
                                                    'status' => 'failure',
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1013', $params['language_code']),
                                                    'message_code' => '1013',
                                                );
                                            }
                                        } else {
                                            $output['response'] = array(
                                                'status' => 'success',
                                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                'message_code' => '1123',
                                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                                'timestamp' => date("Y-m-d H:i:s"),
                                                'survey_id' => (int) $survey_id,
                                                'children_ids' => array(),
                                            );
                                        }
                                    } else {
                                        $output['response'] = array(
                                            'status' => 'failure',
                                            'message' => $this->OoscMessage->getMessageByLanguageCode('1013', $params['language_code']),
                                            'message_code' => '1013',
                                        );
                                    }
                                }
                            } else {
                                //Invalid Input values - Throw Error
                                $error = true;
                                $error_code = $validation_error_code;
                                $error_msg = $validation_message;
                            }
                        } else {
                            //Household already exist - Throw Error
                            $error = true;
                            $error_code = 1086;
                            $error_msg = sprintf($this->OoscMessage->getMessageByLanguageCode($error_code, $params['language_code']), $data['household_code']);
                        }
                    }
                    
                    //BOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    }else{
                        //Invalid Session (User is log out) - Throw Error
                        $error = true;
                        $error_code = 1107;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                    //EOC: Made changes to invalidate requests if user is log out. It is suggested by XiArch (Security Audit Company) to resolve Insuffecient Session Management (PM ID: 126338)
                    
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
                $error_code = 1001;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('postSurveyDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
   
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: appReportError
     * PURPOSE: This function will log the reported error by mobile app.
     * Description: 
     *  1. This function will day-wise log the reported error by mobile app.
     *  2. Error will be response of any API.
     *  3. It will use the function appReportErrorLog() to log at \app\webroot\files\appReportErrorLogs\oosc_Report_Error_*.log
     * PARAMETERS:
     *  1. received_response - This is the response received in any API
     *  2. error_in_response - This is the error occur in any API reponse
     * RETURN VALUES:
     *   1. Status - Success, Failure
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 28-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function appReportError() {
        $this->layout = false;
        //Output variable
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message_code' => '',
                'message' => ''
            )
        );

        //Log Request
        parent::logAppRequest('appReportError', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
        
            //Validate Input Params
            if(isset($params['received_response']) && isset($params['error_in_response'])) {
                if (isset($params['language_code']) && isset($apiVersion)) {
                    //Input Params validated successfully
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                    if ($verify_version) {
                        //API version validated successfully
                        $received_response = !empty($params['received_response']) ? $params['received_response'] : '';
                        $error_in_response = !empty($params['error_in_response']) ? $params['error_in_response'] : ''; 

                        if (!empty($received_response) && !empty($error_in_response) && !empty($received_response) && !empty($error_in_response)) {
                            $this->appReportErrorLog($received_response, $error_in_response);
                            $output['response'] = array(
                                    'status' => 'success',
                                    'message_code' => '1101',
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1101', isset($params['language_code']) ? $params['language_code'] : '')
                                );
                        } else {
                            //Throw Error because not found data.
                            $error = true;
                            $error_code = "1102";
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API Version - Throw Error
                        $error = true;
                        //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
			$error_code = 1106;
			$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
			//EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    }
                } else {
                    //Invalid Input Params - Throw Error
                    $error = true;
                    $error_code = "1001";
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');                
                }
            } else {
                $error = true;
                $error_code = "1103";
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                
            }
        
        } else {
                //Token Mismatch Error
                $error = true;
                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_code = 1107;
                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message_code' => $error_code,
                'message' => $error_msg
            );
        }

        //Log Request
        parent::logAppRequest('appReportError', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: appReportError
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: appReportErrorLog
     * PURPOSE: This function will log the reported error by mobile app.
     * Description: 
     *  1. This function will day-wise log the reported error by mobile app.
     *  2. Error will be response of any API.
     *  3. It will create the log at \app\webroot\files\appReportErrorLogs\oosc_Report_Error_*.log
     * PARAMETERS:
     *  1. received_response - This is the response received in any API
     *  2. error_in_response - This is the error occur in any API reponse
     * RETURN VALUES: N/A
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 28-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function appReportErrorLog($received_response, $error_in_response) {
        $log_directory = WWW_ROOT . "files/appReportErrorLogs/";
        if (!file_exists($log_directory)) {
            mkdir($log_directory, 0775, TRUE);
        }
        $logfile = fopen($log_directory . "oosc_Report_Error_". date("Y-m-d") .".log", "a+");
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
        $message = date("Y-m-d H:i:s") . "	" . $received_response . "	" . $_SERVER["REMOTE_ADDR"] . "	" . $_SERVER["REQUEST_URI"] . "	" . json_encode($getParams) . "	" . json_encode($postParams) . "	" . $error_in_response . "\n";
        fwrite($logfile, $message);
        fclose($logfile);
    }
    /* End:
     * Function Name: appReportErrorLog
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getNotifications
     * PURPOSE: This function will fetch the recent notification of a User.
     * PARAMETERS:
     *  1. user_id - Id of the User for which we want to fetch the notification
     *  2. page_number - Page Number, default value is 1
     *  3. notifications_per_page - Count of notification, default value is 10
     * RETURN VALUES:
     *   1. Array of result
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 31-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getNotifications() {
        $this->layout = false;
        //Output variable
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message_code' => '',
                'message' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getNotifications', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //BOC: Setting default value in page_number and notifications_per_page. By Akash Roshan On 31-Oct-2020 PM ID: 119818
            $page_number = (isset($params['page_number']) && !empty($params['page_number'])) ? $params['page_number'] : 1;
            $notifications_per_page = (isset($params['notifications_per_page']) && !empty($params['notifications_per_page'])) ? $params['notifications_per_page'] : 10;
            //EOC: Setting default value in page_number and notifications_per_page. By Akash Roshan On 31-Oct-2020 PM ID: 119818
            
            //Validate Input Params
            if (isset($params['language_code']) && isset($apiVersion) && isset($params['user_id']) && is_numeric($params['user_id']) && is_numeric($page_number) && is_numeric($notifications_per_page) && $page_number > 0 && $notifications_per_page > 0) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
		    
		    //BOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                    /*
                        SELECT
                            COUNT(*) AS `count`
                        FROM
                            `oosc_delhi`.`oosc_users` AS `OoscUser`
                        LEFT JOIN `oosc_delhi`.`oosc_user_types` AS `OoscUserType`
                        ON
                            (
                                `OoscUser`.`ou_user_type_id` = `OoscUserType`.`out_id`
                            )
                        WHERE
                            `ou_id` = 1
                     */
                    $is_user_exist = $this->OoscUser->getCount(array('ou_id' => (int) $params['user_id']));
                    if($is_user_exist) {
                        //Fetching notification details and validating the page-number
                        /*
                            SELECT
                                COUNT(*) AS `count`
                            FROM
                                `oosc_delhi`.`oosc_notification_alerts` AS `OoscNotificationAlert`
                            WHERE
                                `ona_user_id` = 1
                         */
                        $notification_count = $this->OoscNotificationAlert->getNotificationCountForUser($params['user_id']);
                        if(ceil($notification_count/$notifications_per_page) >= $page_number) {
                            //Page number validated
                            
                            //BOC: Calculating the offset and fetching details from database.
                            $offset = ($page_number - 1) * $notifications_per_page;
                            $select_fields = array(
                                                'OoscNotificationAlert.ona_id AS id',
                                                'OoscNotificationAlert.ona_notification_content AS message',
                                                'OoscNotificationAlert.ona_status AS read_by_user'
                                            );
                            $all_notification = $this->OoscNotificationAlert->getAllRecentNotifications($params['user_id'], $select_fields, $offset, $notifications_per_page);
                            //EOC: Calculating the offset and fetching details from database.
                            
                            //BOC: Creating array of details in the required format and returning result.
                            $list_all_notification = array();
                            if(count($all_notification) > 0) {
                                foreach ($all_notification as $key => $notification) {
                                    $list_all_notification[$key]["id"] = (int)$notification['OoscNotificationAlert']['id'];
                                    $list_all_notification[$key]["message"] = $notification['OoscNotificationAlert']['message'];
                                    if($notification['OoscNotificationAlert']['read_by_user'] == 0) {
                                        $list_all_notification[$key]["read_by_user"] = "no";
                                    } else if($notification['OoscNotificationAlert']['read_by_user'] == 1) {
                                        $list_all_notification[$key]["read_by_user"] = "yes";
                                    }
                                }
                            }
                            
                            $output['response'] = array(
                                'status' => 'success',
                                'message_code' => '1126',
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1126', isset($params['language_code']) ? $params['language_code'] : ''),
                                'notifications' => $list_all_notification,
                            );
                            //EOC: Creating array of details in the required format and returning result.
                        } else {
                            //Invalid Page Number - Throw Error
                            $error = true;
                            $error_code = 1125;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
		    }
		    //EOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID:119818
		    //BOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
		    else {
			//user id (mandatory field) - Throw Error
			$error = true;
			$error_code = 1113;
			$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
		    }
		    //EOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid Input Params - Throw Error
                $error = true;
		$error_code = 1001;
		$error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
                //Token Mismatch Error
                $error = true;
                $error_code = 1107;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message_code' => $error_code,
                'message' => $error_msg
            );
        }

        //Log Request
        parent::logAppRequest('getNotifications', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: getNotifications
     * PM ID: 119818
     */

    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: markReadNotifications
     * PURPOSE: This API is responsible to mark notifications as read. 
     *          This will mark either any particular notification OR will mark all notifications as read for that user.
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
     * Date: 31-Oct-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function markReadNotifications() {
        $this->layout = false;
        //Output variable
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message_code' => '',
                'message' => ''
            )
        );

        //Log Request
        parent::logAppRequest('markReadNotifications', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if(isset($params['mark_type']) && !empty($params['mark_type'])) {
                if (isset($params['language_code']) && isset($apiVersion) && isset($params['user_id']) && is_numeric($params['user_id']) && in_array($params['mark_type'], array('One', 'All'))) {
                    //Input Params validated successfully
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                    if ($verify_version) {
                        //API version validated successfully

                        //BOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                        /*
                            SELECT
                                COUNT(*) AS `count`
                            FROM
                                `oosc_delhi`.`oosc_users` AS `OoscUser`
                            LEFT JOIN `oosc_delhi`.`oosc_user_types` AS `OoscUserType`
                            ON
                                (
                                    `OoscUser`.`ou_user_type_id` = `OoscUserType`.`out_id`
                                )
                            WHERE
                                `ou_id` = 1
                         */
                        $is_user_exist = $this->OoscUser->getCount(array('ou_id' => (int) $params['user_id']));
                        if($is_user_exist) {
                            //BOC: Making notification_id mandatory if the mark_type is 'One' sent. By Akash Roshan On 31-Oct-2020 PM ID: 119818
                            //Intializing the notification_id as it is optional parameter.
                            $user_notification_id = isset($params['notification_id']) ? (int)$params['notification_id'] : 0;
                            
                            //Validating that, notification id exist for the user-id or not.
                            $is_user_notification_id_exist = $this->OoscNotificationAlert->validateNotificationAlertIdExistForUser($user_notification_id, $params['user_id']);
                            
                            if($params['mark_type'] == 'One' && ($user_notification_id <= 0 || count($is_user_notification_id_exist) == 0)) {
                                //Invalid Input Params - Throw Error
                                $error = true;
                                $error_code = 1128;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                            //EOC: Making notification_id mandatory if the mark_type is 'One' sent. By Akash Roshan On 31-Oct-2020 PM ID: 119818
                            
                            //BOC: Processing the API request. By Akash Roshan On 31-Oct-2020 PM ID: 119818
                            else {
                                if($params['mark_type'] == 'One') {
                                    //Read marking specific notification of the user.
                                    $this->OoscNotificationAlert->updateStatus($user_notification_id, 1 /* 1 to mark read */);
                                    
                                    $output['response'] = array(
                                        'status' => 'success',
                                        'message_code' => '1129',
                                        'message' => $this->OoscMessage->getMessageByLanguageCode('1129', isset($params['language_code']) ? $params['language_code'] : '')
                                    );
                                }
                                else if($params['mark_type'] == 'All') {
                                    //Read marking all the notification of the user.
                                    $this->OoscNotificationAlert->updateStatusforAll($params['user_id']);
                                    
                                    $output['response'] = array(
                                        'status' => 'success',
                                        'message_code' => '1130',
                                        'message' => $this->OoscMessage->getMessageByLanguageCode('1130', isset($params['language_code']) ? $params['language_code'] : '')
                                    );
                                }
                            }
                            //EOC: Processing the API request. By Akash Roshan On 31-Oct-2020 PM ID: 119818
                        }
                        //EOC: Validating the user id and then processing the response. By Akash Roshan On 30-Oct-2020  PM ID:119818
                        //BOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
                        else {
                            //user id (mandatory field) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                        //EOC: Returning error message for the user id (mandatory field). By Akash Roshan On 30-Oct-2020  PM ID:119818
                    } else {
                        //Invalid API Version - Throw Error
                        $error = true;
                        $error_code = 1106;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid Input Params - Throw Error
                    $error = true;
                    $error_code = 1001;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Required parameters mark_type Error
                $error = true;
                $error_code = 1127;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
                //Token Mismatch Error
                $error = true;
                $error_code = 1107;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }

        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message_code' => $error_code,
                'message' => $error_msg
            );
        }

        //Log Request
        parent::logAppRequest('markReadNotifications', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: markReadNotifications
     * PM ID: 119818
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetails
     * Purpose: This function will fetch all school details from database and return it to the mobile app.
     * RETURN VALUES:
     *   Json of all details of school
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 20-November-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetails() {
        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getSchoolDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    if(isset($params['user_id']) && !empty($params['user_id'])) {
                        //Get Languages - for getting language short code through language Id in response array
                        $listLanguage = array();
                        $languages = $this->OoscLanguage->getAll();
                        if (!empty($languages)) {
                            foreach ($languages as $language) {
                                $listLanguage[$language['OoscLanguage']['ol_id']] = $language['OoscLanguage']['ol_language_short_code'];
                            }
                        }
                        
                        $user_id = $params['user_id'];
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && $userDetails['OoscUser']['ou_user_type_id'] && in_array($userDetails['OoscUser']['ou_user_type_id'], array('6', '7', '8'))) {
                            //Made changes to fetch the school details for the specific region for the (7) 'Planning Officer' (School), (6) 'Monitoring Officer' (Block) and (8) 'Surveyor User (school)'.
                            $extra_condition = array();
                            
                            //(6) 'Monitoring Officer' (Block)
                            if($userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                $extra_condition = array('OoscDiseCode.odc_block_id' => $userDetails['OoscUserArea']['oua_block_id']);
                            }
                            //(7) 'Planning Officer' (School User) 
                            elseif($userDetails['OoscUser']['ou_user_type_id'] == '7'){
                                $extra_condition = array('OoscDiseCode.odc_id' => $userDetails['OoscUserArea']['oua_dise_code_id']);
                            }
                            //(8) 'Surveyor User' (School User)
                            else {
                                $extra_condition = array('OoscDiseCode.odc_id' => $userDetails['OoscUserArea']['oua_dise_code_id']);
                            }
                            
                            //fetching all school details.
                            $school_details = $this->OoscDiseCode->getAll($extra_condition);
                            
                            $final_school_detail_array = array();
                            foreach($school_details as $school_detail_key => $school_detail) {
                                //District
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['id'] = $school_detail['OoscDistrict']['od_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['name'][$school_detail['OoscDistrictDetail']['odd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscDistrictDetail']['odd_language_id']],
                                    'value' => $school_detail['OoscDistrictDetail']['odd_district_name'],
                                    'status' => (string)$school_detail['OoscDistrict']['od_status'],
                                );
                                
                                //Block
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['id'] = $school_detail['OoscBlock']['ob_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['name'][$school_detail['OoscBlockDetail']['obd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscBlockDetail']['obd_language_id']],
                                    'value' => $school_detail['OoscBlockDetail']['obd_block_name'],
                                    'status' => (string)$school_detail['OoscBlock']['ob_status'],
                                );
                                
                                //Village
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['village'][$school_detail['OoscVillage']['ov_id']]['id'] = $school_detail['OoscVillage']['ov_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['village'][$school_detail['OoscVillage']['ov_id']]['name'][$school_detail['OoscVillageDetail']['ovd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscVillageDetail']['ovd_language_id']],
                                    'value' => $school_detail['OoscVillageDetail']['ovd_village_name'],
                                    'status' => (string)$school_detail['OoscVillage']['ov_status'],
                                );
                                
                                //DiseCode means school
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['village'][$school_detail['OoscVillage']['ov_id']]['school'][$school_detail['OoscDiseCode']['odc_id']]['id'] = $school_detail['OoscDiseCode']['odc_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['block'][$school_detail['OoscBlock']['ob_id']]['village'][$school_detail['OoscVillage']['ov_id']]['school'][$school_detail['OoscDiseCode']['odc_id']]['name'] = array(
                                    'value' => $school_detail['OoscDiseCode']['odc_school_name'],
                                    'dise_code' => $school_detail['OoscDiseCode']['odc_dise_code'],
                                    'is_school_special_training_center' => $school_detail['OoscDiseCode']['odc_school_special_training_center'],
                                    'status' => (string)$school_detail['OoscDiseCode']['odc_status'],
                                );
                            }

                            $output['response'] = array(
                                'status' => 'success',
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1133', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => '1133',
                                'timestamp' => date("Y-m-d H:i:s"),
                                'school_details' => (object) $final_school_detail_array
                            );
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //user id (invalid user id) - Throw Error
                        $error = true;
                        $error_code = 1113;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getSchoolDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: getSchoolDetails
     * PM ID: 119820
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getMonitoringDetails
     * Purpose: This function will fetch the monitoring details of all the special training schools.
     * Description:
     *  1. This API will fetch all the special marked school according to the user.
     *  2. And then it will check the monitoring details of school from oosc_training_center_monitoring_details table and fetch the details of children.
     * RETURN VALUES:
     *   Json of all details of special school trainings.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 25-November-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getMonitoringDetails() {
        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getMonitoringDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id'])) {
                        $user_id = $params['user_id'];
                        $school_code = isset($params['school_code']) && !empty($params['school_code']) ? $params['school_code'] : '';
                        
                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && $userDetails['OoscUser']['ou_user_type_id'] && in_array($userDetails['OoscUser']['ou_user_type_id'], array('6','7','8'))) {
                            
                            if($userDetails['OoscUser']['ou_user_type_id'] == 8){
                                $output['response'] = array(
                                    'status' => 'success',
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1135', isset($params['language_code']) ? $params['language_code'] : ''),
                                    'message_code' => '1135',
                                    'timestamp' => date("Y-m-d H:i:s"),
                                    'user_id' => $user_id,
                                    'monitoring' => (object)[]
                                );
                            }else{
                                //for monitoring officer (block level user)
                                $dice_code_array = array();

                                //extra condition to fetch the school details for the passed dise code.
                                $extra_condition = array();
                                if($school_code != '') {
                                    $extra_condition = array('OoscDiseCode.odc_dise_code' => $school_code);
                                }
                                //For planning officer (school user)
                                if($userDetails['OoscUser']['ou_user_type_id'] == '7') {
                                    $dice_code_id = $userDetails['OoscUserArea']['oua_dise_code_id'];

                                    //checking if school is special marked or not
                                    $school_details = $this->OoscDiseCode->getDiseCode($dice_code_id, '', $extra_condition);
                                    if(count($school_details) > 0) {
                                        if($school_details['OoscDiseCode']['odc_school_special_training_center'] != 241) {
                                            //it is marked as special
                                            $dice_code_array[] = $school_details['OoscDiseCode']['odc_dise_code'];
                                        }
                                    }
                                }
                                //For the Monitoring Officer. Fetching all the school code under the block of monitor officer.
                                else if($userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                    $block_school_details = $this->OoscDiseCode->getDiseCodeByBlock($userDetails['OoscUserArea']['oua_block_id'], $extra_condition);
                                    foreach ($block_school_details as $block_school_detail) {
                                        $dice_code_array[] = $block_school_detail['OoscDiseCode']['odc_dise_code'];
                                    }
                                }
                                
                                $final_special_monitoring_detail_array = array();
                                if(count($dice_code_array) > 0) {
                                    $diseCounter = 0;
                                    foreach($dice_code_array as $key => $dice_code) {
                                        $diseCounter = $diseCounter + 1;
                                        //Fetching the latest primary key of oosc_training_center_monitoring_details table for the passed dise-code.
                                        $latest_training_id_details = $this->OoscTrainingCenterMonitoringDetail->getLatestTrainingDetailByDiseCode($dice_code);
                                        //Fetching the latest monitoring details of training center.
                                        if(count($latest_training_id_details) > 0) {
                                            $extra_condition = array('OoscTrainingCenterMonitoringDetail.otcmd_id' => $latest_training_id_details['OoscTrainingCenterMonitoringDetail']['otcmd_id']);
                                            //Now fetching the monitoring details
                                            $training_center_results = $this->OoscTrainingCenterMonitoringDetail->getSpecialTrainingDetails(array($dice_code), $extra_condition);
                                        }
                                        //fetching the details if the monitoring was not dnone till yet.
                                        else {
                                            $training_center_results = $this->OoscTrainingCenterMonitoringDetail->getSpecialTrainingDetails(array($dice_code));
                                        }

                                        //Now fetching all the monitoring details of special schools.
                                        if(count($training_center_results) > 0) {
                                            //fetching last time monitoring details.
                                            $last_special_training_monitoring_id = $training_center_results[0]['OoscTrainingCenterMonitoringDetail']['otcmd_id'];
                                            foreach($training_center_results as $training_center_result) {
                                                if($last_special_training_monitoring_id == $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id']) {
                                                    $final_special_monitoring_detail_array[$diseCounter]['special_training_center_monitoring_id'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_id'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['form_id'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_form_id']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_form_id']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_form_id'])) ?  : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['school_name'] = (isset($training_center_result['OoscDiseCode']['odc_school_name']) && !empty($training_center_result['OoscDiseCode']['odc_school_name']) && !is_null($training_center_result['OoscDiseCode']['odc_school_name'])) ? $training_center_result['OoscDiseCode']['odc_school_name'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['school_code'] = (isset($training_center_result['OoscDiseCode']['odc_dise_code']) && !empty($training_center_result['OoscDiseCode']['odc_dise_code']) && !is_null($training_center_result['OoscDiseCode']['odc_dise_code'])) ? $training_center_result['OoscDiseCode']['odc_dise_code'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['center_start_date'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_center_start_date']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_center_start_date']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_center_start_date'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_center_start_date'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['teacher_support'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teacher_support']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teacher_support']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teacher_support'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teacher_support'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['training_status'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_status']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_status']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_status'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_status'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['training_duration'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_duration']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_duration']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_duration'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_training_duration'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['additional_support_required'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_support_required']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_support_required']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_support_required'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_support_required'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['teaching_modules_availability'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teaching_modules_availability']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teaching_modules_availability']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teaching_modules_availability'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_teaching_modules_availability'] : '';
                                                    $final_special_monitoring_detail_array[$diseCounter]['monitoring_date'] = (isset($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_monitoring_date']) && !empty($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_monitoring_date']) && !is_null($training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_monitoring_date'])) ? $training_center_result['OoscTrainingCenterMonitoringDetail']['otcmd_monitoring_date'] : '';
                                                    if(isset($training_center_result['OoscChildrenTempDetail']['ocd_id']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_id'])) {
                                                        $final_special_monitoring_detail_array[$diseCounter]['children'][] = array(
                                                            'child_survey_id' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_id']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_id']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_id'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_id']: '',
                                                            'survey_id' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_household_id']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_household_id']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_household_id'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_household_id'] : '',
                                                            'child_name' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_child_name']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_child_name']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_child_name'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_child_name'] : '',
                                                            'child_sno' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_sno']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_sno']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_sno'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_sno']: '',
                                                            'last_followup_date' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date'] : '',
                                                            'last_followup_status' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_status']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_status']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_last_followup_status'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_last_followup_date'] : '',
                                                            'learning_progress' => (isset($training_center_result['OoscChildrenTempDetail']['ocd_learning_progress']) && !empty($training_center_result['OoscChildrenTempDetail']['ocd_learning_progress']) && !is_null($training_center_result['OoscChildrenTempDetail']['ocd_learning_progress'])) ? $training_center_result['OoscChildrenTempDetail']['ocd_learning_progress'] : '',
                                                        );
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                                $output['response'] = array(
                                    'status' => 'success',
                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1135', isset($params['language_code']) ? $params['language_code'] : ''),
                                    'message_code' => '1135',
                                    'timestamp' => date("Y-m-d H:i:s"),
                                    'user_id' => $user_id,
                                    'monitoring' => isset($final_special_monitoring_detail_array) && !empty($final_special_monitoring_detail_array) ? $final_special_monitoring_detail_array : (object)[]
                                );
                            }
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getMonitoringDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: getMonitoringDetails
     * PM ID: 119820
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: postMonitoringDetails
     * Purpose: This function will add the monitoring details of the special training school.
     * Description:
     *  1. This API will add all the special marked school according to the user.
     *  2. We will add details in the tables in the below order:
     *      oosc_training_center_monitoring_details
     *      oosc_children_temp_details
     *      oosc_children_monitoring_temp_details
     * RETURN VALUES:
     *   Json of success/error message.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 25-November-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function postMonitoringDetails() {
        $this->layout = false;
        //Output variable, added the message and message_code. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('postMonitoringDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        //BOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (isset($requestHeaders['app_version']) && !empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (isset($requestHeaders['device_id']) && !empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (isset($requestHeaders['correlation_id']) && !empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (isset($requestHeaders['token']) && !empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //EOC: 4 common parameters will be pass in header so reading the same. By Akash Roshan On 29-Oct-2020  PM ID: 119818
        
        //Param will be set only when request will be from web. In that case, we will skip the token and API Version verification
        $request_from_web = (isset($requestHeaders['request_from_web']) && !empty($requestHeaders['request_from_web'])) ? $requestHeaders['request_from_web'] : '0';
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        if($request_from_web == '1'){
            $tokenMatch = true;
        }else{
            //Decrypt Token using Secret
            $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        }
        
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                if($request_from_web == '1'){
                    $verify_version = true;
                }else{
                    //Validate API Version
                    $verify_version = $this->verifyAPI($apiVersion);
                }
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['school_code']) && !empty($params['school_code']) && isset($params['form_data']) && !empty($params['form_data'])) {
                        $user_id = $params['user_id'];
                        $school_code = isset($params['school_code']) && !empty($params['school_code']) ? $params['school_code'] : '';

                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            //for monitoring officer (block level user)
                            $dice_code_array = array();
                            
                            $extra_condition_for_special_training = array('OoscDiseCode.odc_school_special_training_center !=' => 241);
                            
                            //For planning officer (school user)
                            if(in_array($userDetails['OoscUser']['ou_user_type_id'], array('7', '8'))) {
                                $dice_code_id = $userDetails['OoscUserArea']['oua_dise_code_id'];

                                //checking if school is special marked or not
                                $school_details = $this->OoscDiseCode->getDiseCode($dice_code_id);
                                if(count($school_details) > 0) {
                                    if($school_details['OoscDiseCode']['odc_school_special_training_center'] != 241) {
                                        //it is marked as special
                                        $dice_code_array[] = $school_details['OoscDiseCode']['odc_dise_code'];
                                    }
                                }
                            }
                            //For the Monitoring Officer (Block). Fetching all the school code under the block of monitoring officer.
                            else if($userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                $block_school_details = $this->OoscDiseCode->getDiseCodeByBlock($userDetails['OoscUserArea']['oua_block_id'], $extra_condition_for_special_training);
                                foreach ($block_school_details as $block_school_detail) {
                                    $dice_code_array[] = $block_school_detail['OoscDiseCode']['odc_dise_code'];
                                }
                            }
                            //For the Block Level
                            else if($userDetails['OoscUser']['ou_user_type_id'] == '4') {
                                $block_school_details = $this->OoscDiseCode->getDiseCodeByBlock($userDetails['OoscUserArea']['oua_block_id'], $extra_condition_for_special_training);
                                foreach ($block_school_details as $block_school_detail) {
                                    $dice_code_array[] = $block_school_detail['OoscDiseCode']['odc_dise_code'];
                                }
                            }
                            //For the District Level
                            else if($userDetails['OoscUser']['ou_user_type_id'] == '3') {
                                $district_school_details = $this->OoscDiseCode->getDiseCodeByDistrict($userDetails['OoscUserArea']['oua_district_id'], $extra_condition_for_special_training);
                                foreach ($district_school_details as $district_school_detail) {
                                    $dice_code_array[] = $district_school_detail['OoscDiseCode']['odc_dise_code'];
                                }
                            }
                            //For the admin/state level, using the same dise code becuase both user will have access.
                            else {
                                $dice_code_array[] = $school_code;
                            }
                            
                            //Added code to find the dise code array for the other user also aroshan//
                            //checking if passed school code is present in the $dice_code_array or not.
                            if(in_array($school_code, $dice_code_array)) {
                                $form_data_array = json_decode($params['form_data'], true);
                                if(is_array($form_data_array) && isset($form_data_array['form_id']) && !empty($form_data_array['form_id'])) {
                                    //BOC: first making entry in the oosc_training_center_monitoring_details table.
                                    $specialTrainingData['OoscTrainingCenterMonitoringDetail'] = array(
                                        'otcmd_dise_code' => $school_code,
                                        'otcmd_form_id' => $form_data_array['form_id'],
                                        'otcmd_monitoring_user_id' => $user_id,
                                        'otcmd_center_start_date' => date_format(date_create($form_data_array['center_start_date']),"Y-m-d H:i:s"),
                                        'otcmd_teacher_support' => isset($form_data_array['teacher_support']) && !empty($form_data_array['teacher_support']) ? $form_data_array['teacher_support'] : 0,
                                        'otcmd_training_status' => isset($form_data_array['training_status']) && !empty($form_data_array['training_status']) ? $form_data_array['training_status'] : NULL,
                                        'otcmd_training_duration' => isset($form_data_array['training_duration']) && !empty($form_data_array['training_duration']) ? $form_data_array['training_duration'] : 0,
                                        'otcmd_support_required' => isset($form_data_array['additional_support_required']) && !empty($form_data_array['additional_support_required']) ? $form_data_array['additional_support_required'] : NULL,
                                        'otcmd_teaching_modules_availability' => isset($form_data_array['teaching_modules_availability']) && !empty($form_data_array['teaching_modules_availability']) ? $form_data_array['teaching_modules_availability'] : NULL,
                                        'otcmd_monitoring_date' => date_format(date_create($form_data_array['monitoring_date']),"Y-m-d H:i:s"),
                                        'otcmd_date_updated' => date("Y-m-d H:i:s"),  
                                    );
                                    //BOC: Checking if the entry already exist or not.
                                    $is_form_id_exist = $this->OoscTrainingCenterMonitoringDetail->getDetailsByFormId($form_data_array['form_id']);
                                    if(count($is_form_id_exist) > 0 && isset($is_form_id_exist[0]['OoscTrainingCenterMonitoringDetail']['otcmd_id'])) {
                                        $this->OoscTrainingCenterMonitoringDetail->id = $is_form_id_exist[0]['OoscTrainingCenterMonitoringDetail']['otcmd_id'];
                                    } else {
                                        $this->OoscTrainingCenterMonitoringDetail->create();
                                        $specialTrainingData['OoscTrainingCenterMonitoringDetail']['otcmd_date_added'] = date("Y-m-d H:i:s");
                                    }
                                    //EOC: Checking if the entry already exist or not.
                                    $this->OoscTrainingCenterMonitoringDetail->save($specialTrainingData);
                                    $special_training_primary_key = $this->OoscTrainingCenterMonitoringDetail->id;//fetching the entry id to store in the oosc_children_monitoring_temp_details table.
                                    //EOC: first making entry in the oosc_training_center_monitoring_details table.
                                    
                                    //BOC: Now preparing details and calling function make entry in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables.
                                    foreach($form_data_array['children'] as $children_monitoring_data) {
                                        $monitoring_details = array();
                                        $monitoring_details['monitoring_details'] = array(
                                            'child_received_materials' => "",
                                            'learning_progress' => isset($children_monitoring_data['learning_progress']) && !empty($children_monitoring_data['learning_progress']) ? (int)$children_monitoring_data['learning_progress'] : "",
                                            'monitoring_user_id' => $user_id,
                                            'followup_status' => isset($children_monitoring_data['followup_status']) && !empty($children_monitoring_data['followup_status']) ? (int)$children_monitoring_data['followup_status'] : "",
                                            'followup_date' => date("Y-m-d H:i:s"),
                                            'special_training_primary_key' => isset($special_training_primary_key) && !empty($special_training_primary_key) ? $special_training_primary_key : NULL,
                                        );
                                        $this->OoscChildrenTempDetail->addMonitoring($children_monitoring_data['child_survey_id'], $monitoring_details);
                                    }
                                    
                                    //EOC: Now preparing details and calling function make entry in the oosc_children_temp_details and oosc_children_monitoring_temp_details tables.
                                    $output['response'] = array(
                                        'status' => 'success',
                                        'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                        'message_code' => '1123',
                                        'timestamp' => date("Y-m-d H:i:s"),
                                        'user_id' => $user_id,
                                        'form_id' => $form_data_array['form_id'],
                                    );
                                } else {
                                    //Invalid API request - Throw Error (becuase json was not converted into array)
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                }
                            } else {
                                //Invalid school code - Throw Error
                                $error = true;
                                $error_code = 1134;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('postMonitoringDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: postMonitoringDetails
     * PM ID: 119820
     */    
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: postHabitationCreateDetails
     * Purpose: To add the new habitation which is added by user from the mobile app and need to create on the server
     * ( As per client requirement, planning officer (headmaster) should be able to create a new habitation under the viallge from mobile app. for this, haeadmaster will go to that
     * village and under that, habitation will be create. This API is to handle that habitation creation request)
     * )
     * Description:
     * 1. Validated the request - token validation, version validation, required parameter validation
     * 2. After fetching the user details, checked if user has permission for create the habitation 
     * 3. Validate if sent village exist or not 
     * 4. Get all language id by their short in an array
     * 5. Get the habitation name of english language and add/update the habitation in habitations table
     * 6. Add/update the habitation in habitation_details table
     * 7. After that, sent the success response.
     * RETURN VALUES:
     *   Json of success/error message.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 11-Feb-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function postHabitationCreateDetails() {
        
        $this->layout = false;
        //Output variable, added the message and message_code.
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('postHabitationCreateDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters should be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //BOC: 4 common parameters should be pass in header so reading the same.
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['form_data']) && !empty($params['form_data'])) {
                        
                        $user_id = $params['user_id'];
                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            
                            //get user type of the request user
                            $user_type = isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] != '' && $userDetails['OoscUser']['ou_user_type_id'] != NULL ? $userDetails['OoscUser']['ou_user_type_id'] : 0;
                            
                            //To check if user have create habitation permisison
                            $create_habitation_permission = 0;
                            $allowed_user_type_create_habitation = Configure::read('USER_TYPE_HABITATION_CREATE_MOBILEAPP');
                            $allowed_user_type_create_habitation_array = explode(',', $allowed_user_type_create_habitation);
                            if(in_array($user_type, $allowed_user_type_create_habitation_array)){
                                $create_habitation_permission = 1;
                            }
                            
                            if($create_habitation_permission == 1){
                                
                                $form_data_array = json_decode($params['form_data'], true);
                                if(is_array($form_data_array) && isset($form_data_array['village_id']) && !empty($form_data_array['village_id']) && isset($form_data_array['habitation_code']) && !empty($form_data_array['habitation_code'])) {
                                    
                                    //check if village exist or not
                                    $villageDetails = $this->OoscVillage->getVillage($form_data_array['village_id']);
                                    if(isset($villageDetails) && !empty($villageDetails)){
                                        
                                        //Code to get the english language habitation name
                                        if(isset($form_data_array['habitation_name_by_language']) && !empty($form_data_array['habitation_name_by_language'])){
                                            
                                            //To check if entry exist or not
                                            $if_habitation_code_exist = $this->OoscHabitation->getHabitation($form_data_array['habitation_code']);
                                            if(count($if_habitation_code_exist) > 0 && isset($if_habitation_code_exist['OoscHabitation']['oh_id'])) {
                                                //Habitation already exist
                                                $error = true;
                                                $error_code = 1163; //Habitation Code Already Exists. Created new code on 27-Feb-2021 and changed here.
                                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                            } else {
                                                
                                                //To keep the language id by short code
                                                $languageArrayByCode = array();
                                                $languageDetails = $this->OoscLanguage->getAll();
                                                if(!empty($languageDetails)){
                                                    foreach($languageDetails as $language){
                                                        $languageArrayByCode[$language['OoscLanguage']['ol_language_short_code']] = $language['OoscLanguage']['ol_id'];
                                                    }
                                                }

                                                //To get english language habitation name
                                                $habitation_name_english = '';
                                                foreach($form_data_array['habitation_name_by_language'] as $habitation_name_data){
                                                    if(isset($habitation_name_data['language_code']) && $habitation_name_data['language_code'] == 'en'){
                                                        $habitation_name_english = $habitation_name_data['habitation_name'];
                                                    }
                                                }

                                                //To prepare data for habitation table
                                                $habitationData['OoscHabitation'] = array(
                                                    'oh_district_id' => $villageDetails['OoscVillage']['ov_district_id'],
                                                    'oh_block_id' => $villageDetails['OoscVillage']['ov_block_id'],
                                                    'oh_village_id' => $villageDetails['OoscVillage']['ov_id'],
                                                    'oh_habitation_name' => ucwords($habitation_name_english),
                                                );
                                                
                                                //To send the area data in the response
                                                $area_data = array();
                                                $area_data['district_code'] = $villageDetails['OoscVillage']['ov_district_id'];
                                                $area_data['block_code'] = $villageDetails['OoscVillage']['ov_block_id'];
                                                $area_data['village_code'] = $villageDetails['OoscVillage']['ov_id'];                                            
                                                
                                                $this->OoscHabitation->create();
                                                $habitationData['OoscHabitation']['oh_id'] = $form_data_array['habitation_code'];
                                                $habitationData['OoscHabitation']['oh_date_added'] = date("Y-m-d H:i:s");
                                            
                                            
                                                //to save the data in habitation table and then in habitation details table
                                                if($this->OoscHabitation->save($habitationData)){

                                                    $habitation_primary_key = $this->OoscHabitation->id;
                                                    foreach($form_data_array['habitation_name_by_language'] as $habitation_name_data){
                                                        $habitation_name = $habitation_name_data['habitation_name'];
                                                        $languageDataExist = $this->OoscHabitationDetail->checkRecordExists($habitation_primary_key, $languageArrayByCode[$habitation_name_data['language_code']]);
                                                        $habitation_lang_details = array();
                                                        $habitation_lang_details['OoscHabitationDetail'] = array(
                                                            'ohd_habitation_id' => $habitation_primary_key,
                                                            'ohd_language_id' => $languageArrayByCode[$habitation_name_data['language_code']],
                                                            'ohd_habitation_name' => ucwords($habitation_name)
                                                        );

                                                        if ($languageDataExist) {
                                                            $this->OoscHabitationDetail->id = (int) $languageDataExist;
                                                        } else {
                                                            $this->OoscHabitationDetail->create();
                                                        }
                                                        $this->OoscHabitationDetail->save($habitation_lang_details);
                                                    }

                                                    $output['response'] = array(
                                                        'status' => 'success',
                                                        'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                        'message_code' => '1123',
                                                        'timestamp' => date("Y-m-d H:i:s"),
                                                        'user_id' => $user_id,
                                                        'habitation_id' => $habitation_primary_key,
                                                        'area' => $area_data,
                                                    );

                                                }else{
                                                    //Some error occurred
                                                    $error = true;
                                                    $error_code = 1157;
                                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                                }
                                            }
                                        }else{
                                            //Habitation name data does not exist in request - Invalid API Request
                                            $error = true;
                                            $error_code = 1001;
                                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                        }
                                    }else{
                                        //Wrong village id
                                        $error = true;
                                        $error_code = 1156;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    }
                                }else{
                                    //Village id does not exist in request - Invalid API Request
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                }
                            }else{
                                //user has no access to create habitation
                                $error = true;
                                $error_code = 1087;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('postHabitationCreateDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: postHabitationCreateDetails
     * PM ID: 
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: postAddTagHabitationDetails
     * Purpose: To tag the habitations with school so that only those habitations can be show on mobile app corresponding to village
     * (As per client requirement, planning officer should have a functioanlity to tag the habitation. Suppose, in the village, there are 5 habitations but that school will survey
     * only in 3 habitations then headmaster will map 3 habitations of that village with the school and Surveyor will get only these 3 habitations under village on mobile app. This
     * api is to handle that tagging request and to save the tagging data on the server.)
     * Description:
     * 1. Validated the request - token validation, version validation, required parameter validation
     * 2. After fetching the user details, checked if user has permission for tagging the habitation
     * 3. Then checked if the sent village exist or not. Then checked if all sent habitations exist and are mapped to the sent village. If not, error message are sent in the response.
     * 4. Then check if mapping already exist or not. if not already mapped, the newly sent habitations with the udisecode will be mapped.
     * RETURN VALUES:
     *   Json of success/error message.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 11-Feb-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function postAddTagHabitationDetails() {
        
        $this->layout = false;
        //Output variable, added the message and message_code.
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('postAddTagHabitationDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters should be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //BOC: 4 common parameters should be pass in header so reading the same.
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['udise_code']) && !empty($params['udise_code']) && isset($params['form_data']) && !empty($params['form_data'])) {
                        $user_id = $params['user_id'];
                        $udise_code = isset($params['udise_code']) && !empty($params['udise_code']) ? $params['udise_code'] : '';

                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            
                            //get user type of the request user
                            $user_type = isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] != '' && $userDetails['OoscUser']['ou_user_type_id'] != NULL ? $userDetails['OoscUser']['ou_user_type_id'] : 0;
                            
                            //To check if user have create habitation permisison
                            $tag_habitation_permission = 0;
                            $allowed_user_type_tag_habitation = Configure::read('USER_TYPE_HABITATION_TAGGED_MOBILEAPP');
                            $allowed_user_type_tag_habitation_array = explode(',', $allowed_user_type_tag_habitation);
                            if(in_array($user_type, $allowed_user_type_tag_habitation_array)){
                                $tag_habitation_permission = 1;
                            }
                            
                            if($tag_habitation_permission == 1){
                                
                                $form_data_array = json_decode($params['form_data'], true);
                                if(is_array($form_data_array) && isset($form_data_array['village_id']) && !empty($form_data_array['village_id'])) {
                                    
                                    //check if village exist or not
                                    $villageDetails = $this->OoscVillage->getVillage($form_data_array['village_id']);
                                    if(isset($villageDetails) && !empty($villageDetails)){
                                        
                                        //Code to get the english language habitation name
                                        if(isset($form_data_array['habitations_tagged']) && !empty($form_data_array['habitations_tagged'])){
                                            
                                            //To get all habitation for the sent village id
                                            $habitationsOfThisVillage = array();
                                            $allHabitationsThisVillageData = $this->OoscHabitation->getHabitationByVillage($form_data_array['village_id']);
                                            if(!empty($allHabitationsThisVillageData)){
                                                foreach($allHabitationsThisVillageData as $oneHabitationThisVillageData){
                                                    $habitationsOfThisVillage[] = $oneHabitationThisVillageData['OoscHabitation']['oh_id'];
                                                }
                                            }
                                            $habitationsOfThisVillage = array_unique($habitationsOfThisVillage);
                                            
                                            //check if any requested habitation does not exist or is not mapped with the sent village. In this case, error will be sent in response
                                            $habitation_error_status = 0;
                                            foreach($form_data_array['habitations_tagged'] as $habitation){
                                                $if_habitation_code_exist = $this->OoscHabitation->getHabitation($habitation['habitation_code']);
                                                if(count($if_habitation_code_exist) > 0 && isset($if_habitation_code_exist['OoscHabitation']['oh_id'])) {
                                                    if(!in_array($habitation['habitation_code'], $habitationsOfThisVillage)){
                                                        $habitation_error_status = 1;
                                                    }
                                                }else{
                                                    $habitation_error_status = 1;
                                                }
                                            }
                                            
                                            if($habitation_error_status == 0){
                                                
                                                //tagging of habitations with school
                                                foreach($form_data_array['habitations_tagged'] as $habitation){
                                                    
                                                    $habitationsTaggedToDisecodeData['OoscHabitationsTaggedToDisecode'] = array(
                                                        'ohttd_disecode' => $udise_code,
                                                        'ohttd_habitation_id' => $habitation['habitation_code'],
                                                    );
                                                    
                                                    $tagDataExist = $this->OoscHabitationsTaggedToDisecode->checkRecordExist($habitation['habitation_code'], $udise_code);
                                                    if(count($tagDataExist) > 0 && isset($tagDataExist['OoscHabitationsTaggedToDisecode']['ohttd_id'])) {
                                                        $this->OoscHabitationsTaggedToDisecode->id = $tagDataExist['OoscHabitationsTaggedToDisecode']['ohttd_id'];
                                                    } else {
                                                        $this->OoscHabitationsTaggedToDisecode->create();
                                                        $habitationsTaggedToDisecodeData['OoscHabitationsTaggedToDisecode']['ohttd_date_created'] = date("Y-m-d H:i:s");
                                                    }
                                                    $this->OoscHabitationsTaggedToDisecode->save($habitationsTaggedToDisecodeData);
                                                }
                                                
                                                //success message
                                                $output['response'] = array(
                                                    'status' => 'success',
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                    'message_code' => '1123',
                                                    'timestamp' => date("Y-m-d H:i:s"),
                                                    'user_id' => $user_id,
                                                );        
                                                
                                            }else{
                                                //Some error occurred
                                                $error = true;
                                                $error_code = 1158;
                                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                            }
                                        }else{
                                            //Habitation name data does not exist in request - Invalid API Request
                                            $error = true;
                                            $error_code = 1001;
                                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                        }
                                    }else{
                                        //Wrong village id
                                        $error = true;
                                        $error_code = 1156;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    }
                                }else{
                                    //Village id does not exist in request - Invalid API Request
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                }
                            }else{
                                //user has no access for tagging habitations
                                $error = true;
                                $error_code = 1087;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('postAddTagHabitationDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: postAddTagHabitationDetails
     * PM ID: 
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: postRemoveTagHabitationDetails
     * Purpose: To untag the habitations with school
     * (As per client requirement, planning officer should have a functioanlity to tag the habitation. Suppose, in the village, there are 5 habitations but that school will survey
     * only in 3 habitations then headmaster will map 3 habitations of that village with the school and Surveyor will get only these 3 habitations under village on mobile app. This
     * api is to handle that untagging request and to delete the tagging data on the server.)
     * Description:
     * 1. Validated the request - token validation, version validation, required parameter validation
     * 2. After fetching the user details, checked if user has permission for tagging the habitation
     * 3. Then check if mapping exist. If exist, delete the mapping of habitation with the sent UDise code.
     * RETURN VALUES:
     *   Json of success/error message.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 11-Feb-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function postRemoveTagHabitationDetails() {
        
        $this->layout = false;
        //Output variable, added the message and message_code.
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('postRemoveTagHabitationDetails', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters should be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //BOC: 4 common parameters should be pass in header so reading the same.
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['udise_code']) && !empty($params['udise_code']) && isset($params['form_data']) && !empty($params['form_data'])) {
                        $user_id = $params['user_id'];
                        $udise_code = isset($params['udise_code']) && !empty($params['udise_code']) ? $params['udise_code'] : '';

                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            
                            //get user type of the request user
                            $user_type = isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] != '' && $userDetails['OoscUser']['ou_user_type_id'] != NULL ? $userDetails['OoscUser']['ou_user_type_id'] : 0;
                            
                            //To check if user have create habitation permisison
                            $tag_habitation_permission = 0;
                            $allowed_user_type_tag_habitation = Configure::read('USER_TYPE_HABITATION_TAGGED_MOBILEAPP');
                            $allowed_user_type_tag_habitation_array = explode(',', $allowed_user_type_tag_habitation);
                            if(in_array($user_type, $allowed_user_type_tag_habitation_array)){
                                $tag_habitation_permission = 1;
                            }
                            
                            if($tag_habitation_permission == 1){
                                
                                $form_data_array = json_decode($params['form_data'], true);
                                if(is_array($form_data_array) && isset($form_data_array['village_id']) && !empty($form_data_array['village_id'])) {
                                    
                                    //check if village exist or not
                                    $villageDetails = $this->OoscVillage->getVillage($form_data_array['village_id']);
                                    if(isset($villageDetails) && !empty($villageDetails)){
                                        
                                        //Code to get the english language habitation name
                                        if(isset($form_data_array['habitations_untagged']) && !empty($form_data_array['habitations_untagged'])){
                                                
                                                //untagging of habitations with school
                                                foreach($form_data_array['habitations_untagged'] as $habitation){
                                                    
                                                    $tagDataExist = $this->OoscHabitationsTaggedToDisecode->checkRecordExist($habitation['habitation_code'], $udise_code);
                                                    if(count($tagDataExist) > 0) {
                                                        $this->OoscHabitationsTaggedToDisecode->deleteAll(array("ohttd_disecode" => $udise_code, "ohttd_habitation_id" => $habitation['habitation_code']));
                                                    }
                                                }
                                                
                                                //success message
                                                $output['response'] = array(
                                                    'status' => 'success',
                                                    'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                                    'message_code' => '1123',
                                                    'timestamp' => date("Y-m-d H:i:s"),
                                                    'user_id' => $user_id,
                                                );        
                                        }else{
                                            //Habitation name data does not exist in request - Invalid API Request
                                            $error = true;
                                            $error_code = 1001;
                                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                        }
                                    }else{
                                        //Wrong village id
                                        $error = true;
                                        $error_code = 1156;
                                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    }
                                }else{
                                    //Village id does not exist in request - Invalid API Request
                                    $error = true;
                                    $error_code = 1001;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                }
                            }else{
                                //user has no access for tagging habitations
                                $error = true;
                                $error_code = 1087;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                            }
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('postRemoveTagHabitationDetails', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: postRemoveTagHabitationDetails
     * PM ID: 
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getHabitationsCurrentStatus
     * Purpose: To get if habitation has been deleted or not and if not deleted, what village is mapped with that.
     * (masters data will be synced using APIs from Evidyavahini and it is possible that the mapping of masters can be changed or deleted so we are checking habitations before 
     * submitting the offline saved surveys from mobile app so that we can discard those surveys for which now, habiatation has been deleted and also can handle if mapped valllage changed)
     * Description:
     * 1. Validated the request - token validation, version validation, required parameter validation
     * 2. Check if habitation exist or not. If not exist, simply send the exist status 0 for that habitation
     * 3. If habitation exist, send the exist status 1 and also send mapped village
     * RETURN VALUES:
     *   Json of success/error message.
     * CALLED FROM:
     *   1. Mobile App
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 12-Feb-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getHabitationsCurrentStatus() {
        
        $this->layout = false;
        //Output variable, added the message and message_code.
        $output = array(
            'response' => array(
                'status' => 'failure',
                'message' => '',
                'message_code' => ''
            )
        );

        //Log Request
        parent::logAppRequest('getHabitationsCurrentStatus', json_encode($output));

        $error = false;
        $error_msg = '';
        $error_code = '';
        
        //BOC: 4 common parameters should be pass in header so reading the same.
        //Get Request headers
        $requestHeaders = apache_request_headers();
        
        //Get Api Version from Request headers
        $apiVersion = (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '';
        //Get Device ID from Request headers
        $deviceId = (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '';
        //Get Corelation ID from Request headers
        $correlationId = (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '';
        //Get Token from Request headers
        $token = (!empty($requestHeaders['token'])) ? $requestHeaders['token'] : '';
        //BOC: 4 common parameters should be pass in header so reading the same.
        
        $params = $this->request->data;//Reading the parameters of each API.
        
        //Decrypt Token using Secret
        $tokenMatch = $this->checkToken($token, $requestHeaders, $params);
        if ($tokenMatch) {
            //Validate Input Params
            if (isset($apiVersion)) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                if ($verify_version) {
                    //API version validated successfully
                    
                    //verify the required parameters.
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['udise_code']) && !empty($params['udise_code']) && isset($params['habitations_to_check']) && !empty($params['habitations_to_check'])) {
                        $user_id = $params['user_id'];
                        $udise_code = $params['udise_code'];
                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            
                            //check if habitation exist or not. Also, if exist, with which village it is mapped
                            $habitations_detail = array();
                            $habitations_to_check = $params['habitations_to_check'];
                            $habitations_array = explode(',', $habitations_to_check);
                            foreach($habitations_array as $habitation){
                                $habitation = trim($habitation);
                                $if_habitation_code_exist = $this->OoscHabitation->getHabitation($habitation);
                                if(count($if_habitation_code_exist) > 0 && isset($if_habitation_code_exist['OoscHabitation']['oh_id'])) {
                                    $tagDataExist = $this->OoscHabitationsTaggedToDisecode->checkRecordExist($habitation, $udise_code);
                                    if(count($tagDataExist) > 0 && isset($tagDataExist['OoscHabitationsTaggedToDisecode']['ohttd_id'])){
                                        $habitations_detail[] = array('habitation_code' => $habitation, 'habitation_name' => $if_habitation_code_exist['OoscHabitation']['oh_habitation_name'], 'exist_status' => '1', 'mapped_village' => $if_habitation_code_exist['OoscHabitation']['oh_village_id'], 'is_tagged' => '1');
                                    }else{
                                        $habitations_detail[] = array('habitation_code' => $habitation, 'habitation_name' => $if_habitation_code_exist['OoscHabitation']['oh_habitation_name'], 'exist_status' => '1', 'mapped_village' => $if_habitation_code_exist['OoscHabitation']['oh_village_id'], 'is_tagged' => '0');
                                    }
                                }else{
                                    $habitations_detail[] = array('habitation_code' => $habitation, 'habitation_name' => '', 'exist_status' => '0', 'mapped_village' => '', 'is_tagged' => '0');
                                }
                            }

                            //success message
                            $output['response'] = array(
                                'status' => 'success',
                                'message' => $this->OoscMessage->getMessageByLanguageCode('1123', isset($params['language_code']) ? $params['language_code'] : ''),
                                'message_code' => '1123',
                                'timestamp' => date("Y-m-d H:i:s"),
                                'user_id' => $user_id,
                                'habitations_detail' => $habitations_detail,
                            );        
                            
                        } else {
                            //user id (invalid user id) - Throw Error
                            $error = true;
                            $error_code = 1113;
                            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                        }
                    } else {
                        //Invalid API request - Throw Error
                        $error = true;
                        $error_code = 1001;
                        $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                    }
                } else {
                    //Invalid API Version - Throw Error
                    $error = true;
                    $error_code = 1106;
                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                }
            } else {
                //Invalid API Version.
                $error = true;
                $error_code = 1106;
                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
            }
        } else {
            //Token Mismatch Error
            $error = true;
            $error_code = 1107;
            $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
        }
            
        if ($error) {
            $output['response'] = array(
                'status' => 'failure',
                'message' => $error_msg,
                'message_code' => $error_code
            );
        }

        //Log Request
        parent::logAppRequest('getHabitationsCurrentStatus', json_encode($output));

        //Send response to Source
        echo json_encode($output);
        die;
    }
    /* End:
     * Function Name: getHabitationsCurrentStatus
     * PM ID: 
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getEvidyaToken
     * Purpose: This function is to get the token from the JEPC so that we can send toke in create/update user request
     * Description:
     
     * RETURN VALUES:
     *   response with status, error_message and auth_token if got successfully
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 22-January-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getEvidyaToken($requestUrl = '', $apiKey = '', $for = ''){
        $responseToReturn = array();
        if(!empty($requestUrl) && !empty($apiKey)){
            
            $logRequestData = "RequestTime: ".date('Y-m-d h:i:s')." Request: ".$requestUrl;
            
            //CURL request for get token
            $reqToken = curl_init($requestUrl);
            curl_setopt($reqToken, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($reqToken, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($reqToken, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($reqToken, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($reqToken, CURLOPT_TIMEOUT, 30);
            curl_setopt($reqToken, CURLOPT_HTTPHEADER, array("api-key: ".$apiKey.""));
            $tokenResponse = curl_exec ($reqToken);
            curl_close ($reqToken);
            
            $tokenResponseData = json_decode($tokenResponse, true);
            
            $logResponseData = "ResponseTime: ".date('Y-m-d h:i:s')." Response: ".$tokenResponse;
            
            //Log Request and Respose
            $logFilePath = WWW_ROOT . "files/api_logs/".date("Y-m-d")."_evidhya_token_api.log";
            parent::logEvidhyaApiRequestResponse('getEvidyaToken'.$for, $logRequestData, $logResponseData, $logFilePath);
            
            //To handle the response
            if(!empty($tokenResponseData)){
                if($tokenResponseData['status'] == '200'){
                    $responseToReturn['status'] = $tokenResponseData['status'];
                    $responseToReturn['error_message'] = $tokenResponseData['error_msg'];
                    $tokenData = $tokenResponseData['result'];
                    $responseToReturn['auth_token'] = $tokenData['auth_token'];
                }else{
                    $responseToReturn['status'] = $tokenResponseData['status'];
                    $responseToReturn['error_message'] = $tokenResponseData['error_msg'];
                }
            }
        }
        
        //Return the response
        return $responseToReturn;
    }
    /* End:
     * Function Name: getEvidyaToken
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getEvidyaUsers
     * Purpose: This function is to fetch the Users from the JEPC which we need to create/update on our end
     * Description:
     
     * RETURN VALUES:
     *   N/A
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 22-January-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getEvidyaUsers($createUpdate = 'update', $pageNumber = ''){
        
        //Get the URL and API KEY from config file
        $requestUrl = Configure::read('EVIDYA_API_URL');
        $requestApiKey = Configure::read('EVIDYA_API_KEY');
        $requestApiPageLimit = Configure::read('EVIDYA_API_PAGE_LIMIT');
        
        //create the complete Url for get token API
        $requestTokenUrl = $requestUrl . '/api/getToken';
        //Call th function to send the request to get the token
        $authTokenResponse = $this->getEvidyaToken($requestTokenUrl, $requestApiKey, 'ForUsers');
        
        //handle the blank resposne
        if(!empty($authTokenResponse)){
            //handle the response if any error comes
            if(isset($authTokenResponse['status']) && $authTokenResponse['status'] == '200'){
                //handle the response without auth token
                if(isset($authTokenResponse['auth_token']) && $authTokenResponse['auth_token'] != ''){
                    
                    //To prepare data and URL for create user
                    if($createUpdate == 'create'){
                        //Request URL
                        $requestUserUrl = $requestUrl . '/api/console/v2/getUsers';
                        
                        //To get the last page number for which we have fetched data
                        $requestPageNumberFile = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_users_create_request.txt";
                        $requestPageNumberFileHandler = fopen($requestPageNumberFile, "r");
                        $requestPageNumberFileContent = fread($requestPageNumberFileHandler, 100);
                        fclose($requestPageNumberFileHandler);
                        $requestParametersData = json_decode($requestPageNumberFileContent, true);
                        
                        //To set the page number for which we need to send the request
                        $requestPageNumber = 1;
                        if(!empty($requestParametersData) && isset($requestParametersData['last_requested_page_number'])){
                            $requestPageNumber = $requestParametersData['last_requested_page_number'] + 1;
                        }
                        
                        if(isset($pageNumber) && $pageNumber != ''){
                            $requestPageNumber = $pageNumber;
                        }
                        
                        //prepare data to be sent in post
                        $requestuserData = array(
                            'method' => 'getUsers',
                            'page_no' => $requestPageNumber,
                            'page_limit' => $requestApiPageLimit
                        );
                        $postData = http_build_query($requestuserData);
                        
                    }
                    //To prepare data and URL for update user
                    else{
                        
                        //Request URL
                        $requestUserUrl = $requestUrl . '/api/console/v2/getUsers';
                        
                        //To get the last page number for which we have fetched data
                        $requestPageNumberFile = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_users_update_request.txt";
                        $requestPageNumberFileHandler = fopen($requestPageNumberFile, "r");
                        $requestPageNumberFileContent = fread($requestPageNumberFileHandler, 100);
                        fclose($requestPageNumberFileHandler);
                        $requestParametersData = json_decode($requestPageNumberFileContent, true);
                        
                        //to set the page number for which we need to send the request
                        $requestPageNumber = 1;
                        if(!empty($requestParametersData) && isset($requestParametersData['last_requested_page_number'])){
                            $requestPageNumber = $requestParametersData['last_requested_page_number'] + 1;
                        }
                        
                        if(!empty($requestParametersData) && isset($requestParametersData['last_fetch_timestamp'])){
                            $lastFetchTimestamp = $requestParametersData['last_fetch_timestamp'];
                        }else{
                            $lastFetchTimestamp = time();
                            $requestPageNumber = 1;
                        }
                        
                        if(isset($pageNumber) && $pageNumber != ''){
                            $requestPageNumber = $pageNumber;
                        }
                        
                        //prepare data to be sent in post
                        $requestuserData = array(
                            'method' => 'getUsers',
                            'page_no' => $requestPageNumber,
                            'page_limit' => $requestApiPageLimit,
                            'last_fetch_timestamp' => $lastFetchTimestamp
                        );
                        $postData = http_build_query($requestuserData);
                    }
                    
                    $logRequestData = "RequestTime: ".date('Y-m-d h:i:s')." Request: ".$requestUserUrl.'?'.$postData;

                    //To send the request
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $requestUserUrl);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("api-key: ".$requestApiKey."", "auth-token: ".$authTokenResponse['auth_token'].""));
                    $userResponse = curl_exec ($ch);
                    curl_close ($ch);
                    
                    $logResponseData = "ResponseTime: ".date('Y-m-d h:i:s')." Response: ".$userResponse;
                    
                    //Log Request and Response
                    $logFilePath = WWW_ROOT . "files/api_logs/".date("Y-m-d")."_evidhya_users_api.log";
                    parent::logEvidhyaApiRequestResponse('getEvidyaUser-'.$createUpdate, $logRequestData, $logResponseData, $logFilePath);
                    
                    $userResponseData = json_decode($userResponse,true);
                    
                    if(!empty($userResponseData)){
                        if(isset($userResponseData['status']) && $userResponseData['status'] == 'success'){
                            if(!empty($userResponseData['users'])){
                                
                                if($createUpdate != 'create'){
                                    $lastUserUpdateTime = $lastFetchTimestamp;
                                }
                                
                                foreach($userResponseData['users'] as $oneUserData){
                                    
                                    $checkDiseCodeExist = $this->OoscDiseCode->getSchoolDetailsByDiseCode(trim($oneUserData['vchUdiseCode']));
                                    
                                    if(!empty($checkDiseCodeExist) && count($checkDiseCodeExist) > 0){
                                        
                                        $userFirstName = '';
                                        $userLastName = '';
                                        if(isset($oneUserData['vchTeacherName']) && trim($oneUserData['vchTeacherName']) != ''){
                                            $userNameArray = explode(' ', $oneUserData['vchTeacherName']);
                                            if(sizeof($userNameArray) == 1){
                                                $userFirstName = $userNameArray[0];
                                            }else{
                                                $userLastName = $userNameArray[sizeof($userNameArray) - 1];
                                                unset($userNameArray[sizeof($userNameArray) - 1]);
                                                $userFirstName = implode(' ', $userNameArray);
                                            }
                                        }

                                        $userDetailsFromApi = array();
                                        $userDetailsFromApi['OoscUser'] = array(
                                            'ou_user_type_id' => '8',
                                            'ou_user_first_name' => ucwords($userFirstName),
                                            'ou_user_last_name' => ucwords($userLastName),
                                            'ou_user_name' => trim($oneUserData['vchTeacherId']),
                                            'ou_password' => trim($oneUserData['vchPassword']),
                                            'ou_date_added' => trim($oneUserData['createdOn']),
                                            'ou_date_updated' => isset($oneUserData['updatedOn']) && $oneUserData['updatedOn'] != '' && $oneUserData['updatedOn'] != NULL ? $oneUserData['updatedOn']: date("Y-m-d H:i:s")
                                        );

                                        $isUserExist = $this->OoscUser->getUserByUserName(trim($oneUserData['vchTeacherId']));
                                        
                                        if (isset($isUserExist) && !empty($isUserExist)) {

                                            $this->OoscUser->id = (int) $isUserExist['OoscUser']['ou_id'];
                                            if($this->OoscUser->save($userDetailsFromApi)){

                                                $schoolDiseCode = '';
                                                $schoolDetails = $this->OoscUser->getSchoolDetailsBySurveyorId($isUserExist['OoscUser']['ou_id']);
                                                if(count($schoolDetails) > 0) {
                                                    $schoolDiseCode = $schoolDetails[0]['OoscDiseCode']['odc_dise_code'];
                                                }

                                                //Create User Area mapping 
                                                if($schoolDiseCode == ''){
                                                    $userId = $isUserExist['OoscUser']['ou_id'];
                                                    $userDiseCode = trim($oneUserData['vchUdiseCode']);
                                                    $this->createUpdateUserAreaMappingforApiUsers($userId, $userDiseCode, 'create');
                                                }
                                                //Update User Area mapping becuase UDISE changed for this user
                                                else if($schoolDiseCode != trim($oneUserData['vchUdiseCode'])){
                                                    $userId = $isUserExist['OoscUser']['ou_id'];
                                                    $userDiseCode = trim($oneUserData['vchUdiseCode']);
                                                    $this->createUpdateUserAreaMappingforApiUsers($userId, $userDiseCode, 'update');
                                                }
                                            }else{
                                                echo "User could not be updated";
                                            }
                                        }else{

                                            $this->OoscUser->create();
                                            if($this->OoscUser->save($userDetailsFromApi)){
                                                
                                                //Create User Area Mapping
                                                $userId = $this->OoscUser->id;
                                                $userDiseCode = trim($oneUserData['vchUdiseCode']);
                                                $this->createUpdateUserAreaMappingforApiUsers($userId, $userDiseCode, 'create');
                                            }
                                        }
                                        
                                        if($createUpdate != 'create'){
                                            $lastUserUpdateTime = strtotime($oneUserData['updatedOn']);
                                        }
                                        
                                    }else{
                                        
                                        //Write details into the file if any school for the teacher is not created in the system
                                        $noSchoolFilePath = Configure::read('EVIDYA_API_FILES_PATH') . "no_school_for_user.txt";
                                        $noSchoolFile = fopen($noSchoolFilePath, 'a');
                                        $noSchoolFileData = '--Operation: '.$createUpdate.'--PageNumber: '.$requestPageNumber.'--No School '.$oneUserData['vchUdiseCode'].' for Teacher '.$oneUserData['vchTeacherId'].' is created in system on date '.date("Y-m-d H:i:s").'----'. "\n";
                                        fwrite($noSchoolFile, $noSchoolFileData);
                                        fclose($noSchoolFile);
                                    }
                                }
                                
                                //To update the page number and timestamp in the files
                                if($createUpdate == 'create'){
                                    $createDataFilePath = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_users_create_request.txt";
                                    $createDataFile = fopen($createDataFilePath, 'w+');
                                    $createDataToSave['total_records'] = $userResponseData['total_users'];
                                    $createDataToSave['last_requested_page_number'] = $requestPageNumber;
                                    fwrite($createDataFile, json_encode($createDataToSave));
                                    fclose($createDataFile);
                                }else{
                                    $updateDataFilePath = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_users_update_request.txt";
                                    $updateDataFile = fopen($updateDataFilePath, 'w+');
                                    $updateDataToSave['total_records'] = $userResponseData['total_users'];
                                    $updateDataToSave['last_requested_page_number'] = 0;
                                    $updateDataToSave['last_fetch_timestamp'] = $lastUserUpdateTime;
                                    fwrite($updateDataFile, json_encode($updateDataToSave));
                                    fclose($updateDataFile);
                                }
                            }else{
                                echo "no user to create/update";die;
                            }
                        }else{
                            echo "some server error occured in getting user details";die;
                        }
                    }else{
                        echo "some error occured in getting user details";die;
                    }
                }else{
                    echo "Auth Token not found in the response";die;
                }
            }else{
                if(isset($authTokenResponse['error_message']) && $authTokenResponse['error_message'] != ''){
                    echo $authTokenResponse['error_message'];die;
                }else{
                    echo "some server error occured in getting token";die;
                }
            }
        }else{
            echo "some error occured in getting token";die;
        }
        echo "success";die;
    }
    /* End:
     * Function Name: getEvidyaUsers
     */    
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: createUpdateUserAreaMappingforApiUsers
     * Purpose: This function is to create/update the User Area Mapping with users for the users created using APIs
     * Description:
     
     * RETURN VALUES:
     *   N/A
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 22-January-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function createUpdateUserAreaMappingforApiUsers($userId = '', $diseCode = '', $action = 'create'){
        if(!empty($userId) && !empty($diseCode)){
            
            //Get the area details of the dise code
            $diseCodeDetails = $this->OoscDiseCode->getSchoolDetailsByDiseCode(trim($diseCode));
            if(!empty($diseCodeDetails)){
                
                $districtId = $diseCodeDetails[0]['OoscDiseCode']['odc_district_id'];
                $blockId = $diseCodeDetails[0]['OoscDiseCode']['odc_block_id'];
                $clusterId = $diseCodeDetails[0]['OoscDiseCode']['odc_cluster_id'];
                $panchayatId = $diseCodeDetails[0]['OoscDiseCode']['odc_panchayat_id'];
                $diseCodeId = $diseCodeDetails[0]['OoscDiseCode']['odc_id'];
                
                //check if area mapping for this user is already created
                $checkUserAreaExist = $this->OoscUserArea->checkUserAreaExistOnlyByUserId($userId);
                if (isset($checkUserAreaExist['OoscUserArea']['oua_id']) && !empty($checkUserAreaExist['OoscUserArea']['oua_id']) && $action == 'update')  {
                    //update the area mapping if user is already created
                    $this->OoscUserArea->updateUserAreaDetails($checkUserAreaExist['OoscUserArea']['oua_id'], $userId, $districtId, $blockId, $clusterId, $panchayatId, '', '', $diseCodeId);
                } else if($action == 'create'){
                    //create user area mapping for new user
                    $this->OoscUserArea->insertUserAreaDetails($userId, $districtId, $blockId, $clusterId, $panchayatId, '', '', $diseCodeId);
                }
            }
        }
    }
    /* End:
     * Function Name: CreateUpdateUserAreaMappingforApiUsers
     */
    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getEvidhyaDisecodes
     * Purpose: This function is to fetch the Masters from the JEPC which we need to create/update on our end
     * Description:
     
     * RETURN VALUES:
     *   N/A
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 18-February-2021
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getEvidhyaDisecodes($createUpdate = 'update', $pageNumber = ''){
        
        //Get the URL and API KEY from config file
        $requestUrl = Configure::read('EVIDYA_API_URL');
        $requestApiKey = Configure::read('EVIDYA_API_KEY');
        $requestApiPageLimit = Configure::read('EVIDYA_API_PAGE_LIMIT');
        
        //create the complete Url for get token API
        $requestTokenUrl = $requestUrl . '/api/getToken';
        //Call th function to send the request to get the token
        $authTokenResponse = $this->getEvidyaToken($requestTokenUrl, $requestApiKey, 'ForDisecodes');
        
        //handle the blank resposne
        if(!empty($authTokenResponse)){
            //handle the response if any error comes
            if(isset($authTokenResponse['status']) && $authTokenResponse['status'] == '200'){
                //handle the response without auth token
                if(isset($authTokenResponse['auth_token']) && $authTokenResponse['auth_token'] != ''){
                    
                    //Request URL
                    $requestDisecodesUrl = $requestUrl . '/api/console/v2/getDisecodes';
                    
                    //To prepare the request data in case of create
                    //if not sending the timestamp and sending the next page number from request
                    if($createUpdate == 'create'){
                        //To get the last page number for which we have fetched data
                        $requestPageNumberFile = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_masters_create_request.txt";
                        $requestPageNumberFileHandler = fopen($requestPageNumberFile, "r");
                        $requestPageNumberFileContent = fread($requestPageNumberFileHandler, 100);
                        fclose($requestPageNumberFileHandler);
                        $requestParametersData = json_decode($requestPageNumberFileContent, true);
                        
                        //To set the page number for which we need to send the request
                        $requestPageNumber = 1;
                        if(!empty($requestParametersData) && isset($requestParametersData['last_requested_page_number'])){
                            $requestPageNumber = $requestParametersData['last_requested_page_number'] + 1;
                        }
                        
                        if(isset($pageNumber) && $pageNumber != ''){
                            $requestPageNumber = $pageNumber;
                        }
                        
                        //prepare data to be sent in post
                        $requestdisecodeData = array(
                            'method' => 'getDisecodes',
                            'page_no' => $requestPageNumber,
                            'page_limit' => $requestApiPageLimit
                        );
                        $postData = http_build_query($requestdisecodeData);
                        
                    }
                    //To prepare the request data in case of update
                    //if sending the timestamp and sending the page number from request as 1 always because we will not update the page number later in this function
                    else{
                        
                        //To get the last page number for which we have fetched data
                        $requestPageNumberFile = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_masters_update_request.txt";
                        $requestPageNumberFileHandler = fopen($requestPageNumberFile, "r");
                        $requestPageNumberFileContent = fread($requestPageNumberFileHandler, 100);
                        fclose($requestPageNumberFileHandler);
                        $requestParametersData = json_decode($requestPageNumberFileContent, true);
                        
                        //to set the page number for which we need to send the request
                        $requestPageNumber = 1;
                        if(!empty($requestParametersData) && isset($requestParametersData['last_requested_page_number'])){
                            $requestPageNumber = $requestParametersData['last_requested_page_number'] + 1;
                        }
                        
                        if(!empty($requestParametersData) && isset($requestParametersData['last_fetch_timestamp'])){
                            $lastFetchTimestamp = $requestParametersData['last_fetch_timestamp'];
                        }else{
                            $lastFetchTimestamp = time();
                            $requestPageNumber = 1;
                        }
                        
                        if(isset($pageNumber) && $pageNumber != ''){
                            $requestPageNumber = $pageNumber;
                        }
                        
                        //prepare data to be sent in post
                        $requestdisecodeData = array(
                            'method' => 'getDisecodes',
                            'page_no' => $requestPageNumber,
                            'page_limit' => $requestApiPageLimit,
                            'last_fetch_timestamp' => $lastFetchTimestamp
                        );
                        $postData = http_build_query($requestdisecodeData);
                    }
                    
                    $logRequestData = "RequestTime: ".date('Y-m-d h:i:s')." Request: ".$requestDisecodesUrl.'?'.$postData;

                    //To send the request
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $requestDisecodesUrl);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("api-key: ".$requestApiKey."", "auth-token: ".$authTokenResponse['auth_token'].""));
                    $disecodeResponse = curl_exec ($ch);
                    curl_close ($ch);
                    
                    $logResponseData = "ResponseTime: ".date('Y-m-d h:i:s')." Response: ".json_encode($disecodeResponse);
                    
                    //Log Request and Response
                    $logFilePath = WWW_ROOT . "files/api_logs/".date("Y-m-d")."_evidhya_masters_api.log";
                    parent::logEvidhyaApiRequestResponse('getEvidyaMaster-'.$createUpdate, $logRequestData, $logResponseData, $logFilePath);
                    
                    $disecodesResponseData = json_decode($disecodeResponse, true);
                    
                    if(!empty($disecodesResponseData)){
                        if(isset($disecodesResponseData['status']) && $disecodesResponseData['status'] == 'success'){
                            
                            if(!empty($disecodesResponseData['disecodes'])){
                                
                                if($createUpdate != 'create'){
                                    $lastDiseCodeUpdateTime = $lastFetchTimestamp;
                                }
                                
                                $language_array = array(1=>'en', 2=>'hi');
                                
                                foreach($disecodesResponseData['disecodes'] as $oneDisecodeData){
                                    
                                    $error_warning_success_log_details = array();
                                    
                                    if(isset($oneDisecodeData['vchUdiseCode']) && $oneDisecodeData['vchUdiseCode'] != '' && strlen((string)$oneDisecodeData['vchUdiseCode']) == 11){
                                        
                                        $district_code_for_school = NULL;
                                        $assembly_code_for_school = NULL;
                                        $block_code_for_school = NULL;
                                        $cluster_code_for_school = NULL;
                                        $panchayat_code_for_school = NULL;
                                        $village_code_for_school = NULL;
                                        
                                        //BOC: Masters create and update
                                        if(isset($oneDisecodeData['vchSchoolName']) && $oneDisecodeData['vchSchoolName'] != ''){
                                            
                                            //BOC: District data check and create/update
                                            $district_error_status = 0;
                                            if(isset($oneDisecodeData['intDistrictCode']) && trim($oneDisecodeData['intDistrictCode']) != ''){
                                                if(isset($oneDisecodeData['vchDistName']) && trim($oneDisecodeData['vchDistName']) != ''){
                                                }else{
                                                    $district_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "District name is not set";
                                                }
                                            }else{
                                                $district_error_status = 1;
                                                $error_warning_success_log_details['error'][] = "District code is not set";
                                            }
                                            
                                            if($district_error_status == 0){

                                                $district_details['OoscDistrict'] = array(
                                                    'od_district_name' => ucwords($oneDisecodeData['vchDistName']),
                                                );

                                                $districtDataExist = $this->OoscDistrict->getDistrict($oneDisecodeData['intDistrictCode']);
                                                if(count($districtDataExist) > 0 && isset($districtDataExist['OoscDistrict']['od_id'])) {
                                                    $this->OoscDistrict->id = $districtDataExist['OoscDistrict']['od_id'];
                                                } else {
                                                    $this->OoscDistrict->create();
                                                    $district_details['OoscDistrict']['od_id'] = $oneDisecodeData['intDistrictCode'];
                                                    $district_details['OoscDistrict']['od_date_added'] = date("Y-m-d H:i:s");
                                                }
                                                
                                                if($this->OoscDistrict->save($district_details)){
                                                    
                                                    $district_code_for_school = $oneDisecodeData['intDistrictCode'];
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscDistrictDetail->checkRecordExists($oneDisecodeData['intDistrictCode'], $lkey);
                                                            $district_lang_details = array();
                                                            $district_lang_details['OoscDistrictDetail'] = array(
                                                                'odd_district_id' => $oneDisecodeData['intDistrictCode'],
                                                                'odd_language_id' => $lkey,
                                                                'odd_district_name' => ucwords($oneDisecodeData['vchDistName'])
                                                            );
                                                            
                                                            if ($languageDataExist) {
                                                                $this->OoscDistrictDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscDistrictDetail->create();
                                                            }
                                                            $this->OoscDistrictDetail->save($district_lang_details);
                                                        }
                                                    }
                                                }else{
                                                    $district_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "District Code ".$oneDisecodeData['intDistrictCode']." not created/updated";
                                                }
                                            }
                                            //EOC: District data check and create/update
                                            
                                            //BOC: Assembly data check and create/update
                                            $assembly_error_status = 0;
                                            if(isset($oneDisecodeData['intAssemblyCode']) && trim($oneDisecodeData['intAssemblyCode']) != ''){
                                                if(isset($oneDisecodeData['vchAssemblyConstName']) && trim($oneDisecodeData['vchAssemblyConstName']) != ''){
                                                }else{
                                                    $assembly_error_status = 1;
                                                    $error_warning_success_log_details['warning'][] = "Assembly name is not set";
                                                }
                                            }else{
                                                $assembly_error_status = 1;
                                                $error_warning_success_log_details['warning'][] = "Assembly code is not set";
                                            }
                                            
                                            if($assembly_error_status == 0){
                                                
                                                $assembly_details['OoscAssembly'] = array(
                                                    'oa_assembly_name' => ucwords($oneDisecodeData['vchAssemblyConstName']),
                                                );
                                                
                                                $assemblyDataExist = $this->OoscAssembly->getAssembly($oneDisecodeData['intAssemblyCode']);
                                                if(count($assemblyDataExist) > 0 && isset($assemblyDataExist['OoscAssembly']['oa_id'])) {
                                                    $this->OoscAssembly->id = $assemblyDataExist['OoscAssembly']['oa_id'];
                                                } else {
                                                    $this->OoscAssembly->create();
                                                    $assembly_details['OoscAssembly']['oa_id'] = $oneDisecodeData['intAssemblyCode'];
                                                    $assembly_details['OoscAssembly']['oa_date_added'] = date("Y-m-d H:i:s");
                                                }
                                                
                                                if($this->OoscAssembly->save($assembly_details)){
                                                    
                                                    $assembly_code_for_school = $oneDisecodeData['intAssemblyCode'];
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscAssemblyDetail->checkRecordExists($oneDisecodeData['intAssemblyCode'], $lkey);
                                                            $assembly_lang_details = array();
                                                            $assembly_lang_details['OoscAssemblyDetail'] = array(
                                                                'oad_assembly_id' => $oneDisecodeData['assembly']['intAssemblyCode'],
                                                                'oad_language_id' => $lkey,
                                                                'oad_assembly_name' => ucwords($oneDisecodeData['vchAssemblyConstName'])
                                                            );

                                                            if ($languageDataExist) {
                                                                $this->OoscAssemblyDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscAssemblyDetail->create();
                                                            }
                                                            $this->OoscAssemblyDetail->save($assembly_lang_details);
                                                        }
                                                    }   
                                                }else{
                                                    $assembly_error_status = 1;
                                                    $error_warning_success_log_details['warning'][] = "Assembly Code ".$oneDisecodeData['intAssemblyCode']." not created/updated";
                                                }
                                            }
                                            //EOC: Assembly data check and create/update

                                            //BOC: Block data check and create/update
                                            $block_error_status = 0;
                                            if(isset($oneDisecodeData['intBlockCode']) && trim($oneDisecodeData['intBlockCode']) != ''){
                                                if(isset($oneDisecodeData['vchBlockName']) && trim($oneDisecodeData['vchBlockName']) != ''){
                                                }else{
                                                    $block_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "Block name is not set";
                                                }
                                            }else{
                                                $block_error_status = 1;
                                                $error_warning_success_log_details['error'][] = "Block code is not set";
                                            }
                                            
                                            if($block_error_status == 0 && $district_error_status == 0){

                                                $block_details['OoscBlock'] = array(
                                                    'ob_district_id' => $oneDisecodeData['intDistrictCode'],
                                                    'ob_block_name' => ucwords($oneDisecodeData['vchBlockName']),
                                                );

                                                $blockDataExist = $this->OoscBlock->getBlock($oneDisecodeData['intBlockCode']);
                                                if(count($blockDataExist) > 0 && isset($blockDataExist['OoscBlock']['ob_id'])) {
                                                    $this->OoscBlock->id = $blockDataExist['OoscBlock']['ob_id'];
                                                } else {
                                                    $this->OoscBlock->create();
                                                    $block_details['OoscBlock']['ob_id'] = $oneDisecodeData['intBlockCode'];
                                                    $block_details['OoscBlock']['ob_date_added'] = date("Y-m-d H:i:s");
                                                }

                                                if($this->OoscBlock->save($block_details)){
                                                    
                                                    $block_code_for_school = $oneDisecodeData['intBlockCode'];
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscBlockDetail->checkRecordExists($oneDisecodeData['intBlockCode'], $lkey);
                                                            $block_lang_details = array();
                                                            $block_lang_details['OoscBlockDetail'] = array(
                                                                'obd_block_id' => $oneDisecodeData['intBlockCode'],
                                                                'obd_language_id' => $lkey,
                                                                'obd_block_name' => ucwords($oneDisecodeData['vchBlockName'])
                                                            );
                                                            
                                                            if ($languageDataExist) {
                                                                $this->OoscBlockDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscBlockDetail->create();
                                                            }
                                                            $this->OoscBlockDetail->save($block_lang_details);
                                                        }
                                                    }
                                                }else{
                                                    $block_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "Block Code ".$oneDisecodeData['intBlockCode']." not created/updated";
                                                }
                                            }
                                            //EOC: Block data check and create/update

                                            //BOC: Cluster data check and create/update
                                            $cluster_error_status = 0;
                                            if(isset($oneDisecodeData['clusterCode']) && trim($oneDisecodeData['clusterCode']) != ''){
                                                if(isset($oneDisecodeData['clusterName']) && trim($oneDisecodeData['clusterName']) != ''){
                                                }else{
                                                    $cluster_error_status = 1;
                                                    //$error_warning_success_log_details['warning'][] = "Cluster name is not set";
                                                }
                                            }else{
                                                $cluster_error_status = 1;
                                                //$error_warning_success_log_details['warning'][] = "Cluster code is not set";
                                            }
                                            
                                            if($cluster_error_status == 0){
                                                
                                                $cluster_details['OoscCluster'] = array(
                                                    'oc_cluster_name' => ucwords($oneDisecodeData['clusterName']),
                                                );
                                                
                                                $clusterDataExist = $this->OoscCluster->getCluster($oneDisecodeData['clusterCode']);
                                                if(count($clusterDataExist) > 0 && isset($clusterDataExist['OoscCluster']['oc_id'])) {
                                                    $this->OoscCluster->id = $clusterDataExist['OoscCluster']['oc_id'];
                                                } else {
                                                    $this->OoscCluster->create();
                                                    $cluster_details['OoscCluster']['oc_id'] = $oneDisecodeData['clusterCode'];
                                                    $cluster_details['OoscCluster']['oc_date_added'] = date("Y-m-d H:i:s");
                                                }

                                                if($this->OoscCluster->save($cluster_details)){
                                                    
                                                    $cluster_code_for_school = $oneDisecodeData['clusterCode'];
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscClusterDetail->checkRecordExists($oneDisecodeData['clusterCode'], $lkey);
                                                            $cluster_lang_details = array();
                                                            $cluster_lang_details['OoscClusterDetail'] = array(
                                                                'ocd_cluster_id' => $oneDisecodeData['clusterCode'],
                                                                'ocd_language_id' => $lkey,
                                                                'ocd_cluster_name' => ucwords($oneDisecodeData['clusterName'])
                                                            );
                                                            
                                                            if ($languageDataExist) {
                                                                $this->OoscClusterDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscClusterDetail->create();
                                                            }
                                                            $this->OoscClusterDetail->save($cluster_lang_details);
                                                        }
                                                    }   
                                                }else{
                                                    $cluster_error_status = 1;
                                                    $error_warning_success_log_details['warning'][] = "Cluster Code ".$oneDisecodeData['clusterCode']." not created/updated";
                                                }
                                            }
                                            //EOC: Cluster data check and create/update

                                            //BOC: Panchayat data check and create/update
                                            $panchayat_error_status = 0;
                                            if(isset($oneDisecodeData['intPanchayatCode']) && trim($oneDisecodeData['intPanchayatCode']) != ''){
                                                if(isset($oneDisecodeData['vchPanchayatName']) && trim($oneDisecodeData['vchPanchayatName']) != ''){
                                                }else{
                                                    $panchayat_error_status = 1;
                                                    $error_warning_success_log_details['warning'][] = "Panchayat name is not set";
                                                }
                                            }else{
                                                $panchayat_error_status = 1;
                                                $error_warning_success_log_details['warning'][] = "Panchayat code is not set";
                                            }
                                            
                                            if($panchayat_error_status == 0){

                                                $panchayat_details['OoscPanchayat'] = array(
                                                    'op_panchayat_name' => ucwords($oneDisecodeData['vchPanchayatName']),
                                                );

                                                $panchayatDataExist = $this->OoscPanchayat->getPanchayat($oneDisecodeData['intPanchayatCode']);
                                                if(count($panchayatDataExist) > 0 && isset($panchayatDataExist['OoscPanchayat']['op_id'])) {
                                                    $this->OoscPanchayat->id = $panchayatDataExist['OoscPanchayat']['op_id'];
                                                } else {
                                                    $this->OoscPanchayat->create();
                                                    $panchayat_details['OoscPanchayat']['op_id'] = $oneDisecodeData['intPanchayatCode'];
                                                    $panchayat_details['OoscPanchayat']['op_date_added'] = date("Y-m-d H:i:s");
                                                }

                                                if($this->OoscPanchayat->save($panchayat_details)){
                                                    
                                                    $panchayat_code_for_school = $oneDisecodeData['intPanchayatCode'];
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscPanchayatDetail->checkRecordExists($oneDisecodeData['intPanchayatCode'], $lkey);
                                                            $panchayat_lang_details = array();
                                                            $panchayat_lang_details['OoscPanchayatDetail'] = array(
                                                                'opd_panchayat_id' => $oneDisecodeData['intPanchayatCode'],
                                                                'opd_language_id' => $lkey,
                                                                'opd_panchayat_name' => ucwords($oneDisecodeData['vchPanchayatName'])
                                                            );

                                                            if ($languageDataExist) {
                                                                $this->OoscPanchayatDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscPanchayatDetail->create();
                                                            }
                                                            $this->OoscPanchayatDetail->save($panchayat_lang_details);
                                                        }
                                                    }   
                                                }else{
                                                    $panchayat_error_status = 1;
                                                    $error_warning_success_log_details['warning'][] = "Panchayat Code ".$oneDisecodeData['intPanchayatCode']." not created/updated";
                                                }
                                            }
                                            //EOC: Panchayat data check and create/update
                                            
                                            //BOC: Village data check and create/update
                                            $village_error_status = 0;
                                            if(isset($oneDisecodeData['intVillageCode']) && trim($oneDisecodeData['intVillageCode']) != ''){
                                                if(isset($oneDisecodeData['vchVillageName']) && trim($oneDisecodeData['vchVillageName']) != ''){
                                                }else{
                                                    $village_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "Village name is not set";
                                                }
                                            }else{
                                                $village_error_status = 1;
                                                $error_warning_success_log_details['error'][] = "Village code is not set";
                                            }
                                            
                                            if($village_error_status == 0 && $district_error_status == 0 && $block_error_status == 0){
                                                    
                                                $village_details['OoscVillage'] = array(
                                                    'ov_district_id' => $oneDisecodeData['intDistrictCode'],
                                                    'ov_block_id' => $oneDisecodeData['intBlockCode'],
                                                    'ov_village_name' => ucwords($oneDisecodeData['vchVillageName']),
                                                );
                                                    
                                                $villageDataExist = $this->OoscVillage->getVillage($oneDisecodeData['intVillageCode']);
                                                if(count($villageDataExist) > 0 && isset($villageDataExist['OoscVillage']['ov_id'])) {
                                                    $this->OoscVillage->id = $villageDataExist['OoscVillage']['ov_id'];
                                                } else {
                                                    $this->OoscVillage->create();
                                                    $village_details['OoscVillage']['ov_id'] = $oneDisecodeData['intVillageCode'];
                                                    $village_details['OoscVillage']['ov_date_added'] = date("Y-m-d H:i:s");
                                                }

                                                if($this->OoscVillage->save($oneDisecodeData['intVillageCode'])){
                                                    
                                                    $village_code_for_school = NULL;
                                                    if (isset($language_array)) {
                                                        foreach ($language_array as $lkey => $lcode) {
                                                            $languageDataExist = $this->OoscVillageDetail->checkRecordExists($oneDisecodeData['intVillageCode'], $lkey);
                                                            $village_lang_details = array();
                                                            $village_lang_details['OoscVillageDetail'] = array(
                                                                'ovd_village_id' => $oneDisecodeData['intVillageCode'],
                                                                'ovd_language_id' => $lkey,
                                                                'ovd_village_name' => ucwords($oneDisecodeData['vchVillageName'])
                                                            );
                                                            
                                                            if ($languageDataExist) {
                                                                $this->OoscVillageDetail->id = (int) $languageDataExist;
                                                            } else {
                                                                $this->OoscVillageDetail->create();
                                                            }
                                                            $this->OoscVillageDetail->save($village_lang_details);
                                                        }
                                                    }   
                                                }else{
                                                    $village_error_status = 1;
                                                    $error_warning_success_log_details['error'][] = "Village Code ".$oneDisecodeData['intVillageCode']." not created/updated";
                                                }
                                            }
                                            //EOC: Village data check and create/update
                                            
                                        }else{
                                            $error_warning_success_log_details['error'][] = "Invalid School name"; 
                                        }
                                        //EOC: Masters create and update
                                        
                                        //BOC: Create/update the UDise Code
                                        if(empty($error_warning_success_log_details['error'])){
                                            
                                            //Code to save the Udise Code
                                            $disecode_details = array();
                                            $disecode_details['OoscDiseCode'] = array(
                                                'odc_dise_code' => $oneDisecodeData['vchUdiseCode'],
                                                'odc_school_name' => ucwords($oneDisecodeData['school_name']),
                                                'odc_district_id' => $district_code_for_school,
                                                'odc_assembly_id' => $assembly_code_for_school,
                                                'odc_block_id' => $block_code_for_school,
                                                'odc_cluster_id' => $cluster_code_for_school,
                                                'odc_panchayat_id' => $panchayat_code_for_school,
                                                'odc_village_id' => $village_code_for_school,
                                                'odc_rural_urban_status' => '1',
                                                'odc_school_special_training_center' => '241'
                                            );
                                            
                                            $diseCodeDataExist = $this->OoscDiseCode->getSchoolDetailsByDiseCode($oneDisecodeData['vchUdiseCode']);
                                            if(count($diseCodeDataExist) > 0 && isset($diseCodeDataExist[0]['OoscDiseCode']['odc_id'])) {
                                                $this->OoscDiseCode->id = $diseCodeDataExist[0]['OoscDiseCode']['odc_id'];
                                            } else {
                                                $this->OoscDiseCode->create();
                                                $disecode_details['OoscDiseCode']['odc_date_added'] = date("Y-m-d H:i:s");
                                            }
                                            
                                            if ($this->OoscDiseCode->save($disecode_details)) {
                                                $dice_code_id = $this->OoscDiseCode->id;
                                                
                                                //First deleting the entry of dise code in the table and then making entry for all selected village.
                                                $this->OoscDiseCodeToVillage->deleteAll(array('OoscDiseCodeToVillage.odctv_dise_code_id' => $dice_code_id));
                                                
                                                //To make entry in the oosc_dise_code_to_villages table.
                                                if(isset($village_code_for_school) && !empty($village_code_for_school) && $village_code_for_school != NULL){
                                                    $diseCodeToVillageDetails = array();
                                                    $diseCodeToVillageDetails['OoscDiseCodeToVillage'] = array(
                                                        'odctv_dise_code_id' => $dice_code_id,
                                                        'odctv_village_id' => $village_code_for_school,
                                                        'odctv_date_added' => date("Y-m-d H:i:s")
                                                    );
                                                    $this->OoscDiseCodeToVillage->create();
                                                    $this->OoscDiseCodeToVillage->save($diseCodeToVillageDetails);
                                                }
                                                
                                                if($createUpdate != 'create'){
                                                    $lastDiseCodeUpdateTime = $oneDisecodeData['updated_on'];
                                                }
                                                
                                                $error_warning_success_log_details['success'][] = "UDise Code ".$oneDisecodeData['vchUdiseCode']." created/updated successfully.";
                                                
                                            }else{
                                                $error_warning_success_log_details['error'][] = "UDise Code ".$oneDisecodeData['vchUdiseCode']." not created/updated due to some problem";
                                            }
                                        }
                                    }else{
                                        $error_warning_success_log_details['error'][] = "Invalid UDise Code ".$oneDisecodeData['vchUdiseCode'];
                                    }
                                    
                                    //Need to log here.....
                                    //disecode
                                    //datetime 
                                    //data for udise in json
                                    //error status of disecode
                                    //error_warning_success_log in json
                                    
                                    unset($error_warning_success_log_details);
                                }
                                
                                //To update the page number and timestamp in the files
                                if($createUpdate == 'create'){
                                    $createDataFilePath = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_masters_create_request.txt";
                                    $createDataFile = fopen($createDataFilePath, 'w+');
                                    $createDataToSave['total_records'] = $disecodesResponseData['total_udisecode'];
                                    $createDataToSave['last_requested_page_number'] = $requestPageNumber;
                                    fwrite($createDataFile, json_encode($createDataToSave));
                                    fclose($createDataFile);
                                }else{
                                    $updateDataFilePath = Configure::read('EVIDYA_API_FILES_PATH') . "details_for_masters_update_request.txt";
                                    $updateDataFile = fopen($updateDataFilePath, 'w+');
                                    $updateDataToSave['total_records'] = $disecodesResponseData['total_udisecode'];
                                    $updateDataToSave['last_requested_page_number'] = 0;
                                    $updateDataToSave['last_fetch_timestamp'] = $lastDiseCodeUpdateTime;
                                    fwrite($updateDataFile, json_encode($updateDataToSave));
                                    fclose($updateDataFile);
                                }
                            }else{
                                echo "no disecode to create/update";die;
                            }
                        }else{
                            echo "some server error occured in getting disecodes details";die;
                        }
                    }else{
                        echo "some error occured in getting disecode details";die;
                    }
                }else{
                    echo "Auth Token not found in the response";die;
                }
            }else{
                if(isset($authTokenResponse['error_message']) && $authTokenResponse['error_message'] != ''){
                    echo $authTokenResponse['error_message'];die;
                }else{
                    echo "some server error occured in getting token";die;
                }
            }
        }else{
            echo "some error occured in getting token";die;
        }
        echo "success";die;
    }
    /* End:
     * Function Name: getEvidhyaDisecodes
     */    
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: deleteOldLogs
     * Author: Arihant Jain
     * Added Date: 20-August-2021
     * PM ID: 
     * Purpose: This function is remove the old log files from the server
     * Description:
        This function will be run through cron and will delete all logs created/modified before the passed parameter days 
     * PARAMETER:
     * $days - number of days before which log files need to be removed (by default 30)
     * RETURN VALUES:
     *   N/A
      ///////////////////////////////////////////////////////////////////////////
     */
    public function deleteOldLogs($days = 30) {
        
        $days_in_sec = $days*24*60*60;
        $log_file_directory = Configure::read('LOG_FILE_PATH');
        $all_log_files = glob($log_file_directory . '*.log');
        foreach($all_log_files as $log_file){
            if(filemtime($log_file) < (time() - $days_in_sec) ){
                unlink($log_file);
            }
        }
        echo "success";die;
    }
    /* End:
    * Function Name: deleteOldLogs
    */
    
    /**
     * Funtion to create zip and remove the original file
     * Arihant Jain on 29-Sep-2021
     * PM ID: http://pm.veldev.com/issues/124406
     */
    public function createZipOfApiLogAndRemoveOriginal() {
        $fileName = date("Y-m-d")."_oosc_App.log";
        $filePath = WWW_ROOT . "files/api_logs/";
        $zipFileName = date("Y-m-d h:i:s")."_oosc_App.zip";
        $zipFilePath = WWW_ROOT . "files/api_logs/";
        
        parent::createZipRemoveOriginalOnStatus($fileName, $filePath, $zipFileName, $zipFilePath, 1);
        echo "success";die;
    }
    
    /**
     * Funtion to reset the Device Id in Users table on basis of User Name or User Id
     * Arihant Jain on 10-Jan-2022
     */
    public function userDeviceIdReset($username = '')
    {
	if(isset($username) && $username != ''){
		$userDetails = $this->OoscUser->find('first', array('conditions' => array('OR' => array(array('ou_id' => $username), array('ou_user_name' => $username)))));
		if(isset($userDetails['OoscUser']['ou_id']) && $userDetails['OoscUser']['ou_id'] != ''){
                        if($this->OoscUser->updateAll(
                            array('ou_login_device_id' => NULL), array('ou_id' => $userDetails['OoscUser']['ou_id'])
                        )){
                            echo "device id has been reset successfully";
			}else{
                            echo "There is some error in set the device id null";
			}
                }else{
                    echo "User could not found";
		}
	}else{
            echo "expecting one parameter (user name or user id)";
	}
	die;
    }
}
