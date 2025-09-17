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
class OoscDropdownContent extends AppModel {
    
    public $name = 'OoscDropdownContent';
    public $primaryKey = 'odrc_id';    
    //Memcached object and variable taken for reference in class - added by Harsh Agarwal on 09-Sep-2021
    public $memcached = '';
    public $memCachedRefreshTime = '';
    
    /**
     * Function to get dropdown values by form and language 
     */
    public function getDropdownValues($language_id, $fetch_type, $last_fetch_time) {
        //Memcached class object created - by Harsh Agarwal on 09-Sep-2021
        $memCachedStatus = Configure::read("MEMCACHED_STATUS");
        if ($memCachedStatus == 'ON') {
            $this->memcached = new Memcached();
            $this->memcached->addServer("127.0.0.1", Configure::read('MEMCACHED_PORT'));
            $this->memCachedRefreshTime = Configure::read('MEMCACHED_REFRESH_TIME');
        }
        $return = '';
        if (isset($language_id) && !empty($language_id)) {

            $conditions = array();
            $conditions['odrc_status'] = 1;

            switch ($fetch_type) {
                case 'full':
                    //No Condition
                    break;
                case 'partial':
                    $conditions['odrc_date_updated >='] = $last_fetch_time;
                    break;
                default:
                    //No Condition
                    break;
            }
            $memCachedStatus = Configure::read("MEMCACHED_STATUS");
            $memCachedKey = '';
            if ($memCachedStatus == 'ON') {
                $memCachedKey = 'get_dropdown_values_' . md5(serialize($language_id . $fetch_type . $last_fetch_time));
            }
            if ($memCachedStatus == 'ON' && $this->memcached->get($memCachedKey)) {
                $return = $this->memcached->get($memCachedKey);
            } else {
                $return = $this->find("all", array(
                    "conditions" => $conditions,
                    "joins" => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dropdown_values',
                            'alias' => 'OoscDropdownValue',
                            'conditions' => array('OoscDropdownValue.odv_field_id = odrc_id')
                        ),
                    ),
                    'fields' => array('OoscDropdownValue.odv_value', 'OoscDropdownValue.odv_language_id', 'OoscDropdownContent.odrc_id', 'OoscDropdownContent.odrc_form_name', 'OoscDropdownContent.odrc_field_name', 'OoscDropdownContent.odrc_value')
                        )
                );
                if ($memCachedStatus == 'ON') {
                    $this->memcached->set($memCachedKey, $return, $this->memCachedRefreshTime);
                }
            }
            return $return;
        } else {
            return $return;
        }
    }

    /**
     * Function to get All Contents
     */
    public function getAll() {
        return $this->find("all");
    }
    
    /**
     * Function to get dropdown content based on form and field
     */
    public function getDropDownValuesByField($language_id, $form, $field) {
        if (isset($language_id) && !empty($language_id) && isset($form) && !empty($form) && isset($field) && !empty($field)) {
            return $this->find("all", array(
                    "conditions" => array(
                        'odrc_form_name' => $form,
                        'odrc_field_name' => $field
                    ),
                    "joins" => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dropdown_values',
                            'alias' => 'OoscDropdownValue',
                            'conditions' => array('OoscDropdownValue.odv_field_id = odrc_id', 'odv_language_id' => $language_id)
                        ),
                    ),
                    'fields' => array('OoscDropdownValue.odv_value', 'OoscDropdownContent.odrc_id', 'OoscDropdownContent.odrc_value')
                )
            );
        }
    }
	
	/**
     * Function to get dropdown values by language 
     */
    public function getDropdownValuesByLanguage($language_id) {
        if (isset($language_id) && !empty($language_id)) {
            
            $conditions = array();
            $conditions['odrc_status'] = 1;
			$conditions['OoscDropdownValue.odv_language_id'] = $language_id;
            
            return $this->find("all", array(
                    "conditions" => $conditions,
                    "joins" => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dropdown_values',
                            'alias' => 'OoscDropdownValue',
                            'conditions' => array('OoscDropdownValue.odv_field_id = odrc_id')
                        ),
                    ),
                    'fields' => array('OoscDropdownValue.odv_value', 'OoscDropdownValue.odv_field_id')
                )
            );
        } else {
            return '';
        }
    }
    
}