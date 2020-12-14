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
class OoscClusterDetail extends AppModel {
    
    public $name = 'OoscClusterDetail';
    public $primaryKey = 'ocd_id';    
    
    /**
     * Function to get language names of Cluster
     */
    public function getClusterDetails($cluster_id) {
        if (isset($cluster_id) && !empty($cluster_id)) {
            return $this->find("all", array("conditions" => array("ocd_cluster_id" => $cluster_id)));
        }
        return false;
    }
    
    /**
     * Function to check if cluster exists for selected language
     */
    public function checkRecordExists($cluster_id, $language_id) {
        if (isset($cluster_id) && !empty($cluster_id) && isset($language_id) && !empty($language_id)) {
            $clusterDetails = $this->find("first", array(
                    'conditions' => array(
                        'ocd_language_id' => (int) $language_id,
                        'ocd_cluster_id' => $cluster_id
                    )
                )
            );
            
            if (isset($clusterDetails['OoscClusterDetail']['ocd_id'])) {
                return $clusterDetails['OoscClusterDetail']['ocd_id'];
            }
        }
        return false;
    } 
    
}
