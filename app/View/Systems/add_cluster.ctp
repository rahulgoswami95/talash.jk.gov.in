<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscCluster', array('id' => 'add_cluster'));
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
                            'value'=> isset($cluster_details['OoscCluster']['oc_district_id']) && !empty($cluster_details['OoscCluster']['oc_district_id']) ? $cluster_details['OoscCluster']['oc_district_id'] : '',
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
                echo $this->Form->input('block',
                        array(
                            'options' => $block_options,
                            'id' => 'block',
                            'class' => 'form-control select',
                            'label' => 'Block<span class="text-danger"> *</span>',
                            'div' => array('class' => 'form-group'),
                            'data-rule-mandatory' => 'true', 
                            'value' => isset($cluster_details['OoscCluster']['oc_block_id']) && !empty($cluster_details['OoscCluster']['oc_block_id']) ? $cluster_details['OoscCluster']['oc_block_id'] : '',
                            'empty' => 'Select Block'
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
                <div class="form-group col-md-12">
                <?php  
                // Cluster ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '' ));
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'id' => 'cluster_number', 'label' => 'Cluster ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max10' => 'true', 'data-rule-digit' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("cluster_number", array('class' => 'form-control', 'id' => 'cluster_number', 'label' => 'Cluster ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max10' => 'true', 'data-rule-digit' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_id']) && !empty($cluster_details['OoscCluster']['oc_id']) ? $cluster_details['OoscCluster']['oc_id'] : '' ));
                }
                    ?>
                </div> 
                
                <?php  
                // Cluster Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("cluster_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'cluster_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Cluster Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']]) && !empty($cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']]) ? $cluster_details['OoscCluster']['oc_cluster_name_'.$language['OoscLanguage']['ol_id']] : ''));
                        echo '</div>';
                    }
                }
                if (isset($cluster_name_error) && !empty($cluster_name_error)) { ?>
                        <label id="cluster_name-error" class="validation-error-label" for="cluster_name"><?php echo $cluster_name_error; ?></label>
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
