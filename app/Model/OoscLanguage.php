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
class OoscLanguage extends AppModel {
    
    public $name = 'OoscLanguage';
    public $primaryKey = 'ol_id'; 
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
    public $memcached = '';
    public $memCachedRefreshTime = '';
    
    /**
     * Function to get all langauges
     */
    public function getAll($status = '') {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        if (isset($status) && $status != '') {
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'getAll_' . md5(serialize($status));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $return = $this->memcached->get($memCachedKey);
            } else {
                $return = $this->find("all", array("conditions" => array("ol_status" => (int) $status)));
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
                }
            }
            return $return;
        } else {
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'getAll_' . md5(serialize($status));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $return = $this->memcached->get($memCachedKey);
            } else {
                $return = $this->find("all");
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
                }
            }
            return $return;
        }
    }
    
    /**
     * Function to get Default Language details
     */
    public function getDefaultLanguage() {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $default_language = '';
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'getDefaultLanguage_' . md5(serialize("getDefaultLanguage"));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $default_language = $this->memcached->get($memCachedKey);
            } else {
                $default_language = $this->find("first", array("ol_is_default" => 1, "ol_status" => 1));
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $default_language, $this->memCachedRefreshTime);
                }
            }
        if (isset($default_language) && !empty($default_language)) {
            return $default_language;
        }
        return '';
    }
    
    /**
     * Function to get Language ID by Language Code
     */
    public function getLanguageByCode($language_code) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        if (isset($language_code) && !empty($language_code)) {
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'getLanguageByCode_' . md5(serialize($language_code));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $return = $this->memcached->get($memCachedKey);
            } else {
                $return = $this->find("first", array("conditions" => array("ol_language_short_code" => $language_code, "ol_status" => 1)));
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
                }
            }
            return $return;
        }
        return '';
    }
    
    /*
     * Function to get district details
     */
    public function getLanguage($id, $status = '') {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        $conditions = array();
        if (isset($status) && $status != '') {
            $conditions['ol_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['ol_id'] = (int) $id;
        }
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        $memCachedKey = '';
        if ($memCachedStatus == 'ON') {
            $memCachedKey = 'getLanguage_' . md5(serialize($id.$status));
        }
        if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
            $return = $this->memcached->get($memCachedKey);
        } else {
            $return = $this->find('first', array('conditions' => $conditions));
            if ($memCachedStatus == 'ON') {
                $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
            }
        }
        
        return $return;
    }

    /*
    * Function to get States Count
    */
    public function getCount() {        
          return $this->find('count');  
       
    }
    /*
     * Function to get States list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ol_id desc"), "limit" => $limit));
        }
    }
    
    /*
     * Function to get States list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array("conditions" => $filterOptions, "order" => array("ol_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
}
