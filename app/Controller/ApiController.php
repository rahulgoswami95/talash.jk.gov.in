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
    public $uses = array('OoscUser', 'OoscHouseholdTempDetail', 'OoscChildrenTempDetail', 'OoscChildrenMonitoringTempDetail', 'OoscBlock', 'OoscDistrict', 'OoscCluster', 'OoscVillage', 'OoscHabitation', 'OoscUserType', 'OoscUserArea', 'OoscLanguage', 'OoscLanguageContent', 'OoscDropdownValue', 'OoscMessage', 'OoscDropdownContent', 'OoscDiseCode', 'OoscPanchayat', 'OoscPanchayatDetail', 'OoscNotificationAlert', 'OoscTrainingCenterMonitoringDetail', 'OoscConfigureData');

    /**
     * Function to work just after controller calls
     */
    public function beforeFilter() {
        parent::beforeFilter();
        //Made changes to change the API name from checkAPIVersion to appCheckVersion. As it is updated in the API document. By Akash Roshan On 30-Oct-2020  PM ID: 119818
        $this->Auth->allow('appCheckVersion', 'userAuthentication', 'getConfiguration', 'getLanguages', 'getTranslations', 'getDropdownContent', 'getUserAreas', 'getSurveyDetails', 'postSurveyDetails', 'getChildrenMonitoringDetails', 'postChildrenMonitoring', 'appReportError', 'getNotifications', 'markReadNotifications', 'getSchoolDetails', 'getMonitoringDetails', 'postMonitoringDetails');
    }
    
    /**
     * Function to verify API version for each request
     * @param version String
     */
    public function verifyAPI($version) {
        if (isset($version) && !empty($version)) {
            $defined_versions = Configure::read('MOBILE_API_VERSION');
            //Made changes to check the version of API version. By Akash Roshan On 30-Oct-2020  PM ID: 119818
            if ($version == $defined_versions) {
                return true;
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
            $secretKey = Configure::read('APP_SECRET_KEY');

            $decryptedString = json_decode($this->decrypt($token, $secretKey), true);

            if (is_array($decryptedString) && !empty($decryptedString)) {
                $requestArray = array(
                    'device_id' => (!empty($requestHeaders['device_id'])) ? $requestHeaders['device_id'] : '',
                    'correlation_id' => (!empty($requestHeaders['correlation_id'])) ? $requestHeaders['correlation_id'] : '',
                    'app_version' => (!empty($requestHeaders['app_version'])) ? $requestHeaders['app_version'] : '',
                );

                //Merge post requests with Headers Array
                if (!empty($postParams)) {
                    $requestArray = array_merge($requestArray, $postParams);
                }

                $matchingResult = array_diff($requestArray, $decryptedString);

                if (empty($matchingResult)) {
                    return true;
                }
            }
        }
//        return false;
        return true;//bypass scenario
    }

    /**
     * AES/CBC/PKCS5Padding Decrypter
     *
     * @param $encryptedStr
     * @param $key
     * @return string
     */
    private function encrypt($data, $key, $method = 'AES-256-CBC')
    {
            $ivSize = openssl_cipher_iv_length($method);
            $iv = openssl_random_pseudo_bytes($ivSize);

            $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);

            // For storage/transmission, we simply concatenate the IV and cipher text
            $encrypted = base64_encode($iv . $encrypted);

            return $encrypted;
    }

    private function decrypt($data, $key, $method = 'AES-256-CBC')
    {
            $data = base64_decode($data);
            $ivSize = openssl_cipher_iv_length($method);
            $iv = substr($data, 0, $ivSize);
            $data = openssl_decrypt(substr($data, $ivSize), $method, $key, OPENSSL_RAW_DATA, $iv);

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
                                        'latest_version' => Configure::read('MOBILE_API_VERSION')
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
                                        'latest_version' => Configure::read('MOBILE_API_VERSION')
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
                        $password = base64_decode($params['password']);

                        if (!empty($username) && !empty($password)) {
                            //Get Hashed Password for username
                            $userDetails = $this->OoscUser->find('first', array('conditions' => array('ou_user_name' => $username)));
                            if (isset($userDetails['OoscUser']['ou_password']) && !empty($userDetails['OoscUser']['ou_password'])) {
                                //Security hashing to verify blowfish encrypted password
                                $password = Security::hash($password, 'blowfish', $userDetails['OoscUser']['ou_password']);
                                $validateLogin = $this->OoscUser->validateLogin($username, $password);
                                if ($validateLogin) {
                                    $output['response'] = array(
                                        'status' => 'success',
                                        'user_id' => (int) $userDetails['OoscUser']['ou_id'],
                                        'user_type_id' => (int) $userDetails['OoscUser']['ou_user_type_id'],
                                        'first_name' => isset($userDetails['OoscUser']['ou_user_first_name']) && $userDetails['OoscUser']['ou_user_first_name'] != NULL ? $userDetails['OoscUser']['ou_user_first_name'] : '',
                                        'last_name' => isset($userDetails['OoscUser']['ou_user_last_name']) && $userDetails['OoscUser']['ou_user_last_name'] != NULL ? $userDetails['OoscUser']['ou_user_last_name'] : '',
                                        'username' => isset($userDetails['OoscUser']['ou_user_name']) && $userDetails['OoscUser']['ou_user_name'] != NULL ? $userDetails['OoscUser']['ou_user_name'] : '',
                                        //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                        'message' => $this->OoscMessage->getMessageByLanguageCode('1108', isset($params['language_code']) ? $params['language_code'] : ''),
                                        'message_code' => '1108',
                                        //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    );
                                } else {
                                    //Invalid username or password - Throw Error
                                    $error = true;
                                    //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                    $error_code = 1111;
                                    $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                    //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                }
                            } else {
                                //User does not exist - Throw Error
                                $error = true;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode('1003', $params['language_code']);
                                //BOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                                $error_code = 1110;
                                $error_msg = $this->OoscMessage->getMessageByLanguageCode($error_code, isset($params['language_code']) ? $params['language_code'] : '');
                                //EOC: Made changes to change the message_code and read the message from the database. By Akash Roshan On 30-Oct-2020  PM ID: 119818
                            }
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
                                
                                //Get All User's Blocks by District
                                $userBlocks = $this->OoscUserArea->getBlocksByDistrict($user_id, $userDistrict['oosc_districts']['od_id']);
                                if (!empty($userBlocks)) {
                                    foreach ($userBlocks as $userBlock) {
                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['id'] = $userBlock['oosc_blocks']['ob_id'];
                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['name'][$userBlock['oosc_block_details']['language_id']] = array(
                                            'language_code' => $listLanguage[$userBlock['oosc_block_details']['language_id']],
                                            'value' => $userBlock['oosc_block_details']['block_name']
                                        );

                                        //Added the dynamic cluster data
                                        $userClusters = $this->OoscUserArea->getClustersByBlock($user_id, $userBlock['oosc_blocks']['ob_id']);
                                        if (!empty($userClusters)) {
                                            foreach ($userClusters as $userCluster) {
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['id'] = $userCluster['oosc_clusters']['oc_id'];
                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['name'][$userCluster['oosc_cluster_details']['language_id']] = array(
                                                    'language_code' => $listLanguage[$userCluster['oosc_cluster_details']['language_id']],
                                                    'value' => $userCluster['oosc_cluster_details']['cluster_name']
                                                );
                                                
                                                //6 for Monitoring Officer, they will be mapped to cluster level only, so fetching all the Panchayat, Village and Habitation.
                                                if (isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                                    $userPanchayats = $this->OoscPanchayat->getPanchayatsByCluster($userCluster['oosc_clusters']['oc_id']);
                                                    if (!empty($userPanchayats)) {
                                                        foreach ($userPanchayats as $userPanchayat) {
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['id'] = $userPanchayat['OoscPanchayat']['op_id'];
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['name'][$userPanchayat['oosc_panchayat_details']['language_id']] = array(
                                                                'language_code' => $listLanguage[$userPanchayat['oosc_panchayat_details']['language_id']],
                                                                'value' => $userPanchayat['oosc_panchayat_details']['panchayat_name']
                                                            );
                                                            
                                                            $userVillages = $this->OoscVillage->getVillageByPanchayat($userPanchayat['OoscPanchayat']['op_id']);
                                                            if (!empty($userVillages)) {
                                                                foreach ($userVillages as $userVillage) {
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['id'] = $userVillage['OoscVillage']['ov_id'];
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['name'][$userVillage['oosc_village_details']['language_id']] = array(
                                                                        'language_code' => $listLanguage[$userVillage['oosc_village_details']['language_id']],
                                                                        'value' => $userVillage['oosc_village_details']['village_name']
                                                                    );
                                                                    //Get All User's Habitations
                                                                    $userHabitations = $this->OoscHabitation->getHabitationByVillage($userVillage['OoscVillage']['ov_id']);
                                                                    if (!empty($userHabitations)) {
                                                                        foreach ($userHabitations as $userHabitation) {
                                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['id'] = $userHabitation['OoscHabitation']['oh_id'];
                                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['name'][$userHabitation['oosc_habitation_details']['language_id']] = array(
                                                                                'language_code' => $listLanguage[$userHabitation['oosc_habitation_details']['language_id']],
                                                                                'value' => $userHabitation['oosc_habitation_details']['habitation_name']
                                                                            );
                                                                        }
                                                                    } else {
                                                                        //Empty Indexes of Villages and Habitations
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['id'] = '1';
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['OoscPanchayat']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['name'] = (object) array();
                                                                    }
                                                                }
                                                            } else {
                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['id'] = '1';
                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['name'] = (object) array();
                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['id'] = '1';
                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['name'] = (object) array();
                                                            }
                                                        }
                                                    } else {
                                                        //Empty Indexes of Villages and Habitations
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['name'] = (object) array();
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['name'] = (object) array();
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['name'] = (object) array();
                                                    }
                                                } else {
                                                    
                                                    //Get Panchayat, Villages and Habitation for Planning Officer and Surveyor.
                                                    $userPanchayats = $this->OoscUserArea->getPanchayatsByCluster($user_id, $userCluster['oosc_clusters']['oc_id']);
                                                    if(!empty($userPanchayats)) {
                                                        foreach($userPanchayats as $userPanchayat) {
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['id'] = $userPanchayat['oosc_panchayats']['op_id'];
                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['name'][$userPanchayat['oosc_panchayat_details']['language_id']] = array(
                                                                'language_code' => $listLanguage[$userPanchayat['oosc_panchayat_details']['language_id']],
                                                                'value' => $userPanchayat['oosc_panchayat_details']['panchayat_name']
                                                            );
                                                            //BOC: 7,8 for Planning and  surveyor Officer. they will be mapped to school, so fetching all the village mapped to the school.
                                                            if (isset($userDetails['OoscUser']['ou_user_type_id']) && in_array($userDetails['OoscUser']['ou_user_type_id'], array('7', '8'))) {
                                                                //Fetching all mapped villages to the school of planner and surveyor.
                                                                $all_school_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                                                $all_school_mapped_villages_array = array();
                                                                foreach($all_school_mapped_villages as $all_school_mapped_village) {
                                                                    $all_school_mapped_villages_array[] = $all_school_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                                                }

                                                                //Now fetching the details of village in all language
                                                                $userVillages = $this->OoscVillage->getVillageDetails($all_school_mapped_villages_array);
                                                                if (!empty($userVillages)) {
                                                                    foreach ($userVillages as $userVillage) {                                         
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['id'] = $userVillage['OoscVillage']['ov_id'];
                                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['name'][$userVillage['oosc_village_details']['language_id']] = array(
                                                                            'language_code' => $listLanguage[$userVillage['oosc_village_details']['language_id']],
                                                                            'value' => $userVillage['oosc_village_details']['village_name']
                                                                        );

                                                                        //Get the User's Habitations for the Surveyor and Planning Officer oon the basis of fetched village id.
                                                                        $userHabitations = $this->OoscHabitation->getHabitationByVillage($userVillage['OoscVillage']['ov_id']);
                                                                        if (!empty($userHabitations)) {
                                                                            foreach ($userHabitations as $userHabitation) {
                                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['id'] = $userHabitation['OoscHabitation']['oh_id'];
                                                                                $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations'][$userHabitation['OoscHabitation']['oh_id']]['name'][$userHabitation['oosc_habitation_details']['language_id']] = array(
                                                                                    'language_code' => $listLanguage[$userHabitation['oosc_habitation_details']['language_id']],
                                                                                    'value' => $userHabitation['oosc_habitation_details']['habitation_name']
                                                                                );
                                                                            }
                                                                        } else {
                                                                            //Empty Indexes of Villages and Habitations
                                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['id'] = '1';
                                                                            $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages'][$userVillage['OoscVillage']['ov_id']]['habitations']['1']['name'] = (object) array();
                                                                        }
                                                                    }
                                                                } else {
                                                                    //Empty Indexes of Villages and Habitations
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages']['1']['id'] = '1';
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages']['1']['name'] = (object) array();
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages']['1']['habitations']['1']['id'] = '1';
                                                                    $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats'][$userPanchayat['oosc_panchayats']['op_id']]['villages']['1']['habitations']['1']['name'] = (object) array();
                                                                }
                                                            }
                                                            //EOC: 7,8 for Planning and  surveyor Officer. they will be mapped to school, so fetching all the village mapped to the school.
                                                        }
                                                    } else {
                                                        //To add the empty index of the panchayat, village and habitation.
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['name'] = (object) array();
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['name'] = (object) array();
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['id'] = '1';
                                                        $listUserArea['district'][$userDistrict['oosc_districts']['od_id']]['blocks'][$userBlock['oosc_blocks']['ob_id']]['clusters'][$userCluster['oosc_clusters']['oc_id']]['panchayats']['1']['villages']['1']['habitations']['1']['name'] = (object) array();
                                                    }
                                                    
                                                    //BOC: Added by Arihant Jain on 18-Dec-2020 to get and add the assembly data in the $listUserArea array to send on app
                                                    $userAssemblies = $this->OoscUserArea->getAssembliesByDistrict($user_id, $userDistrict['oosc_districts']['od_id']);
                                                    if (!empty($userAssemblies)) {
                                                        foreach ($userAssemblies as $userAssembly) {
                                                            $listUserArea['assemblies'][$userAssembly['oosc_assemblies']['oa_id']]['id'] = $userAssembly['oosc_assemblies']['oa_id'];
                                                            $listUserArea['assemblies'][$userAssembly['oosc_assemblies']['oa_id']]['name'][$userAssembly['oosc_assembly_details']['language_id']] = array(
                                                                'language_code' => $listLanguage[$userAssembly['oosc_assembly_details']['language_id']],
                                                                'value' => $userAssembly['oosc_assembly_details']['assembly_name']
                                                            );
                                                        }
                                                    }else{
                                                        $listUserArea['assemblies'] = (object) array();
                                                    }
                                                    //EOC: Added by Arihant Jain on 18-Dec-2020 to get and add the assembly data in the $listUserArea array to send on app
                                                    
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

                    $getUserDetails = $this->OoscUser->getUser($user_id);
                    //Made changes to fetch the survey details for the specific region for the (7) 'Planning Officer' (Village) and (6) 'Monitoring Officer' (Cluster).
                    //BOC: Made changes to send all the data in the string type as in the mobile it is handled as sting. By Akash Roshan On 08-November-2020 PM ID: 119819
                    if (isset($getUserDetails['OoscUser']['ou_user_type_id']) && in_array($getUserDetails['OoscUser']['ou_user_type_id'] , array('6', '7'))) {
                        //(6) 'Monitoring Officer' (Cluster)
                        if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {
                            $regionalDetails = $this->OoscUserArea->getUserAreas($user_id, 3);//3 for cluster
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
                                
                                //(6) 'Monitoring Officer' (Cluster)
                                if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {
                                    $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetailsByCluster($regionalDetails[0]['oosc_clusters']['oc_id'], $survey_id);
                                }
                                //(7) 'Planning Officer' (Village)
                                else if($getUserDetails['OoscUser']['ou_user_type_id'] == '7') {
                                    
                                    $user_mapped_village_array = array();
                                    $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                    if(count($all_mapped_villages) > 0) {
                                        foreach ($all_mapped_villages as $all_mapped_village) {
                                            $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                        }
                                    }
                                    $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetailsByVillage($user_mapped_village_array, $survey_id);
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
                                                'covid_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_reason'] : "",
                                                'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['ocd_enrol_plan']['ocd_covid_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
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
                                                    'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                ),
                                                'enrolment_details' => array(
                                                    'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                    'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                    'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                    'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                    'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                    'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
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
                                        'surveyor_name' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                        'surveyor_designation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                        'surveyor_mobile' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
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
                                        '0_2_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] : "",
                                        '3_5_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                        '6_13_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] : "",
                                        '14_18_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'] : "",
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
                                //(6) 'Monitoring Officer' (Cluster)
                                if($getUserDetails['OoscUser']['ou_user_type_id'] == '6') {   
                                    $survey_details_direct = $this->OoscHouseholdTempDetail->getAllSurveyDetailsByCluster($regionalDetails[0]['oosc_clusters']['oc_id'], $params['fetch_type'], $params['last_fetch_time']);
                                    
                                    //To get all dise code for this user
                                    $allDiseCodes = $this->OoscDiseCode->getDiseCodeByCluster($regionalDetails[0]['oosc_clusters']['oc_id']);
                                    if(!empty($allDiseCodes)){
                                        foreach($allDiseCodes as $diseCodes){
                                            $userAccessDiseCodes[] = $diseCodes['OoscDiseCode']['odc_dise_code'];
                                        }
                                    }
                                }
                                //(7) 'Planning Officer' (Village)
                                else if($getUserDetails['OoscUser']['ou_user_type_id'] == '7') {
                                    
                                    $user_mapped_village_array = array();
                                    $all_mapped_villages = $this->OoscUserArea->getMappedVillagesByUserId($user_id);
                                    if(count($all_mapped_villages) > 0) {
                                        foreach ($all_mapped_villages as $all_mapped_village) {
                                            $user_mapped_village_array[] = $all_mapped_village['OoscDiseCodeToVillage']['odctv_village_id'];
                                        }
                                    }
                                    
                                    $survey_details_direct = $this->OoscHouseholdTempDetail->getAllSurveyDetailsByVillage($user_mapped_village_array, $params['fetch_type'], $params['last_fetch_time']);
                                    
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
                                $survey_details_by_udise = $this->OoscHouseholdTempDetail->getHouseholdsByIdsForSurvey($householdIds, $params['fetch_type'], $params['last_fetch_time']);

                                $survey_details = array_merge($survey_details_direct, $survey_details_by_udise);
                                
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
                                                    'covid_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_reason'] : "",
                                                    'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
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
                                                        'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                    ),
                                                    'enrolment_details' => array(
                                                        'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                        'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                        'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                        'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                        'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                        'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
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
                                            'surveyor_name' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                            'surveyor_designation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                            'surveyor_mobile' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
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
                                            '0_2_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] : "",
                                            '3_5_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                            '6_13_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] : "",
                                            '14_18_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members'] : "",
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
                            $survey_details = $this->OoscHouseholdTempDetail->getSurveyDetails($user_id, $habitation_id, $survey_id);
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
                                            'covid_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_reason'] : "",
                                            'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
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
                                                'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                            ),
                                            'enrolment_details' => array(
                                                'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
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
                                    'surveyor_name' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                    'surveyor_designation' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                    'surveyor_mobile' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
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
                                    '0_2_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] : "",
                                    '3_5_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                    '6_13_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] : "",
                                    '14_18_years' => !empty($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) && !is_null($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) ? $survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'] : "",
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
                            $survey_details = $this->OoscHouseholdTempDetail->getAllSurveyDetails($user_id, $habitation_id, $params['fetch_type'], $params['last_fetch_time']);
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
                                                'covid_reason' => !empty($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_covid_reason']) ? $children_detail['OoscChildrenTempDetail']['ocd_covid_reason'] : "",
                                                'enroll_plan' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] : "",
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
                                                    'planning_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_planning_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_planning_status'] : "",
                                                ),
                                                'enrolment_details' => array(
                                                    'where_enrol' => !empty($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_where_enrol']) ? $children_detail['OoscChildrenTempDetail']['ocd_where_enrol'] : "",
                                                    'admission_status' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolment_status']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolment_status'] : "",
                                                    'school_code' => !empty($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_dise_code']) ? $children_detail['OoscChildrenTempDetail']['ocd_dise_code'] : "",
                                                    'name_of_institute' => !empty($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_name_of_institute']) ? $children_detail['OoscChildrenTempDetail']['ocd_name_of_institute'] : "",
                                                    'enrolling_class' => !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_enrolling_class']) ? $children_detail['OoscChildrenTempDetail']['ocd_enrolling_class'] : "",
                                                    'admission_date' => !empty($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) && !is_null($children_detail['OoscChildrenTempDetail']['ocd_admission_date']) ? $children_detail['OoscChildrenTempDetail']['ocd_admission_date'] : "",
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
                                        'surveyor_name' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_name'] : "",
                                        'surveyor_designation' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_designation'] : "",
                                        'surveyor_mobile' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : "",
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
                                        '0_2_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] : "",
                                        '3_5_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] : "",
                                        '6_13_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] : "",
                                        '14_18_years' => !empty($survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) && !is_null($survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) ? $survey_detail['OoscHouseholdTempDetail']['ohd_14_18_yr_members'] : "",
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
            
            //Added the type parameter in the API. It can have value - 1/2/3 (1 - Survey, 2 - Planning, 3 - Monitoring)
            if (isset($params['user_id']) && isset($params['habitation_id']) && isset($params['survey']) && isset($params['year']) && isset($params['language_code']) && isset($apiVersion) && isset($params['type'])) {
                //Input Params validated successfully
                //Validate API Version
                $verify_version = $this->verifyAPI($apiVersion);
                //if ($apiVersion == Configure::read('MOBILE_API_VERSION')) {
                if ($verify_version) {
                    //API version validated successfully
                    $user_id = $params['user_id'];
                    $habitation_id = $params['habitation_id'];
                    $data = json_decode($params['survey'], true);
                    $survey_year = $params['year'];
                    //Added the type parameter in the API. It can have value - 1/2/3 (1 - Survey, 2 - Planning, 3 - Monitoring)
                    $type = $params['type'];
                    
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
                                        'enrolment_school_code' => isset($data['enrolment_school_code']) && !empty($data['enrolment_school_code']) ? (string)$data['enrolment_school_code'] : "",
                                        'enrolment_school_name' => isset($data['enrolment_school_name']) && !empty($data['enrolment_school_name']) ? (string)$data['enrolment_school_name'] : "",
                                        'enrolment_class' => isset($data['enrolment_class']) && !empty($data['enrolment_class']) ? (int)$data['enrolment_class'] : "",
                                        'admission_date' => isset($data['admission_date']) && !empty($data['admission_date']) ? (string)$data['admission_date'] : "",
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
                        //Validate Habitation and Household Code for its uniqueness - There must be only 1 combination of Habitation ID and Household Code exists into the DB table - added by Harsh on 31-Jan-2019
                        $householdExist = false;
                        if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                            //Check in case of update
                            $householdExist = $this->OoscHouseholdTempDetail->checkHouseholdExistByHabitation($habitation_id, $data['household_code'], $params['survey_id']);
                        } else {
                            //Check in case of new entry
                            $householdExist = $this->OoscHouseholdTempDetail->checkHouseholdExistByHabitation($habitation_id, $data['household_code']);
                        }
                        //Ends
                        if (!$householdExist) {
                            $child_sno = array();
                            //Child S.No. Validation
                            if (isset($data['children']) && !empty($data['children'])) {
                                foreach ($data['children'] as $child) {
                                    if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                        if ($this->OoscChildrenTempDetail->isChildSnoExist($params['survey_id'], $child)) {
                                            $validated = false;
                                            $validation_message = $this->OoscMessage->getMessageByLanguageCode('1014', $params['language_code']);
                                            $validation_error_code = 1014;
                                        }
                                        $child_sno[] = $child['s_no'];
                                    } else {
                                        $child_sno[] = $child['s_no'];
                                    }

                                    //Check Age and DOB
                                    $dob = date("Y", strtotime($child['dob']));
                                    $age = $child['age'];
                                    //BOC neeraj.kumar 19-Dec-2019 Survey year hardcoded changed to get survey year from Core file
    //                                $SURVEY_YEAR = Configure::read('SURVEY_YEAR');
    //                                if(isset($SURVEY_YEAR) && !empty($SURVEY_YEAR)){
    //                                    $calculate_age = $SURVEY_YEAR - $dob;
    //                                }else{
    //                                    $calculate_age = 2018 - $dob;
    //                                }
                                    //Made changes to calculate the DOB till 31-March-2021.
                                    $calculate_age = date_diff(date_create('2021-03-31'), date_create($child['dob']))->y;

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

                            //Total Member Validation with Male/Female Members count
                            if (isset($data['total_members']) && isset($data['total_male']) && isset($data['total_female'])) {
                                $male_female = $data['total_male'] + $data['total_female'];
                                if ($data['total_members'] != $male_female) {
                                    $validated = false;
                                    $validation_message = $this->OoscMessage->getMessageByLanguageCode('1016', $params['language_code']);
                                    $validation_error_code = 1016;
                                }
                            }
                            //Ends Validation

                            //Total Children validation as number of children cannot be decreased during edit
                            if (isset($params['survey_id']) && !empty($params['survey_id'])) {
                                //BOC: Updated code by Akash as fields were updated in the OOSC JH - 25-Nov-2020
                                //$total_children = $data['0_2_years'] + $data['3_5_years'] + $data['6_13_years'] + $data['14_18_years'];
                                $total_children = $data['population_boys_35'] 
                                                    + $data['population_girls_35'] 
                                                    + $data['population_boys_610'] 
                                                    + $data['population_girls_610']
                                                    + $data['population_boys_1113']
                                                    + $data['population_girls_1113']
                                                    + $data['population_boys_1415']
                                                    + $data['population_girls_1415']
                                                    + $data['population_boys_1617']
                                                    + $data['population_girls_1617'];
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
                                    if ($this->OoscHouseholdTempDetail->updateDetails($survey_id, $user_id, $habitation_id, $data)) {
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
                                    $survey_id = $this->OoscHouseholdTempDetail->insertDetails($user_id, $habitation_id, $data, $survey_year);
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
                            //Made changes to fetch the school details for the specific region for the (7) 'Planning Officer' (School), (6) 'Monitoring Officer' (Cluster) and (8) 'Surveyor User (school)'.
                            $extra_condition = array();
                            
                            //(6) 'Monitoring Officer' (Cluster)
                            if($userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                $extra_condition = array('OoscDiseCode.odc_cluster_id' => $userDetails['OoscUserArea']['oua_cluster_id']);
                            }
                            //(7) 'Planning Officer' (School User) 
                            elseif($userDetails['OoscUser']['ou_user_type_id'] == '7'){
                                $extra_condition = array('OoscDiseCodeToVillage.odctv_village_id' => $userDetails['OoscUserArea']['oua_village_id']);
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
                                
                                //Assembly
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['id'] = $school_detail['OoscAssembly']['oa_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['name'][$school_detail['OoscAssemblyDetail']['oad_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscAssemblyDetail']['oad_language_id']],
                                    'value' => $school_detail['OoscAssemblyDetail']['oad_assembly_name'],
                                    'status' => (string)$school_detail['OoscAssembly']['oa_status'],
                                );
                                
                                //Block
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['id'] = $school_detail['OoscBlock']['ob_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['name'][$school_detail['OoscBlockDetail']['obd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscBlockDetail']['obd_language_id']],
                                    'value' => $school_detail['OoscBlockDetail']['obd_block_name'],
                                    'status' => (string)$school_detail['OoscBlock']['ob_status'],
                                );
                                
                                //Cluster
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['id'] = $school_detail['OoscCluster']['oc_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['name'][$school_detail['OoscClusterDetail']['ocd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscClusterDetail']['ocd_language_id']],
                                    'value' => $school_detail['OoscClusterDetail']['ocd_cluster_name'],
                                    'status' => (string)$school_detail['OoscCluster']['oc_status'],
                                );
                                
                                //Panchayat
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['id'] = $school_detail['OoscPanchayat']['op_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['name'][$school_detail['OoscPanchayatDetail']['opd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscPanchayatDetail']['opd_language_id']],
                                    'value' => $school_detail['OoscPanchayatDetail']['opd_panchayat_name'],
                                    'status' => (string)$school_detail['OoscPanchayat']['op_status'],
                                );

                                //Village
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['village'][$school_detail['OoscVillage']['ov_id']]['id'] = $school_detail['OoscVillage']['ov_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['village'][$school_detail['OoscVillage']['ov_id']]['name'][$school_detail['OoscVillageDetail']['ovd_language_id']] = array(
                                    'language_code' => $listLanguage[$school_detail['OoscVillageDetail']['ovd_language_id']],
                                    'value' => $school_detail['OoscVillageDetail']['ovd_village_name'],
                                    'status' => (string)$school_detail['OoscVillage']['ov_status'],
                                );
                                
                                //DiseCode means school
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['village'][$school_detail['OoscVillage']['ov_id']]['school'][$school_detail['OoscDiseCode']['odc_id']]['id'] = $school_detail['OoscDiseCode']['odc_id'];
                                $final_school_detail_array['district'][$school_detail['OoscDistrict']['od_id']]['assembly'][$school_detail['OoscAssembly']['oa_id']]['block'][$school_detail['OoscBlock']['ob_id']]['cluster'][$school_detail['OoscCluster']['oc_id']]['panchayat'][$school_detail['OoscPanchayat']['op_id']]['village'][$school_detail['OoscVillage']['ov_id']]['school'][$school_detail['OoscDiseCode']['odc_id']]['name'] = array(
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
                                //for monitoring officer (cluster level user)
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
                                //For the Monitoring Officer. Fetching all the school code under the cluster of monitor officer.
                                else if($userDetails['OoscUser']['ou_user_type_id'] == '6') {
                                    $cluster_school_details = $this->OoscDiseCode->getDiseCodeByCluster($userDetails['OoscUserArea']['oua_cluster_id'], $extra_condition);
                                    foreach ($cluster_school_details as $cluster_school_detail) {
                                        $dice_code_array[] = $cluster_school_detail['OoscDiseCode']['odc_dise_code'];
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
                                    'monitoring' => $final_special_monitoring_detail_array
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
                    if (isset($params['user_id']) && !empty($params['user_id']) && isset($params['school_code']) && !empty($params['school_code']) && isset($params['form_data']) && !empty($params['form_data'])) {
                        $user_id = $params['user_id'];
                        $school_code = isset($params['school_code']) && !empty($params['school_code']) ? $params['school_code'] : '';

                        //Get User details
                        $userDetails = $this->OoscUser->getUser($user_id);
                        if (!empty($user_id) && count($userDetails) > 0 && isset($userDetails['OoscUser']['ou_user_type_id'])) {
                            //for monitoring officer (cluster level user)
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
                            //For the Monitoring and Cluster Officer. Fetching all the school code under the cluster of monitor and cluster officer.
                            else if(in_array($userDetails['OoscUser']['ou_user_type_id'], array('5', '6'))) {
                                $cluster_school_details = $this->OoscDiseCode->getDiseCodeByCluster($userDetails['OoscUserArea']['oua_cluster_id'], $extra_condition_for_special_training);
                                foreach ($cluster_school_details as $cluster_school_detail) {
                                    $dice_code_array[] = $cluster_school_detail['OoscDiseCode']['odc_dise_code'];
                                }
                            }
                            //For the Block Level
                            else if($userDetails['OoscUser']['ou_user_type_id'] == '4') {
                                $cluster_school_details = $this->OoscDiseCode->getDiseCodeByBlock($userDetails['OoscUserArea']['oua_block_id'], $extra_condition_for_special_training);
                                foreach ($cluster_school_details as $cluster_school_detail) {
                                    $dice_code_array[] = $cluster_school_detail['OoscDiseCode']['odc_dise_code'];
                                }
                            }
                            //For the District Level
                            else if($userDetails['OoscUser']['ou_user_type_id'] == '3') {
                                $cluster_school_details = $this->OoscDiseCode->getDiseCodeByDistrict($userDetails['OoscUserArea']['oua_district_id'], $extra_condition_for_special_training);
                                foreach ($cluster_school_details as $cluster_school_detail) {
                                    $dice_code_array[] = $cluster_school_detail['OoscDiseCode']['odc_dise_code'];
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
}
