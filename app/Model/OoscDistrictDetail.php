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
class OoscDistrictDetail extends AppModel {
    
    public $name = 'OoscDistrictDetail';
    public $primaryKey = 'odd_id';    
    
    /**
     * Function to get language names of District
     */
    public function getDistrictDetails($district_id) {
        if (isset($district_id) && !empty($district_id)) {
            return $this->find("all", array("conditions" => array("odd_district_id" => $district_id)));
        }
        return false;
    }
    
    /**
     * Function to check if district exists for selected language
     */
    public function checkRecordExists($district_id, $language_id) {
        if (isset($district_id) && !empty($district_id) && isset($language_id) && !empty($language_id)) {
            $districtDetails = $this->find("first", array(
                    'conditions' => array(
                        'odd_language_id' => (int) $language_id,
                        'odd_district_id' => $district_id
                    )
                )
            );
            
            if (isset($districtDetails['OoscDistrictDetail']['odd_id'])) {
                return $districtDetails['OoscDistrictDetail']['odd_id'];
            }
        }
        return false;
    }
    
}
