<?php
/**
 * Application model for CakePHP.
 *
 * This file is application-wide model file. You can put all
 * application-wide model-related methods here.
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
 * @package       app.Model
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Model', 'Model');

/**
 * Application model for Cake.
 *
 * Add your application-wide methods in the class below, your models
 * will inherit them.
 *
 * @package       app.Model
 */
class OoscMessage extends AppModel {
    
    public $name = 'OoscMessage';
    public $primaryKey = 'om_id';    
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
    public $memcached = '';
    public $memCachedRefreshTime = '';
    
    
    /**
     * Function to get Error/Success message by code and language ID
     */
    public function getMessage($msg_code, $language_id) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
                $this->memcached = new Memcached();
                $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT')); 
                $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        if (isset($msg_code) && !empty($msg_code) && isset($language_id) && !empty($language_id)) {
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
                $memCachedKey = '';
                if ($memCachedStatus == 'ON') {
                        $memCachedKey = 'get_message_' . md5(serialize($msg_code.$language_id)); 
                }
                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                        $message = $this->memcached->get($memCachedKey);
                } else {
                        $message = $this->find("first", array("fields" => "om_message", "conditions" => array("om_code" => $msg_code, "om_language_id" => (int) $language_id)));
                        if ($memCachedStatus == 'ON') {
                                $this->memcached->set($memCachedKey, $message, $this->memCachedRefreshTime);
                        }
                }
            if (isset($message['OoscMessage']['om_message'])) {
                return $message['OoscMessage']['om_message'];
            }
        } else if (isset($msg_code) && !empty($msg_code)) {
            //Get Default language ID
            App::import("model", "OoscLanguage");
            $this->OoscLanguage = new OoscLanguage();
            
            $language = $this->OoscLanguage->getDefaultLanguage();
            if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                $language_id = $language['OoscLanguage']['ol_id'];
                return $this->getMessage($msg_code, $language_id);
            }
        }
        return '';
    }
    
    /**
     * Function to getError/Success message by code and Language Code
     */
    public function getMessageByLanguageCode($msg_code, $language_code) {
        if (isset($msg_code) && !empty($msg_code) && isset($language_code) && !empty($language_code)) {
            //Get Language ID by Language Code
            App::import("model", "OoscLanguage");
            $this->OoscLanguage = new OoscLanguage();
            
            $language = $this->OoscLanguage->getLanguageByCode($language_code);
            if (isset($language['OoscLanguage']['ol_id']) && !empty($language['OoscLanguage']['ol_id'])) {
                $language_id = $language['OoscLanguage']['ol_id'];
                return $this->getMessage($msg_code, $language_id);
            }            
        } else {
            return $this->getMessage($msg_code, '');
        }
        return '';
    }
}
