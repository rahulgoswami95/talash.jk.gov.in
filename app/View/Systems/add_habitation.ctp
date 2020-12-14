<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscHabitation', array('id' => 'add_habitation'));
                
                // District
                $district_options = array();
                if(isset($district_details) && !empty($district_details)){
                    foreach($district_details as $district_detail){
                          $district_options[$district_detail['OoscDistrict']['od_id']] = $district_detail['OoscDistrict']['od_district_name'];
                    }
                }
                echo $this->Form->input('district_id', 
                    array(
                        'options' => $district_options,
                        'id' => 'district',
                        'class' => 'form-control select', 
                        'label' => 'District <span class="text-danger"> *</span>', 
                        'data-rule-mandatory' => 'true',
                        'div' => array('class' => 'form-group col-md-6'), 
                        'value'=> isset($habitation_details['OoscHabitation']['oh_district_id']) && !empty($habitation_details['OoscHabitation']['oh_district_id']) ? $habitation_details['OoscHabitation']['oh_district_id'] : '',
                        'onchange' =>'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,false,\'\')',
                        'empty' => 'Select District'
                    )
                );
                
                // Blocks
                $block_options = array();
                if (isset($block_details) && !empty($block_details)) {
                    foreach ($block_details as $block_detail) {
                        $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input('block',
                    array(
                        'options' => $block_options,
                        'id' => 'block',
                        'class' => 'form-control select',
                        'label' => 'Block<span class="text-danger"> *</span>',
                        'div' => array('class' => 'form-group col-md-6'),
                        'data-rule-mandatory' => 'true',
                        'value' => isset($habitation_details['OoscHabitation']['oh_block_id']) && !empty($habitation_details['OoscHabitation']['oh_block_id']) ? $habitation_details['OoscHabitation']['oh_block_id'] : '',
                        'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\')',
                        'empty' => 'Select Block'
                    )
                );
                
                //Clusters
                $cluster_options = array();
                if (isset($cluster_details) && !empty($cluster_details)) {
                    foreach ($cluster_details as $cluster_detail) {
                        $cluster_options[$cluster_detail['OoscCluster']['oc_id']] = $cluster_detail['OoscCluster']['oc_cluster_name'];
                    }
                }
                echo $this->Form->input('cluster',
                    array(
                        'options' => $cluster_options,
                        'id' => 'cluster',
                        'class' => 'form-control select',
                        'label' => 'Cluster',
                        'div' => array('class' => 'form-group col-md-6'),
                        'data-rule-mandatory' => 'true',
                        'value' => isset($habitation_details['OoscHabitation']['oh_cluster_id']) && !empty($habitation_details['OoscHabitation']['oh_cluster_id']) ? $habitation_details['OoscHabitation']['oh_cluster_id'] : '',
                        'onchange' => 'get_panchayats_by_cluster(\''.$this->Html->url(array("controller" => "systems", "action" => "getPanchayatsByCluster")).'\', this.value, \'panchayat\', false, true, \'\', 0)',
                        'empty' => 'Select Cluster'
                    )
                );
                
                //Panchayats
                $panchayat_options = array();
                if (isset($panchayat_details) && !empty($panchayat_details)) {
                    foreach ($panchayat_details as $panchayat_detail) {
                        $panchayat_options[$panchayat_detail['OoscPanchayat']['op_id']] = $panchayat_detail['OoscPanchayat']['op_panchayat_name'];
                    }
                }
                echo $this->Form->input('panchayat',
                    array(
                        'options' => $panchayat_options,
                        'id' => 'panchayat',
                        'class' => 'form-control select',
                        'label' => 'Panchayat',
                        'div' => array('class' => 'form-group col-md-6'),
                        'data-rule-mandatory' => 'true',
                        'value' => isset($habitation_details['OoscHabitation']['oh_panchayat_id']) && !empty($habitation_details['OoscHabitation']['oh_panchayat_id']) ? $habitation_details['OoscHabitation']['oh_panchayat_id'] : '',
                        'onchange' => 'get_villages_by_panchayat(\''.$this->Html->url(array("controller" => "systems", "action" => "getVillagesByPanchayat")).'\', this.value, \'village\', false, true, \'\', 0)',
                        'empty' => 'Select Panchayat'
                    )
                );
                
                //Village
                $village_options = array();
                if (isset($village_details) && !empty($village_details)) {
                    foreach ($village_details as $village_detail) {
                        $village_options[$village_detail['OoscVillage']['ov_id']] = $village_detail['OoscVillage']['ov_village_name'];
                    }
                }
                echo $this->Form->input('village',
                    array(
                        'options' => $village_options,
                        'id' => 'village',
                        'class' => 'form-control select',
                        'label' => 'Village',
                        'div' => array('class' => 'form-group col-md-6'),
                        'data-rule-mandatory' => 'true',
                        'value' => isset($habitation_details['OoscHabitation']['oh_village_id']) && !empty($habitation_details['OoscHabitation']['oh_village_id']) ? $habitation_details['OoscHabitation']['oh_village_id'] : '',
                        'onchange' => 'generate_habitation_id(\''.$this->Html->url(array("controller" => "systems", "action" => "generateHabitationId")).'\', \'district\', \'block\')',
                        'empty' => 'Select Village'
                    )
                );
                ?>
                
                <div class="form-group col-md-6">
                <?php
                // Cluster ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("habitation_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($habitation_details['OoscHabitation']['oh_id']) && !empty($habitation_details['OoscHabitation']['oh_id']) ? $habitation_details['OoscHabitation']['oh_id'] : '' ));
                    echo $this->Form->input("habitation_number", array('class' => 'form-control', 'id' => 'habitation_number', 'label' => 'Habitation ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max15' => 'true', 'data-rule-digit' => 'true','value'=> isset($habitation_details['OoscHabitation']['oh_id']) && !empty($habitation_details['OoscHabitation']['oh_id']) ? $habitation_details['OoscHabitation']['oh_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("habitation_number", array('class' => 'form-control', 'id' => 'habitation_number', 'label' => 'Habitation ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max15' => 'true', 'data-rule-digit' => 'true','value'=> isset($habitation_details['OoscHabitation']['oh_id']) && !empty($habitation_details['OoscHabitation']['oh_id']) ? $habitation_details['OoscHabitation']['oh_id'] : '' ));
                }
                    ?>
                <?php
                if (isset($village_name_error) && !empty($village_name_error)) { ?>
                    <label id="village_name-error" class="validation-error-label" for="village_name"><?php echo $village_name_error; ?></label>
                <?php
                }
                ?>
                </div>
                
                <?php  
                // Habitation Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("habitation_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'habitation_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Habitation Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($habitation_details['OoscHabitation']['oh_habitation_name_'.$language['OoscLanguage']['ol_id']]) && !empty($habitation_details['OoscHabitation']['oh_habitation_name_'.$language['OoscLanguage']['ol_id']]) ? $habitation_details['OoscHabitation']['oh_habitation_name_'.$language['OoscLanguage']['ol_id']] : '' ));
                        echo '</div>';
                    }
                }
                 if (isset($habitation_name_error) && !empty($habitation_name_error)) { ?>
                    <div class="form-group col-md-12">
                            <label id="habitation_name-error" class="validation-error-label" for="habitation_name"><?php echo $habitation_name_error; ?></label>
                    </div>
                    <?php  
                    }
                    ?>
                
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
