<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscVillage', array('id' => 'add_village'));
                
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
                        'value'=> isset($village_details['OoscVillage']['ov_district_id']) && !empty($village_details['OoscVillage']['ov_district_id']) ? $village_details['OoscVillage']['ov_district_id'] : '',
                        'onchange' =>'get_blocks(\''.$this->Html->url(array("controller" => "systems", "action" => "getBlocks")).'\', this.value, \'block\',false,\'cluster\',\'\')',
                        'empty' => 'Select District'
                    )
                );
                
                //Blocks
                $block_options = array();
                if (isset($block_details) && !empty($block_details)) {
                    foreach ($block_details as $block_detail) {
                        $block_options[$block_detail['OoscBlock']['ob_id']] = $block_detail['OoscBlock']['ob_block_name'];
                    }
                }
                echo $this->Form->input( 'block',
                    array(
                        'options' => $block_options,
                        'id' => 'block',
                        'class' => 'form-control select',
                        'label' => 'Zone<span class="text-danger"> *</span>',
                        'div' => array('class' => 'form-group col-md-6'),
                        'data-rule-mandatory' => 'true',
                        'value' => isset($village_details['OoscVillage']['ov_block_id']) && !empty($village_details['OoscVillage']['ov_block_id']) ? $village_details['OoscVillage']['ov_block_id'] : '',
                        'empty' => 'Select Zone'
                    )
                );
                ?>
                
                <div class="form-group col-md-12">
                <?php  
                // Village ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("village_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($village_details['OoscVillage']['ov_id']) && !empty($village_details['OoscVillage']['ov_id']) ? $village_details['OoscVillage']['ov_id'] : '' ));
                    echo $this->Form->input("village_number", array('class' => 'form-control', 'id' => 'village_number', 'label' => 'Village/Ward ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($village_details['OoscVillage']['ov_id']) && !empty($village_details['OoscVillage']['ov_id']) ? $village_details['OoscVillage']['ov_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("village_number", array('class' => 'form-control', 'id' => 'village_number', 'label' => 'Village/Ward ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($village_details['OoscVillage']['ov_id']) && !empty($village_details['OoscVillage']['ov_id']) ? $village_details['OoscVillage']['ov_id'] : '' ));
                }
                ?>
                </div>
                
                <?php  
                // Village Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("village_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'village_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Village/Ward Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($village_details['OoscVillage']['ov_village_name_'.$language['OoscLanguage']['ol_id']]) && !empty($village_details['OoscVillage']['ov_village_name_'.$language['OoscLanguage']['ol_id']]) ? $village_details['OoscVillage']['ov_village_name_'.$language['OoscLanguage']['ol_id']] : ''));
                        echo '</div>';
                    }
                }
                
                if (isset($village_name_error) && !empty($village_name_error)) { ?>
                <div class="col-md-12">
                        <label id="village_name-error" class="validation-error-label" for="village_name"><?php echo $village_name_error; ?></label>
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
