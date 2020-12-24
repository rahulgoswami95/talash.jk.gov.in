<style>
    .form-control[readonly] {
        cursor: not-allowed;
    }
    .pickadate-accessibility {
        cursor: pointer !important;
    }
</style>
<form name="form_household" id="form_household" class="validateJs" enctype="multipart/form-data" method="post">
    <?php //Added top_div to show the success/error message just before this div. By Akash Roshan On 06-November-2020 PM ID: 119819?>
    <div class="panel panel-default add-campaign-panel" id="top_div">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">
                    <!--Surveyor Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">1</span> Surveyor Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                            <label class="display-block" for="surveyor_name">Name of Surveyor<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" id="surveyor_name" name="surveyor_name" data-rule-mandatory="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_name'] : '';?>"/>
                                    </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                            <label class="display-block" for="surveyor_designation">Surveyor Designation<span class="text-danger"> *</span></label>
                                            <select type="text" class="form-control select" id="surveyor_designation" name="surveyor_designation" data-rule-mandatory="true">
                                                    <option value="">Select Surveyor Designation</option>
                                                    <?php
                                                    if (isset($hh_surveyor_designation) && !empty($hh_surveyor_designation)) {
                                                            foreach ($hh_surveyor_designation as $surveyor_designation) {
                                                                    if (isset($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation']) && $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_designation'] == $surveyor_designation['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="'.$surveyor_designation['OoscDropdownContent']['odrc_id'].'">'.$surveyor_designation['OoscDropdownValue']['odv_value'].'</option>';
                                                                    } else {
                                                                            echo '<option value="'.$surveyor_designation['OoscDropdownContent']['odrc_id'].'">'.$surveyor_designation['OoscDropdownValue']['odv_value'].'</option>';
                                                                    }
                                                            }
                                                    }
                                                    ?>
                                            </select>
                                    </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                            <label class="display-block" for="surveyor_mobile">Surveyor Mobile</label>
                                            <input type="number" class="form-control" id="surveyor_mobile" name="surveyor_mobile" data-rule-notRequiredMobile="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile']) ? $survey_details['OoscHouseholdTempDetail']['ohd_surveyor_mobile'] : '';?>"/>
                                    </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">
                    <?php
                    //BOC: Added date picker scripts to show in the migration fields. By Akash Roshan On 11-November-2020 PM ID: 119819
                    echo $this->Html->script(array(
                                    'Plugins/pickers/anytime.min.js',
                                    'pages/picker_date.js',
                                    'Plugins/pickers/pickadate/picker.js',
                                    'Plugins/pickers/pickadate/picker.date.js',
                                    'picker_date.js',
                                    'Plugins/pickers/pickadate/picker.time.js',
                                    ));
                    //EOC: Added date picker scripts to show in the migration fields. By Akash Roshan On 11-November-2020 PM ID: 119819
                    ?>                    
                    <!--School Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">2</span> Area Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                //BOC: District
                                $district_options = array(''=>'Select District');
                                if (isset($district_details) && is_array($district_details)) {
                                    foreach ($district_details as $district) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_district_id'])) {
                                            if ($district['OoscDistrict']['od_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_district_id']) {
                                                $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                                            }
                                        } else {
                                            $district_options[$district['OoscDistrict']['od_id']] = $district['OoscDistrict']['od_district_name'];
                                        }
                                    }
                                }
                                $disable_district_id_array = array();
                                if(!isset($survey_details)) {
                                    //District Disable attribute.
                                    if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                                        //Disabled all the district except the district of surveyor and planning officer.
                                        if(in_array($user_type_id, array('3', '4', '5', '6', '7', '8'))) {
                                            foreach($district_options as $id => $value) {
                                                if($id != $userAreaDetails[0]['OoscUserArea']['oua_district_id']) {
                                                    $disable_district_id_array[] =  $id;
                                                }
                                            }
                                        }
                                    }
                                }
                                
                                echo $this->Form->input('district', array(
                                        'options' => $district_options,
                                        'class'=>'form-control select',
                                        'id' => 'district',
                                        'disabled' => $disable_district_id_array,
                                        'label' => array(
                                            'text' => 'District <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_district_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_district_id'] : '',
                                        'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_district_id']) ? 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\', false, false, \'\', 0)' : '',
                                    )
                                );
                                //EOC: District
                                ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                //BOC: Block
                                $block_options = array(''=>'Select Block');
                                if (isset($block_details) && is_array($block_details)) {
                                    foreach ($block_details as $block) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id'])) {
                                            if ($block['OoscBlock']['ob_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_block_id']) {
                                                $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                                            }
                                        } else {
                                            $block_options[$block['OoscBlock']['ob_id']] = $block['OoscBlock']['ob_block_name'];
                                        }
                                    }
                                }
                                //Block Disable attribute for all except the district officer.
                                $disable_block_id_array = array();
                                if(!isset($survey_details)) {
                                    if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                                        //Disabled all the district except the district of surveyor and planning officer.
                                        if(in_array($user_type_id, array('4', '5', '6', '7', '8'))) {
                                            foreach($block_options as $id => $value) {
                                                if($id != $userAreaDetails[0]['OoscUserArea']['oua_block_id']) {
                                                    $disable_block_id_array[] =  $id;
                                                }
                                            }
                                        }
                                    }
                                }
                                echo $this->Form->input('block', array(
                                        'options' => $block_options,
                                        'class'=>'form-control select',
                                        'id' => 'block',
                                        'disabled' => $disable_block_id_array,
                                        'label' => array(
                                            'text' => 'Block <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //Made changes to populate only sub area details only changing parent area. By Akash Roshan On 11-November-2020 PM ID: 119819
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_block_id'] : '',
                                        'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) ? 'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\')' : '',
                                    )
                                );
                                //EOC: Block
                                ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                // Cluster
                                $cluster_options = array(''=>'Select Cluster');
                                if (isset($cluster_details) && is_array($cluster_details)) {
                                    foreach ($cluster_details as $cluster) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id'])) {
                                            if ($cluster['OoscCluster']['oc_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) {
                                                $cluster_options[$cluster['OoscCluster']['oc_id']] = $cluster['OoscCluster']['oc_cluster_name'];
                                            }
                                        } else {
                                            $cluster_options[$cluster['OoscCluster']['oc_id']] = $cluster['OoscCluster']['oc_cluster_name'];
                                        }
                                    }
                                }
                                //Cluster Disable attribute for all except the district and block officer.
                                $disable_cluster_id_array = array();
                                if(!isset($survey_details)) {
                                    if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                                        //Disabled all the district except the district of surveyor and planning officer.
                                        if(in_array($user_type_id, array('5', '6', '7', '8'))) {
                                            foreach($cluster_options as $id => $value) {
                                                if($id != $userAreaDetails[0]['OoscUserArea']['oua_cluster_id']) {
                                                    $disable_cluster_id_array[] =  $id;
                                                }
                                            }
                                        }
                                    }
                                }
                                echo $this->Form->input('cluster', array(
                                        'options' => $cluster_options,
                                        'class'=>'form-control select',
                                        'id' => 'cluster',
                                        'disabled' => $disable_cluster_id_array,
                                        'label' => array(
                                            'text' => 'Cluster <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        //Made changes to populate only sub area details only changing parent area. By Akash Roshan On 11-November-2020 PM ID: 119819
                                        'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) ? 'get_panchayats_by_cluster(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByCluster")).'\', this.value, \'panchayat\', false, false, \'\', 0)' : '',
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_cluster_id'] : '',
                                    )
                                );
                                ?>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                // Panchayat
                                $panchayat_options = array(''=>'Select Gram Panchayat');
                                if (isset($panchayat_details) && is_array($panchayat_details)) {
                                    foreach ($panchayat_details as $panchayat) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id'])) {
                                            if ($panchayat['OoscPanchayat']['op_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) {
                                                $panchayat_options[$panchayat['OoscPanchayat']['op_id']] = $panchayat['OoscPanchayat']['op_panchayat_name'];
                                            }
                                        } else {
                                            $panchayat_options[$panchayat['OoscPanchayat']['op_id']] = $panchayat['OoscPanchayat']['op_panchayat_name'];
                                        }
                                    }
                                }
                                
                                
		                //Enabling panchayat for all the planner and surveyor.
                                $disable_panchayat_id_array = array();
                                if(!isset($survey_details)) {
                                    if(isset($user_type_id) && isset($userAreaDetails) && count($userAreaDetails) > 0) {
                                        //Disabled all the district except the district of surveyor and planning officer.
                                        if(in_array($user_type_id, array('7', '8'))) {
                                            foreach($panchayat_options as $id => $value) {
                                                if($id != $userAreaDetails[0]['OoscUserArea']['oua_panchayat_id']) {
                                                    $disable_panchayat_id_array[] =  $id;
                                                }
                                            }
                                        }
                                    }
                                }
                                
                                //Passing the mapped villages to the school of the surveyor and planning officer. So that it will fetch only those villages under panchayat.
                                $user_mapped_village_string = '';
                                if(isset($user_type_id) && in_array($user_type_id, array('7', '8')) && isset($user_mapped_village_array) && count($user_mapped_village_array) > 0) {
                                    $user_mapped_village_string = implode(',', $user_mapped_village_array);
                                }
                                echo $this->Form->input('panchayat', array(
                                        'options' => $panchayat_options,
                                        'class'=>'form-control select',
                                        'id' => 'panchayat',
                                        'disabled' => $disable_panchayat_id_array,
                                        'label' => array(
                                            'text' => 'Gram Panchayat/Municipality <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id'] : 0,
                                        'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) ? 'get_villages_by_panchayat(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByPanchayat", $user_mapped_village_string)).'\', this.value, \'village\', false, false, \'\', 0)' : '',
                                    )
                                );
                                ?>
                                
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                //BOC: Village
                                $village_options = array(''=>'Select Village');
                                if (isset($village_details) && is_array($village_details)) {
                                    foreach ($village_details as $village) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_village_id'])) {
                                            if ($village['OoscVillage']['ov_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_village_id']) {
                                                $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
                                            }
                                        } else {
                                            $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
                                        }
                                    }
                                }
                                echo $this->Form->input('village', array(
                                        'options' => $village_options,
                                        'class'=>'form-control select',
                                        'id' => 'village',
                                        'label' => array(
                                            'text' => 'Village/Ward <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_village_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_village_id'] : '',
                                        'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_village_id']) ? 'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\')' : '',
                                    )
                                );
                                //EOC: Village
                                ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                // Habitation
                                $habitation_options = array(''=>'Select Habitation');
                                if (isset($habitation_details) && is_array($habitation_details)) {
                                    foreach ($habitation_details as $habitation) {
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id'])) {
                                            if ($habitation['OoscHabitation']['oh_id'] == $survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) {
                                                $habitation_options[$habitation['OoscHabitation']['oh_id']] = $habitation['OoscHabitation']['oh_habitation_name'];
                                            }
                                        } else {
                                            $habitation_options[$habitation['OoscHabitation']['oh_id']] = $habitation['OoscHabitation']['oh_habitation_name'];
                                        }
                                    }
                                }
                                echo $this->Form->input('habitation', array(
                                        'options' => $habitation_options,
                                        'class'=>'form-control select',
                                        'id' => 'habitation',
                                        'label' => array(
                                            'text' => 'Habitation <span class="text-danger">*</span>',
                                            'class' => 'display-block'
                                        ),
                                        'div' => array('class' => 'form-group'),
                                        'data-rule-mandatory' => 'true',
                                        'value' => isset($survey_details['OoscHouseholdTempDetail']['ohd_habitation_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_habitation_id'] : ''
                                    )
                                );
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php //BOC: Added the school code to select while survey. By Akash On 26-Nov-2020?>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="school_code">U-DISE code of school<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" id="school_code" name="school_code" data-rule-mandatory="true" value="<?php echo isset($school_code) && !empty($school_code) ? $school_code : '';?>"/>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="school_name">Name of School/center/institution where child took admission<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="school_name" name="school_name" data-rule-mandatory="true" value="<?php echo isset($school_name) && !empty($school_name) ? $school_name : '';?>"/>
                            </div>
                        </div>
                    </div>
                    <?php //EOC: Added the school code to select while survey. By Akash On 26-Nov-2020?>
                </div>
            </div>
        </div>
    </div>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">					
                    <!--Household Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">3</span> Household Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="household_no">Household No.<span class="text-danger"> *</span></label>
                                <!--household_no-->
                                <input type="text" class="form-control semi_small_fields" name="main_household_code_1" data-rule-requiredMin1Max3="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_code'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_household_code']; } ?>"/>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="household_head_name">Name of Head of Household<span class="text-danger"> *</span></label>
                                <!--household_head_name-->
                                <input type="text" class="form-control" name="household_head_1" data-rule-requiredMin2Max555="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_head'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_household_head']; } ?>" />
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-12">
                                <div class="form-group">
                                        <label class="display-block" for="household_mobile1_1">Household Mobile 1</label>
                                        <input type="number" class="form-control" id="household_mobile1_1" name="household_mobile1_1" data-rule-notRequiredMobile="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1'] : '';?>"/>
                                </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-2 col-sm-12">
                                <div class="form-group">
                                        <label class="display-block" for="household_mobile2_1">Household Mobile 2</label>
                                        <input type="number" class="form-control" id="household_mobile2_1" name="household_mobile2_1" data-rule-notRequiredMobile="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2'] : '';?>"/>
                                </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="gender_head">Gender of Family Head<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="2" <?php 
                                            //BOC: Made changes to select the value for persistant. And if not found then by default selecting 'Female'. By Akash Roshan On 11-November-2020 PM ID: 119819
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_gender'])) {
                                                if($survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '2') {
                                                    echo 'checked';
                                                }
                                            } else {
                                                echo 'checked';
                                            }
                                            //EOC: Made changes to select the value for persistant. And if not found then by default selecting 'Female'. By Akash Roshan On 11-November-2020 PM ID: 119819
                                           ?>>
                                    Female
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '1') { echo 'checked'; } ?>>
                                    Male
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="3" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '3') { echo 'checked'; } ?>>
                                    Transgender
                                </label>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="marital_status">Marital Status<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="marital_status" name="marital_status_1" data-rule-mandatory="true">
                                    <option value="">Select Marital Status</option>
                                    <?php
                                    if (isset($hh_marital_status) && !empty($hh_marital_status)) {
                                        foreach ($hh_marital_status as $marital_status) {
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_marital_status']) && $survey_details['OoscHouseholdTempDetail']['ohd_marital_status'] == $marital_status['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="'.$marital_status['OoscDropdownContent']['odrc_id'].'">'.$marital_status['OoscDropdownValue']['odv_value'].'</option>';
                                            } else {
                                                echo '<option value="'.$marital_status['OoscDropdownContent']['odrc_id'].'">'.$marital_status['OoscDropdownValue']['odv_value'].'</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="religion">Religion<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="religion" name="religion_1" data-rule-mandatory="true">
                                    <option value="">Select Religion</option>
                                    <?php
                                    if (isset($hh_religion) && !empty($hh_religion)) {
                                        foreach ($hh_religion as $religion) {
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_religion']) && $survey_details['OoscHouseholdTempDetail']['ohd_religion'] == $religion['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="'.$religion['OoscDropdownContent']['odrc_id'].'">'.$religion['OoscDropdownValue']['odv_value'].'</option>';
                                            } else {
                                                echo '<option value="'.$religion['OoscDropdownContent']['odrc_id'].'">'.$religion['OoscDropdownValue']['odv_value'].'</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                    </div>  

                    <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="social_category">Social Category<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="social_category" name="social_group_1" data-rule-mandatory="true">
                                    <option value="">Select Social Category</option>
                                    <?php
                                    if (isset($hh_social_group) && !empty($hh_social_group)) {
                                        foreach ($hh_social_group as $social_group) {
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_social_group']) && $survey_details['OoscHouseholdTempDetail']['ohd_social_group'] == $social_group['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="'.$social_group['OoscDropdownContent']['odrc_id'].'">'.$social_group['OoscDropdownValue']['odv_value'].'</option>';
                                            } else {
                                                echo '<option value="'.$social_group['OoscDropdownContent']['odrc_id'].'">'.$social_group['OoscDropdownValue']['odv_value'].'</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="main_occupation">Main Occupation<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="main_occupation" name="main_occupation_1" data-rule-mandatory="true">
                                    <option value="">Select Main Occupation</option>
                                    <?php
                                    if (isset($hh_main_occupation) && !empty($hh_main_occupation)) {
                                        foreach ($hh_main_occupation as $main_occupation) {
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_main_occupation']) && $survey_details['OoscHouseholdTempDetail']['ohd_main_occupation'] == $main_occupation['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="'.$main_occupation['OoscDropdownContent']['odrc_id'].'">'.$main_occupation['OoscDropdownValue']['odv_value'].'</option>';
                                            } else {
                                                echo '<option value="'.$main_occupation['OoscDropdownContent']['odrc_id'].'">'.$main_occupation['OoscDropdownValue']['odv_value'].'</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="is_in_bpl_1">BPL Status<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="is_in_bpl_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'] == '1') { echo 'checked'; } else if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'])) { echo 'checked'; } ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="is_in_bpl_1" value="2" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_in_bpl'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">

                    <!--Code commented by Arihant Jain as not needed in OOSC Gujarat - on 15-Dec-2020-->
                    <!--<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">4</span> Family Details <small class="display-block">Fill up the fields given below</small></h5>
					
					<div class="row">
						<div class="table-responsive col-lg-12 col-md-12 col-sm-12">
							<div class="form-group">
								<label class="display-block" for="oosc_children">Population, enrollment and OoSC children of age group of 3-18 years </label>
								<label id="oosc-error" class="error" for="oosc"></label>
								<table id="household_table" class="table table-bordered table-responsive" style="width:1500px;">
									<thead>
										<tr>
											<th rowspan="2" valign="top">Age</th>
											<th colspan="3" style="text-align:center">Population</th>
											<th colspan="3" style="text-align:center">Enrollment of children in Govt. and Govt. Added School/Anganwari</th>
											<th colspan="3" style="text-align:center">Enrollment of children in Private Recognised / Affiliated School</th>
											<th colspan="3" style="text-align:center">Enrollment of children in Non Recognised / Non Affiliated School / Madersa or any schol</th>
											<th colspan="3" style="text-align:center">No. of out - of school children (Never Enrolled)</th>
											<th colspan="3" style="text-align:center">No. of out - of school children (Dropped Out)</th>
											<th colspan="3" style="text-align:center">No. of Total out - of school children (Never Enrolled & Dropped Out)</th>
										</tr>
										<tr>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
											<th>Boys</th>
											<th>Girls</th>
											<th>Total</th>
										</tr>
									</thead>
									<tbody>
										<tr id="clone">
											<td>3-5+</td>
											
											<td>
												<input type="text" class="form-control" id="population_boys_35" name="population_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="population_girls_35" name="population_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_35" name="population_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="govt_boys_35" name="govt_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="govt_girls_35" name="govt_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_35" name="govt_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="pvt_boys_35" name="pvt_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="pvt_girls_35" name="pvt_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_35" name="pvt_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="non_boys_35" name="non_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="non_girls_35" name="non_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_35" name="non_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="oosc_boys_35" name="oosc_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="oosc_girls_35" name="oosc_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_35" name="oosc_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="drop_boys_35" name="drop_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="drop_girls_35" name="drop_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_35" name="drop_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_35" name="total_oosc_boys_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_35" name="total_oosc_girls_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_35" name="total_oosc_total_35_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
										
										<tr id="clone">
											<td>6-10+</td>
											
											<td>
												<input type="text" class="form-control" id="population_boys_610" name="population_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="population_girls_610" name="population_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_610" name="population_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="govt_boys_610" name="govt_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="govt_girls_610" name="govt_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_610" name="govt_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="pvt_boys_610" name="pvt_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="pvt_girls_610" name="pvt_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_610" name="pvt_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="non_boys_610" name="non_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="non_girls_610" name="non_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_610" name="non_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="oosc_boys_610" name="oosc_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="oosc_girls_610" name="oosc_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_610" name="oosc_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="drop_boys_610" name="drop_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="drop_girls_610" name="drop_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_610" name="drop_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_610" name="total_oosc_boys_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_610" name="total_oosc_girls_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_610" name="total_oosc_total_610_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
										
										<tr id="clone">
											<td>11-13+</td>
											
											<td>
												<input type="text" class="form-control" id="population_boys_1113" name="population_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="population_girls_1113" name="population_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_1113" name="population_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="govt_boys_1113" name="govt_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="govt_girls_1113" name="govt_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_1113" name="govt_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="pvt_boys_1113" name="pvt_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="pvt_girls_1113" name="pvt_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_1113" name="pvt_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="non_boys_1113" name="non_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="non_girls_1113" name="non_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_1113" name="non_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="oosc_boys_1113" name="oosc_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="oosc_girls_1113" name="oosc_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_1113" name="oosc_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="drop_boys_1113" name="drop_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="drop_girls_1113" name="drop_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_1113" name="drop_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_1113" name="total_oosc_boys_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_1113" name="total_oosc_girls_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_1113" name="total_oosc_total_1113_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
										
										<tr id="clone">
											<td>14-15+</td>
											
											<td>
												<input type="text" class="form-control" id="population_boys_1415" name="population_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="population_girls_1415" name="population_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_1415" name="population_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="govt_boys_1415" name="govt_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="govt_girls_1415" name="govt_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_1415" name="govt_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="pvt_boys_1415" name="pvt_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="pvt_girls_1415" name="pvt_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_1415" name="pvt_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="non_boys_1415" name="non_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="non_girls_1415" name="non_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_1415" name="non_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="oosc_boys_1415" name="oosc_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="oosc_girls_1415" name="oosc_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_1415" name="oosc_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="drop_boys_1415" name="drop_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="drop_girls_1415" name="drop_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_1415" name="drop_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_1415" name="total_oosc_boys_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_1415" name="total_oosc_girls_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_1415" name="total_oosc_total_1415_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
										
										<tr id="clone">
											<td>16-17+</td>
											
											<td>
												<input type="text" class="form-control" id="population_boys_1617" name="population_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="population_girls_1617" name="population_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_1617" name="population_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="govt_boys_1617" name="govt_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="govt_girls_1617" name="govt_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_1617" name="govt_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="pvt_boys_1617" name="pvt_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="pvt_girls_1617" name="pvt_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_1617" name="pvt_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="non_boys_1617" name="non_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="non_girls_1617" name="non_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_1617" name="non_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="oosc_boys_1617" name="oosc_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="oosc_girls_1617" name="oosc_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_1617" name="oosc_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input type="text" class="form-control" id="drop_boys_1617" name="drop_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input type="text" class="form-control" id="drop_girls_1617" name="drop_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_1617" name="drop_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_1617" name="total_oosc_boys_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_1617" name="total_oosc_girls_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_1617" name="total_oosc_total_1617_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
										
										<tr id="clone">
											<td>Total</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="population_boys_total" name="population_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_girls_total" name="population_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="population_total_total" name="population_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_population_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_population_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_boys_total" name="govt_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_girls_total" name="govt_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="govt_total_total" name="govt_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_govt_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_govt_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_boys_total" name="pvt_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_girls_total" name="pvt_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="pvt_total_total" name="pvt_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="non_boys_total" name="non_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_girls_total" name="non_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="non_total_total" name="non_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_non_affiliated_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_non_affiliated_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_boys_total" name="oosc_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_girls_total" name="oosc_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="oosc_total_total" name="oosc_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_boys_total" name="drop_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_girls_total" name="drop_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="drop_total_total" name="drop_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_boys_total" name="total_oosc_boys_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_girls_total" name="total_oosc_girls_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
											<td>
												<input disabled="true" type="text" class="form-control" id="total_oosc_total_total" name="total_oosc_total_total_1" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_boys'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_never_enrolled_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_3_5_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_6_10_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_11_13_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_14_15_dropped_out_girls'] + $survey_details['OoscHouseholdTempDetail']['ohd_16_17_dropped_out_girls']; } ?>" data-rule-digit="true" />
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>-->
                    
                    <!--Family Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">4</span> Family Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="table-responsive col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <table id="household_table" class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th colspan="3" style="text-align:center">Number of family members <span class="text-danger">*</span></th>
                                        </tr>
                                        <tr>
                                            <th>Male</th>
                                            <th>Female</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="clone">
                                            <td>
                                                <input type="text" class="form-control semi_small_fields" name="total_male_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_male_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_male_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields" name="total_female_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_female_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_female_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields" readonly name="total_members_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_total_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_total_members']; } else { echo 0;} ?>"/>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-20">
                        <div class="table-responsive col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <table id="household_table" class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th colspan="5" style="text-align:center">Number of family members by age group</th>
                                        </tr>
                                        <tr>
                                            <th>0-2 years</th>
                                            <th>3-5 years</th>
                                            <th>6-13 years</th>
                                            <th>14-18 years</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="clone">
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="0_2_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="3_5_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="6_13_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="14_18_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <?php
                                                //Calcualting total childrens.
                                                $total_children = $zt = $tf = $st = $fe = 0;
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'] > 0) {
                                                    $zt = (int)$survey_details['OoscHouseholdTempDetail']['ohd_0_2_yr_members'];
                                                }
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] > 0) {
                                                    $tf = (int)$survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'];
                                                }
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'] > 0) {
                                                    $st = (int)$survey_details['OoscHouseholdTempDetail']['ohd_6_13_yr_members'];
                                                }
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'] > 0) {
                                                    $fe = (int)$survey_details['OoscHouseholdTempDetail']['ohd_14_18_yr_members'];
                                                }
                                                $total_children = $zt + $tf + $st + $fe;
                                                ?>
                                                <input disabled="true" type="text" class="form-control" id="family_total_by_age" name="family_total_by_age" value="<?php echo $total_children;?>" data-rule-digit="true" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step parent-migration-category-block">
                
                    <!--Code commented by Arihant Jain as not needed in OOSC Gujarat - on 15-Dec-2020-->
                    <!--<h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">5</span> Migration Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="is_migrated">10-Is Migrated ?<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="is_migrated_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] == '1') { echo 'checked'; } else if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'])) { echo 'checked'; } ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="is_migrated_1" value="2" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
                    </div>-->
                    
                    <!--Family Migration Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">5</span> Migration Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="seasonal_migration">Seasonal Migration Category<span class="text-danger"> *</span></label>
                                <select type="text" class="form-control select" id="seasonal_migration" name="seasonal_migration_1" data-rule-mandatory="true" onchange="migration_category_change(this);">
                                    <option value="">Select Migration Category</option>
                                    <?php
                                    if (isset($hh_migration_categories) && !empty($hh_migration_categories)) {
                                        foreach ($hh_migration_categories as $migration_categories) {    
                                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == $migration_categories['OoscDropdownContent']['odrc_id']) {
                                                echo '<option selected value="'.$migration_categories['OoscDropdownContent']['odrc_id'].'">'.$migration_categories['OoscDropdownValue']['odv_value'].'</option>';
                                            } else {
                                                echo '<option value="'.$migration_categories['OoscDropdownContent']['odrc_id'].'">'.$migration_categories['OoscDropdownValue']['odv_value'].'</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="out-migration-category-dependent-div <?php if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '120') echo 'hide';?>">
                        <h6 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Out Migration Details </h6>
                        <?php
                        //BOC: Making disable all the dependent field in case of in-migration selection.
                        $out_migartion_category_dependent = "";
                        $out_migartion_class_dependent = "migration-inputs-enable";//It will help in fetching value for the validation as both in and out migration have same name in fields names.
                        if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '120') {
                            $out_migartion_category_dependent = "disabled";
                            $out_migartion_class_dependent = "";
                        }
                        //EOC: Making disable all the dependent field in case of in-migration selection.
                        ?>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_migrated">When did family migrated from the native place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control pickadate-accessibility <?php echo $out_migartion_class_dependent;?>" data-rule-mandatory="true" style="cursor: pointer;" name="when_migrated_1" value="<?php 
                                        //BOC: Showing value of when-migrated in edit-case of "Out-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '120') { 
                                            echo date("M-Y", strtotime($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']));
                                        }
                                        //EOC: Showing value of when-migrated in edit-case of "Out-migration"
                                        ?>"
                                        <?php echo $out_migartion_category_dependent;?>
                                    />
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_return">When family will return from the migrated place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control pickadate-accessibility <?php echo $out_migartion_class_dependent;?>" data-rule-mandatory="true" style="cursor: pointer;" name="when_return_1" value="<?php
                                        //BOC: Showing value of when-return in edit-case of "Out-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '120') { 
                                            echo date("M-Y", strtotime($survey_details['OoscHouseholdTempDetail']['ohd_when_return']));
                                        } 
                                        //EOC: Showing value of when-return in edit-case of "Out-migration"
                                        ?>"
                                        <?php echo $out_migartion_category_dependent;?>
                                    />
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="where_migrated">Where did family migrated ?<span class="text-danger"> *</span></label>
                                    <?php
                                    //We will allow user to select the migration state only if "Where did you come from" is selected for "Outside the State".
                                    $migaration_state_dependent = 'disabled';
                                    if(empty($out_migartion_category_dependent) && (!isset($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) || $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] == '29')) {
                                        $migaration_state_dependent = '';
                                    }
                                    ?>
                                    <select type="text" class="form-control select <?php echo $out_migartion_class_dependent;?>" name="where_migrated_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent;?>>
                                        <option value="">Select</option>
                                        <?php
                                        if (isset($hh_where_migrated) && !empty($hh_where_migrated)) {
                                            foreach ($hh_where_migrated as $where_migrated) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] == $where_migrated['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$where_migrated['OoscDropdownContent']['odrc_id'].'">'.$where_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$where_migrated['OoscDropdownContent']['odrc_id'].'">'.$where_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>

                        </div>

                        <div class="row">						
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="state">Name of the state/UT from where family migrated ?<span class="text-danger"> *</span></label>
                                    <select type="text" class="form-control select <?php echo $out_migartion_class_dependent;?>" name="state_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent; echo $migaration_state_dependent;?>>
                                        <option value="">Select State</option>
                                        <?php
                                        if (isset($hh_states) && !empty($hh_states)) {
                                            foreach ($hh_states as $state) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) && $survey_details['OoscHouseholdTempDetail']['ohd_outside_state'] == $state['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$state['OoscDropdownContent']['odrc_id'].'">'.$state['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$state['OoscDropdownContent']['odrc_id'].'">'.$state['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="who_migrated">Who migrated with the family ?<span class="text-danger"> *</span></label>
                                    <select type="text" class="form-control select <?php echo $out_migartion_class_dependent;?>" id="who_migrated" name="who_migrated_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent;?>>
                                        <option value="">Select Who Migrated</option>
                                        <?php
                                        if (isset($hh_who_migrated) && !empty($hh_who_migrated)) {
                                            foreach ($hh_who_migrated as $who_migrated) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_who_migrated'] == $who_migrated['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$who_migrated['OoscDropdownContent']['odrc_id'].'">'.$who_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$who_migrated['OoscDropdownContent']['odrc_id'].'">'.$who_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>	
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="in-migration-category-dependent-div <?php if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '121') echo 'hide';?>">
                        <h6 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">In Migration Details </h6>
                        <?php
                        //BOC: Making disable all the dependent field in case of in-migration selection.
                        $in_migartion_category_dependent = "";
                        $in_migartion_class_dependent = "migration-inputs-enable";//It will help in fetching value for the validation as both in and out migration have same name in fields names.
                        if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '121') {
                            $in_migartion_category_dependent = "disabled";
                            $in_migartion_class_dependent = "";
                        }
                        //EOC: Making disable all the dependent field in case of in-migration selection.
                        ?>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_migrated">When did you migrated from your native place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control pickadate-accessibility <?php echo $in_migartion_class_dependent;?>" data-rule-mandatory="true" name="when_migrated_1" value="<?php
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '121') { 
                                            echo date("M-Y", strtotime($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']));
                                        } 
                                        //EOC: Showing value of when-migrated in edit-case of "In-migration"
                                        ?>"
                                        <?php echo $in_migartion_category_dependent;?>
                                    />
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_return">When will you return to your native place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control pickadate-accessibility <?php echo $in_migartion_class_dependent;?>" data-rule-mandatory="true" style="cursor: pointer;" name="when_return_1" value="<?php
                                        //BOC: Showing value of when-return in edit-case of "In-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '121') { 
                                            echo date("M-Y", strtotime($survey_details['OoscHouseholdTempDetail']['ohd_when_return']));
                                        } 
                                        //EOC: Showing value of when-return in edit-case of "In-migration"
                                        ?>"
                                        <?php echo $in_migartion_category_dependent;?>
                                    />
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="where_migrated">Where did you come from ?<span class="text-danger"> *</span></label>
                                    <?php
                                    //We will allow user to select the migration state only if "Where did you come from" is selected for "Outside the State".
                                    $migaration_state_dependent = 'disabled';
                                    if(empty($in_migartion_category_dependent) && (!isset($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) || $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] == '29')) {
                                        $migaration_state_dependent = '';
                                    }
                                    ?>
                                    <select type="text" class="form-control select <?php echo $in_migartion_class_dependent;?>" name="where_migrated_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent;?>>
                                        <option value="">Select</option>
                                        <?php
                                        if (isset($hh_where_migrated) && !empty($hh_where_migrated)) {
                                            foreach ($hh_where_migrated as $where_migrated) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_where_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_where_migrated'] == $where_migrated['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$where_migrated['OoscDropdownContent']['odrc_id'].'">'.$where_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$where_migrated['OoscDropdownContent']['odrc_id'].'">'.$where_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">						
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="state">Name of the state/UT from where did you come ? <span class="text-danger"> *</span></label>
                                    <select type="text" class="form-control select <?php echo $in_migartion_class_dependent;?>" name="state_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent; echo $migaration_state_dependent;?>>
                                        <option value="">Select State</option>
                                        <?php
                                        if (isset($hh_states) && !empty($hh_states)) {
                                            foreach ($hh_states as $state) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_outside_state']) && $survey_details['OoscHouseholdTempDetail']['ohd_outside_state'] == $state['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$state['OoscDropdownContent']['odrc_id'].'">'.$state['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$state['OoscDropdownContent']['odrc_id'].'">'.$state['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="who_migrated">Who did migrate with you ?<span class="text-danger"> *</span></label>
                                    <select type="text" class="form-control select <?php echo $in_migartion_class_dependent;?>" name="who_migrated_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent;?>>
                                        <option value="">Select Who Migrated</option>
                                        <?php
                                        if (isset($hh_who_migrated) && !empty($hh_who_migrated)) {
                                            foreach ($hh_who_migrated as $who_migrated) {
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_who_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_who_migrated'] == $who_migrated['OoscDropdownContent']['odrc_id']) {
                                                    echo '<option selected value="'.$who_migrated['OoscDropdownContent']['odrc_id'].'">'.$who_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                } else {
                                                    echo '<option value="'.$who_migrated['OoscDropdownContent']['odrc_id'].'">'.$who_migrated['OoscDropdownValue']['odv_value'].'</option>';
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12 mt-20 mb-20 text-center">
                            <?php 
                            if (isset($survey_details['OoscHouseholdTempDetail']['ohd_id'])) {
                                echo '<input type="hidden" name="survey_id" id="survey_id" value="'.$survey_details['OoscHouseholdTempDetail']['ohd_id'].'" />';
                            } else {
                                echo '<input type="hidden" name="survey_id" id="survey_id" value="" />';
                            }
                            ?>
                            <?php
                            echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'householdList'), array('class' => 'btn btn-default mr-10'));
                            ?>
                            <input type="hidden" name="current_index" id="current_index" value="1" />
                            <input type="hidden" name="approval_status" id="approval_status" value="<?php echo $new_approval_status;?>" />
                            <input type="button" class="btn btn-success mr-10" name="saveAndAddChildren" value="Save and Add Children" onclick="saveHouseholdInformation(this.name)"/>
                            <input type="button" class="btn btn-success" name="saveAndFininsh" value="Save and Finish" onclick="saveHouseholdInformation(this.name)" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

    
<style>
/*    .picker__table {
        display: none;
    }*/
</style>
<script>
    // Accessibility labels
    if ($('.pickadate-accessibility').length > 0) {
        $('.pickadate-accessibility').pickadate({
            labelMonthNext: 'Go to the next month',
            labelMonthPrev: 'Go to the previous month',
            labelMonthSelect: 'Pick a month from the dropdown',
            labelYearSelect: 'Pick a year from the dropdown',
            selectMonths: true,
            selectYears: true,
            format: "mmm-yyyy",
            changeMonth: true,
            changeYear: true,
            showButtonPanel: true,
//            min: [2001,6,01],
//            max: [2020,12,31]
        });
    }
    
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: migration_category_change
     * Purpose: This function is responsible to enable/disbel the "Out Migration Details" and "In Migration Details" depending upon the selected value of "Seasonal Migration Category".
     * PARAMETERS:
     *  1. ele - object of element.
     * RETURN VALUES:
     *   N/A
     * CALLED FROM:
     *   1. \View\Survey\add_household.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 06-November-2020
     * PM ID: 119819
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    function migration_category_change(ele) {
        var migration_category = $(ele).val();
        if(migration_category == '121')//2-In-migration
        {
            $(ele).parents('.parent-migration-category-block').find('.out-migration-category-dependent-div').addClass('hide');
            $(ele).parents('.parent-migration-category-block').find('.in-migration-category-dependent-div').removeClass('hide');
            $('.in-migration-category-dependent-div :input').prop("disabled", false);
            $('.out-migration-category-dependent-div :input').prop("disabled", true);
            $('.in-migration-category-dependent-div :input').addClass('migration-inputs-enable');
            $('.out-migration-category-dependent-div :input').removeClass('migration-inputs-enable');
        } 
        else  if(migration_category == '120')//1-Out-migration
        {
            $(ele).parents('.parent-migration-category-block').find('.out-migration-category-dependent-div').removeClass('hide');
            $(ele).parents('.parent-migration-category-block').find('.in-migration-category-dependent-div').addClass('hide');
            $('.in-migration-category-dependent-div :input').prop("disabled", true);
            $('.out-migration-category-dependent-div :input').prop("disabled", false);
            $('.in-migration-category-dependent-div :input').removeClass('migration-inputs-enable');
            $('.out-migration-category-dependent-div :input').addClass('migration-inputs-enable');
        } 
        else //3-No migration
        {
            $(ele).parents('.parent-migration-category-block').find('.out-migration-category-dependent-div').addClass('hide');
            $(ele).parents('.parent-migration-category-block').find('.in-migration-category-dependent-div').addClass('hide');
            $('.in-migration-category-dependent-div :input').prop("disabled", true);
            $('.out-migration-category-dependent-div :input').prop("disabled", true);
            $('.in-migration-category-dependent-div :input').removeClass('migration-inputs-enable');
            $('.out-migration-category-dependent-div :input').removeClass('migration-inputs-enable');
            $("select[name=state_1].migration-inputs-enable").prop("disabled", true);
        }
        <?php //BOC: Made changes to enable/disable the state on selecting the migration "Where did you come from". By Akash Roshan On 08-November-2020 PM ID: 119819?>
        var when_migrated_1 = $("select[name=where_migrated_1].migration-inputs-enable").val();
        if(when_migrated_1 == '29') {
            $("select[name=state_1].migration-inputs-enable").prop("disabled", false);
        } else {
            $("select[name=state_1].migration-inputs-enable").prop("disabled", true);
        }
        <?php //EOC: Made changes to enable/disable the state on selecting the migration "Where did you come from". By Akash Roshan On 08-November-2020 PM ID: 119819?>
    }
    /* End:
     * Function Name: migration_category_change
     * PM ID: 119819
     */
    
    //Function to save household information
    function saveHouseholdInformation(buttonName) {
        if(buttonName != '') {
            var current_index = 1;
            $(".validation-error-label").remove();
			
			if ($("#form_household").valid()) {
				
				//Validate OOSC Totals
				var oosc_validate = validate_oosc_totals();
				
				if (!oosc_validate) {
					var datastring = $("#form_household").serialize();
					//Show loader and its overlay
					$(".loader-overlay").show();
					$(".loader").show();
					$.ajax({
						type: "POST",
						url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addHousehold')); ?>",
						data: datastring + '&current_index='+current_index,
						complete: function () {
							$(".loader-overlay").hide();
							$(".loader").hide();
						},
						success: function (data) {
							if (data != '') {
								data = $.parseJSON(data);
								if (data.response.status == 'failure') {
									$("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+data.response.message+'</div>');
									setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
								} else if (data.response.status == 'success') {
									if(buttonName == 'saveAndFininsh') {
										location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>";
									} else {
                                                                                <?php //BOC: Made changes for OOSC JH, to not open the add child page if the total oosc children are 0. By Akash On 26-Nov?>
                                                                                if($('#family_total_by_age').val() > 0) {
                                                                                    <?php 
                                                                                    if($edit == true) {
                                                                                        ?>
                                                                                        location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addChildrenInformation', 'edit')); ?>" + "/" + data.response.survey_id;
                                                                                        <?php
                                                                                    } else {
                                                                                        ?>
                                                                                        location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'addChildrenInformation', 'add')); ?>" + "/" + data.response.survey_id;
                                                                                        <?php
                                                                                    }
                                                                                    ?>
                                                                                } else {
                                                                                    location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>";
                                                                                }
                                                                                <?php //EOC: Made changes for OOSC JH, to not open the add child page if the total oosc children are 0. By Akash On 26-Nov?>
									}
								}
							}
						},
						error: function (xhr, ajaxOptions, thrownError) {

						}
					});
				} else {
					//Show OOSC Totals Validation Error
					$(".loader-overlay").hide();
					$(".loader").hide();
				}
            }
        }
        return false;
    }
    <?php //BOC: Made changes to fill the total child automatically. By Akash Roshan On 08-November-2020 PM ID: 119819?>
    $(document).on('change', 'input[name=0_2_years_1],input[name=3_5_years_1],input[name=6_13_years_1],input[name=14_18_years_1]', function () {
        var zt = isNaN(parseInt($("input[name=0_2_years_1]").val())) ? 0 : parseInt($("input[name=0_2_years_1]").val());
        var tf = isNaN(parseInt($("input[name=3_5_years_1]").val())) ? 0 : parseInt($("input[name=3_5_years_1]").val());
        var st = isNaN(parseInt($("input[name=6_13_years_1]").val())) ? 0 : parseInt($("input[name=6_13_years_1]").val());
        var fe = isNaN(parseInt($("input[name=14_18_years_1]").val())) ? 0 : parseInt($("input[name=14_18_years_1]").val());
        $('#family_total_by_age').val(zt+tf+st+fe);
        if(parseInt($('#family_total_by_age').val()) > parseInt($("input[name=total_members_1]").val())) {
            $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>Total of family and children mismatch</div>');
            setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
            $("#family_total_by_age,input[name=total_members_1").css("border-color", "red");
        } else {
            $("#family_total_by_age,input[name=total_members_1").css("border-color", "");
        }

        //BOC: Added by Arihant Jain on 22-Dec-2020 to enable/disable the Save and Add Child button
        if($('#family_total_by_age').val() > 0) {
            $('input[name=saveAndAddChildren]').show();
        } else {
            $('input[name=saveAndAddChildren]').hide();
        }
        //EOC: Added by Arihant Jain on 22-Dec-2020 to enable/disable the Save and Add Child button
    });
    <?php //EOC: Made changes to fill the total child automatically. By Akash Roshan On 08-November-2020 PM ID: 119819?>
        
    <?php //BOC: Made changes to fill the total members automatically. By Akash Roshan On 08-November-2020 PM ID: 119819?>
    $(document).on('change', 'input[name=total_male_1],input[name=total_female_1]', function () {
        var total_male_1 = isNaN(parseInt($("input[name=total_male_1]").val())) ? 0 : parseInt($("input[name=total_male_1]").val());
        var total_female_1 = isNaN(parseInt($("input[name=total_female_1]").val())) ? 0 : parseInt($("input[name=total_female_1]").val());
        $("input[name=total_members_1]").val(total_male_1 + total_female_1);
        if(parseInt($('#family_total_by_age').val()) > parseInt($("input[name=total_members_1]").val())) {
            $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>Total of family and children mismatch</div>');
            setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
            $("#family_total_by_age,input[name=total_members_1").css("border-color", "red");
        } else {
            $("#family_total_by_age,input[name=total_members_1").css("border-color", "");
        }
    });
    <?php //EOC: Made changes to fill the total members automatically. By Akash Roshan On 08-November-2020 PM ID: 119819?>
    $(document).on('change', 'input[name=when_return_1],input[name=when_migrated_1]', function () {
        var when_migrated_1 = $("input[name=when_migrated_1].migration-inputs-enable").val();
        var when_return_1 = $("input[name=when_return_1].migration-inputs-enable").val();
        if(when_migrated_1 != '' && when_return_1 != '') {
            var object_when_migrated_1 = new Date(when_migrated_1);
            var object_when_return_1 = new Date(when_return_1);
            
            if(object_when_migrated_1.getTime() > object_when_return_1.getTime()) {
                $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>Invalid Migration Date</div>');
                setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                $("input[name=when_migrated_1].migration-inputs-enable,input[name=when_return_1].migration-inputs-enable").css("border-color", "red");
            } else {
                $("input[name=when_migrated_1].migration-inputs-enable,input[name=when_return_1].migration-inputs-enable").css("border-color", "");
            }
        } else if(when_migrated_1 != '') {
            var object_when_migrated_1 = new Date(when_migrated_1);
            var object_current_time = new Date();
            if(object_when_migrated_1.getTime() > object_current_time.getTime()) {
                $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>Invalid Migrated Date</div>');
                setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                $("input[name=when_migrated_1].migration-inputs-enable").css("border-color", "red");
            } else {
                $("input[name=when_migrated_1].migration-inputs-enable").css("border-color", "");
            }
        }
    });

    <?php //BOC: Made changes to enable/disable the state on selecting the migration "Where did you come from". By Akash Roshan On 08-November-2020 PM ID: 119819?>
    $(document).on('change', 'select[name=where_migrated_1]', function () {
        var when_migrated_1 = $("select[name=where_migrated_1].migration-inputs-enable").val();
        if(when_migrated_1 == '29') {
            $("select[name=state_1].migration-inputs-enable").prop("disabled", false);
        } else {
            $("select[name=state_1].migration-inputs-enable").prop("disabled", true);
        }
    });
    <?php //BOC: Made changes to enable/disable the state on selecting the migration "Where did you come from". By Akash Roshan On 08-November-2020 PM ID: 119819?>
    <?php //BOC: Code to show and Hide the "Save and Add Children" button on the basis of OOSC child on loading page. By Akash On 26-Nov-2020?>
    $(document).ready(function(){
        if($('#family_total_by_age').val() > 0) {
            $('input[name=saveAndAddChildren]').show();
        } else {
            $('input[name=saveAndAddChildren]').hide();
        }
    });
    <?php //EOC: Code to show and Hide the "Save and Add Children" button on the basis of OOSC child on loading page. By Akash On 26-Nov-2020?>
    <?php //BOC: Made changes to fill the school code if village is selected. So that we can validate the school is in the village. By Akash On 26-Nov-2020 ?>
    $(document).on('change', '#village', function () {
        if(this.value > 0) {
            $('#school_code').prop('readonly', false);
        } else {
            $('#school_code').prop('readonly', true);
        }
    });
    <?php //EOC: Made changes to fill the school code if village is selected. So that we can validate the school is in the village. By Akash On 26-Nov-2020 ?>    
    <?php //BOC: Populating the school name by the udise code filled by user. By Akash Roshan On 26-November-2020 PM ID: 119823?>
    $(document).on('change', '#school_code, #village', function () {
        var dise_code = $('#school_code').val();
        var selected_village_id = $('#village').val();
        if (dise_code != '' && selected_village_id != '' && selected_village_id > 0) {
            //Fetching the school name by Ajax and showing the school name.
            //Show loader and its overlay
            $(".loader-overlay").show();
            $(".loader").show();
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'getSchoolDetailsByDiseCodeAndUserType')); ?>",
                data: 'diseCode=' + dise_code + '&user_id=' + <?php echo $user_id;?> +'&user_type_id=' + <?php echo $user_type_id;?> +'&selected_village_id='+ selected_village_id,
                dataType: 'json',
                complete: function () {
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                },
                success: function (data) {
                    if(data.error.message) {
                        $('#school_name').val('');
                        $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+data.error.message+'</div>');
                        setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                    } else if(data.success.message){
                        $('#school_name').val(data.success.school_name);
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {

                }
            });
        } else {
            //resetting the school name.
            $('#school_name').val('');
        }
    });
    <?php //EOC: Populating the school name by the udise code filled by user. By Akash Roshan On 26-November-2020 PM ID: 119823?>
    
        
	<!--Script added to calculate total of OOSC and show in respective cells - added by Harsh Agarwal on 23-Nov-2020-->
	$("input[id*='population_boys_'").blur(function(){
		calculateTotal(this.id.replace("population_boys_", ""), 'population');
	});
	$("input[id*='population_girls_'").blur(function(){
		calculateTotal(this.id.replace("population_girls_", ""), 'population');
	});
	
	$("input[id*='govt_boys_'").blur(function(){
		calculateTotal(this.id.replace("govt_boys_", ""), 'govt');
	});
	$("input[id*='govt_girls_'").blur(function(){
		calculateTotal(this.id.replace("govt_girls_", ""), 'govt');
	});
	
	$("input[id*='pvt_boys_'").blur(function(){
		calculateTotal(this.id.replace("pvt_boys_", ""), 'pvt');
	});
	$("input[id*='pvt_girls_'").blur(function(){
		calculateTotal(this.id.replace("pvt_girls_", ""), 'pvt');
	});
	
	$("input[id*='non_boys_'").blur(function(){
		calculateTotal(this.id.replace("non_boys_", ""), 'non');
	});
	$("input[id*='non_girls_'").blur(function(){
		calculateTotal(this.id.replace("non_girls_", ""), 'non');
	});
	
	$("input[id*='oosc_boys_'").blur(function(){
		calculateTotal(this.id.replace("oosc_boys_", ""), 'oosc');
	});
	$("input[id*='oosc_girls_'").blur(function(){
		calculateTotal(this.id.replace("oosc_girls_", ""), 'oosc');
	});
	
	$("input[id*='drop_boys_'").blur(function(){
		calculateTotal(this.id.replace("drop_boys_", ""), 'drop');
	});
	$("input[id*='drop_girls_'").blur(function(){
		calculateTotal(this.id.replace("drop_girls_", ""), 'drop');
	});
	
	//Total Calculation
	function calculateTotal(age, id) {
		if (age != '') {
			var boys = parseInt($("#"+id+"_boys_"+age).val());
			var girls = parseInt($("#"+id+"_girls_"+age).val());
			if (boys >= 0 && girls >= 0) {
				$("#"+id+"_total_"+age).val(boys + girls);
			} else if (boys >= 0) {
				$("#"+id+"_total_"+age).val(boys);
			} else if (girls >= 0) {
				$("#"+id+"_total_"+age).val(girls);
			} else {
				$("#"+id+"_total_"+age).val(0);
			}
			
			//Age Group 3-5
			var boys_35 = parseInt($("#"+id+"_boys_35").val());
			var girls_35 = parseInt($("#"+id+"_girls_35").val());
			//Set default value 0 if Not a Number
			if (isNaN(boys_35)) {
				boys_35 = 0;
			}
			if (isNaN(girls_35)) {
				girls_35 = 0;
			}
			
			//Age Group 6-10
			var boys_610 = parseInt($("#"+id+"_boys_610").val());
			var girls_610 = parseInt($("#"+id+"_girls_610").val());
			//Set default value 0 if Not a Number
			if (isNaN(boys_610)) {
				boys_610 = 0;
			}
			if (isNaN(girls_610)) {
				girls_610 = 0;
			}
			
			//Age Group 11-13
			var boys_1113 = parseInt($("#"+id+"_boys_1113").val());
			var girls_1113 = parseInt($("#"+id+"_girls_1113").val());
			//Set default value 0 if Not a Number
			if (isNaN(boys_1113)) {
				boys_1113 = 0;
			}
			if (isNaN(girls_1113)) {
				girls_1113 = 0;
			}
			
			//Age Group 14-15
			var boys_1415 = parseInt($("#"+id+"_boys_1415").val());
			var girls_1415 = parseInt($("#"+id+"_girls_1415").val());
			//Set default value 0 if Not a Number
			if (isNaN(boys_1415)) {
				boys_1415 = 0;
			}
			if (isNaN(girls_1415)) {
				girls_1415 = 0;
			}
			
			//Age Group 16-17
			var boys_1617 = parseInt($("#"+id+"_boys_1617").val());
			var girls_1617 = parseInt($("#"+id+"_girls_1617").val());
			//Set default value 0 if Not a Number
			if (isNaN(boys_1617)) {
				boys_1617 = 0;
			}
			if (isNaN(girls_1617)) {
				girls_1617 = 0;
			}
			
			$("#"+id+"_boys_total").val(boys_35 + boys_610 + boys_1113 + boys_1415 + boys_1617);
			$("#"+id+"_girls_total").val(girls_35 + girls_610 + girls_1113 + girls_1415 + girls_1617);
			$("#"+id+"_total_total").val(boys_35 + boys_610 + boys_1113 + boys_1415 + boys_1617 + girls_35 + girls_610 + girls_1113 + girls_1415 + girls_1617);
			
			
			//OOSC and Dropout Total Children Update
			$("#total_oosc_boys_"+age).val(0);
			$("#total_oosc_girls_"+age).val(0);
			$("#total_oosc_total_"+age).val(0);
			
			if (id == 'oosc' || id == 'drop') {
				var oosc_boys = parseInt($("#oosc_boys_"+age).val());
				var oosc_girls = parseInt($("#oosc_girls_"+age).val());
				
				var drop_boys = parseInt($("#drop_boys_"+age).val());
				var drop_girls = parseInt($("#drop_girls_"+age).val());
				
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys)) {
					oosc_boys = 0;
				}
				if (isNaN(oosc_girls)) {
					oosc_girls = 0;
				}
				if (isNaN(drop_boys)) {
					drop_boys = 0;
				}
				if (isNaN(drop_girls)) {
					drop_girls = 0;
				}
				
				$("#total_oosc_boys_"+age).val(oosc_boys + drop_boys);
				$("#total_oosc_girls_"+age).val(oosc_girls + drop_girls);
				$("#total_oosc_total_"+age).val(oosc_boys + drop_boys + oosc_girls + drop_girls);
				
				
				//Age Group 3-5
				var oosc_boys_35 = parseInt($("#total_oosc_boys_35").val());
				var oosc_girls_35 = parseInt($("#total_oosc_girls_35").val());
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys_35)) {
					oosc_boys_35 = 0;
				}
				if (isNaN(oosc_girls_35)) {
					oosc_girls_35 = 0;
				}
				
				//Age Group 6-10
				var oosc_boys_610 = parseInt($("#total_oosc_boys_610").val());
				var oosc_girls_610 = parseInt($("#total_oosc_girls_610").val());
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys_610)) {
					oosc_boys_610 = 0;
				}
				if (isNaN(oosc_girls_610)) {
					oosc_girls_610 = 0;
				}
				
				//Age Group 11-13
				var oosc_boys_1113 = parseInt($("#total_oosc_boys_1113").val());
				var oosc_girls_1113 = parseInt($("#total_oosc_girls_1113").val());
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys_1113)) {
					oosc_boys_1113 = 0;
				}
				if (isNaN(oosc_girls_1113)) {
					oosc_girls_1113 = 0;
				}
				
				//Age Group 14-15
				var oosc_boys_1415 = parseInt($("#total_oosc_boys_1415").val());
				var oosc_girls_1415 = parseInt($("#total_oosc_girls_1415").val());
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys_1415)) {
					oosc_boys_1415 = 0;
				}
				if (isNaN(oosc_girls_1415)) {
					oosc_girls_1415 = 0;
				}
				
				//Age Group 16-17
				var oosc_boys_1617 = parseInt($("#total_oosc_boys_1617").val());
				var oosc_girls_1617 = parseInt($("#total_oosc_girls_1617").val());
				//Set default value 0 if Not a Number
				if (isNaN(oosc_boys_1617)) {
					oosc_boys_1617 = 0;
				}
				if (isNaN(oosc_girls_1617)) {
					oosc_girls_1617 = 0;
				}
				
				$("#total_oosc_boys_total").val(oosc_boys_35 + oosc_boys_610 + oosc_boys_1113 + oosc_boys_1415 + oosc_boys_1617);
				$("#total_oosc_girls_total").val(oosc_girls_35 + oosc_girls_610 + oosc_girls_1113 + oosc_girls_1415 + oosc_girls_1617);
				$("#total_oosc_total_total").val(oosc_boys_35 + oosc_boys_610 + oosc_boys_1113 + oosc_boys_1415 + oosc_boys_1617 + oosc_girls_35 + oosc_girls_610 + oosc_girls_1113 + oosc_girls_1415 + oosc_girls_1617);
                                <?php //BOC: Code to show and Hide the "Save and Add Children" button on the basis of OOSC child. By Akash On 26-Nov-2020?>
                                if($('#total_oosc_total_total').val() > 0) {
                                    $('input[name=saveAndAddChildren]').show();
                                } else {
                                    $('input[name=saveAndAddChildren]').hide();
                                }
                                <?php //EOC: Code to show and Hide the "Save and Add Children" button on the basis of OOSC child. By Akash On 26-Nov-2020?>
			}
		}
	}
	
	//Function to validate OOSC totals
	function validate_oosc_totals() {
		
		//Population Total Validation
		var population_total_35 = !isNaN(parseInt($("#population_total_35").val())) ? parseInt($("#population_total_35").val()) : 0;
		var population_total_610 = !isNaN(parseInt($("#population_total_610").val())) ? parseInt($("#population_total_610").val()) : 0;
		var population_total_1113 = !isNaN(parseInt($("#population_total_1113").val())) ? parseInt($("#population_total_1113").val()) : 0;
		var population_total_1415 = !isNaN(parseInt($("#population_total_1415").val())) ? parseInt($("#population_total_1415").val()) : 0;
		var population_total_1617 = !isNaN(parseInt($("#population_total_1617").val())) ? parseInt($("#population_total_1617").val()) : 0;
		
		//Govt Total
		var govt_total_35 = !isNaN(parseInt($("#govt_total_35").val())) ? parseInt($("#govt_total_35").val()) : 0;
		var govt_total_610 = !isNaN(parseInt($("#govt_total_610").val())) ? parseInt($("#govt_total_610").val()) : 0;
		var govt_total_1113 = !isNaN(parseInt($("#govt_total_1113").val())) ? parseInt($("#govt_total_1113").val()) : 0;
		var govt_total_1415 = !isNaN(parseInt($("#govt_total_1415").val())) ? parseInt($("#govt_total_1415").val()) : 0;
		var govt_total_1617 = !isNaN(parseInt($("#govt_total_1617").val())) ? parseInt($("#govt_total_1617").val()) : 0;
		
		//Pvt Total
		var pvt_total_35 = !isNaN(parseInt($("#pvt_total_35").val())) ? parseInt($("#pvt_total_35").val()) : 0;
		var pvt_total_610 = !isNaN(parseInt($("#pvt_total_610").val())) ? parseInt($("#pvt_total_610").val()) : 0;
		var pvt_total_1113 = !isNaN(parseInt($("#pvt_total_1113").val())) ? parseInt($("#pvt_total_1113").val()) : 0;
		var pvt_total_1415 = !isNaN(parseInt($("#pvt_total_1415").val())) ? parseInt($("#pvt_total_1415").val()) : 0;
		var pvt_total_1617 = !isNaN(parseInt($("#pvt_total_1617").val())) ? parseInt($("#pvt_total_1617").val()) : 0;
		
		//No Pvt Total
		var non_total_35 = !isNaN(parseInt($("#non_total_35").val())) ? parseInt($("#non_total_35").val()) : 0;
		var non_total_610 = !isNaN(parseInt($("#non_total_610").val())) ? parseInt($("#non_total_610").val()) : 0;
		var non_total_1113 = !isNaN(parseInt($("#non_total_1113").val())) ? parseInt($("#non_total_1113").val()) : 0;
		var non_total_1415 = !isNaN(parseInt($("#non_total_1415").val())) ? parseInt($("#non_total_1415").val()) : 0;
		var non_total_1617 = !isNaN(parseInt($("#non_total_1617").val())) ? parseInt($("#non_total_1617").val()) : 0;
		
		//OOSC Total
		var oosc_total_35 = !isNaN(parseInt($("#oosc_total_35").val())) ? parseInt($("#oosc_total_35").val()) : 0;
		var oosc_total_610 = !isNaN(parseInt($("#oosc_total_610").val())) ? parseInt($("#oosc_total_610").val()) : 0;
		var oosc_total_1113 = !isNaN(parseInt($("#oosc_total_1113").val())) ? parseInt($("#oosc_total_1113").val()) : 0;
		var oosc_total_1415 = !isNaN(parseInt($("#oosc_total_1415").val())) ? parseInt($("#oosc_total_1415").val()) : 0;
		var oosc_total_1617 = !isNaN(parseInt($("#oosc_total_1617").val())) ? parseInt($("#oosc_total_1617").val()) : 0;
		
		//Drop Total
		var drop_total_35 = !isNaN(parseInt($("#drop_total_35").val())) ? parseInt($("#drop_total_35").val()) : 0;
		var drop_total_610 = !isNaN(parseInt($("#drop_total_610").val())) ? parseInt($("#drop_total_610").val()) : 0;
		var drop_total_1113 = !isNaN(parseInt($("#drop_total_1113").val())) ? parseInt($("#drop_total_1113").val()) : 0;
		var drop_total_1415 = !isNaN(parseInt($("#drop_total_1415").val())) ? parseInt($("#drop_total_1415").val()) : 0;
		var drop_total_1617 = !isNaN(parseInt($("#drop_total_1617").val())) ? parseInt($("#drop_total_1617").val()) : 0;
		
		var error = false;
		
		//Age Group 3-5+ Total Validation
		if (population_total_35 < govt_total_35 + pvt_total_35 + non_total_35 + oosc_total_35 + drop_total_35) {
			error = true;
		}
		//Age Group 6-10+ Total Validation
		if (population_total_610 < govt_total_610 + pvt_total_610 + non_total_610 + oosc_total_610 + drop_total_610) {
			error = true;
		}
		//Age Group 11-13+ Total Validation
		if (population_total_1113 < govt_total_1113 + pvt_total_1113 + non_total_1113 + oosc_total_1113 + drop_total_1113) {
			error = true;
		}
		//Age Group 14-15+ Total Validation
		if (population_total_1415 < govt_total_1415 + pvt_total_1415 + non_total_1415 + oosc_total_1415 + drop_total_1415) {
			error = true;
		}
		//Age Group 16-17+ Total Validation
		if (population_total_1617 < govt_total_1617 + pvt_total_1617 + non_total_1617 + oosc_total_1617 + drop_total_1617) {
			error = true;
		}
		
		if (error) {
			$("#oosc-error").show();
			$("#oosc-error").html('Population total of each age group cannot be less than the sum of enrolment/dropout totals.');
		}
		
		return error;
	}
</script>
