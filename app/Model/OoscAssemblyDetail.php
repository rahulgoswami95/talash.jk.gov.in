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
class OoscAssemblyDetail extends AppModel {
    
    public $name = 'OoscAssemblyDetail';
    public $primaryKey = 'oad_id';    
    
    /**
     * Function to get language names of Assembly
     */
    public function getAssemblyDetails($assembly_id) {
        if (isset($assembly_id) && !empty($assembly_id)) {
            return $this->find("all", array("conditions" => array("oad_assembly_id" => $assembly_id)));
        }
        return false;
    }
    
    /**
     * Function to check if assembly exists for selected language
     */
    public function checkRecordExists($assembly_id, $language_id) {
        if (isset($assembly_id) && !empty($assembly_id) && isset($language_id) && !empty($language_id)) {
            $assemblyDetails = $this->find("first", array(
                    'conditions' => array(
                        'oad_language_id' => (int) $language_id,
                        'oad_assembly_id' => $assembly_id
                    )
                )
            );
            
            if (isset($assemblyDetails['OoscAssemblyDetail']['oad_id'])) {
                return $assemblyDetails['OoscAssemblyDetail']['oad_id'];
            }
        }
        return false;
    }
}
