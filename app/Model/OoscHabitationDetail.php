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
class OoscHabitationDetail extends AppModel {
    
    public $name = 'OoscHabitationDetail';
    public $primaryKey = 'ohd_id';    
    
    /**
     * Function to get language names of Habitation
     */
    public function getHabitationDetails($habitation_id) {
        if (isset($habitation_id) && !empty($habitation_id)) {
            return $this->find("all", array("conditions" => array("ohd_habitation_id" => $habitation_id)));
        }
        return false;
    }
    
    /**
     * Function to check if habitation exists for selected language
     */
    public function checkRecordExists($habitation_id, $language_id) {
        if (isset($habitation_id) && !empty($habitation_id) && isset($language_id) && !empty($language_id)) {
            $habitationDetails = $this->find("first", array(
                    'conditions' => array(
                        'ohd_language_id' => (int) $language_id,
                        'ohd_habitation_id' => $habitation_id
                    )
                )
            );
            
            if (isset($habitationDetails['OoscHabitationDetail']['ohd_id'])) {
                return $habitationDetails['OoscHabitationDetail']['ohd_id'];
            }
        }
        return false;
    }
    
}
