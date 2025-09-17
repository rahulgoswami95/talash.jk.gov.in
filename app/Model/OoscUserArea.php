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
class OoscUserArea extends AppModel {
    
    public $name = 'OoscUserArea';
    public $primaryKey = 'oua_id';    
    
    /**
     * Function to get User Area list
     */
    public function getUserAreas($user_id, $area_type) {
        if (isset($user_id) && !empty($user_id) && isset($area_type) && !empty($area_type)) {
            //Get Language ID by Language Code
            App::import("model", "OoscLanguage");
            $this->OoscLanguage = new OoscLanguage();
            
            
            switch($area_type) {
                //(1 - District, 2 - Block, 3 - Cluster, 4 - Village, 5 - Habitation)
                case 1:
                    $extra_join = array(
                        'type' => 'INNER',
                        'table' => 'oosc_district_details',
                        'alias' => 'oosc_district_details',
                        'conditions' => array('oosc_district_details.odd_district_id = oua_district_id')
                    );
                    $fields = array('oosc_districts.od_id', 'oosc_district_details.odd_district_name as district_name', 'oosc_district_details.odd_language_id as language_id');
                    
                    //Get All User's Districts
                    $userAreas = $this->find("all", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_districts',
                                    'alias' => 'oosc_districts',
                                    'conditions' => array('oosc_districts.od_id = oua_district_id', 'oosc_districts.od_status' => 1)
                                ),
                                $extra_join
                            ),
                            'fields' => $fields
                        )
                    );
                    return $userAreas;
                    break;
                case 2:
                    $extra_join = array(
                        'type' => 'INNER',
                        'table' => 'oosc_block_details',
                        'alias' => 'oosc_block_details',
                        'conditions' => array('oosc_block_details.obd_block_id = oua_block_id')
                    );
                    $fields = array('oosc_blocks.ob_id', 'oosc_block_details.obd_block_name as block_name', 'oosc_block_details.obd_language_id as language_id');
                    //Get All User's Blocks
                    $userAreas = $this->find("all", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_blocks',
                                    'alias' => 'oosc_blocks',
                                    'conditions' => array('oosc_blocks.ob_id = oua_block_id', 'oosc_blocks.ob_status' => 1)
                                ),
                                $extra_join
                            ),
                            'fields' => $fields
                        )
                    );
                    return $userAreas;
                    break;
                case 3:
                    $extra_join = array(
                        'type' => 'INNER',
                        'table' => 'oosc_cluster_details',
                        'alias' => 'oosc_cluster_details',
                        'conditions' => array('oosc_cluster_details.ocd_cluster_id = oua_cluster_id')
                    );
                    $fields = array('oosc_clusters.oc_id', 'oosc_cluster_details.ocd_cluster_name as cluster_name', 'oosc_cluster_details.ocd_language_id as language_id');
                    //Get All User's Villages
                    $userAreas = $this->find("all", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_clusters',
                                    'alias' => 'oosc_clusters',
                                    'conditions' => array('oosc_clusters.oc_id = oua_cluster_id', 'oosc_clusters.oc_status' => 1)
                                ),
                                $extra_join
                            ),
                            'fields' => $fields
                        )
                    );
                    return $userAreas;
                    break;
                case 4:
                    $extra_join = array(
                        'type' => 'INNER',
                        'table' => 'oosc_village_details',
                        'alias' => 'oosc_village_details',
                        'conditions' => array('oosc_village_details.ovd_village_id = oua_village_id')
                    );
                    $fields = array('oosc_villages.ov_id', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
                    //Get All User's Villages
                    $userAreas = $this->find("all", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_villages',
                                    'alias' => 'oosc_villages',
                                    'conditions' => array('oosc_villages.ov_id = oua_village_id', 'oosc_villages.ov_status' => 1)
                                ),
                                $extra_join
                            ),
                            'fields' => $fields
                        )
                    );
                    return $userAreas;
                    break;
                case 5:
                    $extra_join = array(
                        'type' => 'INNER',
                        'table' => 'oosc_habitation_details',
                        'alias' => 'oosc_habitation_details',
                        'conditions' => array('oosc_habitation_details.ohd_habitation_id = oua_habitation_id')
                    );
                    $fields = array('oosc_habitations.oh_id', 'oosc_habitation_details.ohd_habitation_name as habitation_name', 'oosc_habitation_details.ohd_language_id as language_id');
                    //Get All User's Habitations
                    $userAreas = $this->find("all", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_habitations',
                                    'alias' => 'oosc_habitations',
                                    'conditions' => array('oosc_habitations.oh_id = oua_habitation_id', 'oosc_habitations.oh_status' => 1)
                                ),
                                $extra_join
                            ),
                            'fields' => $fields
                        )
                    );
                    return $userAreas;
                    break;
                    
                            
            }
        }
    }
    
    /**
     * Function to get User Area Count
     */
    public function getUserAreasCount($user_id, $area_type) {
        if (isset($user_id) && !empty($user_id) && isset($area_type) && !empty($area_type)) {
            switch($area_type) {
                //(1 - District, 2 - Block, 3 - Cluster, 4 - Village, 5 - Habitation)
                case 1:
                    //Get All User's Districts Count
                    $userAreas = $this->find("count", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_districts',
                                    'alias' => 'oosc_districts',
                                    'conditions' => array('oosc_districts.od_id = oua_district_id', 'oosc_districts.od_status' => 1)
                                ),
                            )
                        )
                    );
                    return $userAreas;
                    break;
                case 2:
                    //Get All User's Blocks Count
                    $userAreas = $this->find("count", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_blocks',
                                    'alias' => 'oosc_blocks',
                                    'conditions' => array('oosc_blocks.ob_id = oua_block_id', 'oosc_blocks.ob_status' => 1)
                                )
                            )
                        )
                    );
                    return $userAreas;
                    break;
                case 3:
                    //Get All User's Villages Count
                    $userAreas = $this->find("count", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_clusters',
                                    'alias' => 'oosc_clusters',
                                    'conditions' => array('oosc_clusters.oc_id = oua_cluster_id', 'oosc_clusters.oc_status' => 1)
                                )
                            )
                        )
                    );
                    return $userAreas;
                    break;
                case 4:
                    //Get All User's Villages Count
                    $userAreas = $this->find("count", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_villages',
                                    'alias' => 'oosc_villages',
                                    'conditions' => array('oosc_villages.ov_id = oua_village_id', 'oosc_villages.ov_status' => 1)
                                )
                            )
                        )
                    );
                    return $userAreas;
                    break;
                case 5:
                    //Get All User's Habitations Count
                    $userAreas = $this->find("count", array(
                            'conditions' => array(
                                'oua_user_id' => (int) $user_id
                            ),
                            'joins' => array(
                                array(
                                    'type' => 'INNER',
                                    'table' => 'oosc_habitations',
                                    'alias' => 'oosc_habitations',
                                    'conditions' => array('oosc_habitations.oh_id = oua_habitation_id', 'oosc_habitations.oh_status' => 1)
                                )
                            )
                        )
                    );
                    return $userAreas;
                    break;
            }
        }
    }
    
    /**
     * Function to get User Blocks by District ID
     */
    public function getBlocksByDistrict($user_id, $district_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($district_id) && !empty($district_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_block_details',
                'alias' => 'oosc_block_details',
                'conditions' => array('oosc_block_details.obd_block_id = oua_block_id')
            );
            $fields = array('oosc_blocks.ob_id', 'oosc_block_details.obd_block_name as block_name', 'oosc_block_details.obd_language_id as language_id');
            //Get All User's Blocks
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_district_id' => $district_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_blocks',
                            'alias' => 'oosc_blocks',
                            'conditions' => array('oosc_blocks.ob_id = oua_block_id', 'oosc_blocks.ob_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Assembly by District ID
     * Added by Arihant Jain on 18-December-2020
     */
    public function getAssembliesByDistrict($user_id, $district_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($district_id) && !empty($district_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_assembly_details',
                'alias' => 'oosc_assembly_details',
                'conditions' => array('oosc_assembly_details.oad_assembly_id = oua_assembly_id')
            );
            $fields = array('oosc_assemblies.oa_id', 'oosc_assembly_details.oad_assembly_name as assembly_name', 'oosc_assembly_details.oad_language_id as language_id');
            //Get All User's Assemblies
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_district_id' => $district_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_assemblies',
                            'alias' => 'oosc_assemblies',
                            'conditions' => array('oosc_assemblies.oa_id = oua_assembly_id', 'oosc_assemblies.oa_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Clusters by Block ID
     */
    public function getClustersByBlock($user_id, $block_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($block_id) && !empty($block_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_cluster_details',
                'alias' => 'oosc_cluster_details',
                'conditions' => array('oosc_cluster_details.ocd_cluster_id = oua_cluster_id')
            );
            $fields = array('oosc_clusters.oc_id', 'oosc_cluster_details.ocd_cluster_name as cluster_name', 'oosc_cluster_details.ocd_language_id as language_id');
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_block_id' => $block_id,
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_clusters',
                            'alias' => 'oosc_clusters',
                            'conditions' => array('oosc_clusters.oc_id = oua_cluster_id', 'oosc_clusters.oc_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Villages by Cluster ID
     */
    public function getVillagesByCluster($user_id, $cluster_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($cluster_id) && !empty($cluster_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_village_details',
                'alias' => 'oosc_village_details',
                'conditions' => array('oosc_village_details.ovd_village_id = oua_village_id')
            );
            $fields = array('oosc_villages.ov_id', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_cluster_id' => $cluster_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_villages',
                            'alias' => 'oosc_villages',
                            'conditions' => array('oosc_villages.ov_id = oua_village_id', 'oosc_villages.ov_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Villages by Panchayat ID
     */
    public function getVillagesByPanchayat($user_id, $panchayat_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($panchayat_id) && !empty($panchayat_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_village_details',
                'alias' => 'oosc_village_details',
                'conditions' => array('oosc_village_details.ovd_village_id = oua_village_id')
            );
            $fields = array('oosc_villages.ov_id', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_panchayat_id' => $panchayat_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_villages',
                            'alias' => 'oosc_villages',
                            'conditions' => array('oosc_villages.ov_id = oua_village_id', 'oosc_villages.ov_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Panchayat by Cluster ID
     */
    public function getPanchayatsByCluster($user_id, $cluster_id) {
        if (isset($user_id) && !empty($user_id) && isset($cluster_id) && !empty($cluster_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_panchayat_details',
                'alias' => 'oosc_panchayat_details',
                'conditions' => array('oosc_panchayat_details.opd_panchayat_id = oua_panchayat_id')
            );
            $fields = array('oosc_panchayats.op_id', 'oosc_panchayat_details.opd_panchayat_name as panchayat_name', 'oosc_panchayat_details.opd_language_id as language_id');
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_cluster_id' => $cluster_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_panchayats',
                            'alias' => 'oosc_panchayats',
                            'conditions' => array('oosc_panchayats.op_id = oua_panchayat_id', 'oosc_panchayats.op_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Villages by Block ID
     */
    public function getVillagesByBlock($user_id, $block_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($block_id) && !empty($block_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_village_details',
                'alias' => 'oosc_village_details',
                'conditions' => array('oosc_village_details.ovd_village_id = oua_village_id')
            );
            $fields = array('oosc_villages.ov_id', 'oosc_village_details.ovd_village_name as village_name', 'oosc_village_details.ovd_language_id as language_id');
            //Get All User's Villages
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_block_id' => $block_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_villages',
                            'alias' => 'oosc_villages',
                            'conditions' => array('oosc_villages.ov_id = oua_village_id', 'oosc_villages.ov_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
        return '';
    }
    
    /**
     * Function to get User Habitations by Village ID
     */
    public function getHabitationsByVillage($user_id, $village_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($village_id) && !empty($village_id)) {
            $extra_join = array(
                'type' => 'INNER',
                'table' => 'oosc_habitation_details',
                'alias' => 'oosc_habitation_details',
                'conditions' => array('oosc_habitation_details.ohd_habitation_id = oua_habitation_id')
            );
            $fields = array('oosc_habitations.oh_id', 'oosc_habitation_details.ohd_habitation_name as habitation_name', 'oosc_habitation_details.ohd_language_id as language_id');
            //Get All User's Habitations
            $userAreas = $this->find("all", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_village_id' => $village_id
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_habitations',
                            'alias' => 'oosc_habitations',
                            'conditions' => array('oosc_habitations.oh_id = oua_habitation_id', 'oosc_habitations.oh_status' => 1)
                        ),
                        $extra_join
                    ),
                    'fields' => $fields
                )
            );
            return $userAreas;
        }
    }
    
    /**
     * Function to get User Habitations by Block ID
     */
    public function getHabitationsByBlock($user_id, $block_id) {
        
        if (isset($user_id) && !empty($user_id) && isset($block_id) && !empty($block_id)) {

	    //Get User Details
            App::import("model", "OoscUser");
            $this->OoscUser = new OoscUser();

	    $userDetails = $this->OoscUser->find("first", array("conditions" => array("ou_id" => (int) $user_id)));
	    
            $fields = array('oosc_habitations.oh_id', 'oosc_habitation_details.ohd_habitation_name as habitation_name', 'oosc_habitation_details.ohd_language_id as language_id');
            //Get All User's Habitations
	    if (isset($userDetails['OoscUser']['ou_user_type_id']) && $userDetails['OoscUser']['ou_user_type_id'] == '2') {
		    $extra_join = array(
		        'type' => 'INNER',
		        'table' => 'oosc_habitation_details',
		        'alias' => 'oosc_habitation_details',
		        'conditions' => array('oosc_habitation_details.ohd_habitation_id = oh_id')
		    );
		    $userAreas = $this->find("all", array(
		            'conditions' => array(
		                'oua_user_id' => (int) $user_id,
		                'oua_block_id' => $block_id
		            ),
		            'joins' => array(
		                array(
		                    'type' => 'INNER',
		                    'table' => 'oosc_habitations',
		                    'alias' => 'oosc_habitations',
		                    'conditions' => array('oosc_habitations.oh_block_id = oua_block_id', 'oosc_habitations.oh_status' => 1)
		                ),
		                $extra_join
		            ),
		            'fields' => $fields
		        )
		    );
	    } else {
		    $extra_join = array(
		        'type' => 'INNER',
		        'table' => 'oosc_habitation_details',
		        'alias' => 'oosc_habitation_details',
		        'conditions' => array('oosc_habitation_details.ohd_habitation_id = oua_habitation_id')
		    );
		    $userAreas = $this->find("all", array(
		            'conditions' => array(
		                'oua_user_id' => (int) $user_id,
		                'oua_block_id' => $block_id
		            ),
		            'joins' => array(
		                array(
		                    'type' => 'INNER',
		                    'table' => 'oosc_habitations',
		                    'alias' => 'oosc_habitations',
		                    'conditions' => array('oosc_habitations.oh_id = oua_habitation_id', 'oosc_habitations.oh_status' => 1)
		                ),
		                $extra_join
		            ),
		            'fields' => $fields
		        )
		    );
	    }
            return $userAreas;
        }
    }
    
    /**
     * Function to delete User Areas mapping
     */
    public function deleteUserAreas($user_id) {
        if (isset($user_id) && !empty($user_id)) {
            if ($this->deleteAll(array("oua_user_id" => (int) $user_id))) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to check user area existence
     */
    public function checkUserAreaExist($user_id, $district, $block = '', $cluster = '', $panchayat = '', $village = '', $habitation = '') {
        if (isset($user_id) && !empty($user_id)) {
            return $this->find("first", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id,
                        'oua_district_id' => $district,
                        'oua_block_id' => isset($block) && !empty($block) ? $block : NULL,
                        'oua_cluster_id' => isset($cluster) && !empty($cluster) ? $cluster : NULL,
                        'oua_panchayat_id' => isset($panchayat) && !empty($panchayat) ? $panchayat : NULL,
                        'oua_village_id' => isset($village) && !empty($village) ? $village : NULL,
                        'oua_habitation_id' => isset($habitation) && !empty($habitation) ? $habitation : NULL
                    )
                )
            );
        }
    }
    
    /**
     * Function to check user area existence by user id only
     */
    public function checkUserAreaExistOnlyByUserId($user_id) {
        if (isset($user_id) && !empty($user_id)) {
            return $this->find("first", array(
                    'conditions' => array(
                        'oua_user_id' => (int) $user_id
                    )
                )
            );
        }
    }
    
    /**
     * Function to update User Areas mapping
     */
    public function updateUserAreaDetails($user_area_id, $user_id, $district, $block = '', $cluster = '', $panchayat = '', $village = '', $habitation = '', $school = '') {
        if (isset($user_area_id) && !empty($user_area_id) && isset($user_id) && !empty($user_id)) {
            $this->id = $user_area_id;
            
            $insertData['OoscUserArea'] = array(
                'oua_user_id' => (int) $user_id,
                'oua_district_id' => $district,
                'oua_block_id' => isset($block) && !empty($block) ? $block : NULL,
                'oua_cluster_id' => isset($cluster) && !empty($cluster) ? $cluster : NULL,
                'oua_panchayat_id' => isset($panchayat) && !empty($panchayat) ? $panchayat : NULL,
                'oua_village_id' => isset($village) && !empty($village) ? $village : NULL,
                'oua_habitation_id' => isset($habitation) && !empty($habitation) ? $habitation : NULL,
                //Made changes to save the school. By Akash Roshan On 17-November-2020 PM ID: 119820
                'oua_dise_code_id' => isset($school) && !empty($school) ? $school : 0,
                'oua_date_added' => date("Y-m-d H:i:s")
            );
            
            if ($this->save($insertData)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to insert User Areas mapping
     */
    public function insertUserAreaDetails($user_id, $district, $block, $cluster = '', $panchayat = '', $village = '', $habitation = '', $school = '') {
        if (isset($user_id) && !empty($user_id)) {
            $this->create();
            
            $insertData['OoscUserArea'] = array(
                'oua_user_id' => (int) $user_id,
                'oua_district_id' => $district,
                'oua_block_id' => isset($block) && !empty($block) ? $block : NULL,
                'oua_cluster_id' => isset($cluster) && !empty($cluster) ? $cluster : NULL,
                'oua_panchayat_id' => isset($panchayat) && !empty($panchayat) ? $panchayat : NULL,
                'oua_village_id' => isset($village) && !empty($village) ? $village : NULL,
                'oua_habitation_id' => isset($habitation) && !empty($habitation) ? $habitation : NULL,
                //Made changes to save the school. By Akash Roshan On 17-November-2020 PM ID: 119820
                'oua_dise_code_id' => isset($school) && !empty($school) ? $school : 0,
                'oua_date_added' => date("Y-m-d H:i:s")
            );
            
            if ($this->save($insertData)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Function to get User Areas list
     */
    public function getUserAreasList($user_id) {
        if (isset($user_id) && !empty($user_id)) {
            return $this->find("all", array("conditions" => array('oua_user_id' => (int) $user_id)));
        }
        return false;
    }
    
    /**
     * Function to get User Area
     */
    public function getUserAreasById($user_area_id) {
        if (isset($user_area_id) && !empty($user_area_id)) {
            return $this->find("first", array("conditions" => array('oua_id' => (int) $user_area_id)));
        }
        return false;
    }
    
    /*
     *  Function to get count of all records
     */
    public function getCount($conditions) {
        if(isset($conditions) && !empty($conditions)){
            return $this->find('count', array(
                    'conditions' => $conditions
            ));
        } else {
            return $this->find('count');
        }
    }
    
    /*
     * Function to get users list for Quick Excel Export
     */

    public function getAllforQuickExport($filterOptions = array(), $limit) {
        if (isset($limit) && is_numeric($limit) != '') {
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'left',
                    'alias' => 'OoscUser',
                    'conditions' => array('OoscUser.ou_id = OoscUserArea.oua_user_id')
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'left',
                    'alias' => 'OoscDistrict',
                    'conditions' => array('OoscDistrict.od_id = OoscUserArea.oua_district_id')
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'left',
                    'alias' => 'OoscBlock',
                    'conditions' => array('OoscBlock.ob_id = OoscUserArea.oua_block_id')
                ),
                array(
                    'table' => 'oosc_clusters',
                    'type' => 'left',
                    'alias' => 'OoscCluster',
                    'conditions' => array('OoscCluster.oc_id = OoscUserArea.oua_cluster_id')
                ),
                array(
                    'table' => 'oosc_panchayats',
                    'type' => 'left',
                    'alias' => 'OoscPanchayat',
                    'conditions' => array('OoscPanchayat.op_id = OoscUserArea.oua_panchayat_id')
                ),
                array(
                    'table' => 'oosc_villages',
                    'type' => 'left',
                    'alias' => 'OoscVillage',
                    'conditions' => array('OoscVillage.ov_id = OoscUserArea.oua_village_id')
                ),
                array(
                    'table' => 'oosc_habitations',
                    'type' => 'left',
                    'alias' => 'OoscHabitation',
                    'conditions' => array('OoscHabitation.oh_id = OoscUserArea.oua_habitation_id')
                ),
                array(
                    'table' => 'oosc_dise_codes',
                    'type' => 'left',
                    'alias' => 'OoscDiseCode',
                    'conditions' => array('OoscDiseCode.odc_id = OoscUserArea.oua_dise_code_id')
                )
            );
            $fields = array('OoscUser.ou_user_first_name, OoscUser.ou_user_last_name, OoscUserArea.*, OoscDistrict.od_district_name, OoscBlock.ob_block_name, OoscCluster.oc_cluster_name, OoscPanchayat.op_panchayat_name, OoscVillage.ov_village_name, OoscHabitation.oh_habitation_name', 'OoscDiseCode.odc_school_name', 'OoscDiseCode.odc_dise_code');
            return $this->find("all", array("conditions" => $filterOptions, 'joins' => $joins, 'fields' => $fields, "order" => array("oua_id desc"), "limit" => $limit));
        }
    }

    /*
     * Function to get users list for Full Excel Export
     */

    public function getAllforExport($filterOptions = array(), $offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'left',
                    'alias' => 'OoscUser',
                    'conditions' => array('OoscUser.ou_id = OoscUserArea.oua_user_id')
                ),
                array(
                    'table' => 'oosc_districts',
                    'type' => 'left',
                    'alias' => 'OoscDistrict',
                    'conditions' => array('OoscDistrict.od_id = OoscUserArea.oua_district_id')
                ),
                array(
                    'table' => 'oosc_blocks',
                    'type' => 'left',
                    'alias' => 'OoscBlock',
                    'conditions' => array('OoscBlock.ob_id = OoscUserArea.oua_block_id')
                ),
                array(
                    'table' => 'oosc_clusters',
                    'type' => 'left',
                    'alias' => 'OoscCluster',
                    'conditions' => array('OoscCluster.oc_id = OoscUserArea.oua_cluster_id')
                ),
                array(
                    'table' => 'oosc_panchayats',
                    'type' => 'left',
                    'alias' => 'OoscPanchayat',
                    'conditions' => array('OoscPanchayat.op_id = OoscUserArea.oua_panchayat_id')
                ),
                array(
                    'table' => 'oosc_villages',
                    'type' => 'left',
                    'alias' => 'OoscVillage',
                    'conditions' => array('OoscVillage.ov_id = OoscUserArea.oua_village_id')
                ),
                array(
                    'table' => 'oosc_habitations',
                    'type' => 'left',
                    'alias' => 'OoscHabitation',
                    'conditions' => array('OoscHabitation.oh_id = OoscUserArea.oua_habitation_id')
                ),
                array(
                    'table' => 'oosc_dise_codes',
                    'type' => 'left',
                    'alias' => 'OoscDiseCode',
                    'conditions' => array('OoscDiseCode.odc_id = OoscUserArea.oua_dise_code_id')
                )
            );
            $fields = array('OoscUser.ou_user_first_name, OoscUser.ou_user_last_name, OoscUserArea.*, OoscDistrict.od_district_name, OoscBlock.ob_block_name, OoscCluster.oc_cluster_name, OoscPanchayat.op_panchayat_name, OoscVillage.ov_village_name, OoscHabitation.oh_habitation_name', 'OoscDiseCode.odc_school_name', 'OoscDiseCode.odc_dise_code');
            return $this->find("all", array("conditions" => $filterOptions, 'joins' => $joins, 'fields' => $fields, "order" => array("oua_id desc"), "limit" => $limit, "offset" => $offset));
        }
    }
    
    /**
     * Function to get Users by Habitation ID
     */
    public function getUserByHabitation($habitation_id, $user_type) {
        //user_type 2 - KRP, 3 - Shiksha Sevak
        if (isset($habitation_id) && !empty($habitation_id) && isset($user_type) && !empty($user_type)) {
            $joins = array(
                array(
                    'table' => 'oosc_users',
                    'type' => 'inner',
                    'alias' => 'OoscUser',
                    'conditions' => array('OoscUser.ou_id = OoscUserArea.oua_user_id', 'OoscUser.ou_user_type_id' => (int) $user_type)
                )
            );
            $fields = array('OoscUser.ou_id, OoscUser.ou_user_first_name, OoscUser.ou_user_last_name, OoscUser.ou_user_unique_code, OoscUserArea.*');
            return $this->find("all", array("conditions" => array('oua_habitation_id' => $habitation_id), 'joins' => $joins, 'fields' => $fields));
        }
    }
    
    /**
     * Function to get User ID inserted last by District
     */
    public function getLastUserIdByDistrict($districtId) {
        if (isset($districtId) && !empty($districtId)) {
            return $this->find("first", array(
                    'conditions' => array(
                        'oua_district_id' => $districtId
                    ),
                    'order' => array('oua_id DESC')
                )
            );
        }
        return false;
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getMappedVillagesByUserId
     * PURPOSE: This function will return array of all villages which are mapped to the school of the planning officer.
     * PARAMETERS:
     *  1. $userId
     * RETURN VALUES:
     *   1. array of villages
     * CALLED FROM:
     *   1. \app\Controller\SurveyController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 10-Nov-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getMappedVillagesByUserId($userId) {
        $return_result = array();
        if (!empty($userId)) {
            /*
                SELECT
                    `OoscDiseCodeToVillage`.`odctv_village_id`
                FROM
                    `oosc_delhi`.`oosc_user_areas` AS `OoscUserArea`
                INNER JOIN `oosc_delhi`.`oosc_dise_code_to_villages` AS `OoscDiseCodeToVillage` ON
                (
                    `OoscUserArea`.`oua_dise_code_id` = `OoscDiseCodeToVillage`.`odctv_dise_code_id`
                )
                WHERE
                    `oua_user_id` = 3
             */
            $return_result = $this->find('all', array(
                    'fields' => array(
                        'OoscDiseCodeToVillage.odctv_village_id'
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_code_to_villages',
                            'alias' => 'OoscDiseCodeToVillage',
                            'conditions' => array('OoscUserArea.oua_dise_code_id = OoscDiseCodeToVillage.odctv_dise_code_id')
                        ),
                    ),
                    'conditions' => array(
                        'oua_user_id' => (int) $userId,
                    )
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getMappedVillagesByUserId
     * PM ID: 119820
     */
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetailsByUserId
     * PURPOSE: This function will return school details
     * PARAMETERS:
     *  1. $userId
     * RETURN VALUES:
     *   1. school details
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Arihant Jain
     * Date: 18-Dec-2020
     * PM ID: 
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetailsByUserId($userId) {
        $return_result = array();
        if (!empty($userId)) {
            $return_result = $this->find('first', array(
                    'fields' => array(
                        'OoscDiseCode.odc_dise_code, OoscDiseCode.odc_school_name'
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_dise_codes',
                            'alias' => 'OoscDiseCode',
                            'conditions' => array('OoscUserArea.oua_dise_code_id = OoscDiseCode.odc_id')
                        ),
                    ),
                    'conditions' => array(
                        'oua_user_id' => (int) $userId,
                    )
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getSchoolDetailsByUserId
     * PM ID:
     */
    
}
