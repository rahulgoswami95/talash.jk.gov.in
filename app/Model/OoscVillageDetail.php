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
class OoscVillageDetail extends AppModel {
    
    public $name = 'OoscVillageDetail';
    public $primaryKey = 'ovd_id';    
    
    /**
     * Function to get language names of Village
     */
    public function getVillageDetails($village_id) {
        if (isset($village_id) && !empty($village_id)) {
            return $this->find("all", array("conditions" => array("ovd_village_id" => $village_id)));
        }
        return false;
    }
    
    /**
     * Function to check if village exists for selected language
     */
    public function checkRecordExists($village_id, $language_id) {
        if (isset($village_id) && !empty($village_id) && isset($language_id) && !empty($language_id)) {
            $villageDetails = $this->find("first", array(
                    'conditions' => array(
                        'ovd_language_id' => (int) $language_id,
                        'ovd_village_id' => $village_id
                    )
                )
            );
            
            if (isset($villageDetails['OoscVillageDetail']['ovd_id'])) {
                return $villageDetails['OoscVillageDetail']['ovd_id'];
            }
        }
        return false;
    } 
    
}
