<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscDiseCode', array('id' => 'add_dise_code'));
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
                            'label' => 'District <span class="text-danger"> *</span>', 
                            'data-rule-mandatory' => 'true',
                            'div' => array('class' => 'form-group col-md-6'), 
                            'value'=> isset($disecode_details['OoscDiseCode']['odc_district_id']) && !empty($disecode_details['OoscDiseCode']['odc_district_id']) ? $disecode_details['OoscDiseCode']['odc_district_id'] : '',
                            'onchange' => 'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,false,\'\')',
                            'empty' => 'Select District'
                        )
                    );
                
                ?> 
                <div class="row" style="margin-left: 0px!important;">
                <div class="form-group col-md-6">
                <?php                                    
                // Assembly
                $assembly_options = array();
                if (isset($assembly_details)) {
                    foreach ($assembly_details as $assembly) {
                        $assembly_options[$assembly['OoscAssembly']['oa_id']] = $assembly['OoscAssembly']['oa_assembly_name'];
                    }
                }
                echo $this->Form->input('assembly', array(
                        'options' => $assembly_options,
                        'class'=>'form-control select',
                        'id' => 'assembly',
                        //'label' => 'Assembly<span class="text-danger"> *</span>',
                        'label' => 'Assembly',
                        'div' => array('class' => 'form-group'),
                        //'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_assembly_id']) ? $disecode_details['OoscDiseCode']['odc_assembly_id'] : 0,
                        'empty' => 'Select Assembly'
                    )
                );
                ?>
                <?php
                if (isset($assembly_name_error) && !empty($assembly_name_error)) { ?>
                    <label id="assembly_name-error" class="validation-error-label" for="assembly_name"><?php echo $assembly_name_error; ?></label>
                <?php
                }
                ?>
                </div>
                </div>
                <div class="row" style="margin-left: 0px!important;">
                <div class="form-group col-md-6">
                <?php
                // CDBlock
                $cdblock_options = array();
                if (isset($cdblock_details)) {
                    foreach ($cdblock_details as $cdblock) {
                        $cdblock_options[$cdblock['OoscCdblock']['ocb_id']] = $cdblock['OoscCdblock']['ocb_cdblock_name'];
                    }
                }
                echo $this->Form->input('cdblock', array(
                        'options' => $cdblock_options,
                        'class'=>'form-control select',
                        'id' => 'cdblock',
                        //'label' => 'CDBlock<span class="text-danger"> *</span>',
                        'label' => 'CDBlock',
                        'div' => array('class' => 'form-group'),
                        //'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_cdblock_id']) ? $disecode_details['OoscDiseCode']['odc_cdblock_id'] : 0,
                        'empty' => 'Select CDBlock'
                    )
                );
                ?>
                <?php
                if (isset($cdblock_name_error) && !empty($cdblock_name_error)) { ?>
                    <label id="cdblock_name-error" class="validation-error-label" for="cdblock_name"><?php echo $cdblock_name_error; ?></label>
                <?php
                }
                ?>
                </div>
                
                <div class="form-group col-md-6">
                <?php
                // Blocks
                $block_options = array();
                if (isset($block_details) && !empty($block_details)) {
                    foreach ($block_details as $block_detail) {
                        $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input(
                    'block', array(
                        'options' => $block_options, 
                        'id' => 'block', 
                        'class' => 'form-control select', 
                        'label' => 'Zone<span class="text-danger"> *</span>', 
                        'div' => array('class' => 'form-group'), 
                        'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_block_id']) && !empty($disecode_details['OoscDiseCode']['odc_block_id']) ? $disecode_details['OoscDiseCode']['odc_block_id'] : '',
                        'empty' => 'Select Zone',
                        'onchange' =>'get_villages_by_block(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByBlock")).'\', this.value, \'village\', false, \'no_default\', \'\', 0)',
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
                <div class="row" style="margin-left: 0px!important;">
                <div class="form-group col-md-6">
                <?php
                // Cluster
                $cluster_options = array();
                if (isset($cluster_details) && !empty($cluster_details)) {
                    foreach ($cluster_details as $cluster_detail) {
                        $cluster_options[$cluster_detail['OoscCluster']['oc_id']] = $cluster_detail['OoscCluster']['oc_cluster_name'];
                    }
                }
                echo $this->Form->input(
                    'cluster', array(
                        'options' => $cluster_options, 
                        'id' => 'cluster', 
                        'class' => 'form-control select', 
                        //'label' => 'Cluster<span class="text-danger"> *</span>', 
                        'label' => 'Cluster', 
                        'div' => array('class' => 'form-group'), 
                        //'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_cluster_id']) && !empty($disecode_details['OoscDiseCode']['odc_cluster_id']) ? $disecode_details['OoscDiseCode']['odc_cluster_id'] : '',
                        'empty' => 'Select Cluster'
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
                
                <div class="form-group col-md-6 mt-25">
                    <?php
                    $rural_urban_status_options = array(
                        '1' => 'Rural',
                        '2' => 'Urban'
                    );
                    if (isset($disecode_details['OoscDiseCode']['odc_rural_urban_status']) && $disecode_details['OoscDiseCode']['odc_rural_urban_status'] == '2') {
                        $selected_rural_urban_status = '2';
                    }else{
                        $selected_rural_urban_status = '1';
                    }
                    $rural_urban_status_attributes = array(
                        'legend' => false,
                        'separator' => '&nbsp;&nbsp;&nbsp;&nbsp;',
                        'between' => '&nbsp;&nbsp;',
                        'value' => $selected_rural_urban_status
                    );
                    echo $this->Form->radio('rural_urban_status', $rural_urban_status_options, $rural_urban_status_attributes);
                    ?>
                </div>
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
                echo $this->Form->input(
                    'panchayat', array(
                        'options' => $panchayat_options, 
                        'id' => 'panchayat', 
                        'class' => 'form-control select', 
                        //'label' => 'Panchayat/Municipal<span class="text-danger"> *</span>', 
                        'label' => 'Panchayat/Municipal',
                        'div' => array('class' => 'form-group'), 
                        //'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_panchayat_id']) && !empty($disecode_details['OoscDiseCode']['odc_panchayat_id']) ? $disecode_details['OoscDiseCode']['odc_panchayat_id'] : '',
                        'empty' => 'Select Panchayat/Municipal'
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
                <div class="form-group col-md-6">
                <?php
                // Village
                $village_options = array();
                if (isset($village_details) && !empty($village_details)) {
                    foreach ($village_details as $village_detail) {
                        $village_options[$village_detail['OoscVillage']['ov_id']] = $village_detail['OoscVillage']['ov_village_name'];
                    }
                }
                echo $this->Form->input(
                    'village', array(
                        'options' => $village_options, 
                        'id' => 'village', 
                        'class' => 'form-control select', 
                        'multiple' => 'multiple',
                        'label' => 'Village/Ward<span class="text-danger"> *</span>', 
                        'div' => array('class' => 'form-group'), 
                        'data-rule-mandatory' => 'true', 
                        'value' => isset($disecode_details['OoscDiseCode']['odc_village_id']) && !empty($disecode_details['OoscDiseCode']['odc_village_id']) ? explode(',', $disecode_details['OoscDiseCode']['odc_village_id']) : '',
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
                    // DISE Code
                    if (isset($edit) && $edit) {
                        echo $this->Form->input("dise_code", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($disecode_details['OoscDiseCode']['odc_dise_code']) && !empty($disecode_details['OoscDiseCode']['odc_dise_code']) ? $disecode_details['OoscDiseCode']['odc_dise_code'] : '' ));
                        echo $this->Form->input("dise_code", array('class' => 'form-control', 'id' => 'dise_code', 'label' => 'DISE Code<span class="text-danger"> *</span>', 'data-rule-udise' => 'true', 'value'=> isset($disecode_details['OoscDiseCode']['odc_dise_code']) && !empty($disecode_details['OoscDiseCode']['odc_dise_code']) ? $disecode_details['OoscDiseCode']['odc_dise_code'] : '', 'disabled' => true ));
                    } else {
                        echo $this->Form->input("dise_code", array('class' => 'form-control', 'id' => 'dise_code', 'label' => 'DISE Code<span class="text-danger"> *</span>', 'data-rule-udise' => 'true', 'value'=> isset($disecode_details['OoscDiseCode']['odc_dise_code']) && !empty($disecode_details['OoscDiseCode']['odc_dise_code']) ? $disecode_details['OoscDiseCode']['odc_dise_code'] : '' ));
                    }
                    ?>
                    <?php
                    if (isset($dise_code_error) && !empty($dise_code_error)) { ?>
                        <label id="dise_code-error" class="validation-error-label" for="dise_code"><?php echo $dise_code_error; ?></label>
                    <?php
                    }
                    ?>
                </div> 
                <div class="form-group col-md-6">
                    <?php  
                    // City Name
                    echo $this->Form->input("school_name", array('class' => 'form-control', 'id' => 'school_name', 'label' => 'School Name<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($disecode_details['OoscDiseCode']['odc_school_name']) && !empty($disecode_details['OoscDiseCode']['odc_school_name']) ? $disecode_details['OoscDiseCode']['odc_school_name'] : '' ));
                    if (isset($school_name_error) && !empty($school_name_error)) { ?>
                            <label id="school_name-error" class="validation-error-label" for="school_name"><?php echo $school_name_error; ?></label>
                    <?php  
                    }
                    ?>
                </div>
                <div class="form-group col-md-12">
                    <?php
                    // Is School a Special Training Center?
                    $special_training_options = array();
                    if (isset($si_school_special_training_center) && !empty($si_school_special_training_center)) {
                        foreach ($si_school_special_training_center as $school_special_training_center) {
                            $special_training_options[$school_special_training_center['OoscDropdownContent']['odrc_id']] = $school_special_training_center['OoscDropdownValue']['odv_value'];
                        }
                    }
                    echo $this->Form->input(
                        'is_school_special_training_center', array(
                            'options' => $special_training_options, 
                            'id' => 'is_school_special_training_center', 
                            'class' => 'form-control select', 
                            'label' => 'Is School a Special Training Center?<span class="text-danger"> *</span>', 
                            'div' => array('class' => 'form-group'), 
                            'data-rule-mandatory' => 'true', 
                            'empty' => 'Select',
                            'value' => isset($disecode_details['OoscDiseCode']['odc_school_special_training_center']) && !empty($disecode_details['OoscDiseCode']['odc_school_special_training_center']) ? $disecode_details['OoscDiseCode']['odc_school_special_training_center'] : '',
                        )
                    );
                    ?>
                    <?php
                    if (isset($is_school_special_training_center_error) && !empty($is_school_special_training_center_error)) { ?>
                        <label id="is_school_special_training_center-error" class="validation-error-label" for="is_school_special_training_center"><?php echo $is_school_special_training_center_error; ?></label>
                    <?php
                    }
                    ?>
                </div>
               <?php
                echo $this->Form->submit(
                        'Submit', array('div' => array('class' => 'form-group col-md-12 text-center mt-lg'), 'class' => 'btn btn-primary')
                );
                echo $this->Form->end();
                ?>  
            </div>
        </div>
    </div>
</div>
