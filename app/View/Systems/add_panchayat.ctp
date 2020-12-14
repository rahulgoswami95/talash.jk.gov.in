<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscPanchayat', array('id' => 'add_panchayat'));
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
                            'id' => 'district',
                            'class' => 'form-control select', 
                            'label' => 'District <span class="text-danger"> *</span>', 
                            'data-rule-mandatory' => 'true',
                            'div' => array('class' => 'form-group col-md-6'), 
                            'value'=> isset($panchayat_details['OoscPanchayat']['op_district_id']) && !empty($panchayat_details['OoscPanchayat']['op_district_id']) ? $panchayat_details['OoscPanchayat']['op_district_id'] : '',
                            'onchange' =>'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,false,\'\')',
                            'empty' => 'Select District'
                        )
                );
                ?>
                
                <?php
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
                            'data-rule-mandatory' => 'true',
                            'div' => array('class' => 'form-group col-md-6'),
                            'value' => isset($panchayat_details['OoscPanchayat']['op_block_id']) && !empty($panchayat_details['OoscPanchayat']['op_block_id']) ? $panchayat_details['OoscPanchayat']['op_block_id'] : '',
                            'onchange' =>'get_clusters(\''.$this->Html->url(array("controller" => "systems", "action" => "getClusters")).'\', this.value, \'cluster\',false,false,\'\')',
                            'empty' => 'Select Block'
                        )
                );
                ?>
                
                <div class="form-group col-md-6">
                <?php
                // Cluster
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
                            'label' => 'Cluster<span class="text-danger"> *</span>',
                            'data-rule-mandatory' => 'true',
                            'div' => array('class' => 'form-group'),
                            'value' => isset($panchayat_details['OoscPanchayat']['op_cluster_id']) && !empty($panchayat_details['OoscPanchayat']['op_cluster_id']) ? $panchayat_details['OoscPanchayat']['op_cluster_id'] : '',
                            'onchange' =>'generate_panchayat_id(\''.$this->Html->url(array("controller" => "systems", "action" => "generatePanchayatId")).'\', \'district\', \'block\')',
                            'empty' => 'Select Cluster'
                        )
                );
                ?>
                </div>
                
                <div class="form-group col-md-6">
                <?php  
                // Panchayat ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '' ));
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'id' => 'panchayat_number', 'label' => 'Panchayat ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'id' => 'panchayat_number', 'label' => 'Panchayat ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '' ));
                }
                ?>
                
                <?php
                if (isset($panchayat_name_error) && !empty($panchayat_name_error)) { 
                ?>
                    <label id="panchayat_name-error" class="validation-error-label" for="panchayat_name"><?php echo $panchayat_name_error; ?></label>
                <?php
                }
                ?>    
                </div> 
                
                <?php  
                // Panchayat Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("panchayat_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'panchayat_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Panchayat Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']]) && !empty($panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']]) ? $panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']] : ''));
                        echo '</div>';
                    }
                }
                if (isset($panchayat_name_error) && !empty($panchayat_name_error)) { ?>
                <div class="form-group col-md-12">        
                    <label id="panchayat_name-error" class="validation-error-label" for="panchayat_name"><?php echo $panchayat_name_error; ?></label>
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
