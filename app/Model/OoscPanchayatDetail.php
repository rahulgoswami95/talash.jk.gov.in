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
class OoscPanchayatDetail extends AppModel {
    
    public $name = 'OoscPanchayatDetail';
    public $primaryKey = 'opd_id';    
    
    /**
     * Function to get language names of Panchayat
     */
    public function getPanchayatDetails($panchayat_id) {
        if (isset($panchayat_id) && !empty($panchayat_id)) {
            return $this->find("all", array("conditions" => array("opd_panchayat_id" => $panchayat_id)));
        }
        return false;
    }
    
    /**
     * Function to check if panchayat exists for selected language
     */
    public function checkRecordExists($panchayat_id, $language_id) {
        if (isset($panchayat_id) && !empty($panchayat_id) && isset($language_id) && !empty($language_id)) {
            $panchayatDetails = $this->find("first", array(
                    'conditions' => array(
                        'opd_language_id' => (int) $language_id,
                        'opd_panchayat_id' => $panchayat_id
                    )
                )
            );
            
            if (isset($panchayatDetails['OoscPanchayatDetail']['opd_id'])) {
                return $panchayatDetails['OoscPanchayatDetail']['opd_id'];
            }
        }
        return false;
    } 
    
}
