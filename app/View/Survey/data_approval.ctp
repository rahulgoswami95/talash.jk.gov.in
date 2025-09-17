<style>
    <?php //BOC: Added css to show to only show the details for the review purpose and not provide the edit functionality. By Akash Roshan On 09-November-2020 PM ID: 119820?>
    .form-group {
        pointer-events:none;
    }
    <?php //EOC: Added css to show to only show the details for the review purpose and not provide the edit functionality. By Akash Roshan On 09-November-2020 PM ID: 119820?>
    <?php //BOC: Made changes to override the select2 css, so that it will not hide the selected value in the dropdown. Because in this module user will not able to open dropdown.?>
    #child_top_div .select2 {
        width: auto !important;
        min-width: 200px;
    }
    <?php //EOC: Made changes to override the select2 css, so that it will not hide the selected value in the dropdown. Because in this module user will not able to open dropdown.?>
</style>
    <?php //Added top_div to show the success/error message just before this div. By Akash Roshan On 06-November-2020 PM ID: 119819?>
    <!--<div class="panel panel-default add-campaign-panel" id="top_div">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">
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
    </div>-->

    <div class="panel panel-default add-campaign-panel" id="top_div">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">
                    <!--School Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">1</span> Area Details <small class="display-block">Fill up the fields given below</small></h5>
                        
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="school_code">U-DISE code of school<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" id="school_code" name="school_code" data-rule-mandatory="true" value="<?php echo isset($school_code) && !empty($school_code) ? $school_code : '';?>"/>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="school_name">Name of School<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="school_name" name="school_name" data-rule-mandatory="true" value="<?php echo isset($school_name) && !empty($school_name) ? $school_name : '';?>"/>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="district_name">District<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="district_name" name="district_name" data-rule-mandatory="true" value="<?php echo isset($survey_details['OoscDistrict']['od_district_name']) && !empty($survey_details['OoscDistrict']['od_district_name']) ? $survey_details['OoscDistrict']['od_district_name'] : 'N/A';?>"/>
                                <input type="hidden" class="form-control" id="district" name="district" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_district_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_district_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_district_id'] : '';?>"/>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="block_name">Block<span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" readonly="true" id="block_name" name="block_name" data-rule-mandatory="true" value="<?php echo isset($survey_details['OoscBlock']['ob_block_name']) && !empty($survey_details['OoscBlock']['ob_block_name']) ? $survey_details['OoscBlock']['ob_block_name'] : 'N/A';?>"/>
                                <input type="hidden" class="form-control" id="block" name="block" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_block_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_block_id'] : '';?>"/>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="cluster_name">Cluster</label>
                                <input type="text" class="form-control" readonly="true" id="cluster_name" name="cluster_name" data-rule-mandatory="true" value="<?php echo isset($survey_details['OoscCluster']['oc_cluster_name']) && !empty($survey_details['OoscCluster']['oc_cluster_name']) ? $survey_details['OoscCluster']['oc_cluster_name'] : 'N/A';?>"/>
                                <input type="hidden" class="form-control" id="cluster" name="cluster" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_cluster_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_cluster_id'] : '';?>"/>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="panchayat_name">Panchayat</label>
                                <input type="text" class="form-control" readonly="true" id="panchayat_name" name="panchayat_name" data-rule-mandatory="true" value="<?php echo isset($survey_details['OoscPanchayat']['op_panchayat_name']) && !empty($survey_details['OoscPanchayat']['op_panchayat_name']) ? $survey_details['OoscPanchayat']['op_panchayat_name'] : 'N/A';?>"/>
                                <input type="hidden" class="form-control" id="panchayat" name="panchayat" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id']) ? $survey_details['OoscHouseholdTempDetail']['ohd_panchayat_id'] : '';?>"/>
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <?php
                                //BOC: Village
                                $village_options = array(''=>'Select Village/Ward');
                                if (isset($village_details) && is_array($village_details)) {
                                    foreach ($village_details as $village) {
                                        $village_options[$village['OoscVillage']['ov_id']] = $village['OoscVillage']['ov_village_name'];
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
                                        //'onchange' => !isset($survey_details['OoscHouseholdTempDetail']['ohd_village_id']) ? (isset($user_type_id) && in_array($user_type_id, array('7', '8')) ? 'get_habitations_on_basis_of_user(\''.$this->Html->url(array("controller" => "systems", "action" => "getTaggedHabitations")).'\', this.value, \'habitation\',false,false,\'\', '.$user_id.', '.$user_type_id.')' : 'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\')') : '',
                                        'onchange' => isset($user_type_id) && in_array($user_type_id, array('7', '8')) ? 'get_habitations_on_basis_of_user(\''.$this->Html->url(array("controller" => "systems", "action" => "getTaggedHabitations")).'\', this.value, \'habitation\',false,false,\'\', '.$user_id.', '.$user_type_id.')' : 'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\')',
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
                    
                </div>
            </div>
        </div>
    </div>
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">					
                    <!--Household Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">2</span> Household Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="household_no">Household Code<span class="text-danger"> *</span></label>
                                <!--household_no-->
                                <input type="number" class="form-control semi_small_fields" name="main_household_code_1" data-rule-requiredMin3Max3="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_code'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_household_code']; } ?>"/>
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
                                        <label class="display-block" for="household_mobile1_1">Household Mobile</label>
                                        <input type="number" class="form-control" id="household_mobile1_1" name="household_mobile1_1" data-rule-notRequiredMobile="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile1'] : '';?>"/>
                                </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-2 col-sm-12">
                                <div class="form-group">
                                        <label class="display-block" for="household_mobile2_1">Alternate Mobile</label>
                                        <input type="number" class="form-control" id="household_mobile2_1" name="household_mobile2_1" data-rule-notRequiredMobile="true" value="<?php echo isset($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) && !empty($survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2']) ? $survey_details['OoscHouseholdTempDetail']['ohd_household_mobile2'] : '';?>"/>
                                </div>
                        </div>
                        
                    </div>

                    <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="gender_head">Gender of Family Head<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="2" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '2') { echo 'checked'; } ?>>
                                    Female
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '1') { echo 'checked'; } ?>>
                                    Male
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="gender_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_household_gender']) && $survey_details['OoscHouseholdTempDetail']['ohd_household_gender'] == '3') { echo 'checked'; } ?>>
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
	
	<!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step">					
                    <!--Family Details-->
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">3</span> Family Details <small class="display-block">Fill up the fields given below</small></h5>
                    <div class="row">
                        <div class="table-responsive col-lg-12 col-md-12 col-sm-12">
                            <div class="form-group">
                                <table id="household_table" class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th colspan="4" style="text-align:center">Number of family members <span class="text-danger">*</span></th>
                                        </tr>
                                        <tr>
                                            <th>Male</th>
                                            <th>Female</th>
                                            <th>Transgender</th>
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
                                                <input type="text" class="form-control semi_small_fields" name="total_transgender_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_transgender_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_transgender_members']; } ?>"/>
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
                                            <th colspan="7" style="text-align:center">Number of children by age group</th>
                                        </tr>
                                        <tr>
                                            <th>Age: 3-5+</th>
                                            <th>Age: 6-10+</th>
                                            <th>Age: 11-13+</th>
                                            <th>Age: 14-15+</th>
                                            <th>Age: 16-17+</th>
                                            <th>Age: 18-22+</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="clone">
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="3_5_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="6_10_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="11_13_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="14_15_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="16_17_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control semi_small_fields child_age" name="18_plus_years_1" data-rule-digit="true" value="<?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'])) { echo $survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']; } ?>"/>
                                            </td>
                                            <td>
                                                <?php
                                                //Calcualting total childrens.
                                                $total_children = $tf = $st = $et = $ff = $ss = $ep = 0;
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'] > 0) {
                                                    $tf = (int)$survey_details['OoscHouseholdTempDetail']['ohd_3_5_yr_members'];
                                                }
                                                
                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'] > 0) {
                                                    $st = (int)$survey_details['OoscHouseholdTempDetail']['ohd_6_10_yr_members'];
                                                }

                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'] > 0) {
                                                    $et = (int)$survey_details['OoscHouseholdTempDetail']['ohd_11_13_yr_members'];
                                                }

                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'] > 0) {
                                                    $ff = (int)$survey_details['OoscHouseholdTempDetail']['ohd_14_15_yr_members'];
                                                }

                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'] > 0) {
                                                    $ss = (int)$survey_details['OoscHouseholdTempDetail']['ohd_16_17_yr_members'];
                                                }                                                

                                                if (isset($survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members']) && (int)$survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'] > 0) {
                                                    $ep = (int)$survey_details['OoscHouseholdTempDetail']['ohd_18_plus_yr_members'];
                                                }
                                                $total_children = $tf + $st + $et + $ff + $ss + $ep;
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
	
        <!--Code Commented by Arihant Jain as not needed in OOSC Gujarat - on 23-Dec-2020-->
	<!--<div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step parent-migration-category-block">
                    //Family Migration Details
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">4</span> Migration Details <small class="display-block">Fill up the fields given below</small></h5>
					<div class="row">
						<div class="col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label class="display-block" for="is_migrated">Is Migrated ?<span class="text-danger"> *</span></label>
                                <label class="radio-inline">
                                    <input readonly type="radio" name="is_migrated_1" value="1" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] == '1') { echo 'checked'; } else if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'])) { echo 'checked'; } ?>>
                                    No
                                </label>
                                <label class="radio-inline">
                                    <input readonly type="radio" name="is_migrated_1" value="2" <?php if (isset($survey_details['OoscHouseholdTempDetail']['ohd_is_migrated']) && $survey_details['OoscHouseholdTempDetail']['ohd_is_migrated'] == '2') { echo 'checked'; } ?>>
                                    Yes
                                </label>
                            </div>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>-->
	
    <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
    <div class="panel panel-default add-campaign-panel">
        <div class="panel-body">
            <div class="default_layout">
                <div class="default_step parent-migration-category-block">
                    <h5 class="panel-title mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">4</span> Migration Details <small class="display-block">Fill up the fields given below</small></h5>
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
                        if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '120') {
                            $out_migartion_category_dependent = "disabled";
                        }
                        //EOC: Making disable all the dependent field in case of in-migration selection.
                        ?>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_migrated">When did family migrated from the native place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" data-rule-mandatory="true" name="when_migrated_1" value="<?php 
                                        //BOC: Showing value of when-migrated in edit-case of "Out-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '120') { 
                                            echo $survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']; 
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
                                    <input type="text" class="form-control" data-rule-mandatory="true" name="when_return_1" value="<?php
                                        //BOC: Showing value of when-return in edit-case of "Out-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '120') { 
                                            echo $survey_details['OoscHouseholdTempDetail']['ohd_when_return']; 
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
                                    <select type="text" class="form-control select" name="where_migrated_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent;?>>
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
                                    <select type="text" class="form-control select" name="state_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent;?>>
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
                                    <select type="text" class="form-control select" id="who_migrated" name="who_migrated_1" data-rule-mandatory="true" <?php echo $out_migartion_category_dependent;?>>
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
                        if (!isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) || $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] != '121') {
                            $in_migartion_category_dependent = "disabled";
                        }
                        //EOC: Making disable all the dependent field in case of in-migration selection.
                        ?>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label class="display-block" for="when_migrated">When did you migrated from your native place ?<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" data-rule-mandatory="true" name="when_migrated_1" value="<?php
                                        //BOC: Showing value of when-migrated in edit-case of "In-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '121') { 
                                            echo $survey_details['OoscHouseholdTempDetail']['ohd_when_migrated']; 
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
                                    <input type="text" class="form-control" data-rule-mandatory="true" name="when_return_1" value="<?php
                                        //BOC: Showing value of when-return in edit-case of "In-migration"
                                        if (isset($survey_details['OoscHouseholdTempDetail']['ohd_when_return']) && isset($survey_details['OoscHouseholdTempDetail']['ohd_migration_category']) && $survey_details['OoscHouseholdTempDetail']['ohd_migration_category'] == '121') { 
                                            echo $survey_details['OoscHouseholdTempDetail']['ohd_when_return']; 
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
                                    <select type="text" class="form-control select" name="where_migrated_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent;?>>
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
                                    <select type="text" class="form-control select" name="state_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent;?>>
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
                                    <select type="text" class="form-control select" name="who_migrated_1" data-rule-mandatory="true" <?php echo $in_migartion_category_dependent;?>>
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
                </div>
            </div>
        </div>
    </div>

<div class="panel panel-default add-campaign-panel">
    <div class="panel-body">
        <div class="default_layout" id="child_top_div">
            <div class="default_step">
                <?php 
                echo $this->Html->script(array('Plugins/pickers/pickadate/picker.time.js','picker_date.js','pages/picker_date.js','Plugins/pickers/pickadate/picker.js','Plugins/pickers/pickadate/picker.date.js'));
                if(count($survey_details) > 0)  {
                ?>
                        <!--OOSC Details-->
                        <h5 class="panel-title mt-20 mb-20 form-wizard-title text-semibold"><span class="form-wizard-count">5</span>OOSC Details <small class="display-block">Age group of 3-18 Years</small></h5>
                        <div class="row">
                            <div class="table-responsive col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <table id="household_table" class="table table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="text-center">Household Code<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">S.No. of Child<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Child Name<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Father's Name<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Mother's Name</th>
                                                    <th rowspan="2" class="text-center">Status of Aadhaar<span class="text-danger">*</span></th>
                                                    <!--<th rowspan="2" class="text-center">Aadhar Number<span class="text-danger">*</span></th>-->
                                                    <th rowspan="2" class="text-center">Date of Birth<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Source of Verification of Date of Birth<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Age in completed years (As on 31/03/<?php if(isset($survey_year)){ echo $survey_year; }else{ echo "2021"; }?>)<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Gender<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Marital Status<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Does the child have a disability certificate?/ UDID card<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">If yes, which is the disability that is mentioned in the disability certificate<span class="text-danger">*</span></th>
                                                    <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
                                                    <th colspan="10" class="text-center">Child Functioning<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Is the child engaged in work ?<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Work Status (During last 30 days)<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Educational Status<span class="text-danger">*</span></th>
                                                    <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
                                                    <th rowspan="2" class="text-center">Currently Enrolled in Class<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Currently Enrolled in Institute<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Does the child travel outside the village/locality to school?<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Mode of transport to commute<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Distance of the school from the village/city (in km)<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Dropout Class<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Whether child is dropout or not attending school due to impact of COVID-19<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Reason if child is dropout or not attending school due to impact of COVID-19<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Child Status<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">First Reason for not being in School<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Second Reason for not being in School<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Strategy for Mainstreaming of OoSC<span class="text-danger">*</span></th>
                                                    <th rowspan="2" class="text-center">Duration for Special Training Program<span class="text-danger">*</span></th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center">Seeing<span class="text-danger">*</span></th>
                                                    <th class="text-center">Hearing<span class="text-danger">*</span></th>
                                                    <th class="text-center">Walking<span class="text-danger">*</span></th>
                                                    <th class="text-center">Fine Motor<span class="text-danger">*</span></th>
                                                    <th class="text-center">Communication Understanding<span class="text-danger">*</span></th>
                                                    <th class="text-center">Communication Being Understood<span class="text-danger">*</span></th>
                                                    <th class="text-center">Concentrating<span class="text-danger">*</span></th>
                                                    <th class="text-center">Accepting Change<span class="text-danger">*</span></th>
                                                    <th class="text-center">Controlling Behaviour<span class="text-danger">*</span></th>
                                                    <th class="text-center">Making Friends<span class="text-danger">*</span></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $edit = false;
                                                $check_in_edit_mode = true; //defind variable to handle if user has increase total oosc child by edit mode.
                                                for ($counter = (0 + 2); $counter < ($total_childrens + 2);) {
                                                    if ($check_in_edit_mode == true && count($children_details) > 0) {
                                                        $check_in_edit_mode = false;
                                                        $edit = true;
                                                        foreach ($children_details as $children_detail) {
                                                            ?>
                                                            <tr id="clone">
                                                                <td>
                                                                    <input type="text" readonly class="form-control" name="household_code_<?php echo $counter; ?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_household_code']; ?>" />
                                                                    <input type="hidden" name="id_<?php echo $counter; ?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_id']; ?>" />
                                                                    <input type="hidden" name="child_survey_id_<?php echo $counter; ?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id']; ?>" />
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="s_no_<?php echo $counter; ?>" data-rule-digit="true" data-rule-requiredMin1Max50="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_sno']; ?>" style="width:70px;" />
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="child_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_child_name']; ?>" style="width:200px;" />
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="father_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_father_name']; ?>" style="width:200px;" />
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="mother_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="<?php if(isset($children_detail['OoscChildrenTempDetail']['ocd_mother_name']) && $children_detail['OoscChildrenTempDetail']['ocd_mother_name'] != ''){ echo $children_detail['OoscChildrenTempDetail']['ocd_mother_name']; }else{ echo "N/A"; }; ?>" style="width:200px;" />
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" onchange="aadhar_dependency(this)" name="aadhar_status_<?php echo $counter; ?>"  data-rule-mandatory="true">
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_aadhar_status) && !empty($cc_aadhar_status)) {
                                                                            foreach ($cc_aadhar_status as $aadhar_status) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == $aadhar_status['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $aadhar_status['OoscDropdownContent']['odrc_id'] . '">' . $aadhar_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $aadhar_status['OoscDropdownContent']['odrc_id'] . '">' . $aadhar_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
<!--                                                                <td>
                                                                    <?php
                                                                    //$aadhar_number_disable = 'disabled';
                                                                    //if (isset($children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status']) && $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_status'] == '159') {
                                                                    //    $aadhar_number_disable = '';
                                                                    //}
                                                                    ?>
                                                                    <input type="text" class="form-control" name="aadhar_number_<?php echo $counter; ?>" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_aadhaar_number']; ?>" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable; ?>/>
                                                                </td>-->
                                                                <td>
                                                                    <input type="text" class="form-control pickadate-accessibility" name="dob_<?php echo $counter; ?>" data-rule-mandatory="true" value="<?php echo date("d-M-Y", strtotime($children_detail['OoscChildrenTempDetail']['ocd_dob'])); ?>" style="width:200px; cursor: pointer;" />
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="dob_verification_source_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_dob_verification_source) && !empty($cc_dob_verification_source)) {
                                                                            foreach ($cc_dob_verification_source as $dob_verification_source) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source']) && $children_detail['OoscChildrenTempDetail']['ocd_dob_verification_source'] == $dob_verification_source['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $dob_verification_source['OoscDropdownContent']['odrc_id'] . '">' . $dob_verification_source['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $dob_verification_source['OoscDropdownContent']['odrc_id'] . '">' . $dob_verification_source['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="age_<?php echo $counter; ?>" data-rule-digit="true" data-rule-manadatory="true" value="<?php echo $children_detail['OoscChildrenTempDetail']['ocd_age']; ?>" style="width:100px;" readonly/>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="child_gender_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                        <option value="">Select</option>
                                                                        <option value="1" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '1') echo 'selected'; ?>>Male</option>
                                                                        <option value="2" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '2') echo 'selected'; ?>>Female</option>
                                                                        <option value="3" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_gender']) && $children_detail['OoscChildrenTempDetail']['ocd_gender'] == '3') echo 'selected'; ?>>Transgender</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="marital_status_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_marital_status) && !empty($cc_marital_status)) {
                                                                            foreach ($cc_marital_status as $marital_status) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_marital_status']) && $children_detail['OoscChildrenTempDetail']['ocd_marital_status'] == $marital_status['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $marital_status['OoscDropdownContent']['odrc_id'] . '">' . $marital_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $marital_status['OoscDropdownContent']['odrc_id'] . '">' . $marital_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $disability_dependency = 'disabled';
                                                                    if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "2") {
                                                                        $disability_dependency = '';
                                                                    }
                                                                    ?>
                                                                    <select class="form-control select_tabular" name="is_child_disabled_<?php echo $counter; ?>" data-rule-mandatory="true" onchange="child_disablity_dependency(this)">
                                                                        <option value="">Select</option>
                                                                        <option value="1" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "1") echo 'selected'; ?>>No</option>
                                                                        <option value="2" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_disabled'] == "2") echo 'selected'; ?>>Yes</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="disability_type_<?php echo $counter; ?>" id="disability_type_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disability_dependency; ?>>
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_disability_type) && !empty($cc_disability_type)) {
                                                                            foreach ($cc_disability_type as $disability_type) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_disability_type']) && $children_detail['OoscChildrenTempDetail']['ocd_disability_type'] == $disability_type['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
                <td>
                <select class="form-control select_tabular" id="seeing_<?php echo $counter; ?>" name="seeing_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_seeing_status']) && $children_detail['OoscChildrenTempDetail']['ocd_seeing_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="hearing_<?php echo $counter; ?>" name="hearing_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_hearing_status']) && $children_detail['OoscChildrenTempDetail']['ocd_hearing_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="walking_<?php echo $counter; ?>" name="walking_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_walking_status']) && $children_detail['OoscChildrenTempDetail']['ocd_walking_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="fine_motor_<?php echo $counter; ?>" name="fine_motor_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status']) && $children_detail['OoscChildrenTempDetail']['ocd_fine_motor_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="communication_understanding_<?php echo $counter; ?>" name="communication_understanding_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status']) && $children_detail['OoscChildrenTempDetail']['ocd_comm_understanding_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="communication_being_understood_<?php echo $counter; ?>" name="communication_being_understood_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status']) && $children_detail['OoscChildrenTempDetail']['ocd_comm_understood_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="concentrating_<?php echo $counter; ?>" name="concentrating_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_concentrating_status']) && $children_detail['OoscChildrenTempDetail']['ocd_concentrating_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="accepting_change_<?php echo $counter; ?>" name="accepting_change_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status']) && $children_detail['OoscChildrenTempDetail']['ocd_accepting_change_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="controlling_behaviour_<?php echo $counter; ?>" name="controlling_behaviour_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_behaviour_status']) && $children_detail['OoscChildrenTempDetail']['ocd_behaviour_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="making_friends_<?php echo $counter; ?>" name="making_friends_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                    foreach ($cc_difficulty as $difficulty) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_making_friends_status']) && $children_detail['OoscChildrenTempDetail']['ocd_making_friends_status'] == $difficulty['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                                                                <?php
                                                                //"Work Status (During last 30 days)" is dependent upon "Is the child engaged in work ?".
                                                                $child_enagage_disable = 'disabled';
                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '2') {
                                                                    $child_enagage_disable = '';
                                                                }
                                                                ?>
                <select class="form-control select_tabular" name="is_engaged_dropdown_<?php echo $counter; ?>"  data-rule-mandatory="true" onchange="child_enagage_disable(this)">
                <option value="">Select</option>
                <option value="1" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '1') echo 'selected'; ?>>No</option>
                <option value="2" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work']) && $children_detail['OoscChildrenTempDetail']['ocd_is_child_engaged_work'] == '2') echo 'selected'; ?>>Yes</option>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" id="work_status_<?php echo $counter; ?>" name="work_status_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $child_enagage_disable; ?>>
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_engaged_work) && !empty($cc_engaged_work)) {
                                                                    foreach ($cc_engaged_work as $engaged_work) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days']) && $children_detail['OoscChildrenTempDetail']['ocd_work_status_last_30_days'] == $engaged_work['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="education_status_<?php echo $counter; ?>" data-rule-mandatory="true" onchange="edu_state(this);">
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_education_status) && !empty($cc_education_status)) {
                                                                            foreach ($cc_education_status as $education_status) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && $children_detail['OoscChildrenTempDetail']['ocd_education_status'] == $education_status['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
                                                                <td>
                                                                <?php
                                                                //Code commented and changes added by Harsh Agarwal as required in OOSC Jharkhand - on 24-Nov-2020
                                                                /* if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && ($children_detail['OoscChildrenTempDetail']['ocd_education_status'] == '47' || $children_detail['OoscChildrenTempDetail']['ocd_education_status'] == '48')) {
                                                                  $disabled = '';
                                                                  } else {
                                                                  $disabled = 'disabled';
                                                                  } */
                                                                /*if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && $children_detail['OoscChildrenTempDetail']['ocd_education_status'] != '45') {
                                                                    $disabled = '';
                                                                } else {
                                                                    $disabled = 'disabled';
                                                                }*/
                                                                ?>
                <select class="form-control select_tabular" name="enrolled_class_<?php echo $counter; ?>" <?php echo $disabled; ?>  data-rule-mandatory="true">
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_class) && !empty($cc_class)) {
                                                                    foreach ($cc_class as $class) {
                                                                        //if (isset($children_detail['OoscChildrenTempDetail']['ocd_education_status']) && isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && in_array($children_detail['OoscChildrenTempDetail']['ocd_education_status'], array('47', '48'))) {
                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_class']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolled_class'] == $class['OoscDropdownContent']['odrc_id']) {
                                                                                echo '<option selected value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            } else {
                                                                                echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                            }
                                                                        //} else {
                                                                        //    echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        //}
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" name="enrolled_institute_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_education_institute) && !empty($cc_education_institute)) {
                                                                    foreach ($cc_education_institute as $education_institute) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute']) && $children_detail['OoscChildrenTempDetail']['ocd_enrolled_institute'] == $education_institute['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                                                                <?php
                                                                //If commuting outside is selected yes then only transportation and school distance fields will be enabled.
                                                                $commuting_outside_dependent_disable = 'disabled';
                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '2') {
                                                                    $commuting_outside_dependent_disable = '';
                                                                }
                                                                ?>
                <select class="form-control select_tabular" name="is_commuting_outside_<?php echo $counter; ?>" data-rule-mandatory="true">
                <option value="">Select</option>
                <option value="1" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '1') echo 'selected'; ?>>No</option>
                <option value="2" <?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside']) && $children_detail['OoscChildrenTempDetail']['ocd_is_commuting_outside'] == '2') echo 'selected'; ?>>Yes</option>
                </select>
                </td>
                <td>
                <select class="form-control select_tabular" name="transport_mode_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable; ?>>
                <option value="">Select</option>
                                                                <?php
                                                                if (isset($cc_transport_mode) && !empty($cc_transport_mode)) {
                                                                    foreach ($cc_transport_mode as $transport_mode) {
                                                                        if (isset($children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport']) && $children_detail['OoscChildrenTempDetail']['ocd_mode_of_transport'] == $transport_mode['OoscDropdownContent']['odrc_id']) {
                                                                            echo '<option selected value="' . $transport_mode['OoscDropdownContent']['odrc_id'] . '">' . $transport_mode['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        } else {
                                                                            echo '<option value="' . $transport_mode['OoscDropdownContent']['odrc_id'] . '">' . $transport_mode['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                </select>
                </td>
                <td>
                <input type="text" class="form-control" name="school_distance_<?php echo $counter; ?>" value="<?php if (isset($children_detail['OoscChildrenTempDetail']['ocd_school_distance']) && !empty($children_detail['OoscChildrenTempDetail']['ocd_school_distance'])) echo $children_detail['OoscChildrenTempDetail']['ocd_school_distance']; ?>" style="width:200px;"  data-rule-mandatory="true"  <?php echo $commuting_outside_dependent_disable; ?>/>
                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="dropout_class_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_class) && !empty($cc_class)) {
                                                                            foreach ($cc_class as $class) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_dropout_class']) && $children_detail['OoscChildrenTempDetail']['ocd_dropout_class'] == $class['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="covid_status_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_covid_status) && !empty($cc_covid_status)) {
                                                                            foreach ($cc_covid_status as $covid_status) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_covid_status']) && $children_detail['OoscChildrenTempDetail']['ocd_covid_status'] == $covid_status['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                                } else {
                                                                                    echo '<option value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="covid_impact_reason_<?php echo $counter;?>" data-rule-mandatory="true" <?php echo $covid_status_dependent_disable; ?>>
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        if (isset($cc_covid_impact_reason) && !empty($cc_covid_impact_reason)) {
                                                                            foreach ($cc_covid_impact_reason as $covid_impact_reason) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_covid_impact_reason'] == $covid_impact_reason['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                } else {
                                                                                    echo '<option value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular multiselectCheckbox" multiple="multiple" name="child_status_<?php echo $counter; ?>[]" data-rule-mandatory="true">
                                                                        <option value="">Select</option>
                                                                        <?php
                                                                        
                                                                        $ocdChildStatusArray = array();
                                                                        if(isset($children_detail['OoscChildrenTempDetail']['ocd_child_status'])){
                                                                                $ocdChildStatusArray = explode(',', $children_detail['OoscChildrenTempDetail']['ocd_child_status']);
                                                                        }
                                                                        
                                                                        if (isset($cc_child_status) && !empty($cc_child_status)) {
                                                                            foreach ($cc_child_status as $child_status) {
                                                                                
                                                                                if (in_array($child_status['OoscDropdownContent']['odrc_id'], $ocdChildStatusArray)) {
                                                                                    echo '<option selected value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="reason1_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                        <?php
                                                                        if (isset($cc_reason) && !empty($cc_reason)) {
                                                                            foreach ($cc_reason as $reason) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_first_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_first_reason'] == $reason['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control select_tabular" name="reason2_<?php echo $counter; ?>" <?php echo $disabled; ?>>
                                                                        <?php
                                                                        if (isset($cc_reason) && !empty($cc_reason)) {
                                                                            foreach ($cc_reason as $reason) {
                                                                                if (isset($children_detail['OoscChildrenTempDetail']['ocd_second_reason']) && $children_detail['OoscChildrenTempDetail']['ocd_second_reason'] == $reason['OoscDropdownContent']['odrc_id']) {
                                                                                    echo '<option selected value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                } else {
                                                                                    echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                
                                                                <td>
                                                                    <select class="form-control select_tabular" id="plan_enrolment_status_<?php echo $counter;?>" name="plan_enrolment_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                            <option value="">Select Enrolment Status</option>
                                                                            <?php
                                                                            if (isset($pi_enrol_plan) && !empty($pi_enrol_plan)) {
                                                                                    foreach ($pi_enrol_plan as $enrol_plan) {
                                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan']) && $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan'] == $enrol_plan['OoscDropdownContent']['odrc_id']) {
                                                                                                    echo '<option selected value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                            } else {
                                                                                                    echo '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                            }
                                                                                    }
                                                                            }
                                                                            ?>
                                                                    </select>
                                                                </td>
                                                                
                                                                <td>
                                                                    <select class="form-control select_tabular" id="plan_enrolment_duration_<?php echo $counter;?>" name="plan_enrolment_duration_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                            <option value="">Select Duration</option>
                                                                            <?php
                                                                            if (isset($pi_enrol_plan_duration) && !empty($pi_enrol_plan_duration)) {
                                                                                    foreach ($pi_enrol_plan_duration as $enrol_plan_duration) {
                                                                                            if (isset($children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration']) && $children_detail['OoscChildrenTempDetail']['ocd_enrol_plan_duration'] == $enrol_plan_duration['OoscDropdownContent']['odrc_id']) {
                                                                                                    echo '<option selected value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                            } else {
                                                                                                    echo '<option value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                            }
                                                                                    }
                                                                            }
                                                                            ?>
                                                                    </select>
                                                                </td>
                                                                
                                                            </tr>
                                                            <?php
                                                            $counter++;
                                                        }
                                                    } else {
                                                        ?>
                                                        <tr id="clone_<?php echo $counter; ?>">
                                                            <td>
                                                                <input type="text" readonly class="form-control" name="household_code_<?php echo $counter; ?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_household_code']; ?>" />
                                                                <input type="hidden" name="child_survey_id_<?php echo $counter; ?>" value="<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id']; ?>" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="s_no_<?php echo $counter; ?>" data-rule-digit="true" data-rule-requiredMin1Max50="true" value="" style="width:70px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="child_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="father_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="mother_name_<?php echo $counter; ?>" data-rule-requiredMin2Max255="true" value="" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular"  onchange="aadhar_dependency(this)" name="aadhar_status_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_aadhar_status) && !empty($cc_aadhar_status)) {
                                                                        foreach ($cc_aadhar_status as $aadhar_status) {
                                                                            echo '<option value="' . $aadhar_status['OoscDropdownContent']['odrc_id'] . '">' . $aadhar_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
<!--                                                            <td>
                                                                <?php
                                                                //$aadhar_number_disable = 'disabled';
                                                                ?>
                                                                <input type="text" class="form-control" name="aadhar_number_<?php echo $counter; ?>" value="" style="width:200px;" data-rule-aadharNumber="true" <?php echo $aadhar_number_disable; ?>/>
                                                            </td>-->
                                                            <td>
                                                                <input type="text" class="form-control pickadate-accessibility" name="dob_<?php echo $counter; ?>" data-rule-mandatory="true" value="" style="width:200px;" />
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="dob_verification_source_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_dob_verification_source) && !empty($cc_dob_verification_source)) {
                                                                        foreach ($cc_dob_verification_source as $dob_verification_source) {
                                                                            echo '<option value="' . $dob_verification_source['OoscDropdownContent']['odrc_id'] . '">' . $dob_verification_source['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="age_<?php echo $counter; ?>" data-rule-digit="true" data-rule-manadatory="true" value="" style="width:100px;" readonly/>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="child_gender_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <option value="1">Male</option>
                                                                    <option value="2">Female</option>
                                                                    <option value="3">Transgender</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="marital_status_<?php echo $counter; ?>" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_marital_status) && !empty($cc_marital_status)) {
                                                                        foreach ($cc_marital_status as $marital_status) {
                                                                            echo '<option value="' . $marital_status['OoscDropdownContent']['odrc_id'] . '">' . $marital_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $disability_dependency = 'disabled';
                                                                ?>
                                                                <select class="form-control select_tabular" name="is_child_disabled_<?php echo $counter; ?>" data-rule-mandatory="true" onchange="child_disablity_dependency(this)">
                                                                    <option value="">Select</option>
                                                                    <option value="1">No</option>
                                                                    <option value="2">Yes</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="disability_type_<?php echo $counter; ?>" id="disability_type_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disability_dependency; ?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_disability_type) && !empty($cc_disability_type)) {
                                                                        foreach ($cc_disability_type as $disability_type) {
                                                                            echo '<option value="' . $disability_type['OoscDropdownContent']['odrc_id'] . '">' . $disability_type['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
            <td>
            <select class="form-control select_tabular" id="seeing_<?php echo $counter; ?>" name="seeing_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="hearing_<?php echo $counter; ?>" name="hearing_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="walking_<?php echo $counter; ?>" name="walking_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="fine_motor_<?php echo $counter; ?>" name="fine_motor_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="communication_understanding_<?php echo $counter; ?>" name="communication_understanding_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="communication_being_understood_<?php echo $counter; ?>" name="communication_being_understood_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="concentrating_<?php echo $counter; ?>" name="concentrating_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="accepting_change_<?php echo $counter; ?>" name="accepting_change_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="controlling_behaviour_<?php echo $counter; ?>" name="controlling_behaviour_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="making_friends_<?php echo $counter; ?>" name="making_friends_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_difficulty) && !empty($cc_difficulty)) {
                                                                foreach ($cc_difficulty as $difficulty) {
                                                                    echo '<option value="' . $difficulty['OoscDropdownContent']['odrc_id'] . '">' . $difficulty['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
                                                            <?php
                                                            //"Work Status (During last 30 days)" is dependent upon "Is the child engaged in work ?".
                                                            $child_enagage_disable = 'disabled';
                                                            ?>
            <select class="form-control select_tabular" name="is_engaged_dropdown_<?php echo $counter; ?>"  data-rule-mandatory="true" onchange="child_enagage_disable(this)">
            <option value="">Select</option>
            <option value="1">No</option>
            <option value="2">Yes</option>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" id="work_status_<?php echo $counter; ?>" name="work_status_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $child_enagage_disable; ?>>
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_engaged_work) && !empty($cc_engaged_work)) {
                                                                foreach ($cc_engaged_work as $engaged_work) {
                                                                    echo '<option value="' . $engaged_work['OoscDropdownContent']['odrc_id'] . '">' . $engaged_work['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="education_status_<?php echo $counter; ?>" data-rule-mandatory="true" onchange="edu_state(this);">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_education_status) && !empty($cc_education_status)) {
                                                                        foreach ($cc_education_status as $education_status) {
                                                                            echo '<option value="' . $education_status['OoscDropdownContent']['odrc_id'] . '">' . $education_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <!--Code Uncommented by Arihant Jain as needed in OOSC Gujarat - on 23-Dec-2020-->
            <td>
                                                            <?php
                                                            $disabled = 'disabled';
                                                            ?>
            <select class="form-control select_tabular" name="enrolled_class_<?php echo $counter; ?>" <?php echo $disabled; ?>  data-rule-mandatory="true">
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_class) && !empty($cc_class)) {
                                                                foreach ($cc_class as $class) {
                                                                    echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" name="enrolled_institute_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_education_institute) && !empty($cc_education_institute)) {
                                                                foreach ($cc_education_institute as $education_institute) {
                                                                    echo '<option value="' . $education_institute['OoscDropdownContent']['odrc_id'] . '">' . $education_institute['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
                                                            <?php
                                                            //If commuting outside is selected yes then only transportation and school distance fields will be enabled.
                                                            $commuting_outside_dependent_disable = 'disabled';
                                                            ?>
            <select class="form-control select_tabular" name="is_commuting_outside_<?php echo $counter; ?>" data-rule-mandatory="true">
            <option value="">Select</option>
            <option value="1">No</option>
            <option value="2">Yes</option>
            </select>
            </td>
            <td>
            <select class="form-control select_tabular" name="transport_mode_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable; ?>>
            <option value="">Select</option>
                                                            <?php
                                                            if (isset($cc_transport_mode) && !empty($cc_transport_mode)) {
                                                                foreach ($cc_transport_mode as $transport_mode) {
                                                                    echo '<option value="' . $transport_mode['OoscDropdownContent']['odrc_id'] . '">' . $transport_mode['OoscDropdownValue']['odv_value'] . '</option>';
                                                                }
                                                            }
                                                            ?>
            </select>
            </td>
            <td>
            <input type="text" class="form-control" name="school_distance_<?php echo $counter; ?>" value="" style="width:200px;"  data-rule-mandatory="true" <?php echo $commuting_outside_dependent_disable; ?>/>
            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="dropout_class_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_class) && !empty($cc_class)) {
                                                                        foreach ($cc_class as $class) {
                                                                            echo '<option value="' . $class['OoscDropdownContent']['odrc_id'] . '">' . $class['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="covid_status_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_covid_status) && !empty($cc_covid_status)) {
                                                                        foreach ($cc_covid_status as $covid_status) {
                                                                            echo '<option value="'.$covid_status['OoscDropdownContent']['odrc_id'].'">'.$covid_status['OoscDropdownValue']['odv_value'].'</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="covid_impact_reason_<?php echo $counter;?>" data-rule-mandatory="true" disabled>
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_covid_impact_reason) && !empty($cc_covid_impact_reason)) {
                                                                        foreach ($cc_covid_impact_reason as $covid_impact_reason) {
                                                                            echo '<option value="'.$covid_impact_reason['OoscDropdownContent']['odrc_id'].'">'.$covid_impact_reason['OoscDropdownValue']['odv_value'].'</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular multiselectCheckbox" multiple="multiple" name="child_status_<?php echo $counter; ?>[]" data-rule-mandatory="true">
                                                                    <option value="">Select</option>
                                                                    <?php
                                                                    if (isset($cc_child_status) && !empty($cc_child_status)) {
                                                                        foreach ($cc_child_status as $child_status) {
                                                                            echo '<option value="' . $child_status['OoscDropdownContent']['odrc_id'] . '">' . $child_status['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="reason1_<?php echo $counter; ?>" data-rule-mandatory="true" <?php echo $disabled; ?>>
                                                                    <?php
                                                                    if (isset($cc_reason) && !empty($cc_reason)) {
                                                                        foreach ($cc_reason as $reason) {
                                                                            echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" name="reason2_<?php echo $counter; ?>" <?php echo $disabled; ?>>
                                                                    <?php
                                                                    if (isset($cc_reason) && !empty($cc_reason)) {
                                                                        foreach ($cc_reason as $reason) {
                                                                            echo '<option value="' . $reason['OoscDropdownContent']['odrc_id'] . '">' . $reason['OoscDropdownValue']['odv_value'] . '</option>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="plan_enrolment_status_<?php echo $counter;?>" name="plan_enrolment_status_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                        <option value="">Select Enrolment Status</option>
                                                                        <?php
                                                                        if (isset($pi_enrol_plan) && !empty($pi_enrol_plan)) {
                                                                                foreach ($pi_enrol_plan as $enrol_plan) {
                                                                                        echo '<option value="' . $enrol_plan['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan['OoscDropdownValue']['odv_value'] . '</option>';
                                                                                }
                                                                        }
                                                                        ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control select_tabular" id="plan_enrolment_duration_<?php echo $counter;?>" name="plan_enrolment_duration_<?php echo $counter;?>" data-rule-mandatory="true">
                                                                        <option value="">Select Duration</option>
                                                                        <?php
                                                                        if (isset($pi_enrol_plan_duration) && !empty($pi_enrol_plan_duration)) {
                                                                                foreach ($pi_enrol_plan_duration as $enrol_plan_duration) {
                                                                                        echo '<option value="' . $enrol_plan_duration['OoscDropdownContent']['odrc_id'] . '">' . $enrol_plan_duration['OoscDropdownValue']['odv_value'] . '</option>';       
                                                                                }
                                                                        }
                                                                        ?>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        $counter++;
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                </div>
                            </div>
                        </div>
                        <!--added a note to let the user know that the OOSC survey should also be completed before approving/disapproving the survey. By Saurav Choudhary on 28-Dec-2021-->
                        <br><small class="display-block"><i class="icon-info22 position-left"></i> Before approving/disapproving the survey, kindly ensure that the survey of associated OOSC (if any) is also completed </small>
                        <?php //BOC: Added the HTML to capture the reason of disapproval. It will be intially disabled and hidden. It will activate if user click on the "Disapprove" button.
                        //Made changes by Arihant Jain on 04-Dec-2020 to select reason from the predefined dropdown. In case of other selected, ask reason for the same
                        ?>
                        <div class="disapproval-reason-div row hide">
                            <h6 class="panel-title mt-20 mb-20 form-wizard-title text-semibold">Disapproval Reason </h6>
                            <div class="form-group" style="pointer-events: revert;">
                                <label for="disapproval_reason">Select Disapproval Reason</label><br>
                                <select type="text" class="form-control" id="disapproval_reason" name="disapproval_reason" data-rule-mandatory="true" disabled onchange="changeDisapprovalReasonDrodown();">
                                    <option value="">Select Disapproval Reason</option>
                                    <?php
                                    if (isset($cc_disapproval_reasons) && !empty($cc_disapproval_reasons)) {
                                        foreach ($cc_disapproval_reasons as $cc_disapproval_reason) {
                                            echo '<option value="' . $cc_disapproval_reason['OoscDropdownContent']['odrc_id'] . '">' . $cc_disapproval_reason['OoscDropdownValue']['odv_value'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <form name="formDisapprovalReason" id="formDisapprovalReason" class="validateJs" enctype="multipart/form-data" method="post">
                                <div class="disapproval-reason-other-div hide" class="form-group" style="pointer-events: revert;">
                                    <label for="disapproval_reason_other">Fill the Disapproval Reason</label>
                                    <textarea class="form-control" id="disapproval_reason_other" data-rule-mandatory="true" rows="3" disabled></textarea>
                                </div>
                            </form>
                        </div>
                        <?php //EOC: Added the HTML to capture the reason of disapproval. It will be intially disabled and hidden. It will activate if user click on the "Disapprove" button.?>
                        <div class="row">
                            <div class="col-sm-12 mt-20 mb-20 text-center">
                                <?php
                                //Cancel button
                                echo $this->Html->link('Cancel', array('controller' => 'survey', 'action' => 'householdList'), array('class' => 'btn btn-default mr-10'));
                                
                                //BOC: Made changes to show the "Disapprove" button, if the data is not disapproved. By Akash Roshan On 10-November-2020 PM ID: 119820
                                if($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] != 3) {
                                ?>
                                    <input type="button" class="btn btn-danger mr-10" name="submit" id="submit" value="Disapprove" onclick="approvalAndSendNotification(<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id'];?>, 3)" />
                                <?php
                                }
                                //EOC: Made changes to show the "Disapprove" button, if the data is not disapproved. By Akash Roshan On 10-November-2020 PM ID: 119820
                                //BOC: Made changes to show the "Approve" button, if the data is not approved yet. By Akash Roshan On 10-November-2020 PM ID: 119820
                                if($survey_details['OoscHouseholdTempDetail']['ohd_approval_status'] != 2) {
                                ?>
                                    <input type="button" class="btn btn-success" name="submit" id="submit" value="Approve" onclick="approvalAndSendNotification(<?php echo $survey_details['OoscHouseholdTempDetail']['ohd_id'];?>)" />
                                <?php
                                }
                                //EOC: Made changes to show the "Approve" button, if the data is not approved yet. By Akash Roshan On 10-November-2020 PM ID: 119820
                                ?>
                            </div>
                        </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
    //Function to approve/disapprove the data and save notification for the surveyor.
    function approvalAndSendNotification(surveyId, is_approve = 2) {
        if(surveyId != '') {
            var current_index = 1;
            $(".validation-error-label").remove();
            //Show loader and its overlay
            $(".loader-overlay").show();
            $(".loader").show();
            var disapprove_reason = '';
            <?php //It will show the Disapprove Reason fields to user and fetch the diapproval reason?>
            if(is_approve == '3') {
                //Showing the disapprove reason.
                $('.disapproval-reason-div').removeClass('hide');
                $('#disapproval_reason').prop("disabled", false);
                
                var selected_option = $('#disapproval_reason option').filter(':selected').text();
                if(selected_option == 'Select Disapproval Reason'){
                    $(".loader-overlay").hide();
                    $(".loader").hide();
                }else if(selected_option == 'Other'){
                    if ($("#formDisapprovalReason").valid()) {
                        disapprove_reason = $('#disapproval_reason_other').val();
                    } else {
                        $(".loader-overlay").hide();
                        $(".loader").hide();
                    }
                }else{
                    disapprove_reason = selected_option;
                }
            }
            
            if(is_approve == '2' || (is_approve == '3' &&  disapprove_reason != '')) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'approvalAndSendNotification')); ?>",
                    data: {
                            surveyId : surveyId,
                            is_approve: is_approve,
                            disapprove_reason: disapprove_reason,
                        },
                    complete: function () {
                        $(".loader-overlay").hide();
                        $(".loader").hide();
                    },
                    success: function (data) {
                        data = data.trim();
                        if (data != '') {
                            if (data == 'error') {
                                $("#top_div").before('<div class="alert alert-danger no-border"><button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only">Close</span></button>'+data+'</div>');
                                setTimeout(function() { $(".alert-danger").fadeOut( "slow" ); }, 10000);
                            } else if (data == 'success') {
                                location.href = "<?php echo $this->Html->url(array('controller' => 'survey', 'action' => 'householdList')); ?>";
                            }
                        }
                    },
                    error: function (xhr, ajaxOptions, thrownError) {

                    }
                });
            }
        }
        return false;
    }
    
    function changeDisapprovalReasonDrodown(){
        var selected_option = $('#disapproval_reason option').filter(':selected').text();
        if(selected_option == 'Other'){
            $('.disapproval-reason-other-div').removeClass('hide');
            $('#disapproval_reason_other').prop("disabled", false);
        }else{
            $('.disapproval-reason-other-div').addClass('hide');
            $('#disapproval_reason_other').prop("disabled", true);
        }
    }
    
</script>
