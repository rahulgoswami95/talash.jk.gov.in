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
class OoscCdblockDetail extends AppModel {
    
    public $name = 'OoscCdblockDetail';
    public $primaryKey = 'ocbd_id';    
    
    /**
     * Function to get language names of CDBlock
     */
    public function getCdblockDetails($cdblock_id) {
        if (isset($cdblock_id) && !empty($cdblock_id)) {
            return $this->find("all", array("conditions" => array("ocbd_cdblock_id" => $cdblock_id)));
        }
        return false;
    }
    
    /**
     * Function to check if CDBlock exists for selected language
     */
    public function checkRecordExists($cdblock_id, $language_id) {
        if (isset($cdblock_id) && !empty($cdblock_id) && isset($language_id) && !empty($language_id)) {
            $cdblockDetails = $this->find("first", array(
                    'conditions' => array(
                        'ocbd_language_id' => (int) $language_id,
                        'ocbd_cdblock_id' => $cdblock_id
                    )
                )
            );
            
            if (isset($cdblockDetails['OoscCdblockDetail']['ocbd_id'])) {
                return $cdblockDetails['OoscCdblockDetail']['ocbd_id'];
            }
        }
        return false;
    }
}
