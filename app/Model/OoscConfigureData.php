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
class OoscConfigureData extends AppModel {
    
    public $name = 'OoscConfigureData';
    public $primaryKey = 'ocd_id';
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
    public $memcached = '';
    public $memCachedRefreshTime = '';
    
    /*
     * Change Log: Added new parameter $recursive_query to signify if we want to remove the default joins and use custom column
     * @param : $recursive_query (1 = remove default joins; 2 = set custom columns; 3 = remove default joins and set custom column)
     * @author : Saurav Choudhary
     * @date : 12-Feb-2022
     * @task_id : Task #127874 
     */
    public function getValueByKey($key = '', $recursive_query = 0) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $value = '';
        if (isset($key) && !empty($key)) {
            $conditions['ocd_configure_key'] = $key;
            if (isset($recursive_query) && !empty($recursive_query)) {
                //remove default joins only
                if ($recursive_query == 1) {
                    $this->recursive = -1;
                }
                //set custom fields
                elseif ($recursive_query == 2) {
                    $fields = array('OoscConfigureData.ocd_configure_value');
                }
                //remove default joins and set custom fields
                elseif ($recursive_query == 3) {
                    $this->recursive = -1;
                    $fields = array('OoscConfigureData.ocd_configure_value');
                }
                $memCachedStatus = Configure::read("MEMCACHED_STATUS");
                $memCachedKey = '';
                if ($memCachedStatus == 'ON') {
                    $memCachedKey = 'get_value_by_key_' . md5(serialize($key.$recursive_query));
                }
                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                    $result = $this->memcached->get($memCachedKey);
                } else {
                    $result = $this->find('first', array(
                        'fields' => $fields,
                        'conditions' => $conditions
                    ));
                    if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $result, $this->memCachedRefreshTime);
                    }
                }
                
            } else {
                $memCachedStatus = Configure::read("MEMCACHED_STATUS");
                $memCachedKey = '';
                if ($memCachedStatus == 'ON') {
                    $memCachedKey = 'get_value_by_key_' . md5(serialize($key.$recursive_query));
                }
                if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                    $result = $this->memcached->get($memCachedKey);
                } else {
                    $result = $this->find('first', array('conditions' => $conditions));
                    if ($memCachedStatus == 'ON') {
                        $this->memcached->set($memCachedKey, $result, $this->memCachedRefreshTime);
                    }
                }
            }
            if (!empty($result)) {
                $value = isset($result['OoscConfigureData']['ocd_configure_value']) ? trim($result['OoscConfigureData']['ocd_configure_value']) : '';
            }
        }
        return $value;
    }

}