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
class OoscDiseCodeToVillage extends AppModel {
    
    public $name = 'OoscDiseCodeToVillage';
    public $primaryKey = 'odctv_id';    
    public $belongsTo = array(
        'OoscDiseCode' => array(
            'className'     => 'OoscDiseCode',
            'foreignKey'    => 'odctv_dise_code_id'
        ), 
        'OoscVillage' => array(
            'className'     => 'OoscVillage',
            'foreignKey'    => 'odctv_village_id'
        )
    );
    
    public function getVillagesByDiseCode($disecode) {
        if (isset($disecode) && !empty($disecode)) {
            
            $villages = $this->find("all", array(
                    'fields' => array(
                        'OoscVillage.ov_id',
                        'OoscVillage.ov_village_name'
                    ),
                    'conditions' => array(
                        'odc_dise_code' => (int) $disecode,
                        'ov_status' => 1
                    ),
                    'group' => array('ov_id'),
                    'order'=> array('ov_village_name ASC')
                )
            );
            return $villages;
        }
        return '';
    }
    
    //Added function to get the villages ids on basis of disecodes id
    //Added by Arihant Jain on 07-Dec-2021 to optimize the code (PM ID: 126295)
    public function getVillagesByDiseCodeId($disecodeId) {
        $return_result = array();
        if (isset($disecodeId) && !empty($disecodeId)) {
            $return_result = $this->find("all", array(
                    'fields' => array(
                        'OoscDiseCodeToVillage.odctv_village_id'
                    ),
                    'conditions' => array(
                        'OoscDiseCodeToVillage.odctv_dise_code_id' => $disecodeId,
                    )
                )
            );
        }
        return $return_result;
    }
    
}
