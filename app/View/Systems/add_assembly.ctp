<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                    <?php
                    echo $this->Form->create('OoscAssembly', array('id' => 'add_assembly'));
                    ?>
                    <div class="form-group col-md-12">
                    <?php  
                    // Assembly ID
                    if (isset($edit) && $edit) {
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '' ));
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'id' => 'assembly_number', 'label' => 'Assembly ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max7' => 'true', 'data-rule-digit' => 'true','value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '', 'disabled' => true ));
                    } else {
                        echo $this->Form->input("assembly_number", array('class' => 'form-control', 'id' => 'assembly_number', 'label' => 'Assembly ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max7' => 'true', 'data-rule-digit' => 'true','value'=> isset($assembly_details['OoscAssembly']['oa_id']) && !empty($assembly_details['OoscAssembly']['oa_id']) ? $assembly_details['OoscAssembly']['oa_id'] : '' ));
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
