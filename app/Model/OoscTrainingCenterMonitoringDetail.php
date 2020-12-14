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
class OoscTrainingCenterMonitoringDetail extends AppModel {
    
    public $name = 'OoscTrainingCenterMonitoringDetail';
    public $primaryKey = 'otcmd_id';
    
    //To fetch the details of special training monitoring to show in API.
    public function getSpecialTrainingDetails($dise_code = array(), $extra_condition = array()) {
        $specialTrainingDetails = array();
        if(count($dise_code) > 0) {
            $specialTrainingDetails = $this->find("all", array(
                    'fields' => array(
                        'OoscTrainingCenterMonitoringDetail.*',
                        'OoscChildrenTempDetail.*',
                        'OoscDiseCode.*',
                    ),
                    'joins' => array(
                        array(
                            'type' => 'RIGHT',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscDiseCode.odc_dise_code = OoscTrainingCenterMonitoringDetail.otcmd_dise_code')
                        ),
                        array(
                            'type' => 'LEFT',
                            'table' => 'oosc_children_temp_details',
                            'alias' => 'OoscChildrenTempDetail',
                            'conditions' => array('OoscChildrenTempDetail.ocd_dise_code = OoscDiseCode.odc_dise_code')
                        ),
                    ),
                    'conditions' => array(
                        'OoscDiseCode.odc_dise_code' => $dise_code,
                        'OoscDiseCode.odc_school_special_training_center !=' => 241, //except 241 other values are for the special training centers.
                        $extra_condition,
                    ),
                )
            );
        }
        return $specialTrainingDetails;
    }
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getDetailsByFormId
     * Purpose: This function will fetch all the details by the form id.
     * RETURN VALUES:
     *   Array of traning details.
     * CALLED FROM:
     *   \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 25-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getDetailsByFormId($form_id = '') {
        $return_result = array();
        if($form_id != '') {
            $return_result = $this->find('all', array(
                    'conditions' => array(
                        'OoscTrainingCenterMonitoringDetail.otcmd_form_id' => $form_id,
                    )
            ));
        }
        return $return_result;
    }
    /* End:
     * Function Name: getDetailsByFormId
     * PM ID: 119823
     */
    
    public function getLatestTrainingDetailByDiseCode($dise_code = '') {
        $return_result = array();
        if($dise_code != '') {
            $return_result = $this->find('first', array(
                    'conditions' => array(
                        'OoscTrainingCenterMonitoringDetail.otcmd_dise_code' => $dise_code,
                    ),
                    'order' => array('OoscTrainingCenterMonitoringDetail.otcmd_id DESC')
            ));
        }
        return $return_result;
    }
    
}