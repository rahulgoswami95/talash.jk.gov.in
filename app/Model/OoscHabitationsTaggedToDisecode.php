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
class OoscHabitationsTaggedToDisecode extends AppModel {
    
    public $name = 'OoscHabitationsTaggedToDisecode';
    public $primaryKey = 'ohttd_id';    
    
    
    public function checkHabitationTaggingWithSchool($habitation_code, $udise_code) {
        if (isset($habitation_code) && !empty($habitation_code) && isset($udise_code) && !empty($udise_code)) {
            return $this->find('count', array('conditions' => array('ohttd_disecode' => $udise_code, 'ohttd_habitation_id' => $habitation_code)));
        }
    }
    
    public function checkRecordExist($habitation_code, $udise_code) {
        if (isset($habitation_code) && !empty($habitation_code) && isset($udise_code) && !empty($udise_code)) {
            return $this->find('first', array('conditions' => array('ohttd_disecode' => $udise_code, 'ohttd_habitation_id' => $habitation_code)));
        }
    }
    
}
