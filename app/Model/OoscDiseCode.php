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
class OoscDiseCode extends AppModel {
    
    public $name = 'OoscDiseCode';
    public $primaryKey = 'odc_id';    
    public $belongsTo = array(
        /*'OoscDiseCodeToVillage' => array(
            'className' => 'OoscDiseCodeToVillage',
            'foreignKey' => false,
            'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = odc_id')
        ),*/
        /*'OoscVillage' => array(
            'className'  => 'OoscVillage',
            'foreignKey' => false,
            'conditions' => array('OoscVillage.ov_id = OoscDiseCodeToVillage.odctv_village_id')
        ),*/
        /*'OoscVillageDetail' => array(
            'className'  => 'OoscVillageDetail',
            'foreignKey' => false,
            'conditions' => array('OoscVillageDetail.ovd_village_id = OoscDiseCodeToVillage.odctv_village_id')
        ),*/
        /*'OoscPanchayat' => array(
            'className'     => 'OoscPanchayat',
            'foreignKey'    => 'odc_panchayat_id'
        ),*/
        /*'OoscPanchayatDetail' => array(
            'className' => 'OoscPanchayatDetail',
            'foreignKey' => false,
            'conditions' => array('OoscPanchayatDetail.opd_panchayat_id = odc_panchayat_id'),
        ),*/
        /*'OoscCluster' => array(
            'className'     => 'OoscCluster',
            'foreignKey'    => 'odc_cluster_id'
        ),*/
        /*'OoscClusterDetail' => array(
            'className' => 'OoscClusterDetail',
            'foreignKey' => false,
            'conditions' => array('OoscClusterDetail.ocd_cluster_id = odc_cluster_id'),
        ),*/
        'OoscBlock' => array(
            'className'     => 'OoscBlock',
            'foreignKey'    => 'odc_block_id'
        ), 
        /*'OoscBlockDetail' => array(
            'className' => 'OoscBlockDetail',
            'foreignKey' => false,
            'conditions' => array('OoscBlockDetail.obd_block_id = odc_block_id'),
        ),*/ 
        /*'OoscAssembly' => array(
            'className'     => 'OoscAssembly',
            'foreignKey'    => 'odc_assembly_id'
        ),*/ 
        /*'OoscAssemblyDetail' => array(
            'className' => 'OoscAssemblyDetail',
            'foreignKey' => false,
            'conditions' => array('OoscAssemblyDetail.oad_assembly_id = odc_assembly_id'),
        ),*/
//        'OoscCdblock' => array(
//            'className'     => 'OoscCdblock',
//            'foreignKey'    => 'odc_cdblock_id'
//        ),
//        'OoscCdblockDetail' => array(
//            'className' => 'OoscCdblockDetail',
//            'foreignKey' => false,
//            'conditions' => array('OoscCdblockDetail.ocbd_cdblock_id = odc_cdblock_id'),
//        ),
        'OoscDistrict' => array(
            'className'     => 'OoscDistrict',
            'foreignKey'    => 'odc_district_id'
        ),
        /*'OoscDistrictDetail' => array(
            'className' => 'OoscDistrictDetail',
            'foreignKey' => false,
            'conditions' => array('OoscDistrictDetail.odd_district_id = odc_district_id'),
        ),*/
    );
    
    /*
     * Function to Get DISE Code By ID
     */
    public function getDiseCode($id, $status ='', $extra_condition = array()) {
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['odc_status'] =  $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['odc_id'] = $id;
        }
        if(count($extra_condition) > 0) {    
            $conditions[] = $extra_condition;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
    public function checkRecordExist($dise_code, $school_name, $block_id) {
        if(isset($school_name) && !empty($school_name) && isset($block_id) && !empty($block_id)) {
            if(isset($dise_code) && !empty($dise_code)) {
                return $this->find('count', array('conditions' => array('odc_school_name' => $school_name, 'odc_block_id' => $block_id, 'odc_dise_code !=' => $dise_code)));
            }
        }
    }
    
    /*
    * Function to get Villages Count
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
     * Function to get Villages list for Quick Excel Export
     */
    public function getAllforQuickExport($filterOptions = array(),$limit){
        if (isset($limit) && is_numeric($limit) != '') {
            if(isset($filterOptions) && !empty($filterOptions)) {
                return $this->find("all", array('joins' => array(
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_assemblies',
                                    'alias' => 'OoscAssembly',
                                    'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_cdblocks',
                                    'alias' => 'OoscCdblock',
                                    'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCdblock.ocb_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_clusters',
                                    'alias' => 'OoscCluster',
                                    'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_panchayats',
                                    'alias' => 'OoscPanchayat',
                                    'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                                )
                            ),
                            "fields" => array("OoscDiseCode.*", "OoscBlock.*", "OoscDistrict.*", "OoscPanchayat.op_panchayat_name", "OoscCluster.oc_cluster_name", "OoscCdblock.ocb_cdblock_name", "OoscAssembly.oa_assembly_name"),
                            "conditions" => $filterOptions,
                            "order" => array("odc_id desc"),
                            "limit" => $limit
                ));
            } else {
                   return $this->find("all", array('joins' => array(
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_assemblies',
                                    'alias' => 'OoscAssembly',
                                    'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_cdblocks',
                                    'alias' => 'OoscCdblock',
                                    'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCdblock.ocb_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_clusters',
                                    'alias' => 'OoscCluster',
                                    'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                                ),
                                array(
                                    'type' => 'LEFT',
                                    'table' => 'oosc_panchayats',
                                    'alias' => 'OoscPanchayat',
                                    'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                                )
                            ),
                            "fields" => array("OoscDiseCode.*", "OoscBlock.*", "OoscDistrict.*", "OoscPanchayat.op_panchayat_name", "OoscCluster.oc_cluster_name", "OoscCdblock.ocb_cdblock_name", "OoscAssembly.oa_assembly_name"),
                            "order" => array("odc_id desc"),
                            "limit" => $limit
                ));
            }
        }
    }
    
    /*
     * Function to get villages list for Full Excel Export
     */
    public function getAllforExport($filterOptions = array(),$offset, $limit) {
        if (isset($offset) && isset($limit) && is_numeric($offset) != '' && is_numeric($limit) != '') {
            return $this->find("all", array(
                        'joins' => array(
                            array(
                                'type' => 'LEFT',
                                'table' => 'oosc_assemblies',
                                'alias' => 'OoscAssembly',
                                'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                            ),
                            array(
                                'type' => 'LEFT',
                                'table' => 'oosc_cdblocks',
                                'alias' => 'OoscCdblock',
                                'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCdblock.ocb_id')
                            ),
                            array(
                                'type' => 'LEFT',
                                'table' => 'oosc_clusters',
                                'alias' => 'OoscCluster',
                                'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                            ),
                            array(
                                'type' => 'LEFT',
                                'table' => 'oosc_panchayats',
                                'alias' => 'OoscPanchayat',
                                'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                            )
                        ),
                        "fields" => array("OoscDiseCode.*", "OoscBlock.*", "OoscDistrict.*", "OoscPanchayat.op_panchayat_name", "OoscCluster.oc_cluster_name", "OoscCdblock.ocb_cdblock_name", "OoscAssembly.oa_assembly_name"),
                        "conditions" => $filterOptions,
                        "order" => array("odc_id desc"),
                        "limit" => $limit,
                        "offset" => $offset));
        }
    }
    
    /**
     * Function to get DISE Code details
     */
    public function getDiseCodeDetails($fetch_type = '', $last_fetch_time = '', $districts = array(), $blocks = array()) {
        switch ($fetch_type) {
            case 'full':
                return $this->find("all", array("conditions" => array("odc_status" => 1, "odc_district_id" => $districts, "odc_block_id" => $blocks)));
                break;
            case 'partial':
                return $this->find("all", array("conditions" => array("odc_status" => 1, "odc_district_id" => $districts, "odc_block_id" => $blocks, "odc_date_updated >=" => $last_fetch_time)));
                break;
            default:
                return $this->find("all", array("conditions" => array("odc_status" => 1, "odc_district_id" => $districts, "odc_block_id" => $blocks)));
                break;
        }
    }
    /**
     * Function to get schools data by village
     */
    public function getSchoolsByVillageDropDown($village_id, $status = '', $extra_condition = array()) {
        if (isset($village_id) && !empty($village_id)) {
            if(!empty($status) && is_numeric($status)) {
                //Get All Schools by village
                $schools = $this->find("all", array(
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_dise_code_to_villages',
                                'alias' => 'OoscDiseCodeToVillage',
                                'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = OoscDiseCode.odc_id')
                            )
                        ),
                        'conditions' => array(
                            'odctv_village_id' => $village_id,
                            'odc_status' => 1,
                            $extra_condition,
                        ),
                        'group' => array('odc_id'),
                        'order'=> array('odc_school_name ASC')
                    )
                );
            } else {
                $schools = $this->find("all", array(
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_dise_code_to_villages',
                                'alias' => 'OoscDiseCodeToVillage',
                                'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = OoscDiseCode.odc_id')
                            )
                        ),
                        'conditions' => array(
                            'odctv_village_id' => $village_id,
                            $extra_condition,
                        ),
                        'group' => array('odc_id'),
                        'order'=> array('odc_school_name ASC')
                    )
                );
            }
            return $schools;
        }
        return '';
    }
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: schoolAllocatedOtherSurveyor
     * Purpose: This function will ensure that school will not mapped to multiple surveyor users.
     * RETURN VALUES:
     *   Count of surveyor users for which same school has assigned
     * CALLED FROM:
     *   1. \app\Controller\UsersController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 18-November-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function schoolAllocatedOtherSurveyor($user_id = '', $dise_code_id = '') {
        $allocated_to_other = 0;
        if (!empty($user_id) && !empty($dise_code_id)) {
            /*
                SELECT
                    COUNT(*) AS `count`
                FROM
                    `oosc_delhi`.`oosc_dise_codes` AS `OoscDiseCode`
                LEFT JOIN `oosc_delhi`.`oosc_blocks` AS `OoscBlock`
                ON
                    (
                        `OoscDiseCode`.`odc_block_id` = `OoscBlock`.`ob_id`
                    )
                LEFT JOIN `oosc_delhi`.`oosc_districts` AS `OoscDistrict`
                ON
                    (
                        `OoscDiseCode`.`odc_district_id` = `OoscDistrict`.`od_id`
                    )
                INNER JOIN `oosc_delhi`.`oosc_users` AS `OoscUser`
                ON
                    (
                        `OoscUser`.`ou_user_name` = `OoscDiseCode`.`odc_dise_code`
                    )
                WHERE
                    `OoscDiseCode`.`odc_id` = 52 AND `OoscUser`.`ou_id` != 2 AND `OoscUser`.`ou_user_type_id` = 8
             */
            $allocated_to_other = $this->find("count", array(
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_users',
                            'alias' => 'OoscUser',
                            'conditions' => array('OoscUser.ou_user_name = OoscDiseCode.odc_dise_code')
                        )
                    ),
                    'conditions' => array(
                        'OoscDiseCode.odc_id' => $dise_code_id,
                        'OoscUser.ou_id !='.  $user_id,
                        'OoscUser.ou_user_type_id' => 8,
                    )
                )
            );
        }
        return $allocated_to_other;
    }
    /* End:
     * Function Name: schoolAllocatedOtherSurveyor
     * PM ID: 119820
     */
   
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getAll
     * Purpose: This function will fetch all school details from database. It is used in the getSchoolDetails API.
     * RETURN VALUES:
     *   Array of all details of school
     * CALLED FROM:
     *   1. \app\Controller\ApiController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 20-November-2020
     * PM ID: 119818
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getAll($extra_condition = array()) {
        $this->recursive = -1;
        $return_result = $this->find('all',array(
            'fields' => array(
                'OoscVillage.*, OoscVillageDetail.*, OoscBlock.*, OoscBlockDetail.*, OoscDistrict.*, OoscDistrictDetail.*, OoscDiseCode.*'
            ),
            'joins' => array(
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_dise_code_to_villages',
                    'alias' => 'OoscDiseCodeToVillage',
                    'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = OoscDiseCode.odc_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_villages',
                    'alias' => 'OoscVillage',
                    'conditions' => array('OoscVillage.ov_id = OoscDiseCodeToVillage.odctv_village_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_village_details',
                    'alias' => 'OoscVillageDetail',
                    'conditions' => array('OoscVillageDetail.ovd_village_id = OoscDiseCodeToVillage.odctv_village_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_blocks',
                    'alias' => 'OoscBlock',
                    'conditions' => array('OoscBlock.ob_id = OoscDiseCode.odc_block_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_block_details',
                    'alias' => 'OoscBlockDetail',
                    'conditions' => array('OoscBlockDetail.obd_block_id = OoscDiseCode.odc_block_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_districts',
                    'alias' => 'OoscDistrict',
                    'conditions' => array('OoscDistrict.od_id = OoscDiseCode.odc_district_id')
                ),
                array(
                    'type' => 'INNER',
                    'table' => 'oosc_district_details',
                    'alias' => 'OoscDistrictDetail',
                    'conditions' => array('OoscDistrictDetail.odd_district_id = OoscDiseCode.odc_district_id')
                )
            ),
            'conditions' => array(
                $extra_condition,
            ),
        ));
        return $return_result;
    }
    /* End:
     * Function Name: getAll
     * PM ID: 119818
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getSchoolDetailsByDiseCode
     * Purpose: This function will fetch the school details by dise code.
     * RETURN VALUES:
     *   Array of school details.
     * CALLED FROM:
     *   \Controller\SurveyController.php
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 24-November-2020
     * PM ID: 119823
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    public function getSchoolDetailsByDiseCode($diseCode = '', $extra_condition = array()) {
        $return_result = array();
        if($diseCode != '') {
            $return_result = $this->find('all', array(
                    'conditions' => array(
                        'odc_dise_code' => $diseCode,
                        $extra_condition,
                    ),
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getSchoolDetailsByDiseCode
     * PM ID: 119823
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getDiseCodeByCluster
     * Purpose: This function will fetch the school code by the cluster.
     * RETURN VALUES:
     *   Array of school code.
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
    public function getDiseCodeByCluster($clusterId = '', $extra_condition = array()) {
        $return_result = array();
        if($clusterId != '') {
            $return_result = $this->find('all', array(
                    'fields' => array(
                        'odc_dise_code'
                    ),
                    'conditions' => array(
                        'odc_cluster_id' => $clusterId,
                        $extra_condition,
                    ),
                    'group' => array(
                        'odc_id'
                    )
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getDiseCodeByCluster
     * PM ID: 119823
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getDiseCodeByBlock
     * Purpose: This function will fetch the school code by the Block.
     * RETURN VALUES:
     *   Array of school code.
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
    public function getDiseCodeByBlock($blockId = '', $extra_condition = array()) {
        $return_result = array();
        if($blockId != '') {
            $return_result = $this->find('all', array(
                    'fields' => array(
                        'odc_dise_code'
                    ),
                    'conditions' => array(
                        'odc_block_id' => $blockId,
                        $extra_condition,
                    ),
                    'group' => array(
                        'odc_id'
                    )
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getDiseCodeByBlock
     * PM ID: 119823
     */
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: getDiseCodeByDistrict
     * Purpose: This function will fetch the school code by the district.
     * RETURN VALUES:
     *   Array of school code.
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
    public function getDiseCodeByDistrict($districtId = '', $extra_condition = array()) {
        $return_result = array();
        if($districtId != '') {
            $return_result = $this->find('all', array(
                    'fields' => array(
                        'odc_dise_code'
                    ),
                    'conditions' => array(
                        'odc_district_id' => $districtId,
                        $extra_condition,
                    ),
                    'group' => array(
                        'odc_id'
                    )
                )
            );
        }
        return $return_result;
    }
    /* End:
     * Function Name: getDiseCodeByDistrict
     * PM ID: 119823
     */
    
    //Made changes by Arihant Jain on 21-Jan-2021 to handle the multiple users for one school
    public function getFirstSurveyorOfSchoolByDiseCode($dise_code = '') {
        if(isset($dise_code) && !empty($dise_code)){
            $return_user_data = $this->find("first", array(
                    'fields' => array(
                        'OoscDiseCode.odc_dise_code',
                        'OoscDiseCode.odc_school_name',
                        'OoscUser.ou_id',
                        'OoscUser.ou_user_type_id',
                    ),
                    'joins' => array(
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_user_areas',
                            'alias' => 'OoscUserArea',
                            'conditions' => array('OoscUserArea.oua_dise_code_id = OoscDiseCode.odc_id')
                        ),
                        array(
                            'type' => 'INNER',
                            'table' => 'oosc_users',
                            'alias' => 'OoscUser',
                            'conditions' => array('OoscUser.ou_id = OoscUserArea.oua_user_id')
                        )
                    ),
                    'conditions' => array(
                        'OoscDiseCode.odc_dise_code' => $dise_code,
                        'OoscUser.ou_user_type_id' => 8,
                    )
                )
            );
        }
        return $return_user_data;
    } 
    
    //Function to get all assemblies on basis of selected district according to new master mapping.
    //It will fetch the assemblies which are tagged to those schools which have passed district
    public function getAssembliesByDistrictThroughDisecodesDropDown($district_id, $status = '') {
        $this->recursive = -1;
        $assemblies = array();
        if (isset($district_id) && !empty($district_id)) {
            if(isset($status) && $status == '1'){
                $assemblies = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_assembly_id',
                            'OoscAssembly.oa_id',
                            'OoscAssembly.oa_assembly_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_assemblies',
                                'alias' => 'OoscAssembly',
                                'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_district_id' => $district_id,
                            'odc_assembly_id !=' => "''",
                            'odc_assembly_id !=' => NULL,
                            'OoscAssembly.oa_status' => 1
                        ),
                        'group' => array('oa_id'),
                        'order'=> array(
                            'OoscAssembly.oa_assembly_name ASC'
                        )
                    
                    )
                );
            }else{
                $assemblies = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_assembly_id',
                            'OoscAssembly.oa_id',
                            'OoscAssembly.oa_assembly_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_assemblies',
                                'alias' => 'OoscAssembly',
                                'conditions' => array('OoscDiseCode.odc_assembly_id = OoscAssembly.oa_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_district_id' => $district_id,
                            'odc_assembly_id !=' => "''",
                            'odc_assembly_id !=' => NULL
                        ),
                        'group' => array('oa_id'),
                        'order'=> array(
                            'OoscAssembly.oa_assembly_name ASC'
                        )
                    )
                );
            }
            return $assemblies;
        }
        return '';
    }
    
    //Function to get all assemblies on basis of selected district according to new master mapping.
    //It will fetch the assemblies which are tagged to those schools which have passed district
    public function getCDBlocksByDistrictThroughDisecodesDropDown($district_id, $status = '') {
        $this->recursive = -1;
        $cdblocks = array();
        if (isset($district_id) && !empty($district_id)) {
            if(isset($status) && $status == '1'){
                $cdblocks = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_cdblock_id',
                            'OoscCDBlock.ocb_id',
                            'OoscCDBlock.ocb_cdblock_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_cdblocks',
                                'alias' => 'OoscCDBlock',
                                'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCDBlock.ocb_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_district_id' => $district_id,
                            'odc_cdblock_id !=' => "''",
                            'odc_cdblock_id !=' => NULL,
                            'OoscCDBlock.ocb_status' => 1
                        ),
                        'group' => array('ocb_id'),
                        'order'=> array(
                            'OoscCDBlock.ocb_cdblock_name ASC'
                        )
                    
                    )
                );
            }else{
                $cdblocks = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_cdblock_id',
                            'OoscCDBlock.ocb_id',
                            'OoscCDBlock.ocb_cdblock_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_cdblocks',
                                'alias' => 'OoscCDBlock',
                                'conditions' => array('OoscDiseCode.odc_cdblock_id = OoscCDBlock.ocb_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_district_id' => $district_id,
                            'odc_cdblock_id !=' => "''",
                            'odc_cdblock_id !=' => NULL
                        ),
                        'group' => array('ocb_id'),
                        'order'=> array(
                            'OoscCDBlock.ocb_cdblock_name ASC'
                        )
                    )
                );
            }
            return $cdblocks;
        }
        return '';
    }
    
    //Function to get all clusters on basis of selected block according to new master mapping.
    //It will fetch the clusters which are tagged to those schools which have passed block
    public function getClustersByBlockThroughDisecodesDropDown($block_id, $status = '') {
        $this->recursive = -1;
        $clusters = array();
        if (isset($block_id) && !empty($block_id)) {
            if(isset($status) && $status == '1'){
                $clusters = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_cluster_id',
                            'OoscCluster.oc_id',
                            'OoscCluster.oc_cluster_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_clusters',
                                'alias' => 'OoscCluster',
                                'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_block_id' =>  $block_id,
                            'odc_cluster_id !=' => "''",
                            'odc_cluster_id !=' => NULL,
                            'OoscCluster.oc_status' => 1
                        ),
                        'group' => array('oc_id'),
                        'order'=> array(
                            'OoscCluster.oc_cluster_name ASC'
                        )
                    )
                );
            }else{
                $clusters = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_cluster_id',
                            'OoscCluster.oc_id',
                            'OoscCluster.oc_cluster_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_clusters',
                                'alias' => 'OoscCluster',
                                'conditions' => array('OoscDiseCode.odc_cluster_id = OoscCluster.oc_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_block_id' =>  $block_id,
                            'odc_cluster_id !=' => "''",
                            'odc_cluster_id !=' => NULL
                        ),
                        'group' => array('oc_id'),
                        'order'=> array(
                            'OoscCluster.oc_cluster_name ASC'
                        )
                    )
                );
            }
            return $clusters;
        }
        return '';
    }
    
    //Function to get all panchayats on basis of selected block according to new master mapping.
    //It will fetch the panchayats which are tagged to those schools which have passed block
    public function getPanchayatsByBlockThroughDisecodesDropDown($block_id, $status = '') {
        $this->recursive = -1;
        $panchayats = array();
        if (isset($block_id) && !empty($block_id)) {
            if(isset($status) && $status == '1'){
                $panchayats = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_panchayat_id',
                            'OoscPanchayat.op_id',
                            'OoscPanchayat.op_panchayat_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_panchayats',
                                'alias' => 'OoscPanchayat',
                                'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_block_id' =>  $block_id,
                            'odc_panchayat_id !=' => "''",
                            'odc_panchayat_id !=' => NULL,
                            'OoscPanchayat.op_status' => 1
                        ),
                        'group' => array('op_id'),
                        'order'=> array(
                            'OoscPanchayat.op_panchayat_name ASC'
                        )
                    )
                );
            }else{
                $panchayats = $this->find("all", array(
                        'fields' => array(
                            'OoscDiseCode.odc_panchayat_id',
                            'OoscPanchayat.op_id',
                            'OoscPanchayat.op_panchayat_name'
                        ),
                        'joins' => array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_panchayats',
                                'alias' => 'OoscPanchayat',
                                'conditions' => array('OoscDiseCode.odc_panchayat_id = OoscPanchayat.op_id')
                            )
                        ),
                        'conditions' => array(
                            'odc_block_id' =>  $block_id,
                            'odc_panchayat_id !=' => "''",
                            'odc_panchayat_id !=' => NULL
                        ),
                        'group' => array('op_id'),
                        'order'=> array(
                            'OoscPanchayat.op_panchayat_name ASC'
                        )
                    )
                );
            }
            return $panchayats;
        }
        return '';
    }
    
    //Function to get all villages on basis of cluster according to new master mapping.
    //This is for getUserArea API for Cluster user
    public function getVillagesByClusterThroughDisecodes($cluster_id = '') {
        $this->recursive = -1;
        $return_result = array();
        if(isset($cluster_id) && $cluster_id != ''){
            $return_result = $this->find('all',array(
                'fields' => array(
                    'OoscVillage.ov_id, OoscVillageDetail.ovd_village_name as village_name, OoscVillageDetail.ovd_language_id as language_id'
                ),
                'joins' => array(
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_dise_code_to_villages',
                        'alias' => 'OoscDiseCodeToVillage',
                        'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = OoscDiseCode.odc_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_villages',
                        'alias' => 'OoscVillage',
                        'conditions' => array('OoscVillage.ov_id = OoscDiseCodeToVillage.odctv_village_id')
                    ),
                    array(
                        'type' => 'INNER',
                        'table' => 'oosc_village_details',
                        'alias' => 'OoscVillageDetail',
                        'conditions' => array('OoscVillageDetail.ovd_village_id = OoscDiseCodeToVillage.odctv_village_id')
                    )                
                ),
                'conditions' => array(
                    'OoscDiseCode.odc_cluster_id' => $cluster_id
                ),
                'group' => array('OoscVillage.ov_id'),
            ));
        }
        return $return_result;
    }
    
    /*
     * Function to get schools data by village
     * author: Saurav Choudhary
     * task ID: 127610
     * date: 07-Feb-2022
     */
    public function getSchoolsByVillage($village_id, $extra_condition = array()) {
        //to remove default joins
        $this->recursive = -1;
        if (isset($village_id) && !empty($village_id)) {
            $joins = array(
                            array(
                                'type' => 'INNER',
                                'table' => 'oosc_dise_code_to_villages',
                                'alias' => 'OoscDiseCodeToVillage',
                                'conditions' => array('OoscDiseCodeToVillage.odctv_dise_code_id = OoscDiseCode.odc_id')
                            )
                        );
                //Get All Schools by village
                $schools = $this->find("all", array(
                        'fields' => array("OoscDiseCode.odc_id, OoscDiseCode.odc_school_name, OoscDiseCode.odc_dise_code"),
                        'joins' => $joins,
                        'conditions' => array(
                            'odctv_village_id' => (int) $village_id,
                            $extra_condition,
                        ),
                        'group' => array('odc_id'),
                        'order'=> array('odc_school_name ASC')
                    )
                );
            return $schools;
}
        return '';
    }
    
    /*
     * Function to Get Village By an array of village IDs
     * author: Saurav Choudhary
     * task ID: 127610
     * date: 04-Feb-2022
     */
    public function getDiseCodesByIds($id = array(), $status ='') {
        //to remove the default joins
        $this->recursive = -1;
        $conditions = array();
        if(isset($status) && $status !=''){
            $conditions['odc_status'] = (int) $status;
        }
        if (isset($id) && !empty($id)) {
            $conditions['odc_id'] = $id;
        }
        return $this->find('first', array('conditions' => $conditions));
    }
    
}