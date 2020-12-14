<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscUser', array("id" => "add_user"));
		//Removed code to enable/disable fields and added it for each fields separately.
                //BOC: Made changes not to show all users when page is loaded. While it will be on search in case of create and selected user in case of edit
                //Made these changes by Arihant Jain on 30-August-2020
                //Edit User Area case
                if (isset($userInfo['OoscUser'])) {
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>User<span class="text-danger"> *</span></label>
			    <?php //Called function validate the school so that school can not assign to multiple surveyor.?>
                            <select class="form-control select" name="data[OoscUser][user]" id="user" data-rule-mandatory=true onchange="validate_school()">
                                <option value="<?php echo $userInfo['OoscUser']['ou_id']; ?>" selected="selected"><?php echo $userInfo['OoscUser']['ou_user_first_name'] . ' ' . $userInfo['OoscUser']['ou_user_last_name'] . '('.$userInfo['OoscUser']['ou_user_unique_code'].') - ' . $userInfo['OoscUserType']['out_user_type']; ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                <?php
                }else{
                //Create User Area case
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>User<span class="text-danger"> *</span> <i><?php echo "(Search User Name)"; ?></i></label>
                            <select class="user_select form-control" name="data[OoscUser][user]" id="user" data-rule-mandatory=true onchange="set_user_area_fields(this.value)">
                                <option value="" selected="selected">Select User</option>
                            </select>
                            <input type="hidden" name="user_select_url" id="user_select_url" value="<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'users_on_search_term')); ?>" />
                        </div>
                    </div>
                </div>
                <?php }
                //EOC: Made changes not to show all users when page is loaded. While it will be on search in case of create and selected user in case of edit
                ?>
                <!--- row Begins Here -->
                <div class="row">
                    <?php
                    // District
                    $district_options = array();
                    if(isset($district_details) && !empty($district_details)){
                        foreach($district_details as $district_detail){
                              $district_options[$district_detail['OoscDistrict']['od_id']] = $district_detail['OoscDistrict']['od_district_name'];
                        }
                    }?>
                    <?php
                    echo $this->Form->input('district_id', 
                            array(
                                'options' => $district_options, 
                                'class' => 'form-control select', 
                                'id' => 'district', 
                                'label' => 'District <span class="text-danger"> *</span>', 
                                'data-rule-mandatory' => 'true',
                                'div' => array('class' => 'form-group col-md-6'), 
                                'value'=> isset($user_area_details['OoscUserArea']['oua_district_id']) ? $user_area_details['OoscUserArea']['oua_district_id'] : '',
                                'onchange' =>'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,false,\'\')',
                                'empty' => 'Select District'
                            )
                        );

                    ?> 
                    
                    <div class="form-group col-md-6">
                        <?php
                        // Blocks
                        $block_options = array();
                        if (isset($block_details) && !empty($block_details)) {
                            foreach ($block_details as $block_detail) {
                                $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                            }
                        }
                        //Block Disable attribute for all excet the district officer.
                        $disable_block = 'false';
                        if(isset($userInfo) && $userInfo['OoscUser']['ou_user_type_id'] == '3') {
                            $disable_block = 'true';
                        }
                        echo $this->Form->input(
                                'block', array('options' => $block_options, 'id' => 'block', 'class' => 'form-control select', 'label' => 'Block<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-mandatory' => 'true', 'value' => isset($user_area_details['OoscUserArea']['oua_block_id']) ? $user_area_details['OoscUserArea']['oua_block_id'] : '',
                                'disabled' => $disable_block,
                                'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\')', 'empty' => 'Select Block'
                                )
                        );
                        ?>
                        <?php
                        if (isset($block_name_error) && !empty($block_name_error)) { ?>
                                    <label id="block_name-error" class="validation-error-label" for="block_name"><?php echo $block_name_error; ?></label>
                            <?php  
                            }
                            ?>
                    </div>
                </div>
                <!-- .row Ends Here -->
                <!--- row Begins Here -->
                <div class="row">
                    <div class="form-group col-md-6">
                    <?php
                    // Clusters
                    $cluster_options = array();
                    if (isset($cluster_details) && !empty($cluster_details)) {
                        foreach ($cluster_details as $cluster_detail) {
                            $cluster_options[$cluster_detail['OoscCluster']['oc_id']] = $cluster_detail['OoscCluster']['oc_cluster_name'];
                        }
                    }
                    $disable_cluster = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4'))) {
                        $disable_cluster = 'true';
                    }
                    echo $this->Form->input(
                            'cluster', array('options' => $cluster_options, 'id' => 'cluster', 'class' => 'form-control select', 'label' => 'Cluster<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'value' => isset($user_area_details['OoscUserArea']['oua_cluster_id']) ? $user_area_details['OoscUserArea']['oua_cluster_id'] : '',
                                'data-rule-mandatory' => 'true',
                                'disabled' => $disable_cluster,
                                'onchange' =>'get_panchayats_by_cluster(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByCluster")).'\', this.value, \'panchayat\', false, false, \'\', 0)', 'empty' => 'Select Cluster'
                            )
                    );
                    ?>
                    <?php
                    if (isset($cluster_name_error) && !empty($cluster_name_error)) { ?>
                                <label id="cluster_name-error" class="validation-error-label" for="cluster_name"><?php echo $cluster_name_error; ?></label>
                        <?php  
                        }
                        ?>
                    </div>
                    <div class="form-group col-md-6">
                    <?php
                    // Panchayat
                    $panchayat_options = array();
                    if (isset($panchayat_details) && !empty($panchayat_details)) {
                        foreach ($panchayat_details as $panchayat_detail) {
                            $panchayat_options[$panchayat_detail['OoscPanchayat']['op_id']] = $panchayat_detail['OoscPanchayat']['op_panchayat_name'];
                        }
                    }
                    $disable_panchayat = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4', '5', '6'))) {
                        $disable_panchayat = 'true';
                    }
                    echo $this->Form->input(
                            'panchayat', array('options' => $panchayat_options, 'id' => 'panchayat', 'class' => 'form-control select', 'label' => 'Panchayat<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'value' => isset($user_area_details['OoscUserArea']['oua_panchayat_id']) ? $user_area_details['OoscUserArea']['oua_panchayat_id'] : '',
                                'data-rule-mandatory' => 'true',
                                'onchange' =>'get_villages_by_panchayat(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByPanchayat")).'\', this.value, \'village\', false, false, \'\', 0)',
                                'empty' => 'Select Panchayat',
                                'disabled' => $disable_panchayat,
                            )
                    );
                    ?>
                    <?php
                    if (isset($panchayat_name_error) && !empty($panchayat_name_error)) { ?>
                                <label id="panchayat_name-error" class="validation-error-label" for="panchayat_name"><?php echo $panchayat_name_error; ?></label>
                        <?php  
                        }
                        ?>
                    </div>
                </div>
                <!-- .row Ends Here -->
                <!--- row Begins Here -->
                <div class="row">
                    <div class="form-group col-md-6">
                    <?php
                    // Villages
                    $village_options = array();
                    if (isset($village_details) && !empty($village_details)) {
                        foreach ($village_details as $village_detail) {
                            $village_options[$village_detail['OoscVillage']['ov_id']] = $village_detail['OoscVillage']['ov_village_name'];
                        }
                    }
                    $disable_village = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4', '5', '6'))) {
                        $disable_village = 'true';
                    }
                    echo $this->Form->input(
                            'village', array('options' => $village_options, 'id' => 'village', 'class' => 'form-control select', 'label' => 'Village<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-mandatory' => 'true', 'value' => isset($user_area_details['OoscUserArea']['oua_village_id']) ? $user_area_details['OoscUserArea']['oua_village_id'] : '',
                                'onchange' =>'get_habitations(\''.$this->Html->url(array("controller" => "systems", "action" => "getHabitations")).'\', this.value, \'habitation\',false,false,\'\'),get_schools_by_village(\''.$this->Html->url(array("controller" => "systems", "action" => "getSchoolsByVillage")).'\', this.value, \'school\',false,false,\'\')',
                                'empty' => 'Select Village',
                                'disabled' => $disable_village,
                            )
                    );
                    ?>
                    <?php
                    if (isset($village_name_error) && !empty($village_name_error)) { ?>
                                <label id="village_name-error" class="validation-error-label" for="village_name"><?php echo $village_name_error; ?></label>
                        <?php  
                        }
                        ?>
                    </div>
                    <div class="form-group col-md-6">
                    <?php
                    // Habitations
                    $habitation_options = array();
                    if (isset($habitation_details) && !empty($habitation_details)) {
                        foreach ($habitation_details as $habitation_detail) {
                            $habitation_options[$habitation_detail['OoscHabitation']['oh_id']] = $habitation_detail['OoscHabitation']['oh_habitation_name'];
                        }
                    }
                    $disable_habitation = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4', '5', '6'))) {
                        $disable_habitation = 'true';
                    }
                    echo $this->Form->input(
                            'habitation', array('options' => $habitation_options, 'id' => 'habitation', 'class' => 'form-control select', 'label' => 'Tola<span class="text-danger"> *</span>', 'div' => array('class' => 'form-group'), 'data-rule-mandatory' => 'true', 'value' => isset($user_area_details['OoscUserArea']['oua_habitation_id']) ? $user_area_details['OoscUserArea']['oua_habitation_id'] : '',
                            'empty' => 'Select Tola',
                            'disabled' => $disable_habitation,
                            )
                    );
                    ?>
                    <?php
                    if (isset($habitation_name_error) && !empty($habitation_name_error)) { ?>
                                <label id="habitation_name-error" class="validation-error-label" for="habitation_name"><?php echo $habitation_name_error; ?></label>
                        <?php  
                        }
                        ?>
                    </div>
                    <div class="form-group school-div col-md-6">
                    <?php
                    // School
                    $school_options = array();
                    if (isset($school_details) && !empty($school_details)) {
                        foreach ($school_details as $school_detail) {
                            $school_options[$school_detail['OoscDiseCode']['odc_id']] = $school_detail['OoscDiseCode']['odc_school_name'];
                        }
                    }
                    $disable_school = 'false';
                    if(isset($userInfo) && in_array($userInfo['OoscUser']['ou_user_type_id'], array('3', '4', '5', '6'))) {
                        $disable_school = 'true';
                    }
                    echo $this->Form->input(
                            'school', array(
                                'options' => $school_options, 
                                'id' => 'school', 
                                'class' => 'form-control select', 
                                'label' => 'School<span class="text-danger"> *</span>', 
                                'div' => array('class' => 'form-group'), 
                                'data-rule-mandatory' => 'true', 
                                'value' => isset($user_area_details['OoscUserArea']['oua_dise_code_id']) ? $user_area_details['OoscUserArea']['oua_dise_code_id'] : '', 
                                'disabled' => $disable_school,
                                'empty' => 'Select School',
                                'onchange' => 'validate_school()',
                            )
                    );
                    ?>
                    <?php
                    if (isset($school_name_error) && !empty($school_name_error)) { ?>
                            <label id="school-error" class="validation-error-label" for="school"><?php echo $school_name_error; ?></label>
                    <?php  
                    }
                    ?>
                    </div>
                </div>
                <!-- .row Ends Here -->

                <?php
                echo $this->Form->submit(
                        'Submit', array('div' => array('class' => 'form-group text-center mt-lg'), 'class' => 'btn btn-primary', 'onclick' => 'return validate_school()')
                );
                echo $this->Form->end();
                ?>
            </div>
        </div>
    </div>
</div>
<script>
    <?php
    ///////////////////////////////////////////////////////////////////////////
    /* Start:
     * Function Name: validate_school
     * Purpose: This function will ensure that school will not mapped to multiple surveyor users.
     * RETURN VALUES:
     *   N/A
     * CALLED FROM:
     *   1. \app\View\Users\add_user_area.ctp
      ////////////////////////CHANGE LOG/////////////////////////////////////////
     * -------------------------------------------------------------------------
     * By: Akash Roshan
     * Date: 18-November-2020
     * PM ID: 119820
     * CHANGES: FIRST WRITE-UP
     * -------------------------------------------------------------------------
      ///////////////////////////////////////////////////////////////////////////
     */
    ?>
    function validate_school() {
        var return_message = false;
        var dise_code_id = $("#school").val();
        var user_id = '';
        var is_surveyor = '';
        var selected_user = '';
        if($('#user').select2('data')[0].name) {
            selected_user = $('#user').select2('data')[0].name;//Fetching label of the select value.
        } else if($('#user').select2('data')[0].text) {
            selected_user = $('#user').select2('data')[0].text;//Fetching label of the select value.
        }
        if(selected_user != '') {
            //Checking that selected user is surveyor type
            if (selected_user.toLowerCase().indexOf('- surveyor') != -1) {
                is_surveyor = true;
                user_id = $('#user').select2('data')[0].id;
            }
            //Checking for validation if dound surevyor user and school has selected
            if(dise_code_id && is_surveyor && user_id) {
                $(".validation-error-label").remove();//removing all old validation error message.
                
                //Ajax request to validate the dise code allocated to any surveyor or not.
                $(".loader-overlay").show();
                $(".loader").show();
                $.ajax({
                        type: "POST",
                        url: "<?php echo $this->Html->url(array('controller' => 'users', 'action' => 'schoolAllocatedOtherSurveyor')); ?>",
                        data: 'user_id='+user_id + '&dise_code_id='+dise_code_id,
                        async: false,
                        complete: function () {
                            $(".loader-overlay").hide();
                            $(".loader").hide();
                        },
                        success: function (data) {
                            if (data != '') {
                                //Adding error message label.
                                $(".school-div").append('<label id="school-error" class="validation-error-label" for="school">This school is already allocated to another surveyor!</label>');
                                return_message = false;
                            } else {
                                return_message = true;
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            
                        }
                    });
            }
            else {
                return_message = true;
            }
        }
        return return_message;
    }
    <?php
    /* End:
     * Function Name: validate_school
     * PM ID: 119820
     */
    ?>
</script>