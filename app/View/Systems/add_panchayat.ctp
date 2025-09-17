<div class="row"> 
    <div class="col-sm-12 col-md-8 col-md-offset-2 min-height-400">
        <div class="panel panel-flat">
            <div class="panel-body">
                <?php
                echo $this->Form->create('OoscPanchayat', array('id' => 'add_panchayat'));
                ?>
                <div class="form-group col-md-12">
                <?php  
                // Panchayat ID
                if (isset($edit) && $edit) {
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'type'=>'hidden', 'value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '' ));
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'id' => 'panchayat_number', 'label' => 'Panchayat/Municipal ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '', 'disabled' => true ));
                } else {
                    echo $this->Form->input("panchayat_number", array('class' => 'form-control', 'id' => 'panchayat_number', 'label' => 'Panchayat/Municipal ID<span class="text-danger"> *</span>', 'data-rule-requiredMin1Max9' => 'true', 'data-rule-digit' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_id']) && !empty($panchayat_details['OoscPanchayat']['op_id']) ? $panchayat_details['OoscPanchayat']['op_id'] : '' ));
                }
                ?>
                
                </div>
                
                <?php  
                // Panchayat Name
                if (isset($languages) && !empty($languages)) {
                    foreach ($languages as $language) {
                        echo '<div class="form-group col-md-12">';
                        echo $this->Form->input("panchayat_name_".$language['OoscLanguage']['ol_id'], array('class' => 'form-control', 'id' => 'panchayat_name_'.$language['OoscLanguage']['ol_id'], 'label' => 'Panchayat/Municipal Name ('. $language['OoscLanguage']['ol_language_name'] .')<span class="text-danger"> *</span>', 'data-rule-requiredMin2Max255' => 'true','value'=> isset($panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']]) && !empty($panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']]) ? $panchayat_details['OoscPanchayat']['op_panchayat_name_'.$language['OoscLanguage']['ol_id']] : ''));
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
