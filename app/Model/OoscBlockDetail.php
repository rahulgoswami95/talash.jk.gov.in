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
class OoscBlockDetail extends AppModel {
    
    public $name = 'OoscBlockDetail';
    public $primaryKey = 'obd_id';    
    
    /**
     * Function to get language names of Block
     */
    public function getBlockDetails($block_id) {
        if (isset($block_id) && !empty($block_id)) {
            return $this->find("all", array("conditions" => array("obd_block_id" => $block_id)));
        }
        return false;
    }
    
    /**
     * Function to check if block exists for selected language
     */
    public function checkRecordExists($block_id, $language_id) {
        if (isset($block_id) && !empty($block_id) && isset($language_id) && !empty($language_id)) {
            $blockDetails = $this->find("first", array(
                    'conditions' => array(
                        'obd_language_id' => (int) $language_id,
                        'obd_block_id' => $block_id
                    )
                )
            );
            
            if (isset($blockDetails['OoscBlockDetail']['obd_id'])) {
                return $blockDetails['OoscBlockDetail']['obd_id'];
            }
        }
        return false;
    }
    
}
