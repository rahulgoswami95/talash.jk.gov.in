<div class="row">
    <div class="col-sm-12 col-md-8 col-md-offset-2">
        <div class="panel panel-flat">
            <div class="panel-body">
                    <?php
                    echo $this->Form->create('OoscAssembly', array('id' => 'add_assembly'));
                    // Country
                    $district_options = array();
                    if (isset($district_details) && !empty($district_details)) {
                        foreach ($district_details as $district_detail) {
                            $district_options[$district_detail['OoscDistrict']['od_id']] = $district_detail['OoscDistrict']['od_district_name'];
                        }
                    }
                    ?>
                    <?php
                    echo $this->Form->input('district_id', array(
                        'options' => $district_options,
                        'class' => 'form-control select',
                        'label' => 'District <span class="text-danger"> *</span>',
                        'data-rule-mandatory' => 'true',
                        'div' => array('class' => 'form-group col-md-6'),
                        'value' => isset($assembly_details['OoscAssembly']['oa_district_id']) && !empty($assembly_details['OoscAssembly']['oa_district_id']) ? $assembly_details['OoscAssembly']['oa_district_id'] : '',
                        'empty' => 'Select District'
                            )
                    );
                    ?>
                    <div class="form-group col-md-6">
                    <?php  
                    // Assembly ID
                    if (isset($edit) && $edit) {
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '' ));
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'id' => 'assembly_number', 'label' => 'Assembly ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max6' => 'true', 'data-rule-digit' => 'true','value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '', 'disabled' => true ));
                    } else {
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'id' => 'assembly_number', 'label' => 'Assembly ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max6' => 'true', 'data-rule-digit' => 'true','value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '' ));
                    }
                        ?>
                    </div> 
                    
                    <?php   
                    //Assembly Name
                    if (isset($languages) && !empty($languages)) {
                        foreach ($languages as $language) {
                            echo '<div class="form-group col-md-12">';
                            echo $this->Form->input("assembly_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'label' => 'Assembly Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true', 'value' => isset($assembly_details['OoscAssembly']['oa_assembly_name_'.$language['OoscLanguage']['ol_id']]) && !empty($assembly_details['OoscAssembly']['oa_assembly_name_'.$language['OoscLanguage']['ol_id']]) ? $assembly_details['OoscAssembly']['oa_assembly_name_'.$language['OoscLanguage']['ol_id']] : ''));
                            echo '</div>';
                        }
                    }
                    ?>
                        <?php if (isset($assembly_name_error) && !empty($assembly_name_error)) { ?>
                        <div class="form-group col-md-12">
                            <label id="assembly_name-error" class="validation-error-label" for="assembly_name"><?php echo $assembly_name_error; ?></label>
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
